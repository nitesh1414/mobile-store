"use client";

import Link from "next/link";
import { usePathname } from "next/navigation";
import { useState, useEffect, type ReactNode } from "react";
import { Menu, X, LogOut, ChevronDown, Bell, Smartphone } from "lucide-react";
import { SidebarNav } from "./sidebar-nav";
import { cn, initials } from "@/lib/utils";
import type { Role } from "@/lib/auth";

export function AppShell({
  user,
  shopName,
  children,
  alertCount,
  logout,
}: {
  user: { id: number; name: string; email: string; role: Role };
  shopName: string;
  children: ReactNode;
  alertCount: number;
  logout: () => Promise<void>;
}) {
  const pathname = usePathname();
  const [mobileOpen, setMobileOpen] = useState(false);
  const [menuOpen, setMenuOpen] = useState(false);

  useEffect(() => {
    setMobileOpen(false);
    setMenuOpen(false);
  }, [pathname]);

  const roleLabel =
    user.role === "ADMIN" ? "Administrator" : user.role === "MANAGER" ? "Manager" : "Cashier";

  return (
    <div className="min-h-screen lg:grid lg:grid-cols-[264px_1fr]">
      {/* ------------------------------- sidebar ------------------------------ */}
      <aside
        className={cn(
          "fixed inset-y-0 left-0 z-50 w-[264px] overflow-y-auto border-r border-ink-200 bg-white transition-transform duration-200 lg:static lg:translate-x-0",
          mobileOpen ? "translate-x-0 shadow-2xl" : "-translate-x-full"
        )}
      >
        <div className="sticky top-0 z-10 flex h-16 items-center gap-2.5 border-b border-ink-100 bg-white/95 px-5 backdrop-blur">
          <span className="grid size-9 place-items-center rounded-xl bg-brand-600 text-white shadow-sm">
            <Smartphone className="size-[18px]" />
          </span>
          <div className="min-w-0">
            <p className="truncate text-[14.5px] font-bold tracking-[-0.02em] text-ink-950">
              MobiStock
            </p>
            <p className="truncate text-[11px] font-medium text-ink-400">{shopName}</p>
          </div>
          <button
            type="button"
            onClick={() => setMobileOpen(false)}
            className="ml-auto grid size-8 place-items-center rounded-lg text-ink-500 hover:bg-ink-100 lg:hidden"
            aria-label="Close menu"
          >
            <X className="size-4" />
          </button>
        </div>

        <div className="py-5">
          <SidebarNav role={user.role} />
        </div>
      </aside>

      {mobileOpen && (
        <div
          className="fixed inset-0 z-40 bg-ink-950/40 backdrop-blur-[2px] lg:hidden"
          onClick={() => setMobileOpen(false)}
          aria-hidden
        />
      )}

      {/* ------------------------------- content ------------------------------ */}
      <div className="flex min-w-0 flex-col">
        <header className="sticky top-0 z-30 flex h-16 items-center gap-3 border-b border-ink-200 bg-white/85 px-4 backdrop-blur sm:px-6">
          <button
            type="button"
            onClick={() => setMobileOpen(true)}
            className="grid size-9 place-items-center rounded-lg text-ink-600 hover:bg-ink-100 lg:hidden"
            aria-label="Open menu"
          >
            <Menu className="size-5" />
          </button>

          <div className="hidden items-center gap-2 sm:flex">
            <span className="rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/15">
              ● Live
            </span>
            <span className="text-[12.5px] text-ink-400">
              {new Intl.DateTimeFormat("en-IN", {
                weekday: "short",
                day: "numeric",
                month: "short",
                year: "numeric",
              }).format(new Date())}
            </span>
          </div>

          <div className="ml-auto flex items-center gap-1.5">
            <Link
              href="/inventory/low-stock"
              className="relative grid size-9 place-items-center rounded-lg text-ink-600 hover:bg-ink-100"
              aria-label="Low stock alerts"
            >
              <Bell className="size-[18px]" />
              {alertCount > 0 && (
                <span className="absolute right-1 top-1 grid min-w-[16px] place-items-center rounded-full bg-red-600 px-1 text-[9.5px] font-bold leading-4 text-white">
                  {alertCount > 99 ? "99+" : alertCount}
                </span>
              )}
            </Link>

            <div className="relative">
              <button
                type="button"
                onClick={() => setMenuOpen((v) => !v)}
                className="flex items-center gap-2 rounded-xl py-1.5 pl-1.5 pr-2 transition hover:bg-ink-100"
              >
                <span className="grid size-8 place-items-center rounded-lg bg-gradient-to-br from-brand-500 to-brand-700 text-[12px] font-bold text-white">
                  {initials(user.name)}
                </span>
                <span className="hidden text-left sm:block">
                  <span className="block text-[13px] font-semibold leading-tight text-ink-900">
                    {user.name}
                  </span>
                  <span className="block text-[11px] leading-tight text-ink-400">{roleLabel}</span>
                </span>
                <ChevronDown className="size-3.5 text-ink-400" />
              </button>

              {menuOpen && (
                <>
                  <div
                    className="fixed inset-0 z-10"
                    onClick={() => setMenuOpen(false)}
                    aria-hidden
                  />
                  <div className="absolute right-0 z-20 mt-1.5 w-60 overflow-hidden rounded-2xl border border-ink-200 bg-white shadow-[var(--shadow-pop)]">
                    <div className="border-b border-ink-100 px-4 py-3">
                      <p className="text-[13px] font-semibold text-ink-900">{user.name}</p>
                      <p className="truncate text-[12px] text-ink-500">{user.email}</p>
                      <span className="badge-blue mt-2">{roleLabel}</span>
                    </div>
                    <div className="p-1.5">
                      <Link
                        href="/profile"
                        className="flex items-center gap-2 rounded-lg px-3 py-2 text-[13px] text-ink-700 hover:bg-ink-100"
                      >
                        My profile
                      </Link>
                      <form action={logout}>
                        <button
                          type="submit"
                          className="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-[13px] font-medium text-red-600 hover:bg-red-50"
                        >
                          <LogOut className="size-4" /> Sign out
                        </button>
                      </form>
                    </div>
                  </div>
                </>
              )}
            </div>
          </div>
        </header>

        <main className="mx-auto w-full max-w-[1400px] flex-1 px-4 py-6 sm:px-6 lg:py-8">
          {children}
        </main>

        <footer className="border-t border-ink-200 px-6 py-4 text-[12px] text-ink-400">
          MobiStock v2.0 · Modern mobile store ERP · {shopName}
        </footer>
      </div>
    </div>
  );
}
