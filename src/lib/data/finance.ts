import { getDb } from "@/lib/db";
import { num } from "@/lib/utils";

export async function listPayments(params: { direction?: string; q?: string; page?: number }) {
  const db = await getDb();
  const page = Math.max(1, params.page ?? 1);
  const perPage = 20;
  const offset = (page - 1) * perPage;
  const where: string[] = ["1=1"];
  const args: unknown[] = [];

  if (params.direction && params.direction !== "ALL") {
    args.push(params.direction);
    where.push(`pm.direction = $${args.length}`);
  }
  if (params.q) {
    args.push(`%${params.q}%`);
    where.push(`(c.name ILIKE $${args.length} OR s.name ILIKE $${args.length}
      OR pm.note ILIKE $${args.length} OR pm.cheque_no ILIKE $${args.length})`);
  }
  const whereSql = where.join(" AND ");

  const countRes = await db.query<{ count: string; inflow: string; outflow: string }>(
    `SELECT COUNT(*)::text AS count,
            COALESCE(SUM(CASE WHEN pm.direction='IN' THEN pm.amount ELSE 0 END),0)::text AS inflow,
            COALESCE(SUM(CASE WHEN pm.direction='OUT' THEN pm.amount ELSE 0 END),0)::text AS outflow
       FROM payments pm
       LEFT JOIN customers c ON pm.party_type='CUSTOMER' AND c.id = pm.party_id
       LEFT JOIN suppliers s ON pm.party_type='SUPPLIER' AND s.id = pm.party_id
      WHERE ${whereSql}`,
    args
  );

  const rows = await db.query<Record<string, unknown>>(
    `SELECT pm.id, pm.direction, pm.party_type, pm.reference_type, pm.amount::text, pm.method,
            pm.cheque_no, pm.note, to_char(pm.created_at,'YYYY-MM-DD HH24:MI') AS paid_at,
            COALESCE(c.name, s.name) AS party_name
       FROM payments pm
       LEFT JOIN customers c ON pm.party_type='CUSTOMER' AND c.id = pm.party_id
       LEFT JOIN suppliers s ON pm.party_type='SUPPLIER' AND s.id = pm.party_id
      WHERE ${whereSql}
      ORDER BY pm.created_at DESC LIMIT ${perPage} OFFSET ${offset}`,
    args
  );

  const total = num(countRes.rows[0]?.count);
  return {
    total,
    inflow: num(countRes.rows[0]?.inflow),
    outflow: num(countRes.rows[0]?.outflow),
    page,
    perPage,
    totalPages: Math.max(1, Math.ceil(total / perPage)),
    rows: rows.rows.map((r) => ({
      id: num(r.id),
      direction: String(r.direction),
      party_type: String(r.party_type),
      reference_type: String(r.reference_type),
      amount: num(r.amount),
      method: String(r.method),
      cheque_no: (r.cheque_no as string) ?? null,
      note: (r.note as string) ?? null,
      paid_at: String(r.paid_at),
      party_name: (r.party_name as string) ?? "—",
    })),
  };
}

export async function listExpenses(params: { q?: string; page?: number; from?: string; to?: string }) {
  const db = await getDb();
  const page = Math.max(1, params.page ?? 1);
  const perPage = 20;
  const offset = (page - 1) * perPage;
  const where: string[] = ["1=1"];
  const args: unknown[] = [];
  if (params.q) {
    args.push(`%${params.q}%`);
    where.push(`(e.category ILIKE $${args.length} OR e.note ILIKE $${args.length})`);
  }
  if (params.from) {
    args.push(params.from);
    where.push(`e.expense_date >= $${args.length}`);
  }
  if (params.to) {
    args.push(params.to);
    where.push(`e.expense_date <= $${args.length}`);
  }
  const whereSql = where.join(" AND ");

  const [countRes, rows, byCategory] = await Promise.all([
    db.query<{ count: string; total: string }>(
      `SELECT COUNT(*)::text AS count, COALESCE(SUM(e.amount),0)::text AS total FROM expenses e WHERE ${whereSql}`,
      args
    ),
    db.query<Record<string, unknown>>(
      `SELECT e.id, e.category, e.amount::text, e.method, e.note, e.reference,
              to_char(e.expense_date,'YYYY-MM-DD') AS expense_date, u.name AS created_by
         FROM expenses e LEFT JOIN users u ON u.id = e.created_by
        WHERE ${whereSql} ORDER BY e.expense_date DESC, e.id DESC LIMIT ${perPage} OFFSET ${offset}`,
      args
    ),
    db.query<{ category: string; total: string }>(
      `SELECT category, SUM(amount)::text AS total FROM expenses
        WHERE expense_date >= date_trunc('month', CURRENT_DATE)
        GROUP BY category ORDER BY SUM(amount) DESC`
    ),
  ]);

  const total = num(countRes.rows[0]?.count);
  return {
    total,
    totalValue: num(countRes.rows[0]?.total),
    page,
    perPage,
    totalPages: Math.max(1, Math.ceil(total / perPage)),
    byCategory: byCategory.rows.map((r) => ({ category: r.category, total: num(r.total) })),
    rows: rows.rows.map((r) => ({
      id: num(r.id),
      category: String(r.category),
      amount: num(r.amount),
      method: String(r.method),
      note: (r.note as string) ?? null,
      reference: (r.reference as string) ?? null,
      expense_date: String(r.expense_date),
      created_by: (r.created_by as string) ?? null,
    })),
  };
}

