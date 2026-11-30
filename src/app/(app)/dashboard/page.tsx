import Link from "next/link";
import {
  TrendingUp,
  IndianRupee,
  ShoppingBag,
  Package,
  AlertTriangle,
  Users,
  ArrowUpRight,
  ScanBarcode,
  Truck,
  Wallet,
  Boxes,
  Activity,
  Smartphone,
} from "lucide-react";
import { requireUser } from "@/lib/auth";
import { loadDashboard } from "@/lib/data/dashboard";
import { SalesAreaChart } from "@/components/charts/area-chart";
import { PaymentDonut } from "@/components/charts/donut-chart";
import { MonthlyBarChart } from "@/components/charts/monthly-bar-chart";
import {
  Card,
  CardHeader,
  StatCard,
  PageHeader,
  Badge,
  EmptyState,
} from "@/components/ui";
import { money, moneyCompact, numberFmt, formatDate, cn, titleCase } from "@/lib/utils";

export const metadata = { title: "Dashboard" };
export const dynamic = "force-dynamic";

const ACTIONS: Record<string, string> = {
  LOGIN: "bg-ink-100 text-ink-600",
  CREATE: "bg-emerald-50 text-emerald-600",
  UPDATE: "bg-amber-50 text-amber-600",
  DELETE: "bg-red-50 text-red-600",
};

