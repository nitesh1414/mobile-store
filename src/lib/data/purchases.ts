import { getDb } from "@/lib/db";
import { num } from "@/lib/utils";

export async function listPurchases(params: { q?: string; page?: number; supplierId?: number }) {
  const db = await getDb();
  const page = Math.max(1, params.page ?? 1);
  const perPage = 15;
  const offset = (page - 1) * perPage;

  const where: string[] = ["1=1"];
  const args: unknown[] = [];
  if (params.q) {
    args.push(`%${params.q}%`);
    where.push(`(p.voucher_no ILIKE $${args.length} OR p.invoice_no ILIKE $${args.length}
      OR s.name ILIKE $${args.length})`);
  }
  if (params.supplierId) {
    args.push(params.supplierId);
    where.push(`p.supplier_id = $${args.length}`);
  }
  const whereSql = where.join(" AND ");

  const countRes = await db.query<{ count: string; total: string }>(
    `SELECT COUNT(*)::text AS count, COALESCE(SUM(p.total),0)::text AS total
       FROM purchases p JOIN suppliers s ON s.id = p.supplier_id WHERE ${whereSql}`,
    args
  );

  const rows = await db.query<Record<string, unknown>>(
    `SELECT p.id, p.voucher_no, p.invoice_no, s.name AS supplier, p.total::text, p.paid_amount::text,
            p.balance::text, p.payment_method, p.status, to_char(p.purchase_date,'YYYY-MM-DD') AS purchase_date,
            (SELECT COUNT(*)::int FROM purchase_items pi WHERE pi.purchase_id = p.id) AS items,
            (SELECT COALESCE(SUM(pi.quantity),0)::int FROM purchase_items pi WHERE pi.purchase_id = p.id) AS units
       FROM purchases p JOIN suppliers s ON s.id = p.supplier_id
      WHERE ${whereSql}
      ORDER BY p.created_at DESC LIMIT ${perPage} OFFSET ${offset}`,
    args
  );

  const total = num(countRes.rows[0]?.count);
  return {
    total,
    totalValue: num(countRes.rows[0]?.total),
    page,
    perPage,
    totalPages: Math.max(1, Math.ceil(total / perPage)),
    rows: rows.rows.map((r) => ({
      id: num(r.id),
      voucher_no: String(r.voucher_no),
      invoice_no: String(r.invoice_no),
      supplier: String(r.supplier),
      total: num(r.total),
      paid_amount: num(r.paid_amount),
      balance: num(r.balance),
      payment_method: String(r.payment_method),
      status: String(r.status),
      purchase_date: String(r.purchase_date),
      items: num(r.items),
      units: num(r.units),
    })),
  };
}

export async function getPurchase(id: number) {
  const db = await getDb();
  const head = await db.query<Record<string, unknown>>(
    `SELECT p.*, s.name AS supplier_name, s.phone AS supplier_phone, s.gstin AS supplier_gstin,
            s.address AS supplier_address, u.name AS created_by_name,
            to_char(p.purchase_date,'YYYY-MM-DD') AS purchase_date_str,
            to_char(p.due_date,'YYYY-MM-DD') AS due_date_str
       FROM purchases p
       JOIN suppliers s ON s.id = p.supplier_id
       LEFT JOIN users u ON u.id = p.created_by
      WHERE p.id = $1`,
    [id]
  );
  const purchase = head.rows[0];
  if (!purchase) return null;

  const items = await db.query<Record<string, unknown>>(
    `SELECT pi.*, p.name AS product_name, p.sku, p.track_imei, b.name AS brand,
            (SELECT COUNT(*)::int FROM stock_units su WHERE su.purchase_item_id = pi.id) AS imei_count
       FROM purchase_items pi
       JOIN products p ON p.id = pi.product_id
       LEFT JOIN brands b ON b.id = p.brand_id
      WHERE pi.purchase_id = $1 ORDER BY pi.id`,
    [id]
  );

  const payments = await db.query<Record<string, unknown>>(
    `SELECT amount::text, method, to_char(created_at,'YYYY-MM-DD') AS paid_on
       FROM payments WHERE reference_type='PURCHASE' AND reference_id=$1 ORDER BY created_at`,
    [id]
  );

  return {
    purchase: {
      id: num(purchase.id),
      voucher_no: String(purchase.voucher_no),
      invoice_no: String(purchase.invoice_no),
      supplier_id: num(purchase.supplier_id),
      supplier_name: String(purchase.supplier_name),
      supplier_phone: (purchase.supplier_phone as string) ?? null,
      supplier_gstin: (purchase.supplier_gstin as string) ?? null,
      supplier_address: (purchase.supplier_address as string) ?? null,
      purchase_date: String(purchase.purchase_date_str),
      due_date: (purchase.due_date_str as string) ?? null,
      subtotal: num(purchase.subtotal),
      discount: num(purchase.discount),
      tax_amount: num(purchase.tax_amount),
      total: num(purchase.total),
      paid_amount: num(purchase.paid_amount),
      balance: num(purchase.balance),
      payment_method: String(purchase.payment_method),
      status: String(purchase.status),
      notes: (purchase.notes as string) ?? null,
      created_by_name: (purchase.created_by_name as string) ?? null,
    },
    items: items.rows.map((r) => ({
      id: num(r.id),
      product_id: num(r.product_id),
      product_name: String(r.product_name),
      brand: (r.brand as string) ?? null,
      sku: (r.sku as string) ?? null,
      quantity: num(r.quantity),
      unit_cost: num(r.unit_cost),
      mrp: num(r.mrp),
      gst_rate: num(r.gst_rate),
      tax_amount: num(r.tax_amount),
      line_total: num(r.line_total),
      track_imei: Boolean(r.track_imei),
      imei_count: num(r.imei_count),
    })),
    payments: payments.rows.map((r) => ({
      amount: num(r.amount),
      method: String(r.method),
      paid_on: String(r.paid_on),
    })),
  };
}

export async function supplierOptions() {
  const db = await getDb();
  const res = await db.query<Record<string, unknown>>(
    `SELECT s.id, s.name, s.phone, s.gstin, sb.payable::text
       FROM suppliers s LEFT JOIN supplier_balances sb ON sb.supplier_id = s.id
      WHERE s.status='ACTIVE' ORDER BY s.name`
  );
  return res.rows.map((r) => ({
    id: num(r.id),
    name: String(r.name),
    phone: (r.phone as string) ?? null,
    gstin: (r.gstin as string) ?? null,
    payable: num(r.payable),
  }));
}
