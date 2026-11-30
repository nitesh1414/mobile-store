import Link from "next/link";
import { ArrowDownLeft, ArrowUpRight, CreditCard, Search, Plus } from "lucide-react";
import { requireRole } from "@/lib/auth";
import { listPayments } from "@/lib/data/finance";
import { PageHeader, Card, Badge, EmptyState, StatCard } from "@/components/ui";
import { Pagination } from "@/components/pagination";
import { money, formatDate, titleCase, cn } from "@/lib/utils";

export const metadata = { title: "Payments" };
export const dynamic = "force-dynamic";

export default async function PaymentsPage({
  searchParams,
}: {
  searchParams: Promise<Record<string, string | undefined>>;
}) {
  await requireRole("ADMIN", "MANAGER");
  const sp = await searchParams;
  const direction = sp.direction ?? "ALL";
  const data = await listPayments({
    direction,
    q: sp.q,
    page: sp.page ? Number(sp.page) : 1,
  });

  return (
    <div>
      <PageHeader
        eyebrow="Finance"
        title="Payments"
        description="Money in and out — customer collections and supplier settlements with cheque detail."
      >
        <Link href="/payments/new" className="btn-primary btn-sm">
          <Plus className="size-4" /> Record payment
        </Link>
      </PageHeader>

      <div className="mb-4 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <StatCard label="Money in" value={money(data.inflow)} icon={<ArrowDownLeft />} tone="green" hint="Customer receipts" />
        <StatCard label="Money out" value={money(data.outflow)} icon={<ArrowUpRight />} tone="red" hint="Supplier payments" />
        <StatCard label="Net movement" value={money(data.inflow - data.outflow)} icon={<CreditCard />} tone="brand" />
      </div>

      <Card>
        <div className="flex flex-wrap items-center justify-between gap-3 border-b border-ink-100 px-5 py-3.5">
          <div className="flex flex-wrap gap-1">
            {[
              { key: "ALL", label: "All" },
              { key: "IN", label: "Received" },
              { key: "OUT", label: "Paid out" },
            ].map((t) => (
              <Link
                key={t.key}
                href={`/payments${t.key === "ALL" ? "" : `?direction=${t.key}`}`}
                className={cn(
                  "rounded-lg px-3 py-1.5 text-[13px] font-semibold transition",
                  direction === t.key ? "bg-brand-600 text-white" : "text-ink-600 hover:bg-ink-100"
                )}
              >
                {t.label}
              </Link>
            ))}
          </div>
          <form action="/payments" className="relative">
            <input type="hidden" name="direction" value={direction} />
            <Search className="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-ink-400" />
            <input
              type="search"
              name="q"
              defaultValue={sp.q}
              placeholder="Party, cheque or note…"
              className="field h-9 min-w-[220px] pl-9 text-[13px]"
            />
          </form>
        </div>

        {data.rows.length === 0 ? (
          <EmptyState title="No payments found" description="Receipts and payouts appear here." icon={<CreditCard />} />
        ) : (
          <>
            <div className="table-wrap">
              <table className="data-table">
                <thead>
                  <tr>
                    <th>Date</th>
                    <th>Party</th>
                    <th>Type</th>
                    <th>Method</th>
                    <th>Reference</th>
                    <th className="text-right">Amount</th>
                  </tr>
                </thead>
                <tbody>
                  {data.rows.map((p) => (
                    <tr key={p.id}>
                      <td className="whitespace-nowrap text-[12.5px] text-ink-500">{formatDate(p.paid_at)}</td>
                      <td className="font-medium text-ink-800">{p.party_name}</td>
                      <td>
                        <Badge tone={p.direction === "IN" ? "green" : "red"}>
                          {p.direction === "IN" ? "Received" : "Paid"}
                        </Badge>
                      </td>
                      <td className="text-[12.5px]">{titleCase(p.method)}</td>
                      <td className="text-[12.5px] text-ink-500">
                        {p.cheque_no ? `Cheque ${p.cheque_no}` : titleCase(p.reference_type)}
                      </td>
                      <td
                        className={cn(
                          "whitespace-nowrap text-right font-semibold tabular-nums",
                          p.direction === "IN" ? "text-emerald-600" : "text-red-600"
                        )}
                      >
                        {p.direction === "IN" ? "+" : "−"}
                        {money(p.amount)}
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
              basePath="/payments"
              params={{ q: sp.q, direction }}
            />
          </>
        )}
      </Card>
    </div>
  );
}
