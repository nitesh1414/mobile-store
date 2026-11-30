"use client";

import Link from "next/link";
import { usePathname } from "next/navigation";
import { useState } from "react";
import {
  LayoutDashboard,
  ShoppingCart,
  Package,
  Boxes,
  Users,
  Truck,
  Receipt,
  Wallet,
  TrendingUp,
  Smartphone,
  Settings,
  ChevronDown,
  ScanBarcode,
  RotateCcw,
  CreditCard,
  Store,
  ShieldCheck,
  Building2,
  Tag,
  Barcode,
  UserCog,
  PieChart,
  FileBarChart,
  Warehouse,
} from "lucide-react";
import { cn } from "@/lib/utils";
import type { Role } from "@/lib/auth";

type NavItem = {
  label: string;
  href?: string;
  icon: React.ComponentType<{ className?: string }>;
  minRole?: Role;
  children?: Array<{ label: string; href: string; icon?: React.ComponentType<{ className?: string }> }>;
};

const NAV: Array<{ section: string; items: NavItem[] }> = [
  {
    section: "Overview",
    items: [
      { label: "Dashboard", href: "/dashboard", icon: LayoutDashboard },
      { label: "Point of Sale", href: "/pos", icon: ScanBarcode },
    ],
  },
  {
    section: "Sales",
    items: [
      { label: "Sales Invoices", href: "/sales", icon: ShoppingCart },
      { label: "Customers", href: "/customers", icon: Users },
      {
        label: "Customer Ledger",
        href: "/reports/customer-ledger",
        icon: Receipt,
        minRole: "MANAGER",
      },
    ],
  },
  {
    section: "Inventory",
    items: [
      { label: "Products", href: "/products", icon: Package },
      {
        label: "IMEI / Serial Stock",
        icon: Boxes,
        children: [
          { label: "In-stock handsets", href: "/inventory/units?status=IN_STOCK", icon: Smartphone },
          { label: "Sold units", href: "/inventory/units?status=SOLD", icon: Tag },
          { label: "Stock movements", href: "/inventory/movements", icon: Warehouse },
          { label: "Low stock alerts", href: "/inventory/low-stock", icon: TrendingUp },
        ],
      },
      { label: "Purchases", href: "/purchases", icon: Truck, minRole: "MANAGER" },
      { label: "Suppliers", href: "/suppliers", icon: Building2, minRole: "MANAGER" },
    ],
  },
  {
    section: "Finance",
    items: [
      { label: "Payments", href: "/payments", icon: CreditCard, minRole: "MANAGER" },
      { label: "Expenses", href: "/expenses", icon: Wallet, minRole: "MANAGER" },
      {
        label: "Reports",
        icon: FileBarChart,
        minRole: "MANAGER",
        children: [
          { label: "Sales summary", href: "/reports/sales", icon: PieChart },
          { label: "GST register", href: "/reports/gst", icon: ShieldCheck },
          { label: "Profit & loss", href: "/reports/profit-loss", icon: TrendingUp },
          { label: "Stock valuation", href: "/reports/stock", icon: Warehouse },
          { label: "Supplier ledger", href: "/reports/supplier-ledger", icon: Receipt },
        ],
      },
    ],
  },
  {
    section: "Administration",
    items: [
      { label: "Staff & Access", href: "/staff", icon: UserCog, minRole: "ADMIN" },
      { label: "Master Data", href: "/masters", icon: Barcode, minRole: "ADMIN" },
      { label: "Settings", href: "/settings", icon: Settings, minRole: "ADMIN" },
      { label: "Audit log", href: "/activity", icon: ShieldCheck, minRole: "ADMIN" },
    ],
  },
];

const RANK: Record<Role, number> = { ADMIN: 3, MANAGER: 2, CASHIER: 1 };

