"use server";

import { revalidatePath } from "next/cache";
import { redirect } from "next/navigation";
import { getDb } from "@/lib/db";
import { requireRole } from "@/lib/auth";
import { logActivity, nextDocumentNumber } from "@/lib/activity";
import { round2 } from "@/lib/utils";

export type PurchaseLineInput = {
  productId: number;
  quantity: number;
  unitCost: number;
  mrp: number;
  gstRate: number;
  imeis?: string[];
  color?: string;
};

export type PurchaseInput = {
  supplierId: number;
  invoiceNo: string;
  purchaseDate: string;
  dueDate?: string | null;
  paymentMethod: string;
  paidAmount: number;
  discount: number;
  notes?: string;
  lines: PurchaseLineInput[];
};

export type PurchaseResult =
  | { ok: true; purchaseId: number; voucherNo: string }
  | { ok: false; error: string };

export async function createPurchase(input: PurchaseInput): Promise<PurchaseResult> {
  const user = await requireRole("ADMIN", "MANAGER");
  const db = await getDb();

  if (!input.supplierId) return { ok: false, error: "Choose a supplier." };
  if (!input.invoiceNo.trim()) return { ok: false, error: "Supplier invoice number is required." };
  if (input.lines.length === 0) return { ok: false, error: "Add at least one line item." };

  // IMEI validation
  const seen = new Set<string>();
  for (const line of input.lines) {
    if (line.imeis && line.imeis.length > 0) {
      if (line.imeis.length !== line.quantity) {
        return { ok: false, error: "Number of IMEIs must match the quantity for every handset line." };
      }
      for (const imei of line.imeis) {
        const clean = imei.trim();
        if (clean.length < 8) return { ok: false, error: `IMEI “${clean}” looks too short.` };
        if (seen.has(clean)) return { ok: false, error: `Duplicate IMEI ${clean} in this purchase.` };
        seen.add(clean);
      }
    }
  }

  try {
    for (const imei of seen) {
      const exists = await db.query<{ id: number }>(`SELECT id FROM stock_units WHERE imei1 = $1`, [imei]);
      if (exists.rows.length > 0) {
        return { ok: false, error: `IMEI ${imei} already exists in stock.` };
      }
    }

    const subtotal = round2(input.lines.reduce((s, l) => s + l.unitCost * l.quantity, 0));
    const tax = round2(input.lines.reduce((s, l) => s + (l.unitCost * l.quantity * l.gstRate) / 100, 0));
    const total = round2(subtotal - input.discount + tax);
    const paid = Math.min(Math.max(0, round2(input.paidAmount)), total);
    const voucherNo = await nextDocumentNumber("PURCHASE");

    const purchaseRes = await db.query<{ id: number }>(
      `INSERT INTO purchases (invoice_no, voucher_no, supplier_id, purchase_date, due_date, subtotal,
         discount, tax_amount, total, paid_amount, balance, payment_method, notes, created_by)
       VALUES ($1,$2,$3,$4,$5,$6,$7,$8,$9,$10,$11,$12,$13,$14) RETURNING id`,
      [
        input.invoiceNo.trim(),
        voucherNo,
        input.supplierId,
        input.purchaseDate,
        input.dueDate || null,
        subtotal,
        input.discount,
        tax,
        total,
        paid,
        round2(total - paid),
        input.paymentMethod,
        input.notes ?? null,
        user.id,
      ]
    );
    const purchaseId = purchaseRes.rows[0]!.id;

    for (const line of input.lines) {
      const productRes = await db.query<{ track_imei: boolean; name: string }>(
        `SELECT track_imei, name FROM products WHERE id = $1`,
        [line.productId]
      );
      const product = productRes.rows[0];
      if (!product) continue;

      const itemRes = await db.query<{ id: number }>(
        `INSERT INTO purchase_items (purchase_id, product_id, quantity, unit_cost, mrp, gst_rate,
           tax_amount, discount, line_total)
         VALUES ($1,$2,$3,$4,$5,$6,$7,0,$8) RETURNING id`,
        [
          purchaseId,
          line.productId,
          line.quantity,
          line.unitCost,
          line.mrp,
          line.gstRate,
          round2((line.unitCost * line.quantity * line.gstRate) / 100),
          round2(line.unitCost * line.quantity),
        ]
      );

      if (product.track_imei && line.imeis?.length) {
        for (const imei of line.imeis) {
          await db.query(
            `INSERT INTO stock_units (product_id, purchase_id, purchase_item_id, supplier_id, imei1,
               imei2, color, cost_price, mrp, status)
             VALUES ($1,$2,$3,$4,$5,$6,$7,$8,$9,'IN_STOCK')`,
            [
              line.productId,
              purchaseId,
              itemRes.rows[0]!.id,
              input.supplierId,
              imei.trim(),
              null,
              line.color || null,
              line.unitCost,
              line.mrp,
            ]
          );
        }
      } else {
        await db.query(
          `INSERT INTO stock_movements (product_id, movement_type, quantity, unit_cost, reference_type,
             reference_id, note, created_by)
           VALUES ($1,'PURCHASE',$2,$3,'PURCHASE',$4,$5,$6)`,
          [line.productId, line.quantity, line.unitCost, purchaseId, `Purchase ${voucherNo}`, user.id]
        );
      }

      // keep latest cost price current
      await db.query(`UPDATE products SET cost_price = $1, mrp = CASE WHEN $2 > 0 THEN $2 ELSE mrp END WHERE id = $3`, [
        line.unitCost,
        line.mrp,
        line.productId,
      ]);
    }

    if (paid > 0) {
      await db.query(
        `INSERT INTO payments (direction, party_type, party_id, reference_type, reference_id, amount,
           method, created_by)
         VALUES ('OUT','SUPPLIER',$1,'PURCHASE',$2,$3,$4,$5)`,
        [input.supplierId, purchaseId, paid, input.paymentMethod, user.id]
      );
    }

    await logActivity(
      user,
      "CREATE",
      "PURCHASE",
      purchaseId,
      `Recorded purchase ${voucherNo} for ₹${total.toFixed(2)}`
    );

    revalidatePath("/purchases");
    revalidatePath("/products");
    revalidatePath("/inventory/units");
    revalidatePath("/dashboard");

    return { ok: true, purchaseId, voucherNo };
  } catch (error) {
    return {
      ok: false,
      error: error instanceof Error ? error.message : "Could not save the purchase.",
    };
  }
}