/* ------------------------------------------------------------------ */
/* Reports                                                            */
/* ------------------------------------------------------------------ */
export async function salesReport(from: string, to: string) {
  const db = await getDb();
  const totals = await db.query<Record<string, unknown>>(
    `SELECT COUNT(*)::text AS invoices, COALESCE(SUM(total),0)::text AS revenue,
            COALESCE(SUM(discount),0)::text AS discounts, COALESCE(SUM(tax_amount),0)::text AS tax,
            COALESCE(SUM(paid_amount),0)::text AS collected,
            COALESCE(SUM(balance),0)::text AS outstanding,
            COALESCE(SUM(si.cost),0)::text AS cost
       FROM sales s
       LEFT JOIN (SELECT sale_id, SUM(cost_price * quantity) AS cost FROM sale_items GROUP BY sale_id) si
         ON si.sale_id = s.id
      WHERE s.status='COMPLETED' AND s.sale_date BETWEEN $1 AND $2`,
    [from, to]
  );

  const daily = await db.query<Record<string, unknown>>(
    `SELECT to_char(sale_date,'YYYY-MM-DD') AS day, COUNT(*)::text AS invoices,
            SUM(total)::text AS revenue
       FROM sales WHERE status='COMPLETED' AND sale_date BETWEEN $1 AND $2
      GROUP BY sale_date ORDER BY sale_date`,
    [from, to]
  );

  const byMethod = await db.query<Record<string, unknown>>(
    `SELECT payment_method AS method, COUNT(*)::text AS invoices, SUM(total)::text AS total
       FROM sales WHERE status='COMPLETED' AND sale_date BETWEEN $1 AND $2
      GROUP BY payment_method ORDER BY SUM(total) DESC`,
    [from, to]
  );

  const byStaff = await db.query<Record<string, unknown>>(
    `SELECT u.name AS staff, COUNT(s.id)::text AS invoices, SUM(s.total)::text AS total
       FROM sales s JOIN users u ON u.id = s.salesman_id
      WHERE s.status='COMPLETED' AND s.sale_date BETWEEN $1 AND $2
      GROUP BY u.name ORDER BY SUM(s.total) DESC`,
    [from, to]
  );

  const topProducts = await db.query<Record<string, unknown>>(
    `SELECT si.product_name AS name, SUM(si.quantity)::text AS qty,
            SUM(si.line_total)::text AS revenue,
            SUM(si.line_total - si.cost_price*si.quantity)::text AS profit
       FROM sale_items si JOIN sales s ON s.id = si.sale_id
      WHERE s.status='COMPLETED' AND s.sale_date BETWEEN $1 AND $2
      GROUP BY si.product_name ORDER BY SUM(si.line_total) DESC LIMIT 10`,
    [from, to]
  );

  return {
    totals: {
      invoices: num(totals.rows[0]?.invoices),
      revenue: num(totals.rows[0]?.revenue),
      discounts: num(totals.rows[0]?.discounts),
      tax: num(totals.rows[0]?.tax),
      collected: num(totals.rows[0]?.collected),
      outstanding: num(totals.rows[0]?.outstanding),
      cost: num(totals.rows[0]?.cost),
    },
    daily: daily.rows.map((r) => ({ day: String(r.day), invoices: num(r.invoices), revenue: num(r.revenue) })),
    byMethod: byMethod.rows.map((r) => ({ method: String(r.method), invoices: num(r.invoices), total: num(r.total) })),
    byStaff: byStaff.rows.map((r) => ({ staff: String(r.staff), invoices: num(r.invoices), total: num(r.total) })),
    topProducts: topProducts.rows.map((r) => ({
      name: String(r.name),
      qty: num(r.qty),
      revenue: num(r.revenue),
      profit: num(r.profit),
    })),
  };
}

