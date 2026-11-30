import { requireUser } from "@/lib/auth";
import { getDb } from "@/lib/db";
import { PageHeader, Card, CardHeader, Badge, StatCard } from "@/components/ui";
import { PasswordForm } from "@/components/settings/password-form";
import { money, formatDate, formatDateTime, initials, titleCase } from "@/lib/utils";
import { ShieldCheck, ShoppingCart, CalendarDays } from "lucide-react";

export const metadata = { title: "My profile" };
export const dynamic = "force-dynamic";

export default async function ProfilePage() {
  const user = await requireUser();
  const db = await getDb();

  const row = await db.query<Record<string, unknown>>(
    `SELECT name, email, role, phone, address, salary::text, status,
            to_char(joining_date,'YYYY-MM-DD') AS joining_date, last_login_at::text, created_at::text
       FROM users WHERE id = $1`,
    [user.id]
  );
  const me = row.rows[0];

  const stats = await db.query<Record<string, unknown>>(
    `SELECT COUNT(*)::int AS count, COALESCE(SUM(total),0)::text AS total
       FROM sales WHERE salesman_id = $1 AND status='COMPLETED'`,
    [user.id]
  );

  return (
    <div>
      <PageHeader
        eyebrow="Account"
        title="My profile"
        description="Your login details, role and counter performance."
      />

      <div className="mb-4 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <StatCard label="Invoices billed" value={String(stats.rows[0]?.count ?? 0)} icon={<ShoppingCart />} tone="brand" />
        <StatCard label="Sales value" value={money(stats.rows[0]?.total as string)} tone="green" />
        <StatCard label="Last login" value={formatDateTime(me?.last_login_at as string)} icon={<CalendarDays />} tone="slate" />
      </div>

      <div className="grid grid-cols-1 gap-4 lg:grid-cols-[1.2fr_1fr]">
        <Card>
          <CardHeader title="Account details" />
          <div className="p-5">
            <div className="mb-5 flex items-center gap-4">
              <span className="grid size-16 place-items-center rounded-2xl bg-gradient-to-br from-brand-500 to-brand-700 text-xl font-bold text-white">
                {initials(String(me?.name ?? user.name))}
              </span>
              <div>
                <p className="text-lg font-semibold text-ink-950">{String(me?.name ?? user.name)}</p>
                <p className="text-[13px] text-ink-500">{String(me?.email ?? user.email)}</p>
                <div className="mt-1 flex gap-1.5">
                  <Badge tone="blue">
                    <ShieldCheck className="size-3" /> {titleCase(String(me?.role ?? user.role))}
                  </Badge>
                  <Badge tone={me?.status === "ACTIVE" ? "green" : "gray"}>{String(me?.status ?? "ACTIVE")}</Badge>
                </div>
              </div>
            </div>

            <dl className="grid grid-cols-1 gap-px overflow-hidden rounded-xl border border-ink-100 bg-ink-100 sm:grid-cols-2">
              {[
                { label: "Phone", value: (me?.phone as string) || "—" },
                { label: "Address", value: (me?.address as string) || "—" },
                { label: "Joining date", value: formatDate(me?.joining_date as string) },
                { label: "Monthly salary", value: money(me?.salary as string) },
              ].map((d) => (
                <div key={d.label} className="bg-white p-4">
                  <dt className="text-[11px] font-semibold uppercase tracking-wide text-ink-400">{d.label}</dt>
                  <dd className="mt-0.5 text-[13px] font-medium text-ink-800">{d.value}</dd>
                </div>
              ))}
            </dl>
          </div>
        </Card>

        <Card>
          <CardHeader title="Change password" subtitle="Use a strong, unique password" />
          <div className="p-5">
            <PasswordForm />
          </div>
        </Card>
      </div>
    </div>
  );
}
