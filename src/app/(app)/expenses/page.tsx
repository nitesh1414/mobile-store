import Link from "next/link";
import { Wallet, Search, Plus, TrendingDown } from "lucide-react";
import { requireRole } from "@/lib/auth";
import { listExpenses } from "@/lib/data/finance";
import { PageHeader, Card, CardHeader, Badge, EmptyState, StatCard } from "@/components/ui";
import { Pagination } from "@/components/pagination";
import { ExpenseForm } from "@/components/finance/expense-form";
import { money, formatDate, titleCase } from "@/lib/utils";

export const metadata = { title: "Expenses" };
export const dynamic = "force-dynamic";

export default async function ExpensesPage({
  searchParams,
}: {
  searchParams: Promise<Record<string, string | undefined>>;
}) {
  await requireRole("ADMIN", "MANAGER");
  const sp = await searchParams;
  const data = await listExpenses({
    q: sp.q,
    from: sp.from,
    to: sp.to,
    page: sp.page ? Number(sp.page) : 1,
  });
  const monthTotal = data.byCategory.reduce((s, c) => s + c.total, 0);

  return (
    <div>
      <PageHeader
        eyebrow="Finance"
        title="Expenses"
        description="Rent, salaries, utilities and every other operating cost in one ledger."
      />

      <div className="mb-4 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <StatCard label="This month" value={money(monthTotal)} icon={<Wallet />} tone="amber" hint="Operating spend" />
        <StatCard label="Filtered total" value={money(data.totalValue)} icon={<TrendingDown />} tone="slate" hint={`${data.total} entries`} />
        <StatCard
          label="Largest category"
          value={data.byCategory[0]?.category ?? "—"}
          hint={data.byCategory[0] ? money(data.byCategory[0].total) : "No expenses"}
          tone="brand"
        />
      </div>

      <div className="grid grid-cols-1 gap-4 xl:grid-cols-[1fr_360px]">
        <Card>
          <div className="flex flex-wrap items-center justify-between gap-3 border-b border-ink-100 px-5 py-3.5">
            <span className="text-[12.5px] text-ink-500">
              <b className="text-ink-900">{data.total}</b> expense entries
            </span>
            <form action="/expenses" className="flex flex-wrap items-center gap-2">
              <div className="relative">
                <Search className="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-ink-400" />
                <input type="search" name="q" defaultValue={sp.q} placeholder="Search…" className="field h-9 w-[170px] pl-9 text-[13px]" />
              </div>
              <input type="date" name="from" defaultValue={sp.from} className="field h-9 w-[140px] text-[12.5px]" />
              <input type="date" name="to" defaultValue={sp.to} className="field h-9 w-[140px] text-[12.5px]" />
              <button type="submit" className="btn-secondary btn-sm">Filter</button>
            </form>
          </div>

          {data.rows.length === 0 ? (
            <EmptyState title="No expenses recorded" description="Add your first expense using the form." icon={<Wallet />} />
          ) : (
            <>
              <div className="table-wrap">
                <table className="data-table">
                  <thead>
                    <tr>
                      <th>Date</th>
                      <th>Category</th>
                      <th>Method</th>
                      <th>Note</th>
                      <th>Logged by</th>
                      <th className="text-right">Amount</th>
                    </tr>
                  </thead>
                  <tbody>
                    {data.rows.map((e) => (
                      <tr key={e.id}>
                        <td className="whitespace-nowrap text-[12.5px] text-ink-500">{formatDate(e.expense_date)}</td>
                        <td>
                          <Badge tone="amber">{e.category}</Badge>
                        </td>
                        <td className="text-[12.5px]">{titleCase(e.method)}</td>
                        <td className="max-w-[220px] truncate text-[12.5px] text-ink-500">{e.note ?? "—"}</td>
                        <td className="text-[12.5px] text-ink-500">{e.created_by ?? "—"}</td>
                        <td className="whitespace-nowrap text-right font-semibold tabular-nums text-ink-900">
                          {money(e.amount)}
                        </td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              </div>
              <Pagination page={data.page} totalPages={data.totalPages} total={data.total} basePath="/expenses" params={{ q: sp.q, from: sp.from, to: sp.to }} />
            </>
          )}
        </Card>

        <div className="space-y-4">
          <Card>
            <CardHeader title="Add expense" subtitle="Quick entry" />
            <div className="p-5">
              <ExpenseForm />
            </div>
          </Card>
          <Card>
            <CardHeader title="This month by category" />
            <ul className="divide-y divide-ink-100">
              {data.byCategory.length === 0 && (
                <li className="px-5 py-4 text-center text-[12.5px] text-ink-500">No expenses this month.</li>
              )}
              {data.byCategory.map((c) => {
                const pct = monthTotal > 0 ? (c.total / monthTotal) * 100 : 0;
                return (
                  <li key={c.category} className="px-5 py-3">
                    <div className="mb-1 flex items-center justify-between text-[12.5px]">
                      <span className="font-medium text-ink-800">{c.category}</span>
                      <span className="tabular-nums text-ink-600">{money(c.total)}</span>
                    </div>
                    <div className="h-1.5 overflow-hidden rounded-full bg-ink-100">
                      <div className="h-full rounded-full bg-brand-500" style={{ width: `${pct}%` }} />
                    </div>
                  </li>
                );
              })}
            </ul>
          </Card>
        </div>
      </div>
    </div>
  );
}
