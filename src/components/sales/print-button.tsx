"use client";

import { Printer } from "lucide-react";

export function PrintButton() {
  return (
    <button type="button" onClick={() => window.print()} className="btn-secondary btn-sm">
      <Printer className="size-3.5" /> Print invoice
    </button>
  );
}
