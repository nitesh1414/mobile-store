"use client";

import {
  Area,
  AreaChart,
  Bar,
  BarChart,
  CartesianGrid,
  Cell,
  ResponsiveContainer,
  Tooltip,
  XAxis,
  YAxis,
} from "recharts";
import { money, moneyCompact } from "@/lib/utils";

export function ReportTrendChart({
  data,
}: {
  data: Array<{ label: string; value: number }>;
}) {
  const formatted = data.map((d) => ({
    ...d,
    label: new Date(d.label + "T00:00:00").toLocaleDateString("en-IN", {
      day: "numeric",
      month: "short",
    }),
  }));

  return (
    <div className="h-[240px] w-full">
      <ResponsiveContainer width="100%" height="100%">
        <AreaChart data={formatted} margin={{ top: 8, right: 12, left: 0, bottom: 0 }}>
          <defs>
            <linearGradient id="repFill" x1="0" y1="0" x2="0" y2="1">
              <stop offset="0%" stopColor="#2549eb" stopOpacity={0.22} />
              <stop offset="100%" stopColor="#2549eb" stopOpacity={0} />
            </linearGradient>
          </defs>
          <CartesianGrid strokeDasharray="3 3" stroke="#eef0f4" vertical={false} />
          <XAxis dataKey="label" tick={{ fontSize: 11, fill: "#8f99a9" }} tickLine={false} axisLine={false} minTickGap={28} />
          <YAxis tick={{ fontSize: 11, fill: "#8f99a9" }} tickLine={false} axisLine={false} width={58} tickFormatter={(v) => moneyCompact(v)} />
          <Tooltip
            content={({ active, payload, label }) =>
              active && payload?.length ? (
                <div className="rounded-xl border border-ink-200 bg-white px-3 py-2 text-[12px] shadow-[var(--shadow-pop)]">
                  <p className="font-semibold text-ink-800">{label}</p>
                  <p className="text-ink-600">{money(payload[0]!.value as number)}</p>
                </div>
              ) : null
            }
          />
          <Area type="monotone" dataKey="value" stroke="#2549eb" strokeWidth={2.25} fill="url(#repFill)" dot={false} />
        </AreaChart>
      </ResponsiveContainer>
    </div>
  );
}

export function ProfitBarChart({
  data,
  colors,
}: {
  data: Array<{ label: string; value: number }>;
  colors?: string[];
}) {
  return (
    <div className="h-[240px] w-full">
      <ResponsiveContainer width="100%" height="100%">
        <BarChart data={data} margin={{ top: 8, right: 12, left: 0, bottom: 0 }}>
          <CartesianGrid strokeDasharray="3 3" stroke="#eef0f4" vertical={false} />
          <XAxis dataKey="label" tick={{ fontSize: 11, fill: "#8f99a9" }} tickLine={false} axisLine={false} />
          <YAxis tick={{ fontSize: 11, fill: "#8f99a9" }} tickLine={false} axisLine={false} width={58} tickFormatter={(v) => moneyCompact(v)} />
          <Tooltip
            content={({ active, payload, label }) =>
              active && payload?.length ? (
                <div className="rounded-xl border border-ink-200 bg-white px-3 py-2 text-[12px] shadow-[var(--shadow-pop)]">
                  <p className="font-semibold text-ink-800">{label}</p>
                  <p className="text-ink-600">{money(payload[0]!.value as number)}</p>
                </div>
              ) : null
            }
          />
          <Bar dataKey="value" radius={[6, 6, 0, 0]} maxBarSize={44}>
            {data.map((_, i) => (
              <Cell key={i} fill={colors?.[i % (colors?.length ?? 1)] ?? "#2549eb"} />
            ))}
          </Bar>
        </BarChart>
      </ResponsiveContainer>
    </div>
  );
}
