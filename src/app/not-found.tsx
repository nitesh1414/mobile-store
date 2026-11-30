import Link from "next/link";
import { Smartphone, Home } from "lucide-react";

export default function NotFound() {
  return (
    <div className="grid min-h-screen place-items-center bg-ink-50 px-4">
      <div className="card w-full max-w-md p-8 text-center">
        <span className="mx-auto mb-4 grid size-14 place-items-center rounded-2xl bg-brand-50 text-brand-600">
          <Smartphone className="size-7" />
        </span>
        <p className="text-[44px] font-bold leading-none tracking-tight text-ink-950">404</p>
        <h1 className="mt-2 text-lg font-semibold text-ink-900">Page not found</h1>
        <p className="mt-1 text-[13px] text-ink-500">
          That screen doesn&apos;t exist in MobiStock. It may have been moved or removed.
        </p>
        <Link href="/dashboard" className="btn-primary mt-5 w-full">
          <Home className="size-4" /> Back to dashboard
        </Link>
      </div>
    </div>
  );
}
