import { ChevronLeft, ChevronRight } from "lucide-react";
import { cn } from "@/lib/utils";

export function Pagination({
  page,
  totalPages,
  total,
  basePath,
  params,
}: {
  page: number;
  totalPages: number;
  total: number;
  basePath: string;
  params?: Record<string, string | undefined>;
}) {
  if (totalPages <= 1) {
    return (
      <div className="flex items-center justify-between px-5 py-3 text-[12.5px] text-ink-500">
        <span>{total} record{total === 1 ? "" : "s"}</span>
      </div>
    );
  }

  const build = (p: number) => {
    const qs = new URLSearchParams();
    Object.entries(params ?? {}).forEach(([k, v]) => {
      if (v) qs.set(k, v);
    });
    if (p > 1) qs.set("page", String(p));
    const s = qs.toString();
    return s ? `${basePath}?${s}` : basePath;
  };

  const pages: Array<number | "…"> = [];
  const push = (p: number | "…") => {
    if (pages[pages.length - 1] !== p) pages.push(p);
  };
  for (let p = 1; p <= totalPages; p++) {
    if (p === 1 || p === totalPages || Math.abs(p - page) <= 1) push(p);
    else push("…");
  }

  return (
    <div className="flex flex-wrap items-center justify-between gap-3 border-t border-ink-100 px-5 py-3">
      <span className="text-[12.5px] text-ink-500">
        Page <b className="text-ink-800">{page}</b> of {totalPages} · {total} records
      </span>
      <nav className="flex items-center gap-1">
        <a
          href={build(Math.max(1, page - 1))}
          aria-disabled={page === 1}
          className={cn(
            "btn-secondary btn-sm",
            page === 1 && "pointer-events-none opacity-40"
          )}
        >
          <ChevronLeft className="size-3.5" /> Prev
        </a>
        {pages.map((p, i) =>
          p === "…" ? (
            <span key={`e${i}`} className="px-1.5 text-ink-400">
              …
            </span>
          ) : (
            <a
              key={p}
              href={build(p)}
              className={cn(
                "grid size-8 place-items-center rounded-lg text-[13px] font-semibold transition",
                p === page
                  ? "bg-brand-600 text-white"
                  : "text-ink-600 hover:bg-ink-100"
              )}
            >
              {p}
            </a>
          )
        )}
        <a
          href={build(Math.min(totalPages, page + 1))}
          aria-disabled={page === totalPages}
          className={cn(
            "btn-secondary btn-sm",
            page === totalPages && "pointer-events-none opacity-40"
          )}
        >
          Next <ChevronRight className="size-3.5" />
        </a>
      </nav>
    </div>
  );
}
