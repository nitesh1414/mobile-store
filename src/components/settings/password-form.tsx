"use client";

import { useActionState } from "react";
import { useFormStatus } from "react-dom";
import { Loader2, KeyRound } from "lucide-react";
import { updatePassword, type SettingsState } from "@/lib/actions/settings";

function Submit() {
  const { pending } = useFormStatus();
  return (
    <button type="submit" disabled={pending} className="btn-primary w-full">
      {pending ? <Loader2 className="size-4 animate-spin" /> : <KeyRound className="size-4" />}
      {pending ? "Updating…" : "Update password"}
    </button>
  );
}

export function PasswordForm() {
  const [state, action] = useActionState<SettingsState, FormData>(updatePassword, {});

  return (
    <form action={action} className="space-y-3">
      <div>
        <label className="label">Current password</label>
        <input name="current" type="password" required className="field" />
      </div>
      <div>
        <label className="label">New password</label>
        <input name="next" type="password" required minLength={6} className="field" />
      </div>
      <div>
        <label className="label">Confirm new password</label>
        <input name="confirm" type="password" required minLength={6} className="field" />
      </div>
      {state.message && (
        <div
          className={
            state.ok
              ? "rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-[12px] text-emerald-700"
              : "rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-[12px] text-red-700"
          }
        >
          {state.message}
        </div>
      )}
      <Submit />
    </form>
  );
}
