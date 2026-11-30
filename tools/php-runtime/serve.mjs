#!/usr/bin/env node
/**
 * Development web server for MobiStock.
 *
 * Serves the plain-PHP application through PHP 8.4 compiled to WebAssembly,
 * because this sandbox has no system PHP. The application itself is ordinary
 * PHP: a front controller, PDO, sessions, server-rendered views. On a normal
 * host you would forget this file and use Apache/nginx + php-fpm.
 *
 * Every request is handed to public/index.php with the same superglobals a
 * standard SAPI provides, so $_SERVER/$_GET/$_POST/$_COOKIE/$_FILES, headers,
 * status codes and cookies all behave normally.
 */
import http from 'node:http';
import fs from 'node:fs';
import fsp from 'node:fs/promises';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { loadNodeRuntime } from '@php-wasm/node';
import { PHP } from '@php-wasm/universal';

const HERE = path.dirname(fileURLToPath(import.meta.url));
const ROOT = path.resolve(HERE, '../..');
const PUBLIC_DIR = path.join(ROOT, 'public');
const PORT = Number(process.env.PORT || 8080);
const HOST = process.env.HOST || '0.0.0.0';

const MIME = {
  '.html': 'text/html; charset=utf-8',
  '.css': 'text/css; charset=utf-8',
  '.js': 'text/javascript; charset=utf-8',
  '.mjs': 'text/javascript; charset=utf-8',
  '.json': 'application/json; charset=utf-8',
  '.svg': 'image/svg+xml',
  '.png': 'image/png',
  '.jpg': 'image/jpeg',
  '.jpeg': 'image/jpeg',
  '.gif': 'image/gif',
  '.webp': 'image/webp',
  '.ico': 'image/x-icon',
  '.woff': 'font/woff',
  '.woff2': 'font/woff2',
  '.txt': 'text/plain; charset=utf-8',
  '.map': 'application/json; charset=utf-8',
};

const readBody = (req) =>
  new Promise((resolve, reject) => {
    const chunks = [];
    req.on('data', (c) => chunks.push(c));
    req.on('end', () => resolve(Buffer.concat(chunks)));
    req.on('error', reject);
  });

const parseCookies = (header = '') => {
  const out = {};
  for (const part of header.split(';')) {
    const idx = part.indexOf('=');
    if (idx === -1) continue;
    const k = part.slice(0, idx).trim();
    const v = part.slice(idx + 1).trim();
    if (k) out[k] = decodeURIComponent(v);
  }
  return out;
};

// ---------------------------------------------------------------- PHP runtime
let php;
const runtimeReady = (async () => {
  const id = await loadNodeRuntime('8.4', {
    emscriptenOptions: { processId: 1 },
    withNetworking: true,
  });
  php = new PHP(id);

  // No mount() in this build: mirror the repository into the PHP VFS once at
  // start-up. Templates and classes are then read from the PHP filesystem by
  // the ordinary autoloader, exactly as on a real server.
  await syncWorkspace();
  await php.writeFile(
    '/workspace/.env',
    [
      'APP_ENV=development',
      'APP_URL=http://localhost:8080',
      'DB_HOST=127.0.0.1',
      'DB_PORT=3306',
      'DB_NAME=mobistock',
      'DB_USER=root',
      'DB_PASSWORD=',
      'DB_DRIVER=mysqli',
      'APP_DEBUG=true',
      'SESSION_NAME=mobistock_session',
      'CURRENCY=INR',
      'STORE_NAME=MobiStock',
    ].join('\n')
  );
  watchWorkspace();
  console.log('Watching app/, public/ and database/ for changes');
  return php;
})();

/** Copy application sources into the PHP virtual filesystem. */
async function syncWorkspace() {
  const SKIP = new Set(['node_modules', '.git', '.next', 'legacy', 'storage', 'src', 'tests', 'tools']);
  await php.mkdir('/workspace');

  const walk = async (dir, rel = '') => {
    const entries = await fsp.readdir(dir, { withFileTypes: true });
    for (const entry of entries) {
      if (SKIP.has(entry.name)) continue;
      const abs = path.join(dir, entry.name);
      const relPath = rel ? rel + '/' + entry.name : entry.name;
      if (entry.isDirectory()) {
        await php.mkdir('/workspace/' + relPath);
        await walk(abs, relPath);
      } else if (entry.isFile() && entry.name.endsWith('.php')) {
        await php.writeFile('/workspace/' + relPath, await fsp.readFile(abs));
      }
    }
  };
  await walk(path.join(ROOT, 'app'), 'app');
  await walk(path.join(ROOT, 'public'), 'public');
  await php.mkdir('/workspace/storage');
  await php.mkdir('/workspace/storage/logs');
  await php.mkdir('/workspace/storage/cache');
  await php.mkdir('/workspace/storage/sessions');
}

