import Link from "next/link";
import { requireRole } from "@/lib/auth";
import { getDb } from "@/lib/db";
import { PageHeader, Card, CardHeader, StatCard, EmptyState } from "@/components/ui";
import { money, formatDate, cn } from "@/lib/utils";

export const metadata = { title: "Supplier ledger" };
export const dynamic = "force-dynamic";

export default async function SupplierLedgerPage() {
  await requireRole("ADMIN", "MANAGER");
  const db = await getDb();

  const rows = await db.query<Record<string, unknown>>(
    `SELECT s.id, s.name, s.phone, s.gstin, sb.payable::text,
            (SELECT COUNT(*)::int FROM purchases p WHERE p.supplier_id = s.id AND p.status='COMPLETED') AS vouchers,
            (SELECT COALESCE(SUM(p.total),0)::text FROM purchases p WHERE p.supplier_id = s.id AND p.status='COMPLETED') AS purchased,
            (SELECT COALESCE(SUM(p.paid_amount),0)::text FROM purchases p WHERE p.supplier_id = s.id AND p.status='COMPLETED') AS paid
       FROM suppliers s LEFT JOIN supplier_balances sb ON sb.supplier_id = s.id
      ORDER BY sb.payable DESC NULLS LAST, s.name`
  );

  const dueVouchers = await db.query<Record<string, unknown>>(
    `SELECT p.id, p.voucher_no, p.invoice_no, s.name AS supplier, p.balance::text,
            to_char(p.purchase_date,'YYYY-MM-DD') AS purchase_date, to_char(p.due_date,'YYYY-MM-DD') AS due_date
       FROM purchases p JOIN suppliers s ON s.id = p.supplier_id
      WHERE p.status='COMPLETED' AND p.balance > 0
      ORDER BY p.purchase_date LIMIT 15`
  );

  const totalPayable = rows.rows.reduce((s, r) => s + Math.max(0, Number(r.payable ?? 0)), 0);
  const totalPurchased = rows.rows.reduce((s, r) => s + Number(r.purchased ?? 0), 0);
  const today = new Date().toISOString().slice(0, 10);

  return (
    <div>
      <PageHeader
        eyebrow="Reports"
        title="Supplier ledger"
        description="Payables ageing and settlement history for every vendor."
      />

      <div className="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <StatCard label="Total payable" value={money(totalPayable)} tone="red" />
        <StatCard label="Total purchased" value={money(totalPurchased)} tone="brand" />
        <StatCard label="Unsettled vouchers" value={String(dueVouchers.rows.length)} tone="amber" />
      </div>

      <div className="mt-4 grid grid-cols-1 gap-4 xl:grid-cols-[1.15fr_1fr]">
        <Card>
          <CardHeader title="Supplier balances" />
          <div className="table-wrap">
            <table className="data-table">
              <thead>
                <tr>
                  <th>Supplier</th>
                  <th className="text-center">Vouchers</th>
                  <th className="text-right">Purchased</th>
                  <th className="text-right">Paid</th>
                  <th className="text-right">Payable</th>
                </tr>
              </thead>
              <tbody>
                {rows.rows.map((r) => {
                  const due = Math.max(0, Number(r.payable ?? 0));
                  return (
                    <tr key={String(r.id)}>
                      <td>
                        <Link href={`/suppliers/${r.id}`} className="font-medium text-ink-800 hover:text-brand-700">
                          {String(r.name)}
                        </Link>
                        <span className="block text-[11px] text-ink-400">{(r.gstin as string) ?? "—"}</span>
                      </td>
                      <td className="text-center">{String(r.vouchers)}</td>
                      <td className="text-right tabular-nums">{money(r.purchased as string)}</td>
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
          <CardHeader title="Bills to settle" subtitle="With due dates" />
          {dueVouchers.rows.length === 0 ? (
            <EmptyState title="No pending bills" description="All purchases are settled." />
          ) : (
            <ul className="divide-y divide-ink-100">
              {dueVouchers.rows.map((p) => {
                const overdue = p.due_date && String(p.due_date) < today;
                return (
                  <li key={String(p.id)} className="flex items-center justify-between gap-3 px-5 py-3">
                    <div className="min-w-0">
                      <Link href={`/purchases/${p.id}`} className="text-[13px] font-semibold text-brand-700 hover:underline">
                        {String(p.voucher_no)}
                      </Link>
                      <p className="truncate text-[11.5px] text-ink-500">
                        {String(p.supplier)} · inv {String(p.invoice_no)}
                      </p>
                    </div>
                    <div className="text-right">
                      <p className="text-[13px] font-semibold text-red-600">{money(p.balance as string)}</p>
                      <p className={cn("text-[11px]", overdue ? "font-semibold text-amber-600" : "text-ink-400")}>
                        {overdue ? "Overdue" : "Due"} {formatDate(p.due_date as string)}
                      </p>
                    </div>
                  </li>
                );
              })}
            </ul>
          )}
        </Card>
      </div>
    </div>
  );
}
