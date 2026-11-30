import Link from "next/link";
import { Search, Receipt, Plus, ScanBarcode } from "lucide-react";
import { requireUser } from "@/lib/auth";
import { listSales } from "@/lib/data/sales";
import { PageHeader, Card, Badge, EmptyState } from "@/components/ui";
import { Pagination } from "@/components/pagination";
import { money, formatDate, titleCase, cn } from "@/lib/utils";

export const metadata = { title: "Sales" };
export const dynamic = "force-dynamic";

const STATUS_TABS = [
  { key: "ALL", label: "All" },
  { key: "COMPLETED", label: "Completed" },
  { key: "CANCELLED", label: "Cancelled" },
  { key: "RETURNED", label: "Returned" },
];

export default async function SalesPage({
  searchParams,
}: {
  searchParams: Promise<Record<string, string | undefined>>;
}) {
  const sp = await searchParams;
  await requireUser();
  const status = sp.status ?? "ALL";

  const data = await listSales({
    q: sp.q,
    status,
    method: sp.method,
    from: sp.from,
    to: sp.to,
    page: sp.page ? Number(sp.page) : 1,
  });

  return (
    <div>
      <PageHeader
        eyebrow="Sales"
        title="Sales invoices"
        description="Every counter bill with payment status, IMEI linkage and GST details."
      >
        <Link href="/sales?paid=1" className="btn-secondary btn-sm">
          <Receipt className="size-4" /> Dues only
        </Link>
        <Link href="/pos" className="btn-primary btn-sm">
          <ScanBarcode className="size-4" /> New sale
        </Link>
      </PageHeader>

      <Card>
        <div className="flex flex-wrap items-center justify-between gap-3 border-b border-ink-100 px-5 py-3.5">
          <div className="flex flex-wrap gap-1">
            {STATUS_TABS.map((t) => (
              <Link
                key={t.key}
                href={`/sales${t.key === "ALL" ? "" : `?status=${t.key}`}`}
                className={cn(
                  "rounded-lg px-3 py-1.5 text-[13px] font-semibold transition",
                  status === t.key ? "bg-brand-600 text-white" : "text-ink-600 hover:bg-ink-100"
                )}
              >
                {t.label}
              </Link>
            ))}
          </div>
          <form action="/sales" className="flex flex-wrap items-center gap-2">
            <input type="hidden" name="status" value={status} />
            <div className="relative">
              <Search className="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-ink-400" />
              <input
                type="search"
                name="q"
                defaultValue={sp.q}
                placeholder="Invoice, customer or phone…"
                className="field h-9 min-w-[230px] pl-9 text-[13px]"
              />
            </div>
            <input
              type="date"
              name="from"
              defaultValue={sp.from}
              className="field h-9 w-[145px] text-[12.5px]"
              title="From date"
            />
            <input
              type="date"
              name="to"
              defaultValue={sp.to}
              className="field h-9 w-[145px] text-[12.5px]"
              title="To date"
            />
            <button type="submit" className="btn-secondary btn-sm">
              Filter
            </button>
          </form>
        </div>

        <div className="flex flex-wrap items-center gap-4 border-b border-ink-100 bg-ink-50/50 px-5 py-2.5 text-[12.5px]">
          <span className="text-ink-500">
            <b className="text-ink-900">{data.total}</b> invoices
          </span>
          <span className="text-ink-500">
            Total value <b className="text-ink-900">{money(data.totalValue)}</b>
          </span>
        </div>

        {data.rows.length === 0 ? (
          <EmptyState
            title="No invoices found"
            description="Sales recorded at the POS will appear here."
            icon={<Receipt />}
            action={
              <Link href="/pos" className="btn-primary btn-sm">
                <Plus className="size-4" /> Start a sale
              </Link>
            }
          />
        ) : (
          <>
            <div className="table-wrap">
              <table className="data-table">
                <thead>
                  <tr>
                    <th>Invoice</th>
                    <th>Date</th>
                    <th>Customer</th>
                    <th>Cashier</th>
                    <th className="text-center">Items</th>
                    <th>Payment</th>
                    <th className="text-right">Total</th>
                    <th className="text-right">Balance</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  {data.rows.map((s) => (
                    <tr key={s.id}>
                      <td>
                        <Link
                          href={`/sales/${s.id}`}
                          className="font-semibold text-brand-700 hover:underline"
                        >
                          {s.invoice_no}
                        </Link>
                      </td>
                      <td className="whitespace-nowrap text-[12.5px] text-ink-500">
                        {formatDate(s.sale_date)}
                      </td>
                      <td>
                        <span className="font-medium text-ink-800">{s.customer_name}</span>
                        {s.customer_phone && (
                          <span className="block text-[11px] text-ink-400">{s.customer_phone}</span>
                        )}
                      </td>
                      <td className="text-[12.5px] text-ink-500">{s.salesman ?? "—"}</td>
                      <td className="text-center">{s.items}</td>
                      <td>
                        <Badge tone={s.payment_method === "EMI" ? "violet" : "gray"}>
                          {titleCase(s.payment_method)}
                        </Badge>
                      </td>
                      <td className="whitespace-nowrap text-right font-semibold tabular-nums text-ink-900">
                        {money(s.total)}
                      </td>
                      <td
                        className={cn(
                          "whitespace-nowrap text-right tabular-nums",
                          s.balance > 0 ? "font-semibold text-red-600" : "text-ink-400"
                        )}
                      >
                        {s.balance > 0 ? money(s.balance) : "Paid"}
                      </td>
                      <td>
                        <Badge
                          tone={
                            s.status === "COMPLETED"
                              ? "green"
                              : s.status === "CANCELLED"
                                ? "red"
                                : "amber"
                          }
                        >
                          {titleCase(s.status)}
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
              basePath="/sales"
              params={{ q: sp.q, status: sp.status, method: sp.method, from: sp.from, to: sp.to }}
            />
          </>
        )}
      </Card>
    </div>
  );
}
