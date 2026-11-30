"use server";

import { redirect } from "next/navigation";
import { createSession, destroySession, verifyCredentials } from "@/lib/auth";
import { getDb } from "@/lib/db";

export type LoginState = { error?: string };

export async function loginAction(
  _prev: LoginState,
  formData: FormData
): Promise<LoginState> {
  const email = String(formData.get("email") ?? "").trim();
  const password = String(formData.get("password") ?? "");

  if (!email || !password) {
    return { error: "Email and password are required." };
  }

  const user = await verifyCredentials(email, password);
  if (!user) {
    return { error: "Invalid email or password. Please try again." };
  }

  await createSession(user);

  const db = await getDb();
  await db.query(
    `INSERT INTO activity_log (user_id, user_name, action, entity_type, detail)
     VALUES ($1,$2,'LOGIN','SYSTEM','Signed in')`,
    [user.id, user.name]
  );

  redirect("/dashboard");
}

export async function logoutAction(): Promise<void> {
  await destroySession();
  redirect("/login");
}
