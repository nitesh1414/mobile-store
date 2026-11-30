#!/usr/bin/env node
/**
 * Applies database/schema.sql and database/seed.sql through the running
 * MySQL-protocol server, using PHP's mysqli driver (the same path the
 * application uses).
 *
 *   node tools/php-runtime/seed-runner.mjs [--fresh]
 */
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { loadNodeRuntime } from '@php-wasm/node';
import { PHP } from '@php-wasm/universal';

const HERE = path.dirname(fileURLToPath(import.meta.url));
const ROOT = path.resolve(HERE, '../..');

const splitStatements = (sql) => {
  const out = [];
  let cur = '';
  let quote = null;
  for (let i = 0; i < sql.length; i++) {
    const ch = sql[i];
    if (quote) {
      cur += ch;
      if (ch === quote) {
        if (sql[i + 1] === quote) { cur += sql[++i]; continue; }
        quote = null;
      }
      continue;
    }
    if (ch === "'" || ch === '"' || ch === '`') { quote = ch; cur += ch; continue; }
    if (ch === '-' && sql[i + 1] === '-') { const nl = sql.indexOf('\n', i); i = nl === -1 ? sql.length : nl; cur += '\n'; continue; }
    if (ch === '#') { const nl = sql.indexOf('\n', i); i = nl === -1 ? sql.length : nl; cur += '\n'; continue; }
    if (ch === '/' && sql[i + 1] === '*') { const end = sql.indexOf('*/', i + 2); i = end === -1 ? sql.length : end + 1; cur += ' '; continue; }
    if (ch === ';') { if (cur.trim()) out.push(cur.trim()); cur = ''; continue; }
    cur += ch;
  }
  if (cur.trim()) out.push(cur.trim());
  return out;
};

const runFile = async (php, label, statements) => {
  let ok = 0;
  const failures = [];
  for (const [i, stmt] of statements.entries()) {
    const encoded = Buffer.from(stmt, 'utf8').toString('base64');
    const res = await php.run({
      code: `<?php
mysqli_report(MYSQLI_REPORT_OFF);
$m = @mysqli_init();
if (!@$m->real_connect('127.0.0.1','root','','mobistock',3306)) { echo "CONNECT_FAIL " . mysqli_connect_error(); exit; }
$sql = base64_decode('${encoded}');
try { $m->query($sql); echo "OK"; }
catch (Throwable $e) { echo "ERR " . $e->getMessage(); }
`,
    });
    const text = (res.text || '').trim();
    if (text.startsWith('OK')) ok++;
    else failures.push({ index: i, message: text.slice(0, 200), sql: stmt.replace(/\s+/g, ' ').slice(0, 110) });
  }
  console.log(`${label}: ${ok}/${statements.length} statements applied`);
  failures.slice(0, 12).forEach((f) => console.log(`  ✗ [${f.index}] ${f.message}\n     ${f.sql}`));
  return failures.length === 0;
};

const main = async () => {
  const fresh = process.argv.includes('--fresh');
  const id = await loadNodeRuntime('8.4', { emscriptenOptions: { processId: 1 }, withNetworking: true });
  const php = new PHP(id);

  const schema = splitStatements(fs.readFileSync(path.join(ROOT, 'database/schema.sql'), 'utf8'));
  const seedPath = path.join(ROOT, 'database/seed.sql');
  const seed = fs.existsSync(seedPath) ? splitStatements(fs.readFileSync(seedPath, 'utf8')) : [];

  let allOk = true;
  if (fresh || true) allOk = (await runFile(php, 'schema', schema)) && allOk;
  if (seed.length) allOk = (await runFile(php, 'seed', seed)) && allOk;
  process.exit(allOk ? 0 : 1);
};

main().catch((e) => { console.error(e); process.exit(1); });
