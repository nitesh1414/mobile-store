import Link from "next/link";
import { Search, Warehouse, ArrowDownToLine, ArrowUpFromLine, RefreshCw } from "lucide-react";
import { requireRole } from "@/lib/auth";
import { listMovements } from "@/lib/data/inventory";
import { PageHeader, Card, EmptyState } from "@/components/ui";
import { Pagination } from "@/components/pagination";
import { money, formatDateTime, cn } from "@/lib/utils";

export const metadata = { title: "Stock movements" };
export const dynamic = "force-dynamic";

const TYPES = [
  { key: "ALL", label: "All" },
  { key: "PURCHASE", label: "Purchase" },
  { key: "SALE", label: "Sale" },
  { key: "RETURN_IN", label: "Return in" },
  { key: "RETURN_OUT", label: "Return out" },
  { key: "ADJUSTMENT", label: "Adjustment" },
];

const META: Record<string, { tone: string; icon: typeof Warehouse }> = {
  PURCHASE: { tone: "bg-emerald-50 text-emerald-600", icon: ArrowDownToLine },
  SALE: { tone: "bg-brand-50 text-brand-600", icon: ArrowUpFromLine },
  RETURN_IN: { tone: "bg-amber-50 text-amber-600", icon: RefreshCw },
  RETURN_OUT: { tone: "bg-amber-50 text-amber-600", icon: RefreshCw },
  ADJUSTMENT: { tone: "bg-violet-50 text-violet-600", icon: Warehouse },
  OPENING: { tone: "bg-ink-100 text-ink-600", icon: Warehouse },
};

export default async function MovementsPage({
  searchParams,
}: {
  searchParams: Promise<Record<string, string | undefined>>;
}) {
  const sp = await searchParams;
  await requireRole("ADMIN", "MANAGER");
  const type = sp.type ?? "ALL";
  const data = await listMovements({
    q: sp.q,
    type,
    page: sp.page ? Number(sp.page) : 1,
    perPage: 20,
  });

  return (
    <div>
      <PageHeader
        eyebrow="Inventory"
        title="Stock movements"
        description="Complete audit ledger of every accessory stock movement — inward purchases, sales and adjustments."
      />

      <Card>
        <div className="flex flex-wrap items-center justify-between gap-3 border-b border-ink-100 px-5 py-3.5">
          <div className="flex flex-wrap gap-1">
            {TYPES.map((t) => (
              <Link
                key={t.key}
                href={`/inventory/movements${t.key === "ALL" ? "" : `?type=${t.key}`}`}
                className={cn(
                  "rounded-lg px-3 py-1.5 text-[13px] font-semibold transition",
                  type === t.key ? "bg-brand-600 text-white" : "text-ink-600 hover:bg-ink-100"
                )}
              >
                {t.label}
              </Link>
            ))}
          </div>
          <form action="/inventory/movements" className="relative">
            <input type="hidden" name="type" value={type} />
            <Search className="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-ink-400" />
            <input type="search" name="q" defaultValue={sp.q} placeholder="Search product…" className="field h-9 min-w-[220px] pl-9 text-[13px]" />
          </form>
        </div>

        {data.rows.length === 0 ? (
          <EmptyState
            title="No movements recorded"
            description="Accessory purchases and sales will populate this ledger."
            icon={<Warehouse />}
          />
        ) : (
          <>
            <div className="table-wrap">
              <table className="data-table">
                <thead>
                  <tr>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Product</th>
                    <th className="text-right">Qty</th>
                    <th className="text-right">Unit cost</th>
                    <th>Note</th>
                  </tr>
                </thead>
                <tbody>
                  {data.rows.map((m) => {
                    const meta = META[m.movement_type] ?? META.ADJUSTMENT!;
                    const Icon = meta.icon;
                    return (
                      <tr key={m.id}>
                        <td className="whitespace-nowrap text-[12.5px] text-ink-500">
                          {formatDateTime(m.created_at + ":00")}
                        </td>
                        <td>
                          <span className={cn("inline-flex items-center gap-1.5 rounded-lg px-2 py-1 text-[11.5px] font-semibold", meta.tone)}>
                            <Icon className="size-3" /> {m.movement_type.replace("_", " ")}
                          </span>
                        </td>
                        <td>
                          <span className="font-medium text-ink-800">{m.product_name}</span>
                          <span className="block text-[11px] text-ink-400">{m.brand}</span>
                        </td>
                        <td
                          className={cn(
                            "text-right font-bold tabular-nums",
                            m.quantity > 0 ? "text-emerald-600" : "text-red-600"
                          )}
                        >
                          {m.quantity > 0 ? "+" : ""}
                          {m.quantity}
                        </td>
                        <td className="text-right tabular-nums">{money(m.unit_cost)}</td>
                        <td className="max-w-[220px] truncate text-[12.5px] text-ink-500">{m.note ?? "—"}</td>
                      </tr>
                    );
                  })}
                </tbody>
              </table>
            </div>
            <Pagination page={data.page} totalPages={data.totalPages} total={data.total} basePath="/inventory/movements" params={{ q: sp.q, type }} />
          </>
        )}
      </Card>
    </div>
  );
}