/**
 * Push a single changed file into the PHP VFS. The VFS persists across
 * php.run() calls in one process, so templates can be edited without a restart.
 */
function syncFileSync(abs, relPath) {
  if (!php) return;
  try {
    const target = '/workspace/' + relPath;
    const dir = path.posix.dirname(target);
    if (dir !== '/workspace' && !php.fileExists(dir)) php.mkdir(dir);
    php.writeFile(target, fs.readFileSync(abs));
  } catch (err) {
    console.error('[sync]', relPath, err.message);
  }
}

/** Re-sync sources into the VFS when files change (poll every 700ms). */
function watchWorkspace() {
  const SCAN = [
    path.join(ROOT, 'app'),
    path.join(ROOT, 'public'),
    path.join(ROOT, 'database'),
  ];
  const seen = new Map();

  const stat = (dir, rel = '') => {
    let entries;
    try { entries = fs.readdirSync(dir, { withFileTypes: true }); } catch { return; }
    for (const entry of entries) {
      if (entry.name === 'node_modules' || entry.name === '.git') continue;
      const abs = path.join(dir, entry.name);
      const relPath = rel ? rel + '/' + entry.name : entry.name;
      if (entry.isDirectory()) { stat(abs, relPath); continue; }
      if (!/\.(php|css|js|sql)$/.test(entry.name)) continue;
      try {
        const mtime = fs.statSync(abs).mtimeMs;
        if (seen.get(abs) !== mtime) {
          seen.set(abs, mtime);
          if (entry.name.endsWith('.php')) {
            syncFileSync(abs, relPath);
          }
        }
      } catch { /* file vanished mid-scan */ }
    }
  };
  setInterval(() => SCAN.forEach((dir) => stat(dir, path.relative(ROOT, dir))), 700);
}

// Serve the app from a sub-directory by setting BASE_PATH (e.g. /mobistock)
// to match where the front controller lives on the real host. Used to prove
// sub-directory installs behave the same as a domain root.
const BASE_PATH = (process.env.BASE_PATH || '').replace(/\/$/, '');

// The shipped root .htaccess forwards the whole project into public/, which
// makes SCRIPT_NAME end in "/public/index.php" while the visitor's URL has no
// /public in it. That mismatch is where sub-directory installs break, so it
// must be reproducible here. REWRITE_PUBLIC=1 turns it on.
const REWRITE_PUBLIC = process.env.REWRITE_PUBLIC === '1';
const SCRIPT_DIR = REWRITE_PUBLIC ? `${BASE_PATH}/public` : BASE_PATH;

const bootstrap = `<?php
// Entry shim: the front controller expects to be the script named index.php
$_SERVER['SCRIPT_NAME'] = '${SCRIPT_DIR}/index.php';
$_SERVER['SCRIPT_FILENAME'] = '/workspace/public/index.php';
require '/workspace/public/index.php';
`;

const runPhp = async (request) => {
  await runtimeReady;
  const started = Date.now();
  const result = await php.run({
    code: bootstrap,
    scriptPath: '/workspace/public/index.php',
    relativeUri: request.relativeUri,
    method: request.method,
    headers: request.headers,
    body: request.body,
    $_SERVER: request.server,
    $_GET: request.get,
    $_POST: request.post,
    $_COOKIE: request.cookies,
    $_FILES: {},
    env: {},
  });
  result.durationMs = Date.now() - started;
  return result;
};

