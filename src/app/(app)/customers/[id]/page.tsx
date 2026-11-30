import Link from "next/link";
import { notFound } from "next/navigation";
import { ChevronLeft, Phone, Mail, MapPin, Receipt, Gift, CreditCard } from "lucide-react";
import { requireUser } from "@/lib/auth";
import { getCustomer } from "@/lib/data/parties";
import { PageHeader, Card, CardHeader, Badge, StatCard, EmptyState } from "@/components/ui";
import { money, formatDate, titleCase, cn } from "@/lib/utils";

export const dynamic = "force-dynamic";

export default async function CustomerDetailPage({ params }: { params: Promise<{ id: string }> }) {
  await requireUser();
  const { id } = await params;
  const detail = await getCustomer(Number(id));
  if (!detail) notFound();
  const { customer: c, sales, payments } = detail;
  const lifetime = sales.reduce((s, x) => s + (x.status === "COMPLETED" ? x.total : 0), 0);

  return (
    <div>
      <Link
        href="/customers"
        className="mb-4 inline-flex items-center gap-1 text-[13px] font-medium text-ink-500 hover:text-ink-900"
      >
        <ChevronLeft className="size-4" /> Customers
      </Link>

      <PageHeader eyebrow="Customer profile" title={c.name}>
        <Link href={`/pos`} className="btn-primary btn-sm">
          <Receipt className="size-4" /> New sale
        </Link>
      </PageHeader>

      <div className="mb-4 grid grid-cols-2 gap-4 lg:grid-cols-4">
        <StatCard label="Lifetime value" value={money(lifetime)} icon={<Receipt />} tone="brand" hint={`${sales.length} invoices`} />
        <StatCard label="Outstanding dues" value={money(c.receivable)} icon={<CreditCard />} tone={c.receivable > 0 ? "red" : "slate"} />
        <StatCard label="Loyalty points" value={String(c.loyalty_points)} icon={<Gift />} tone="amber" hint="1 point / ₹100" />
        <StatCard label="Customer since" value={formatDate(c.created_at)} tone="green" />
      </div>

      <div className="grid grid-cols-1 gap-4 lg:grid-cols-3">
        <Card>
          <CardHeader title="Contact" />
          <div className="space-y-3 p-5 text-[12.5px]">
            <div className="flex items-start gap-2">
              <Phone className="mt-0.5 size-3.5 text-ink-400" />
              <div>
                <p className="text-ink-500">Mobile</p>
                <p className="font-medium text-ink-800">{c.phone ?? "—"}</p>
                {c.alt_phone && <p className="text-ink-600">{c.alt_phone}</p>}
              </div>
            </div>
            {c.email && (
              <div className="flex items-start gap-2">
                <Mail className="mt-0.5 size-3.5 text-ink-400" />
                <div>
                  <p className="text-ink-500">Email</p>
                  <p className="font-medium text-ink-800">{c.email}</p>
                </div>
              </div>
            )}
            {c.address && (
              <div className="flex items-start gap-2">
                <MapPin className="mt-0.5 size-3.5 text-ink-400" />
                <div>
                  <p className="text-ink-500">Address</p>
                  <p className="font-medium text-ink-800">{c.address}</p>
                </div>
              </div>
            )}
            {c.dob && (
              <div className="flex justify-between border-t border-ink-100 pt-2">
                <span className="text-ink-500">Birthday</span>
                <span className="font-medium text-ink-800">{formatDate(c.dob)}</span>
              </div>
            )}
            <div className="flex justify-between">
              <span className="text-ink-500">Status</span>
              <Badge tone={c.status === "ACTIVE" ? "green" : "gray"}>{c.status}</Badge>
            </div>
            {c.notes && <p className="rounded-lg bg-ink-50 px-3 py-2 text-ink-600">{c.notes}</p>}
          </div>
        </Card>

        <Card className="lg:col-span-2">
          <CardHeader title="Purchase history" subtitle="Most recent invoices" action={<Link href={`/sales?q=${encodeURIComponent(c.name)}`} className="btn-ghost btn-sm">All sales</Link>} />
          {sales.length === 0 ? (
            <EmptyState title="No purchases yet" icon={<Receipt />} />
          ) : (
            <div className="table-wrap">
              <table className="data-table">
                <thead>
                  <tr>
                    <th>Invoice</th>
                    <th>Date</th>
                    <th>Payment</th>
                    <th className="text-right">Total</th>
                    <th className="text-right">Balance</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  {sales.map((s) => (
                    <tr key={s.id}>
                      <td>
                        <Link href={`/sales/${s.id}`} className="font-semibold text-brand-700 hover:underline">
                          {s.invoice_no}
                        </Link>
                      </td>
                      <td className="text-[12.5px] text-ink-500">{formatDate(s.sale_date)}</td>
                      <td className="text-[12.5px]">{titleCase(s.payment_method)}</td>
                      <td className="text-right font-semibold tabular-nums">{money(s.total)}</td>
                      <td className={cn("text-right tabular-nums", s.balance > 0 ? "font-semibold text-red-600" : "text-ink-300")}>
                        {s.balance > 0 ? money(s.balance) : "—"}
                      </td>
                      <td>
                        <Badge tone={s.status === "COMPLETED" ? "green" : "gray"}>{titleCase(s.status)}</Badge>
                      </td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          )}
        </Card>
      </div>

      <Card className="mt-4">
        <CardHeader title="Payment ledger" subtitle="Money received from this customer" />
        {payments.length === 0 ? (
          <EmptyState title="No payments recorded" icon={<CreditCard />} />
        ) : (
          <div className="table-wrap">
            <table className="data-table">
              <thead>
                <tr>
                  <th>Date</th>
                  <th>Method</th>
                  <th>Against</th>
                  <th className="text-right">Amount</th>
                </tr>
              </thead>
              <tbody>
                {payments.map((p, i) => (
                  <tr key={i}>
                    <td className="text-[12.5px] text-ink-500">{formatDate(p.paid_on)}</td>
                    <td className="text-[12.5px]">{titleCase(p.method)}</td>
                    <td className="text-[12.5px] text-ink-500">{titleCase(p.reference_type)}</td>
                    <td className="text-right font-semibold tabular-nums text-emerald-600">{money(p.amount)}</td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        )}
      </Card>
    </div>
  );
}
