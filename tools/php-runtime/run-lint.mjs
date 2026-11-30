import { loadNodeRuntime } from '@php-wasm/node';
import { PHP } from '@php-wasm/universal';
import fs from 'node:fs'; import path from 'node:path';
const php = new PHP(await loadNodeRuntime('8.4', { emscriptenOptions: { processId: 1 } }));
const ROOT = path.resolve('../../');
const SKIP = new Set(['node_modules','.git','legacy','vendor','.next','dist']);
async function walk(dir, rel) {
  await php.mkdir('/workspace/' + rel);
  for (const e of fs.readdirSync(dir, { withFileTypes: true })) {
    if (SKIP.has(e.name)) continue;
    const abs = path.join(dir, e.name), r = rel + '/' + e.name;
    if (e.isDirectory()) await walk(abs, r);
    else if (e.name.endsWith('.php')) await php.writeFile('/workspace/' + r, fs.readFileSync(abs));
  }
}
await php.mkdir('/workspace');
await walk(ROOT, '');
await php.writeFile('/workspace/lint-token.php', fs.readFileSync('lint-token.php'));
const r = await php.run({ code: `<?php $argv = ['x', '/workspace/app', '/workspace/public', '/workspace/config', '/workspace/database', '/workspace/tools', '/workspace/public']; require '/workspace/lint-token.php';`,
  scriptPath:'/workspace/lint-token.php', method:'GET', headers:{}, body:'', $_SERVER:{SCRIPT_NAME:'/lint-token.php'}, $_GET:{},$_POST:{},$_COOKIE:{},$_FILES:{},env:{} });
console.log(String(r.text||'').trim());
process.exit(0);
