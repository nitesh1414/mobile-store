"use client";

import { useActionState, useState } from "react";
import { useFormStatus } from "react-dom";
import Link from "next/link";
import { Loader2, ArrowDownLeft, ArrowUpRight, Save } from "lucide-react";
import type { FormState } from "@/lib/actions/parties";
import { recordPayment } from "@/lib/actions/parties";
import { cn, money, todayISO } from "@/lib/utils";

function Submit() {
  const { pending } = useFormStatus();
  return (
    <button type="submit" disabled={pending} className="btn-primary w-full">
      {pending ? <Loader2 className="size-4 animate-spin" /> : <Save className="size-4" />}
      {pending ? "Recording…" : "Record payment"}
    </button>
  );
}

export function PaymentForm({
  customers,
  suppliers,
}: {
  customers: Array<{ id: number; name: string; phone: string | null }>;
  suppliers: Array<{ id: number; name: string; phone: string | null }>;
}) {
  const [state, action] = useActionState<FormState, FormData>(recordPayment, {});
  const [direction, setDirection] = useState<"IN" | "OUT">("IN");
  const [method, setMethod] = useState("CASH");
  const err = (k: string) =>
    state.errors?.[k] ? (
      <p className="mt-1 text-[11.5px] font-medium text-red-600">{state.errors[k]}</p>
    ) : null;

  const parties = direction === "IN" ? customers : suppliers;

  return (
    <form action={action} className="grid grid-cols-1 gap-4 lg:grid-cols-2">
      <input type="hidden" name="direction" value={direction} />
      <input type="hidden" name="party_type" value={direction === "IN" ? "CUSTOMER" : "SUPPLIER"} />

      <div className="card space-y-4 p-5">
        <h3 className="card-title">Payment details</h3>

        <div className="grid grid-cols-2 gap-2">
          <button
            type="button"
            onClick={() => setDirection("IN")}
            className={cn(
              "flex items-center gap-2.5 rounded-xl border p-3 text-left transition",
              direction === "IN"
                ? "border-emerald-500 bg-emerald-50/60 ring-4 ring-emerald-500/10"
                : "border-ink-200"
            )}
          >
            <ArrowDownLeft className={cn("size-5", direction === "IN" ? "text-emerald-600" : "text-ink-400")} />
            <span>
              <span className="block text-[13px] font-semibold text-ink-900">Receive from customer</span>
              <span className="block text-[11.5px] text-ink-500">Against invoice dues</span>
            </span>
          </button>
          <button
            type="button"
            onClick={() => setDirection("OUT")}
            className={cn(
              "flex items-center gap-2.5 rounded-xl border p-3 text-left transition",
              direction === "OUT"
                ? "border-red-500 bg-red-50/60 ring-4 ring-red-500/10"
                : "border-ink-200"
            )}
          >
            <ArrowUpRight className={cn("size-5", direction === "OUT" ? "text-red-600" : "text-ink-400")} />
            <span>
              <span className="block text-[13px] font-semibold text-ink-900">Pay to supplier</span>
              <span className="block text-[11.5px] text-ink-500">Settle purchase dues</span>
            </span>
          </button>
        </div>

        <div>
          <label className="label">{direction === "IN" ? "Customer" : "Supplier"} *</label>
          <select name="party_id" className="field" defaultValue="">
            <option value="">Select {direction === "IN" ? "customer" : "supplier"}</option>
            {parties.map((p) => (
              <option key={p.id} value={p.id}>
                {p.name}
                {p.phone ? ` · ${p.phone}` : ""}
              </option>
            ))}
          </select>
          {err("party_id")}
        </div>

        <div>
          <label className="label">Amount (₹) *</label>
          <input name="amount" type="number" step="0.01" min="0.01" required className="field text-lg font-semibold" placeholder="0.00" />
          {err("amount")}
        </div>

        <div>
          <label className="label">Method</label>
          <div className="grid grid-cols-5 gap-1.5">
            {["CASH", "UPI", "CARD", "BANK", "CHEQUE"].map((m) => (
              <label
                key={m}
                className={cn(
                  "cursor-pointer rounded-lg border py-2 text-center text-[11.5px] font-semibold transition",
                  method === m ? "border-brand-500 bg-brand-50 text-brand-700" : "border-ink-200 text-ink-500"
                )}
              >
                <input
                  type="radio"
                  name="method"
                  value={m}
                  checked={method === m}
                  onChange={() => setMethod(m)}
                  className="sr-only"
                />
                {m}
              </label>
            ))}
          </div>
        </div>

        {method === "CHEQUE" && (
          <div className="grid grid-cols-2 gap-3">
            <div>
              <label className="label">Cheque number</label>
              <input name="cheque_no" className="field" />
            </div>
            <div>
              <label className="label">Cheque date</label>
              <input name="cheque_date" type="date" defaultValue={todayISO()} className="field" />
            </div>
            <div className="col-span-2">
              <label className="label">Bank name</label>
              <input name="bank_name" className="field" />
            </div>
          </div>
        )}
      </div>

      <div className="card space-y-4 p-5">
        <h3 className="card-title">Notes &amp; posting</h3>
        <div>
          <label className="label">Internal note</label>
          <textarea name="note" rows={3} className="field resize-none" placeholder="e.g. Part payment by UPI" />
        </div>
        <div className="rounded-xl bg-brand-50/70 p-4 text-[12px] leading-relaxed text-brand-900">
          <b>Auto-settlement:</b> the payment is applied to the oldest unpaid{" "}
          {direction === "IN" ? "invoices" : "purchase vouchers"} first. Any excess is kept as an
          on-account advance for the party.
        </div>
        {state.message && (
          <div className="rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-[12px] text-red-700">
            {state.message}
          </div>
        )}
        <Submit />
        <Link href="/payments" className="btn-secondary w-full">
          Cancel
        </Link>
      </div>
    </form>
  );
}
