# Legacy system (archived)

This folder is the **original PHP/MySQL application** kept for reference and data
migration. It is *not* part of the modern build and is excluded from TypeScript,
linting and the Next.js bundle.

## Why it was replaced

| Risk | Detail |
|---|---|
| SQL injection | Query strings built from `$_POST` / `$_GET` — e.g. `index.php` login, `sales_view.php` search, `product_add.php` update |
| Plaintext passwords | `salesman_details.password` stored and compared as-is |
| Mixed DB APIs | `mysql_*` (removed in PHP 7) alongside `mysqli_*` in the same files |
| Dead code | `*_edit`, `*_edit1`, `*_edit2`, `purchase_add_old`, `purchase_add_old12`, `ss.php`, `sss.php` — multiple generations of the same page |
| No validation | Dates parsed with `strtotime()` on raw input; numbers coerced by luck |
| Data duplication | `stock_*` and `acc_*` table families implement the same concepts twice |
| Mutable balance columns | `bank_account.f_amount`, `customer_details.balance`, `supplier_details.balance` edited in place from many pages — guaranteed to drift |
| Presentation/logic coupling | HTML, SQL and business rules in one file per screen |

## Running the legacy app (reference only)

Requires PHP 5.x and MySQL 5.5. The schema dump is `legacy/db/livepros_mobile.sql`
(database `livepros_mobile`), and `legacy/db.php` expects database
`livepros_mobile_new` on `localhost` with user `root` and no password.

```
mysql -u root -p < legacy/db/livepros_mobile.sql
php -S localhost:8080 -t legacy
```

Expect fatal errors on any PHP 7+ runtime because of the `mysql_query()` family.

## Migration path

The tables that carry real business meaning and their modern destinations are
listed in the root `README.md` ("Legacy → modern mapping"). A migration script
would read from `stock_entries`, `stock_sales`, `transactions`, `supplier_details`,
`customer_details` and `salesman_details` and write into the entity tables in
`src/lib/db/schema.ts`, hashing passwords with bcrypt during the import.
