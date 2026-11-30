/**
 * MobiStock — database schema
 * ------------------------------------------------------------
 * A normalised PostgreSQL schema for a modern mobile store ERP:
 * serialised handset inventory (IMEI), accessories stock ledger,
 * purchasing, POS sales, payments, expenses, GST and audit trail.
 */

export const SCHEMA_SQL = /* sql */ `
CREATE TABLE IF NOT EXISTS _meta (
  key   text PRIMARY KEY,
  value text NOT NULL
);

CREATE TABLE IF NOT EXISTS users (
  id            serial PRIMARY KEY,
  name          text NOT NULL,
  email         text NOT NULL UNIQUE,
  password_hash text NOT NULL,
  role          text NOT NULL DEFAULT 'CASHIER'
                CHECK (role IN ('ADMIN','MANAGER','CASHIER')),
  phone         text,
  address       text,
  joining_date  date,
  salary        numeric(12,2) NOT NULL DEFAULT 0,
  status        text NOT NULL DEFAULT 'ACTIVE'
                CHECK (status IN ('ACTIVE','INACTIVE')),
  last_login_at timestamptz,
  created_at    timestamptz NOT NULL DEFAULT now()
);

CREATE TABLE IF NOT EXISTS brands (
  id              serial PRIMARY KEY,
  name            text NOT NULL UNIQUE,
  type            text NOT NULL DEFAULT 'MOBILE'
                  CHECK (type IN ('MOBILE','ACCESSORY')),
  description     text,
  support_phone   text,
  support_address text,
  status          text NOT NULL DEFAULT 'ACTIVE',
  created_at      timestamptz NOT NULL DEFAULT now()
);

CREATE TABLE IF NOT EXISTS categories (
  id          serial PRIMARY KEY,
  name        text NOT NULL UNIQUE,
  description text,
  hsn_code    text,
  gst_rate    numeric(5,2) NOT NULL DEFAULT 18,
  status      text NOT NULL DEFAULT 'ACTIVE',
  created_at  timestamptz NOT NULL DEFAULT now()
);

CREATE TABLE IF NOT EXISTS products (
  id            serial PRIMARY KEY,
  type          text NOT NULL DEFAULT 'MOBILE'
                CHECK (type IN ('MOBILE','ACCESSORY')),
  name          text NOT NULL,
  brand_id      integer REFERENCES brands(id) ON DELETE SET NULL,
  category_id   integer REFERENCES categories(id) ON DELETE SET NULL,
  model_no      text,
  sku           text UNIQUE,
  barcode       text,
  hsn_code      text,
  gst_rate      numeric(5,2) NOT NULL DEFAULT 18,
  cost_price    numeric(12,2) NOT NULL DEFAULT 0,
  selling_price numeric(12,2) NOT NULL DEFAULT 0,
  mrp           numeric(12,2) NOT NULL DEFAULT 0,
  reorder_level integer NOT NULL DEFAULT 3,
  track_imei    boolean NOT NULL DEFAULT true,
  description   text,
  status        text NOT NULL DEFAULT 'ACTIVE',
  created_at    timestamptz NOT NULL DEFAULT now()
);

CREATE TABLE IF NOT EXISTS suppliers (
  id              serial PRIMARY KEY,
  name            text NOT NULL,
  contact_person  text,
  phone           text,
  alt_phone       text,
  email           text,
  address         text,
  gstin           text,
  opening_balance numeric(14,2) NOT NULL DEFAULT 0,
  notes           text,
  status          text NOT NULL DEFAULT 'ACTIVE',
  created_at      timestamptz NOT NULL DEFAULT now()
);

CREATE TABLE IF NOT EXISTS customers (
  id              serial PRIMARY KEY,
  name            text NOT NULL,
  phone           text,
  alt_phone       text,
  email           text,
  address         text,
  dob             date,
  gstin           text,
  loyalty_points  integer NOT NULL DEFAULT 0,
  notes           text,
  status          text NOT NULL DEFAULT 'ACTIVE',
  created_at      timestamptz NOT NULL DEFAULT now()
);

CREATE TABLE IF NOT EXISTS finance_companies (
  id         serial PRIMARY KEY,
  name       text NOT NULL,
  status     text NOT NULL DEFAULT 'ACTIVE',
  created_at timestamptz NOT NULL DEFAULT now()
);

CREATE TABLE IF NOT EXISTS purchases (
  id             serial PRIMARY KEY,
  invoice_no     text NOT NULL,
  voucher_no     text NOT NULL,
  supplier_id    integer NOT NULL REFERENCES suppliers(id),
  purchase_date  date NOT NULL DEFAULT CURRENT_DATE,
  due_date       date,
  status         text NOT NULL DEFAULT 'COMPLETED'
                 CHECK (status IN ('DRAFT','COMPLETED','CANCELLED')),
  subtotal       numeric(14,2) NOT NULL DEFAULT 0,
  discount       numeric(14,2) NOT NULL DEFAULT 0,
  tax_amount     numeric(14,2) NOT NULL DEFAULT 0,
  total          numeric(14,2) NOT NULL DEFAULT 0,
  paid_amount    numeric(14,2) NOT NULL DEFAULT 0,
  balance        numeric(14,2) NOT NULL DEFAULT 0,
  payment_method text NOT NULL DEFAULT 'CASH',
  notes          text,
  created_by     integer REFERENCES users(id),
  created_at     timestamptz NOT NULL DEFAULT now()
);
CREATE UNIQUE INDEX IF NOT EXISTS purchases_voucher_no_idx ON purchases (voucher_no);

CREATE TABLE IF NOT EXISTS purchase_items (
  id            serial PRIMARY KEY,
  purchase_id   integer NOT NULL REFERENCES purchases(id) ON DELETE CASCADE,
  product_id    integer NOT NULL REFERENCES products(id),
  quantity      integer NOT NULL DEFAULT 1,
  unit_cost     numeric(12,2) NOT NULL DEFAULT 0,
  mrp           numeric(12,2) NOT NULL DEFAULT 0,
  gst_rate      numeric(5,2) NOT NULL DEFAULT 0,
  tax_amount    numeric(12,2) NOT NULL DEFAULT 0,
  discount      numeric(12,2) NOT NULL DEFAULT 0,
  line_total    numeric(14,2) NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS sales (
  id                 serial PRIMARY KEY,
  invoice_no         text NOT NULL UNIQUE,
  customer_id        integer REFERENCES customers(id) ON DELETE SET NULL,
  customer_name      text NOT NULL DEFAULT 'Walk-in Customer',
  customer_phone     text,
  salesman_id        integer REFERENCES users(id),
  sale_date          date NOT NULL DEFAULT CURRENT_DATE,
  due_date           date,
  status             text NOT NULL DEFAULT 'COMPLETED'
                     CHECK (status IN ('COMPLETED','CANCELLED','RETURNED','HELD')),
  subtotal           numeric(14,2) NOT NULL DEFAULT 0,
  discount           numeric(14,2) NOT NULL DEFAULT 0,
  tax_amount         numeric(14,2) NOT NULL DEFAULT 0,
  total              numeric(14,2) NOT NULL DEFAULT 0,
  paid_amount        numeric(14,2) NOT NULL DEFAULT 0,
  balance            numeric(14,2) NOT NULL DEFAULT 0,
  payment_method     text NOT NULL DEFAULT 'CASH',
  finance_company_id integer REFERENCES finance_companies(id) ON DELETE SET NULL,
  down_payment       numeric(12,2) NOT NULL DEFAULT 0,
  emi_amount         numeric(12,2) NOT NULL DEFAULT 0,
  emi_months         integer,
  notes              text,
  created_by         integer REFERENCES users(id),
  created_at         timestamptz NOT NULL DEFAULT now(),
  cancelled_at       timestamptz,
  cancel_reason      text
);
CREATE INDEX IF NOT EXISTS sales_date_idx ON sales (sale_date);
CREATE INDEX IF NOT EXISTS sales_customer_idx ON sales (customer_id);

CREATE TABLE IF NOT EXISTS stock_units (
  id               serial PRIMARY KEY,
  product_id       integer NOT NULL REFERENCES products(id),
  purchase_id      integer REFERENCES purchases(id) ON DELETE SET NULL,
  purchase_item_id integer REFERENCES purchase_items(id) ON DELETE SET NULL,
  supplier_id      integer REFERENCES suppliers(id) ON DELETE SET NULL,
  imei1            text NOT NULL,
  imei2            text,
  serial_no        text,
  color            text,
  battery_no       text,
  charger_no       text,
  cost_price       numeric(12,2) NOT NULL DEFAULT 0,
  mrp              numeric(12,2) NOT NULL DEFAULT 0,
  status           text NOT NULL DEFAULT 'IN_STOCK'
                   CHECK (status IN ('IN_STOCK','SOLD','RETURNED','DAMAGED','RESERVED')),
  sale_id          integer REFERENCES sales(id) ON DELETE SET NULL,
  sold_at          timestamptz,
  created_at       timestamptz NOT NULL DEFAULT now()
);
CREATE UNIQUE INDEX IF NOT EXISTS stock_units_imei1_idx ON stock_units (imei1);
CREATE INDEX IF NOT EXISTS stock_units_product_idx ON stock_units (product_id, status);

CREATE TABLE IF NOT EXISTS sale_items (
  id            serial PRIMARY KEY,
  sale_id       integer NOT NULL REFERENCES sales(id) ON DELETE CASCADE,
  product_id    integer NOT NULL REFERENCES products(id),
  stock_unit_id integer REFERENCES stock_units(id) ON DELETE SET NULL,
  product_name  text NOT NULL,
  imei          text,
  color         text,
  quantity      integer NOT NULL DEFAULT 1,
  unit_price    numeric(12,2) NOT NULL DEFAULT 0,
  cost_price    numeric(12,2) NOT NULL DEFAULT 0,
  discount      numeric(12,2) NOT NULL DEFAULT 0,
  gst_rate      numeric(5,2) NOT NULL DEFAULT 0,
  tax_amount    numeric(12,2) NOT NULL DEFAULT 0,
  line_total    numeric(14,2) NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS stock_movements (
  id             serial PRIMARY KEY,
  product_id     integer NOT NULL REFERENCES products(id),
  movement_type  text NOT NULL
                 CHECK (movement_type IN ('PURCHASE','SALE','RETURN_IN','RETURN_OUT','ADJUSTMENT','OPENING')),
  quantity       integer NOT NULL,
  unit_cost      numeric(12,2) NOT NULL DEFAULT 0,
  reference_type text,
  reference_id   integer,
  note           text,
  created_by     integer REFERENCES users(id),
  created_at     timestamptz NOT NULL DEFAULT now()
);
CREATE INDEX IF NOT EXISTS stock_movements_product_idx ON stock_movements (product_id);

CREATE TABLE IF NOT EXISTS payments (
  id             serial PRIMARY KEY,
  direction      text NOT NULL CHECK (direction IN ('IN','OUT')),
  party_type     text NOT NULL CHECK (party_type IN ('CUSTOMER','SUPPLIER','OTHER')),
  party_id       integer,
  reference_type text NOT NULL DEFAULT 'ON_ACCOUNT',
  reference_id   integer,
  amount         numeric(14,2) NOT NULL,
  method         text NOT NULL DEFAULT 'CASH',
  cheque_no      text,
  cheque_date    date,
  bank_name      text,
  note           text,
  created_by     integer REFERENCES users(id),
  created_at     timestamptz NOT NULL DEFAULT now()
);
CREATE INDEX IF NOT EXISTS payments_party_idx ON payments (party_type, party_id);

CREATE TABLE IF NOT EXISTS expenses (
  id           serial PRIMARY KEY,
  category     text NOT NULL,
  expense_date date NOT NULL DEFAULT CURRENT_DATE,
  amount       numeric(12,2) NOT NULL,
  method       text NOT NULL DEFAULT 'CASH',
  reference    text,
  note         text,
  created_by   integer REFERENCES users(id),
  created_at   timestamptz NOT NULL DEFAULT now()
);
CREATE INDEX IF NOT EXISTS expenses_date_idx ON expenses (expense_date);

CREATE TABLE IF NOT EXISTS sale_returns (
  id            serial PRIMARY KEY,
  sale_id       integer NOT NULL REFERENCES sales(id),
  return_date   date NOT NULL DEFAULT CURRENT_DATE,
  reason        text,
  total         numeric(14,2) NOT NULL DEFAULT 0,
  refund_amount numeric(14,2) NOT NULL DEFAULT 0,
  refund_method text NOT NULL DEFAULT 'CASH',
  created_by    integer REFERENCES users(id),
  created_at    timestamptz NOT NULL DEFAULT now()
);

CREATE TABLE IF NOT EXISTS sale_return_items (
  id            serial PRIMARY KEY,
  return_id     integer NOT NULL REFERENCES sale_returns(id) ON DELETE CASCADE,
  sale_item_id  integer NOT NULL REFERENCES sale_items(id),
  quantity      integer NOT NULL DEFAULT 1,
  amount        numeric(12,2) NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS settings (
  key   text PRIMARY KEY,
  value text
);

CREATE TABLE IF NOT EXISTS document_sequences (
  doc_type    text PRIMARY KEY,
  prefix      text NOT NULL,
  next_number integer NOT NULL DEFAULT 1
);

CREATE TABLE IF NOT EXISTS activity_log (
  id          serial PRIMARY KEY,
  user_id     integer,
  user_name   text,
  action      text NOT NULL,
  entity_type text,
  entity_id   integer,
  detail      text,
  created_at  timestamptz NOT NULL DEFAULT now()
);
CREATE INDEX IF NOT EXISTS activity_log_created_idx ON activity_log (created_at DESC);

/* Stock on hand for every product — serialised units for handsets,
   signed movement ledger for accessories. */
CREATE OR REPLACE VIEW product_stock AS
SELECT
  p.id AS product_id,
  CASE
    WHEN p.track_imei THEN (
      SELECT COUNT(*)::int FROM stock_units su
      WHERE su.product_id = p.id AND su.status = 'IN_STOCK'
    )
    ELSE COALESCE((
      SELECT SUM(sm.quantity)::int FROM stock_movements sm
      WHERE sm.product_id = p.id
    ), 0)
  END AS quantity
FROM products p;

CREATE OR REPLACE VIEW supplier_balances AS
SELECT
  s.id AS supplier_id,
  s.name,
  s.opening_balance
    + COALESCE((SELECT SUM(p.total) FROM purchases p
        WHERE p.supplier_id = s.id AND p.status = 'COMPLETED'), 0)
    - COALESCE((SELECT SUM(pm.amount) FROM payments pm
        WHERE pm.party_type = 'SUPPLIER' AND pm.party_id = s.id AND pm.direction = 'OUT'), 0)
  AS payable
FROM suppliers s;

CREATE OR REPLACE VIEW customer_balances AS
SELECT
  c.id AS customer_id,
  c.name,
  COALESCE((SELECT SUM(s.total) FROM sales s
      WHERE s.customer_id = c.id AND s.status = 'COMPLETED'), 0)
    - COALESCE((SELECT SUM(s.paid_amount) FROM sales s
      WHERE s.customer_id = c.id AND s.status = 'COMPLETED'), 0)
    - COALESCE((SELECT SUM(pm.amount) FROM payments pm
      WHERE pm.party_type = 'CUSTOMER' AND pm.party_id = c.id AND pm.direction = 'IN'
        AND pm.reference_type = 'ON_ACCOUNT'), 0)
  AS receivable
FROM customers c;
`;

export const DEFAULT_SETTINGS: Record<string, string> = {
  shop_name: "Bhawna Mobiles",
  shop_tagline: "Mobiles · Accessories · Service",
  shop_address: "Shop 12, Sitabuldi Main Road, Nagpur, Maharashtra 440012",
  shop_phone: "+91 98220 45120",
  shop_email: "care@bhawnamobiles.in",
  shop_gstin: "27ABCDE1234F1Z5",
  shop_upi: "bhawnamobiles@upi",
  invoice_footer: "Goods once sold will only be exchanged within 7 days with original invoice. Warranty as per manufacturer terms.",
  currency: "INR",
  low_stock_threshold: "3",
  default_gst: "18",
  enable_loyalty: "true",
  loyalty_percent: "1",
};