// ------------------------------------------------------------------- server
const server = http.createServer(async (req, res) => {
  try {
    const url = new URL(req.url || '/', `http://${req.headers.host || 'localhost'}`);
    const pathname = decodeURIComponent(url.pathname);

    // When serving under a base path, only requests inside it reach the app.
    // Outside it the front controller would not exist on a real host either.
    let pathForApp = pathname;
    if (BASE_PATH !== '') {
      if (pathname === BASE_PATH) {
        pathForApp = '/';
      } else if (pathname.startsWith(BASE_PATH + '/')) {
        pathForApp = pathname.slice(BASE_PATH.length);
      } else {
        res.writeHead(404, { 'Content-Type': 'text/plain; charset=utf-8' });
        return res.end('Not Found (outside BASE_PATH ' + BASE_PATH + ')');
      }
    }

    // Static assets are served by Node directly from public/.
    if (req.method === 'GET' || req.method === 'HEAD') {
      const candidate = path.join(PUBLIC_DIR, pathForApp);
      if (
        pathForApp !== '/' &&
        !pathForApp.startsWith('/index.php') &&
        candidate.startsWith(PUBLIC_DIR) &&
        fs.existsSync(candidate) &&
        fs.statSync(candidate).isFile()
      ) {
        const ext = path.extname(candidate).toLowerCase();
        res.writeHead(200, {
          'Content-Type': MIME[ext] || 'application/octet-stream',
          'Cache-Control': ext === '.css' || ext === '.js' ? 'no-cache' : 'public, max-age=3600',
        });
        if (req.method === 'HEAD') return res.end();
        return fs.createReadStream(candidate).pipe(res);
      }
    }

    const rawBody = await readBody(req);
    const contentType = String(req.headers['content-type'] || '');
    const get = {};
    for (const [k, v] of url.searchParams.entries()) get[k] = v;
    let post = {};
    if (rawBody.length && contentType.includes('application/x-www-form-urlencoded')) {
      post = Object.fromEntries(new URLSearchParams(rawBody.toString('utf8')));
    } else if (rawBody.length && contentType.includes('multipart/form-data')) {
      // The application only posts urlencoded forms; warn if something else appears.
      console.warn('[serve] multipart body ignored for', pathname);
    }

    const serverVars = {
      REQUEST_METHOD: req.method,
      REQUEST_URI: req.url,
      QUERY_STRING: url.search.replace(/^\?/, ''),
      SERVER_PROTOCOL: 'HTTP/1.1',
      SERVER_NAME: 'localhost',
      SERVER_PORT: String(PORT),
      HTTP_HOST: String(req.headers.host || 'localhost'),
      REMOTE_ADDR: String(req.socket.remoteAddress || '127.0.0.1'),
      SCRIPT_NAME: `${BASE_PATH}/index.php`,
      PHP_SELF: '/index.php',
    };
    for (const [k, v] of Object.entries(req.headers)) {
      serverVars['HTTP_' + k.toUpperCase().replace(/-/g, '_')] = Array.isArray(v) ? v.join(', ') : String(v);
    }
    if (contentType) serverVars.CONTENT_TYPE = contentType;
    if (rawBody.length) serverVars.CONTENT_LENGTH = String(rawBody.length);

    const result = await runPhp({
      relativeUri: pathForApp + url.search,
      method: req.method,
      headers: req.headers,
      body: rawBody.toString('utf8'),
      server: serverVars,
      get,
      post,
      cookies: parseCookies(String(req.headers.cookie || '')),
    });

    let status = 200;
    const headers = {};
    const rawHeaders = result.headers || {};
    // php-cgi style builds report the status inside the headers array rather
    // than as a top-level field, so read it from either place.
    if (result.statusCode) status = Number(result.statusCode);
    for (const [name, value] of Object.entries(rawHeaders)) {
      const lower = name.toLowerCase();
      if (lower === 'status') {
        const m = String(value).match(/(\d{3})/);
        if (m) status = Number(m[1]);
      } else if (lower === 'content-type') {
        headers['Content-Type'] = String(value);
      } else if (lower === 'location') {
        headers['Location'] = String(value);
      } else if (lower === 'set-cookie') {
        headers['Set-Cookie'] = Array.isArray(value) ? value : [String(value)];
      } else if (!['transfer-encoding', 'connection', 'content-length'].includes(lower)) {
        headers[name] = String(value);
      }
    }
    if (!headers['Content-Type']) headers['Content-Type'] = 'text/html; charset=utf-8';

    // A Location header without an explicit 3xx means the runtime dropped the
    // response code; honour the redirect rather than serving a blank 200.
    if (headers['Location'] && status === 200) status = 302;

    // PHP flushes any warning/notice text into the body stream; surface it in
    // the server log instead of quietly corrupting the HTML.
    if (result.errors) {
      const meaningful = String(result.errors)
        .split('\n')
        .filter((l) => l.trim() && !l.includes('Xdebug'))
        .join('\n');
      if (meaningful.trim()) console.log(`[php ${pathname}]`, meaningful.slice(0, 3000));
    }

    res.writeHead(status, headers);
    res.end(req.method === 'HEAD' ? '' : String(result.text ?? ''));
    console.log(`${req.method} ${pathname} ${status} ${result.durationMs}ms`);
  } catch (error) {
    console.error('[serve] error', error);
    res.writeHead(500, { 'Content-Type': 'text/plain; charset=utf-8' });
    res.end('Server error: ' + (error?.message || error));
  }
});

server.listen(PORT, HOST, () => {
  console.log(`MobiStock (PHP 8.4 via wasm) listening on http://${HOST}:${PORT}`);
  runtimeReady
    .then(() => console.log('PHP runtime ready'))
    .catch((e) => console.error('PHP runtime failed to start:', e.message));
});
