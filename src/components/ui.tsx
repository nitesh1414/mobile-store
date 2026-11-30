import { cn } from "@/lib/utils";
import type { ReactNode, HTMLAttributes } from "react";
import { Search, Inbox, AlertTriangle } from "lucide-react";

/* ------------------------------------------------------------------ */
/* Page header                                                         */
/* ------------------------------------------------------------------ */
export function PageHeader({
  title,
  description,
  children,
  eyebrow,
}: {
  title: string;
  description?: string;
  children?: ReactNode;
  eyebrow?: string;
}) {
  return (
    <div className="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
      <div className="min-w-0">
        {eyebrow && (
          <p className="mb-1 text-[11.5px] font-semibold uppercase tracking-[0.14em] text-brand-600">
            {eyebrow}
          </p>
        )}
        <h1 className="text-[26px] font-semibold leading-tight tracking-[-0.02em] text-ink-950">
          {title}
        </h1>
        {description && <p className="mt-1.5 max-w-2xl text-sm text-ink-500">{description}</p>}
      </div>
      {children && <div className="flex shrink-0 flex-wrap items-center gap-2">{children}</div>}
    </div>
  );
}

/* ------------------------------------------------------------------ */
/* Cards                                                               */
/* ------------------------------------------------------------------ */
export function Card({ className, ...props }: HTMLAttributes<HTMLDivElement>) {
  return <div className={cn("card", className)} {...props} />;
}

export function CardHeader({
  title,
  subtitle,
  action,
  className,
}: {
  title: ReactNode;
  subtitle?: string;
  action?: ReactNode;
  className?: string;
}) {
  return (
    <div className={cn("card-header", className)}>
      <div>
        <h3 className="card-title">{title}</h3>
        {subtitle && <p className="mt-0.5 text-[13px] text-ink-500">{subtitle}</p>}
      </div>
      {action}
    </div>
  );
}

/* ------------------------------------------------------------------ */
/* Stat card                                                           */
/* ------------------------------------------------------------------ */
export function StatCard({
  label,
  value,
  hint,
  icon,
  tone = "brand",
  trend,
  href,
}: {
  label: string;
  value: ReactNode;
  hint?: ReactNode;
  icon?: ReactNode;
  tone?: "brand" | "green" | "amber" | "red" | "violet" | "slate";
  trend?: { value: string; positive: boolean };
  href?: string;
}) {
  const tones: Record<string, string> = {
    brand: "bg-brand-50 text-brand-600 ring-brand-500/10",
    green: "bg-emerald-50 text-emerald-600 ring-emerald-500/10",
    amber: "bg-amber-50 text-amber-600 ring-amber-500/10",
    red: "bg-red-50 text-red-600 ring-red-500/10",
    violet: "bg-violet-50 text-violet-600 ring-violet-500/10",
    slate: "bg-ink-100 text-ink-600 ring-ink-500/10",
  };

  const inner = (
    <div className="stat-card group transition hover:shadow-[var(--shadow-pop)]">
      <div className="flex items-start justify-between gap-3">
        <div className="min-w-0">
          <p className="text-[12.5px] font-medium uppercase tracking-[0.05em] text-ink-500">{label}</p>
          <p className="mt-2 text-[26px] font-semibold leading-none tracking-[-0.02em] text-ink-950">
            {value}
          </p>
          {hint && <p className="mt-2 text-[12.5px] text-ink-500">{hint}</p>}
        </div>
        {icon && (
          <span
            className={cn(
              "grid size-10 shrink-0 place-items-center rounded-xl ring-1 [&>svg]:size-5",
              tones[tone]
            )}
          >
            {icon}
          </span>
        )}
      </div>
      {trend && (
        <p
          className={cn(
            "mt-3 inline-flex items-center gap-1 text-[12px] font-semibold",
            trend.positive ? "text-emerald-600" : "text-red-600"
          )}
        >
          {trend.positive ? "▲" : "▼"} {trend.value}
        </p>
      )}
    </div>
  );

  return href ? (
    <a href={href} className="block">
      {inner}
    </a>
  ) : (
    inner
  );
}

/* ------------------------------------------------------------------ */
/* Badges                                                              */
/* ------------------------------------------------------------------ */
export function Badge({
  children,
  tone = "gray",
  className,
}: {
  children: ReactNode;
  tone?: "green" | "red" | "amber" | "blue" | "gray" | "violet";
  className?: string;
}) {
  const map = {
    green: "badge-green",
    red: "badge-red",
    amber: "badge-amber",
    blue: "badge-blue",
    gray: "badge-gray",
    violet: "badge bg-violet-50 text-violet-700 ring-violet-600/15",
  } as const;
  return <span className={cn(map[tone], className)}>{children}</span>;
}

/* ------------------------------------------------------------------ */
/* Empty state                                                         */
/* ------------------------------------------------------------------ */
export function EmptyState({
  title,
  description,
  icon,
  action,
}: {
  title: string;
  description?: string;
  icon?: ReactNode;
  action?: ReactNode;
}) {
  return (
    <div className="flex flex-col items-center justify-center px-6 py-14 text-center">
      <div className="mb-3 grid size-12 place-items-center rounded-2xl bg-ink-100 text-ink-400 [&>svg]:size-6">
        {icon ?? <Inbox />}
      </div>
      <p className="text-sm font-semibold text-ink-800">{title}</p>
      {description && <p className="mt-1 max-w-sm text-[13px] text-ink-500">{description}</p>}
      {action && <div className="mt-4">{action}</div>}
    </div>
  );
}

/* ------------------------------------------------------------------ */
/* Alert                                                               */
/* ------------------------------------------------------------------ */
export function Alert({
  children,
  tone = "info",
  className,
}: {
  children: ReactNode;
  tone?: "info" | "success" | "warning" | "error";
  className?: string;
}) {
  const map = {
    info: "border-brand-200 bg-brand-50 text-brand-800",
    success: "border-emerald-200 bg-emerald-50 text-emerald-800",
    warning: "border-amber-200 bg-amber-50 text-amber-900",
    error: "border-red-200 bg-red-50 text-red-800",
  } as const;
  return (
    <div className={cn("flex items-start gap-2.5 rounded-xl border px-4 py-3 text-[13px]", map[tone], className)}>
      {tone === "error" || tone === "warning" ? (
        <AlertTriangle className="mt-0.5 size-4 shrink-0" />
      ) : null}
      <div className="min-w-0">{children}</div>
    </div>
  );
}

/* ------------------------------------------------------------------ */
/* Search box (plain form friendly)                                    */
/* ------------------------------------------------------------------ */
export function SearchBox({
  name = "q",
  defaultValue,
  placeholder = "Search…",
  action,
  hidden,
}: {
  name?: string;
  defaultValue?: string;
  placeholder?: string;
  action?: string;
  hidden?: Record<string, string>;
}) {
  return (
    <form action={action} className="relative">
      {Object.entries(hidden ?? {}).map(([k, v]) => (
        <input key={k} type="hidden" name={k} value={v} />
      ))}
      <Search className="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-ink-400" />
      <input
        type="search"
        name={name}
        defaultValue={defaultValue}
        placeholder={placeholder}
        className="field h-10 w-full min-w-[210px] pl-9"
      />
    </form>
  );
}