export function SidebarNav({ role }: { role: Role }) {
  const pathname = usePathname();
  const [open, setOpen] = useState<Record<string, boolean>>(() => {
    // auto-open the group containing the active route
    const init: Record<string, boolean> = {};
    for (const group of NAV) {
      for (const item of group.items) {
        if (item.children?.some((c) => pathname === c.href.split("?")[0])) {
          init[item.label] = true;
        }
      }
    }
    return init;
  });

  const isActive = (href?: string) => {
    if (!href) return false;
    const base = href.split("?")[0]!;
    if (base === "/dashboard") return pathname === "/dashboard";
    return pathname === base || pathname.startsWith(base + "/");
  };

  return (
    <nav className="flex flex-col gap-6 px-3 pb-6">
      {NAV.map((group) => {
        const items = group.items.filter(
          (i) => !i.minRole || RANK[role] >= RANK[i.minRole]
        );
        if (items.length === 0) return null;

        return (
          <div key={group.section}>
            <p className="mb-2 px-3 text-[10.5px] font-bold uppercase tracking-[0.14em] text-ink-400">
              {group.section}
            </p>
            <ul className="space-y-0.5">
              {items.map((item) => {
                const Icon = item.icon;
                if (item.children) {
                  const active = item.children.some((c) => isActive(c.href));
                  const expanded = open[item.label] || active;
                  return (
                    <li key={item.label}>
                      <button
                        type="button"
                        onClick={() =>
                          setOpen((prev) => ({ ...prev, [item.label]: !prev[item.label] }))
                        }
                        className={cn(
                          "flex w-full items-center gap-2.5 rounded-xl px-3 py-2 text-[13.5px] font-medium transition",
                          active
                            ? "bg-brand-50 text-brand-700"
                            : "text-ink-600 hover:bg-ink-100 hover:text-ink-900"
                        )}
                      >
                        <Icon className="size-[17px] shrink-0" />
                        <span className="flex-1 text-left">{item.label}</span>
                        <ChevronDown
                          className={cn(
                            "size-3.5 text-ink-400 transition-transform",
                            expanded && "rotate-180"
                          )}
                        />
                      </button>
                      {expanded && (
                        <ul className="ml-[22px] mt-0.5 space-y-0.5 border-l border-ink-200 pl-2.5">
                          {item.children.map((child) => (
                            <li key={child.href}>
                              <Link
                                href={child.href}
                                className={cn(
                                  "flex items-center gap-2 rounded-lg px-2.5 py-1.5 text-[13px] transition",
                                  isActive(child.href)
                                    ? "bg-brand-50 font-semibold text-brand-700"
                                    : "text-ink-500 hover:bg-ink-100 hover:text-ink-900"
                                )}
                              >
                                {child.label}
                              </Link>
                            </li>
                          ))}
                        </ul>
                      )}
                    </li>
                  );
                }

                return (
                  <li key={item.href}>
                    <Link
                      href={item.href!}
                      className={cn(
                        "flex items-center gap-2.5 rounded-xl px-3 py-2 text-[13.5px] font-medium transition",
                        isActive(item.href)
                          ? "bg-brand-50 text-brand-700 shadow-[inset_2px_0_0_var(--color-brand-600)]"
                          : "text-ink-600 hover:bg-ink-100 hover:text-ink-900"
                      )}
                    >
                      <Icon className="size-[17px] shrink-0" />
                      {item.label}
                    </Link>
                  </li>
                );
              })}
            </ul>
          </div>
        );
      })}

      <div className="mx-2 rounded-2xl bg-gradient-to-br from-brand-600 to-brand-800 p-4 text-white">
        <div className="mb-2 flex items-center gap-2">
          <Store className="size-4" />
          <span className="text-[12px] font-bold uppercase tracking-wider opacity-90">
            Store POS
          </span>
        </div>
        <p className="text-[12.5px] leading-snug opacity-90">
          Bill a customer, scan an IMEI and print a GST invoice in under a minute.
        </p>
        <Link
          href="/pos"
          className="mt-3 inline-flex w-full items-center justify-center gap-1.5 rounded-lg bg-white/15 py-2 text-[12.5px] font-semibold backdrop-blur transition hover:bg-white/25"
        >
          <RotateCcw className="size-3.5" /> Open counter
        </Link>
      </div>
    </nav>
  );
}
