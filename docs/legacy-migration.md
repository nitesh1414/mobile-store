# LivePros legacy migration

## Delivery choice and current state

**The current preflight is CLI-only.** This gives the dump inspection a repeatable, auditable entry point. No import command or Settings upload flow was added; the unresolved accounting and reference exceptions need explicit policies before any migration is attempted.

The implemented command is currently **audit-only**:

```sh
php tools/audit-legacy-dump.php /path/to/livepros_mobile_new.sql > legacy-audit.json
```

It reads only supported `INSERT` data rows, does not execute SQL from the dump, does not connect to MobiStock, and does not modify the target database. Unsupported `INSERT` table names are listed and prevent a fixture match rather than being silently accepted. Exit status `0` means the file matches the supplied fixture's row counts with no unsupported inserts; `2` means the file parsed but counts differ or unsupported inserts were found; `1` means parsing or file access failed. A zero exit status is **not** migration approval: the JSON report marks `readiness.import_ready` false and lists blockers. The importer itself is intentionally not implemented until the source totals, payment history, customer mapping, identifiers, stock statuses, and returns are resolved. In particular, the audit does **not** import payments, derive balances, or change stock status.

## Reconfirmed fixture counts

The uploaded SQLyog/MariaDB dump contains **42,511 inserted rows across 26 populated tables**. The new quote- and escape-aware PHP parser was run over the whole fixture and matched every count below; no tuple/column-count mismatch was found.

| Source table | Rows | Source table | Rows |
|---|---:|---|---:|
| `acc_avail` | 1 | `acc_entries` | 1 |
| `acc_transactions` | 1 | `bank_account` | 1 |
| `category_details` | 2 | `chequebook` | 2,126 |
| `cmp_credit` | 172 | `company_details` | 2 |
| `company_model` | 1,619 | `cus_chequebook` | 63 |
| `finance` | 10 | `gst_pur_trans` | 1,907 |
| `gst_transaction` | 5,486 | `mobile_gst` | 2 |
| `mobile_hsn` | 14 | `product_details` | 88 |
| `sales_return` | 131 | `salesman_details` | 1 |
| `scheme` | 1 | `stock_avail` | 79 |
| `stock_entries` | 5,883 | `stock_sales` | 5,471 |
| `supplier_details` | 75 | `total_trans` | 12,019 |
| `transactions` | 7,355 | `wishesh` | 1 |

The dump defines `acc_sales`, but has no inserted `acc_sales` rows. The full SQL file is 7,061,279 bytes. Relevant date ranges are `stock_entries` 2017-06-30–2026-02-05, `stock_sales` 2017-07-01–2026-02-08, and `transactions` 2017-06-30–2026-02-08. `total_trans` also has an anomalous 1997-09-28 date that needs checking.

## Proposed source-to-target mapping

