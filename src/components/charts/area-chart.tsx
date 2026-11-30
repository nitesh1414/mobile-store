"use client";

import {
  Area,
  AreaChart,
  ResponsiveContainer,
  Tooltip,
  XAxis,
  YAxis,
  CartesianGrid,
} from "recharts";
import { money, moneyCompact } from "@/lib/utils";

export function SalesAreaChart({
  data,
}: {
  data: Array<{ day: string; total: number; orders: number }>;
}) {
  const formatted = data.map((d) => ({
    ...d,
    label: new Date(d.day + "T00:00:00").toLocaleDateString("en-IN", {
      day: "numeric",
      month: "short",
    }),
  }));

  return (
    <div className="h-[260px] w-full">
      <ResponsiveContainer width="100%" height="100%">
        <AreaChart data={formatted} margin={{ top: 8, right: 8, left: 0, bottom: 0 }}>
          <defs>
            <linearGradient id="salesFill" x1="0" y1="0" x2="0" y2="1">
              <stop offset="0%" stopColor="#2549eb" stopOpacity={0.22} />
              <stop offset="100%" stopColor="#2549eb" stopOpacity={0} />
            </linearGradient>
          </defs>
          <CartesianGrid strokeDasharray="3 3" stroke="#eef0f4" vertical={false} />
          <XAxis
            dataKey="label"
            tick={{ fontSize: 11, fill: "#8f99a9" }}
            tickLine={false}
            axisLine={false}
            interval="preserveStartEnd"
            minTickGap={24}
          />
          <YAxis
            tick={{ fontSize: 11, fill: "#8f99a9" }}
            tickLine={false}
            axisLine={false}
            tickFormatter={(v) => moneyCompact(v)}
            width={58}
          />
          <Tooltip
            content={({ active, payload, label }) => {
              if (!active || !payload?.length) return null;
              const row = payload[0]!.payload as { total: number; orders: number };
              return (
                <div className="rounded-xl border border-ink-200 bg-white px-3 py-2 text-[12px] shadow-[var(--shadow-pop)]">
                  <p className="mb-0.5 font-semibold text-ink-800">{label}</p>
                  <p className="text-ink-600">Revenue · {money(row.total)}</p>
                  <p className="text-ink-500">Orders · {row.orders}</p>
                </div>
              );
            }}
          />
          <Area
            type="monotone"
            dataKey="total"
            stroke="#2549eb"
            strokeWidth={2.25}
            fill="url(#salesFill)"
            dot={false}
            activeDot={{ r: 4, strokeWidth: 2, stroke: "#fff" }}
          />
        </AreaChart>
      </ResponsiveContainer>
    </div>
  );
}
