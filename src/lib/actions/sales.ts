"use server";

import { revalidatePath } from "next/cache";
import { getDb } from "@/lib/db";
import { requireUser } from "@/lib/auth";
import { logActivity } from "@/lib/activity";
import { round2 } from "@/lib/utils";

export type CartLine = {
  productId: number;
  stockUnitId?: number | null;
  name: string;
  imei?: string | null;
  color?: string | null;
  quantity: number;
  unitPrice: number;
  costPrice: number;
  gstRate: number;
  discount: number;
};

export type CheckoutInput = {
  customerId?: number | null;
  customerName: string;
  customerPhone?: string;
  lines: CartLine[];
  discount: number;
  paymentMethod: string;
  paidAmount: number;
  notes?: string;
  financeCompanyId?: number | null;
  emiMonths?: number | null;
};

export type CheckoutResult =
  | { ok: true; saleId: number; invoiceNo: string }
  | { ok: false; error: string };

function invoiceNumber(seq: number): string {
  return `INV-${String(seq).padStart(5, "0")}`;
}

export async function checkout(input: CheckoutInput): Promise<CheckoutResult> {
  const user = await requireUser();
  const db = await getDb();

  if (!input.lines || input.lines.length === 0) {
    return { ok: false, error: "Add at least one product to the bill." };
  }

  try {
    // ---- validate stock availability -------------------------------------
    for (const line of input.lines) {
      if (line.stockUnitId) {
        const unit = await db.query<{ status: string }>(
          `SELECT status FROM stock_units WHERE id = $1`,
          [line.stockUnitId]
        );
        if (unit.rows[0]?.status !== "IN_STOCK") {
          return { ok: false, error: `${line.name} (${line.imei}) is no longer in stock.` };
        }
      } else {
        const stock = await db.query<{ quantity: number }>(
          `SELECT quantity FROM product_stock WHERE product_id = $1`,
          [line.productId]
        );
        const available = Number(stock.rows[0]?.quantity ?? 0);
        if (available < line.quantity) {
          return {
            ok: false,
            error: `Only ${available} unit(s) of ${line.name} available — reduce the quantity.`,
          };
        }
      }
    }

    // ---- totals ----------------------------------------------------------
    const subtotal = round2(input.lines.reduce((s, l) => s + l.unitPrice * l.quantity, 0));
    const lineDiscounts = round2(input.lines.reduce((s, l) => s + l.discount, 0));
    const discount = round2(lineDiscounts + Math.max(0, input.discount));
    const taxable = Math.max(subtotal - discount, 0);
    const taxAmount = round2(
      input.lines.reduce((sum, l) => {
        const lineGross = l.unitPrice * l.quantity;
        const share = subtotal > 0 ? (lineGross - l.discount) / subtotal : 0;
        const lineNet = taxable * share;
        return sum + (lineNet * l.gstRate) / (100 + l.gstRate);
      }, 0)
    );
    const total = round2(taxable);
    const paid = Math.min(Math.max(0, round2(input.paidAmount)), total);
    const balance = round2(total - paid);

    // ---- invoice number --------------------------------------------------
    const seqRes = await db.query<{ prefix: string; next_number: number }>(
      `UPDATE document_sequences SET next_number = next_number + 1 WHERE doc_type = 'SALE'
       RETURNING prefix, next_number`
    );
    const invoiceNo = invoiceNumber(seqRes.rows[0]!.next_number);
    const salesmanId = user.id;

    const saleRes = await db.query<{ id: number }>(
      `INSERT INTO sales (invoice_no, customer_id, customer_name, customer_phone, salesman_id,
         sale_date, subtotal, discount, tax_amount, total, paid_amount, balance, payment_method,
         finance_company_id, down_payment, emi_amount, emi_months, notes, created_by)
       VALUES ($1,$2,$3,$4,$5,CURRENT_DATE,$6,$7,$8,$9,$10,$11,$12,$13,$14,$15,$16,$17,$18)
       RETURNING id`,
      [
        invoiceNo,
        input.customerId ?? null,
        input.customerName.trim() || "Walk-in Customer",
        input.customerPhone ?? null,
        salesmanId,
        subtotal,
        discount,
        taxAmount,
        total,
        paid,
        balance,
        input.paymentMethod,
        input.financeCompanyId ?? null,
        input.paymentMethod === "EMI" ? paid : 0,
        input.paymentMethod === "EMI"
          ? round2(balance / Math.max(1, input.emiMonths ?? 9))
          : 0,
        input.paymentMethod === "EMI" ? (input.emiMonths ?? 9) : null,
        input.notes ?? null,
        user.id,
      ]
    );
    const saleId = saleRes.rows[0]!.id;

    // ---- items, stock + tax ---------------------------------------------
    for (const line of input.lines) {
      const lineGross = round2(line.unitPrice * line.quantity);
      const lineNet = round2(lineGross - line.discount);
      const lineTax = round2((lineNet * line.gstRate) / (100 + line.gstRate));

      await db.query(
        `INSERT INTO sale_items (sale_id, product_id, stock_unit_id, product_name, imei, color,
           quantity, unit_price, cost_price, discount, gst_rate, tax_amount, line_total)
         VALUES ($1,$2,$3,$4,$5,$6,$7,$8,$9,$10,$11,$12,$13)`,
        [
          saleId,
          line.productId,
          line.stockUnitId ?? null,
          line.name,
          line.imei ?? null,
          line.color ?? null,
          line.quantity,
          line.unitPrice,
          line.costPrice,
          line.discount,
          line.gstRate,
          lineTax,
          lineNet,
        ]
      );

      if (line.stockUnitId) {
        await db.query(
          `UPDATE stock_units SET status = 'SOLD', sale_id = $1, sold_at = now() WHERE id = $2`,
          [saleId, line.stockUnitId]
        );
      } else {
        await db.query(
          `INSERT INTO stock_movements (product_id, movement_type, quantity, unit_cost,
             reference_type, reference_id, note, created_by)
           VALUES ($1,'SALE',$2,$3,'SALE',$4,$5,$6)`,
          [line.productId, -line.quantity, line.costPrice, saleId, `Sold on ${invoiceNo}`, user.id]
        );
      }
    }

    if (paid > 0) {
      await db.query(
        `INSERT INTO payments (direction, party_type, party_id, reference_type, reference_id,
           amount, method, created_by)
         VALUES ('IN','CUSTOMER',$1,'SALE',$2,$3,$4,$5)`,
        [input.customerId ?? null, saleId, paid, input.paymentMethod, user.id]
      );
    }

    // loyalties
    if (input.customerId) {
      const points = Math.floor(total / 100);
      if (points > 0) {
        await db.query(`UPDATE customers SET loyalty_points = loyalty_points + $1 WHERE id = $2`, [
          points,
          input.customerId,
        ]);
      }
    }

    await logActivity(
      user,
      "CREATE",
      "SALE",
      saleId,
      `Billed ${invoiceNo} for ₹${total.toFixed(2)} to ${input.customerName || "Walk-in Customer"}`
    );

    revalidatePath("/sales");
    revalidatePath("/dashboard");
    revalidatePath("/inventory/units");

    return { ok: true, saleId, invoiceNo };
  } catch (error) {
    return {
      ok: false,
      error: error instanceof Error ? error.message : "Checkout failed. Please retry.",
    };
  }
}

