import Link from "next/link";
import { ChevronLeft } from "lucide-react";
import { requireRole } from "@/lib/auth";
import { productOptions } from "@/lib/data/inventory";
import { supplierOptions } from "@/lib/data/purchases";
import { PageHeader } from "@/components/ui";
import { PurchaseForm } from "@/components/purchases/purchase-form";

export const metadata = { title: "New purchase" };
export const dynamic = "force-dynamic";

export default async function NewPurchasePage() {
  await requireRole("ADMIN", "MANAGER");
  const [products, suppliers] = await Promise.all([productOptions(), supplierOptions()]);

  return (
    <div>
      <Link
        href="/purchases"
        className="mb-4 inline-flex items-center gap-1 text-[13px] font-medium text-ink-500 hover:text-ink-900"
      >
        <ChevronLeft className="size-4" /> Purchases
      </Link>
      <PageHeader
        eyebrow="Procurement"
        title="Record purchase"
        description="Book supplier invoice, capture IMEIs for handsets and update stock instantly."
      />
      <PurchaseForm products={products} suppliers={suppliers} />
    </div>
  );
}
