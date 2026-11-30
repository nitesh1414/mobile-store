# MobiStock — Mobile Store Stock & Billing

A complete, production-shaped rewrite of the legacy PHP/MySQL point-of-sale in
`legacy/` into a modern **stock & inventory management platform for mobile
handsets and accessories**.

The original was a 2009-era PHP 5 application: plaintext passwords, SQL built by
string concatenation, stock kept in a mutable `stock_avail` column that drifted,
and no audit trail. MobiStock keeps the business the shop actually runs on —
IMEI-level handset tracking, GST-inclusive pricing, EMI through finance
companies, supplier payables — and rebuilds it on a clean, indexed schema with a
typed PHP 8 codebase.

| | Legacy (`legacy/`) | MobiStock |
|---|---|---|
| Language | PHP 5, procedural | PHP 8.1+, strict types, PSR-4 autoloading |
| Database | MySQL 5.5, 27 denormalised tables | MySQL 8, 20 normalised tables + 5 views |
| SQL | Concatenated strings, injectable | Prepared statements / escaped binding, 100% |
| Passwords | Plaintext, compared with `==` | `password_hash()` bcrypt |
| Stock | Mutable `qty` column, drifts | IMEI units + append-only movement ledger |
| Auth | Session holds a user id | Session + capability matrix checked per route |
| Money | `float` throughout | Paisa-safe rounding, GST backed out of sticker price |
| Audit | None | Every stock and money action logged with user, IP and time |
| UI | Bootstrap 3 + jQuery, 100+ page files | One CSS design system, 30 templates |

---

## What it does

**Sell** — a real till. Type or scan, mix IMEI handsets with accessories, take
cash / UPI / card / bank / credit / EMI, print a GST invoice. The till reserves a
specific IMEI so two counters cannot sell the same phone.

**Buy** — receive a supplier bill and assign one IMEI per handset at the door.
Unpaid amounts become payables automatically, part-payments are tracked per bill.

**Track every phone** — each IMEI has a life: received → in stock → sold →
returned / damaged. The register shows where every handset is and which invoice
sold it, so a warranty claim can be answered in seconds.

**Know the numbers** — dashboard, sales register, profit & loss (actual IMEI cost
against revenue), stock valuation with ageing, GST output vs input credit, EMI
exposure by finance company. Every report exports to CSV.

**Stay honest** — role-based access (administrator / manager / cashier /
technician), CSRF on every form, and an activity log that records who did what.

---

## Modules

| Module | Route | What it covers |
|---|---|---|
| Dashboard | `/dashboard` | Today, month, stock value, receivables, payables, EMI, low stock, recent activity |
| Point of sale | `/pos` | Product search, IMEI picker, cart, discounts, split payment modes, EMI |
| Sales | `/sales` | Invoice list with filters, invoice detail, GST print view, cancel, return |
| Purchases | `/purchases` | Receive bills, assign IMEIs, part-payment, cancel with stock reversal |
| Products | `/products` | Catalogue, per-product stock, IMEI register, movement history, archive |
| Stock | `/stock` | On-hand list, IMEI register, full movement ledger, manual adjustments |
| Customers | `/customers` | Balances, invoices, receipts, EMI plans, handsets bought |
| Suppliers | `/suppliers` | Payables, bills, payments, catalogue supplied |
| Payments | `/payments` | Money in and out, settle an invoice or bill, on-account allocation |
| Expenses | `/expenses` | Running costs by category with month breakdown |
| Reports | `/reports` | Sales, profit, stock, GST, EMI + CSV export |
| Staff | `/users` | Accounts, roles, enable/disable |
| Masters | `/masters` | Brands, categories, finance companies — add, rename, delete, and retire |
| Settings | `/settings` | Store identity, GSTIN, invoice terms |
| Activity | `/activity` | Full audit trail |

---

## How the data is modelled

The single most important decision: **stock is never a number you can overwrite.**

```
stock_units         one row per physical handset, keyed by IMEI
   status = in_stock | reserved | sold | returned | damaged
   sale_id, purchase_id, cost_price, received_at, sold_at

stock_movements     append-only ledger for accessories (and handset audit)
   qty_change, reason, ref_type/ref_id, note, created_by
```

On-hand stock is therefore always derived — `COUNT(*)` of in-stock units for a
handset, `SUM(qty_change)` for an accessory. The POS, the product page, the stock
screen and the reports all read the same source, so they cannot disagree, and a
negative quantity is impossible by construction. The legacy `stock_avail` table
could be edited from four different pages and silently went negative.