export async function cancelSale(saleId: number, reason: string): Promise<void> {
  const user = await requireUser();
  if (user.role === "CASHIER") throw new Error("Not permitted");
  const db = await getDb();

  const sale = await db.query<{ status: string; invoice_no: string }>(
    `SELECT status, invoice_no FROM sales WHERE id = $1`,
    [saleId]
  );
  if (sale.rows[0]?.status !== "COMPLETED") return;

  await db.query(
    `UPDATE sales SET status='CANCELLED', cancelled_at=now(), cancel_reason=$2 WHERE id=$1`,
    [saleId, reason]
  );
  // Return serialised units to stock
  await db.query(
    `UPDATE stock_units SET status='IN_STOCK', sale_id=NULL, sold_at=NULL WHERE sale_id=$1`,
    [saleId]
  );
  // Reverse accessory movements
  const items = await db.query<{ product_id: number; quantity: number; cost_price: string }>(
    `SELECT product_id, quantity, cost_price::text FROM sale_items WHERE sale_id=$1 AND stock_unit_id IS NULL`,
    [saleId]
  );
  for (const item of items.rows) {
    await db.query(
      `INSERT INTO stock_movements (product_id, movement_type, quantity, unit_cost, reference_type, reference_id, note, created_by)
       VALUES ($1,'RETURN_IN',$2,$3,'SALE_CANCEL',$4,$5,$6)`,
      [item.product_id, item.quantity, Number(item.cost_price), saleId, "Sale cancelled", user.id]
    );
  }
  await logActivity(user, "UPDATE", "SALE", saleId, `Cancelled ${sale.rows[0]!.invoice_no}: ${reason}`);
  revalidatePath("/sales");
  revalidatePath(`/sales/${saleId}`);
  revalidatePath("/dashboard");
}
