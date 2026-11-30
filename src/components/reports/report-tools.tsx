"use client";

import { useRouter, useSearchParams, usePathname } from "next/navigation";
import { useState } from "react";
import { Printer, RotateCcw } from "lucide-react";
import { todayISO, monthStartISO } from "@/lib/utils";

export function ReportRange({ defaultFrom, defaultTo }: { defaultFrom?: string; defaultTo?: string }) {
  const router = useRouter();
  const pathname = usePathname();
  const params = useSearchParams();
  const [from, setFrom] = useState(defaultFrom ?? monthStartISO());
  const [to, setTo] = useState(defaultTo ?? todayISO());

  function apply(nextFrom = from, nextTo = to) {
    const qs = new URLSearchParams(params.toString());
    qs.set("from", nextFrom);
    qs.set("to", nextTo);
    router.push(`${pathname}?${qs.toString()}`);
  }

  function preset(days: number) {
    const end = todayISO();
    const start = new Date();
    start.setDate(start.getDate() - days);
    const startISO = start.toISOString().slice(0, 10);
    setFrom(startISO);
    setTo(end);
    apply(startISO, end);
  }

  return (
    <div className="flex flex-wrap items-center gap-2 no-print">
      <div className="flex flex-wrap items-center gap-1.5 rounded-xl border border-ink-200 bg-white p-1">
        <input type="date" value={from} onChange={(e) => setFrom(e.target.value)} className="rounded-lg px-2 py-1.5 text-[12.5px] outline-none" />
        <span className="text-[11px] text-ink-400">to</span>
        <input type="date" value={to} onChange={(e) => setTo(e.target.value)} className="rounded-lg px-2 py-1.5 text-[12.5px] outline-none" />
      </div>
      <div className="flex gap-1">
        {[
          { label: "7d", days: 7 },
          { label: "30d", days: 30 },
          { label: "90d", days: 90 },
        ].map((p) => (
          <button key={p.label} type="button" onClick={() => preset(p.days)} className="btn-secondary btn-sm">
            {p.label}
          </button>
        ))}
      </div>
      <button type="button" onClick={() => apply()} className="btn-primary btn-sm">
        Apply
      </button>
      <button type="button" onClick={() => window.print()} className="btn-secondary btn-sm">
        <Printer className="size-3.5" /> Print
      </button>
    </div>
  );
}

export function ResetLink({ label = "Reset" }: { label?: string }) {
  const router = useRouter();
  const pathname = usePathname();
  return (
    <button type="button" onClick={() => router.push(pathname)} className="btn-ghost btn-sm">
      <RotateCcw className="size-3.5" /> {label}
    </button>
  );
}