| Legacy source | Proposed MobiStock tables | Notes / unresolved mapping |
|---|---|---|
| `product_details` | `brands` | 88 source brand rows; direct brand names are unique after trimming/case normalization. |
| `company_model` | `products` | 1,619 model rows. Use the source model ID as a stable migration key/SKU; map `company_model.product` to a brand. Forty model rows refer to four labels without an exact source brand match (`MI`, `0`, `MINIX VEGA`, `FIRE BOLT`); aliases need a rule. |
| `supplier_details` | `suppliers` | 75 rows; all `stock_entries.supplier_id` references resolve. |
| `finance` | `finance_companies` | 10 rows; the audit finds 2,278 nonzero finance references in `transactions`, all resolving to a source `finance` ID. |
| `stock_entries` | `purchases`, `purchase_items`, `stock_units` or `stock_movements` | 5,883 source stock lines across 1,871 bills. Every stock bill has one `transactions` entry header; unit-vs-quantity tracking and 35 total discrepancies remain. |
| `stock_sales` | `sales`, `sale_items`, linked `stock_units` | 5,471 rows and distinct bill numbers. Customer identity and 154 unmatched / 14 ambiguous stock links need policy. Some rows have blank or invalid model IDs. |
| `gst_transaction`, `transactions` | `sales` totals, tax and payment-mode/EMI metadata | All 5,471 stock-sale bills have a GST header, but 25 stock-line totals differ from GST totals and four GST totals differ from `transactions.ftotal`. Do not choose a source silently. |
| `transactions` (`type='entry'`), `gst_pur_trans` | `purchases` totals and tax | 35 purchase line/header total differences; GST purchase headers have 12 non-stock bill keys and one stock bill without a GST row. |
| `transactions`, `total_trans`, `chequebook`, `cus_chequebook` | `payments`, `sales.paid_amount`, `purchases.paid_amount` | Payment source, duplicate rows, cheque state and payment dates are not reconciled. No payment or balance is imported by the current code. |
| `sales_return` | No direct target mapping selected | These are supplier-return records, not customer `sale_returns`; a supplier-return target model or explicit policy is needed. |
| `stock_avail`, `acc_entries`, `acc_sales` | `stock_movements` (possible opening snapshot) | `stock_avail` is a 79-row quantity snapshot; only one accessory purchase row exists and there are no accessory-sale rows. It cannot reconstruct complete accessory movements. |
| `salesman_details` | No automatic `users` import | The legacy row contains plaintext credentials and no matching target salesperson model. The audit parser drops the password column; do not import those credentials as MobiStock users. |

Source category text must be normalized to the target `categories.kind` values (`handset`, `accessory`, `service`). `stock_entries.cat_id` is `Mobile` for 5,882 rows and `mobile` for one; `stock_sales.category` includes capitalization variants, two `TAB` rows, accessory-like values, and blanks. `gst_transaction` should not be discarded when importing handset bills because it supplies tax and invoice totals.

## Reconciliation blockers

### Invoice totals and duplicate headers

- **Purchases:** the 1,871 stock-entry bill totals disagree with `transactions.ftotal` on **35 bills** (the largest observed difference is ₹126,581). Source transaction header sums are total ₹52,635,512.33, payment ₹48,334,023.82, and balance ₹2,528,181.64; 90 purchase headers have positive balances. These figures do not reconcile and are not an import rule.
- **Sales:** **25 bills** have `stock_sales.total` different from the GST total. Four bills have different GST and `transactions.ftotal` totals; two of those also occur in the 25-bill list. The comparison tables and sample bill numbers are in the audit JSON.
- `gst_transaction` has **14 duplicate bill keys** (14 extra rows), one with a different payment/balance payload. `transactions` has **12 duplicate sales bill keys** (12 extra rows), one with conflicting payment/balance values. Preserve these conflicts until an authoritative rule is chosen.

### Payments and balances

- 1,595 of 1,871 purchase bills have multiple `total_trans` rows; 1,589 have a positive `count=2` payment. `total_trans` repeats/restates payments as well as recording later activity. Supplier cheque rows (2,126) and customer cheque rows (63) do not consistently equal the invoice payment fields; cheque `status` meanings are not confirmed.
- `transactions.payment` and `balance` are header fields, not a proven payment ledger. MobiStock derives balances from `paid_amount`; no `payments` rows should be created until the final paid amount and actual payment history are reconciled.

### Customers, model references, and target identifier limits

- `stock_sales` supplies customer names and contacts but no separate customer master. It has **497 blank contacts**, **332 contacts longer than the target `customers.phone` limit of 20 characters**, **250 contact values associated with multiple normalized names**, and one non-phone text value. The target phone field is required and unique, so automatic customer creation/merging needs a rule.
- All 5,883 `stock_entries.product_id` and `supplier_id` references, and all 2,278 nonzero `transactions.finance` references, resolve. One `stock_entries.model_no` (`220`) is invalid. `stock_sales` has 13 blank model references and five invalid references (`205`, `206`, `220`). In addition, 40 `company_model` rows use the unmatched brand labels listed above.
- **24 stock/sale identifier fields exceed the target 20-character IMEI columns.** At least one source identifier is a laptop description, not an IMEI. Do not truncate it or classify every row as an IMEI-tracked handset without review; use a deliberate serial/quantity-tracking rule or a schema change.

