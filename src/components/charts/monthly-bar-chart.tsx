"use client";

import {
  Bar,
  BarChart,
  CartesianGrid,
  ResponsiveContainer,
  Tooltip,
  XAxis,
  YAxis,
} from "recharts";
import { money, moneyCompact } from "@/lib/utils";

export function MonthlyBarChart({
  data,
}: {
  data: Array<{ month: string; revenue: number; profit: number }>;
}) {
  const formatted = data.map((d) => ({
    ...d,
    label: new Date(d.month + "-01T00:00:00").toLocaleDateString("en-IN", {
      month: "short",
      year: "2-digit",
    }),
  }));

  return (
    <div className="h-[230px] w-full">
      <ResponsiveContainer width="100%" height="100%">
        <BarChart data={formatted} margin={{ top: 8, right: 8, left: 0, bottom: 0 }} barGap={2}>
          <CartesianGrid strokeDasharray="3 3" stroke="#eef0f4" vertical={false} />
          <XAxis dataKey="label" tick={{ fontSize: 11, fill: "#8f99a9" }} tickLine={false} axisLine={false} />
          <YAxis
            tick={{ fontSize: 11, fill: "#8f99a9" }}
            tickLine={false}
            axisLine={false}
            width={56}
            tickFormatter={(v) => moneyCompact(v)}
          />
          <Tooltip
            cursor={{ fill: "rgba(37,73,235,0.04)" }}
            content={({ active, payload, label }) => {
              if (!active || !payload?.length) return null;
              return (
                <div className="rounded-xl border border-ink-200 bg-white px-3 py-2 text-[12px] shadow-[var(--shadow-pop)]">
                  <p className="mb-1 font-semibold text-ink-800">{label}</p>
                  {payload.map((p) => (
                    <p key={String(p.dataKey)} className="text-ink-600">
                      {p.dataKey === "revenue" ? "Revenue" : "Profit"} ·{" "}
                      {money(p.value as number)}
                    </p>
                  ))}
                </div>
              );
            }}
          />
          <Bar dataKey="revenue" fill="#2549eb" radius={[5, 5, 0, 0]} maxBarSize={26} />
          <Bar dataKey="profit" fill="#10b981" radius={[5, 5, 0, 0]} maxBarSize={26} />
        </BarChart>
      </ResponsiveContainer>
    </div>
  );
}
