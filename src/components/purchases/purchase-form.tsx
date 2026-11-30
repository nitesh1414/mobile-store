"use client";

import { useMemo, useState, useTransition } from "react";
import { useRouter } from "next/navigation";
import Link from "next/link";
import {
  Plus,
  Trash2,
  Loader2,
  Save,
  Search,
  Smartphone,
  Headphones,
  CheckCircle2,
  Package,
} from "lucide-react";
import { createPurchase, type PurchaseLineInput } from "@/lib/actions/purchases";
import type { ProductOption } from "@/lib/data/inventory";
import { cn, money, round2, todayISO, addDaysISO } from "@/lib/utils";

type Supplier = { id: number; name: string; phone: string | null; gstin: string | null; payable: number };

type Line = {
  key: string;
  product: ProductOption;
  quantity: number;
  unitCost: number;
  mrp: number;
  gstRate: number;
  imeiText: string;
  color: string;
};

export function PurchaseForm({
  products,
  suppliers,
}: {
  products: ProductOption[];
  suppliers: Supplier[];
}) {
  const router = useRouter();
  const [supplierId, setSupplierId] = useState<number | "">(suppliers[0]?.id ?? "");
  const [invoiceNo, setInvoiceNo] = useState("");
  const [purchaseDate, setPurchaseDate] = useState(todayISO());
  const [dueDate, setDueDate] = useState(addDaysISO(todayISO(), 15));
  const [paymentMethod, setPaymentMethod] = useState("CASH");
  const [paidAmount, setPaidAmount] = useState<number | "">("");
  const [discount, setDiscount] = useState(0);
  const [notes, setNotes] = useState("");
  const [lines, setLines] = useState<Line[]>([]);
  const [search, setSearch] = useState("");
  const [error, setError] = useState<string | null>(null);
  const [success, setSuccess] = useState<{ id: number; voucherNo: string } | null>(null);
  const [pending, start] = useTransition();

  const results = useMemo(() => {
    const q = search.trim().toLowerCase();
    if (!q) return [];
    return products
      .filter(
        (p) =>
          p.name.toLowerCase().includes(q) ||
          (p.sku ?? "").toLowerCase().includes(q) ||
          (p.brand ?? "").toLowerCase().includes(q) ||
          (p.barcode ?? "").toLowerCase().includes(q)
      )
      .slice(0, 8);
  }, [products, search]);

  const subtotal = round2(lines.reduce((s, l) => s + l.unitCost * l.quantity, 0));
  const taxAmount = round2(lines.reduce((s, l) => s + (l.unitCost * l.quantity * l.gstRate) / 100, 0));
  const total = round2(subtotal - discount + taxAmount);
  const paid = paidAmount === "" ? total : Number(paidAmount);
  const balance = round2(total - paid);

  function addLine(p: ProductOption) {
    setSearch("");
    setLines((prev) => [
      ...prev,
      {
        key: `${p.id}-${Date.now()}`,
        product: p,
        quantity: 1,
        unitCost: p.cost_price,
        mrp: p.mrp || p.selling_price,
        gstRate: p.gst_rate,
        imeiText: "",
        color: "",
      },
    ]);
  }

  function updateLine(key: string, patch: Partial<Line>) {
    setLines((prev) => prev.map((l) => (l.key === key ? { ...l, ...patch } : l)));
  }

  function removeLine(key: string) {
    setLines((prev) => prev.filter((l) => l.key !== key));
  }

  function submit() {
    setError(null);
    if (!supplierId) return setError("Choose a supplier.");
    if (!invoiceNo.trim()) return setError("Enter the supplier's invoice number.");
    if (lines.length === 0) return setError("Add at least one product.");

    const payload: PurchaseLineInput[] = [];
    for (const l of lines) {
      const imeis = l.imeiText
        .split(/[\s,;]+/)
        .map((s) => s.trim())
        .filter(Boolean);
      if (l.product.track_imei && imeis.length !== l.quantity) {
        setError(
          `${l.product.name}: enter exactly ${l.quantity} IMEI number(s) — found ${imeis.length}.`
        );
        return;
      }
      payload.push({
        productId: l.product.id,
        quantity: l.quantity,
        unitCost: l.unitCost,
        mrp: l.mrp,
        gstRate: l.gstRate,
        imeis: l.product.track_imei ? imeis : undefined,
        color: l.color,
      });
    }

    start(async () => {
      const res = await createPurchase({
        supplierId: Number(supplierId),
        invoiceNo,
        purchaseDate,
        dueDate,
        paymentMethod,
        paidAmount: paid,
        discount,
        notes,
        lines: payload,
      });
      if (res.ok) setSuccess({ id: res.purchaseId, voucherNo: res.voucherNo });
      else setError(res.error);
    });
  }

  if (success) {
    return (
      <div className="grid min-h-[60vh] place-items-center">
        <div className="card w-full max-w-md p-8 text-center animate-fade-up">
          <span className="mx-auto mb-4 grid size-14 place-items-center rounded-2xl bg-emerald-50 text-emerald-600">
            <CheckCircle2 className="size-7" />
          </span>
          <h2 className="text-xl font-semibold text-ink-950">Purchase recorded</h2>
          <p className="mt-1 text-[13.5px] text-ink-500">
            Voucher <b className="text-ink-800">{success.voucherNo}</b> saved and stock updated.
          </p>
          <div className="mt-6 flex flex-col gap-2">
            <Link href={`/purchases/${success.id}`} className="btn-primary">
              <Package className="size-4" /> View purchase
            </Link>
            <button
              type="button"
              onClick={() => {
                setSuccess(null);
                setLines([]);
                setInvoiceNo("");
                setPaidAmount("");
                setDiscount(0);
                setNotes("");
                router.refresh();
              }}
              className="btn-secondary"
            >
              <Plus className="size-4" /> New purchase
            </button>
          </div>
        </div>
      </div>
    );
  }

  return (
    <div className="grid grid-cols-1 gap-4 xl:grid-cols-[1fr_340px]">
      <div className="space-y-4">
        {/* supplier + invoice */}
        <div className="card p-5">
          <h3 className="card-title mb-4">Purchase details</h3>
          <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
              <label className="label">Supplier *</label>
              <select
                value={supplierId}
                onChange={(e) => setSupplierId(Number(e.target.value))}
                className="field"
              >
                <option value="">Select supplier</option>
                {suppliers.map((s) => (
                  <option key={s.id} value={s.id}>
                    {s.name}
                  </option>
                ))}
              </select>
              {supplierId !== "" && (
                <p className="mt-1 text-[11.5px] text-ink-500">
                  Outstanding payable:{" "}
                  <b className="text-ink-800">
                    {money(suppliers.find((s) => s.id === supplierId)?.payable ?? 0)}
                  </b>
                </p>
              )}
            </div>
            <div>
              <label className="label">Supplier invoice no. *</label>
              <input
                value={invoiceNo}
                onChange={(e) => setInvoiceNo(e.target.value)}
                placeholder="e.g. SPL-8123"
                className="field"
              />
            </div>
            <div>
              <label className="label">Purchase date</label>
              <input
                type="date"
                value={purchaseDate}
                onChange={(e) => setPurchaseDate(e.target.value)}
                className="field"
              />
            </div>
            <div>
              <label className="label">Payment due date</label>
              <input
                type="date"
                value={dueDate}
                onChange={(e) => setDueDate(e.target.value)}
                className="field"
              />
            </div>
          </div>
        </div>

        {/* add products */}
        <div className="card p-5">
          <div className="mb-3 flex items-center justify-between">
            <h3 className="card-title">Line items</h3>
            <span className="badge-gray">{lines.length} products</span>
          </div>

          <div className="relative">
            <Search className="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-ink-400" />
            <input
              value={search}
              onChange={(e) => setSearch(e.target.value)}
              placeholder="Search a product to add…"
              className="field pl-9"
            />
            {results.length > 0 && (
              <ul className="absolute z-20 mt-1 w-full overflow-hidden rounded-xl border border-ink-200 bg-white shadow-[var(--shadow-pop)]">
                {results.map((p) => (
                  <li key={p.id}>
                    <button
                      type="button"
                      onClick={() => addLine(p)}
                      className="flex w-full items-center gap-3 px-3 py-2.5 text-left hover:bg-brand-50"
                    >
                      <span
                        className={cn(
                          "grid size-8 place-items-center rounded-lg [&>svg]:size-4",
                          p.type === "MOBILE"
                            ? "bg-brand-50 text-brand-600"
                            : "bg-violet-50 text-violet-600"
                        )}
                      >
                        {p.type === "MOBILE" ? <Smartphone /> : <Headphones />}
                      </span>
                      <span className="min-w-0 flex-1">
                        <span className="block truncate text-[13px] font-semibold text-ink-900">
                          {p.name}
                        </span>
                        <span className="block text-[11px] text-ink-400">
                          {p.brand} · cost {money(p.cost_price)}
                        </span>
                      </span>
                      <Plus className="size-4 text-brand-600" />
                    </button>
                  </li>
                ))}
              </ul>
            )}
          </div>

          {lines.length === 0 ? (
            <div className="mt-4 rounded-xl border border-dashed border-ink-300 py-10 text-center">
              <p className="text-[13px] font-medium text-ink-600">No items added yet</p>
              <p className="mt-1 text-[12px] text-ink-400">
                Search above to add handsets or accessories.
              </p>
            </div>
          ) : (
            <div className="mt-4 space-y-3">
              {lines.map((l) => (
                <div key={l.key} className="rounded-xl border border-ink-200 p-3.5">
                  <div className="flex items-start justify-between gap-2">
                    <div>
                      <p className="text-[13px] font-semibold text-ink-900">{l.product.name}</p>
                      <p className="text-[11px] text-ink-400">
                        {l.product.brand} · GST {l.product.gst_rate}%
                        {l.product.track_imei && " · IMEI tracked"}
                      </p>
                    </div>
                    <button
                      type="button"
                      onClick={() => removeLine(l.key)}
                      className="rounded p-1 text-ink-400 hover:bg-red-50 hover:text-red-600"
                    >
                      <Trash2 className="size-4" />
                    </button>
                  </div>

                  <div className="mt-3 grid grid-cols-2 gap-2 sm:grid-cols-4">
                    <div>
                      <label className="mb-1 block text-[10.5px] font-semibold uppercase tracking-wide text-ink-400">
                        Qty
                      </label>
                      <input
                        type="number"
                        min="1"
                        value={l.quantity}
                        onChange={(e) =>
                          updateLine(l.key, { quantity: Math.max(1, Number(e.target.value)) })
                        }
                        className="field h-9 text-[12.5px]"
                      />
                    </div>
                    <div>
                      <label className="mb-1 block text-[10.5px] font-semibold uppercase tracking-wide text-ink-400">
                        Unit cost
                      </label>
                      <input
                        type="number"
                        step="0.01"
                        min="0"
                        value={l.unitCost}
                        onChange={(e) => updateLine(l.key, { unitCost: Number(e.target.value) })}
                        className="field h-9 text-[12.5px]"
                      />
                    </div>
                    <div>
                      <label className="mb-1 block text-[10.5px] font-semibold uppercase tracking-wide text-ink-400">
                        MRP
                      </label>
                      <input
                        type="number"
                        step="0.01"
                        min="0"
                        value={l.mrp}
                        onChange={(e) => updateLine(l.key, { mrp: Number(e.target.value) })}
                        className="field h-9 text-[12.5px]"
                      />
                    </div>
                    <div>
                      <label className="mb-1 block text-[10.5px] font-semibold uppercase tracking-wide text-ink-400">
                        Line total
                      </label>
                      <div className="flex h-9 items-center justify-end rounded-xl bg-ink-50 px-3 text-[12.5px] font-bold tabular-nums text-ink-900">
                        {money(l.unitCost * l.quantity)}
                      </div>
                    </div>
                  </div>

                  {l.product.track_imei && (
                    <div className="mt-2">
                      <label className="mb-1 block text-[10.5px] font-semibold uppercase tracking-wide text-ink-400">
                        IMEI numbers — {l.quantity} required (comma or newline separated)
                      </label>
                      <textarea
                        value={l.imeiText}
                        onChange={(e) => updateLine(l.key, { imeiText: e.target.value })}
                        rows={2}
                        placeholder="356789012345678, 356789012345679"
                        className={cn(
                          "field resize-none font-mono text-[12px]",
                          l.imeiText.trim() &&
                            l.imeiText.split(/[\s,;]+/).filter(Boolean).length !== l.quantity &&
                            "border-amber-400 bg-amber-50/40"
                        )}
                      />
                      <p className="mt-1 text-[10.5px] text-ink-400">
                        {l.imeiText.split(/[\s,;]+/).filter(Boolean).length} / {l.quantity} entered
                      </p>
                    </div>
                  )}
                </div>
              ))}
            </div>
          )}
        </div>
      </div>

      {/* summary */}
      <div className="card h-fit p-5 xl:sticky xl:top-20">
        <h3 className="card-title mb-4">Purchase summary</h3>
        <div className="space-y-2 text-[12.5px]">
          <div className="flex justify-between text-ink-600">
            <span>Subtotal</span>
            <span className="tabular-nums">{money(subtotal)}</span>
          </div>
          <div className="flex items-center justify-between text-ink-600">
            <span>Discount</span>
            <input
              type="number"
              min="0"
              value={discount || ""}
              onChange={(e) => setDiscount(Math.max(0, Number(e.target.value)))}
              placeholder="0"
              className="h-7 w-20 rounded-lg border border-ink-200 px-2 text-right text-[12px] tabular-nums outline-none focus:border-brand-500"
            />
          </div>
          <div className="flex justify-between text-ink-600">
            <span>GST</span>
            <span className="tabular-nums">{money(taxAmount)}</span>
          </div>
          <div className="flex items-baseline justify-between border-t border-ink-200 pt-2">
            <span className="text-[13px] font-bold text-ink-800">Total</span>
            <span className="text-[21px] font-bold tracking-tight tabular-nums text-ink-950">
              {money(total)}
            </span>
          </div>
        </div>

        <div className="mt-4 space-y-3">
          <div>
            <label className="label">Payment method</label>
            <select
              value={paymentMethod}
              onChange={(e) => setPaymentMethod(e.target.value)}
              className="field h-9 text-[12.5px]"
            >
              {["CASH", "UPI", "BANK", "CHEQUE", "CARD"].map((m) => (
                <option key={m} value={m}>
                  {m}
                </option>
              ))}
            </select>
          </div>
          <div>
            <label className="label">Amount paid now</label>
            <input
              type="number"
              min="0"
              value={paidAmount}
              onChange={(e) => setPaidAmount(e.target.value === "" ? "" : Number(e.target.value))}
              placeholder={String(total)}
              className="field h-9 text-[12.5px] tabular-nums"
            />
          </div>
          <div
            className={cn(
              "flex justify-between rounded-lg px-3 py-2 text-[12.5px] font-semibold",
              balance > 0 ? "bg-amber-50 text-amber-700" : "bg-emerald-50 text-emerald-700"
            )}
          >
            <span>{balance > 0 ? "Balance payable" : "Fully paid"}</span>
            <span className="tabular-nums">{balance > 0 ? money(balance) : "✓"}</span>
          </div>
          <div>
            <label className="label">Notes</label>
            <textarea
              value={notes}
              onChange={(e) => setNotes(e.target.value)}
              rows={2}
              className="field resize-none text-[12.5px]"
              placeholder="Optional remarks"
            />
          </div>
        </div>

        {error && (
          <div className="mt-3 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-[12px] font-medium text-red-700">
            {error}
          </div>
        )}

        <button
          type="button"
          onClick={submit}
          disabled={pending}
          className="btn-primary mt-4 h-11 w-full"
        >
          {pending ? <Loader2 className="size-4 animate-spin" /> : <Save className="size-4" />}
          {pending ? "Saving…" : "Save purchase"}
        </button>
      </div>
    </div>
  );
}
