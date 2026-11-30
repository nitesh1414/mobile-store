import Link from "next/link";
import { ChevronLeft } from "lucide-react";
import { requireRole } from "@/lib/auth";
import { listBrands, listCategories } from "@/lib/data/inventory";
import { PageHeader } from "@/components/ui";
import { ProductForm } from "@/components/products/product-form";
import { createProduct } from "@/lib/actions/products";

export const metadata = { title: "Add product" };
export const dynamic = "force-dynamic";

export default async function NewProductPage() {
  await requireRole("ADMIN", "MANAGER");
  const [brands, categories] = await Promise.all([listBrands(), listCategories()]);

  return (
    <div>
      <Link
        href="/products"
        className="mb-4 inline-flex items-center gap-1 text-[13px] font-medium text-ink-500 hover:text-ink-900"
      >
        <ChevronLeft className="size-4" /> Products
      </Link>
      <PageHeader
        eyebrow="Inventory"
        title="Add product"
        description="Create a handset or accessory with pricing, tax and stock thresholds."
      />
      <ProductForm action={createProduct} brands={brands} categories={categories} />
    </div>
  );
}
