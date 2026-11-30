import { requireRole } from "@/lib/auth";
import { stockValuation } from "@/lib/data/finance";
import { PageHeader, Card, CardHeader, StatCard, Badge, EmptyState } from "@/components/ui";
import { money, numberFmt } from "@/lib/utils";

export const metadata = { title: "Stock valuation" };
export const dynamic = "force-dynamic";

export default async function StockReportPage() {
  await requireRole("ADMIN", "MANAGER");
  const rows = await stockValuation();
  const costValue = rows.reduce((s, r) => s + r.cost_value, 0);
  const retailValue = rows.reduce((s, r) => s + r.retail_value, 0);
  const units = rows.reduce((s, r) => s + r.quantity, 0);
  const potentialMargin = retailValue - costValue;

  return (
    <div>
      <PageHeader
        eyebrow="Reports"
        title="Stock valuation"
        description="Inventory position by brand with cost, retail value and unrealised margin."
      />

      <div className="grid grid-cols-2 gap-4 lg:grid-cols-4">
        <StatCard label="Units on hand" value={numberFmt(units)} tone="brand" />
        <StatCard label="Value at cost" value={money(costValue)} tone="slate" />
        <StatCard label="Value at retail" value={money(retailValue)} tone="green" />
        <StatCard
          label="Potential margin"
          value={money(potentialMargin)}
          tone="violet"
          hint={retailValue > 0 ? `${((potentialMargin / retailValue) * 100).toFixed(1)}% blended` : undefined}
        />
      </div>

      <Card className="mt-4">
        <CardHeader title="Inventory by brand" subtitle="Cost and selling value of current stock" />
        <div className="table-wrap">
          <table className="data-table">
            <thead>
              <tr>
                <th>Brand</th>
                <th>Type</th>
                <th className="text-center">SKUs</th>
                <th className="text-center">Units</th>
                <th className="text-right">At cost</th>
                <th className="text-right">At retail</th>
                <th className="text-right">Margin</th>
              </tr>
            </thead>
            <tbody>
              {rows.map((r, i) => (
                <tr key={`${r.brand}-${r.type}-${i}`}>
                  <td className="font-semibold text-ink-900">{r.brand}</td>
                  <td>
                    <Badge tone={r.type === "MOBILE" ? "blue" : "violet"}>
                      {r.type === "MOBILE" ? "Handset" : "Accessory"}
                    </Badge>
                  </td>
                  <td className="text-center">{r.products}</td>
                  <td className="text-center font-medium">{numberFmt(r.quantity)}</td>
                  <td className="text-right tabular-nums">{money(r.cost_value)}</td>
                  <td className="text-right tabular-nums">{money(r.retail_value)}</td>
                  <td className="text-right tabular-nums font-semibold text-emerald-600">
                    {money(r.retail_value - r.cost_value)}
                  </td>
                </tr>
              ))}
              {rows.length === 0 && (
                <tr>
                  <td colSpan={7}>
                    <EmptyState title="No stock on hand" />
                  </td>
                </tr>
              )}
              {rows.length > 0 && (
                <tr className="bg-ink-50 font-semibold text-ink-900">
                  <td colSpan={3}>Total</td>
                  <td className="text-center">{numberFmt(units)}</td>
                  <td className="text-right tabular-nums">{money(costValue)}</td>
                  <td className="text-right tabular-nums">{money(retailValue)}</td>
                  <td className="text-right tabular-nums text-emerald-700">{money(potentialMargin)}</td>
                </tr>
              )}
            </tbody>
          </table>
        </div>
      </Card>
    </div>
  );
}
