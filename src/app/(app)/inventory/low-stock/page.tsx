import Link from "next/link";
import { AlertTriangle, Package, Truck, ArrowUpRight } from "lucide-react";
import { requireUser } from "@/lib/auth";
import { listLowStock } from "@/lib/data/inventory";
import { PageHeader, Card, Badge, EmptyState, StatCard } from "@/components/ui";
import { money } from "@/lib/utils";

export const metadata = { title: "Low stock alerts" };
export const dynamic = "force-dynamic";

export default async function LowStockPage() {
  await requireUser();
  const rows = await listLowStock();
  const out = rows.filter((r) => r.quantity === 0);
  const critical = rows.filter((r) => r.quantity > 0 && r.quantity <= Math.ceil(r.reorder_level / 2));
  const valueAtRisk = rows.reduce((s, r) => s + r.selling_price * (r.reorder_level - r.quantity), 0);

  return (
    <div>
      <PageHeader
        eyebrow="Inventory"
        title="Low stock alerts"
        description="Products at or below their reorder level — restock before you lose a sale."
      >
        <Link href="/purchases/new" className="btn-primary btn-sm">
          <Truck className="size-4" /> Create purchase
        </Link>
      </PageHeader>

      <div className="mb-4 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <StatCard label="Out of stock" value={String(out.length)} icon={<AlertTriangle />} tone="red" hint="Cannot be sold right now" />
        <StatCard label="Critically low" value={String(critical.length)} icon={<AlertTriangle />} tone="amber" hint="At or below half the reorder level" />
        <StatCard label="Items to restock" value={String(rows.length)} icon={<Package />} tone="brand" hint={`≈ ${money(valueAtRisk)} of sales at risk`} />
      </div>

      <Card>
        {rows.length === 0 ? (
          <EmptyState
            title="Stock levels are healthy"
            description="No product has fallen to its reorder level. We'll flag them here automatically."
            icon={<Package />}
          />
        ) : (
          <div className="table-wrap">
            <table className="data-table">
              <thead>
                <tr>
                  <th>Product</th>
                  <th>Category</th>
                  <th className="text-center">In stock</th>
                  <th className="text-center">Reorder at</th>
                  <th className="text-center">Suggested order</th>
                  <th>Status</th>
                  <th></th>
                </tr>
              </thead>
              <tbody>
                {rows.map((r) => {
                  const suggested = Math.max(r.reorder_level * 2 - r.quantity, 1);
                  return (
                    <tr key={r.id}>
                      <td>
                        <span className="font-semibold text-ink-900">{r.name}</span>
                        <span className="block text-[11.5px] text-ink-400">{r.brand}</span>
                      </td>
                      <td className="text-[12.5px] text-ink-500">{r.category ?? "—"}</td>
                      <td className="text-center">
                        <span
                          className={
                            r.quantity === 0
                              ? "font-bold text-red-600"
                              : "font-bold text-amber-600"
                          }
                        >
                          {r.quantity}
                        </span>
                      </td>
                      <td className="text-center text-ink-500">{r.reorder_level}</td>
                      <td className="text-center font-semibold text-brand-700">{suggested} units</td>
                      <td>
                        <Badge tone={r.quantity === 0 ? "red" : "amber"}>
                          {r.quantity === 0 ? "Out of stock" : "Low"}
                        </Badge>
                      </td>
                      <td className="text-right">
                        <Link
                          href={`/products/${r.id}`}
                          className="inline-flex items-center gap-1 text-[12.5px] font-semibold text-brand-700 hover:underline"
                        >
                          Open <ArrowUpRight className="size-3.5" />
                        </Link>
                      </td>
                    </tr>
                  );
                })}
              </tbody>
            </table>
          </div>
        )}
      </Card>
    </div>
  );
}
