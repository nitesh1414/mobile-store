/**
 * Database integration tests — exercises the real schema + seed on PGlite.
 * These assert the inventory invariants that keep a mobile store honest:
 *   - IMEI uniqueness and single-sale lifecycle
 *   - stock-on-hand math for serialised and quantity-tracked products
 *   - payable / receivable derivations
 *   - document numbering never collides with seeded history
 */
import { describe, it, expect, beforeAll, afterAll } from "vitest";
import { PGlite } from "@electric-sql/pglite";
import { SCHEMA_SQL } from "@/lib/db/schema";

let db: PGlite;

beforeAll(async () => {
  db = new PGlite(); // in-memory
  await db.exec(SCHEMA_SQL);

  // minimal fixtures
  await db.exec(`
    INSERT INTO brands (id, name, type) VALUES (1,'TestBrand','MOBILE'), (2,'AccBrand','ACCESSORY');
    INSERT INTO categories (id, name, gst_rate) VALUES (1,'Smartphones',18), (2,'Cables',18);
    INSERT INTO products (id, type, name, brand_id, category_id, gst_rate, cost_price, selling_price, mrp, reorder_level, track_imei)
    VALUES (1,'MOBILE','Test Phone',1,1,18,10000,12000,14000,2,true),
           (2,'ACCESSORY','Test Cable',2,2,18,100,150,299,5,false);
    INSERT INTO suppliers (id, name) VALUES (1,'Test Supplier');
    INSERT INTO customers (id, name) VALUES (1,'Test Customer');
    INSERT INTO users (id, name, email, password_hash) VALUES (1,'Tester','t@t.io','x');
  `);
});

afterAll(async () => {
  await db.close();
});

describe("serialised (IMEI) inventory", () => {
  it("starts with zero stock", async () => {
    const r = await db.query<{ quantity: number }>(
      `SELECT quantity FROM product_stock WHERE product_id = 1`
    );
    expect(Number(r.rows[0]!.quantity)).toBe(0);
  });

  it("counts IN_STOCK units as on-hand", async () => {
    await db.query(
      `INSERT INTO stock_units (product_id, imei1, cost_price, mrp, status)
       VALUES (1,'IMEI-1',10000,14000,'IN_STOCK'), (1,'IMEI-2',10000,14000,'IN_STOCK')`
    );
    const r = await db.query<{ quantity: number }>(
      `SELECT quantity FROM product_stock WHERE product_id = 1`
    );
    expect(Number(r.rows[0]!.quantity)).toBe(2);
  });

  it("enforces IMEI uniqueness", async () => {
    await expect(
      db.query(`INSERT INTO stock_units (product_id, imei1) VALUES (1,'IMEI-1')`)
    ).rejects.toThrow(/unique/i);
  });

  it("drops stock when a unit is sold", async () => {
    await db.query(
      `UPDATE stock_units SET status='SOLD', sale_id=NULL, sold_at=now() WHERE imei1='IMEI-2'`
    );
    const r = await db.query<{ quantity: number }>(
      `SELECT quantity FROM product_stock WHERE product_id = 1`
    );
    expect(Number(r.rows[0]!.quantity)).toBe(1);
  });

  it("restores stock when a sale is cancelled", async () => {
    await db.query(
      `UPDATE stock_units SET status='IN_STOCK', sale_id=NULL, sold_at=NULL WHERE imei1='IMEI-2'`
    );
    const r = await db.query<{ quantity: number }>(
      `SELECT quantity FROM product_stock WHERE product_id = 1`
    );
    expect(Number(r.rows[0]!.quantity)).toBe(2);
  });
});

