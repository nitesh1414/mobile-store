import Link from "next/link";
import { Smartphone, Search, Boxes } from "lucide-react";
import { requireUser } from "@/lib/auth";
import { listStockUnits } from "@/lib/data/inventory";
import { PageHeader, Card, Badge, EmptyState, StatCard } from "@/components/ui";
import { Pagination } from "@/components/pagination";
import { money, formatDate, cn } from "@/lib/utils";
import { getDb } from "@/lib/db";

export const metadata = { title: "IMEI stock" };
export const dynamic = "force-dynamic";

const STATUSES = [
  { key: "IN_STOCK", label: "In stock" },
  { key: "SOLD", label: "Sold" },
  { key: "RETURNED", label: "Returned" },
  { key: "DAMAGED", label: "Damaged" },
  { key: "ALL", label: "All" },
];

export default async function StockUnitsPage({
  searchParams,
}: {
  searchParams: Promise<Record<string, string | undefined>>;
}) {
  const sp = await searchParams;
  await requireUser();
  const status = sp.status ?? "IN_STOCK";

  const db = await getDb();
  const [data, counts] = await Promise.all([
    listStockUnits({ q: sp.q, statusFilter: status, page: sp.page ? Number(sp.page) : 1, perPage: 20 }),
    db.query<{ status: string; count: string; value: string }>(
      `SELECT status, COUNT(*)::text AS count, COALESCE(SUM(cost_price),0)::text AS value
         FROM stock_units GROUP BY status`
    ),
  ]);

  const countMap = Object.fromEntries(counts.rows.map((r) => [r.status, Number(r.count)]));
  const inStockValue = Number(counts.rows.find((r) => r.status === "IN_STOCK")?.value ?? 0);

  return (
    <div>
      <PageHeader
        eyebrow="Inventory"
        title="IMEI / serial stock"
        description="Every handset unit tracked individually from purchase to sale with provider-locked IMEI identity."
      />

      <div className="mb-4 grid grid-cols-2 gap-4 lg:grid-cols-4">
        <StatCard label="In stock" value={String(countMap.IN_STOCK ?? 0)} icon={<Boxes />} tone="green" hint="Ready to sell" />
        <StatCard label="Sold" value={String(countMap.SOLD ?? 0)} icon={<Smartphone />} tone="brand" hint="Delivered to customers" />
        <StatCard
          label="Returned / damaged"
          value={String((countMap.RETURNED ?? 0) + (countMap.DAMAGED ?? 0))}
          tone="amber"
          hint="Awaiting action"
        />
        <StatCard label="Stock value" value={money(inStockValue)} tone="violet" hint="At cost price" />
      </div>

      <Card>
        <div className="flex flex-wrap items-center justify-between gap-3 border-b border-ink-100 px-5 py-3.5">
          <div className="flex flex-wrap gap-1">
            {STATUSES.map((s) => (
              <Link
                key={s.key}
                href={`/inventory/units${s.key === "IN_STOCK" ? "" : `?status=${s.key}`}`}
                className={cn(
                  "rounded-lg px-3 py-1.5 text-[13px] font-semibold transition",
                  status === s.key ? "bg-brand-600 text-white" : "text-ink-600 hover:bg-ink-100"
                )}
              >
                {s.label}
              </Link>
            ))}
          </div>
          <form action="/inventory/units" className="relative">
            <input type="hidden" name="status" value={status} />
            <Search className="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-ink-400" />
            <input
              type="search"
              name="q"
              defaultValue={sp.q}
              placeholder="Search IMEI or product…"
              className="field h-9 w-full min-w-[240px] pl-9 font-mono text-[12.5px]"
            />
          </form>
        </div>

        {data.rows.length === 0 ? (
          <EmptyState
            title="No units found"
            description="Serialised units appear here as soon as they are received through a purchase."
            icon={<Boxes />}
            action={<Link href="/purchases/new" className="btn-primary btn-sm">Record purchase</Link>}
          />
        ) : (
          <>
            <div className="table-wrap">
              <table className="data-table">
                <thead>
                  <tr>
                    <th>IMEI 1</th>
                    <th>IMEI 2</th>
                    <th>Product</th>
                    <th>Colour</th>
                    <th>Cost</th>
                    <th>MRP</th>
                    <th>{status === "SOLD" ? "Sold on" : "Received"}</th>
                    <th>Status</th>
                    <th>Invoice</th>
                  </tr>
                </thead>
                <tbody>
                  {data.rows.map((u) => (
                    <tr key={u.id}>
                      <td className="font-mono text-[12px] font-semibold text-ink-900">{u.imei1}</td>
                      <td className="font-mono text-[12px] text-ink-400">{u.imei2 ?? "—"}</td>
                      <td>
                        <Link
                          href={`/products/${u.product_id}`}
                          className="font-medium text-ink-800 hover:text-brand-700"
                        >
                          {u.product_name}
                        </Link>
                        <span className="block text-[11px] text-ink-400">{u.brand}</span>
                      </td>
                      <td className="text-[12.5px]">{u.color ?? "—"}</td>
                      <td className="tabular-nums">{money(u.cost_price)}</td>
                      <td className="tabular-nums">{money(u.mrp)}</td>
                      <td className="whitespace-nowrap text-[12.5px] text-ink-500">
                        {formatDate(u.sold_on ?? u.added_on)}
                      </td>
                      <td>
                        <Badge
                          tone={
                            u.status === "IN_STOCK"
                              ? "green"
                              : u.status === "SOLD"
                                ? "gray"
                                : u.status === "RETURNED"
                                  ? "amber"
                                  : "red"
                          }
                        >
                          {u.status.replace("_", " ")}
                        </Badge>
                      </td>
                      <td>
                        {u.invoice_no ? (
                          <Link href={`/sales/${u.sale_id}`} className="text-[12.5px] font-semibold text-brand-700 hover:underline">
                            {u.invoice_no}
                          </Link>
                        ) : (
                          <span className="text-ink-300">—</span>
                        )}
                      </td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
            <Pagination
              page={data.page}
              totalPages={data.totalPages}
              total={data.total}
              basePath="/inventory/units"
              params={{ q: sp.q, status }}
            />
          </>
        )}
      </Card>
    </div>
  );
}
