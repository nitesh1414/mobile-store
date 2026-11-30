# Local PHP + MySQL runtime

The application is plain **PHP 8.4 + MySQL 8**. This folder holds the development
runtime used to run it in an environment that has no `mysqld` binary and no `php`
binary installed (no root, no package manager).

## What runs where

| Piece | Implementation | Why |
|---|---|---|
| PHP 8.4.28 | `@php-wasm/node` (WebAssembly PHP) | no system PHP available |
| MySQL 8 protocol | `mysql_sqlite_server.py` (mysql-mimic + SQLite) | no `mysqld` available |
| Application | `public/`, `app/`, `database/` — **pure PHP/MySQL** | the deliverable |

The application only ever sees:
* a normal PHP 8.4 CLI/CGI process (superglobals, `session_start`, `PDO`),
* a normal MySQL server on `127.0.0.1:3306` (handshake, `mysqli`, prepared
  statements, transactions).

Nothing application-specific knows about the bridge. On a normal LAMP/LEMP host
the same code runs against real `mysqld` unchanged — `database/schema.sql` is
real MySQL 8 DDL.

## Usage

```bash
# 1. MySQL-protocol server (port 3306, SQLite file in /tmp)
PYLIBS=/tmp/pylibs python3 tools/php-runtime/mysql_sqlite_server.py

# 2. PHP built-in web server via wasm, proxied for preview
node tools/php-runtime/serve.mjs          # http://127.0.0.1:8080
```

`sql_bridge.py` is unit-tested by `tools/php-runtime/test_sql_bridge.py`.
