import Link from "next/link";
import { notFound } from "next/navigation";
import { ChevronLeft, Printer, Download, CreditCard, Smartphone, ShieldCheck } from "lucide-react";
import { requireUser } from "@/lib/auth";
import { getSale } from "@/lib/data/sales";
import { getSettings } from "@/lib/data/dashboard";
import { Badge, Card, CardHeader } from "@/components/ui";
import { CancelSaleButton } from "@/components/sales/cancel-sale-button";
import { money, formatDate, titleCase } from "@/lib/utils";
import { PrintButton } from "@/components/sales/print-button";

export const dynamic = "force-dynamic";

export default async function SaleDetailPage({ params }: { params: Promise<{ id: string }> }) {
  const user = await requireUser();
  const { id } = await params;
  const detail = await getSale(Number(id));
  if (!detail) notFound();
  const settings = await getSettings();
  const { sale, items, payments } = detail;

  const gstGroups = new Map<string, { taxable: number; tax: number }>();
  for (const item of items) {
    const key = String(item.gst_rate);
    const base = item.line_total - item.tax_amount;
    const g = gstGroups.get(key) ?? { taxable: 0, tax: 0 };
    g.taxable += base;
    g.tax += item.tax_amount;
    gstGroups.set(key, g);
  }

  return (
    <div>
      <div className="mb-4 flex flex-wrap items-center justify-between gap-3 no-print">
        <Link
          href="/sales"
          className="inline-flex items-center gap-1 text-[13px] font-medium text-ink-500 hover:text-ink-900"
        >
          <ChevronLeft className="size-4" /> All sales
        </Link>
        <div className="flex items-center gap-2">
          <CancelSaleButton saleId={sale.id} disabled={sale.status !== "COMPLETED" || user.role === "CASHIER"} />
          <PrintButton />
        </div>
      </div>

      <div className="print-area card overflow-hidden">
        {/* Invoice header */}
        <div className="flex flex-wrap items-start justify-between gap-6 border-b border-ink-200 bg-gradient-to-br from-ink-50 to-white px-6 py-6 sm:px-8">
          <div className="flex items-start gap-3">
            <span className="grid size-12 place-items-center rounded-2xl bg-brand-600 text-white">
              <Smartphone className="size-6" />
            </span>
            <div>
              <h1 className="text-[19px] font-bold tracking-[-0.02em] text-ink-950">
                {settings.shop_name}
              </h1>
              <p className="text-[12px] font-medium text-ink-500">{settings.shop_tagline}</p>
              <p className="mt-1 max-w-[280px] text-[11.5px] leading-snug text-ink-500">
                {settings.shop_address}
              </p>
              <p className="mt-0.5 text-[11.5px] text-ink-500">
                {settings.shop_phone} · GSTIN {settings.shop_gstin}
              </p>
            </div>
          </div>

          <div className="text-right">
            <p className="text-[11px] font-bold uppercase tracking-[0.14em] text-brand-600">
              Tax Invoice
            </p>
            <p className="text-[22px] font-bold tracking-tight text-ink-950">{sale.invoice_no}</p>
            <p className="text-[12px] text-ink-500">{formatDate(sale.sale_date)}</p>
            <div className="mt-2 flex justify-end gap-1.5">
              <Badge tone={sale.status === "COMPLETED" ? "green" : sale.status === "CANCELLED" ? "red" : "amber"}>
                {titleCase(sale.status)}
              </Badge>
              <Badge tone="gray">{titleCase(sale.payment_method)}</Badge>
            </div>
          </div>
        </div>

        {/* Parties */}
        <div className="grid grid-cols-1 gap-px border-b border-ink-200 bg-ink-200 sm:grid-cols-3">
          <div className="bg-white px-6 py-4">
            <p className="mb-1 text-[10.5px] font-bold uppercase tracking-wider text-ink-400">
              Billed to
            </p>
            <p className="text-[13.5px] font-semibold text-ink-900">{sale.customer_name}</p>
            {sale.customer_phone && <p className="text-[12px] text-ink-500">{sale.customer_phone}</p>}
            {sale.customer_address && (
              <p className="max-w-[220px] text-[11.5px] leading-snug text-ink-500">
                {sale.customer_address}
              </p>
            )}
            {sale.customer_gstin && (
              <p className="text-[11.5px] text-ink-500">GSTIN {sale.customer_gstin}</p>
            )}
          </div>
          <div className="bg-white px-6 py-4">
            <p className="mb-1 text-[10.5px] font-bold uppercase tracking-wider text-ink-400">
              Served by
            </p>
            <p className="text-[13.5px] font-semibold text-ink-900">{sale.salesman_name ?? "—"}</p>
            <p className="text-[11.5px] text-ink-500">Cashier / Salesman</p>
            {sale.finance_company && (
              <>
                <p className="mt-2 text-[10.5px] font-bold uppercase tracking-wider text-ink-400">
                  Finance
                </p>
                <p className="text-[12px] font-semibold text-ink-800">{sale.finance_company}</p>
                <p className="text-[11.5px] text-ink-500">
                  ₹{sale.emi_amount.toFixed(0)} × {sale.emi_months} months
                </p>
              </>
            )}
          </div>
          <div className="bg-white px-6 py-4">
            <p className="mb-1 text-[10.5px] font-bold uppercase tracking-wider text-ink-400">
              Payment summary
            </p>
            <div className="space-y-1 text-[12px]">
              <div className="flex justify-between">
                <span className="text-ink-500">Paid</span>
                <span className="font-semibold text-emerald-600">{money(sale.paid_amount)}</span>
              </div>
              <div className="flex justify-between">
                <span className="text-ink-500">Balance</span>
                <span className={sale.balance > 0 ? "font-semibold text-red-600" : "text-ink-400"}>
                  {money(sale.balance)}
                </span>
              </div>
              <div className="flex justify-between border-t border-dashed border-ink-200 pt-1">
                <span className="font-semibold text-ink-700">Invoice total</span>
                <span className="font-bold text-ink-950">{money(sale.total)}</span>
              </div>
            </div>
          </div>
        </div>

        {/* Items */}
        <div className="table-wrap">
          <table className="w-full text-left text-[12.5px]">
            <thead>
              <tr className="bg-ink-50/70">
                <th className="px-6 py-2.5 text-[10.5px] font-bold uppercase tracking-wider text-ink-500">#</th>
                <th className="px-3 py-2.5 text-[10.5px] font-bold uppercase tracking-wider text-ink-500">Description</th>
                <th className="px-3 py-2.5 text-[10.5px] font-bold uppercase tracking-wider text-ink-500">IMEI / Serial</th>
                <th className="px-3 py-2.5 text-[10.5px] font-bold uppercase tracking-wider text-ink-500">HSN</th>
                <th className="px-3 py-2.5 text-center text-[10.5px] font-bold uppercase tracking-wider text-ink-500">Qty</th>
                <th className="px-3 py-2.5 text-right text-[10.5px] font-bold uppercase tracking-wider text-ink-500">Rate</th>
                <th className="px-3 py-2.5 text-right text-[10.5px] font-bold uppercase tracking-wider text-ink-500">GST</th>
                <th className="px-6 py-2.5 text-right text-[10.5px] font-bold uppercase tracking-wider text-ink-500">Amount</th>
              </tr>
            </thead>
            <tbody>
              {items.map((item, idx) => (
                <tr key={item.id} className="border-b border-ink-100">
                  <td className="px-6 py-3 text-ink-400">{idx + 1}</td>
                  <td className="px-3 py-3">
                    <p className="font-semibold text-ink-900">{item.product_name}</p>
                    <p className="text-[11px] text-ink-400">
                      {[item.brand, item.color, item.sku].filter(Boolean).join(" · ")}
                    </p>
                  </td>
                  <td className="px-3 py-3 font-mono text-[11.5px] text-brand-700">
                    {item.imei ?? "—"}
                  </td>
                  <td className="px-3 py-3 text-ink-500">{item.hsn_code ?? "—"}</td>
                  <td className="px-3 py-3 text-center">{item.quantity}</td>
                  <td className="px-3 py-3 text-right tabular-nums">{money(item.unit_price)}</td>
                  <td className="px-3 py-3 text-right tabular-nums text-ink-500">
                    {item.gst_rate}%
                  </td>
                  <td className="px-6 py-3 text-right font-semibold tabular-nums text-ink-900">
                    {money(item.line_total)}
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>

        {/* Totals */}
        <div className="flex flex-col-reverse gap-6 px-6 py-5 sm:flex-row sm:justify-between sm:px-8">
          <div className="max-w-md">
            <p className="mb-2 text-[10.5px] font-bold uppercase tracking-wider text-ink-400">
              Tax summary
            </p>
            <table className="text-[11.5px]">
              <thead>
                <tr className="text-ink-400">
                  <th className="pr-6 text-left font-medium">GST rate</th>
                  <th className="pr-6 text-right font-medium">Taxable</th>
                  <th className="pr-6 text-right font-medium">CGST</th>
                  <th className="text-right font-medium">SGST</th>
                </tr>
              </thead>
              <tbody>
                {[...gstGroups.entries()].map(([rate, g]) => (
                  <tr key={rate} className="text-ink-700">
                    <td className="pr-6">{rate}%</td>
                    <td className="pr-6 text-right tabular-nums">{money(g.taxable)}</td>
                    <td className="pr-6 text-right tabular-nums">{money(g.tax / 2)}</td>
                    <td className="text-right tabular-nums">{money(g.tax / 2)}</td>
                  </tr>
                ))}
              </tbody>
            </table>
            <p className="mt-4 flex items-start gap-1.5 text-[10.5px] leading-snug text-ink-400">
              <ShieldCheck className="mt-0.5 size-3 shrink-0" />
              {settings.invoice_footer}
            </p>
          </div>

          <div className="w-full sm:w-[280px]">
            <div className="space-y-1.5 text-[12.5px]">
              <div className="flex justify-between text-ink-600">
                <span>Subtotal</span>
                <span className="tabular-nums">{money(sale.subtotal)}</span>
              </div>
              {sale.discount > 0 && (
                <div className="flex justify-between text-emerald-600">
                  <span>Discount</span>
                  <span className="tabular-nums">−{money(sale.discount)}</span>
                </div>
              )}
              <div className="flex justify-between text-ink-600">
                <span>GST (included)</span>
                <span className="tabular-nums">{money(sale.tax_amount)}</span>
              </div>
              <div className="flex items-baseline justify-between border-t border-ink-300 pt-2">
                <span className="text-[13px] font-bold text-ink-800">Grand total</span>
                <span className="text-[20px] font-bold tracking-tight tabular-nums text-ink-950">
                  {money(sale.total)}
                </span>
              </div>
            </div>
            <p className="mt-4 text-center text-[10.5px] text-ink-400">
              Thank you for shopping with {settings.shop_name}!
            </p>
          </div>
        </div>
      </div>

      {/* Payment history / notes (screen only) */}
      <div className="mt-4 grid grid-cols-1 gap-4 lg:grid-cols-2 no-print">
        <Card>
          <CardHeader title="Payments received" subtitle="Settlements recorded against this invoice" />
          <ul className="divide-y divide-ink-100">
            {payments.length === 0 && (
              <li className="px-5 py-6 text-center text-[12.5px] text-ink-500">No payments recorded.</li>
            )}
            {payments.map((p, i) => (
              <li key={i} className="flex items-center justify-between px-5 py-3">
                <div className="flex items-center gap-2.5">
                  <span className="grid size-8 place-items-center rounded-lg bg-emerald-50 text-emerald-600">
                    <CreditCard className="size-4" />
                  </span>
                  <div>
                    <p className="text-[13px] font-semibold text-ink-800">{titleCase(p.method)}</p>
                    <p className="text-[11.5px] text-ink-400">{formatDate(p.paid_on)}</p>
                  </div>
                </div>
                <span className="text-[13px] font-semibold text-ink-900">{money(p.amount)}</span>
              </li>
            ))}
          </ul>
        </Card>

        <Card>
          <CardHeader title="Invoice notes" />
          <div className="space-y-3 p-5 text-[12.5px]">
            <div className="flex justify-between">
              <span className="text-ink-500">Created by</span>
              <span className="font-medium text-ink-800">{sale.salesman_name ?? "—"}</span>
            </div>
            <div className="flex justify-between">
              <span className="text-ink-500">Payment method</span>
              <span className="font-medium text-ink-800">{titleCase(sale.payment_method)}</span>
            </div>
            {sale.notes && (
              <div>
                <span className="text-ink-500">Notes</span>
                <p className="mt-1 rounded-lg bg-ink-50 px-3 py-2 text-ink-700">{sale.notes}</p>
              </div>
            )}
            {sale.cancel_reason && (
              <div className="rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-red-700">
                <b>Cancelled:</b> {sale.cancel_reason}
              </div>
            )}
            <Link
              href="/payments/new"
              className="btn-secondary btn-sm w-full"
            >
              <Download className="size-3.5" /> Record additional payment
            </Link>
          </div>
        </Card>
      </div>
    </div>
  );
}
