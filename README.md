# MobiStock — Modern Mobile Store ERP

A complete rewrite of the legacy PHP/MySQL mobile shop system in this repository
(`legacy/`) into a modern, professional **stock & inventory management platform
for mobile handsets and accessories**.

| | Legacy (`legacy/`) | MobiStock (root) |
|---|---|---|
| Language | PHP 5.3 procedural | TypeScript 5 (strict) |
| Database | MySQL 5.5, 27 tables, `mysql_*` API | PostgreSQL (embedded PGlite), 20 normalised tables + views |
| Injection safety | String-concatenated SQL everywhere | Parameterised queries in 100% of statements |
| Auth | Plaintext passwords in `salesman_details` | bcrypt hashes, signed JWT cookies, RBAC |
| Duplication | Separate `stock_*` and `acc_*` table families | One unified inventory model |
| UI | Bootstrap 3 + jQuery, 100+ page files | React 19 + Tailwind 4, typed server actions |
| Validation | None | Zod schemas on every write path |

---

## Quick start

```bash
npm install
npm run dev          # http://localhost:3000
```

The database is **embedded** — PGlite (real PostgreSQL compiled to WASM) starts on
first request and seeds a realistic demo shop (Nagpur-based Bhawna Mobiles, 25 SKUs,
90 days of purchases, 46 days of sales, expenses and staff).

### Demo logins

| Role | Email | Password |
|---|---|---|
| Administrator | `admin@mobistock.local` | `admin123` |
| Manager | `manager@mobistock.local` | `manager123` |
| Cashier | `cashier@mobistock.local` | `cashier123` |

> Role scoping is enforced on the server: cashiers cannot reach purchases,
> payments, reports or settings; managers cannot manage staff or master data.

### Reset the demo database

```bash
npm run db:reset     # deletes .data/pg and re-seeds on next boot
```

### Tests

```bash
npm test             # 29 tests: schema invariants, validation, money math
npm run typecheck    # strict TypeScript across the whole app
```

---

## Feature map

### Point of Sale (`/pos`)
- Catalogue grid with IMEI-aware handset picking (scan or type an IMEI to auto-match)
- Accessory quantities limited to live stock; handsets locked to a single serialised unit
- Per-line price override, extra discount, cash/UPI/card/EMI tender, change-due display
- Locks stock at the moment of billing and writes a stock movement atomically

### Inventory
| Screen | Purpose |
|---|---|
| `/products` | Catalogue with margin, GST slab, live stock and reorder badges |
| `/products/[id]` | Product 360: serialised units, sales history, inline editing |
| `/inventory/units` | Every IMEI with status `IN_STOCK → SOLD → RETURNED`, invoice linkage |
| `/inventory/movements` | Append-only ledger for quantity-tracked accessories |
| `/inventory/low-stock` | Reorder worklist with suggested order quantities |

**The core inventory rule:** a handset is stock only while its `stock_units` row is
`IN_STOCK`. Selling flips the row to `SOLD` and stamps `sale_id` + `sold_at`;
cancelling a sale flips it back. Accessories use signed `stock_movements` rows
(`PURCHASE +n`, `SALE −n`, `RETURN_IN +n`) summed by the `product_stock` view.

### Procurement
- `/purchases` — voucher list with payables ageing
- `/purchases/new` — supplier invoice entry with **IMEI capture** (one IMEI per unit,
  duplicate/short-length guards, cross-purchase uniqueness check), GST, part payment
- `/suppliers` — vendor cards with live payable; supplier 360 with ledger

### Sales
- `/sales` — filterable invoice register (status, method, date range, free text)
- `/sales/[id]` — print-ready GST tax invoice with HSN, CGST/SGST split, IMEI column,
  payment trail and audited cancellation

### Finance
- `/payments` — money in/out with cheque details; receipts auto-settle oldest dues
- `/expenses` — operating cost ledger with category breakdown
- Reports: **sales summary**, **GST register** (rate slabs + HSN), **profit & loss**
  (trading account, margin, expense split, monthly trend), **stock valuation**,
  **customer ledger**, **supplier ledger**

### Administration
- `/staff` — team, roles, payroll, per-user sales; create logins
- `/masters` — brands, categories (HSN + GST), finance partners
- `/settings` — shop identity, GSTIN, invoice footer, low-stock threshold, loyalty
- `/profile` — own details and password change

