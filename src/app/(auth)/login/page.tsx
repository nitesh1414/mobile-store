"use client";

import { useActionState } from "react";
import { useFormStatus } from "react-dom";
import { Smartphone, Loader2, ArrowRight, ShieldCheck, Wifi, BatteryFull } from "lucide-react";
import { loginAction, type LoginState } from "./actions";

const DEMO = [
  { role: "Administrator", email: "admin@mobistock.local", password: "admin123" },
  { role: "Manager", email: "manager@mobistock.local", password: "manager123" },
  { role: "Cashier", email: "cashier@mobistock.local", password: "cashier123" },
];

function SubmitButton() {
  const { pending } = useFormStatus();
  return (
    <button type="submit" disabled={pending} className="btn-primary w-full">
      {pending ? (
        <>
          <Loader2 className="size-4 animate-spin" /> Signing in…
        </>
      ) : (
        <>
          Sign in to MobiStock <ArrowRight className="size-4" />
        </>
      )}
    </button>
  );
}

export default function LoginPage() {
  const [state, formAction] = useActionState<LoginState, FormData>(loginAction, {});

  return (
    <div className="relative grid min-h-screen lg:grid-cols-[1.05fr_1fr]">
      {/* Brand panel */}
      <div className="relative hidden overflow-hidden bg-brand-950 lg:flex lg:flex-col lg:justify-between lg:p-12">
        <div
          className="absolute inset-0 opacity-[0.35]"
          style={{
            backgroundImage:
              "radial-gradient(circle at 20% 20%, #2549eb 0, transparent 45%), radial-gradient(circle at 85% 70%, #1e2faf 0, transparent 40%)",
          }}
        />
        <div className="relative">
          <div className="flex items-center gap-2.5">
            <span className="grid size-10 place-items-center rounded-xl bg-white/10 ring-1 ring-white/20">
              <Smartphone className="size-5 text-white" />
            </span>
            <span className="text-lg font-bold tracking-tight text-white">MobiStock</span>
          </div>
        </div>

        <div className="relative max-w-md">
          <h1 className="text-[40px] font-semibold leading-[1.1] tracking-[-0.03em] text-white">
            Every handset, every rupee — under control.
          </h1>
          <p className="mt-4 text-[15px] leading-relaxed text-brand-100/80">
            IMEI-level stock, accessories inventory, GST invoicing, purchases, ledgers
            and staff permissions — the whole mobile store in one clean workspace.
          </p>

          <div className="mt-8 grid grid-cols-2 gap-3">
            {[
              { icon: ShieldCheck, label: "IMEI serial tracking" },
              { icon: Wifi, label: "GST-ready invoicing" },
              { icon: BatteryFull, label: "Low-stock alerts" },
              { icon: Smartphone, label: "Fast counter billing" },
            ].map((f) => (
              <div
                key={f.label}
                className="flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-[12.5px] font-medium text-brand-50/90 backdrop-blur"
              >
                <f.icon className="size-4 shrink-0 text-brand-200" />
                {f.label}
              </div>
            ))}
          </div>
        </div>

        <div className="relative flex items-center gap-2.5">
          <div className="flex -space-x-2">
            {["NK", "SB", "AD", "PR"].map((i, idx) => (
              <span
                key={i}
                className="grid size-7 place-items-center rounded-full border-2 border-brand-950 bg-brand-700 text-[10px] font-bold text-white"
                style={{ opacity: 1 - idx * 0.12 }}
              >
                {i}
              </span>
            ))}
          </div>
          <p className="text-[12px] text-brand-200/70">
            Built for single-store and multi-counter mobile retailers
          </p>
        </div>
      </div>

      {/* Form panel */}
      <div className="flex flex-col items-center justify-center bg-white px-5 py-12 sm:px-10">
        <div className="w-full max-w-[380px] animate-fade-up">
          <div className="mb-8 lg:hidden">
            <span className="mb-3 grid size-11 place-items-center rounded-xl bg-brand-600 text-white">
              <Smartphone className="size-5" />
            </span>
            <p className="text-lg font-bold text-ink-950">MobiStock</p>
          </div>

          <h2 className="text-[24px] font-semibold tracking-[-0.02em] text-ink-950">
            Welcome back
          </h2>
          <p className="mt-1 text-[13.5px] text-ink-500">
            Sign in to manage your store inventory and sales.
          </p>

          {state.error && (
            <div className="mt-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-[13px] font-medium text-red-700">
              {state.error}
            </div>
          )}

          <form action={formAction} className="mt-6 space-y-4">
            <div>
              <label htmlFor="email" className="label">
                Email address
              </label>
              <input
                id="email"
                name="email"
                type="email"
                required
                autoComplete="username"
                defaultValue="admin@mobistock.local"
                className="field"
                placeholder="you@store.com"
              />
            </div>
            <div>
              <label htmlFor="password" className="label">
                Password
              </label>
              <input
                id="password"
                name="password"
                type="password"
                required
                autoComplete="current-password"
                defaultValue="admin123"
                className="field"
                placeholder="••••••••"
              />
            </div>
            <SubmitButton />
          </form>

          <div className="mt-8">
            <p className="mb-2.5 text-[11px] font-bold uppercase tracking-[0.12em] text-ink-400">
              Demo accounts (click to use)
            </p>
            <div className="space-y-1.5">
              {DEMO.map((d) => (
                <form key={d.email} action={formAction}>
                  <input type="hidden" name="email" value={d.email} />
                  <input type="hidden" name="password" value={d.password} />
                  <button
                    type="submit"
                    className="flex w-full items-center justify-between rounded-xl border border-ink-200 px-3.5 py-2.5 text-left transition hover:border-brand-300 hover:bg-brand-50/60"
                  >
                    <span>
                      <span className="block text-[12.5px] font-semibold text-ink-800">
                        {d.role}
                      </span>
                      <span className="block text-[11.5px] text-ink-400">{d.email}</span>
                    </span>
                    <ArrowRight className="size-4 text-ink-300" />
                  </button>
                </form>
              ))}
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}
