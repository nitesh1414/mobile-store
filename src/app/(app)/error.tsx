"use client";

import { useEffect } from "react";
import { AlertTriangle, RotateCcw } from "lucide-react";

export default function AppError({
  error,
  reset,
}: {
  error: Error & { digest?: string };
  reset: () => void;
}) {
  useEffect(() => {
    console.error(error);
  }, [error]);

  return (
    <div className="grid min-h-[60vh] place-items-center">
      <div className="card w-full max-w-md p-8 text-center">
        <span className="mx-auto mb-4 grid size-14 place-items-center rounded-2xl bg-red-50 text-red-600">
          <AlertTriangle className="size-7" />
        </span>
        <h2 className="text-lg font-semibold text-ink-950">Something went wrong</h2>
        <p className="mt-1 text-[13px] text-ink-500">
          The page could not be loaded. Your data is safe — please retry.
        </p>
        {error.digest && (
          <p className="mt-2 font-mono text-[11px] text-ink-400">ref: {error.digest}</p>
        )}
        <button type="button" onClick={reset} className="btn-primary mt-5 w-full">
          <RotateCcw className="size-4" /> Try again
        </button>
      </div>
    </div>
  );
}
