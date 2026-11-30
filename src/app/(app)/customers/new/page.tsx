import Link from "next/link";
import { ChevronLeft } from "lucide-react";
import { requireUser } from "@/lib/auth";
import { PageHeader } from "@/components/ui";
import { CustomerForm } from "@/components/parties/customer-form";
import { saveCustomer } from "@/lib/actions/parties";

export const metadata = { title: "Add customer" };
export const dynamic = "force-dynamic";

export default async function NewCustomerPage() {
  await requireUser();
  const action = saveCustomer.bind(null, null);
  return (
    <div>
      <Link
        href="/customers"
        className="mb-4 inline-flex items-center gap-1 text-[13px] font-medium text-ink-500 hover:text-ink-900"
      >
        <ChevronLeft className="size-4" /> Customers
      </Link>
      <PageHeader eyebrow="Relationships" title="Add customer" description="Create a customer record for billing, dues and loyalty." />
      <CustomerForm action={action} submitLabel="Save customer" />
    </div>
  );
}
