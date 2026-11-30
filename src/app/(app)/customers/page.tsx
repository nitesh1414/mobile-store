import Link from "next/link";
import { Search, Users, Plus, ArrowUpRight, Phone } from "lucide-react";
import { requireUser, can } from "@/lib/auth";
import { listCustomers } from "@/lib/data/parties";
import { PageHeader, Card, Badge, EmptyState } from "@/components/ui";
import { Pagination } from "@/components/pagination";
import { money, formatDate, cn } from "@/lib/utils";

export const metadata = { title: "Customers" };
export const dynamic = "force-dynamic";

export default async function CustomersPage({
  searchParams,
}: {
  searchParams: Promise<Record<string, string | undefined>>;
}) {
  const sp = await searchParams;
  const user = await requireUser();
  const data = await listCustomers({ q: sp.q, page: sp.page ? Number(sp.page) : 1 });

  return (
    <div>
      <PageHeader
        eyebrow="Relationships"
        title="Customers"
        description="Customer directory with lifetime value, dues and loyalty points."
      >
        {can(user, "MANAGER") && (
          <Link href="/customers/new" className="btn-primary btn-sm">
            <Plus className="size-4" /> Add customer
          </Link>
        )}
      </PageHeader>

      <Card>
        <div className="flex flex-wrap items-center justify-between gap-3 border-b border-ink-100 px-5 py-3.5">
          <span className="text-[12.5px] text-ink-500">
            <b className="text-ink-900">{data.total}</b> customers
          </span>
          <form action="/customers" className="relative">
            <Search className="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-ink-400" />
            <input
              type="search"
              name="q"
              defaultValue={sp.q}
              placeholder="Name, phone or email…"
              className="field h-9 min-w-[240px] pl-9 text-[13px]"
            />
          </form>
        </div>

        {data.rows.length === 0 ? (
          <EmptyState
            title="No customers yet"
            description="Customers are created here or automatically at the POS."
            icon={<Users />}
            action={
              <Link href="/customers/new" className="btn-primary btn-sm">
                <Plus className="size-4" /> Add customer
              </Link>
            }
          />
        ) : (
          <>
            <div className="table-wrap">
              <table className="data-table">
                <thead>
                  <tr>
                    <th>Customer</th>
                    <th>Contact</th>
                    <th className="text-center">Invoices</th>
                    <th className="text-right">Lifetime value</th>
                    <th className="text-right">Dues</th>
                    <th className="text-center">Points</th>
                    <th>Status</th>
                    <th></th>
                  </tr>
                </thead>
                <tbody>
                  {data.rows.map((c) => (
                    <tr key={c.id}>
                      <td>
                        <div className="flex items-center gap-2.5">
                          <span className="grid size-8 place-items-center rounded-lg bg-brand-50 text-[11px] font-bold text-brand-700">
                            {c.name.split(" ").slice(0, 2).map((x) => x[0]).join("")}
                          </span>
                          <div>
                            <Link
                              href={`/customers/${c.id}`}
                              className="font-semibold text-ink-900 hover:text-brand-700"
                            >
                              {c.name}
                            </Link>
                            {c.dob && (
                              <span className="block text-[11px] text-ink-400">
                                DOB {formatDate(c.dob)}
                              </span>
                            )}
                          </div>
                        </div>
                      </td>
                      <td>
                        {c.phone ? (
                          <span className="inline-flex items-center gap-1 text-[12.5px] text-ink-600">
                            <Phone className="size-3" /> {c.phone}
                          </span>
                        ) : (
                          <span className="text-ink-300">—</span>
                        )}
                      </td>
                      <td className="text-center">{c.purchases}</td>
                      <td className="text-right font-semibold tabular-nums text-ink-900">
                        {money(c.lifetime)}
                      </td>
                      <td
                        className={cn(
                          "text-right tabular-nums",
                          c.receivable > 0 ? "font-semibold text-red-600" : "text-ink-300"
                        )}
                      >
                        {c.receivable > 0 ? money(c.receivable) : "—"}
                      </td>
                      <td className="text-center">
                        <span className="rounded-md bg-amber-50 px-2 py-0.5 text-[11.5px] font-semibold text-amber-700">
                          {c.loyalty_points}
                        </span>
                      </td>
                      <td>
                        <Badge tone={c.status === "ACTIVE" ? "green" : "gray"}>{c.status}</Badge>
                      </td>
                      <td className="text-right">
                        <Link
                          href={`/customers/${c.id}`}
                          className="inline-flex items-center gap-1 text-[12.5px] font-semibold text-brand-700 hover:underline"
                        >
                          Open <ArrowUpRight className="size-3.5" />
                        </Link>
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
              basePath="/customers"
              params={{ q: sp.q }}
            />
          </>
        )}
      </Card>
    </div>
  );
}
