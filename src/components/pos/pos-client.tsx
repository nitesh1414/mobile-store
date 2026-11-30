"use client";

import { useMemo, useState, useTransition } from "react";
import { useRouter } from "next/navigation";
import {
  Search,
  Plus,
  Minus,
  Trash2,
  X,
  Smartphone,
  Headphones,
  Loader2,
  CheckCircle2,
  Receipt,
  User,
  CreditCard,
  Banknote,
  QrCode,
  Building2,
  ScanBarcode,
} from "lucide-react";
import { checkout, type CartLine } from "@/lib/actions/sales";
import type { ProductOption } from "@/lib/data/inventory";
import { cn, money, round2 } from "@/lib/utils";

type Unit = {
  id: number;
  productId: number;
  imei1: string;
  imei2: string | null;
  color: string | null;
  mrp: number;
  costPrice: number;
  productName: string;
  brand: string | null;
};

type CartItem = {
  key: string;
  productId: number;
  name: string;
  brand: string | null;
  type: string;
  gstRate: number;
  unitPrice: number;
  mrp: number;
  costPrice: number;
  quantity: number;
  stockUnitId?: number;
  imei?: string;
  color?: string | null;
  maxQty: number;
};

const PAY_METHODS = [
  { value: "CASH", label: "Cash", icon: Banknote },
  { value: "UPI", label: "UPI", icon: QrCode },
  { value: "CARD", label: "Card", icon: CreditCard },
  { value: "EMI", label: "EMI / Finance", icon: Building2 },
];