Money follows the same rule: `sales.paid_amount` is the contract value, and
`payments` rows are the evidence. A cancelled invoice leaves the original
collection intact and writes a **negative refund row**, so the till history is
never rewritten.

GST is treated as **inclusive** (Indian retail convention): the sticker price is
what the customer pays, and the tax component is backed out at the product's
`gst_rate` for the invoice and the GST summary.

---

## Running it

### On any normal PHP host

Requirements: **PHP 8.1+** with `pdo_mysql` (or `mysqli`) and `mbstring`, and
**MySQL 8**.

```bash
cp .env.example .env          # set DB_* and APP_URL
mysql -u root -p -e "CREATE DATABASE mobistock CHARACTER SET utf8mb4"
mysql -u root -p mobistock < database/schema.sql
mysql -u root -p mobistock < database/seed.sql     # optional demo shop
```

Then pick how you want to serve it. **The application works from a domain root
or from any sub-directory** — it works out its own base path from the running
script, so there is no URL to configure.

#### A. Point the document root at `public/` (recommended)

Apache:

```apache
<VirtualHost *:80>
    ServerName mobistock.local
    DocumentRoot "C:/xampp/htdocs/mobile-store/public"
    <Directory "C:/xampp/htdocs/mobile-store/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

nginx:

```nginx
root /var/www/mobile-store/public;
index index.php;
location / { try_files $uri $uri/ /index.php?$query_string; }
location ~ \.php$ { fastcgi_pass unix:/run/php/php8.2-fpm.sock; include fastcgi_params;
                     fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name; }
```

#### B. Cannot change the document root? Drop the folder in and use the root `.htaccess`

This is the normal situation on shared hosting and on XAMPP/WAMP when you just
copy the project into `htdocs`. The project root ships an `.htaccess` that
forwards every request into `public/`, so:

```
C:/xampp/htdocs/LIVEpro/mobile-app/     <- the whole project
                                  .htaccess   <- forwards to public/
                                  public/index.php
```

…is reachable at **http://localhost/LIVEpro/mobile-app/login** with no further
configuration. `app/`, `config/`, `.env`, `database/` and `storage/` are denied
by that same file so source and secrets stay unreachable.

#### C. No Apache at all — PHP's built-in server

```bash
php -S localhost:80 -t public public/router.php
```

The router script supplies the pretty-URL rewriting the built-in server lacks.
To test a sub-directory install locally:

```bash
php -S localhost:80 -t public public/router.php     # serves at /
```

Opening `.../public/login` directly also works: the address is rewritten to
`.../login` with a 301, so `public/` never appears twice in a URL.

#### Sanity check

Whatever you choose, `GET /login` should return the sign-in page and
`GET /dashboard` (signed out) should redirect to `/login`. If you see Apache's
own **"Not Found"** page with `Apache/2.4.x Server at localhost Port 80` in the
footer, Apache never reached PHP — that is a document-root or
`AllowOverride`/`mod_rewrite` problem, not an application error.

#### If signing in bounces you back to the login page

The form is guarded by a CSRF token tied to your PHP session, so a session the
server cannot persist looks exactly like a wrong password. `GET /health` reports
what the app is actually using:

```json
"session": { "save_path": "...", "writable": true,
             "cookie_path": "/LIVEpro/mobile-app/", "base_path": "/LIVEpro/mobile-app",
             "started": true }
```

Check, in order:

1. **`writable` is `false`** — PHP cannot write session files. Point it at a
   directory the web-server user owns, in `php.ini`:
   `session.save_path = "C:/xampp/tmp"`. The app prefers `storage/sessions/`
   when that directory is writable and silently falls back to PHP's default
   when it is not.
2. **`cookie_path` does not match the address bar** — the cookie is scoped to
   the install directory so other apps on the same `localhost` cannot clobber
   it. If you moved the folder, the derived path is wrong; set `APP_BASE_URL`
   in `.env` (for example `APP_BASE_URL=/LIVEpro/mobile-app`).
3. **A cookie left by the old Next.js version.** That app stored a JWT under
   `mobistock_session` at path `/`. PHP adopts any same-named cookie as its
   session ID, and a JWT contains characters PHP cannot use, so it starts an
   empty session on every request and every form fails. The session cookie is
   now called `mobistock_sid` and the legacy one is deleted on first request,
   so this heals itself on reload.
4. **A duplicate cookie** — the most common cause after an upgrade. A cookie
   scoped to `/` and one scoped to the install directory both get sent; PHP
   reads whichever comes first, and a stale one wins. The app now detects the
   duplicate, expires both and starts clean, but the sure fix is to clear
   cookies for the site once.
5. **An expired form** — submitting a page left open overnight now redirects to
   `/login` with *"Your session expired"* instead of showing a bare 419 page.

`storage/logs/php-error.log` records anything PHP itself complained about.

### Demo logins

| Role | Email | Password |
|---|---|---|
| Administrator | `admin@mobistock.local` | `admin123` |
| Manager | `manager@mobistock.local` | `manager123` |
| Cashier | `cashier@mobistock.local` | `cashier123` |
| Technician | `imran@mobistock.local` | `technician123` |

Roles are enforced server-side: a cashier is denied `/purchases`, `/reports`,
`/settings` and `/users` with a 403, and the sidebar hides what they cannot open.

### Without a PHP install (this sandbox)

This environment has no PHP or MySQL binary, so `tools/php-runtime/` runs the real
PHP 8.4 interpreter compiled to WebAssembly, in front of a MySQL-wire-compatible
server backed by SQLite. The application code is unchanged — the same controllers,
the same SQL — it just talks to a different engine through the same `mysqli` API.

```bash
cd tools/php-runtime && npm install
pip install --target /tmp/pylibs mysql-mimic 'sqlalchemy>=2.0' greenlet

