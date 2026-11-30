"use server";

import { revalidatePath } from "next/cache";
import { redirect } from "next/navigation";
import { getDb } from "@/lib/db";
import { requireRole } from "@/lib/auth";
import { logActivity } from "@/lib/activity";
import {
  customerSchema,
  supplierSchema,
  brandSchema,
  categorySchema,
  expenseSchema,
  paymentSchema,
  staffSchema,
  fieldErrors,
  type FieldErrors,
} from "@/lib/validation";
import bcrypt from "bcryptjs";

export type FormState = { errors?: FieldErrors; message?: string };

/* ------------------------------- customers ------------------------------ */
export async function saveCustomer(
  id: number | null,
  _prev: FormState,
  formData: FormData
): Promise<FormState> {
  const user = await requireRole("ADMIN", "MANAGER", "CASHIER");
  const parsed = customerSchema.safeParse(Object.fromEntries(formData));
  if (!parsed.success) return { errors: fieldErrors(parsed.error) };
  const c = parsed.data;
  const db = await getDb();

  const args = [
    c.name,
    c.phone || null,
    c.alt_phone || null,
    c.email || null,
    c.address || null,
    c.dob || null,
    c.gstin || null,
    c.notes || null,
    c.status,
  ];

  if (id) {
    await db.query(
      `UPDATE customers SET name=$1, phone=$2, alt_phone=$3, email=$4, address=$5, dob=$6,
         gstin=$7, notes=$8, status=$9 WHERE id=$10`,
      [...args, id]
    );
    await logActivity(user, "UPDATE", "CUSTOMER", id, `Updated customer ${c.name}`);
  } else {
    const res = await db.query<{ id: number }>(
      `INSERT INTO customers (name, phone, alt_phone, email, address, dob, gstin, notes, status)
       VALUES ($1,$2,$3,$4,$5,$6,$7,$8,$9) RETURNING id`,
      args
    );
    await logActivity(user, "CREATE", "CUSTOMER", res.rows[0]!.id, `Added customer ${c.name}`);
  }
  revalidatePath("/customers");
  redirect(`/customers?${id ? "updated" : "created"}=1`);
}

/* ------------------------------- suppliers ------------------------------ */
export async function saveSupplier(
  id: number | null,
  _prev: FormState,
  formData: FormData
): Promise<FormState> {
  const user = await requireRole("ADMIN", "MANAGER");
  const parsed = supplierSchema.safeParse(Object.fromEntries(formData));
  if (!parsed.success) return { errors: fieldErrors(parsed.error) };
  const s = parsed.data;
  const db = await getDb();

  const args = [
    s.name,
    s.contact_person || null,
    s.phone || null,
    s.alt_phone || null,
    s.email || null,
    s.address || null,
    s.gstin || null,
    s.opening_balance,
    s.notes || null,
    s.status,
  ];

  if (id) {
    await db.query(
      `UPDATE suppliers SET name=$1, contact_person=$2, phone=$3, alt_phone=$4, email=$5,
         address=$6, gstin=$7, opening_balance=$8, notes=$9, status=$10 WHERE id=$11`,
      [...args, id]
    );
    await logActivity(user, "UPDATE", "SUPPLIER", id, `Updated supplier ${s.name}`);
  } else {
    const res = await db.query<{ id: number }>(
      `INSERT INTO suppliers (name, contact_person, phone, alt_phone, email, address, gstin,
         opening_balance, notes, status)
       VALUES ($1,$2,$3,$4,$5,$6,$7,$8,$9,$10) RETURNING id`,
      args
    );
    await logActivity(user, "CREATE", "SUPPLIER", res.rows[0]!.id, `Added supplier ${s.name}`);
  }
  revalidatePath("/suppliers");
  redirect(`/suppliers?${id ? "updated" : "created"}=1`);
}

