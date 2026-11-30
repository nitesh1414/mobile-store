import { requireRole } from "@/lib/auth";
import { profitLossReport } from "@/lib/data/finance";
import { PageHeader, Card, CardHeader, StatCard } from "@/components/ui";
import { ReportRange } from "@/components/reports/report-tools";
import { ProfitBarChart } from "@/components/charts/report-trend-chart";
import { money, formatDate, todayISO, monthStartISO, cn, percent } from "@/lib/utils";

export const metadata = { title: "Profit & loss" };
export const dynamic = "force-dynamic";

export default async function ProfitLossPage({
  searchParams,
}: {
  searchParams: Promise<{ from?: string; to?: string }>;
}) {
  await requireRole("ADMIN", "MANAGER");
  const sp = await searchParams;
  const from = sp.from ?? new Date(new Date().getFullYear(), 0, 1).toISOString().slice(0, 10);
  const to = sp.to ?? todayISO();
  const r = await profitLossReport(from, to);
  const margin = r.netRevenue > 0 ? (r.netProfit / r.netRevenue) * 100 : 0;

  return (
    <div>
      <PageHeader
        eyebrow="Reports"
        title="Profit & loss"
        description={`Trading account from ${formatDate(from)} to ${formatDate(to)} — gross margin, operating costs and net profit.`}
      >
        <ReportRange defaultFrom={from} defaultTo={to} />
      </PageHeader>

      <div className="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <StatCard label="Net revenue" value={money(r.netRevenue)} tone="brand" hint="Excluding GST" />
        <StatCard label="Cost of goods sold" value={money(r.cogs)} tone="slate" hint={`${r.netRevenue > 0 ? ((r.cogs / r.netRevenue) * 100).toFixed(1) : 0}% of revenue`} />
        <StatCard label="Gross profit" value={money(r.gross)} tone="violet" hint={`${percent(r.gross, r.netRevenue)}% margin`} />
        <StatCard label="Net profit" value={money(r.netProfit)} tone={r.netProfit >= 0 ? "green" : "red"} hint={`After ${money(r.expenseTotal)} expenses`} />
      </div>

      <div className="mt-4 grid grid-cols-1 gap-4 xl:grid-cols-[1.2fr_1fr]">
        <Card>
          <CardHeader title="Trading account" subtitle="How the profit is built" />
          <div className="p-5">
            <div className="space-y-2.5 text-[13px]">
              {[
                { label: "Net sales revenue (excl. GST)", value: r.netRevenue, strong: false },
                { label: "Less: Cost of goods sold", value: -r.cogs, strong: false },
                { label: "Gross profit", value: r.gross, strong: true },
                { label: "Less: Operating expenses", value: -r.expenseTotal, strong: false },
                { label: "Net profit", value: r.netProfit, strong: true },
              ].map((row) => (
                <div
                  key={row.label}
                  className={cn(
                    "flex items-center justify-between rounded-lg px-3 py-2",
                    row.strong ? "bg-ink-50 font-semibold text-ink-950" : "text-ink-600"
                  )}
                >
                  <span>{row.label}</span>
                  <span className={cn("tabular-nums", row.value < 0 && "text-red-600")}>
                    {row.value < 0 ? "−" : ""}
                    {money(Math.abs(row.value))}
                  </span>
                </div>
              ))}
            </div>

            <div className="mt-4 rounded-xl border border-brand-200 bg-brand-50/60 p-4">
              <div className="flex items-baseline justify-between">
                <span className="text-[12.5px] font-semibold text-brand-900">Net profit margin</span>
                <span className={cn("text-xl font-bold tabular-nums", margin >= 0 ? "text-brand-700" : "text-red-600")}>
                  {margin.toFixed(1)}%
                </span>
              </div>
            </div>
          </div>
        </Card>

        <Card>
          <CardHeader title="Expense breakdown" subtitle="Where the money went" />
          <div className="p-4">
            {r.expenses.length === 0 ? (
              <p className="py-8 text-center text-[13px] text-ink-500">No expenses logged in this period.</p>
            ) : (
              <>
                <ProfitBarChart
                  data={r.expenses.slice(0, 6).map((e) => ({ label: e.category, value: e.total }))}
                  colors={["#2549eb", "#10b981", "#f59e0b", "#8b5cf6", "#ef4444", "#06b6d4"]}
                />
                <ul className="mt-3 space-y-1.5">
                  {r.expenses.map((e) => (
                    <li key={e.category} className="flex justify-between text-[12.5px]">
                      <span className="text-ink-600">{e.category}</span>
                      <span className="font-semibold tabular-nums text-ink-900">{money(e.total)}</span>
                    </li>
                  ))}
                </ul>
              </>
            )}
          </div>
        </Card>
      </div>

      <Card className="mt-4">
        <CardHeader title="Monthly gross profit" subtitle="Trend across the selected period" />
        <div className="p-2">
          {r.monthly.length === 0 ? (
            <p className="py-8 text-center text-[13px] text-ink-500">No sales in this period.</p>
          ) : (
            <ProfitBarChart
              data={r.monthly.map((m) => ({
                label: new Date(m.month + "-01T00:00:00").toLocaleDateString("en-IN", { month: "short", year: "2-digit" }),
                value: m.profit,
              }))}
              colors={["#2549eb"]}
            />
          )}
        </div>
      </Card>
    </div>
  );
}
