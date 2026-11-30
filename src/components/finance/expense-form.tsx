"use client";

import { useActionState } from "react";
import { useFormStatus } from "react-dom";
import { Loader2, Plus } from "lucide-react";
import { saveExpense, type FormState } from "@/lib/actions/parties";
import { todayISO } from "@/lib/utils";

function Submit() {
  const { pending } = useFormStatus();
  return (
    <button type="submit" disabled={pending} className="btn-primary w-full">
      {pending ? <Loader2 className="size-4 animate-spin" /> : <Plus className="size-4" />}
      {pending ? "Saving…" : "Add expense"}
    </button>
  );
}

const CATEGORIES = ["Rent", "Salary", "Electricity", "Internet", "Marketing", "Maintenance", "Transport", "Misc"];

export function ExpenseForm() {
  const [state, action] = useActionState<FormState, FormData>(saveExpense, {});
  const err = (k: string) =>
    state.errors?.[k] ? (
      <p className="mt-1 text-[11.5px] font-medium text-red-600">{state.errors[k]}</p>
    ) : null;

  return (
    <form action={action} className="space-y-3">
      <div>
        <label className="label">Category</label>
        <select name="category" className="field h-9 text-[13px]">
          {CATEGORIES.map((c) => (
            <option key={c} value={c}>{c}</option>
          ))}
        </select>
        {err("category")}
      </div>
      <div className="grid grid-cols-2 gap-2">
        <div>
          <label className="label">Date</label>
          <input type="date" name="expense_date" defaultValue={todayISO()} className="field h-9 text-[12.5px]" />
        </div>
        <div>
          <label className="label">Amount ₹</label>
          <input name="amount" type="number" step="0.01" min="1" required className="field h-9 text-[12.5px]" placeholder="0.00" />
        </div>
      </div>
      {err("amount")}
      <div>
        <label className="label">Method</label>
        <select name="method" className="field h-9 text-[13px]">
          {["CASH", "UPI", "CARD", "BANK", "CHEQUE"].map((m) => (
            <option key={m} value={m}>{m}</option>
          ))}
        </select>
      </div>
      <div>
        <label className="label">Note</label>
        <textarea name="note" rows={2} className="field resize-none text-[12.5px]" placeholder="Optional" />
      </div>
      <Submit />
    </form>
  );
}