mkdir -p /tmp/phpv
PYLIBS=/tmp/pylibs MYSQLITE_DB=/tmp/phpv/mobistock.sqlite3 MYSQLITE_PORT=3306 \
  python3 mysql_sqlite_server.py &

cd ../.. && node tools/php-runtime/seed-runner.mjs     # schema + demo data
cd tools/php-runtime && PORT=8080 node serve.mjs       # http://localhost:8080
```

`serve.mjs` mirrors the workspace into the PHP virtual filesystem and re-syncs
on change, so templates can be edited without a restart.

> The WASM mysqli build does not populate `insert_id` or `affected_rows`, so
> `MysqliDriver` reads `SELECT LAST_INSERT_ID()` and counts the target rows of an
> `UPDATE` before running it. Both paths are correct on a real MySQL server too.

---

## Layout

```
public/index.php          front controller — the only web-reachable file
app/
  Core/                   Config, Database (+ PDO / mysqli drivers), Request,
                          Response, Session, View, Auth, Validate, Settings
  Http/                   Router, Routes (every URL + capability), Controller
  Controllers/            one per module
  Services/               Sales, Purchases, Inventory, Sequences, Activity
  Views/                  layouts, partials, one folder per module
database/
  schema.sql              20 tables, 5 views, indexes, foreign keys
  seed.sql                realistic Nagpur demo shop
config/app.php            config defaults
legacy/                   the original application, kept for reference
tools/php-runtime/        WASM PHP + MySQL-on-SQLite dev server (not for production)
```

### Request lifecycle

`public/index.php` → `bootstrap.php` (autoloader, config, helpers) → `App`
resolves the route, enforces the session, checks the capability for that route,
constructs the controller and calls the action, then sends the `Response`.

Views are plain PHP with an output-escaped `e()` helper; there is no template
engine to learn and no build step anywhere in the project.

---

## Design decisions worth knowing

**Capability matrix, not role strings in controllers.** `Core\Auth` holds the
role → capability map in one place and `Routes` declares the capability for each
URL, so an audit of "who can do what" is a single file, not a grep across 30
controllers.

**Sequences are transactional.** `document_sequences` is read `FOR UPDATE` inside
the sale transaction, so invoice numbers are gap-free per document type even under
concurrent tills — and a failed sale does not burn a number.

**Returns are explicit.** A return records the reason, restocks the exact IMEI,
writes a positive movement, and marks the invoice `returned`. Nothing is deleted.

**Settings beat environment.** The `settings` table overrides `.env`, so the shop
name on the invoice is the name the owner typed into Settings, not a forgotten
deploy variable.

**Base path is derived, not configured.** `Request::basePath()` reads the running
script name and strips it from the request URI; `url()` and `asset()` prepend it
to every link, and `Response::redirect()` prepends it to every Location header.
One helper at each boundary means the routing and the links can never disagree
about where the app is mounted — the failure mode that makes sub-directory
installs serve a page with dead stylesheets and 404s on every click.

---

## Screens

The application is server-rendered and works on a phone: the sidebar collapses,
tables scroll, and the POS keeps the cart visible while the product list scrolls.

---

## Not included

- Payment gateway integration — payments are recorded, not processed.
- Multi-store / multi-branch tenancy: the schema is single-store by design.
- WhatsApp / SMS invoice delivery.
- The WASM runtime in `tools/` is a development harness, not a deployment target.
