"use client";

import { useState, useTransition } from "react";
import { useRouter } from "next/navigation";
import { Ban, Loader2 } from "lucide-react";
import { cancelSale } from "@/lib/actions/sales";

export function CancelSaleButton({ saleId, disabled }: { saleId: number; disabled?: boolean }) {
  const [open, setOpen] = useState(false);
  const [reason, setReason] = useState("");
  const [pending, start] = useTransition();
  const router = useRouter();

  if (disabled) return null;

  return (
    <>
      <button type="button" onClick={() => setOpen(true)} className="btn-secondary btn-sm text-red-600">
        <Ban className="size-3.5" /> Cancel sale
      </button>
      {open && (
        <div className="fixed inset-0 z-50 grid place-items-center bg-ink-950/50 p-4 backdrop-blur-sm">
          <div className="w-full max-w-sm rounded-2xl bg-white p-5 shadow-[var(--shadow-pop)]">
            <h3 className="text-[15px] font-semibold text-ink-950">Cancel this sale?</h3>
            <p className="mt-1 text-[12.5px] text-ink-500">
              Units go back to stock and the invoice is marked cancelled. This is recorded in the audit log.
            </p>
            <textarea
              value={reason}
              onChange={(e) => setReason(e.target.value)}
              rows={3}
              placeholder="Reason for cancellation (required)"
              className="field mt-3 resize-none text-[13px]"
            />
            <div className="mt-3 flex justify-end gap-2">
              <button type="button" onClick={() => setOpen(false)} className="btn-secondary btn-sm">
                Keep sale
              </button>
              <button
                type="button"
                disabled={pending || reason.trim().length < 3}
                onClick={() =>
                  start(async () => {
                    await cancelSale(saleId, reason);
                    setOpen(false);
                    router.refresh();
                  })
                }
                className="btn-danger btn-sm"
              >
                {pending ? <Loader2 className="size-3.5 animate-spin" /> : <Ban className="size-3.5" />}
                Confirm cancel
              </button>
            </div>
          </div>
        </div>
      )}
    </>
  );
}
