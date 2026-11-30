import { requireUser } from "@/lib/auth";
import { AppShell } from "@/components/shell/app-shell";
import { logoutAction } from "@/app/(auth)/login/actions";
import { getSettings, lowStockAlertCount } from "@/lib/data/dashboard";

export default async function AppLayout({ children }: { children: React.ReactNode }) {
  const user = await requireUser();
  const [settings, alerts] = await Promise.all([getSettings(), lowStockAlertCount()]);

  return (
    <AppShell
      user={user}
      shopName={settings.shop_name ?? "Mobile Store"}
      alertCount={alerts}
      logout={logoutAction}
    >
      {children}
    </AppShell>
  );
}
