import { requireRole } from "@/lib/auth";
import { getDb } from "@/lib/db";
import { PageHeader, Card, CardHeader, StatCard, Badge, EmptyState } from "@/components/ui";
import { StaffManager } from "@/components/staff/staff-manager";
import { money, formatDate, initials, cn } from "@/lib/utils";

export const metadata = { title: "Staff & access" };
export const dynamic = "force-dynamic";

export default async function StaffPage() {
  const user = await requireRole("ADMIN");
  const db = await getDb();

  const staff = await db.query<Record<string, unknown>>(
    `SELECT u.id, u.name, u.email, u.role, u.phone, u.salary::text, u.status,
            to_char(u.joining_date,'YYYY-MM-DD') AS joining_date, u.last_login_at::text,
            (SELECT COUNT(*)::int FROM sales s WHERE s.salesman_id = u.id AND s.status='COMPLETED') AS sales_count
       FROM users u ORDER BY
       CASE u.role WHEN 'ADMIN' THEN 1 WHEN 'MANAGER' THEN 2 ELSE 3 END, u.name`
  );

  const rows = staff.rows.map((r) => ({
    id: Number(r.id),
    name: String(r.name),
    email: String(r.email),
    role: String(r.role) as "ADMIN" | "MANAGER" | "CASHIER",
    phone: (r.phone as string) ?? null,
    salary: Number(r.salary),
    status: String(r.status),
    joining_date: (r.joining_date as string) ?? null,
    last_login_at: (r.last_login_at as string) ?? null,
    sales_count: Number(r.sales_count),
  }));

  const payroll = rows.filter((r) => r.status === "ACTIVE").reduce((s, r) => s + r.salary, 0);
  const admins = rows.filter((r) => r.role === "ADMIN").length;

  return (
    <div>
      <PageHeader
        eyebrow="Administration"
        title="Staff & access"
        description="Team members, roles, payroll and login activity."
      />

      <div className="mb-4 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <StatCard label="Team size" value={String(rows.length)} tone="brand" hint={`${admins} administrator${admins === 1 ? "" : "s"}`} />
        <StatCard label="Monthly payroll" value={money(payroll)} tone="green" hint="Active staff" />
        <StatCard label="Active logins" value={String(rows.filter((r) => r.status === "ACTIVE").length)} tone="violet" />
      </div>

      <div className="grid grid-cols-1 gap-4 xl:grid-cols-[1.4fr_1fr]">
        <Card>
          <CardHeader title="Team members" />
          <div className="table-wrap">
            <table className="data-table">
              <thead>
                <tr>
                  <th>Member</th>
                  <th>Role</th>
                  <th className="text-center">Sales</th>
                  <th className="text-right">Salary</th>
                  <th>Joined</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                {rows.map((r) => (
                  <tr key={r.id}>
                    <td>
                      <div className="flex items-center gap-2.5">
                        <span
                          className={cn(
                            "grid size-8 place-items-center rounded-lg text-[11px] font-bold",
                            r.role === "ADMIN"
                              ? "bg-brand-100 text-brand-700"
                              : r.role === "MANAGER"
                                ? "bg-violet-100 text-violet-700"
                                : "bg-ink-100 text-ink-600"
                          )}
                        >
                          {initials(r.name)}
                        </span>
                        <div>
                          <p className="font-semibold text-ink-900">{r.name}</p>
                          <p className="text-[11px] text-ink-400">{r.email}</p>
                        </div>
                      </div>
                    </td>
                    <td>
                      <Badge tone={r.role === "ADMIN" ? "blue" : r.role === "MANAGER" ? "violet" : "gray"}>
                        {r.role}
                      </Badge>
                    </td>
                    <td className="text-center">{r.sales_count}</td>
                    <td className="text-right tabular-nums">{money(r.salary)}</td>
                    <td className="text-[12.5px] text-ink-500">{formatDate(r.joining_date)}</td>
                    <td>
                      <Badge tone={r.status === "ACTIVE" ? "green" : "gray"}>{r.status}</Badge>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        </Card>

        <Card>
          <CardHeader title="Add team member" subtitle="Create a login with a role" />
          <div className="p-5">
            <StaffManager />
          </div>
        </Card>
      </div>

      <Card className="mt-4">
        <CardHeader title="Role permissions" subtitle="What each role can do" />
        <div className="grid grid-cols-1 gap-px bg-ink-100 sm:grid-cols-3">
          {[
            {
              role: "Administrator",
              tone: "text-brand-700 bg-brand-50",
              can: ["Everything", "Staff & roles", "Master data", "Settings", "Delete records", "Reports"],
            },
            {
              role: "Manager",
              tone: "text-violet-700 bg-violet-50",
              can: ["Sales & POS", "Purchases", "Suppliers", "Payments", "Expenses", "Reports", "Products"],
            },
            {
              role: "Cashier",
              tone: "text-ink-700 bg-ink-50",
              can: ["POS billing", "View sales", "Customers", "View products"],
            },
          ].map((r) => (
            <div key={r.role} className="bg-white p-5">
              <p className={cn("mb-3 inline-block rounded-lg px-2 py-1 text-[11.5px] font-bold", r.tone)}>
                {r.role}
              </p>
              <ul className="space-y-1.5 text-[12.5px] text-ink-600">
                {r.can.map((c) => (
                  <li key={c} className="flex items-center gap-1.5">
                    <span className="text-emerald-500">✓</span> {c}
                  </li>
                ))}
              </ul>
            </div>
          ))}
        </div>
      </Card>
    </div>
  );
}
