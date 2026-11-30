"use client";

import { useState, useTransition } from "react";
import { useRouter } from "next/navigation";
import { Plus, Loader2, X, Pencil } from "lucide-react";
import { saveBrand, saveCategory } from "@/lib/actions/parties";
import { cn } from "@/lib/utils";

type Row = {
  id: number;
  name: string;
  type?: string;
  description: string | null;
  hsn_code?: string | null;
  gst_rate?: number;
  support_phone?: string | null;
  status: string;
  products: number;
};

export function MasterManager({ kind, rows }: { kind: "brand" | "category"; rows: Row[] }) {
  const router = useRouter();
  const [open, setOpen] = useState(false);
  const [editing, setEditing] = useState<Row | null>(null);
  const [error, setError] = useState<string | null>(null);
  const [pending, start] = useTransition();

  function submit(formData: FormData) {
    start(async () => {
      const fn = kind === "brand" ? saveBrand : saveCategory;
      const res = await fn(editing?.id ?? null, formData);
      if (res.ok) {
        setOpen(false);
        setEditing(null);
        setError(null);
        router.refresh();
      } else {
        setError(res.error ?? "Could not save.");
      }
    });
  }

  return (
    <>
      <div className="flex items-center justify-between border-b border-ink-100 px-4 py-2.5">
        <span className="text-[12px] text-ink-500">{rows.length} records</span>
        <button
          type="button"
          onClick={() => {
            setEditing(null);
            setOpen(true);
          }}
          className="btn-primary btn-sm"
        >
          <Plus className="size-3.5" /> Add {kind}
        </button>
      </div>

      <ul className="max-h-[400px] divide-y divide-ink-100 overflow-y-auto">
        {rows.map((r) => (
          <li key={r.id} className="group flex items-center justify-between gap-2 px-4 py-2.5">
            <div className="min-w-0">
              <p className="flex items-center gap-2 text-[13px] font-semibold text-ink-900">
                {r.name}
                {r.type && (
                  <span
                    className={cn(
                      "rounded px-1.5 py-0.5 text-[9.5px] font-bold uppercase",
                      r.type === "MOBILE" ? "bg-brand-50 text-brand-700" : "bg-violet-50 text-violet-700"
                    )}
                  >
                    {r.type === "MOBILE" ? "Handset" : "Accessory"}
                  </span>
                )}
              </p>
              <p className="text-[11px] text-ink-400">
                {r.products} products
                {kind === "category" && r.hsn_code ? ` · HSN ${r.hsn_code} · GST ${r.gst_rate}%` : ""}
              </p>
            </div>
            <div className="flex items-center gap-1">
              <BadgeStatus status={r.status} />
              <button
                type="button"
                onClick={() => {
                  setEditing(r);
                  setOpen(true);
                }}
                className="rounded p-1 text-ink-300 opacity-0 transition hover:bg-ink-100 hover:text-ink-700 group-hover:opacity-100"
              >
                <Pencil className="size-3.5" />
              </button>
            </div>
          </li>
        ))}
        {rows.length === 0 && (
          <li className="px-4 py-8 text-center text-[12.5px] text-ink-500">No {kind}s yet.</li>
        )}
      </ul>

      {open && (
        <div className="fixed inset-0 z-50 grid place-items-center bg-ink-950/50 p-4 backdrop-blur-sm">
          <div className="w-full max-w-md rounded-2xl bg-white p-5 shadow-[var(--shadow-pop)] animate-fade-up">
            <div className="mb-4 flex items-center justify-between">
              <h3 className="text-[15px] font-semibold text-ink-950">
                {editing ? `Edit ${kind}` : `New ${kind}`}
              </h3>
              <button type="button" onClick={() => setOpen(false)} className="rounded-lg p-1.5 text-ink-400 hover:bg-ink-100">
                <X className="size-4" />
              </button>
            </div>

            <form action={submit} className="space-y-3">
              <div>
                <label className="label">Name</label>
                <input name="name" required defaultValue={editing?.name} className="field" />
              </div>

              {kind === "brand" ? (
                <>
                  <div>
                    <label className="label">Brand type</label>
                    <select name="type" defaultValue={editing?.type ?? "MOBILE"} className="field">
                      <option value="MOBILE">Handset brand</option>
                      <option value="ACCESSORY">Accessory brand</option>
                    </select>
                  </div>
                  <div>
                    <label className="label">Support phone</label>
                    <input name="support_phone" defaultValue={editing?.support_phone ?? ""} className="field" />
                  </div>
                  <div>
                    <label className="label">Service centre address</label>
                    <textarea name="support_address" rows={2} className="field resize-none" />
                  </div>
                </>
              ) : (
                <>
                  <div className="grid grid-cols-2 gap-2">
                    <div>
                      <label className="label">HSN code</label>
                      <input name="hsn_code" defaultValue={editing?.hsn_code ?? ""} className="field" />
                    </div>
                    <div>
                      <label className="label">GST rate %</label>
                      <select name="gst_rate" defaultValue={editing?.gst_rate ?? 18} className="field">
                        {[0, 5, 12, 18, 28].map((g) => (
                          <option key={g} value={g}>{g}%</option>
                        ))}
                      </select>
                    </div>
                  </div>
                  <div>
                    <label className="label">Description</label>
                    <textarea name="description" rows={2} defaultValue={editing?.description ?? ""} className="field resize-none" />
                  </div>
                </>
              )}

              <div>
                <label className="label">Status</label>
                <select name="status" defaultValue={editing?.status ?? "ACTIVE"} className="field">
                  <option value="ACTIVE">Active</option>
                  <option value="INACTIVE">Inactive</option>
                </select>
              </div>

              {kind === "brand" && <input type="hidden" name="description" value={editing?.description ?? ""} />}

              {error && (
                <div className="rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-[12px] text-red-700">
                  {error}
                </div>
              )}

              <button type="submit" disabled={pending} className="btn-primary w-full">
                {pending ? <Loader2 className="size-4 animate-spin" /> : <Plus className="size-4" />}
                {editing ? "Save changes" : `Add ${kind}`}
              </button>
            </form>
          </div>
        </div>
      )}
    </>
  );
}

function BadgeStatus({ status }: { status: string }) {
  return (
    <span
      className={cn(
        "rounded-full px-2 py-0.5 text-[10px] font-bold uppercase",
        status === "ACTIVE" ? "bg-emerald-50 text-emerald-700" : "bg-ink-100 text-ink-500"
      )}
    >
      {status}
    </span>
  );
}
