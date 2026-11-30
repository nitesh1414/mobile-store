import { NextResponse } from "next/server";
import { getDb } from "@/lib/db";

export const dynamic = "force-dynamic";

export async function GET() {
  try {
    const db = await getDb();
    const res = await db.query<{ count: number }>(`SELECT COUNT(*)::int AS count FROM products`);
    return NextResponse.json({
      status: "ok",
      database: "pglite",
      products: res.rows[0]?.count ?? 0,
      time: new Date().toISOString(),
    });
  } catch (error) {
    return NextResponse.json(
      { status: "error", message: error instanceof Error ? error.message : "unknown" },
      { status: 500 }
    );
  }
}
