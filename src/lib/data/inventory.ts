import { getDb } from "@/lib/db";
import { num } from "@/lib/utils";

export type ListParams = {
  q?: string;
  page?: number;
  perPage?: number;
  status?: string;
  type?: string;
  sort?: string;
};

export function paginate(params: ListParams) {
  const page = Math.max(1, params.page ?? 1);
  const perPage = Math.min(100, Math.max(5, params.perPage ?? 15));
  return { page, perPage, offset: (page - 1) * perPage };
}

/* ------------------------------------------------------------------ */
/* Products                                                           */
/* ------------------------------------------------------------------ */
export type ProductRow = {
  id: number;
  type: string;
  name: string;
  model_no: string | null;
  sku: string | null;
  barcode: string | null;
  hsn_code: string | null;
  gst_rate: number;
  cost_price: number;
  selling_price: number;
  mrp: number;
  reorder_level: number;
  track_imei: boolean;
  status: string;
  brand: string | null;
  brand_id: number | null;
  category: string | null;
  category_id: number | null;
  quantity: number;
  description: string | null;
};

export async function listProducts(params: ListParams & { brandId?: number; categoryId?: number }) {
  const db = await getDb();
  const { page, perPage, offset } = paginate(params);
  const where: string[] = ["1=1"];
  const args: unknown[] = [];

  if (params.q) {
    args.push(`%${params.q}%`);
    where.push(`(p.name ILIKE $${args.length} OR p.model_no ILIKE $${args.length}
      OR p.sku ILIKE $${args.length} OR b.name ILIKE $${args.length}
      OR p.barcode ILIKE $${args.length})`);
  }
  if (params.type && params.type !== "ALL") {
    args.push(params.type);
    where.push(`p.type = $${args.length}`);
  }
  if (params.status && params.status !== "ALL") {
    args.push(params.status);
    where.push(`p.status = $${args.length}`);
  }
  if (params.brandId) {
    args.push(params.brandId);
    where.push(`p.brand_id = $${args.length}`);
  }
  if (params.categoryId) {
    args.push(params.categoryId);
    where.push(`p.category_id = $${args.length}`);
  }

  const whereSql = where.join(" AND ");

  const countRes = await db.query<{ count: string }>(
    `SELECT COUNT(*)::text AS count FROM products p
       LEFT JOIN brands b ON b.id = p.brand_id
       LEFT JOIN categories c ON c.id = p.category_id
      WHERE ${whereSql}`,
    args
  );
  const total = num(countRes.rows[0]?.count);

  const rows = await db.query<Record<string, unknown>>(
    `SELECT p.*, b.name AS brand, c.name AS category, ps.quantity
       FROM products p
       LEFT JOIN brands b ON b.id = p.brand_id
       LEFT JOIN categories c ON c.id = p.category_id
       LEFT JOIN product_stock ps ON ps.product_id = p.id
      WHERE ${whereSql}
      ORDER BY p.created_at DESC, p.id DESC
      LIMIT ${perPage} OFFSET ${offset}`,
    args
  );

  return {
    total,
    page,
    perPage,
    totalPages: Math.max(1, Math.ceil(total / perPage)),
    rows: rows.rows.map(mapProduct),
  };
}

function mapProduct(r: Record<string, unknown>): ProductRow {
  return {
    id: num(r.id),
    type: String(r.type),
    name: String(r.name),
    model_no: (r.model_no as string) ?? null,
    sku: (r.sku as string) ?? null,
    barcode: (r.barcode as string) ?? null,
    hsn_code: (r.hsn_code as string) ?? null,
    gst_rate: num(r.gst_rate),
    cost_price: num(r.cost_price),
    selling_price: num(r.selling_price),
    mrp: num(r.mrp),
    reorder_level: num(r.reorder_level),
    track_imei: Boolean(r.track_imei),
    status: String(r.status),
    brand: (r.brand as string) ?? null,
    brand_id: r.brand_id ? num(r.brand_id) : null,
    category: (r.category as string) ?? null,
    category_id: r.category_id ? num(r.category_id) : null,
    quantity: num(r.quantity),
    description: (r.description as string) ?? null,
  };
}

export async function getProduct(id: number) {
  const db = await getDb();
  const res = await db.query<Record<string, unknown>>(
    `SELECT p.*, b.name AS brand, c.name AS category, ps.quantity
       FROM products p
       LEFT JOIN brands b ON b.id = p.brand_id
       LEFT JOIN categories c ON c.id = p.category_id
       LEFT JOIN product_stock ps ON ps.product_id = p.id
      WHERE p.id = $1`,
    [id]
  );
  if (res.rows.length === 0) return null;
  return mapProduct(res.rows[0]!);
}

