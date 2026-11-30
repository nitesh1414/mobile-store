"use server";

import { revalidatePath } from "next/cache";
import { getDb } from "@/lib/db";
import { requireRole } from "@/lib/auth";
import { logActivity } from "@/lib/activity";

export type SettingsState = { ok?: boolean; message?: string };

const ALLOWED_KEYS = [
  "shop_name",
  "shop_tagline",
  "shop_address",
  "shop_phone",
  "shop_email",
  "shop_gstin",
  "shop_upi",
  "invoice_footer",
  "currency",
  "low_stock_threshold",
  "default_gst",
  "enable_loyalty",
  "loyalty_percent",
];

export async function updateSettings(
  _prev: SettingsState,
  formData: FormData
): Promise<SettingsState> {
  const user = await requireRole("ADMIN");
  const db = await getDb();

  for (const key of ALLOWED_KEYS) {
    const raw = formData.get(key);
    const value = raw === null ? null : String(raw);
    await db.query(
      `INSERT INTO settings (key, value) VALUES ($1, $2)
       ON CONFLICT (key) DO UPDATE SET value = EXCLUDED.value`,
      [key, value]
    );
  }

  await logActivity(user, "UPDATE", "SETTINGS", null, "Updated store settings");
  revalidatePath("/settings");
  revalidatePath("/dashboard");
  return { ok: true, message: "Store settings saved." };
}

export async function updatePassword(
  _prev: SettingsState,
  formData: FormData
): Promise<SettingsState> {
  const user = await requireRole("ADMIN", "MANAGER", "CASHIER");
  const bcrypt = (await import("bcryptjs")).default;
  const db = await getDb();

  const current = String(formData.get("current") ?? "");
  const next = String(formData.get("next") ?? "");
  const confirm = String(formData.get("confirm") ?? "");

  if (next.length < 6) return { message: "New password must be at least 6 characters." };
  if (next !== confirm) return { message: "Passwords do not match." };

  const row = await db.query<{ password_hash: string }>(
    `SELECT password_hash FROM users WHERE id = $1`,
    [user.id]
  );
  const ok = await bcrypt.compare(current, row.rows[0]?.password_hash ?? "");
  if (!ok) return { message: "Current password is incorrect." };

  const hash = await bcrypt.hash(next, 10);
  await db.query(`UPDATE users SET password_hash = $1 WHERE id = $2`, [hash, user.id]);
  await logActivity(user, "UPDATE", "USER", user.id, "Changed password");

  return { ok: true, message: "Password updated successfully." };
}
