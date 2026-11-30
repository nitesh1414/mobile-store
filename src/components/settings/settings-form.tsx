"use client";

import { useActionState } from "react";
import { useFormStatus } from "react-dom";
import { Loader2, Save, Store, Receipt, Sparkles } from "lucide-react";
import { updateSettings, type SettingsState } from "@/lib/actions/settings";
import { Card, CardHeader } from "@/components/ui";

function Submit() {
  const { pending } = useFormStatus();
  return (
    <button type="submit" disabled={pending} className="btn-primary">
      {pending ? <Loader2 className="size-4 animate-spin" /> : <Save className="size-4" />}
      {pending ? "Saving…" : "Save settings"}
    </button>
  );
}

export function SettingsForm({ settings }: { settings: Record<string, string> }) {
  const [state, action] = useActionState<SettingsState, FormData>(updateSettings, {});

  return (
    <form action={action} className="grid grid-cols-1 gap-4 xl:grid-cols-3">
      <div className="space-y-4 xl:col-span-2">
        <div className="card">
          <CardHeader title="Store identity" subtitle="Printed on every invoice and shown in the app" />
          <div className="grid grid-cols-1 gap-4 p-5 sm:grid-cols-2">
            <div>
              <label className="label">Shop name</label>
              <input name="shop_name" defaultValue={settings.shop_name} className="field" />
            </div>
            <div>
              <label className="label">Tagline</label>
              <input name="shop_tagline" defaultValue={settings.shop_tagline} className="field" />
            </div>
            <div className="sm:col-span-2">
              <label className="label">Address</label>
              <textarea name="shop_address" rows={2} defaultValue={settings.shop_address} className="field resize-none" />
            </div>
            <div>
              <label className="label">Phone</label>
              <input name="shop_phone" defaultValue={settings.shop_phone} className="field" />
            </div>
            <div>
              <label className="label">Email</label>
              <input name="shop_email" type="email" defaultValue={settings.shop_email} className="field" />
            </div>
            <div>
              <label className="label">GSTIN</label>
              <input name="shop_gstin" defaultValue={settings.shop_gstin} className="field" />
            </div>
            <div>
              <label className="label">UPI ID</label>
              <input name="shop_upi" defaultValue={settings.shop_upi} className="field" />
            </div>
          </div>
        </div>

        <div className="card">
          <CardHeader title="Invoice & tax" subtitle="Defaults for billing and stock alerts" />
          <div className="grid grid-cols-1 gap-4 p-5 sm:grid-cols-2">
            <div>
              <label className="label">Default GST rate (%)</label>
              <select name="default_gst" defaultValue={settings.default_gst} className="field">
                {[0, 5, 12, 18, 28].map((g) => (
                  <option key={g} value={g}>{g}%</option>
                ))}
              </select>
            </div>
            <div>
              <label className="label">Low-stock threshold</label>
              <input name="low_stock_threshold" type="number" min="0" defaultValue={settings.low_stock_threshold} className="field" />
            </div>
            <div>
              <label className="label">Currency</label>
              <select name="currency" defaultValue={settings.currency} className="field">
                <option value="INR">Indian Rupee (₹)</option>
              </select>
            </div>
            <div>
              <label className="label">Loyalty rate (%)</label>
              <input name="loyalty_percent" type="number" step="0.1" defaultValue={settings.loyalty_percent} className="field" />
            </div>
            <div className="sm:col-span-2">
              <label className="label">Invoice footer terms</label>
              <textarea name="invoice_footer" rows={3} defaultValue={settings.invoice_footer} className="field resize-none" />
            </div>
            <input type="hidden" name="enable_loyalty" value={settings.enable_loyalty ?? "true"} />
          </div>
          <div className="flex justify-end border-t border-ink-100 px-5 py-3">
            <Submit />
          </div>
        </div>
      </div>

      <div className="space-y-4">
        {state.message && (
          <div
            className={
              state.ok
                ? "rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-[13px] text-emerald-800"
                : "rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-[13px] text-red-700"
            }
          >
            {state.message}
          </div>
        )}

        <div className="card p-5">
          <div className="mb-3 flex items-center gap-2">
            <span className="grid size-9 place-items-center rounded-xl bg-brand-50 text-brand-600">
              <Store className="size-4" />
            </span>
            <h3 className="card-title">Preview</h3>
          </div>
          <p className="text-[14px] font-bold text-ink-950">{settings.shop_name}</p>
          <p className="text-[11.5px] text-ink-500">{settings.shop_tagline}</p>
          <p className="mt-1 text-[11.5px] leading-snug text-ink-500">{settings.shop_address}</p>
          <div className="mt-3 space-y-1 border-t border-dashed border-ink-200 pt-2 text-[11.5px] text-ink-500">
            <p>{settings.shop_phone}</p>
            <p>{settings.shop_email}</p>
            <p className="font-mono">GSTIN {settings.shop_gstin}</p>
          </div>
        </div>

        <div className="card p-5">
          <div className="mb-3 flex items-center gap-2">
            <span className="grid size-9 place-items-center rounded-xl bg-amber-50 text-amber-600">
              <Receipt className="size-4" />
            </span>
            <h3 className="card-title">Invoice defaults</h3>
          </div>
          <ul className="space-y-2 text-[12.5px] text-ink-600">
            <li className="flex justify-between">
              <span className="text-ink-500">GST</span>
              <span className="font-semibold">{settings.default_gst}%</span>
            </li>
            <li className="flex justify-between">
              <span className="text-ink-500">Low stock</span>
              <span className="font-semibold">≤ {settings.low_stock_threshold} units</span>
            </li>
            <li className="flex justify-between">
              <span className="text-ink-500">Loyalty</span>
              <span className="font-semibold">{settings.enable_loyalty === "true" ? "Enabled" : "Off"}</span>
            </li>
          </ul>
        </div>

        <div className="card p-5">
          <div className="mb-2 flex items-center gap-2">
            <span className="grid size-9 place-items-center rounded-xl bg-violet-50 text-violet-600">
              <Sparkles className="size-4" />
            </span>
            <h3 className="card-title">Tips</h3>
          </div>
          <ul className="space-y-1.5 text-[12px] leading-snug text-ink-500">
            <li>• Changes apply to new invoices immediately.</li>
            <li>• Keep GSTIN accurate for GSTR filing.</li>
            <li>• Set low-stock threshold to match your sales velocity.</li>
          </ul>
        </div>
      </div>
    </form>
  );
}