/* -------------------------------- brands -------------------------------- */
export async function saveBrand(id: number | null, formData: FormData): Promise<{ ok: boolean; error?: string }> {
  const user = await requireRole("ADMIN");
  const parsed = brandSchema.safeParse(Object.fromEntries(formData));
  if (!parsed.success) return { ok: false, error: parsed.error.issues[0]?.message };
  const b = parsed.data;
  const db = await getDb();
  try {
    if (id) {
      await db.query(
        `UPDATE brands SET name=$1, type=$2, support_phone=$3, support_address=$4, description=$5, status=$6 WHERE id=$7`,
        [b.name, b.type, b.support_phone || null, b.support_address || null, b.description || null, b.status, id]
      );
    } else {
      const res = await db.query<{ id: number }>(
        `INSERT INTO brands (name, type, support_phone, support_address, description, status)
         VALUES ($1,$2,$3,$4,$5,$6) RETURNING id`,
        [b.name, b.type, b.support_phone || null, b.support_address || null, b.description || null, b.status]
      );
      await logActivity(user, "CREATE", "BRAND", res.rows[0]!.id, `Added brand ${b.name}`);
    }
    revalidatePath("/masters");
    return { ok: true };
  } catch {
    return { ok: false, error: "A brand with this name already exists." };
  }
}

/* ------------------------------ categories ------------------------------ */
export async function saveCategory(id: number | null, formData: FormData): Promise<{ ok: boolean; error?: string }> {
  await requireRole("ADMIN");
  const parsed = categorySchema.safeParse(Object.fromEntries(formData));
  if (!parsed.success) return { ok: false, error: parsed.error.issues[0]?.message };
  const c = parsed.data;
  const db = await getDb();
  try {
    if (id) {
      await db.query(
        `UPDATE categories SET name=$1, description=$2, hsn_code=$3, gst_rate=$4, status=$5 WHERE id=$6`,
        [c.name, c.description || null, c.hsn_code || null, c.gst_rate, c.status, id]
      );
    } else {
      await db.query(
        `INSERT INTO categories (name, description, hsn_code, gst_rate, status) VALUES ($1,$2,$3,$4,$5)`,
        [c.name, c.description || null, c.hsn_code || null, c.gst_rate, c.status]
      );
    }
    revalidatePath("/masters");
    return { ok: true };
  } catch {
    return { ok: false, error: "A category with this name already exists." };
  }
}

/* -------------------------------- staff --------------------------------- */
export async function saveStaff(
  id: number | null,
  _prev: FormState,
  formData: FormData
): Promise<FormState> {
  const user = await requireRole("ADMIN");
  const parsed = staffSchema.safeParse(Object.fromEntries(formData));
  if (!parsed.success) return { errors: fieldErrors(parsed.error) };
  const s = parsed.data;
  const db = await getDb();

  try {
    if (id) {
      await db.query(
        `UPDATE users SET name=$1, email=$2, phone=$3, address=$4, role=$5, salary=$6,
           joining_date=$7, status=$8 WHERE id=$9`,
        [s.name, s.email.toLowerCase(), s.phone || null, s.address || null, s.role, s.salary,
         s.joining_date || null, s.status, id]
      );
      if (s.password) {
        const hash = await bcrypt.hash(s.password, 10);
        await db.query(`UPDATE users SET password_hash=$1 WHERE id=$2`, [hash, id]);
      }
      await logActivity(user, "UPDATE", "USER", id, `Updated staff ${s.name}`);
    } else {
      if (!s.password) return { errors: { password: "Set a password for the new staff member." } };
      const hash = await bcrypt.hash(s.password, 10);
      const res = await db.query<{ id: number }>(
        `INSERT INTO users (name, email, password_hash, role, phone, address, salary, joining_date, status)
         VALUES ($1,$2,$3,$4,$5,$6,$7,$8,$9) RETURNING id`,
        [s.name, s.email.toLowerCase(), hash, s.role, s.phone || null, s.address || null, s.salary,
         s.joining_date || null, s.status]
      );
      await logActivity(user, "CREATE", "USER", res.rows[0]!.id, `Added staff ${s.name}`);
    }
  } catch {
    return { errors: { email: "This email is already registered." } };
  }

  revalidatePath("/staff");
  redirect(`/staff?${id ? "updated" : "created"}=1`);
}