/* ------------------------------------------------------------------ */
/* Stock units (IMEI)                                                 */
/* ------------------------------------------------------------------ */
export async function listStockUnits(params: ListParams & { statusFilter?: string }) {
  const db = await getDb();
  const { page, perPage, offset } = paginate(params);
  const where: string[] = ["1=1"];
  const args: unknown[] = [];

  if (params.q) {
    args.push(`%${params.q}%`);
    where.push(`(su.imei1 ILIKE $${args.length} OR su.imei2 ILIKE $${args.length}
      OR su.serial_no ILIKE $${args.length} OR p.name ILIKE $${args.length})`);
  }
  if (params.statusFilter && params.statusFilter !== "ALL") {
    args.push(params.statusFilter);
    where.push(`su.status = $${args.length}`);
  }
  const whereSql = where.join(" AND ");

  const countRes = await db.query<{ count: string }>(
    `SELECT COUNT(*)::text AS count FROM stock_units su JOIN products p ON p.id = su.product_id WHERE ${whereSql}`,
    args
  );
  const total = num(countRes.rows[0]?.count);

  const rows = await db.query<Record<string, unknown>>(
    `SELECT su.id, su.imei1, su.imei2, su.serial_no, su.color, su.cost_price::text, su.mrp::text,
            su.status, to_char(su.created_at,'YYYY-MM-DD') AS added_on,
            to_char(su.sold_at,'YYYY-MM-DD') AS sold_on,
            p.id AS product_id, p.name AS product_name, b.name AS brand,
            s.invoice_no, s.id AS sale_id
       FROM stock_units su
       JOIN products p ON p.id = su.product_id
       LEFT JOIN brands b ON b.id = p.brand_id
       LEFT JOIN sales s ON s.id = su.sale_id
      WHERE ${whereSql}
      ORDER BY su.created_at DESC, su.id DESC
      LIMIT ${perPage} OFFSET ${offset}`,
    args
  );

  return {
    total,
    page,
    perPage,
    totalPages: Math.max(1, Math.ceil(total / perPage)),
    rows: rows.rows.map((r) => ({
      id: num(r.id),
      imei1: String(r.imei1),
      imei2: (r.imei2 as string) ?? null,
      serial_no: (r.serial_no as string) ?? null,
      color: (r.color as string) ?? null,
      cost_price: num(r.cost_price),
      mrp: num(r.mrp),
      status: String(r.status),
      added_on: (r.added_on as string) ?? null,
      sold_on: (r.sold_on as string) ?? null,
      product_id: num(r.product_id),
      product_name: String(r.product_name),
      brand: (r.brand as string) ?? null,
      invoice_no: (r.invoice_no as string) ?? null,
      sale_id: r.sale_id ? num(r.sale_id) : null,
    })),
  };
}

/* ------------------------------------------------------------------ */
/* Movements                                                          */
/* ------------------------------------------------------------------ */
export async function listMovements(params: ListParams) {
  const db = await getDb();
  const { page, perPage, offset } = paginate(params);
  const where: string[] = ["1=1"];
  const args: unknown[] = [];

  if (params.q) {
    args.push(`%${params.q}%`);
    where.push(`(p.name ILIKE $${args.length} OR b.name ILIKE $${args.length})`);
  }
  if (params.type && params.type !== "ALL") {
    args.push(params.type);
    where.push(`sm.movement_type = $${args.length}`);
  }
  const whereSql = where.join(" AND ");

  const countRes = await db.query<{ count: string }>(
    `SELECT COUNT(*)::text AS count FROM stock_movements sm
       JOIN products p ON p.id = sm.product_id
       LEFT JOIN brands b ON b.id = p.brand_id
      WHERE ${whereSql}`,
    args
  );
  const total = num(countRes.rows[0]?.count);

  const rows = await db.query<Record<string, unknown>>(
    `SELECT sm.id, sm.movement_type, sm.quantity, sm.unit_cost::text, sm.note,
            to_char(sm.created_at,'YYYY-MM-DD HH24:MI') AS created_at,
            p.name AS product_name, b.name AS brand
       FROM stock_movements sm
       JOIN products p ON p.id = sm.product_id
       LEFT JOIN brands b ON b.id = p.brand_id
      WHERE ${whereSql}
      ORDER BY sm.created_at DESC, sm.id DESC
      LIMIT ${perPage} OFFSET ${offset}`,
    args
  );

  return {
    total,
    page,
    perPage,
    totalPages: Math.max(1, Math.ceil(total / perPage)),
    rows: rows.rows.map((r) => ({
      id: num(r.id),
      movement_type: String(r.movement_type),
      quantity: num(r.quantity),
      unit_cost: num(r.unit_cost),
      note: (r.note as string) ?? null,
      created_at: String(r.created_at),
      product_name: String(r.product_name),
      brand: (r.brand as string) ?? null,
    })),
  };
}

