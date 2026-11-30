import Link from "next/link";
import { ChevronLeft } from "lucide-react";
import { requireRole } from "@/lib/auth";
import { partyOptions } from "@/lib/data/parties";
import { PageHeader } from "@/components/ui";
import { PaymentForm } from "@/components/finance/payment-form";

export const metadata = { title: "Record payment" };
export const dynamic = "force-dynamic";

export default async function NewPaymentPage() {
  await requireRole("ADMIN", "MANAGER");
  const options = await partyOptions();
  return (
    <div>
      <Link href="/payments" className="mb-4 inline-flex items-center gap-1 text-[13px] font-medium text-ink-500 hover:text-ink-900">
        <ChevronLeft className="size-4" /> Payments
      </Link>
      <PageHeader eyebrow="Finance" title="Record payment" description="Log a customer receipt or supplier settlement." />
      <PaymentForm customers={options.customers} suppliers={options.suppliers} />
    </div>
  );
}