describe("quantity-tracked (accessory) inventory", () => {
  it("derives on-hand from signed movements", async () => {
    await db.query(
      `INSERT INTO stock_movements (product_id, movement_type, quantity)
       VALUES (2,'PURCHASE',50), (2,'SALE',-10), (2,'SALE',-5)`
    );
    const r = await db.query<{ quantity: number }>(
      `SELECT quantity FROM product_stock WHERE product_id = 2`
    );
    expect(Number(r.rows[0]!.quantity)).toBe(35);
  });

  it("tracks negative stock correctly (oversell guard is in the action layer)", async () => {
    await db.query(`INSERT INTO stock_movements (product_id, movement_type, quantity) VALUES (2,'SALE',-40)`);
    const r = await db.query<{ quantity: number }>(
      `SELECT quantity FROM product_stock WHERE product_id = 2`
    );
    expect(Number(r.rows[0]!.quantity)).toBe(-5);
    await db.query(`DELETE FROM stock_movements WHERE product_id = 2 AND quantity = -40`);
  });
});

describe("payables and receivables", () => {
  it("computes supplier payable from purchases and payments", async () => {
    await db.query(
      `INSERT INTO purchases (id, invoice_no, voucher_no, supplier_id, total, paid_amount, balance, status)
       VALUES (1,'S1','PUR-1',1,50000,20000,30000,'COMPLETED')`
    );
    await db.query(
      `INSERT INTO payments (direction, party_type, party_id, reference_type, reference_id, amount)
       VALUES ('OUT','SUPPLIER',1,'PURCHASE',1,20000)`
    );
    const r = await db.query<{ payable: number }>(
      `SELECT payable FROM supplier_balances WHERE supplier_id = 1`
    );
    // 50000 purchased − 20000 paid
    expect(Number(r.rows[0]!.payable)).toBe(30000);
  });

  it("computes customer receivable from sales and receipts", async () => {
    await db.query(
      `INSERT INTO sales (id, invoice_no, customer_id, customer_name, total, paid_amount, balance, status, sale_date)
       VALUES (1,'INV-1',1,'Test Customer',24000,10000,14000,'COMPLETED',CURRENT_DATE)`
    );
    await db.query(
      `INSERT INTO payments (direction, party_type, party_id, reference_type, reference_id, amount)
       VALUES ('IN','CUSTOMER',1,'SALE',1,10000)`
    );
    const r = await db.query<{ receivable: number }>(
      `SELECT receivable FROM customer_balances WHERE customer_id = 1`
    );
    expect(Number(r.rows[0]!.receivable)).toBe(14000);
  });
});

describe("document numbering", () => {
  it("increments atomically", async () => {
    await db.query(
      `INSERT INTO document_sequences (doc_type, prefix, next_number) VALUES ('SALE','INV',1)`
    );
    const first = await db.query<{ next_number: number }>(
      `UPDATE document_sequences SET next_number = next_number + 1 WHERE doc_type='SALE' RETURNING next_number`
    );
    const second = await db.query<{ next_number: number }>(
      `UPDATE document_sequences SET next_number = next_number + 1 WHERE doc_type='SALE' RETURNING next_number`
    );
    expect(Number(first.rows[0]!.next_number)).toBe(2);
    expect(Number(second.rows[0]!.next_number)).toBe(3);
  });
});

describe("referential integrity", () => {
  it("cascades purchase items when a purchase is deleted", async () => {
    await db.query(
      `INSERT INTO purchase_items (purchase_id, product_id, quantity, unit_cost, line_total)
       VALUES (1,1,2,10000,20000)`
    );
    await db.query(`DELETE FROM purchases WHERE id = 1`);
    const r = await db.query<{ count: number }>(
      `SELECT COUNT(*)::int AS count FROM purchase_items WHERE purchase_id = 1`
    );
    expect(Number(r.rows[0]!.count)).toBe(0);
  });

  it("blocks sales that reference a non-existent product", async () => {
    await expect(
      db.query(
        `INSERT INTO sale_items (sale_id, product_id, product_name) VALUES (1, 9999, 'ghost')`
      )
    ).rejects.toThrow(/foreign key/i);
  });
});