export async function deletePurchase(purchaseId: number): Promise<{ ok: boolean; error?: string }> {
  const user = await requireRole("ADMIN");
  const db = await getDb();

  const sold = await db.query<{ count: string }>(
    `SELECT COUNT(*)::text AS count FROM stock_units WHERE purchase_id = $1 AND status = 'SOLD'`,
    [purchaseId]
  );
  if (Number(sold.rows[0]?.count) > 0) {
    return { ok: false, error: "Some units from this purchase are already sold — cannot delete." };
  }

  await db.transaction(async (tx) => {
    const items = await tx.query<{ product_id: number; quantity: number; id: number }>(
      `SELECT id, product_id, quantity FROM purchase_items WHERE purchase_id = $1`,
      [purchaseId]
    );
    for (const item of items.rows) {
      const tracked = await tx.query<{ track_imei: boolean }>(
        `SELECT track_imei FROM products WHERE id = $1`,
        [item.product_id]
      );
      if (!tracked.rows[0]?.track_imei) {
        await tx.query(
          `INSERT INTO stock_movements (product_id, movement_type, quantity, unit_cost, reference_type, reference_id, note, created_by)
           SELECT product_id, 'ADJUSTMENT', -quantity, unit_cost, 'PURCHASE_DELETE', $1, 'Purchase deleted', $2
             FROM purchase_items WHERE id = $3`,
          [purchaseId, user.id, item.id]
        );
      }
    }
    await tx.query(`DELETE FROM payments WHERE reference_type='PURCHASE' AND reference_id = $1`, [purchaseId]);
    await tx.query(`DELETE FROM stock_units WHERE purchase_id = $1`, [purchaseId]);
    await tx.query(`DELETE FROM purchases WHERE id = $1`, [purchaseId]);
  });

  await logActivity(user, "DELETE", "PURCHASE", purchaseId, "Deleted purchase record");
  revalidatePath("/purchases");
  revalidatePath("/inventory/units");
  return { ok: true };
}
