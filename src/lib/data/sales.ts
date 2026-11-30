import { getDb } from "@/lib/db";
import { num } from "@/lib/utils";

export async function listSales(params: {
  q?: string;
  page?: number;
  perPage?: number;
  status?: string;
  method?: string;
  from?: string;
  to?: string;
}) {
  const db = await getDb();
  const page = Math.max(1, params.page ?? 1);
  const perPage = 20;
  const offset = (page - 1) * perPage;

  const where: string[] = ["1=1"];
  const args: unknown[] = [];

  if (params.q) {
    args.push(`%${params.q}%`);
    where.push(`(s.invoice_no ILIKE $${args.length} OR s.customer_name ILIKE $${args.length}
      OR s.customer_phone ILIKE $${args.length})`);
  }
  if (params.status && params.status !== "ALL") {
    args.push(params.status);
    where.push(`s.status = $${args.length}`);
  }
  if (params.method && params.method !== "ALL") {
    args.push(params.method);
    where.push(`s.payment_method = $${args.length}`);
  }
  if (params.from) {
    args.push(params.from);
    where.push(`s.sale_date >= $${args.length}`);
  }
  if (params.to) {
    args.push(params.to);
    where.push(`s.sale_date <= $${args.length}`);
  }
  const whereSql = where.join(" AND ");

  const countRes = await db.query<{ count: string; total: string }>(
    `SELECT COUNT(*)::text AS count, COALESCE(SUM(s.total),0)::text AS total FROM sales s WHERE ${whereSql}`,
    args
  );

  const rows = await db.query<Record<string, unknown>>(
    `SELECT s.id, s.invoice_no, s.customer_name, s.customer_phone, s.total::text, s.paid_amount::text,
            s.balance::text, s.payment_method, s.status, to_char(s.sale_date,'YYYY-MM-DD') AS sale_date,
            u.name AS salesman,
            (SELECT COUNT(*)::int FROM sale_items si WHERE si.sale_id = s.id) AS items
       FROM sales s
       LEFT JOIN users u ON u.id = s.salesman_id
      WHERE ${whereSql}
      ORDER BY s.created_at DESC
      LIMIT ${perPage} OFFSET ${offset}`,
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
      invoice_no: String(r.invoice_no),
      customer_name: String(r.customer_name),
      customer_phone: (r.customer_phone as string) ?? null,
      total: num(r.total),
      paid_amount: num(r.paid_amount),
      balance: num(r.balance),
      payment_method: String(r.payment_method),
      status: String(r.status),
      sale_date: String(r.sale_date),
      salesman: (r.salesman as string) ?? null,
      items: num(r.items),
    })),
  };
}

export async function getSale(id: number) {
  const db = await getDb();
  const saleRes = await db.query<Record<string, unknown>>(
    `SELECT s.*, u.name AS salesman_name, c.address AS customer_address, c.phone AS customer_phone_2,
            c.gstin AS customer_gstin, f.name AS finance_company,
            to_char(s.sale_date,'YYYY-MM-DD') AS sale_date_str
       FROM sales s
       LEFT JOIN users u ON u.id = s.salesman_id
       LEFT JOIN customers c ON c.id = s.customer_id
       LEFT JOIN finance_companies f ON f.id = s.finance_company_id
      WHERE s.id = $1`,
    [id]
  );
  const sale = saleRes.rows[0];
  if (!sale) return null;

  const itemsRes = await db.query<Record<string, unknown>>(
    `SELECT si.*, p.sku, p.hsn_code, b.name AS brand
       FROM sale_items si
       LEFT JOIN products p ON p.id = si.product_id
       LEFT JOIN brands b ON b.id = p.brand_id
      WHERE si.sale_id = $1 ORDER BY si.id`,
    [id]
  );

  const paymentsRes = await db.query<Record<string, unknown>>(
    `SELECT amount::text, method, to_char(created_at,'YYYY-MM-DD') AS paid_on
       FROM payments WHERE reference_type='SALE' AND reference_id=$1 ORDER BY created_at`,
    [id]
  );

  return {
    sale: {
      id: num(sale.id),
      invoice_no: String(sale.invoice_no),
      customer_name: String(sale.customer_name),
      customer_phone: (sale.customer_phone as string) ?? null,
      customer_address: (sale.customer_address as string) ?? null,
      customer_gstin: (sale.customer_gstin as string) ?? null,
      salesman_name: (sale.salesman_name as string) ?? null,
      sale_date: String(sale.sale_date_str),
      subtotal: num(sale.subtotal),
      discount: num(sale.discount),
      tax_amount: num(sale.tax_amount),
      total: num(sale.total),
      paid_amount: num(sale.paid_amount),
      balance: num(sale.balance),
      payment_method: String(sale.payment_method),
      status: String(sale.status),
      notes: (sale.notes as string) ?? null,
      finance_company: (sale.finance_company as string) ?? null,
      down_payment: num(sale.down_payment),
      emi_amount: num(sale.emi_amount),
      emi_months: sale.emi_months ? num(sale.emi_months) : null,
      cancel_reason: (sale.cancel_reason as string) ?? null,
    },
    items: itemsRes.rows.map((r) => ({
      id: num(r.id),
      product_name: String(r.product_name),
      imei: (r.imei as string) ?? null,
      color: (r.color as string) ?? null,
      sku: (r.sku as string) ?? null,
      hsn_code: (r.hsn_code as string) ?? null,
      brand: (r.brand as string) ?? null,
      quantity: num(r.quantity),
      unit_price: num(r.unit_price),
      discount: num(r.discount),
      gst_rate: num(r.gst_rate),
      tax_amount: num(r.tax_amount),
      line_total: num(r.line_total),
      cost_price: num(r.cost_price),
    })),
    payments: paymentsRes.rows.map((r) => ({
      amount: num(r.amount),
      method: String(r.method),
      paid_on: String(r.paid_on),
    })),
  };
}

export type SaleDetail = NonNullable<Awaited<ReturnType<typeof getSale>>>;