---

## Architecture

```
src/
├── app/
│   ├── (auth)/login/          # split-panel login + server action
│   ├── (app)/                 # authenticated shell (sidebar + header)
│   │   ├── dashboard/  pos/  sales/  products/  inventory/
│   │   ├── purchases/  suppliers/  customers/  payments/  expenses/
│   │   ├── reports/    staff/  masters/  settings/  profile/
│   │   └── layout.tsx         # requireUser() + low-stock badge
│   └── api/health/            # liveness probe
├── components/
│   ├── shell/                 # sidebar nav (role-filtered) + app shell
│   ├── pos/  products/  purchases/  parties/  finance/  staff/  masters/  settings/
│   ├── charts/                # Recharts wrappers (area, donut, bar)
│   └── ui.tsx                 # Card, StatCard, Badge, EmptyState, PageHeader…
└── lib/
    ├── db/
    │   ├── schema.ts          # DDL + views + default settings
    │   ├── seed.ts            # deterministic demo dataset
    │   └── index.ts           # singleton PGlite bootstrap
    ├── data/                  # read layer (dashboard, inventory, sales, …)
    ├── actions/               # write layer (server actions, Zod-validated)
    ├── auth.ts                # JWT session, bcrypt, role helpers
    ├── validation.ts          # every input schema
    ├── activity.ts            # audit log + atomic document numbering
    └── utils.ts               # money, dates, rounding, class merge
```

### Data model (PostgreSQL)

```
brands ─┬─ products ─┬─ stock_units ── sales ─┬─ sale_items
categories ──┘        │   (IMEI, status)      └─ payments
                      └─ stock_movements      └─ sale_returns
suppliers ── purchases ── purchase_items
customers ── sales
users ── (sales.salesman_id, audit trail)
```

Views: `product_stock` (on-hand per product), `supplier_balances`,
`customer_balances`. Both balances derive from transactions — never stored as a
mutable running total, so they can never drift.

### Security posture
- bcrypt (cost 10) password hashing; no plaintext anywhere
- HS256 JWT in an `httpOnly`, `sameSite=lax`, `secure`-in-production cookie
- Every mutation re-checks the session **and** the required role server-side
- Parameterised SQL only — the class of bug behind the legacy `$_POST` concatenation is gone
- `zod` schemas validate and coerce every form payload before it reaches SQL
- Audit log records actor, action, entity and description for all writes

### Pointing at real PostgreSQL
Replace `src/lib/db/index.ts` with a `pg.Pool` (same interface: `query(sql, params)`),
set `DATABASE_URL`, and run `SCHEMA_SQL` once. Nothing else in the data layer changes
because it is plain SQL.

---

## Legacy → modern mapping

| Legacy artifact | MobiStock equivalent |
|---|---|
| `product_details`, `company_model` | `brands` + `products` |
| `category_details` (+ ad-hoc `gst`/`hsn` columns) | `categories` with first-class `gst_rate`, `hsn_code` |
| `stock_entries` (with `imei_1`, `status`) | `stock_units` |
| `stock_avail` (product × category counter) | `product_stock` view |
| `stock_sales` (one row per item, no header) | `sales` header + `sale_items` |
| `transactions`, `total_trans` (overloaded) | `sales` + `payments` + `purchases` |
| `acc_entries`, `acc_avail`, `acc_sales` | unified `stock_movements` on accessory products |
| `chequebook`, `cus_chequebook` | `payments` with `cheque_no`/`bank_name` |
| `bank_account.f_amount` (mutable cash box) | derived cash position from `payments` + `expenses` |
| `salesman_details.password` (plaintext) | `users.password_hash` (bcrypt) |
| `c_d_note` (credit/debit notes) | `sale_returns` + `sale_return_items` |
| `vat`, `mobile_gst`, `mobile_hsn` tables | `gst_rate`/`hsn_code` on products & categories |
| `wishesh`, `scheme`, `finance` | `settings` + `finance_companies` |
| 100+ duplicated `*_edit`, `*_edit1`, `*_edit2` pages | single typed page + server action per resource |

## Roadmap
- [ ] Barcode scanner hardware integration (keyboard wedge already supported)
- [ ] WhatsApp invoice delivery
- [ ] Service job cards with warranty tracking
- [ ] Multi-store tenancy
- [ ] Offline-first PWA till
