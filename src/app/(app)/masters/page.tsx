import { requireRole } from "@/lib/auth";
import { listBrands, listCategories } from "@/lib/data/inventory";
import { getDb } from "@/lib/db";
import { PageHeader, Card, CardHeader, Badge } from "@/components/ui";
import { MasterManager } from "@/components/masters/master-manager";

export const metadata = { title: "Master data" };
export const dynamic = "force-dynamic";

export default async function MastersPage() {
  await requireRole("ADMIN");
  const db = await getDb();
  const [brands, categories, finance] = await Promise.all([
    listBrands(),
    listCategories(),
    db.query<{ id: number; name: string; status: string }>(
      `SELECT id, name, status FROM finance_companies ORDER BY name`
    ),
  ]);

  return (
    <div>
      <PageHeader
        eyebrow="Administration"
        title="Master data"
        description="Brands, accessory categories, GST slabs and finance partners that power the catalogue."
      />

      <div className="grid grid-cols-1 gap-4 xl:grid-cols-2">
        <Card>
          <CardHeader
            title="Brands"
            subtitle={`${brands.length} brands across handsets and accessories`}
          />
          <MasterManager kind="brand" rows={brands} />
        </Card>

        <Card>
          <CardHeader
            title="Categories"
            subtitle={`${categories.length} product categories with HSN & GST`}
          />
          <MasterManager kind="category" rows={categories} />
        </Card>
      </div>

      <Card className="mt-4">
        <CardHeader title="Finance companies" subtitle="EMI partners available at the POS" />
        <div className="grid grid-cols-1 gap-2 p-4 sm:grid-cols-3">
          {finance.rows.map((f) => (
            <div key={f.id} className="flex items-center justify-between rounded-xl border border-ink-200 px-4 py-3">
              <span className="text-[13px] font-medium text-ink-800">{f.name}</span>
              <Badge tone={f.status === "ACTIVE" ? "green" : "gray"}>{f.status}</Badge>
            </div>
          ))}
        </div>
      </Card>
    </div>
  );
}