export async function gstReport(from: string, to: string) {
  const db = await getDb();
  const output = await db.query<Record<string, unknown>>(
    `SELECT si.gst_rate::text AS rate, SUM(si.line_total - si.tax_amount)::text AS taxable,
            SUM(si.tax_amount)::text AS tax
       FROM sale_items si JOIN sales s ON s.id = si.sale_id
      WHERE s.status='COMPLETED' AND s.sale_date BETWEEN $1 AND $2
      GROUP BY si.gst_rate ORDER BY si.gst_rate`,
    [from, to]
  );
  const input = await db.query<Record<string, unknown>>(
    `SELECT pi.gst_rate::text AS rate, SUM(pi.line_total)::text AS taxable,
            SUM(pi.tax_amount)::text AS tax
       FROM purchase_items pi JOIN purchases p ON p.id = pi.purchase_id
      WHERE p.status='COMPLETED' AND p.purchase_date BETWEEN $1 AND $2
      GROUP BY pi.gst_rate ORDER BY pi.gst_rate`,
    [from, to]
  );
  const hsn = await db.query<Record<string, unknown>>(
    `SELECT COALESCE(pr.hsn_code,'—') AS hsn, SUM(si.quantity)::text AS qty,
            SUM(si.line_total - si.tax_amount)::text AS taxable, SUM(si.tax_amount)::text AS tax
       FROM sale_items si
       JOIN sales s ON s.id = si.sale_id
       LEFT JOIN products pr ON pr.id = si.product_id
      WHERE s.status='COMPLETED' AND s.sale_date BETWEEN $1 AND $2
      GROUP BY pr.hsn_code ORDER BY SUM(si.tax_amount) DESC`,
    [from, to]
  );
  return {
    output: output.rows.map((r) => ({ rate: r.rate as string, taxable: num(r.taxable), tax: num(r.tax) })),
    input: input.rows.map((r) => ({ rate: r.rate as string, taxable: num(r.taxable), tax: num(r.tax) })),
    hsn: hsn.rows.map((r) => ({
      hsn: String(r.hsn),
      qty: num(r.qty),
      taxable: num(r.taxable),
      tax: num(r.tax),
    })),
  };
}

export async function profitLossReport(from: string, to: string) {
  const db = await getDb();
  const revenue = await db.query<Record<string, unknown>>(
    `SELECT COALESCE(SUM(si.line_total - si.tax_amount),0)::text AS net_revenue,
            COALESCE(SUM(si.cost_price*si.quantity),0)::text AS cogs,
            COALESCE(SUM(si.line_total - si.cost_price*si.quantity),0)::text AS gross_profit
       FROM sale_items si JOIN sales s ON s.id = si.sale_id
      WHERE s.status='COMPLETED' AND s.sale_date BETWEEN $1 AND $2`,
    [from, to]
  );
  const expenses = await db.query<Record<string, unknown>>(
    `SELECT category, COALESCE(SUM(amount),0)::text AS total FROM expenses
      WHERE expense_date BETWEEN $1 AND $2 GROUP BY category ORDER BY SUM(amount) DESC`,
    [from, to]
  );
  const monthly = await db.query<Record<string, unknown>>(
    `SELECT to_char(date_trunc('month', sale_date),'YYYY-MM') AS month,
            SUM(si.line_total - si.cost_price*si.quantity)::text AS profit
       FROM sale_items si JOIN sales s ON s.id = si.sale_id
      WHERE s.status='COMPLETED' AND s.sale_date BETWEEN $1 AND $2
      GROUP BY 1 ORDER BY 1`,
    [from, to]
  );

  const netRevenue = num(revenue.rows[0]?.net_revenue);
  const cogs = num(revenue.rows[0]?.cogs);
  const gross = num(revenue.rows[0]?.gross_profit);
  const expenseTotal = expenses.rows.reduce((s, r) => s + num(r.total), 0);

  return {
    netRevenue,
    cogs,
    gross,
    expenseTotal,
    netProfit: gross - expenseTotal,
    expenses: expenses.rows.map((r) => ({ category: String(r.category), total: num(r.total) })),
    monthly: monthly.rows.map((r) => ({ month: String(r.month), profit: num(r.profit) })),
  };
}

export async function stockValuation() {
  const db = await getDb();
  const byBrand = await db.query<Record<string, unknown>>(
    `SELECT COALESCE(b.name,'Unbranded') AS brand, p.type,
            COUNT(*)::int AS products,
            COALESCE(SUM(ps.quantity),0)::int AS quantity,
            COALESCE(SUM(ps.quantity * p.cost_price),0)::text AS cost_value,
            COALESCE(SUM(ps.quantity * p.selling_price),0)::text AS retail_value
       FROM products p
       LEFT JOIN brands b ON b.id = p.brand_id
       JOIN product_stock ps ON ps.product_id = p.id
      WHERE p.status='ACTIVE'
      GROUP BY b.name, p.type ORDER BY COALESCE(SUM(ps.quantity * p.cost_price),0) DESC`
  );
  return byBrand.rows.map((r) => ({
    brand: String(r.brand),
    type: String(r.type),
    products: num(r.products),
    quantity: num(r.quantity),
    cost_value: num(r.cost_value),
    retail_value: num(r.retail_value),
  }));
}
