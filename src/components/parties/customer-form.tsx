"use client";

import { useActionState } from "react";
import { useFormStatus } from "react-dom";
import Link from "next/link";
import { Loader2, Save } from "lucide-react";
import type { FormState } from "@/lib/actions/parties";

function Submit({ label }: { label: string }) {
  const { pending } = useFormStatus();
  return (
    <button type="submit" disabled={pending} className="btn-primary">
      {pending ? <Loader2 className="size-4 animate-spin" /> : <Save className="size-4" />}
      {pending ? "Saving…" : label}
    </button>
  );
}

export type CustomerRecord = {
  id: number;
  name: string;
  phone: string | null;
  alt_phone: string | null;
  email: string | null;
  address: string | null;
  dob: string | null;
  gstin: string | null;
  notes: string | null;
  status: string;
} | null;

export function CustomerForm({
  action,
  customer,
  submitLabel,
}: {
  action: (prev: FormState, formData: FormData) => Promise<FormState>;
  customer?: CustomerRecord;
  submitLabel: string;
}) {
  const [state, formAction] = useActionState<FormState, FormData>(action, {});
  const err = (k: string) =>
    state.errors?.[k] ? (
      <p className="mt-1 text-[11.5px] font-medium text-red-600">{state.errors[k]}</p>
    ) : null;

  return (
    <form action={formAction} className="grid grid-cols-1 gap-4 lg:grid-cols-3">
      <div className="card space-y-4 p-5 lg:col-span-2">
        <h3 className="card-title">Customer details</h3>
        <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
          <div className="sm:col-span-2">
            <label className="label">Full name *</label>
            <input name="name" required defaultValue={customer?.name} className="field" placeholder="e.g. Priya Deshmukh" />
            {err("name")}
          </div>
          <div>
            <label className="label">Mobile number</label>
            <input name="phone" defaultValue={customer?.phone ?? ""} className="field" placeholder="10-digit mobile" />
          </div>
          <div>
            <label className="label">Alternate number</label>
            <input name="alt_phone" defaultValue={customer?.alt_phone ?? ""} className="field" />
          </div>
          <div>
            <label className="label">Email</label>
            <input name="email" type="email" defaultValue={customer?.email ?? ""} className="field" />
            {err("email")}
          </div>
          <div>
            <label className="label">Date of birth</label>
            <input name="dob" type="date" defaultValue={customer?.dob ?? ""} className="field" />
          </div>
          <div className="sm:col-span-2">
            <label className="label">Address</label>
            <textarea name="address" rows={2} defaultValue={customer?.address ?? ""} className="field resize-none" />
          </div>
          <div>
            <label className="label">GSTIN (optional)</label>
            <input name="gstin" defaultValue={customer?.gstin ?? ""} className="field" />
          </div>
          <div>
            <label className="label">Status</label>
            <select name="status" defaultValue={customer?.status ?? "ACTIVE"} className="field">
              <option value="ACTIVE">Active</option>
              <option value="INACTIVE">Inactive</option>
            </select>
          </div>
          <div className="sm:col-span-2">
            <label className="label">Notes</label>
            <textarea name="notes" rows={2} defaultValue={customer?.notes ?? ""} className="field resize-none" />
          </div>
        </div>
      </div>

      <div className="space-y-4">
        <div className="card p-5">
          <h3 className="card-title mb-2">Loyalty</h3>
          <p className="text-[12.5px] leading-snug text-ink-500">
            Customers automatically earn 1 point for every ₹100 spent at the POS. Points can be redeemed
            against future purchases.
          </p>
        </div>
        <div className="flex flex-col gap-2">
          <Submit label={submitLabel} />
          <Link href="/customers" className="btn-secondary">
            Cancel
          </Link>
        </div>
      </div>
    </form>
  );
}
