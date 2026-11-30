import Link from "next/link";
import { Search, Building2, Plus, ArrowUpRight, Phone } from "lucide-react";
import { requireRole } from "@/lib/auth";
import { listSuppliers } from "@/lib/data/parties";
import { PageHeader, Card, Badge, EmptyState } from "@/components/ui";
import { money, cn } from "@/lib/utils";

export const metadata = { title: "Suppliers" };
export const dynamic = "force-dynamic";

export default async function SuppliersPage({
  searchParams,
}: {
  searchParams: Promise<Record<string, string | undefined>>;
}) {
  await requireRole("ADMIN", "MANAGER");
  const sp = await searchParams;
  const rows = await listSuppliers({ q: sp.q });
  const totalPayable = rows.reduce((s, r) => s + Math.max(0, r.payable), 0);

  return (
    <div>
      <PageHeader
        eyebrow="Procurement"
        title="Suppliers"
        description="Vendors, terms and live outstanding payables."
      >
        <Link href="/suppliers/new" className="btn-primary btn-sm">
          <Plus className="size-4" /> Add supplier
        </Link>
      </PageHeader>

      {sp.created && <div className="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-[13px] text-emerald-800">Supplier created.</div>}
      {sp.updated && <div className="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-[13px] text-emerald-800">Supplier updated.</div>}

      <Card>
        <div className="flex flex-wrap items-center justify-between gap-3 border-b border-ink-100 px-5 py-3.5">
          <div className="flex flex-wrap items-center gap-4 text-[12.5px]">
            <span className="text-ink-500">
              <b className="text-ink-900">{rows.length}</b> suppliers
            </span>
            <span className="text-ink-500">
              Total payable <b className="text-red-600">{money(totalPayable)}</b>
            </span>
          </div>
          <form action="/suppliers" className="relative">
            <Search className="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-ink-400" />
            <input
              type="search"
              name="q"
              defaultValue={sp.q}
              placeholder="Name, phone or GSTIN…"
              className="field h-9 min-w-[240px] pl-9 text-[13px]"
            />
          </form>
        </div>

        {rows.length === 0 ? (
          <EmptyState
            title="No suppliers found"
            description="Add suppliers to start recording purchases."
            icon={<Building2 />}
            action={
              <Link href="/suppliers/new" className="btn-primary btn-sm">
                <Plus className="size-4" /> Add supplier
              </Link>
            }
          />
        ) : (
          <div className="grid grid-cols-1 gap-3 p-4 sm:grid-cols-2 xl:grid-cols-3">
            {rows.map((s) => (
              <Link
                key={s.id}
                href={`/suppliers/${s.id}`}
                className="group rounded-xl border border-ink-200 p-4 transition hover:border-brand-300 hover:shadow-sm"
              >
                <div className="flex items-start justify-between gap-2">
                  <div className="flex items-center gap-2.5">
                    <span className="grid size-9 place-items-center rounded-lg bg-ink-100 text-[12px] font-bold text-ink-600">
                      {s.name.slice(0, 2).toUpperCase()}
                    </span>
                    <div>
                      <p className="text-[13.5px] font-semibold leading-tight text-ink-900 group-hover:text-brand-700">
                        {s.name}
                      </p>
                      <p className="text-[11.5px] text-ink-400">{s.contact_person ?? "—"}</p>
                    </div>
                  </div>
                  <ArrowUpRight className="size-4 shrink-0 text-ink-300 group-hover:text-brand-600" />
                </div>

                <div className="mt-3 space-y-1 text-[11.5px] text-ink-500">
                  {s.phone && (
                    <p className="flex items-center gap-1.5">
                      <Phone className="size-3" /> {s.phone}
                    </p>
                  )}
                  {s.gstin && <p className="font-mono text-[11px]">GSTIN {s.gstin}</p>}
                </div>

                <div className="mt-3 flex items-center justify-between border-t border-ink-100 pt-2.5">
                  <span className="text-[11.5px] text-ink-400">{s.purchases} purchases</span>
                  <span
                    className={cn(
                      "text-[12.5px] font-bold tabular-nums",
                      s.payable > 0 ? "text-red-600" : "text-emerald-600"
                    )}
                  >
                    {s.payable > 0 ? money(s.payable) : "Settled"}
                  </span>
                </div>
              </Link>
            ))}
          </div>
        )}
      </Card>
    </div>
  );
}
