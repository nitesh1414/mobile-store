import Link from "next/link";
import { notFound } from "next/navigation";
import { ChevronLeft, Phone, Mail, MapPin, Truck, CreditCard, Building2 } from "lucide-react";
import { requireRole } from "@/lib/auth";
import { getSupplier } from "@/lib/data/parties";
import { PageHeader, Card, CardHeader, Badge, StatCard, EmptyState } from "@/components/ui";
import { money, formatDate, titleCase, cn } from "@/lib/utils";

export const dynamic = "force-dynamic";

export default async function SupplierDetailPage({ params }: { params: Promise<{ id: string }> }) {
  await requireRole("ADMIN", "MANAGER");
  const { id } = await params;
  const detail = await getSupplier(Number(id));
  if (!detail) notFound();
  const { supplier: s, purchases, payments } = detail;
  const purchaseValue = purchases.reduce((sum, p) => sum + p.total, 0);
  const paid = payments.reduce((sum, p) => sum + p.amount, 0);

  return (
    <div>
      <Link
        href="/suppliers"
        className="mb-4 inline-flex items-center gap-1 text-[13px] font-medium text-ink-500 hover:text-ink-900"
      >
        <ChevronLeft className="size-4" /> Suppliers
      </Link>

      <PageHeader eyebrow="Supplier profile" title={s.name}>
        <Link href="/purchases/new" className="btn-primary btn-sm">
          <Truck className="size-4" /> New purchase
        </Link>
      </PageHeader>

      <div className="mb-4 grid grid-cols-2 gap-4 lg:grid-cols-4">
        <StatCard label="Outstanding payable" value={money(Math.max(0, s.payable))} icon={<CreditCard />} tone={s.payable > 0 ? "red" : "green"} />
        <StatCard label="Purchase value" value={money(purchaseValue)} icon={<Truck />} tone="brand" hint={`${purchases.length} vouchers`} />
        <StatCard label="Paid to date" value={money(paid)} tone="green" />
        <StatCard label="Opening balance" value={money(s.opening_balance)} tone="slate" />
      </div>

      <div className="grid grid-cols-1 gap-4 lg:grid-cols-3">
        <Card>
          <CardHeader title="Contact & tax" />
          <div className="space-y-3 p-5 text-[12.5px]">
            <div className="flex items-start gap-2">
              <Building2 className="mt-0.5 size-3.5 text-ink-400" />
              <div>
                <p className="text-ink-500">Contact person</p>
                <p className="font-medium text-ink-800">{s.contact_person ?? "—"}</p>
              </div>
            </div>
            <div className="flex items-start gap-2">
              <Phone className="mt-0.5 size-3.5 text-ink-400" />
              <div>
                <p className="text-ink-500">Phone</p>
                <p className="font-medium text-ink-800">{s.phone ?? "—"}</p>
                {s.alt_phone && <p className="text-ink-600">{s.alt_phone}</p>}
              </div>
            </div>
            {s.email && (
              <div className="flex items-start gap-2">
                <Mail className="mt-0.5 size-3.5 text-ink-400" />
                <div>
                  <p className="text-ink-500">Email</p>
                  <p className="font-medium text-ink-800">{s.email}</p>
                </div>
              </div>
            )}
            {s.address && (
              <div className="flex items-start gap-2">
                <MapPin className="mt-0.5 size-3.5 text-ink-400" />
                <div>
                  <p className="text-ink-500">Address</p>
                  <p className="font-medium text-ink-800">{s.address}</p>
                </div>
              </div>
            )}
            {s.gstin && (
              <div className="flex justify-between border-t border-ink-100 pt-2">
                <span className="text-ink-500">GSTIN</span>
                <span className="font-mono font-medium text-ink-800">{s.gstin}</span>
              </div>
            )}
            <div className="flex justify-between">
              <span className="text-ink-500">Status</span>
              <Badge tone={s.status === "ACTIVE" ? "green" : "gray"}>{s.status}</Badge>
            </div>
          </div>
        </Card>

        <Card className="lg:col-span-2">
          <CardHeader title="Purchase history" subtitle="Recent stock inward vouchers" />
          {purchases.length === 0 ? (
            <EmptyState title="No purchases yet" icon={<Truck />} />
          ) : (
            <div className="table-wrap">
              <table className="data-table">
                <thead>
                  <tr>
                    <th>Voucher</th>
                    <th>Date</th>
                    <th>Sup. invoice</th>
                    <th className="text-right">Total</th>
                    <th className="text-right">Balance</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  {purchases.map((p) => (
                    <tr key={p.id}>
                      <td>
                        <Link href={`/purchases/${p.id}`} className="font-semibold text-brand-700 hover:underline">
                          {p.voucher_no}
                        </Link>
                      </td>
                      <td className="text-[12.5px] text-ink-500">{formatDate(p.purchase_date)}</td>
                      <td className="text-[12.5px] text-ink-500">{p.invoice_no}</td>
                      <td className="text-right font-semibold tabular-nums">{money(p.total)}</td>
                      <td className={cn("text-right tabular-nums", p.balance > 0 ? "font-semibold text-amber-600" : "text-ink-300")}>
                        {p.balance > 0 ? money(p.balance) : "—"}
                      </td>
                      <td>
                        <Badge tone={p.status === "COMPLETED" ? "green" : "gray"}>{titleCase(p.status)}</Badge>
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
        <CardHeader title="Payments made" subtitle="Settlements to this supplier" />
        {payments.length === 0 ? (
          <EmptyState title="No payments recorded" icon={<CreditCard />} />
        ) : (
          <div className="table-wrap">
            <table className="data-table">
              <thead>
                <tr>
                  <th>Date</th>
                  <th>Method</th>
                  <th className="text-right">Amount</th>
                </tr>
              </thead>
              <tbody>
                {payments.map((p, i) => (
                  <tr key={i}>
                    <td className="text-[12.5px] text-ink-500">{formatDate(p.paid_on)}</td>
                    <td className="text-[12.5px]">{titleCase(p.method)}</td>
                    <td className="text-right font-semibold tabular-nums text-red-600">−{money(p.amount)}</td>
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
