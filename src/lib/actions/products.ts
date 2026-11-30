"use server";

import { revalidatePath } from "next/cache";
import { redirect } from "next/navigation";
import { getDb } from "@/lib/db";
import { requireRole } from "@/lib/auth";
import { productSchema, fieldErrors, type FieldErrors } from "@/lib/validation";
import { logActivity } from "@/lib/activity";

export type FormState = {
  ok?: boolean;
  errors?: FieldErrors;
  message?: string;
};

function parseProduct(formData: FormData) {
  return productSchema.safeParse({
    type: formData.get("type"),
    name: formData.get("name"),
    brand_id: formData.get("brand_id"),
    category_id: formData.get("category_id"),
    model_no: formData.get("model_no") ?? "",
    sku: formData.get("sku") ?? "",
    barcode: formData.get("barcode") ?? "",
    hsn_code: formData.get("hsn_code") ?? "",
    gst_rate: formData.get("gst_rate"),
    cost_price: formData.get("cost_price"),
    selling_price: formData.get("selling_price"),
    mrp: formData.get("mrp") ?? 0,
    reorder_level: formData.get("reorder_level") ?? 0,
    track_imei: formData.get("track_imei") === "on",
    description: formData.get("description") ?? "",
    status: formData.get("status") ?? "ACTIVE",
  });
}

export async function createProduct(_prev: FormState, formData: FormData): Promise<FormState> {
  const user = await requireRole("ADMIN", "MANAGER");
  const parsed = parseProduct(formData);
  if (!parsed.success) return { errors: fieldErrors(parsed.error) };
  const p = parsed.data;

  const db = await getDb();
  try {
    const res = await db.query<{ id: number }>(
      `INSERT INTO products (type, name, brand_id, category_id, model_no, sku, barcode, hsn_code,
         gst_rate, cost_price, selling_price, mrp, reorder_level, track_imei, description, status)
       VALUES ($1,$2,$3,$4,NULLIF($5,''),NULLIF($6,''),NULLIF($7,''),NULLIF($8,''),$9,$10,$11,$12,$13,$14,NULLIF($15,''),$16)
       RETURNING id`,
      [
        p.type,
        p.name,
        p.brand_id,
        p.category_id,
        p.model_no,
        p.sku,
        p.barcode,
        p.hsn_code,
        p.gst_rate,
        p.cost_price,
        p.selling_price,
        p.mrp,
        p.reorder_level,
        p.track_imei,
        p.description,
        p.status,
      ]
    );
    await logActivity(user, "CREATE", "PRODUCT", res.rows[0]!.id, `Added product ${p.name}`);
  } catch (error) {
    const msg = error instanceof Error ? error.message : "";
    if (msg.includes("products_sku_key")) return { errors: { sku: "This SKU is already used." } };
    return { message: "Could not save the product. Please check the details and retry." };
  }

  revalidatePath("/products");
  revalidatePath("/pos");
  redirect("/products?created=1");
}

export async function updateProduct(
  id: number,
  _prev: FormState,
  formData: FormData
): Promise<FormState> {
  const user = await requireRole("ADMIN", "MANAGER");
  const parsed = parseProduct(formData);
  if (!parsed.success) return { errors: fieldErrors(parsed.error) };
  const p = parsed.data;

  const db = await getDb();
  try {
    await db.query(
      `UPDATE products SET type=$1, name=$2, brand_id=$3, category_id=$4, model_no=NULLIF($5,''),
         sku=NULLIF($6,''), barcode=NULLIF($7,''), hsn_code=NULLIF($8,''), gst_rate=$9,
         cost_price=$10, selling_price=$11, mrp=$12, reorder_level=$13, track_imei=$14,
         description=NULLIF($15,''), status=$16
       WHERE id=$17`,
      [
        p.type,
        p.name,
        p.brand_id,
        p.category_id,
        p.model_no,
        p.sku,
        p.barcode,
        p.hsn_code,
        p.gst_rate,
        p.cost_price,
        p.selling_price,
        p.mrp,
        p.reorder_level,
        p.track_imei,
        p.description,
        p.status,
        id,
      ]
    );
    await logActivity(user, "UPDATE", "PRODUCT", id, `Updated product ${p.name}`);
  } catch (error) {
    const msg = error instanceof Error ? error.message : "";
    if (msg.includes("products_sku_key")) return { errors: { sku: "This SKU is already used." } };
    return { message: "Could not update the product." };
  }

  revalidatePath("/products");
  revalidatePath(`/products/${id}`);
  redirect("/products?updated=1");
}

export async function deleteProduct(id: number): Promise<void> {
  const user = await requireRole("ADMIN");
  const db = await getDb();
  const used = await db.query<{ count: string }>(
    `SELECT (
       (SELECT COUNT(*) FROM sale_items WHERE product_id = $1) +
       (SELECT COUNT(*) FROM stock_units WHERE product_id = $1) +
       (SELECT COUNT(*) FROM stock_movements WHERE product_id = $1)
     )::text AS count`,
    [id]
  );
  if (Number(used.rows[0]?.count) > 0) {
    await db.query(`UPDATE products SET status = 'INACTIVE' WHERE id = $1`, [id]);
    await logActivity(user, "UPDATE", "PRODUCT", id, "Archived product (has transaction history)");
  } else {
    await db.query(`DELETE FROM products WHERE id = $1`, [id]);
    await logActivity(user, "DELETE", "PRODUCT", id, "Deleted product");
  }
  revalidatePath("/products");
}
