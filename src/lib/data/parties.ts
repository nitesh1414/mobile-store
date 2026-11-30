import { getDb } from "@/lib/db";
import { num } from "@/lib/utils";

export async function listCustomers(params: { q?: string; page?: number; status?: string }) {
  const db = await getDb();
  const page = Math.max(1, params.page ?? 1);
  const perPage = 15;
  const offset = (page - 1) * perPage;
  const where: string[] = ["1=1"];
  const args: unknown[] = [];

  if (params.q) {
    args.push(`%${params.q}%`);
    where.push(`(c.name ILIKE $${args.length} OR c.phone ILIKE $${args.length} OR c.email ILIKE $${args.length})`);
  }
  if (params.status && params.status !== "ALL") {
    args.push(params.status);
    where.push(`c.status = $${args.length}`);
  }
  const whereSql = where.join(" AND ");

  const countRes = await db.query<{ count: string }>(
    `SELECT COUNT(*)::text AS count FROM customers c WHERE ${whereSql}`,
    args
  );

  const rows = await db.query<Record<string, unknown>>(
    `SELECT c.id, c.name, c.phone, c.email, c.address, c.dob::text, c.loyalty_points, c.status,
            cb.receivable::text,
            (SELECT COUNT(*)::int FROM sales s WHERE s.customer_id = c.id) AS purchases,
            (SELECT COALESCE(SUM(s.total),0)::text FROM sales s WHERE s.customer_id=c.id AND s.status='COMPLETED') AS lifetime
       FROM customers c
       LEFT JOIN customer_balances cb ON cb.customer_id = c.id
      WHERE ${whereSql}
      ORDER BY c.created_at DESC LIMIT ${perPage} OFFSET ${offset}`,
    args
  );

  const total = num(countRes.rows[0]?.count);
  return {
    total,
    page,
    perPage,
    totalPages: Math.max(1, Math.ceil(total / perPage)),
    rows: rows.rows.map((r) => ({
      id: num(r.id),
      name: String(r.name),
      phone: (r.phone as string) ?? null,
      email: (r.email as string) ?? null,
      address: (r.address as string) ?? null,
      dob: (r.dob as string) ?? null,
      loyalty_points: num(r.loyalty_points),
      status: String(r.status),
      receivable: Math.max(0, num(r.receivable)),
      purchases: num(r.purchases),
      lifetime: num(r.lifetime),
    })),
  };
}

export async function getCustomer(id: number) {
  const db = await getDb();
  const res = await db.query<Record<string, unknown>>(
    `SELECT c.*, cb.receivable::text FROM customers c
       LEFT JOIN customer_balances cb ON cb.customer_id = c.id WHERE c.id=$1`,
    [id]
  );
  const c = res.rows[0];
  if (!c) return null;

  const sales = await db.query<Record<string, unknown>>(
    `SELECT id, invoice_no, total::text, balance::text, payment_method, status,
            to_char(sale_date,'YYYY-MM-DD') AS sale_date
       FROM sales WHERE customer_id=$1 ORDER BY sale_date DESC LIMIT 20`,
    [id]
  );

  const payments = await db.query<Record<string, unknown>>(
    `SELECT amount::text, method, to_char(created_at,'YYYY-MM-DD') AS paid_on, reference_type
       FROM payments WHERE party_type='CUSTOMER' AND party_id=$1 ORDER BY created_at DESC LIMIT 20`,
    [id]
  );

  return {
    customer: {
      id: num(c.id),
      name: String(c.name),
      phone: (c.phone as string) ?? null,
      alt_phone: (c.alt_phone as string) ?? null,
      email: (c.email as string) ?? null,
      address: (c.address as string) ?? null,
      dob: (c.dob as string) ?? null,
      gstin: (c.gstin as string) ?? null,
      notes: (c.notes as string) ?? null,
      loyalty_points: num(c.loyalty_points),
      status: String(c.status),
      receivable: Math.max(0, num(c.receivable)),
      created_at: String(c.created_at),
    },
    sales: sales.rows.map((r) => ({
      id: num(r.id),
      invoice_no: String(r.invoice_no),
      total: num(r.total),
      balance: num(r.balance),
      payment_method: String(r.payment_method),
      status: String(r.status),
      sale_date: String(r.sale_date),
    })),
    payments: payments.rows.map((r) => ({
      amount: num(r.amount),
      method: String(r.method),
      paid_on: String(r.paid_on),
      reference_type: String(r.reference_type),
    })),
  };
}

