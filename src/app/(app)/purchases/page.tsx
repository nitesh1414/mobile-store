import Link from "next/link";
import { Search, Truck, Plus } from "lucide-react";
import { requireRole } from "@/lib/auth";
import { listPurchases } from "@/lib/data/purchases";
import { PageHeader, Card, Badge, EmptyState } from "@/components/ui";
import { Pagination } from "@/components/pagination";
import { money, formatDate, titleCase, cn } from "@/lib/utils";

export const metadata = { title: "Purchases" };
export const dynamic = "force-dynamic";

export default async function PurchasesPage({
  searchParams,
}: {
  searchParams: Promise<Record<string, string | undefined>>;
}) {
  await requireRole("ADMIN", "MANAGER");
  const sp = await searchParams;
  const data = await listPurchases({
    q: sp.q,
    page: sp.page ? Number(sp.page) : 1,
  });

  return (
    <div>
      <PageHeader
        eyebrow="Procurement"
        title="Purchases"
        description="Stock inward from suppliers with IMEI capture, GST and payables."
      >
        <Link href="/purchases/new" className="btn-primary btn-sm">
          <Plus className="size-4" /> New purchase
        </Link>
      </PageHeader>

      <Card>
        <div className="flex flex-wrap items-center justify-between gap-3 border-b border-ink-100 px-5 py-3.5">
          <div className="flex flex-wrap items-center gap-4 text-[12.5px]">
            <span className="text-ink-500">
              <b className="text-ink-900">{data.total}</b> purchase vouchers
            </span>
            <span className="text-ink-500">
              Total inward <b className="text-ink-900">{money(data.totalValue)}</b>
            </span>
          </div>
          <form action="/purchases" className="relative">
            <Search className="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-ink-400" />
            <input
              type="search"
              name="q"
              defaultValue={sp.q}
              placeholder="Voucher, invoice or supplier…"
              className="field h-9 min-w-[240px] pl-9 text-[13px]"
            />
          </form>
        </div>

        {data.rows.length === 0 ? (
          <EmptyState
            title="No purchases recorded"
            description="Inward stock from your suppliers will appear here."
            icon={<Truck />}
            action={
              <Link href="/purchases/new" className="btn-primary btn-sm">
                <Plus className="size-4" /> Record purchase
              </Link>
            }
          />
        ) : (
          <>
            <div className="table-wrap">
              <table className="data-table">
                <thead>
                  <tr>
                    <th>Voucher</th>
                    <th>Date</th>
                    <th>Supplier</th>
                    <th>Sup. invoice</th>
                    <th className="text-center">Items</th>
                    <th className="text-center">Units</th>
                    <th className="text-right">Total</th>
                    <th className="text-right">Balance</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  {data.rows.map((p) => (
                    <tr key={p.id}>
                      <td>
                        <Link
                          href={`/purchases/${p.id}`}
                          className="font-semibold text-brand-700 hover:underline"
                        >
                          {p.voucher_no}
                        </Link>
                      </td>
                      <td className="whitespace-nowrap text-[12.5px] text-ink-500">
                        {formatDate(p.purchase_date)}
                      </td>
                      <td className="font-medium text-ink-800">{p.supplier}</td>
                      <td className="text-[12.5px] text-ink-500">{p.invoice_no}</td>
                      <td className="text-center">{p.items}</td>
                      <td className="text-center">{p.units}</td>
                      <td className="whitespace-nowrap text-right font-semibold tabular-nums text-ink-900">
                        {money(p.total)}
                      </td>
                      <td
                        className={cn(
                          "whitespace-nowrap text-right tabular-nums",
                          p.balance > 0 ? "font-semibold text-amber-600" : "text-ink-400"
                        )}
                      >
                        {p.balance > 0 ? money(p.balance) : "Settled"}
                      </td>
                      <td>
                        <Badge tone={p.status === "COMPLETED" ? "green" : "gray"}>
                          {titleCase(p.status)}
                        </Badge>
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
              basePath="/purchases"
              params={{ q: sp.q }}
            />
          </>
        )}
      </Card>
    </div>
  );
}
