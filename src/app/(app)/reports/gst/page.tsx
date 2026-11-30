import { requireRole } from "@/lib/auth";
import { gstReport } from "@/lib/data/finance";
import { PageHeader, Card, CardHeader, StatCard, EmptyState } from "@/components/ui";
import { ReportRange } from "@/components/reports/report-tools";
import { money, formatDate, todayISO, monthStartISO } from "@/lib/utils";

export const metadata = { title: "GST register" };
export const dynamic = "force-dynamic";

export default async function GstReportPage({
  searchParams,
}: {
  searchParams: Promise<{ from?: string; to?: string }>;
}) {
  await requireRole("ADMIN", "MANAGER");
  const sp = await searchParams;
  const from = sp.from ?? monthStartISO();
  const to = sp.to ?? todayISO();
  const data = await gstReport(from, to);

  const outputTax = data.output.reduce((s, r) => s + r.tax, 0);
  const inputTax = data.input.reduce((s, r) => s + r.tax, 0);
  const netPayable = outputTax - inputTax;

  return (
    <div>
      <PageHeader
        eyebrow="Reports"
        title="GST register"
        description={`GSTR-ready summary of output and input tax from ${formatDate(from)} to ${formatDate(to)}.`}
      >
        <ReportRange defaultFrom={from} defaultTo={to} />
      </PageHeader>

      <div className="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <StatCard label="Output GST (sales)" value={money(outputTax)} tone="brand" hint="Collected from customers" />
        <StatCard label="Input GST (purchases)" value={money(inputTax)} tone="green" hint="Paid on stock inward" />
        <StatCard
          label={netPayable >= 0 ? "Net GST payable" : "Net GST credit"}
          value={money(Math.abs(netPayable))}
          tone={netPayable >= 0 ? "amber" : "violet"}
          hint="Output − input"
        />
      </div>

      <div className="mt-4 grid grid-cols-1 gap-4 xl:grid-cols-2">
        <Card>
          <CardHeader title="Output tax — sales" subtitle="By GST rate slab" />
          {data.output.length === 0 ? (
            <EmptyState title="No sales in this period" />
          ) : (
            <div className="table-wrap">
              <table className="data-table">
                <thead>
                  <tr>
                    <th>Rate</th>
                    <th className="text-right">Taxable value</th>
                    <th className="text-right">CGST</th>
                    <th className="text-right">SGST</th>
                    <th className="text-right">Total tax</th>
                  </tr>
                </thead>
                <tbody>
                  {data.output.map((r) => (
                    <tr key={r.rate}>
                      <td className="font-semibold">{r.rate}%</td>
                      <td className="text-right tabular-nums">{money(r.taxable)}</td>
                      <td className="text-right tabular-nums">{money(r.tax / 2)}</td>
                      <td className="text-right tabular-nums">{money(r.tax / 2)}</td>
                      <td className="text-right font-semibold tabular-nums">{money(r.tax)}</td>
                    </tr>
                  ))}
                  <tr className="bg-ink-50 font-semibold">
                    <td>Total</td>
                    <td className="text-right tabular-nums">{money(data.output.reduce((s, r) => s + r.taxable, 0))}</td>
                    <td className="text-right tabular-nums">{money(outputTax / 2)}</td>
                    <td className="text-right tabular-nums">{money(outputTax / 2)}</td>
                    <td className="text-right tabular-nums">{money(outputTax)}</td>
                  </tr>
                </tbody>
              </table>
            </div>
          )}
        </Card>

        <Card>
          <CardHeader title="Input tax — purchases" subtitle="Credit available on stock inward" />
          {data.input.length === 0 ? (
            <EmptyState title="No purchases in this period" />
          ) : (
            <div className="table-wrap">
              <table className="data-table">
                <thead>
                  <tr>
                    <th>Rate</th>
                    <th className="text-right">Taxable value</th>
                    <th className="text-right">Input tax</th>
                  </tr>
                </thead>
                <tbody>
                  {data.input.map((r) => (
                    <tr key={r.rate}>
                      <td className="font-semibold">{r.rate}%</td>
                      <td className="text-right tabular-nums">{money(r.taxable)}</td>
                      <td className="text-right font-semibold tabular-nums">{money(r.tax)}</td>
                    </tr>
                  ))}
                  <tr className="bg-ink-50 font-semibold">
                    <td>Total</td>
                    <td className="text-right tabular-nums">{money(data.input.reduce((s, r) => s + r.taxable, 0))}</td>
                    <td className="text-right tabular-nums">{money(inputTax)}</td>
                  </tr>
                </tbody>
              </table>
            </div>
          )}
        </Card>
      </div>

      <Card className="mt-4">
        <CardHeader title="HSN-wise summary" subtitle="Quantity and tax by HSN code — required for GSTR-1" />
        <div className="table-wrap">
          <table className="data-table">
            <thead>
              <tr>
                <th>HSN code</th>
                <th className="text-center">Quantity</th>
                <th className="text-right">Taxable value</th>
                <th className="text-right">Tax amount</th>
              </tr>
            </thead>
            <tbody>
              {data.hsn.map((r) => (
                <tr key={r.hsn}>
                  <td className="font-mono font-medium">{r.hsn}</td>
                  <td className="text-center">{r.qty}</td>
                  <td className="text-right tabular-nums">{money(r.taxable)}</td>
                  <td className="text-right font-semibold tabular-nums">{money(r.tax)}</td>
                </tr>
              ))}
              {data.hsn.length === 0 && (
                <tr>
                  <td colSpan={4}>
                    <EmptyState title="No HSN data" />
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
