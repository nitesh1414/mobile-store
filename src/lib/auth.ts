import "server-only";
import { cookies } from "next/headers";
import { redirect } from "next/navigation";
import { SignJWT, jwtVerify } from "jose";
import bcrypt from "bcryptjs";
import { getDb } from "@/lib/db";

export type Role = "ADMIN" | "MANAGER" | "CASHIER";

export type SessionUser = {
  id: number;
  name: string;
  email: string;
  role: Role;
};

const COOKIE = "mobistock_session";
const SESSION_HOURS = 12;

function secret(): Uint8Array {
  const value =
    process.env.AUTH_SECRET ??
    "mobistock-dev-secret-change-me-in-production-9f2b7c1d";
  return new TextEncoder().encode(value);
}

export async function createSession(user: SessionUser): Promise<void> {
  const token = await new SignJWT({ ...user })
    .setProtectedHeader({ alg: "HS256" })
    .setIssuedAt()
    .setExpirationTime(`${SESSION_HOURS}h`)
    .sign(secret());

  const store = await cookies();
  store.set(COOKIE, token, {
    httpOnly: true,
    sameSite: "lax",
    secure: process.env.NODE_ENV === "production",
    path: "/",
    maxAge: SESSION_HOURS * 60 * 60,
  });
}

export async function destroySession(): Promise<void> {
  const store = await cookies();
  store.delete(COOKIE);
}

export async function getSession(): Promise<SessionUser | null> {
  const store = await cookies();
  const token = store.get(COOKIE)?.value;
  if (!token) return null;
  try {
    const { payload } = await jwtVerify(token, secret());
    if (typeof payload.id !== "number" || typeof payload.email !== "string") return null;
    return {
      id: payload.id,
      name: String(payload.name ?? "User"),
      email: payload.email,
      role: (payload.role as Role) ?? "CASHIER",
    };
  } catch {
    return null;
  }
}

export async function requireUser(): Promise<SessionUser> {
  const user = await getSession();
  if (!user) redirect("/login");
  return user;
}

export async function requireRole(...roles: Role[]): Promise<SessionUser> {
  const user = await requireUser();
  if (!roles.includes(user.role)) redirect("/dashboard?denied=1");
  return user;
}

export async function verifyCredentials(
  email: string,
  password: string
): Promise<SessionUser | null> {
  const db = await getDb();
  const res = await db.query<{
    id: number;
    name: string;
    email: string;
    password_hash: string;
    role: Role;
    status: string;
  }>(
    `SELECT id, name, email, password_hash, role, status FROM users WHERE lower(email) = lower($1)`,
    [email.trim()]
  );
  const row = res.rows[0];
  if (!row || row.status !== "ACTIVE") return null;

  const ok = await bcrypt.compare(password, row.password_hash);
  if (!ok) return null;

  await db.query(`UPDATE users SET last_login_at = now() WHERE id = $1`, [row.id]);

  return { id: row.id, name: row.name, email: row.email, role: row.role };
}

export const ROLE_RANK: Record<Role, number> = { ADMIN: 3, MANAGER: 2, CASHIER: 1 };

export function can(user: SessionUser | null, minimum: Role): boolean {
  if (!user) return false;
  return ROLE_RANK[user.role] >= ROLE_RANK[minimum];
}
