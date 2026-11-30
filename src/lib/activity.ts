import "server-only";
import { getDb } from "@/lib/db";
import type { SessionUser } from "@/lib/auth";

export async function logActivity(
  user: SessionUser | { id: number; name: string },
  action: string,
  entityType: string,
  entityId: number | null,
  detail: string
): Promise<void> {
  try {
    const db = await getDb();
    await db.query(
      `INSERT INTO activity_log (user_id, user_name, action, entity_type, entity_id, detail)
       VALUES ($1,$2,$3,$4,$5,$6)`,
      [user.id, user.name, action, entityType, entityId, detail]
    );
  } catch {
    /* audit trail must never break a business transaction */
  }
}

/** Generate the next document number for a prefix, atomically. */
export async function nextDocumentNumber(docType: string): Promise<string> {
  const db = await getDb();
  const res = await db.query<{ prefix: string; next_number: number }>(
    `UPDATE document_sequences SET next_number = next_number + 1
      WHERE doc_type = $1
      RETURNING prefix, next_number`,
    [docType]
  );
  const row = res.rows[0];
  if (!row) throw new Error(`Unknown document type: ${docType}`);
  return `${row.prefix}-${String(row.next_number).padStart(4, "0")}`;
}
