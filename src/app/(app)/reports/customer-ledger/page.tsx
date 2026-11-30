import Link from "next/link";
import { requireRole } from "@/lib/auth";
import { getDb } from "@/lib/db";
import { PageHeader, Card, CardHeader, StatCard, Badge, EmptyState } from "@/components/ui";
import { money, formatDate } from "@/lib/utils";
import { cn } from "@/lib/utils";

export const metadata = { title: "Customer ledger" };
export const dynamic = "force-dynamic";

export default async function CustomerLedgerPage() {
  await requireRole("ADMIN", "MANAGER");
  const db = await getDb();

  const balances = await db.query<Record<string, unknown>>(
    `SELECT c.id, c.name, c.phone, cb.receivable::text,
            (SELECT COUNT(*)::int FROM sales s WHERE s.customer_id = c.id AND s.status='COMPLETED') AS invoices,
            (SELECT COALESCE(SUM(s.total),0)::text FROM sales s WHERE s.customer_id=c.id AND s.status='COMPLETED') AS billed,
            (SELECT COALESCE(SUM(s.paid_amount),0)::text FROM sales s WHERE s.customer_id=c.id AND s.status='COMPLETED') AS paid
       FROM customers c LEFT JOIN customer_balances cb ON cb.customer_id = c.id
      ORDER BY cb.receivable DESC NULLS LAST, c.name`
  );

  const recentSales = await db.query<Record<string, unknown>>(
    `SELECT s.id, s.invoice_no, s.customer_name, s.total::text, s.balance::text,
            to_char(s.sale_date,'YYYY-MM-DD') AS sale_date, s.payment_method
       FROM sales s WHERE s.status='COMPLETED' AND s.balance > 0
      ORDER BY s.sale_date DESC LIMIT 15`
  );

  const totalReceivable = balances.rows.reduce((s, r) => s + Math.max(0, Number(r.receivable ?? 0)), 0);
  const totalBilled = balances.rows.reduce((s, r) => s + Number(r.billed ?? 0), 0);
  const withDues = balances.rows.filter((r) => Number(r.receivable) > 0).length;

  return (
    <div>
      <PageHeader
        eyebrow="Reports"
        title="Customer ledger"
        description="Outstanding receivables by customer with full billing history."
      />

      <div className="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <StatCard label="Total receivable" value={money(totalReceivable)} tone="red" hint="Outstanding across customers" />
        <StatCard label="Lifetime billed" value={money(totalBilled)} tone="brand" />
        <StatCard label="Customers with dues" value={String(withDues)} tone="amber" hint={`${balances.rows.length} total customers`} />
      </div>

      <div className="mt-4 grid grid-cols-1 gap-4 xl:grid-cols-[1.15fr_1fr]">
        <Card>
          <CardHeader title="Customer balances" />
          <div className="table-wrap">
            <table className="data-table">
              <thead>
                <tr>
                  <th>Customer</th>
                  <th className="text-center">Invoices</th>
                  <th className="text-right">Billed</th>
                  <th className="text-right">Paid</th>
                  <th className="text-right">Receivable</th>
                </tr>
              </thead>
              <tbody>
                {balances.rows.map((r) => {
                  const due = Math.max(0, Number(r.receivable ?? 0));
                  return (
                    <tr key={String(r.id)}>
                      <td>
                        <Link href={`/customers/${r.id}`} className="font-medium text-ink-800 hover:text-brand-700">
                          {String(r.name)}
                        </Link>
                        <span className="block text-[11px] text-ink-400">{(r.phone as string) ?? "—"}</span>
                      </td>
                      <td className="text-center">{String(r.invoices)}</td>
                      <td className="text-right tabular-nums">{money(r.billed as string)}</td>
                      <td className="text-right tabular-nums text-emerald-600">{money(r.paid as string)}</td>
                      <td className={cn("text-right font-semibold tabular-nums", due > 0 ? "text-red-600" : "text-ink-300")}>
                        {due > 0 ? money(due) : "—"}
                      </td>
                    </tr>
                  );
                })}
              </tbody>
            </table>
          </div>
        </Card>

        <Card>
          <CardHeader title="Unpaid invoices" subtitle="Oldest dues first to chase" />
          {recentSales.rows.length === 0 ? (
            <EmptyState title="No outstanding invoices" description="Every invoice is fully paid." />
          ) : (
            <ul className="divide-y divide-ink-100">
              {recentSales.rows.map((s) => (
                <li key={String(s.id)} className="flex items-center justify-between gap-3 px-5 py-3">
                  <div className="min-w-0">
                    <Link href={`/sales/${s.id}`} className="text-[13px] font-semibold text-brand-700 hover:underline">
                      {String(s.invoice_no)}
                    </Link>
                    <p className="truncate text-[11.5px] text-ink-500">
                      {String(s.customer_name)} · {formatDate(s.sale_date as string)}
                    </p>
                  </div>
                  <div className="text-right">
                    <p className="text-[13px] font-semibold text-red-600">{money(s.balance as string)}</p>
                    <p className="text-[11px] text-ink-400">of {money(s.total as string)}</p>
                  </div>
                </li>
              ))}
            </ul>
          )}
        </Card>
      </div>
    </div>
  );
}