/* ------------------------------- expenses ------------------------------- */
export async function saveExpense(_prev: FormState, formData: FormData): Promise<FormState> {
  const user = await requireRole("ADMIN", "MANAGER");
  const parsed = expenseSchema.safeParse(Object.fromEntries(formData));
  if (!parsed.success) return { errors: fieldErrors(parsed.error) };
  const e = parsed.data;
  const db = await getDb();
  const res = await db.query<{ id: number }>(
    `INSERT INTO expenses (category, expense_date, amount, method, reference, note, created_by)
     VALUES ($1,$2,$3,$4,$5,$6,$7) RETURNING id`,
    [e.category, e.expense_date, e.amount, e.method, e.reference || null, e.note || null, user.id]
  );
  await logActivity(user, "CREATE", "EXPENSE", res.rows[0]!.id, `${e.category} expense ₹${e.amount}`);
  revalidatePath("/expenses");
  redirect("/expenses?created=1");
}

/* ------------------------------- payments ------------------------------- */
export async function recordPayment(_prev: FormState, formData: FormData): Promise<FormState> {
  const user = await requireRole("ADMIN", "MANAGER");
  const parsed = paymentSchema.safeParse(Object.fromEntries(formData));
  if (!parsed.success) return { errors: fieldErrors(parsed.error) };
  const p = parsed.data;

  if (p.party_type !== "OTHER" && !p.party_id) {
    return { errors: { party_id: "Select the party this payment belongs to." } };
  }

  const db = await getDb();
  const amount = p.direction === "OUT" ? p.amount : p.amount;

  const res = await db.query<{ id: number }>(
    `INSERT INTO payments (direction, party_type, party_id, reference_type, amount, method,
       cheque_no, cheque_date, bank_name, note, created_by)
     VALUES ($1,$2,$3,'ON_ACCOUNT',$4,$5,$6,$7,$8,$9,$10) RETURNING id`,
    [
      p.direction,
      p.party_type,
      p.party_id ?? null,
      amount,
      p.method,
      p.cheque_no || null,
      p.cheque_date || null,
      p.bank_name || null,
      p.note || null,
      user.id,
    ]
  );

  // settle oldest unpaid invoices automatically
  if (p.party_type === "CUSTOMER" && p.direction === "IN") {
    let remaining = amount;
    const dues = await db.query<{ id: number; balance: string }>(
      `SELECT id, balance::text FROM sales WHERE customer_id=$1 AND status='COMPLETED' AND balance > 0
        ORDER BY sale_date`,
      [p.party_id]
    );
    for (const row of dues.rows) {
      if (remaining <= 0) break;
      const applied = Math.min(remaining, Number(row.balance));
      await db.query(`UPDATE sales SET paid_amount = paid_amount + $1, balance = balance - $1 WHERE id = $2`, [
        applied,
        row.id,
      ]);
      remaining -= applied;
    }
  } else if (p.party_type === "SUPPLIER" && p.direction === "OUT") {
    let remaining = amount;
    const dues = await db.query<{ id: number; balance: string }>(
      `SELECT id, balance::text FROM purchases WHERE supplier_id=$1 AND status='COMPLETED' AND balance > 0
        ORDER BY purchase_date`,
      [p.party_id]
    );
    for (const row of dues.rows) {
      if (remaining <= 0) break;
      const applied = Math.min(remaining, Number(row.balance));
      await db.query(`UPDATE purchases SET paid_amount = paid_amount + $1, balance = balance - $1 WHERE id = $2`, [
        applied,
        row.id,
      ]);
      remaining -= applied;
    }
  }

  await logActivity(user, "CREATE", "PAYMENT", res.rows[0]!.id, `${p.direction === "IN" ? "Received" : "Paid"} ₹${amount}`);
  revalidatePath("/payments");
  revalidatePath("/customers");
  revalidatePath("/suppliers");
  redirect("/payments?created=1");
}