export async function listSuppliers(params: { q?: string }) {
  const db = await getDb();
  const args: unknown[] = [];
  let where = "1=1";
  if (params.q) {
    args.push(`%${params.q}%`);
    where = `(s.name ILIKE $1 OR s.phone ILIKE $1 OR s.gstin ILIKE $1 OR s.contact_person ILIKE $1)`;
  }
  const res = await db.query<Record<string, unknown>>(
    `SELECT s.id, s.name, s.contact_person, s.phone, s.email, s.gstin, s.status, sb.payable::text,
            (SELECT COUNT(*)::int FROM purchases p WHERE p.supplier_id = s.id) AS purchases
       FROM suppliers s LEFT JOIN supplier_balances sb ON sb.supplier_id = s.id
      WHERE ${where} ORDER BY s.name`,
    args
  );
  return res.rows.map((r) => ({
    id: num(r.id),
    name: String(r.name),
    contact_person: (r.contact_person as string) ?? null,
    phone: (r.phone as string) ?? null,
    email: (r.email as string) ?? null,
    gstin: (r.gstin as string) ?? null,
    status: String(r.status),
    payable: num(r.payable),
    purchases: num(r.purchases),
  }));
}

export async function getSupplier(id: number) {
  const db = await getDb();
  const res = await db.query<Record<string, unknown>>(
    `SELECT s.*, sb.payable::text FROM suppliers s
       LEFT JOIN supplier_balances sb ON sb.supplier_id = s.id WHERE s.id=$1`,
    [id]
  );
  const s = res.rows[0];
  if (!s) return null;

  const purchases = await db.query<Record<string, unknown>>(
    `SELECT id, voucher_no, invoice_no, total::text, balance::text, status,
            to_char(purchase_date,'YYYY-MM-DD') AS purchase_date
       FROM purchases WHERE supplier_id=$1 ORDER BY purchase_date DESC LIMIT 20`,
    [id]
  );

  const payments = await db.query<Record<string, unknown>>(
    `SELECT amount::text, method, to_char(created_at,'YYYY-MM-DD') AS paid_on
       FROM payments WHERE party_type='SUPPLIER' AND party_id=$1 ORDER BY created_at DESC LIMIT 20`,
    [id]
  );

  return {
    supplier: {
      id: num(s.id),
      name: String(s.name),
      contact_person: (s.contact_person as string) ?? null,
      phone: (s.phone as string) ?? null,
      alt_phone: (s.alt_phone as string) ?? null,
      email: (s.email as string) ?? null,
      address: (s.address as string) ?? null,
      gstin: (s.gstin as string) ?? null,
      opening_balance: num(s.opening_balance),
      notes: (s.notes as string) ?? null,
      status: String(s.status),
      payable: num(s.payable),
    },
    purchases: purchases.rows.map((r) => ({
      id: num(r.id),
      voucher_no: String(r.voucher_no),
      invoice_no: String(r.invoice_no),
      total: num(r.total),
      balance: num(r.balance),
      status: String(r.status),
      purchase_date: String(r.purchase_date),
    })),
    payments: payments.rows.map((r) => ({
      amount: num(r.amount),
      method: String(r.method),
      paid_on: String(r.paid_on),
    })),
  };
}

export async function partyOptions() {
  const db = await getDb();
  const [customers, suppliers] = await Promise.all([
    db.query<{ id: number; name: string; phone: string | null }>(
      `SELECT id, name, phone FROM customers WHERE status='ACTIVE' ORDER BY name`
    ),
    db.query<{ id: number; name: string; phone: string | null }>(
      `SELECT id, name, phone FROM suppliers WHERE status='ACTIVE' ORDER BY name`
    ),
  ]);
  return { customers: customers.rows, suppliers: suppliers.rows };
}
