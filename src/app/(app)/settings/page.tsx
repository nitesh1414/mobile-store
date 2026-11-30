import { requireRole } from "@/lib/auth";
import { getSettings } from "@/lib/data/dashboard";
import { PageHeader, Card, CardHeader } from "@/components/ui";
import { SettingsForm } from "@/components/settings/settings-form";

export const metadata = { title: "Settings" };
export const dynamic = "force-dynamic";

export default async function SettingsPage() {
  await requireRole("ADMIN");
  const settings = await getSettings();

  return (
    <div>
      <PageHeader
        eyebrow="Administration"
        title="Store settings"
        description="Shop identity, GST details and defaults used across invoices, POS and reports."
      />
      <SettingsForm settings={settings} />
    </div>
  );
}
