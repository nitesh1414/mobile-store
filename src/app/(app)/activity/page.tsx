import Link from "next/link";
import { Activity, Search } from "lucide-react";
import { requireRole } from "@/lib/auth";
import { getDb } from "@/lib/db";
import { PageHeader, Card, CardHeader, Badge, EmptyState } from "@/components/ui";
import { Pagination } from "@/components/pagination";
import { formatDateTime, titleCase, cn } from "@/lib/utils";

export const metadata = { title: "Audit log" };
export const dynamic = "force-dynamic";

const TONES: Record<string, "green" | "amber" | "red" | "blue" | "gray"> = {
  CREATE: "green",
  UPDATE: "amber",
  DELETE: "red",
  LOGIN: "gray",
  LOGOUT: "gray",
};

export default async function ActivityPage({
  searchParams,
}: {
  searchParams: Promise<Record<string, string | undefined>>;
}) {
  await requireRole("ADMIN");
  const sp = await searchParams;
  const page = Math.max(1, Number(sp.page ?? 1));
  const perPage = 30;
  const db = await getDb();

  const args: unknown[] = [];
  let where = "1=1";
  if (sp.q) {
    args.push(`%${sp.q}%`);
    where = `(user_name ILIKE $1 OR detail ILIKE $1 OR entity_type ILIKE $1 OR action ILIKE $1)`;
  }

  const count = await db.query<{ count: string }>(
    `SELECT COUNT(*)::text AS count FROM activity_log WHERE ${where}`,
    args
  );
  const total = Number(count.rows[0]?.count ?? 0);

  const rows = await db.query<Record<string, unknown>>(
    `SELECT id, user_name, action, entity_type, entity_id, detail, created_at::text
       FROM activity_log WHERE ${where}
      ORDER BY created_at DESC LIMIT ${perPage} OFFSET ${(page - 1) * perPage}`,
    args
  );

  return (
    <div>
      <PageHeader
        eyebrow="Administration"
        title="Audit log"
        description="Immutable trail of every write action — who did what, and when."
      />

      <Card>
        <div className="flex flex-wrap items-center justify-between gap-3 border-b border-ink-100 px-5 py-3.5">
          <span className="text-[12.5px] text-ink-500">
            <b className="text-ink-900">{total}</b> recorded events
          </span>
          <form action="/activity" className="relative">
            <Search className="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-ink-400" />
            <input
              type="search"
              name="q"
              defaultValue={sp.q}
              placeholder="User, action or detail…"
              className="field h-9 min-w-[240px] pl-9 text-[13px]"
            />
          </form>
        </div>

        {rows.rows.length === 0 ? (
          <EmptyState title="No activity recorded" icon={<Activity />} />
        ) : (
          <>
            <ul className="divide-y divide-ink-100">
              {rows.rows.map((r) => (
                <li key={String(r.id)} className="flex items-start gap-3 px-5 py-3">
                  <span
                    className={cn(
                      "mt-0.5 grid size-8 shrink-0 place-items-center rounded-lg",
                      r.action === "CREATE"
                        ? "bg-emerald-50 text-emerald-600"
                        : r.action === "DELETE"
                          ? "bg-red-50 text-red-600"
                          : r.action === "UPDATE"
                            ? "bg-amber-50 text-amber-600"
                            : "bg-ink-100 text-ink-500"
                    )}
                  >
                    <Activity className="size-4" />
                  </span>
                  <div className="min-w-0 flex-1">
                    <p className="text-[13px] leading-snug text-ink-800">
                      <b className="font-semibold text-ink-950">{String(r.user_name ?? "System")}</b>{" "}
                      {String(r.detail ?? r.action)}
                    </p>
                    <p className="mt-0.5 flex flex-wrap items-center gap-2 text-[11px] text-ink-400">
                      <Badge tone={TONES[String(r.action)] ?? "gray"}>{titleCase(String(r.action))}</Badge>
                      {r.entity_type != null && <span>{titleCase(String(r.entity_type))}</span>}
                      {r.entity_id != null && <span>#{String(r.entity_id)}</span>}
                    </p>
                  </div>
                  <span className="shrink-0 whitespace-nowrap text-[11.5px] text-ink-400">
                    {formatDateTime(r.created_at as string)}
                  </span>
                </li>
              ))}
            </ul>
            <Pagination
              page={page}
              totalPages={Math.max(1, Math.ceil(total / perPage))}
              total={total}
              basePath="/activity"
              params={{ q: sp.q }}
            />
          </>
        )}
      </Card>
    </div>
  );
}
