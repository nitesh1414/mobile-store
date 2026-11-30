import { PGlite } from "@electric-sql/pglite";
import path from "node:path";
import fs from "node:fs";
import { SCHEMA_SQL, DEFAULT_SETTINGS } from "./schema";
import { seedDatabase } from "./seed";

/**
 * PGlite (embedded Postgres compiled to WASM) keeps the project runnable with
 * zero external services — `npm run dev` and you have a real Postgres engine.
 *
 * To point MobiStock at a hosted Postgres instead, swap the two functions
 * below for a `pg` Pool; the rest of the data layer is plain SQL.
 */

type GlobalWithDb = typeof globalThis & {
  __mobistock_db?: PGlite;
  __mobistock_ready?: Promise<PGlite>;
};

const g = globalThis as GlobalWithDb;

function createDb(): PGlite {
  const dataDir = process.env.PGLITE_DATA_DIR ?? path.join(process.cwd(), ".data", "pg");
  fs.mkdirSync(path.dirname(dataDir), { recursive: true });
  return new PGlite(dataDir);
}

async function bootstrap(): Promise<PGlite> {
  const db = g.__mobistock_db ?? createDb();
  g.__mobistock_db = db;

  await db.exec(SCHEMA_SQL);

  for (const [key, value] of Object.entries(DEFAULT_SETTINGS)) {
    await db.query(
      `INSERT INTO settings (key, value) VALUES ($1, $2) ON CONFLICT (key) DO NOTHING`,
      [key, value]
    );
  }

  const seeded = await db.query<{ value: string }>(
    `SELECT value FROM _meta WHERE key = 'seed_version'`
  );
  if (seeded.rows.length === 0) {
    await seedDatabase(db);
    await db.query(
      `INSERT INTO _meta (key, value) VALUES ('seed_version', '1')
       ON CONFLICT (key) DO UPDATE SET value = '1'`
    );
  }

  return db;
}

/** Returns the singleton database, initialising schema + demo data once. */
export function getDb(): Promise<PGlite> {
  if (!g.__mobistock_ready) {
    g.__mobistock_ready = bootstrap().catch((error) => {
      g.__mobistock_ready = undefined;
      throw error;
    });
  }
  return g.__mobistock_ready;
}
