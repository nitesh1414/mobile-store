import Link from "next/link";
import { notFound } from "next/navigation";
import { ChevronLeft, Printer, Building2, CreditCard, Package } from "lucide-react";
import { requireRole } from "@/lib/auth";
import { getPurchase } from "@/lib/data/purchases";
import { getSettings } from "@/lib/data/dashboard";
import { Card, CardHeader, Badge } from "@/components/ui";
import { PrintButton } from "@/components/sales/print-button";
import { money, formatDate, titleCase } from "@/lib/utils";

export const dynamic = "force-dynamic";

export default async function PurchaseDetailPage({ params }: { params: Promise<{ id: string }> }) {
  await requireRole("ADMIN", "MANAGER");
  const { id } = await params;
  const detail = await getPurchase(Number(id));
  if (!detail) notFound();
  const settings = await getSettings();
  const { purchase: p, items, payments } = detail;

  return (
    <div>
      <div className="mb-4 flex flex-wrap items-center justify-between gap-3 no-print">
        <Link
          href="/purchases"
          className="inline-flex items-center gap-1 text-[13px] font-medium text-ink-500 hover:text-ink-900"
        >
          <ChevronLeft className="size-4" /> All purchases
        </Link>
        <PrintButton />
      </div>

      <div className="print-area card overflow-hidden">
        <div className="flex flex-wrap items-start justify-between gap-6 border-b border-ink-200 bg-gradient-to-br from-ink-50 to-white px-6 py-6 sm:px-8">
          <div>
            <p className="text-[11px] font-bold uppercase tracking-[0.14em] text-brand-600">
              Purchase Voucher
            </p>
            <p className="text-[22px] font-bold tracking-tight text-ink-950">{p.voucher_no}</p>
            <p className="text-[12px] text-ink-500">
              {settings.shop_name} · Supplier invoice {p.invoice_no}
            </p>
            <p className="text-[12px] text-ink-500">Purchased on {formatDate(p.purchase_date)}</p>
          </div>
          <div className="text-right">
            <p className="text-[10.5px] font-bold uppercase tracking-wider text-ink-400">Supplier</p>
            <p className="text-[14px] font-semibold text-ink-900">{p.supplier_name}</p>
            {p.supplier_phone && <p className="text-[12px] text-ink-500">{p.supplier_phone}</p>}
            {p.supplier_gstin && (
              <p className="text-[11.5px] text-ink-500">GSTIN {p.supplier_gstin}</p>
            )}
            <div className="mt-2 flex justify-end">
              <Badge tone={p.balance > 0 ? "amber" : "green"}>
                {p.balance > 0 ? `Balance ${money(p.balance)}` : "Fully paid"}
              </Badge>
            </div>
          </div>
        </div>

        <div className="table-wrap">
          <table className="w-full text-left text-[12.5px]">
            <thead>
              <tr className="bg-ink-50/70">
                <th className="px-6 py-2.5 text-[10.5px] font-bold uppercase tracking-wider text-ink-500">Product</th>
                <th className="px-3 py-2.5 text-[10.5px] font-bold uppercase tracking-wider text-ink-500">SKU</th>
                <th className="px-3 py-2.5 text-center text-[10.5px] font-bold uppercase tracking-wider text-ink-500">Qty</th>
                <th className="px-3 py-2.5 text-center text-[10.5px] font-bold uppercase tracking-wider text-ink-500">IMEIs</th>
                <th className="px-3 py-2.5 text-right text-[10.5px] font-bold uppercase tracking-wider text-ink-500">Unit cost</th>
                <th className="px-3 py-2.5 text-right text-[10.5px] font-bold uppercase tracking-wider text-ink-500">MRP</th>
                <th className="px-3 py-2.5 text-right text-[10.5px] font-bold uppercase tracking-wider text-ink-500">GST</th>
                <th className="px-6 py-2.5 text-right text-[10.5px] font-bold uppercase tracking-wider text-ink-500">Amount</th>
              </tr>
            </thead>
            <tbody>
              {items.map((item) => (
                <tr key={item.id} className="border-b border-ink-100">
                  <td className="px-6 py-3">
                    <Link href={`/products/${item.product_id}`} className="font-semibold text-ink-900 hover:text-brand-700">
                      {item.product_name}
                    </Link>
                    <span className="block text-[11px] text-ink-400">{item.brand}</span>
                  </td>
                  <td className="px-3 py-3 text-ink-500">{item.sku ?? "—"}</td>
                  <td className="px-3 py-3 text-center">{item.quantity}</td>
                  <td className="px-3 py-3 text-center text-ink-500">
                    {item.track_imei ? item.imei_count : "—"}
                  </td>
                  <td className="px-3 py-3 text-right tabular-nums">{money(item.unit_cost)}</td>
                  <td className="px-3 py-3 text-right tabular-nums">{money(item.mrp)}</td>
                  <td className="px-3 py-3 text-right tabular-nums text-ink-500">{item.gst_rate}%</td>
                  <td className="px-6 py-3 text-right font-semibold tabular-nums text-ink-900">
                    {money(item.line_total)}
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>

        <div className="flex justify-end px-6 py-5 sm:px-8">
          <div className="w-full space-y-1.5 text-[12.5px] sm:w-[280px]">
            <div className="flex justify-between text-ink-600">
              <span>Subtotal</span>
              <span className="tabular-nums">{money(p.subtotal)}</span>
            </div>
            {p.discount > 0 && (
              <div className="flex justify-between text-emerald-600">
                <span>Discount</span>
                <span className="tabular-nums">−{money(p.discount)}</span>
              </div>
            )}
            <div className="flex justify-between text-ink-600">
              <span>GST</span>
              <span className="tabular-nums">{money(p.tax_amount)}</span>
            </div>
            <div className="flex items-baseline justify-between border-t border-ink-300 pt-2">
              <span className="text-[13px] font-bold text-ink-800">Total</span>
              <span className="text-[20px] font-bold tracking-tight tabular-nums text-ink-950">
                {money(p.total)}
              </span>
            </div>
            <div className="flex justify-between text-emerald-600">
              <span>Paid</span>
              <span className="tabular-nums">{money(p.paid_amount)}</span>
            </div>
            <div className="flex justify-between font-semibold text-ink-900">
              <span>Balance</span>
              <span className="tabular-nums">{money(p.balance)}</span>
            </div>
          </div>
        </div>
      </div>

      <div className="mt-4 grid grid-cols-1 gap-4 lg:grid-cols-2 no-print">
        <Card>
          <CardHeader title="Payments made" subtitle="Settlements against this voucher" />
          <ul className="divide-y divide-ink-100">
            {payments.length === 0 && (
              <li className="px-5 py-6 text-center text-[12.5px] text-ink-500">No payments recorded.</li>
            )}
            {payments.map((pay, i) => (
              <li key={i} className="flex items-center justify-between px-5 py-3">
                <div className="flex items-center gap-2.5">
                  <span className="grid size-8 place-items-center rounded-lg bg-brand-50 text-brand-600">
                    <CreditCard className="size-4" />
                  </span>
                  <div>
                    <p className="text-[13px] font-semibold text-ink-800">{titleCase(pay.method)}</p>
                    <p className="text-[11.5px] text-ink-400">{formatDate(pay.paid_on)}</p>
                  </div>
                </div>
                <span className="text-[13px] font-semibold text-ink-900">{money(pay.amount)}</span>
              </li>
            ))}
          </ul>
        </Card>

        <Card>
          <CardHeader title="Voucher info" />
          <div className="space-y-3 p-5 text-[12.5px]">
            <div className="flex justify-between">
              <span className="text-ink-500">Payment method</span>
              <span className="font-medium text-ink-800">{titleCase(p.payment_method)}</span>
            </div>
            <div className="flex justify-between">
              <span className="text-ink-500">Due date</span>
              <span className="font-medium text-ink-800">{formatDate(p.due_date)}</span>
            </div>
            <div className="flex justify-between">
              <span className="text-ink-500">Recorded by</span>
              <span className="font-medium text-ink-800">{p.created_by_name ?? "—"}</span>
            </div>
            {p.notes && (
              <div className="rounded-lg bg-ink-50 px-3 py-2 text-ink-700">{p.notes}</div>
            )}
            <Link href={`/suppliers/${p.supplier_id}`} className="btn-secondary btn-sm w-full">
              <Building2 className="size-3.5" /> Open supplier
            </Link>
            <Link href="/inventory/units?status=IN_STOCK" className="btn-ghost btn-sm w-full">
              <Package className="size-3.5" /> View stock units
            </Link>
          </div>
        </Card>
      </div>
    </div>
  );
}
