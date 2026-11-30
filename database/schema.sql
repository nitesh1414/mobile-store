-- =============================================================================
--  MobiStock — Mobile Stock & Inventory Management
--  MySQL 8 schema (InnoDB / utf8mb4)
--
--  Written for MySQL 8.0+. Runs as-is on any LAMP host:
--      mysql -u root -p < database/schema.sql
--      mysql -u root -p mobistock < database/seed.sql
--
--  Design notes
--   * Every money column is DECIMAL(14,2) — never FLOAT — so totals reconcile.
--   * Stock is *always* derived from stock_units and stock_movements. There is
--     no mutable "quantity on hand" column to drift out of sync (the single
--     biggest flaw in the legacy application).
--   * Handset stock is tracked per IMEI; accessories are tracked per quantity.
--   * Every business document has a gap-free number from document_sequences.
--   * Balances (customer dues, supplier payables) are derived in views.
-- =============================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP VIEW  IF EXISTS v_customer_balances, v_supplier_balances, v_product_stock,
                     v_monthly_sales, v_dashboard_daily;
DROP TABLE IF EXISTS activity_log, sale_return_items, sale_returns, payments,
                     expenses, stock_movements, sale_items, sales, stock_units,
                     purchase_items, purchases, document_sequences, settings,
                     products, customers, suppliers, finance_companies,
                     categories, brands, users;

SET FOREIGN_KEY_CHECKS = 1;

