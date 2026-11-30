import Link from "next/link";
import { notFound } from "next/navigation";
import { ChevronLeft, Pencil, Smartphone, TrendingUp, Package } from "lucide-react";
import { requireRole } from "@/lib/auth";
import { getProduct, listBrands, listCategories } from "@/lib/data/inventory";
import { getDb } from "@/lib/db";
import { PageHeader, Card, CardHeader, Badge, StatCard, EmptyState } from "@/components/ui";
import { ProductForm } from "@/components/products/product-form";
import { updateProduct } from "@/lib/actions/products";
import { money, numberFmt, formatDate } from "@/lib/utils";

export const dynamic = "force-dynamic";

export default async function ProductDetailPage({
  params,
  searchParams,
}: {
  params: Promise<{ id: string }>;
  searchParams: Promise<{ edit?: string }>;
}) {
  await requireRole("ADMIN", "MANAGER");
  const { id } = await params;
  const sp = await searchParams;
  const product = await getProduct(Number(id));
  if (!product) notFound();

  const db = await getDb();
  const [brands, categories, units, recentSales] = await Promise.all([
    listBrands(),
    listCategories(),
    db.query<Record<string, unknown>>(
      `SELECT imei1, color, status, to_char(created_at,'YYYY-MM-DD') AS added, mrp
         FROM stock_units WHERE product_id = $1 ORDER BY created_at DESC LIMIT 8`,
      [Number(id)]
    ),
    db.query<Record<string, unknown>>(
      `SELECT s.invoice_no, s.id AS sale_id, to_char(s.sale_date,'YYYY-MM-DD') AS sale_date,
              si.quantity, si.line_total::text, si.imei
         FROM sale_items si JOIN sales s ON s.id = si.sale_id
        WHERE si.product_id = $1 ORDER BY s.sale_date DESC LIMIT 8`,
      [Number(id)]
    ),
  ]);

  const edit = sp.edit === "1";
  const soldCount = num(units.rows.filter((u) => u.status === "SOLD").length);
  const margin = product.selling_price - product.cost_price;

  const boundUpdate = updateProduct.bind(null, product.id);

  return (
    <div>
      <Link
        href="/products"
        className="mb-4 inline-flex items-center gap-1 text-[13px] font-medium text-ink-500 hover:text-ink-900"
      >
        <ChevronLeft className="size-4" /> Products
      </Link>

      <PageHeader
        eyebrow={`${product.brand ?? "Product"} · ${product.category ?? ""}`}
        title={product.name}
        description={product.description ?? undefined}
      >
        <Link href={`/products/${product.id}`} className="btn-secondary btn-sm">
          <Pencil className="size-3.5" /> {edit ? "Close editor" : "Edit product"}
        </Link>
      </PageHeader>

      <div className="mb-4 grid grid-cols-2 gap-4 lg:grid-cols-4">
        <StatCard
          label="In stock"
          value={numberFmt(product.quantity)}
          icon={<Package />}
          tone={product.quantity <= product.reorder_level ? "amber" : "green"}
          hint={`Reorder at ${product.reorder_level}`}
        />
        <StatCard label="Cost price" value={money(product.cost_price)} icon={<TrendingUp />} tone="slate" />
        <StatCard
          label="Selling price"
          value={money(product.selling_price)}
          icon={<Smartphone />}
          hint={`MRP ${money(product.mrp)}`}
          tone="brand"
        />
        <StatCard
          label="Margin / unit"
          value={money(margin)}
          hint={product.cost_price > 0 ? `${((margin / product.cost_price) * 100).toFixed(1)}% gross` : undefined}
          tone={margin >= 0 ? "green" : "red"}
        />
      </div>

      {edit ? (
        <ProductForm
          action={boundUpdate}
          product={product}
          brands={brands}
          categories={categories}
          submitLabel="Update product"
        />
      ) : (
        <div className="grid grid-cols-1 gap-4 lg:grid-cols-3">
          <Card className="lg:col-span-2">
            <CardHeader
              title="Serialised units"
              subtitle={product.track_imei ? "IMEI-level stock ledger for this handset" : "This product is tracked by quantity, not IMEI"}
              action={
                <Link href={`/inventory/units?q=${encodeURIComponent(product.name)}`} className="btn-ghost btn-sm">
                  All units
                </Link>
              }
            />
            {product.track_imei ? (
              <div className="table-wrap">
                <table className="data-table">
                  <thead>
                    <tr>
                      <th>IMEI</th>
                      <th>Colour</th>
                      <th>Received</th>
                      <th>MRP</th>
                      <th>Status</th>
                    </tr>
                  </thead>
                  <tbody>
                    {units.rows.length === 0 && (
                      <tr>
                        <td colSpan={5}>
                          <EmptyState title="No units received yet" description="Record a purchase to add IMEI units." />
                        </td>
                      </tr>
                    )}
                    {units.rows.map((u) => (
                      <tr key={String(u.imei1)}>
                        <td className="font-mono text-[12.5px]">{String(u.imei1)}</td>
                        <td>{(u.color as string) ?? "—"}</td>
                        <td className="text-ink-500">{formatDate(u.added as string)}</td>
                        <td>{money(u.mrp as string)}</td>
                        <td>
                          <Badge tone={u.status === "IN_STOCK" ? "green" : u.status === "SOLD" ? "gray" : "amber"}>
                            {String(u.status).replace("_", " ")}
                          </Badge>
                        </td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              </div>
            ) : (
              <div className="p-5">
                <div className="flex items-center justify-between rounded-xl bg-ink-50 px-4 py-4">
                  <div>
                    <p className="text-[12px] uppercase tracking-wide text-ink-500">Quantity on hand</p>
                    <p className="text-2xl font-semibold text-ink-950">{numberFmt(product.quantity)}</p>
                  </div>
                  <Link href="/inventory/movements" className="btn-secondary btn-sm">
                    View movements
                  </Link>
                </div>
              </div>
            )}
          </Card>

          <Card>
            <CardHeader title="Recent sales" />
            <ul className="divide-y divide-ink-100">
              {recentSales.rows.length === 0 && (
                <li>
                  <EmptyState title="No sales yet" icon={<Package />} />
                </li>
              )}
              {recentSales.rows.map((s, i) => (
                <li key={i} className="flex items-center justify-between gap-3 px-5 py-3">
                  <div className="min-w-0">
                    <Link
                      href={`/sales/${s.sale_id}`}
                      className="block text-[13px] font-semibold text-brand-700 hover:underline"
                    >
                      {String(s.invoice_no)}
                    </Link>
                    <p className="text-[11.5px] text-ink-400">
                      {formatDate(s.sale_date as string)}
                      {s.imei ? ` · ${String(s.imei)}` : ""}
                    </p>
                  </div>
                  <div className="text-right">
                    <p className="text-[13px] font-semibold text-ink-900">{money(s.line_total as string)}</p>
                    <p className="text-[11px] text-ink-400">×{String(s.quantity)}</p>
                  </div>
                </li>
              ))}
            </ul>
          </Card>
        </div>
      )}
    </div>
  );
}

function num(v: unknown): number {
  const n = Number(v);
  return Number.isFinite(n) ? n : 0;
}