export default async function DashboardPage() {
  const user = await requireUser();
  const d = await loadDashboard();
  const hour = new Date().getHours();
  const greeting = hour < 12 ? "Good morning" : hour < 17 ? "Good afternoon" : "Good evening";
  const firstName = user.name.split(" ")[0];

  return (
    <div>
      <PageHeader
        eyebrow="Overview"
        title={`${greeting}, ${firstName}`}
        description="Live snapshot of sales, inventory health and money owed across your store."
      >
        <Link href="/purchases/new" className="btn-secondary btn-sm">
          <Truck className="size-4" /> New purchase
        </Link>
        <Link href="/pos" className="btn-primary btn-sm">
          <ScanBarcode className="size-4" /> Open POS
        </Link>
      </PageHeader>

      {/* KPI row */}
      <div className="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <StatCard
          label="Today's sales"
          value={money(d.todaySales)}
          icon={<IndianRupee />}
          tone="brand"
          hint={`${d.todayCount} invoice${d.todayCount === 1 ? "" : "s"} billed today`}
          trend={
            d.yesterdaySales > 0 || d.todaySales > 0
              ? {
                  value: `${Math.abs(d.deltaPct).toFixed(1)}% vs yesterday`,
                  positive: d.deltaPct >= 0,
                }
              : undefined
          }
        />
        <StatCard
          label="Revenue this month"
          value={money(d.monthSales)}
          icon={<TrendingUp />}
          tone="green"
          hint={`Gross profit ${money(d.monthProfit)}`}
        />
        <StatCard
          label="Stock value on hand"
          value={money(d.stockValue)}
          icon={<Boxes />}
          tone="violet"
          hint={`${numberFmt(d.inStockUnits)} serialised handsets in stock`}
        />
        <StatCard
          label="Low stock items"
          value={numberFmt(d.lowStockCount)}
          icon={<AlertTriangle />}
          tone={d.lowStockCount > 0 ? "amber" : "slate"}
          hint={d.lowStockCount > 0 ? "Needs replenishment" : "Everything is healthy"}
          href="/inventory/low-stock"
        />
      </div>

      {/* Charts */}
      <div className="mt-4 grid grid-cols-1 gap-4 xl:grid-cols-3">
        <Card className="xl:col-span-2">
          <CardHeader
            title="Sales trend · last 14 days"
            subtitle="Revenue and invoice volume across the counter"
            action={
              <Link href="/reports/sales" className="btn-ghost btn-sm">
                Full report <ArrowUpRight className="size-3.5" />
              </Link>
            }
          />
          <div className="px-2 pb-4 pt-2">
            <SalesAreaChart data={d.trend} />
          </div>
        </Card>

        <Card>
          <CardHeader
            title="Payment mix · 30 days"
            subtitle="How customers are paying"
          />
          <div className="p-5">
            {d.paymentMix.length > 0 ? (
              <PaymentDonut
                data={d.paymentMix.map((p) => ({ name: titleCase(p.method), value: p.total }))}
              />
            ) : (
              <EmptyState title="No payments yet" description="Sales will appear here." />
            )}
          </div>
        </Card>
      </div>

      {/* Middle row */}
      <div className="mt-4 grid grid-cols-1 gap-4 xl:grid-cols-3">
        <Card className="xl:col-span-2">
          <CardHeader
            title="Recent invoices"
            subtitle="Latest bills from the counter"
            action={
              <Link href="/sales" className="btn-ghost btn-sm">
                All sales <ArrowUpRight className="size-3.5" />
              </Link>
            }
          />
          <div className="table-wrap">
            <table className="data-table">
              <thead>
                <tr>
                  <th>Invoice</th>
                  <th>Customer</th>
                  <th>Items</th>
                  <th>Payment</th>
                  <th>Date</th>
                  <th className="text-right">Amount</th>
                </tr>
              </thead>
              <tbody>
                {d.recentSales.map((s) => (
                  <tr key={s.id}>
                    <td>
                      <Link
                        href={`/sales/${s.id}`}
                        className="font-semibold text-brand-700 hover:underline"
                      >
                        {s.invoice_no}
                      </Link>
                    </td>
                    <td className="max-w-[170px] truncate">{s.customer_name}</td>
                    <td>{s.items}</td>
                    <td>
                      <Badge tone={s.payment_method === "EMI" ? "violet" : "gray"}>
                        {titleCase(s.payment_method)}
                      </Badge>
                    </td>
                    <td className="whitespace-nowrap text-ink-500">{formatDate(s.sale_date)}</td>
                    <td className="whitespace-nowrap text-right font-semibold text-ink-900">
                      {money(s.total)}
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        </Card>

        <div className="space-y-4">
          <Card>
            <CardHeader
              title="Inventory alerts"
              subtitle="At or below reorder level"
              action={
                <Link href="/inventory/low-stock" className="btn-ghost btn-sm">
                  View
                </Link>
              }
            />
            <ul className="divide-y divide-ink-100">
              {d.lowStock.length === 0 && (
                <li>
                  <EmptyState
                    title="Stock levels healthy"
                    description="No products are below their reorder point."
                    icon={<Package />}
                  />
                </li>
              )}
              {d.lowStock.map((p) => (
                <li key={p.id} className="flex items-center gap-3 px-5 py-3">
                  <span
                    className={cn(
                      "grid size-8 shrink-0 place-items-center rounded-lg [&>svg]:size-4",
                      p.quantity === 0 ? "bg-red-50 text-red-600" : "bg-amber-50 text-amber-600"
                    )}
                  >
                    <Smartphone />
                  </span>
                  <div className="min-w-0 flex-1">
                    <p className="truncate text-[13px] font-semibold text-ink-800">{p.name}</p>
                    <p className="text-[11.5px] text-ink-500">
                      {p.brand ?? "—"} · reorder at {p.reorder_level}
                    </p>
                  </div>
                  <Badge tone={p.quantity === 0 ? "red" : "amber"}>
                    {p.quantity === 0 ? "Out" : `${p.quantity} left`}
                  </Badge>
                </li>
              ))}
            </ul>
          </Card>

          <Card>
            <CardHeader
              title="Today at the counter"
              subtitle={`${d.todayCount} invoice${d.todayCount === 1 ? "" : "s"} · ${money(d.todaySales)}`}
            />
            <div className="p-4">
              {d.todayBreakdown.length === 0 ? (
                <p className="py-3 text-center text-[12.5px] text-ink-500">
                  No sales billed yet today.
                </p>
              ) : (
                <ul className="space-y-2">
                  {d.todayBreakdown.map((t) => (
                    <li key={t.method} className="flex items-center justify-between text-[12.5px]">
                      <span className="text-ink-600">{titleCase(t.method)}</span>
                      <span className="font-semibold tabular-nums text-ink-900">
                        {money(t.total)}
                      </span>
                    </li>
                  ))}
                </ul>
              )}
              <div className="mt-3 flex items-center justify-between border-t border-dashed border-ink-200 pt-2.5 text-[12.5px]">
                <span className="font-medium text-ink-600">Unsettled invoices</span>
                <span className="font-bold text-red-600">{money(d.dueToday)}</span>
              </div>
            </div>
          </Card>

          <Card>
            <CardHeader title="Money owed" />
            <div className="grid grid-cols-2 gap-px bg-ink-100">
              <Link href="/reports/supplier-ledger" className="bg-white p-4 hover:bg-ink-50">
                <p className="text-[11.5px] font-medium uppercase tracking-wide text-ink-400">
                  Payable
                </p>
                <p className="mt-1 text-lg font-semibold text-ink-900">
                  {moneyCompact(d.supplierPayable)}
                </p>
                <p className="text-[11.5px] text-ink-500">To suppliers</p>
              </Link>
              <Link href="/reports/customer-ledger" className="bg-white p-4 hover:bg-ink-50">
                <p className="text-[11.5px] font-medium uppercase tracking-wide text-ink-400">
                  Receivable
                </p>
                <p className="mt-1 text-lg font-semibold text-ink-900">
                  {moneyCompact(d.receivable)}
                </p>
                <p className="text-[11.5px] text-ink-500">From customers</p>
              </Link>
            </div>
          </Card>
        </div>
      </div>

      {/* Bottom row */}
      <div className="mt-4 grid grid-cols-1 gap-4 xl:grid-cols-2 2xl:grid-cols-3">
        <Card>
          <CardHeader title="Top products · 30 days" subtitle="By revenue contribution" />
          <ul className="divide-y divide-ink-100">
            {d.topProducts.length === 0 && (
              <li>
                <EmptyState title="No sales yet" icon={<ShoppingBag />} />
              </li>
            )}
            {d.topProducts.map((p, i) => (
              <li key={p.name} className="flex items-center gap-3 px-5 py-3">
                <span className="grid size-6 shrink-0 place-items-center rounded-md bg-ink-100 text-[11px] font-bold text-ink-600">
                  {i + 1}
                </span>
                <div className="min-w-0 flex-1">
                  <p className="truncate text-[13px] font-semibold text-ink-800">{p.name}</p>
                  <p className="text-[11.5px] text-ink-500">{p.qty} units sold</p>
                </div>
                <span className="text-[13px] font-semibold text-ink-900">{money(p.revenue)}</span>
              </li>
            ))}
          </ul>
        </Card>

        <Card>
          <CardHeader title="Monthly performance" subtitle="Revenue vs gross profit" />
          <div className="px-1 pb-3">
            {d.monthlyTrend.length > 0 ? (
              <MonthlyBarChart data={d.monthlyTrend} />
            ) : (
              <EmptyState title="Not enough history" icon={<TrendingUp />} />
            )}
          </div>
        </Card>

        <Card>
          <CardHeader title="Quick actions" subtitle="Everyday counter tasks" />
          <div className="grid grid-cols-2 gap-2 p-4">
            {[
              { href: "/pos", icon: ScanBarcode, label: "New sale", tone: "bg-brand-50 text-brand-600" },
              { href: "/purchases/new", icon: Truck, label: "Purchase entry", tone: "bg-emerald-50 text-emerald-600" },
              { href: "/customers/new", icon: Users, label: "Add customer", tone: "bg-violet-50 text-violet-600" },
              { href: "/expenses", icon: Wallet, label: "Log expense", tone: "bg-amber-50 text-amber-600" },
            ].map((a) => (
              <Link
                key={a.href}
                href={a.href}
                className="group flex flex-col gap-2 rounded-xl border border-ink-200 p-3.5 transition hover:border-brand-300 hover:bg-brand-50/40"
              >
                <span className={cn("grid size-8 place-items-center rounded-lg [&>svg]:size-4", a.tone)}>
                  <a.icon />
                </span>
                <span className="text-[12.5px] font-semibold text-ink-800">{a.label}</span>
              </Link>
            ))}
          </div>
          <div className="border-t border-ink-100 px-4 py-3">
            <div className="flex items-center justify-between text-[12.5px]">
              <span className="text-ink-500">Expenses this month</span>
              <span className="font-semibold text-ink-900">{money(d.expenseMonth)}</span>
            </div>
            <div className="mt-1.5 flex items-center justify-between text-[12.5px]">
              <span className="text-ink-500">Active customers</span>
              <span className="font-semibold text-ink-900">{numberFmt(d.customerCount)}</span>
            </div>
          </div>
        </Card>

        <Card>
          <CardHeader title="Team activity" subtitle="Latest actions in the system" />
          <ul className="divide-y divide-ink-100">
            {d.activity.map((a) => (
              <li key={a.id} className="flex gap-3 px-5 py-3">
                <span
                  className={cn(
                    "mt-0.5 grid size-7 shrink-0 place-items-center rounded-full text-[10px] font-bold",
                    ACTIONS[a.action] ?? "bg-ink-100 text-ink-600"
                  )}
                >
                  <Activity className="size-3.5" />
                </span>
                <div className="min-w-0">
                  <p className="text-[12.5px] leading-snug text-ink-700">
                    <span className="font-semibold text-ink-900">{a.user_name ?? "System"}</span>{" "}
                    {a.detail ?? a.action.toLowerCase()}
                  </p>
                  <p className="mt-0.5 text-[11px] text-ink-400">
                    {new Date(a.created_at).toLocaleString("en-IN", {
                      day: "numeric",
                      month: "short",
                      hour: "2-digit",
                      minute: "2-digit",
                    })}
                  </p>
                </div>
              </li>
            ))}
          </ul>
        </Card>
      </div>
    </div>
  );
}