-- -----------------------------------------------------------------------------
-- Identity & access
-- -----------------------------------------------------------------------------
CREATE TABLE users (
  id              INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  name            VARCHAR(120)    NOT NULL,
  email           VARCHAR(190)    NOT NULL,
  password_hash   VARCHAR(255)    NOT NULL,          -- password_hash(PASSWORD_BCRYPT)
  role            ENUM('admin','manager','cashier','technician') NOT NULL DEFAULT 'cashier',
  phone           VARCHAR(20)     NULL,
  is_active       TINYINT(1)      NOT NULL DEFAULT 1,
  last_login_at   DATETIME        NULL,
  created_at      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_email (email),
  KEY idx_users_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Catalogue
-- -----------------------------------------------------------------------------
CREATE TABLE brands (
  id          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  name        VARCHAR(80)   NOT NULL,
  created_at  DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_brands_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE categories (
  id          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  name        VARCHAR(80)   NOT NULL,
  kind        ENUM('handset','accessory','service') NOT NULL DEFAULT 'handset',
  created_at  DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_categories_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE products (
  id            INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  sku           VARCHAR(40)   NOT NULL,
  name          VARCHAR(160)  NOT NULL,
  brand_id      INT UNSIGNED  NULL,
  category_id   INT UNSIGNED  NULL,
  tracking      ENUM('imei','quantity') NOT NULL DEFAULT 'quantity',
  cost_price    DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  sale_price    DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  gst_rate      DECIMAL(5,2)  NOT NULL DEFAULT 18.00,
  hsn_code      VARCHAR(12)   NULL,
  low_stock_at  INT           NOT NULL DEFAULT 5,
  is_active     TINYINT(1)    NOT NULL DEFAULT 1,
  created_at    DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at    DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_products_sku (sku),
  KEY idx_products_category (category_id),
  KEY idx_products_brand (brand_id),
  CONSTRAINT fk_products_brand    FOREIGN KEY (brand_id)    REFERENCES brands(id)      ON DELETE SET NULL,
  CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Parties
-- -----------------------------------------------------------------------------
CREATE TABLE suppliers (
  id            INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  name          VARCHAR(160)  NOT NULL,
  contact_name  VARCHAR(120)  NULL,
  phone         VARCHAR(20)   NULL,
  email         VARCHAR(190)  NULL,
  gstin         VARCHAR(20)   NULL,
  address       VARCHAR(255)  NULL,
  city          VARCHAR(80)   NULL,
  is_active     TINYINT(1)    NOT NULL DEFAULT 1,
  created_at    DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_suppliers_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE customers (
  id            INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  name          VARCHAR(160)  NOT NULL,
  phone         VARCHAR(20)   NOT NULL,
  email         VARCHAR(190)  NULL,
  gstin         VARCHAR(20)   NULL,
  address       VARCHAR(255)  NULL,
  city          VARCHAR(80)   NULL,
  credit_limit  DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  is_active     TINYINT(1)    NOT NULL DEFAULT 1,
  created_at    DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_customers_phone (phone),
  KEY idx_customers_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE finance_companies (
  id          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  name        VARCHAR(120)  NOT NULL,
  interest    DECIMAL(5,2)  NOT NULL DEFAULT 0.00,   -- % per annum
  tenure_max  INT           NOT NULL DEFAULT 12,     -- months
  is_active   TINYINT(1)    NOT NULL DEFAULT 1,
  PRIMARY KEY (id),
  UNIQUE KEY uq_finance_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Stock in: purchases (per IMEI for handsets)
-- -----------------------------------------------------------------------------
CREATE TABLE purchases (
  id           INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  bill_no      VARCHAR(30)   NOT NULL,
  supplier_id  INT UNSIGNED  NOT NULL,
  bill_date    DATE          NOT NULL,
  subtotal     DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  gst_total    DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  total        DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  paid_amount  DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  status       ENUM('open','partial','paid','cancelled') NOT NULL DEFAULT 'open',
  notes        VARCHAR(255)  NULL,
  created_by   INT UNSIGNED  NULL,
  created_at   DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_purchases_bill (bill_no),
  KEY idx_purchases_supplier (supplier_id),
  KEY idx_purchases_date (bill_date),
  CONSTRAINT fk_purchases_supplier FOREIGN KEY (supplier_id) REFERENCES suppliers(id),
  CONSTRAINT fk_purchases_user     FOREIGN KEY (created_by)  REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE purchase_items (
  id            INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  purchase_id   INT UNSIGNED  NOT NULL,
  product_id    INT UNSIGNED  NOT NULL,
  qty           INT           NOT NULL DEFAULT 1,
  unit_cost     DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  gst_rate      DECIMAL(5,2)  NOT NULL DEFAULT 0.00,
  line_total    DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (id),
  KEY idx_pi_purchase (purchase_id),
  KEY idx_pi_product (product_id),
  CONSTRAINT fk_pi_purchase FOREIGN KEY (purchase_id) REFERENCES purchases(id) ON DELETE CASCADE,
  CONSTRAINT fk_pi_product  FOREIGN KEY (product_id)  REFERENCES products(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- One row per physical handset. Accessories never create rows here; they use
-- the quantity ledger below. `status` is the only mutable stock fact.
CREATE TABLE stock_units (
  id            INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  product_id    INT UNSIGNED  NOT NULL,
  imei1         VARCHAR(20)   NOT NULL,
  imei2         VARCHAR(20)   NULL,
  serial_no     VARCHAR(40)   NULL,
  purchase_id   INT UNSIGNED  NULL,
  cost_price    DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  status        ENUM('in_stock','sold','returned','damaged','reserved') NOT NULL DEFAULT 'in_stock',
  sale_id       INT UNSIGNED  NULL,
  received_at   DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  sold_at       DATETIME      NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_stock_units_imei (imei1),
  KEY idx_su_product (product_id),
  KEY idx_su_status (status),
  KEY idx_su_sale (sale_id),
  CONSTRAINT fk_su_product  FOREIGN KEY (product_id)  REFERENCES products(id),
  CONSTRAINT fk_su_purchase FOREIGN KEY (purchase_id) REFERENCES purchases(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Stock out: sales
-- -----------------------------------------------------------------------------
CREATE TABLE sales (
  id                 INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  invoice_no         VARCHAR(30)   NOT NULL,
  customer_id        INT UNSIGNED  NULL,
  sale_date          DATE          NOT NULL,
  subtotal           DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  discount           DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  gst_total          DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  total              DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  paid_amount        DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  payment_mode       ENUM('cash','upi','card','bank','credit','emi') NOT NULL DEFAULT 'cash',
  status             ENUM('completed','cancelled','returned') NOT NULL DEFAULT 'completed',
  is_emi             TINYINT(1)    NOT NULL DEFAULT 0,
  finance_company_id INT UNSIGNED  NULL,
  emi_down_payment   DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  emi_months         INT           NOT NULL DEFAULT 0,
  emi_amount         DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  notes              VARCHAR(255)  NULL,
  created_by         INT UNSIGNED  NULL,
  created_at         DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_sales_invoice (invoice_no),
  KEY idx_sales_customer (customer_id),
  KEY idx_sales_date (sale_date),
  KEY idx_sales_status (status),
  CONSTRAINT fk_sales_customer FOREIGN KEY (customer_id)        REFERENCES customers(id)         ON DELETE SET NULL,
  CONSTRAINT fk_sales_finance  FOREIGN KEY (finance_company_id) REFERENCES finance_companies(id) ON DELETE SET NULL,
  CONSTRAINT fk_sales_user     FOREIGN KEY (created_by)         REFERENCES users(id)             ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE sale_items (
  id           INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  sale_id      INT UNSIGNED  NOT NULL,
  product_id   INT UNSIGNED  NOT NULL,
  stock_unit_id INT UNSIGNED NULL,        -- set for IMEI-tracked handsets
  description  VARCHAR(200)  NULL,        -- free text for one-off lines
  qty          INT           NOT NULL DEFAULT 1,
  unit_price   DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  discount     DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  gst_rate     DECIMAL(5,2)  NOT NULL DEFAULT 0.00,
  line_total   DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (id),
  KEY idx_si_sale (sale_id),
  KEY idx_si_product (product_id),
  CONSTRAINT fk_si_sale   FOREIGN KEY (sale_id)    REFERENCES sales(id) ON DELETE CASCADE,
  CONSTRAINT fk_si_product FOREIGN KEY (product_id) REFERENCES products(id),
  CONSTRAINT fk_si_unit   FOREIGN KEY (stock_unit_id) REFERENCES stock_units(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Quantity ledger for accessories (and an audit trail for handsets)
-- -----------------------------------------------------------------------------
CREATE TABLE stock_movements (
  id           INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  product_id   INT UNSIGNED  NOT NULL,
  stock_unit_id INT UNSIGNED NULL,
  qty_change   INT           NOT NULL,          -- +in / -out
  reason       ENUM('purchase','sale','return','adjustment','damage','opening') NOT NULL,
  ref_type     VARCHAR(20)   NULL,              -- 'purchase' | 'sale' | 'return'
  ref_id       INT UNSIGNED  NULL,
  note         VARCHAR(255)  NULL,
  created_by   INT UNSIGNED  NULL,
  created_at   DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_sm_product (product_id),
  KEY idx_sm_created (created_at),
  KEY idx_sm_ref (ref_type, ref_id),
  CONSTRAINT fk_sm_product FOREIGN KEY (product_id) REFERENCES products(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Money
-- -----------------------------------------------------------------------------
CREATE TABLE payments (
  id            INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  party_type    ENUM('customer','supplier') NOT NULL,
  party_id      INT UNSIGNED  NOT NULL,
  sale_id       INT UNSIGNED  NULL,
  purchase_id   INT UNSIGNED  NULL,
  amount        DECIMAL(14,2) NOT NULL,
  method        ENUM('cash','upi','card','bank','cheque') NOT NULL DEFAULT 'cash',
  reference     VARCHAR(60)   NULL,
  paid_at       DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by    INT UNSIGNED  NULL,
  PRIMARY KEY (id),
  KEY idx_pay_party (party_type, party_id),
  KEY idx_pay_sale (sale_id),
  KEY idx_pay_purchase (purchase_id),
  CONSTRAINT fk_pay_sale     FOREIGN KEY (sale_id)     REFERENCES sales(id)     ON DELETE CASCADE,
  CONSTRAINT fk_pay_purchase FOREIGN KEY (purchase_id) REFERENCES purchases(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE expenses (
  id           INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  category     ENUM('rent','salary','electricity','internet','marketing','transport','maintenance','misc') NOT NULL DEFAULT 'misc',
  description  VARCHAR(200)  NOT NULL,
  amount       DECIMAL(14,2) NOT NULL,
  paid_at      DATE          NOT NULL,
  method       ENUM('cash','upi','card','bank') NOT NULL DEFAULT 'cash',
  reference    VARCHAR(60)   NULL,
  created_by   INT UNSIGNED  NULL,
  created_at   DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_exp_paid (paid_at),
  KEY idx_exp_cat (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Returns
-- -----------------------------------------------------------------------------
CREATE TABLE sale_returns (
  id           INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  return_no    VARCHAR(30)   NOT NULL,
  sale_id      INT UNSIGNED  NOT NULL,
  return_date  DATE          NOT NULL,
  reason       VARCHAR(200)  NULL,
  refund_amount DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  restock      TINYINT(1)    NOT NULL DEFAULT 1,
  created_by   INT UNSIGNED  NULL,
  created_at   DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_returns_no (return_no),
  KEY idx_ret_sale (sale_id),
  CONSTRAINT fk_ret_sale FOREIGN KEY (sale_id) REFERENCES sales(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE sale_return_items (
  id             INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  return_id      INT UNSIGNED  NOT NULL,
  sale_item_id   INT UNSIGNED  NOT NULL,
  qty            INT           NOT NULL DEFAULT 1,
  amount         DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (id),
  KEY idx_sri_return (return_id),
  CONSTRAINT fk_sri_return FOREIGN KEY (return_id)    REFERENCES sale_returns(id) ON DELETE CASCADE,
  CONSTRAINT fk_sri_item   FOREIGN KEY (sale_item_id) REFERENCES sale_items(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Infrastructure
-- -----------------------------------------------------------------------------
CREATE TABLE document_sequences (
  doc_type   VARCHAR(20)   NOT NULL,
  prefix     VARCHAR(10)   NOT NULL,
  next_no    INT UNSIGNED  NOT NULL DEFAULT 1,
  updated_at DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (doc_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE settings (
  `key`      VARCHAR(60)   NOT NULL,
  `value`    VARCHAR(255)  NOT NULL,
  updated_at DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE activity_log (
  id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id     INT UNSIGNED    NULL,
  action      VARCHAR(40)     NOT NULL,
  entity      VARCHAR(40)     NOT NULL,
  entity_id   INT UNSIGNED    NULL,
  summary     VARCHAR(255)    NULL,
  ip          VARCHAR(45)     NULL,
  created_at  DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_log_created (created_at),
  KEY idx_log_entity (entity, entity_id),
  CONSTRAINT fk_log_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================================================
--  Derived views — the only way the app reads balances and stock levels
-- =============================================================================

-- Units on hand: IMEI handsets counted from stock_units, accessories summed
-- from the movement ledger. One row per product, plus a healthy flag.
CREATE VIEW v_product_stock AS
SELECT
  p.id                                                       AS product_id,
  p.sku,
  p.name,
  p.tracking,
  p.low_stock_at,
  p.cost_price,
  p.sale_price,
  COALESCE(h.handset_qty, 0)                                 AS handset_qty,
  COALESCE(q.qty, 0)                                         AS qty_on_hand,
  CASE
    WHEN p.tracking = 'imei'      THEN COALESCE(h.handset_qty, 0)
    ELSE COALESCE(q.qty, 0)
  END                                                        AS stock,
  CASE
    WHEN p.tracking = 'imei'
         AND COALESCE(h.handset_qty, 0) <= p.low_stock_at THEN 1
    WHEN p.tracking = 'quantity'
         AND COALESCE(q.qty, 0) <= p.low_stock_at         THEN 1
    ELSE 0
  END                                                        AS is_low
FROM products p
LEFT JOIN (
  SELECT product_id, COUNT(*) AS handset_qty
  FROM stock_units
  WHERE status = 'in_stock'
  GROUP BY product_id
) h ON h.product_id = p.id
LEFT JOIN (
  SELECT product_id, SUM(qty_change) AS qty
  FROM stock_movements
  GROUP BY product_id
) q ON q.product_id = p.id;

-- What each customer still owes, including EMI balance.
CREATE VIEW v_customer_balances AS
SELECT
  c.id                                                       AS customer_id,
  c.name,
  c.phone,
  COALESCE(s.sales_total, 0)                                 AS lifetime_sales,
  COALESCE(s.paid_total, 0)                                  AS paid_total,
  COALESCE(s.sales_total, 0) - COALESCE(s.paid_total, 0)     AS outstanding
FROM customers c
LEFT JOIN (
  SELECT
    customer_id,
    SUM(CASE WHEN status <> 'cancelled' THEN total ELSE 0 END)         AS sales_total,
    SUM(CASE WHEN status <> 'cancelled' THEN paid_amount ELSE 0 END)   AS paid_total
  FROM sales
  GROUP BY customer_id
) s ON s.customer_id = c.id;

-- What the shop still owes each supplier.
CREATE VIEW v_supplier_balances AS
SELECT
  sup.id                                                     AS supplier_id,
  sup.name,
  COALESCE(p.purchase_total, 0)                              AS lifetime_purchases,
  COALESCE(p.paid_total, 0)                                  AS paid_total,
  COALESCE(p.purchase_total, 0) - COALESCE(p.paid_total, 0)  AS payable
FROM suppliers sup
LEFT JOIN (
  SELECT
    supplier_id,
    SUM(CASE WHEN status <> 'cancelled' THEN total ELSE 0 END)        AS purchase_total,
    SUM(CASE WHEN status <> 'cancelled' THEN paid_amount ELSE 0 END)  AS paid_total
  FROM purchases
  GROUP BY supplier_id
) p ON p.supplier_id = sup.id;

-- Month-by-month revenue, margin and spend.
CREATE VIEW v_monthly_sales AS
SELECT
  DATE_FORMAT(s.sale_date, '%Y-%m')                          AS ym,
  COUNT(*)                                                   AS invoices,
  SUM(s.total)                                               AS revenue,
  SUM(s.gst_total)                                           AS gst,
  SUM(s.paid_amount)                                         AS collected
FROM sales s
WHERE s.status <> 'cancelled'
GROUP BY DATE_FORMAT(s.sale_date, '%Y-%m');

-- Daily till: the dashboard "today" tiles read this.
CREATE VIEW v_dashboard_daily AS
SELECT
  s.sale_date                                                AS day,
  COUNT(*)                                                   AS invoices,
  SUM(s.total)                                               AS revenue,
  SUM(s.paid_amount)                                         AS collected,
  SUM(CASE WHEN s.is_emi = 1 THEN 1 ELSE 0 END)              AS emi_count
FROM sales s
WHERE s.status <> 'cancelled'
GROUP BY s.sale_date;
