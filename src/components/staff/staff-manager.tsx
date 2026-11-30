"use client";

import { useActionState, useState } from "react";
import { useFormStatus } from "react-dom";
import { Loader2, UserPlus } from "lucide-react";
import { saveStaff, type FormState } from "@/lib/actions/parties";
import { todayISO } from "@/lib/utils";

function Submit() {
  const { pending } = useFormStatus();
  return (
    <button type="submit" disabled={pending} className="btn-primary w-full">
      {pending ? <Loader2 className="size-4 animate-spin" /> : <UserPlus className="size-4" />}
      {pending ? "Creating…" : "Create login"}
    </button>
  );
}

export function StaffManager() {
  const action = saveStaff.bind(null, null);
  const [state, formAction] = useActionState<FormState, FormData>(action, {});
  const err = (k: string) =>
    state.errors?.[k] ? (
      <p className="mt-1 text-[11.5px] font-medium text-red-600">{state.errors[k]}</p>
    ) : null;

  return (
    <form action={formAction} className="space-y-3">
      <div>
        <label className="label">Full name</label>
        <input name="name" required className="field h-9 text-[13px]" />
        {err("name")}
      </div>
      <div>
        <label className="label">Email (login)</label>
        <input name="email" type="email" required className="field h-9 text-[13px]" />
        {err("email")}
      </div>
      <div className="grid grid-cols-2 gap-2">
        <div>
          <label className="label">Role</label>
          <select name="role" className="field h-9 text-[13px]" defaultValue="CASHIER">
            <option value="CASHIER">Cashier</option>
            <option value="MANAGER">Manager</option>
            <option value="ADMIN">Administrator</option>
          </select>
        </div>
        <div>
          <label className="label">Salary ₹</label>
          <input name="salary" type="number" min="0" className="field h-9 text-[13px]" defaultValue={0} />
        </div>
      </div>
      <div className="grid grid-cols-2 gap-2">
        <div>
          <label className="label">Phone</label>
          <input name="phone" className="field h-9 text-[13px]" />
        </div>
        <div>
          <label className="label">Joining date</label>
          <input name="joining_date" type="date" defaultValue={todayISO()} className="field h-9 text-[13px]" />
        </div>
      </div>
      <div>
        <label className="label">Temporary password</label>
        <input name="password" type="text" required className="field h-9 text-[13px]" placeholder="min 6 characters" />
        {err("password")}
      </div>
      <input type="hidden" name="status" value="ACTIVE" />
      <Submit />
    </form>
  );
}
