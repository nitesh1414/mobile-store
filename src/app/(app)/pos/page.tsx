import { requireUser } from "@/lib/auth";
import { getDb } from "@/lib/db";
import { productOptions } from "@/lib/data/inventory";
import { POSClient } from "@/components/pos/pos-client";

export const metadata = { title: "Point of Sale" };
export const dynamic = "force-dynamic";

export default async function POSPage() {
  const user = await requireUser();
  const db = await getDb();

  const [products, customers, finance, inStockUnits] = await Promise.all([
    productOptions(),
    db.query<{ id: number; name: string; phone: string | null }>(
      `SELECT id, name, phone FROM customers WHERE status='ACTIVE' ORDER BY name`
    ),
    db.query<{ id: number; name: string }>(
      `SELECT id, name FROM finance_companies WHERE status='ACTIVE' ORDER BY name`
    ),
    db.query<{
      id: number;
      product_id: number;
      imei1: string;
      imei2: string | null;
      color: string | null;
      mrp: string;
      cost_price: string;
      product_name: string;
      brand: string | null;
    }>(
      `SELECT su.id, su.product_id, su.imei1, su.imei2, su.color, su.mrp::text, su.cost_price::text,
              p.name AS product_name, b.name AS brand
         FROM stock_units su
         JOIN products p ON p.id = su.product_id
         LEFT JOIN brands b ON b.id = p.brand_id
        WHERE su.status = 'IN_STOCK'
        ORDER BY p.name, su.created_at`
    ),
  ]);

  return (
    <POSClient
      cashier={{ id: user.id, name: user.name }}
      products={products.filter((p) => p.quantity > 0 || p.type === "ACCESSORY")}
      units={inStockUnits.rows.map((u) => ({
        id: u.id,
        productId: u.product_id,
        imei1: u.imei1,
        imei2: u.imei2,
        color: u.color,
        mrp: Number(u.mrp),
        costPrice: Number(u.cost_price),
        productName: u.product_name,
        brand: u.brand,
      }))}
      customers={customers.rows}
      financeCompanies={finance.rows}
    />
  );
}
