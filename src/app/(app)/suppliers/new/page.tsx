import Link from "next/link";
import { ChevronLeft } from "lucide-react";
import { requireRole } from "@/lib/auth";
import { PageHeader } from "@/components/ui";
import { SupplierForm } from "@/components/parties/supplier-form";
import { saveSupplier } from "@/lib/actions/parties";

export const metadata = { title: "Add supplier" };
export const dynamic = "force-dynamic";

export default async function NewSupplierPage() {
  await requireRole("ADMIN", "MANAGER");
  const action = saveSupplier.bind(null, null);
  return (
    <div>
      <Link
        href="/suppliers"
        className="mb-4 inline-flex items-center gap-1 text-[13px] font-medium text-ink-500 hover:text-ink-900"
      >
        <ChevronLeft className="size-4" /> Suppliers
      </Link>
      <PageHeader eyebrow="Procurement" title="Add supplier" description="Create a vendor for purchase entry and payables." />
      <SupplierForm action={action} submitLabel="Save supplier" />
    </div>
  );
}