/* ------------------------------------------------------------------ */
/* Low stock                                                          */
/* ------------------------------------------------------------------ */
export async function listLowStock() {
  const db = await getDb();
  const res = await db.query<Record<string, unknown>>(
    `SELECT p.id, p.name, p.type, p.reorder_level, ps.quantity, p.selling_price::text,
            b.name AS brand, c.name AS category,
            (SELECT COUNT(*)::int FROM stock_units su
              WHERE su.product_id = p.id AND su.status='SOLD') AS sold_last
       FROM product_stock ps
       JOIN products p ON p.id = ps.product_id
       LEFT JOIN brands b ON b.id = p.brand_id
       LEFT JOIN categories c ON c.id = p.category_id
      WHERE ps.quantity <= p.reorder_level AND p.status='ACTIVE'
      ORDER BY (ps.quantity - p.reorder_level) ASC, ps.quantity ASC`
  );
  return res.rows.map((r) => ({
    id: num(r.id),
    name: String(r.name),
    type: String(r.type),
    reorder_level: num(r.reorder_level),
    quantity: num(r.quantity),
    selling_price: num(r.selling_price),
    brand: (r.brand as string) ?? null,
    category: (r.category as string) ?? null,
  }));
}

/* ------------------------------------------------------------------ */
/* Master data lookups                                                */
/* ------------------------------------------------------------------ */
export async function listBrands(type?: "MOBILE" | "ACCESSORY") {
  const db = await getDb();
  const res = await db.query<Record<string, unknown>>(
    type
      ? `SELECT b.*, (SELECT COUNT(*)::int FROM products p WHERE p.brand_id = b.id) AS products
           FROM brands b WHERE b.type = $1 ORDER BY b.name`
      : `SELECT b.*, (SELECT COUNT(*)::int FROM products p WHERE p.brand_id = b.id) AS products
           FROM brands b ORDER BY b.name`,
    type ? [type] : []
  );
  return res.rows.map((r) => ({
    id: num(r.id),
    name: String(r.name),
    type: String(r.type),
    description: (r.description as string) ?? null,
    support_phone: (r.support_phone as string) ?? null,
    support_address: (r.support_address as string) ?? null,
    status: String(r.status),
    products: num(r.products),
  }));
}

export async function listCategories() {
  const db = await getDb();
  const res = await db.query<Record<string, unknown>>(
    `SELECT c.*, (SELECT COUNT(*)::int FROM products p WHERE p.category_id = c.id) AS products
       FROM categories c ORDER BY c.name`
  );
  return res.rows.map((r) => ({
    id: num(r.id),
    name: String(r.name),
    description: (r.description as string) ?? null,
    hsn_code: (r.hsn_code as string) ?? null,
    gst_rate: num(r.gst_rate),
    status: String(r.status),
    products: num(r.products),
  }));
}

export async function productOptions() {
  const db = await getDb();
  const res = await db.query<Record<string, unknown>>(
    `SELECT p.id, p.name, p.type, p.sku, p.model_no, p.gst_rate::text, p.cost_price::text,
            p.selling_price::text, p.mrp::text, p.track_imei, p.barcode,
            b.name AS brand, ps.quantity,
            (SELECT COUNT(*)::int FROM stock_units su WHERE su.product_id = p.id AND su.status='IN_STOCK') AS units
       FROM products p
       LEFT JOIN brands b ON b.id = p.brand_id
       LEFT JOIN product_stock ps ON ps.product_id = p.id
      WHERE p.status = 'ACTIVE'
      ORDER BY p.type, p.name`
  );
  return res.rows.map((r) => ({
    id: num(r.id),
    name: String(r.name),
    type: String(r.type),
    sku: (r.sku as string) ?? null,
    model_no: (r.model_no as string) ?? null,
    gst_rate: num(r.gst_rate),
    cost_price: num(r.cost_price),
    selling_price: num(r.selling_price),
    mrp: num(r.mrp),
    track_imei: Boolean(r.track_imei),
    barcode: (r.barcode as string) ?? null,
    brand: (r.brand as string) ?? null,
    quantity: num(r.quantity),
    units: num(r.units),
  }));
}

export type ProductOption = Awaited<ReturnType<typeof productOptions>>[number];
