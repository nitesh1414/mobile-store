"use client";

import { PieChart, Pie, Cell, ResponsiveContainer, Tooltip } from "recharts";
import { money } from "@/lib/utils";

const COLORS = ["#2549eb", "#10b981", "#f59e0b", "#8b5cf6", "#ef4444", "#06b6d4"];

export function PaymentDonut({
  data,
}: {
  data: Array<{ name: string; value: number }>;
}) {
  const total = data.reduce((s, d) => s + d.value, 0);
  return (
    <div className="flex flex-col items-center gap-4 sm:flex-row">
      <div className="relative h-[168px] w-[168px] shrink-0">
        <ResponsiveContainer width="100%" height="100%">
          <PieChart>
            <Pie
              data={data}
              dataKey="value"
              nameKey="name"
              innerRadius={54}
              outerRadius={78}
              paddingAngle={2}
              strokeWidth={0}
            >
              {data.map((_, i) => (
                <Cell key={i} fill={COLORS[i % COLORS.length]} />
              ))}
            </Pie>
            <Tooltip
              content={({ active, payload }) => {
                if (!active || !payload?.length) return null;
                const p = payload[0]!;
                return (
                  <div className="rounded-xl border border-ink-200 bg-white px-3 py-2 text-[12px] shadow-[var(--shadow-pop)]">
                    <p className="font-semibold text-ink-800">{p.name}</p>
                    <p className="text-ink-600">{money(p.value as number)}</p>
                  </div>
                );
              }}
            />
          </PieChart>
        </ResponsiveContainer>
        <div className="pointer-events-none absolute inset-0 grid place-items-center">
          <div className="text-center">
            <p className="text-[10px] font-bold uppercase tracking-wider text-ink-400">Total</p>
            <p className="text-[13px] font-bold text-ink-900">{money(total)}</p>
          </div>
        </div>
      </div>
      <ul className="w-full space-y-1.5">
        {data.map((d, i) => (
          <li key={d.name} className="flex items-center gap-2 text-[12.5px]">
            <span
              className="size-2.5 shrink-0 rounded-[3px]"
              style={{ background: COLORS[i % COLORS.length] }}
            />
            <span className="flex-1 truncate text-ink-600">{d.name}</span>
            <span className="font-semibold text-ink-800">{money(d.value)}</span>
          </li>
        ))}
      </ul>
    </div>
  );
}
