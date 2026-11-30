import { requireRole } from "@/lib/auth";
import { salesReport } from "@/lib/data/finance";
import { PageHeader, Card, CardHeader, StatCard, EmptyState } from "@/components/ui";
import { ReportRange } from "@/components/reports/report-tools";
import { money, numberFmt, formatDate, titleCase, todayISO, monthStartISO } from "@/lib/utils";
import { ReportTrendChart } from "@/components/charts/report-trend-chart";

export const metadata = { title: "Sales report" };
export const dynamic = "force-dynamic";

export default async function SalesReportPage({
  searchParams,
}: {
  searchParams: Promise<{ from?: string; to?: string }>;
}) {
  await requireRole("ADMIN", "MANAGER");
  const sp = await searchParams;
  const from = sp.from ?? monthStartISO();
  const to = sp.to ?? todayISO();
  const data = await salesReport(from, to);
  const grossProfit = data.totals.revenue - data.totals.tax - data.totals.cost;
  const avgBill = data.totals.invoices ? data.totals.revenue / data.totals.invoices : 0;

  return (
    <div>
      <PageHeader
        eyebrow="Reports"
        title="Sales summary"
        description={`Revenue, collections and product performance from ${formatDate(from)} to ${formatDate(to)}.`}
      >
        <ReportRange defaultFrom={from} defaultTo={to} />
      </PageHeader>

      <div className="grid grid-cols-2 gap-4 lg:grid-cols-4">
        <StatCard label="Revenue" value={money(data.totals.revenue)} tone="brand" hint={`${numberFmt(data.totals.invoices)} invoices`} />
        <StatCard label="Collected" value={money(data.totals.collected)} tone="green" hint={`Outstanding ${money(data.totals.outstanding)}`} />
        <StatCard label="Gross profit" value={money(grossProfit)} tone="violet" hint={`Cost of goods ${money(data.totals.cost)}`} />
        <StatCard label="Average bill" value={money(avgBill)} tone="amber" hint={`GST ${money(data.totals.tax)}`} />
      </div>

      <Card className="mt-4">
        <CardHeader title="Daily revenue" subtitle="Invoice value by sale date" />
        <div className="px-2 pb-3">
          {data.daily.length === 0 ? (
            <EmptyState title="No sales in this period" />
          ) : (
            <ReportTrendChart data={data.daily.map((d) => ({ label: d.day, value: d.revenue }))} />
          )}
        </div>
      </Card>

      <div className="mt-4 grid grid-cols-1 gap-4 xl:grid-cols-2">
        <Card>
          <CardHeader title="Payment methods" />
          <div className="table-wrap">
            <table className="data-table">
              <thead>
                <tr>
                  <th>Method</th>
                  <th className="text-center">Invoices</th>
                  <th className="text-right">Value</th>
                </tr>
              </thead>
              <tbody>
                {data.byMethod.map((m) => (
                  <tr key={m.method}>
                    <td className="font-medium">{titleCase(m.method)}</td>
                    <td className="text-center">{m.invoices}</td>
                    <td className="text-right font-semibold tabular-nums">{money(m.total)}</td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        </Card>

        <Card>
          <CardHeader title="Staff performance" />
          <div className="table-wrap">
            <table className="data-table">
              <thead>
                <tr>
                  <th>Cashier / salesman</th>
                  <th className="text-center">Invoices</th>
                  <th className="text-right">Sales value</th>
                </tr>
              </thead>
              <tbody>
                {data.byStaff.map((s) => (
                  <tr key={s.staff}>
                    <td className="font-medium">{s.staff}</td>
                    <td className="text-center">{s.invoices}</td>
                    <td className="text-right font-semibold tabular-nums">{money(s.total)}</td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        </Card>
      </div>

      <Card className="mt-4">
        <CardHeader title="Top products" subtitle="Best sellers by revenue" />
        <div className="table-wrap">
          <table className="data-table">
            <thead>
              <tr>
                <th>#</th>
                <th>Product</th>
                <th className="text-center">Units</th>
                <th className="text-right">Revenue</th>
                <th className="text-right">Profit</th>
              </tr>
            </thead>
            <tbody>
              {data.topProducts.map((p, i) => (
                <tr key={p.name}>
                  <td className="text-ink-400">{i + 1}</td>
                  <td className="font-medium">{p.name}</td>
                  <td className="text-center">{p.qty}</td>
                  <td className="text-right font-semibold tabular-nums">{money(p.revenue)}</td>
                  <td className="text-right tabular-nums text-emerald-600">{money(p.profit)}</td>
                </tr>
              ))}
              {data.topProducts.length === 0 && (
                <tr>
                  <td colSpan={5}>
                    <EmptyState title="No product sales" />
                  </td>
                </tr>
              )}
            </tbody>
          </table>
        </div>
      </Card>
    </div>
  );
}
