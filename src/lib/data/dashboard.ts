import { getDb } from "@/lib/db";
import { num } from "@/lib/utils";

async function scalar(sql: string, params: unknown[] = []): Promise<number> {
  const db = await getDb();
  const res = await db.query<{ v: string | number | null }>(sql, params);
  return num(res.rows[0]?.v);
}

export type DashboardData = Awaited<ReturnType<typeof loadDashboard>>;

export async function loadDashboard() {
  const db = await getDb();

  const [
    todaySales,
    todayCount,
    monthSales,
    monthProfit,
    yesterdaySales,
    stockValue,
    inStockUnits,
    lowStockCount,
    customerCount,
    supplierPayable,
    receivable,
    expenseMonth,
  ] = await Promise.all([
    scalar(`SELECT COALESCE(SUM(total),0) AS v FROM sales WHERE status='COMPLETED' AND sale_date = CURRENT_DATE`),
    scalar(`SELECT COUNT(*) AS v FROM sales WHERE status='COMPLETED' AND sale_date = CURRENT_DATE`),
    scalar(
      `SELECT COALESCE(SUM(total),0) AS v FROM sales WHERE status='COMPLETED'
        AND sale_date >= date_trunc('month', CURRENT_DATE)`
    ),
    scalar(
      `SELECT COALESCE(SUM(si.line_total - si.cost_price * si.quantity),0) AS v
         FROM sale_items si JOIN sales s ON s.id = si.sale_id
        WHERE s.status='COMPLETED' AND s.sale_date >= date_trunc('month', CURRENT_DATE)`
    ),
    scalar(`SELECT COALESCE(SUM(total),0) AS v FROM sales WHERE status='COMPLETED' AND sale_date = CURRENT_DATE - 1`),
    scalar(
      `SELECT
         COALESCE((SELECT SUM(cost_price) FROM stock_units WHERE status='IN_STOCK'),0)
       + COALESCE((SELECT SUM(sm.quantity * sm.unit_cost) FROM stock_movements sm
            JOIN products p ON p.id = sm.product_id WHERE p.track_imei = false),0) AS v`
    ),
    scalar(`SELECT COUNT(*) AS v FROM stock_units WHERE status='IN_STOCK'`),
    scalar(
      `SELECT COUNT(*) AS v FROM product_stock ps
         JOIN products p ON p.id = ps.product_id
        WHERE ps.quantity <= p.reorder_level AND p.status='ACTIVE'`
    ),
    scalar(`SELECT COUNT(*) AS v FROM customers WHERE status='ACTIVE'`),
    scalar(`SELECT COALESCE(SUM(payable),0) AS v FROM supplier_balances`),
    scalar(`SELECT COALESCE(SUM(receivable),0) AS v FROM customer_balances`),
    scalar(
      `SELECT COALESCE(SUM(amount),0) AS v FROM expenses
        WHERE expense_date >= date_trunc('month', CURRENT_DATE)`
    ),
  ]);

  /* 14-day sales trend */
  const trend = await db.query<{ day: string; total: string; orders: string }>(
    `SELECT to_char(d.day,'YYYY-MM-DD') AS day,
            COALESCE(SUM(s.total),0)::text AS total,
            COUNT(s.id)::text AS orders
       FROM generate_series(CURRENT_DATE - 13, CURRENT_DATE, interval '1 day') AS d(day)
       LEFT JOIN sales s ON s.sale_date = d.day::date AND s.status='COMPLETED'
      GROUP BY d.day ORDER BY d.day`
  );

  const topProducts = await db.query<{
    name: string;
    qty: string;
    revenue: string;
  }>(
    `SELECT si.product_name AS name, SUM(si.quantity)::text AS qty, SUM(si.line_total)::text AS revenue
       FROM sale_items si JOIN sales s ON s.id = si.sale_id
      WHERE s.status='COMPLETED' AND s.sale_date >= CURRENT_DATE - 30
      GROUP BY si.product_name ORDER BY SUM(si.line_total) DESC LIMIT 5`
  );

  const recentSales = await db.query<{
    id: number;
    invoice_no: string;
    customer_name: string;
    total: string;
    payment_method: string;
    sale_date: string;
    status: string;
    items: string;
  }>(
    `SELECT s.id, s.invoice_no, s.customer_name, s.total::text, s.payment_method,
            to_char(s.sale_date,'YYYY-MM-DD') AS sale_date, s.status,
            (SELECT COUNT(*)::text FROM sale_items si WHERE si.sale_id = s.id) AS items
       FROM sales s ORDER BY s.created_at DESC LIMIT 6`
  );

  const lowStock = await db.query<{
    id: number;
    name: string;
    quantity: string;
    reorder_level: number;
    type: string;
    brand: string | null;
  }>(
    `SELECT p.id, p.name, ps.quantity::text, p.reorder_level, p.type, b.name AS brand
       FROM product_stock ps
       JOIN products p ON p.id = ps.product_id
       LEFT JOIN brands b ON b.id = p.brand_id
      WHERE ps.quantity <= p.reorder_level AND p.status='ACTIVE'
      ORDER BY (ps.quantity - p.reorder_level) ASC, ps.quantity ASC LIMIT 6`
  );

  const activity = await db.query<{
    id: number;
    user_name: string | null;
    action: string;
    entity_type: string | null;
    detail: string | null;
    created_at: string;
  }>(
    `SELECT id, user_name, action, entity_type, detail, created_at::text
       FROM activity_log ORDER BY created_at DESC LIMIT 6`
  );

  const paymentMix = await db.query<{ method: string; total: string }>(
    `SELECT payment_method AS method, SUM(total)::text AS total
       FROM sales WHERE status='COMPLETED' AND sale_date >= CURRENT_DATE - 30
      GROUP BY payment_method ORDER BY SUM(total) DESC`
  );

  const categorySplit = await db.query<{ type: string; total: string }>(
    `SELECT p.type, SUM(si.line_total)::text AS total
       FROM sale_items si
       JOIN products p ON p.id = si.product_id
       JOIN sales s ON s.id = si.sale_id
      WHERE s.status='COMPLETED' AND s.sale_date >= CURRENT_DATE - 30
      GROUP BY p.type`
  );

  const monthlyTrend = await db.query<{ month: string; revenue: string; orders: string; profit: string }>(
    `SELECT to_char(date_trunc('month', s.sale_date),'YYYY-MM') AS month,
            SUM(s.total)::text AS revenue,
            COUNT(*)::text AS orders,
            COALESCE(SUM(si.profit),0)::text AS profit
       FROM sales s
       LEFT JOIN (SELECT sale_id, SUM(line_total - cost_price*quantity) AS profit FROM sale_items GROUP BY sale_id) si
         ON si.sale_id = s.id
      WHERE s.status='COMPLETED' AND s.sale_date >= date_trunc('month', CURRENT_DATE) - interval '5 months'
      GROUP BY 1 ORDER BY 1`
  );

  const todayBreakdown = await db.query<{
    method: string;
    total: string;
  }>(
    `SELECT payment_method AS method, COALESCE(SUM(total),0)::text AS total
       FROM sales WHERE status='COMPLETED' AND sale_date = CURRENT_DATE
      GROUP BY payment_method ORDER BY SUM(total) DESC`
  );

  const dueToday = await scalar(
    `SELECT COALESCE(SUM(balance),0) AS v FROM sales WHERE status='COMPLETED' AND balance > 0`
  );

  const deltaPct =
    yesterdaySales > 0 ? ((todaySales - yesterdaySales) / yesterdaySales) * 100 : todaySales > 0 ? 100 : 0;

  return {
    todaySales,
    todayCount,
    monthSales,
    monthProfit,
    yesterdaySales,
    stockValue,
    inStockUnits,
    lowStockCount,
    customerCount,
    supplierPayable,
    receivable,
    expenseMonth,
    trend: trend.rows.map((r) => ({ day: r.day, total: num(r.total), orders: num(r.orders) })),
    topProducts: topProducts.rows.map((r) => ({
      name: r.name,
      qty: num(r.qty),
      revenue: num(r.revenue),
    })),
    recentSales: recentSales.rows.map((r) => ({ ...r, total: num(r.total), items: num(r.items) })),
    lowStock: lowStock.rows.map((r) => ({ ...r, quantity: num(r.quantity) })),
    activity: activity.rows,
    paymentMix: paymentMix.rows.map((r) => ({ method: r.method, total: num(r.total) })),
    categorySplit: categorySplit.rows.map((r) => ({ type: r.type, total: num(r.total) })),
    monthlyTrend: monthlyTrend.rows.map((r) => ({
      month: r.month,
      revenue: num(r.revenue),
      orders: num(r.orders),
      profit: num(r.profit),
    })),
    todayBreakdown: todayBreakdown.rows.map((r) => ({ method: r.method, total: num(r.total) })),
    dueToday,
    deltaPct,
  };
}

export async function lowStockAlertCount(): Promise<number> {
  return scalar(
    `SELECT COUNT(*) AS v FROM product_stock ps
       JOIN products p ON p.id = ps.product_id
      WHERE ps.quantity <= p.reorder_level AND p.status='ACTIVE'`
  );
}

export async function getSettings(): Promise<Record<string, string>> {
  const db = await getDb();
  const res = await db.query<{ key: string; value: string }>(`SELECT key, value FROM settings`);
  const out: Record<string, string> = {};
  for (const row of res.rows) out[row.key] = row.value;
  return out;
}
