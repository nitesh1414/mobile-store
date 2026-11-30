"use client";

import { useActionState, useState } from "react";
import { useFormStatus } from "react-dom";
import Link from "next/link";
import { Loader2, Save, Smartphone, Headphones } from "lucide-react";
import type { FormState } from "@/lib/actions/products";
import type { ProductRow } from "@/lib/data/inventory";
import { cn } from "@/lib/utils";

type Option = { id: number; name: string };

function Submit({ label }: { label: string }) {
  const { pending } = useFormStatus();
  return (
    <button type="submit" disabled={pending} className="btn-primary">
      {pending ? <Loader2 className="size-4 animate-spin" /> : <Save className="size-4" />}
      {pending ? "Saving…" : label}
    </button>
  );
}

export function ProductForm({
  action,
  product,
  brands,
  categories,
  submitLabel = "Save product",
}: {
  action: (prev: FormState, formData: FormData) => Promise<FormState>;
  product?: ProductRow;
  brands: Option[];
  categories: Option[];
  submitLabel?: string;
}) {
  const [state, formAction] = useActionState<FormState, FormData>(action, {});
  const [type, setType] = useState<string>(product?.type ?? "MOBILE");
  const [gst, setGst] = useState(String(product?.gst_rate ?? 18));
  const [cost, setCost] = useState(String(product?.cost_price ?? ""));
  const [sell, setSell] = useState(String(product?.selling_price ?? ""));
  const margin =
    Number(cost) > 0 && Number(sell) > 0
      ? Math.round(((Number(sell) - Number(cost)) / Number(cost)) * 1000) / 10
      : null;

  const err = (k: string) =>
    state.errors?.[k] ? (
      <p className="mt-1 text-[11.5px] font-medium text-red-600">{state.errors[k]}</p>
    ) : null;

  return (
    <form action={formAction} className="grid grid-cols-1 gap-4 lg:grid-cols-3">
      {state.message && (
        <div className="lg:col-span-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-[13px] text-red-700">
          {state.message}
        </div>
      )}

      <div className="space-y-4 lg:col-span-2">
        <div className="card p-5">
          <h3 className="card-title mb-4">Product details</h3>

          <div className="mb-4 grid grid-cols-2 gap-2">
            {[
              { value: "MOBILE", label: "Handset", icon: Smartphone, hint: "IMEI tracked" },
              { value: "ACCESSORY", label: "Accessory", icon: Headphones, hint: "Quantity stock" },
            ].map((t) => (
              <label
                key={t.value}
                className={cn(
                  "flex cursor-pointer items-center gap-3 rounded-xl border p-3 transition",
                  type === t.value
                    ? "border-brand-500 bg-brand-50/60 ring-4 ring-brand-500/10"
                    : "border-ink-200 hover:border-ink-300"
                )}
              >
                <input
                  type="radio"
                  name="type"
                  value={t.value}
                  checked={type === t.value}
                  onChange={() => setType(t.value)}
                  className="sr-only"
                />
                <t.icon
                  className={cn(
                    "size-5",
                    type === t.value ? "text-brand-600" : "text-ink-400"
                  )}
                />
                <span>
                  <span className="block text-[13px] font-semibold text-ink-900">{t.label}</span>
                  <span className="block text-[11.5px] text-ink-500">{t.hint}</span>
                </span>
              </label>
            ))}
          </div>

          <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div className="sm:col-span-2">
              <label className="label" htmlFor="name">
                Product name *
              </label>
              <input
                id="name"
                name="name"
                className="field"
                required
                defaultValue={product?.name}
                placeholder="e.g. Samsung Galaxy M15 5G"
              />
              {err("name")}
            </div>
            <div>
              <label className="label" htmlFor="brand_id">
                Brand *
              </label>
              <select id="brand_id" name="brand_id" className="field" defaultValue={product?.brand_id ?? ""}>
                <option value="">Select brand</option>
                {brands.map((b) => (
                  <option key={b.id} value={b.id}>
                    {b.name}
                  </option>
                ))}
              </select>
              {err("brand_id")}
            </div>
            <div>
              <label className="label" htmlFor="category_id">
                Category *
              </label>
              <select
                id="category_id"
                name="category_id"
                className="field"
                defaultValue={product?.category_id ?? ""}
              >
                <option value="">Select category</option>
                {categories.map((c) => (
                  <option key={c.id} value={c.id}>
                    {c.name}
                  </option>
                ))}
              </select>
              {err("category_id")}
            </div>
            <div>
              <label className="label" htmlFor="model_no">
                Model / variant
              </label>
              <input
                id="model_no"
                name="model_no"
                className="field"
                defaultValue={product?.model_no ?? ""}
                placeholder="e.g. M15-5G"
              />
            </div>
            <div>
              <label className="label" htmlFor="sku">
                SKU
              </label>
              <input
                id="sku"
                name="sku"
                className="field"
                defaultValue={product?.sku ?? ""}
                placeholder="Auto-generated if blank"
              />
              {err("sku")}
            </div>
            <div>
              <label className="label" htmlFor="barcode">
                Barcode / EAN
              </label>
              <input
                id="barcode"
                name="barcode"
                className="field"
                defaultValue={product?.barcode ?? ""}
              />
            </div>
            <div>
              <label className="label" htmlFor="hsn_code">
                HSN code
              </label>
              <input
                id="hsn_code"
                name="hsn_code"
                className="field"
                defaultValue={product?.hsn_code ?? ""}
                placeholder="8517"
              />
            </div>
            <div className="sm:col-span-2">
              <label className="label" htmlFor="description">
                Description
              </label>
              <textarea
                id="description"
                name="description"
                rows={2}
                className="field resize-none"
                defaultValue={product?.description ?? ""}
              />
            </div>
          </div>
        </div>

        <div className="card p-5">
          <h3 className="card-title mb-4">Pricing &amp; tax</h3>
          <div className="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div>
              <label className="label" htmlFor="cost_price">
                Cost price (₹) *
              </label>
              <input
                id="cost_price"
                name="cost_price"
                type="number"
                step="0.01"
                min="0"
                required
                className="field"
                value={cost}
                onChange={(e) => setCost(e.target.value)}
              />
              {err("cost_price")}
            </div>
            <div>
              <label className="label" htmlFor="selling_price">
                Selling price (₹) *
              </label>
              <input
                id="selling_price"
                name="selling_price"
                type="number"
                step="0.01"
                min="0"
                required
                className="field"
                value={sell}
                onChange={(e) => setSell(e.target.value)}
              />
              {err("selling_price")}
            </div>
            <div>
              <label className="label" htmlFor="mrp">
                MRP (₹)
              </label>
              <input
                id="mrp"
                name="mrp"
                type="number"
                step="0.01"
                min="0"
                className="field"
                defaultValue={product?.mrp ?? 0}
              />
            </div>
            <div>
              <label className="label" htmlFor="gst_rate">
                GST rate (%)
              </label>
              <select
                id="gst_rate"
                name="gst_rate"
                className="field"
                value={gst}
                onChange={(e) => setGst(e.target.value)}
              >
                {[0, 5, 12, 18, 28].map((g) => (
                  <option key={g} value={g}>
                    {g}%
                  </option>
                ))}
              </select>
            </div>
            <div>
              <label className="label" htmlFor="reorder_level">
                Reorder level
              </label>
              <input
                id="reorder_level"
                name="reorder_level"
                type="number"
                min="0"
                className="field"
                defaultValue={product?.reorder_level ?? 3}
              />
            </div>
            <div>
              <label className="label" htmlFor="status">
                Status
              </label>
              <select id="status" name="status" className="field" defaultValue={product?.status ?? "ACTIVE"}>
                <option value="ACTIVE">Active</option>
                <option value="INACTIVE">Inactive</option>
              </select>
            </div>
          </div>

          {margin !== null && (
            <div className="mt-4 flex items-center justify-between rounded-xl bg-ink-50 px-4 py-3 text-[12.5px]">
              <span className="text-ink-500">Gross margin per unit</span>
              <span
                className={cn(
                  "font-semibold",
                  margin >= 0 ? "text-emerald-600" : "text-red-600"
                )}
              >
                {margin}% · ₹{(Number(sell) - Number(cost)).toFixed(2)}
              </span>
            </div>
          )}
        </div>
      </div>

      <div className="space-y-4">
        <div className="card p-5">
          <h3 className="card-title mb-3">Stock tracking</h3>
          <label className="flex cursor-pointer items-start gap-3 rounded-xl border border-ink-200 p-3">
            <input
              type="checkbox"
              name="track_imei"
              defaultChecked={product?.track_imei ?? type === "MOBILE"}
              className="mt-0.5 size-4 rounded border-ink-300 text-brand-600 focus:ring-brand-500"
            />
            <span>
              <span className="block text-[13px] font-semibold text-ink-900">
                Track individual IMEI / serial numbers
              </span>
              <span className="mt-0.5 block text-[11.5px] leading-snug text-ink-500">
                Enable for handsets. Each unit is received, stored and sold against a unique IMEI.
              </span>
            </span>
          </label>
        </div>

        <div className="card p-5">
          <h3 className="card-title mb-2">Tips</h3>
          <ul className="space-y-2 text-[12.5px] leading-snug text-ink-500">
            <li>• Keep selling price below MRP — the POS shows the discount to the customer.</li>
            <li>• Reorder level powers low-stock alerts on the dashboard.</li>
            <li>• HSN + GST rate are printed on the tax invoice.</li>
          </ul>
        </div>

        <div className="flex flex-col gap-2">
          <Submit label={submitLabel} />
          <Link href="/products" className="btn-secondary">
            Cancel
          </Link>
        </div>
      </div>
    </form>
  );
}
