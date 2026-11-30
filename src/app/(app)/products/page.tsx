import Link from "next/link";
import { Plus, Package, Filter, ArrowUpRight, AlertTriangle, Search } from "lucide-react";
import { requireUser, can } from "@/lib/auth";
import { listProducts } from "@/lib/data/inventory";
import { PageHeader, Card, Badge, EmptyState, Alert } from "@/components/ui";
import { Pagination } from "@/components/pagination";
import { money, numberFmt, cn } from "@/lib/utils";

export const metadata = { title: "Products" };
export const dynamic = "force-dynamic";

const TABS = [
  { key: "ALL", label: "All products" },
  { key: "MOBILE", label: "Handsets" },
  { key: "ACCESSORY", label: "Accessories" },
];

export default async function ProductsPage({
  searchParams,
}: {
  searchParams: Promise<Record<string, string | undefined>>;
}) {
  const sp = await searchParams;
  const user = await requireUser();
  const type = sp.type ?? "ALL";
  const data = await listProducts({
    q: sp.q,
    type,
    status: sp.status,
    page: sp.page ? Number(sp.page) : 1,
    perPage: 15,
  });

  return (
    <div>
      <PageHeader
        eyebrow="Inventory"
        title="Products"
        description="Handsets and accessories catalogue — pricing, GST, stock levels and reorder points."
      >
        {can(user, "MANAGER") && (
          <Link href="/products/new" className="btn-primary btn-sm">
            <Plus className="size-4" /> Add product
          </Link>
        )}
      </PageHeader>

      {sp.created && <Alert tone="success" className="mb-4">Product created successfully.</Alert>}
      {sp.updated && <Alert tone="success" className="mb-4">Product updated successfully.</Alert>}

      <Card>
        <div className="flex flex-wrap items-center justify-between gap-3 border-b border-ink-100 px-5 py-3.5">
          <div className="flex flex-wrap gap-1">
            {TABS.map((t) => (
              <Link
                key={t.key}
                href={`/products${t.key === "ALL" ? "" : `?type=${t.key}`}`}
                className={cn(
                  "rounded-lg px-3 py-1.5 text-[13px] font-semibold transition",
                  type === t.key
                    ? "bg-brand-600 text-white"
                    : "text-ink-600 hover:bg-ink-100"
                )}
              >
                {t.label}
              </Link>
            ))}
          </div>
          <form className="relative" action="/products">
            <input type="hidden" name="type" value={type} />
            <Search className="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-ink-400" />
            <input
              type="search"
              name="q"
              defaultValue={sp.q}
              placeholder="Search name, model, SKU…"
              className="field h-9 w-full min-w-[230px] pl-9 text-[13px]"
            />
          </form>
        </div>

        {data.rows.length === 0 ? (
          <EmptyState
            title="No products found"
            description={sp.q ? `Nothing matched “${sp.q}”. Try another search.` : "Add your first product to start tracking stock."}
            icon={<Package />}
            action={
              <Link href="/products/new" className="btn-primary btn-sm">
                <Plus className="size-4" /> Add product
              </Link>
            }
          />
        ) : (
          <>
            <div className="table-wrap">
              <table className="data-table">
                <thead>
                  <tr>
                    <th>Product</th>
                    <th>Type</th>
                    <th>SKU / Model</th>
                    <th className="text-right">Cost</th>
                    <th className="text-right">Selling</th>
                    <th className="text-center">GST</th>
                    <th className="text-center">Stock</th>
                    <th className="text-right"></th>
                  </tr>
                </thead>
                <tbody>
                  {data.rows.map((p) => {
                    const low = p.quantity <= p.reorder_level;
                    return (
                      <tr key={p.id}>
                        <td>
                          <div className="flex items-center gap-3">
                            <span
                              className={cn(
                                "grid size-9 shrink-0 place-items-center rounded-lg text-[11px] font-bold",
                                p.type === "MOBILE"
                                  ? "bg-brand-50 text-brand-600"
                                  : "bg-violet-50 text-violet-600"
                              )}
                            >
                              {p.brand?.slice(0, 2).toUpperCase() ?? "—"}
                            </span>
                            <div className="min-w-0">
                              <Link
                                href={`/products/${p.id}`}
                                className="block truncate font-semibold text-ink-900 hover:text-brand-700"
                              >
                                {p.name}
                              </Link>
                              <p className="text-[11.5px] text-ink-500">
                                {p.brand} · {p.category}
                              </p>
                            </div>
                          </div>
                        </td>
                        <td>
                          <Badge tone={p.type === "MOBILE" ? "blue" : "violet"}>
                            {p.type === "MOBILE" ? "Handset" : "Accessory"}
                          </Badge>
                        </td>
                        <td className="text-[12.5px]">
                          <span className="text-ink-600">{p.sku ?? "—"}</span>
                          {p.model_no && (
                            <span className="block text-[11.5px] text-ink-400">{p.model_no}</span>
                          )}
                        </td>
                        <td className="whitespace-nowrap text-right tabular-nums">
                          {money(p.cost_price)}
                        </td>
                        <td className="whitespace-nowrap text-right font-semibold tabular-nums text-ink-900">
                          {money(p.selling_price)}
                          {p.mrp > p.selling_price && (
                            <span className="block text-[11px] font-normal text-ink-400 line-through">
                              {money(p.mrp)}
                            </span>
                          )}
                        </td>
                        <td className="text-center text-[12.5px] text-ink-500">{p.gst_rate}%</td>
                        <td className="text-center">
                          <span
                            className={cn(
                              "inline-flex min-w-[46px] items-center justify-center gap-1 rounded-lg px-2 py-1 text-[12.5px] font-bold tabular-nums",
                              p.quantity === 0
                                ? "bg-red-50 text-red-600"
                                : low
                                  ? "bg-amber-50 text-amber-700"
                                  : "bg-emerald-50 text-emerald-700"
                            )}
                          >
                            {low && p.quantity > 0 && <AlertTriangle className="size-3" />}
                            {numberFmt(p.quantity)}
                          </span>
                        </td>
                        <td className="text-right">
                          <Link
                            href={`/products/${p.id}`}
                            className="inline-flex items-center gap-1 text-[12.5px] font-semibold text-brand-700 hover:underline"
                          >
                            View <ArrowUpRight className="size-3.5" />
                          </Link>
                        </td>
                      </tr>
                    );
                  })}
                </tbody>
              </table>
            </div>
            <Pagination
              page={data.page}
              totalPages={data.totalPages}
              total={data.total}
              basePath="/products"
              params={{ q: sp.q, type: sp.type, status: sp.status }}
            />
          </>
        )}
      </Card>

      <div className="mt-4 flex items-center gap-2 text-[12px] text-ink-400">
        <Filter className="size-3.5" />
        Stock counts update automatically from purchases, sales and returns.
      </div>
    </div>
  );
}