### Stock state and returns

- Legacy stock status counts are `1: 5,306`, `0: 452`, `2: 125`. Their meaning (`1=sold`, `0=in stock`, `2=returned`) is inferred, not confirmed.
- Matching both sale identifiers against both stock identifier fields, while ignoring all-zero placeholders, links **5,317 / 5,471** sale rows; **154** remain unmatched, **14** have multiple candidate stock rows, and **9** have a candidate whose status is not `1`. One primary stock IMEI is duplicated (source stock IDs 3752 and 3753). This is diagnostic only and must not set `stock_units.status` or `sale_id` automatically. Earlier exploratory counts that included `0`/`00` placeholders overstated ambiguity; the report excludes those placeholders.
- `sales_return` has **130 / 131** records matching stock. Three matched returns point at units still marked status `1`; return ID 117 (`SR23020001`) is unmatched. These are supplier-return exceptions, not customer returns.

## Recommended fail-closed disposition

The safest outcome for this dump is to **keep the migration read-only for now**. No policy choice can make the disagreements disappear; importing a subset as though it were complete could create false balances or stock state.

- **Totals:** reconcile disputed bills individually (35 purchase line/header differences, 25 sales line/GST differences, and 4 GST/transaction differences). Preserve duplicate-header payload conflicts; do not choose a winning row implicitly.
- **Payments:** do not sum repeated `total_trans` rows, silently treat invoices as unpaid, or derive payment events from header fields. Require a reviewed paid-amount/payment-history mapping before importing affected invoices.
- **Customers:** require explicit customer mapping for blank, overlength, or colliding contacts. Do not auto-merge by phone, invent phone values, or truncate contacts.
- **Stock:** do not infer status meanings or change stock state. Use only exact unique identifier matches after review; manually resolve unmatched/ambiguous links and overlength identifiers.
- **Returns and accessories:** never load `sales_return` as customer returns. Keep supplier returns outside the customer-return table until a target mapping is approved. Treat the accessory snapshot as incomplete; do not represent it as full movement history.

The audit JSON now includes `readiness.import_ready: false`, `importer_implemented: false`, and machine-readable blocking reasons. This is a deliberate fail-closed result, not a claim that the source data is unusable. Once an approved mapping exists, implement and test a separate CLI importer transactionally against the schema-only test database before any live database is considered.

## Test status

- Full fixture parse: **42,511 rows / 26 tables**, counts match exactly.
- Parser/audit tests are runnable with `php tests/legacy-sql-dump.php`; **29 checks pass under PHP-WASM**. They cover escaped apostrophes, commas/parentheses, SQL-like text inside values, multiple `INSERT` blocks, reordered columns, unsupported tables, `NULL`, latin1 conversion, malformed tuples, finance references, fail-closed readiness, and stock/return exceptions.
- Audit tests: read-only flag, total mismatches, stock linkage, and no inferred status updates.
- PHP syntax lint: 95 files, no syntax errors. Python SQL-bridge tests: 25 passed.
- The CLI wrapper's full parse/report path was exercised under PHP-WASM. A native `php tools/audit-legacy-dump.php ...` invocation could not be run because this workspace has no system PHP CLI.
- No migration/import was run against `/tmp/mig/test.sqlite3`; it remains a schema-only test database.

The read-only audit task is complete. No importer or data mutation is included. Future importer work should start only after the blocking source rows have an approved mapping, then be tested transactionally against `/tmp/mig/test.sqlite3` before any live database is considered.
