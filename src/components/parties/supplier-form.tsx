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

export type SupplierRecord = {
  id: number;
  name: string;
  contact_person: string | null;
  phone: string | null;
  alt_phone: string | null;
  email: string | null;
  address: string | null;
  gstin: string | null;
  opening_balance: number;
  notes: string | null;
  status: string;
} | null;

export function SupplierForm({
  action,
  supplier,
  submitLabel,
}: {
  action: (prev: FormState, formData: FormData) => Promise<FormState>;
  supplier?: SupplierRecord;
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
        <h3 className="card-title">Supplier details</h3>
        <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
          <div className="sm:col-span-2">
            <label className="label">Business name *</label>
            <input name="name" required defaultValue={supplier?.name} className="field" placeholder="e.g. Sai Distributors Pvt Ltd" />
            {err("name")}
          </div>
          <div>
            <label className="label">Contact person</label>
            <input name="contact_person" defaultValue={supplier?.contact_person ?? ""} className="field" />
          </div>
          <div>
            <label className="label">GSTIN</label>
            <input name="gstin" defaultValue={supplier?.gstin ?? ""} className="field" />
          </div>
          <div>
            <label className="label">Phone</label>
            <input name="phone" defaultValue={supplier?.phone ?? ""} className="field" />
          </div>
          <div>
            <label className="label">Alternate number</label>
            <input name="alt_phone" defaultValue={supplier?.alt_phone ?? ""} className="field" />
          </div>
          <div className="sm:col-span-2">
            <label className="label">Email</label>
            <input name="email" type="email" defaultValue={supplier?.email ?? ""} className="field" />
            {err("email")}
          </div>
          <div className="sm:col-span-2">
            <label className="label">Address</label>
            <textarea name="address" rows={2} defaultValue={supplier?.address ?? ""} className="field resize-none" />
          </div>
          <div>
            <label className="label">Opening balance (₹)</label>
            <input
              name="opening_balance"
              type="number"
              step="0.01"
              defaultValue={supplier?.opening_balance ?? 0}
              className="field"
            />
          </div>
          <div>
            <label className="label">Status</label>
            <select name="status" defaultValue={supplier?.status ?? "ACTIVE"} className="field">
              <option value="ACTIVE">Active</option>
              <option value="INACTIVE">Inactive</option>
            </select>
          </div>
          <div className="sm:col-span-2">
            <label className="label">Notes</label>
            <textarea name="notes" rows={2} defaultValue={supplier?.notes ?? ""} className="field resize-none" />
          </div>
        </div>
      </div>

      <div className="flex flex-col gap-2">
        <div className="card p-5">
          <h3 className="card-title mb-2">Payables</h3>
          <p className="text-[12.5px] leading-snug text-ink-500">
            Opening balance plus all purchase invoices minus payments made forms the live payable
            shown in the supplier ledger.
          </p>
        </div>
        <Submit label={submitLabel} />
        <Link href="/suppliers" className="btn-secondary">
          Cancel
        </Link>
      </div>
    </form>
  );
}