export function POSClient({
  cashier,
  products,
  units,
  customers,
  financeCompanies,
}: {
  cashier: { id: number; name: string };
  products: ProductOption[];
  units: Unit[];
  customers: Array<{ id: number; name: string; phone: string | null }>;
  financeCompanies: Array<{ id: number; name: string }>;
}) {
  const router = useRouter();
  const [query, setQuery] = useState("");
  const [filter, setFilter] = useState<"ALL" | "MOBILE" | "ACCESSORY">("ALL");
  const [cart, setCart] = useState<CartItem[]>([]);
  const [manualDiscount, setManualDiscount] = useState(0);
  const [customerId, setCustomerId] = useState<number | "">("");
  const [customerName, setCustomerName] = useState("Walk-in Customer");
  const [customerPhone, setCustomerPhone] = useState("");
  const [paymentMethod, setPaymentMethod] = useState("CASH");
  const [paidAmount, setPaidAmount] = useState<number | "">("");
  const [notes, setNotes] = useState("");
  const [financeCompanyId, setFinanceCompanyId] = useState<number | "">("");
  const [emiMonths, setEmiMonths] = useState(9);
  const [unitPickerFor, setUnitPickerFor] = useState<ProductOption | null>(null);
  const [unitSearch, setUnitSearch] = useState("");
  const [error, setError] = useState<string | null>(null);
  const [success, setSuccess] = useState<{ id: number; invoiceNo: string } | null>(null);
  const [pending, startTransition] = useTransition();

  const exactUnitMatch = useMemo(() => {
    const q = query.trim();
    if (q.length < 8) return null;
    return units.find((u) => u.imei1 === q || u.imei2 === q) ?? null;
  }, [query, units]);

  const filtered = useMemo(() => {
    const q = query.trim().toLowerCase();
    return products
      .filter((p) => filter === "ALL" || p.type === filter)
      .filter(
        (p) =>
          !q ||
          p.name.toLowerCase().includes(q) ||
          (p.brand ?? "").toLowerCase().includes(q) ||
          (p.sku ?? "").toLowerCase().includes(q) ||
          (p.barcode ?? "").toLowerCase().includes(q) ||
          (p.model_no ?? "").toLowerCase().includes(q)
      )
      .slice(0, 40);
  }, [products, query, filter]);

  const availableUnits = (productId: number) => units.filter((u) => u.productId === productId);

  const subtotal = round2(cart.reduce((s, i) => s + i.unitPrice * i.quantity, 0));
  const itemCount = cart.reduce((s, i) => s + i.quantity, 0);
  const baseDiscount = round2(cart.reduce((s, i) => s + Math.max(0, (i.mrp - i.unitPrice) * i.quantity), 0));
  const discount = round2(baseDiscount + manualDiscount);
  const total = round2(Math.max(0, subtotal - manualDiscount));
  const gstAmount = round2(total - total / 1.18);
  const paid = paidAmount === "" ? total : Number(paidAmount);
  const balance = round2(total - paid);

  function addProduct(p: ProductOption) {
    setError(null);
    if (p.type === "MOBILE") {
      const available = availableUnits(p.id);
      if (available.length === 0) {
        setError(`${p.name} has no IMEI units in stock.`);
        return;
      }
      setUnitSearch("");
      setUnitPickerFor(p);
      return;
    }
    setCart((prev) => {
      const existing = prev.find((i) => i.productId === p.id && !i.stockUnitId);
      if (existing) {
        if (existing.quantity >= p.quantity) {
          setError(`Only ${p.quantity} units of ${p.name} available.`);
          return prev;
        }
        return prev.map((i) =>
          i.key === existing.key ? { ...i, quantity: i.quantity + 1 } : i
        );
      }
      return [
        ...prev,
        {
          key: `p-${p.id}`,
          productId: p.id,
          name: p.name,
          brand: p.brand,
          type: p.type,
          gstRate: p.gst_rate,
          unitPrice: p.selling_price,
          mrp: p.mrp,
          costPrice: p.cost_price,
          quantity: 1,
          maxQty: p.quantity,
        },
      ];
    });
  }

  function addUnit(product: ProductOption, unit: Unit) {
    setCart((prev) => {
      if (prev.some((i) => i.stockUnitId === unit.id)) return prev;
      return [
        ...prev,
        {
          key: `u-${unit.id}`,
          productId: product.id,
          name: `${product.name}`,
          brand: product.brand,
          type: product.type,
          gstRate: product.gst_rate,
          unitPrice: product.selling_price,
          mrp: unit.mrp || product.mrp,
          costPrice: unit.costPrice,
          quantity: 1,
          stockUnitId: unit.id,
          imei: unit.imei1,
          color: unit.color,
          maxQty: 1,
        },
      ];
    });
    setUnitPickerFor(null);
  }

  function updateQty(key: string, delta: number) {
    setCart((prev) =>
      prev.map((i) => {
        if (i.key !== key) return i;
        const next = i.quantity + delta;
        if (next < 1) return i;
        if (next > i.maxQty) {
          setError(`Only ${i.maxQty} unit(s) of ${i.name} available.`);
          return i;
        }
        return { ...i, quantity: next };
      })
    );
  }

  function updatePrice(key: string, price: number) {
    setCart((prev) =>
      prev.map((i) => (i.key === key ? { ...i, unitPrice: Math.max(0, price) } : i))
    );
  }

  function removeItem(key: string) {
    setCart((prev) => prev.filter((i) => i.key !== key));
  }

  function resetSale() {
    setCart([]);
    setManualDiscount(0);
    setPaidAmount("");
    setNotes("");
    setCustomerId("");
    setCustomerName("Walk-in Customer");
    setCustomerPhone("");
    setPaymentMethod("CASH");
    setFinanceCompanyId("");
    setError(null);
  }

  function submit() {
    setError(null);
    if (cart.length === 0) {
      setError("Add at least one product to the bill.");
      return;
    }
    if (paymentMethod === "EMI" && !financeCompanyId) {
      setError("Choose a finance company for EMI billing.");
      return;
    }

    const lines: CartLine[] = cart.map((i) => ({
      productId: i.productId,
      stockUnitId: i.stockUnitId ?? null,
      name: i.name,
      imei: i.imei ?? null,
      color: i.color ?? null,
      quantity: i.quantity,
      unitPrice: i.unitPrice,
      costPrice: i.costPrice,
      gstRate: i.gstRate,
      discount: round2(Math.max(0, (i.mrp - i.unitPrice) * i.quantity)),
    }));

    startTransition(async () => {
      const result = await checkout({
        customerId: customerId === "" ? null : Number(customerId),
        customerName,
        customerPhone,
        lines,
        discount: manualDiscount,
        paymentMethod,
        paidAmount: paid,
        notes,
        financeCompanyId: financeCompanyId === "" ? null : Number(financeCompanyId),
        emiMonths,
      });
      if (result.ok) {
        setSuccess({ id: result.saleId, invoiceNo: result.invoiceNo });
        setCart([]);
      } else {
        setError(result.error);
      }
    });
  }

  /* ------------------------------- success ------------------------------- */
  if (success) {
    return (
      <div className="grid min-h-[70vh] place-items-center">
        <div className="card w-full max-w-md p-8 text-center animate-fade-up">
          <span className="mx-auto mb-4 grid size-14 place-items-center rounded-2xl bg-emerald-50 text-emerald-600">
            <CheckCircle2 className="size-7" />
          </span>
          <h2 className="text-xl font-semibold text-ink-950">Sale completed</h2>
          <p className="mt-1 text-[13.5px] text-ink-500">
            Invoice <b className="text-ink-800">{success.invoiceNo}</b> has been billed and stock updated.
          </p>
          <div className="mt-6 flex flex-col gap-2">
            <a href={`/sales/${success.id}`} className="btn-primary">
              <Receipt className="size-4" /> View &amp; print invoice
            </a>
            <button
              type="button"
              onClick={() => {
                setSuccess(null);
                resetSale();
                router.refresh();
              }}
              className="btn-secondary"
            >
              <Plus className="size-4" /> New sale
            </button>
          </div>
        </div>
      </div>
    );
  }

  /* -------------------------------- picker ------------------------------- */
  const pickerUnits = unitPickerFor
    ? availableUnits(unitPickerFor.id).filter(
        (u) =>
          !unitSearch ||
          u.imei1.includes(unitSearch) ||
          (u.imei2 ?? "").includes(unitSearch) ||
          (u.color ?? "").toLowerCase().includes(unitSearch.toLowerCase())
      )
    : [];

  return (
    <div className="grid grid-cols-1 gap-4 xl:grid-cols-[1fr_408px]">
      {/* ----------------------------- catalogue ---------------------------- */}
      <div className="card flex min-h-0 flex-col">
        <div className="border-b border-ink-100 p-4">
          <div className="flex items-center justify-between gap-2">
            <div>
              <h2 className="text-[15px] font-semibold text-ink-950">Counter catalogue</h2>
              <p className="text-[12px] text-ink-500">
                Signed in as {cashier.name} · {units.length} handsets ready
              </p>
            </div>
            <span className="badge-green">
              <ScanBarcode className="size-3" /> POS ready
            </span>
          </div>

          <div className="mt-3 flex flex-col gap-2 sm:flex-row">
            <div className="relative flex-1">
              <Search className="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-ink-400" />
              <input
                autoFocus
                value={query}
                onChange={(e) => setQuery(e.target.value)}
                placeholder="Scan IMEI / barcode or search product…"
                className="field h-10 pl-9"
              />
              {query && (
                <button
                  type="button"
                  onClick={() => setQuery("")}
                  className="absolute right-2.5 top-1/2 -translate-y-1/2 text-ink-400 hover:text-ink-700"
                >
                  <X className="size-4" />
                </button>
              )}
            </div>
            <div className="flex gap-1 rounded-xl bg-ink-100 p-1">
              {(["ALL", "MOBILE", "ACCESSORY"] as const).map((f) => (
                <button
                  key={f}
                  type="button"
                  onClick={() => setFilter(f)}
                  className={cn(
                    "rounded-lg px-3 py-1.5 text-[12.5px] font-semibold transition",
                    filter === f ? "bg-white text-ink-900 shadow-sm" : "text-ink-500"
                  )}
                >
                  {f === "ALL" ? "All" : f === "MOBILE" ? "Handsets" : "Accessories"}
                </button>
              ))}
            </div>
          </div>

          {exactUnitMatch && !cart.some((c) => c.stockUnitId === exactUnitMatch.id) && (
            <button
              type="button"
              onClick={() => {
                const p = products.find((x) => x.id === exactUnitMatch.productId);
                if (p) addUnit(p, exactUnitMatch);
                setQuery("");
              }}
              className="mt-2 flex w-full items-center justify-between gap-3 rounded-xl border border-emerald-300 bg-emerald-50 px-3.5 py-2.5 text-left"
            >
              <div>
                <p className="text-[11px] font-bold uppercase tracking-wide text-emerald-700">
                  IMEI matched
                </p>
                <p className="font-mono text-[12.5px] font-semibold text-ink-900">
                  {exactUnitMatch.imei1}
                </p>
                <p className="text-[11.5px] text-ink-600">
                  {exactUnitMatch.productName} · {exactUnitMatch.color ?? "—"}
                </p>
              </div>
              <span className="rounded-lg bg-emerald-600 px-3 py-1.5 text-[11.5px] font-bold text-white">
                Add to bill
              </span>
            </button>
          )}
        </div>

        <div className="grid max-h-[calc(100vh-330px)] grid-cols-1 gap-2 overflow-y-auto p-4 sm:grid-cols-2 lg:grid-cols-3">
          {filtered.map((p) => {
            const low = p.quantity <= 3;
            return (
              <button
                key={p.id}
                type="button"
                onClick={() => addProduct(p)}
                className="group flex flex-col gap-2 rounded-xl border border-ink-200 p-3 text-left transition hover:border-brand-400 hover:bg-brand-50/40 hover:shadow-sm"
              >
                <div className="flex items-start justify-between gap-2">
                  <span
                    className={cn(
                      "grid size-8 shrink-0 place-items-center rounded-lg [&>svg]:size-4",
                      p.type === "MOBILE" ? "bg-brand-50 text-brand-600" : "bg-violet-50 text-violet-600"
                    )}
                  >
                    {p.type === "MOBILE" ? <Smartphone /> : <Headphones />}
                  </span>
                  <span
                    className={cn(
                      "rounded-md px-1.5 py-0.5 text-[10.5px] font-bold",
                      low
                        ? "bg-amber-50 text-amber-700"
                        : "bg-emerald-50 text-emerald-700"
                    )}
                  >
                    {p.type === "MOBILE" ? `${p.units} pcs` : `${p.quantity} pcs`}
                  </span>
                </div>
                <div>
                  <p className="line-clamp-2 text-[12.5px] font-semibold leading-snug text-ink-900">
                    {p.name}
                  </p>
                  <p className="mt-0.5 text-[11px] text-ink-400">{p.brand}</p>
                </div>
                <div className="mt-auto flex items-baseline justify-between">
                  <span className="text-[13.5px] font-bold text-ink-900">
                    {money(p.selling_price)}
                  </span>
                  {p.mrp > p.selling_price && (
                    <span className="text-[10.5px] text-ink-400 line-through">{money(p.mrp)}</span>
                  )}
                </div>
              </button>
            );
          })}
          {filtered.length === 0 && (
            <div className="col-span-full py-14 text-center text-[13px] text-ink-500">
              No products match “{query}”.
            </div>
          )}
        </div>
      </div>

      {/* ------------------------------- cart ------------------------------ */}
      <div className="card flex min-h-0 flex-col xl:sticky xl:top-20 xl:max-h-[calc(100vh-110px)]">
        <div className="flex items-center justify-between border-b border-ink-100 px-4 py-3.5">
          <h2 className="flex items-center gap-2 text-[15px] font-semibold text-ink-950">
            <Receipt className="size-4 text-brand-600" /> Current bill
          </h2>
          {cart.length > 0 && (
            <button type="button" onClick={resetSale} className="text-[12px] font-semibold text-red-600 hover:underline">
              Clear
            </button>
          )}
        </div>

        <div className="min-h-[100px] flex-1 overflow-y-auto">
          {cart.length === 0 ? (
            <div className="grid place-items-center px-6 py-12 text-center">
              <span className="mb-3 grid size-11 place-items-center rounded-xl bg-ink-100 text-ink-400">
                <Receipt className="size-5" />
              </span>
              <p className="text-[13px] font-semibold text-ink-700">Bill is empty</p>
              <p className="mt-1 text-[12px] text-ink-500">
                Tap a product to add it. Handsets will ask for the IMEI.
              </p>
            </div>
          ) : (
            <ul className="divide-y divide-ink-100">
              {cart.map((i) => (
                <li key={i.key} className="px-4 py-3">
                  <div className="flex items-start justify-between gap-2">
                    <div className="min-w-0">
                      <p className="text-[12.5px] font-semibold leading-snug text-ink-900">
                        {i.name}
                      </p>
                      {i.imei ? (
                        <p className="mt-0.5 font-mono text-[10.5px] text-brand-700">
                          IMEI {i.imei}
                        </p>
                      ) : (
                        <p className="text-[10.5px] text-ink-400">{i.brand}</p>
                      )}
                    </div>
                    <button
                      type="button"
                      onClick={() => removeItem(i.key)}
                      className="shrink-0 rounded p-1 text-ink-400 hover:bg-red-50 hover:text-red-600"
                    >
                      <Trash2 className="size-3.5" />
                    </button>
                  </div>
                  <div className="mt-2 flex items-center gap-2">
                    <div className="flex items-center rounded-lg border border-ink-200">
                      <button
                        type="button"
                        onClick={() => updateQty(i.key, -1)}
                        disabled={i.quantity <= 1}
                        className="grid size-7 place-items-center text-ink-500 disabled:opacity-30"
                      >
                        <Minus className="size-3" />
                      </button>
                      <span className="w-6 text-center text-[12px] font-bold">{i.quantity}</span>
                      <button
                        type="button"
                        onClick={() => updateQty(i.key, 1)}
                        disabled={i.quantity >= i.maxQty}
                        className="grid size-7 place-items-center text-ink-500 disabled:opacity-30"
                      >
                        <Plus className="size-3" />
                      </button>
                    </div>
                    <div className="relative flex-1">
                      <span className="pointer-events-none absolute left-2 top-1/2 -translate-y-1/2 text-[11px] text-ink-400">
                        ₹
                      </span>
                      <input
                        type="number"
                        step="0.01"
                        min="0"
                        value={i.unitPrice}
                        onChange={(e) => updatePrice(i.key, Number(e.target.value))}
                        className="h-7 w-full rounded-lg border border-ink-200 pl-5 pr-1.5 text-right text-[12px] font-semibold tabular-nums outline-none focus:border-brand-500"
                      />
                    </div>
                    <span className="w-[74px] text-right text-[12.5px] font-bold tabular-nums text-ink-900">
                      {money(i.unitPrice * i.quantity)}
                    </span>
                  </div>
                </li>
              ))}
            </ul>
          )}
        </div>

        {/* ---------------------------- checkout -------------------------- */}
        <div className="space-y-3 border-t border-ink-100 bg-ink-50/50 p-4">
          <div className="grid grid-cols-2 gap-2">
            <select
              value={customerId}
              onChange={(e) => {
                const v = e.target.value;
                setCustomerId(v === "" ? "" : Number(v));
                const c = customers.find((x) => x.id === Number(v));
                setCustomerName(c ? c.name : "Walk-in Customer");
                setCustomerPhone(c?.phone ?? "");
              }}
              className="field h-9 text-[12.5px]"
            >
              <option value="">Walk-in customer</option>
              {customers.map((c) => (
                <option key={c.id} value={c.id}>
                  {c.name}
                </option>
              ))}
            </select>
            <input
              value={customerPhone}
              onChange={(e) => setCustomerPhone(e.target.value)}
              placeholder="Phone (optional)"
              className="field h-9 text-[12.5px]"
            />
          </div>

          <div className="space-y-1.5 text-[12.5px]">
            <div className="flex justify-between text-ink-600">
              <span>Subtotal ({itemCount} items)</span>
              <span className="tabular-nums">{money(subtotal)}</span>
            </div>
            {baseDiscount > 0 && (
              <div className="flex justify-between text-emerald-600">
                <span>MRP savings</span>
                <span className="tabular-nums">−{money(baseDiscount)}</span>
              </div>
            )}
            <div className="flex items-center justify-between text-ink-600">
              <span>Extra discount</span>
              <div className="flex items-center gap-1">
                <span className="text-[11px] text-ink-400">₹</span>
                <input
                  type="number"
                  min="0"
                  value={manualDiscount || ""}
                  onChange={(e) => setManualDiscount(Math.max(0, Number(e.target.value)))}
                  placeholder="0"
                  className="h-7 w-20 rounded-lg border border-ink-200 px-2 text-right text-[12px] tabular-nums outline-none focus:border-brand-500"
                />
              </div>
            </div>
            <div className="flex justify-between text-ink-500">
              <span>GST included (18%)</span>
              <span className="tabular-nums">{money(gstAmount)}</span>
            </div>
          </div>

          <div className="flex items-baseline justify-between border-t border-dashed border-ink-300 pt-2.5">
            <span className="text-[13px] font-semibold text-ink-700">Total payable</span>
            <span className="text-[22px] font-bold tracking-tight tabular-nums text-ink-950">
              {money(total)}
            </span>
          </div>

          <div className="grid grid-cols-4 gap-1.5">
            {PAY_METHODS.map((m) => (
              <button
                key={m.value}
                type="button"
                onClick={() => setPaymentMethod(m.value)}
                className={cn(
                  "flex flex-col items-center gap-1 rounded-lg border py-2 text-[10.5px] font-semibold transition",
                  paymentMethod === m.value
                    ? "border-brand-500 bg-brand-50 text-brand-700"
                    : "border-ink-200 bg-white text-ink-500 hover:border-ink-300"
                )}
              >
                <m.icon className="size-3.5" />
                {m.label.split(" ")[0]}
              </button>
            ))}
          </div>

          {paymentMethod === "EMI" && (
            <div className="grid grid-cols-2 gap-2">
              <select
                value={financeCompanyId}
                onChange={(e) => setFinanceCompanyId(e.target.value === "" ? "" : Number(e.target.value))}
                className="field h-9 text-[12px]"
              >
                <option value="">Finance company</option>
                {financeCompanies.map((f) => (
                  <option key={f.id} value={f.id}>
                    {f.name}
                  </option>
                ))}
              </select>
              <select
                value={emiMonths}
                onChange={(e) => setEmiMonths(Number(e.target.value))}
                className="field h-9 text-[12px]"
              >
                {[3, 6, 9, 12, 18, 24].map((m) => (
                  <option key={m} value={m}>
                    {m} months
                  </option>
                ))}
              </select>
            </div>
          )}

          <div className="grid grid-cols-2 gap-2">
            <div>
              <label className="mb-1 block text-[11px] font-semibold text-ink-500">
                Amount received
              </label>
              <input
                type="number"
                min="0"
                value={paidAmount}
                onChange={(e) => setPaidAmount(e.target.value === "" ? "" : Number(e.target.value))}
                placeholder={String(total)}
                className="field h-9 text-[12.5px] tabular-nums"
              />
            </div>
            <div>
              <label className="mb-1 block text-[11px] font-semibold text-ink-500">
                {balance > 0 ? "Balance due" : "Change due"}
              </label>
              <div
                className={cn(
                  "flex h-9 items-center justify-end rounded-xl px-3 text-[13px] font-bold tabular-nums",
                  balance > 0 ? "bg-red-50 text-red-600" : "bg-emerald-50 text-emerald-700"
                )}
              >
                {money(Math.abs(balance))}
              </div>
            </div>
          </div>

          {error && (
            <div className="rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-[12px] font-medium text-red-700">
              {error}
            </div>
          )}

          <button
            type="button"
            onClick={submit}
            disabled={pending || cart.length === 0}
            className="btn-primary h-12 w-full text-[14px]"
          >
            {pending ? (
              <>
                <Loader2 className="size-4 animate-spin" /> Processing…
              </>
            ) : (
              <>
                <CheckCircle2 className="size-4" /> Complete sale · {money(total)}
              </>
            )}
          </button>
        </div>
      </div>

      {/* --------------------------- IMEI picker -------------------------- */}
      {unitPickerFor && (
        <div className="fixed inset-0 z-50 grid place-items-center bg-ink-950/50 p-4 backdrop-blur-sm">
          <div className="w-full max-w-lg overflow-hidden rounded-2xl bg-white shadow-[var(--shadow-pop)] animate-fade-up">
            <div className="flex items-start justify-between border-b border-ink-100 px-5 py-4">
              <div>
                <h3 className="text-[15px] font-semibold text-ink-950">
                  Select IMEI · {unitPickerFor.name}
                </h3>
                <p className="text-[12px] text-ink-500">
                  {availableUnits(unitPickerFor.id).length} units in stock
                </p>
              </div>
              <button
                type="button"
                onClick={() => setUnitPickerFor(null)}
                className="rounded-lg p-1.5 text-ink-400 hover:bg-ink-100"
              >
                <X className="size-4" />
              </button>
            </div>
            <div className="p-4 pb-2">
              <input
                autoFocus
                value={unitSearch}
                onChange={(e) => setUnitSearch(e.target.value)}
                placeholder="Scan or type IMEI / colour…"
                className="field h-10 font-mono text-[13px]"
              />
            </div>
            <ul className="max-h-[320px] overflow-y-auto px-2 pb-3">
              {pickerUnits.map((u) => (
                <li key={u.id}>
                  <button
                    type="button"
                    onClick={() => addUnit(unitPickerFor, u)}
                    className="flex w-full items-center justify-between gap-3 rounded-xl px-3 py-2.5 text-left transition hover:bg-brand-50"
                  >
                    <div>
                      <p className="font-mono text-[12.5px] font-semibold text-ink-900">{u.imei1}</p>
                      <p className="text-[11px] text-ink-500">
                        {u.color ?? "—"} · MRP {money(u.mrp)}
                      </p>
                    </div>
                    <span className="rounded-lg bg-brand-600 px-2.5 py-1 text-[11px] font-bold text-white">
                      Add
                    </span>
                  </button>
                </li>
              ))}
              {pickerUnits.length === 0 && (
                <li className="px-4 py-8 text-center text-[12.5px] text-ink-500">
                  No matching IMEI units available.
                </li>
              )}
            </ul>
          </div>
        </div>
      )}
    </div>
  );
}
