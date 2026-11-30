import { z } from "zod";

export const productSchema = z.object({
  type: z.enum(["MOBILE", "ACCESSORY"]),
  name: z.string().trim().min(2, "Product name is required").max(160),
  brand_id: z.coerce.number().int().positive("Choose a brand"),
  category_id: z.coerce.number().int().positive("Choose a category"),
  model_no: z.string().trim().max(80).optional().default(""),
  sku: z.string().trim().max(60).optional().default(""),
  barcode: z.string().trim().max(60).optional().default(""),
  hsn_code: z.string().trim().max(20).optional().default(""),
  gst_rate: z.coerce.number().min(0).max(28),
  cost_price: z.coerce.number().min(0),
  selling_price: z.coerce.number().min(0),
  mrp: z.coerce.number().min(0),
  reorder_level: z.coerce.number().int().min(0).default(0),
  track_imei: z.coerce.boolean().default(false),
  description: z.string().trim().max(500).optional().default(""),
  status: z.enum(["ACTIVE", "INACTIVE"]).default("ACTIVE"),
});

export type ProductInput = z.infer<typeof productSchema>;

export const customerSchema = z.object({
  name: z.string().trim().min(2, "Customer name is required").max(160),
  phone: z.string().trim().max(20).optional().default(""),
  alt_phone: z.string().trim().max(20).optional().default(""),
  email: z.string().trim().email("Enter a valid email").optional().or(z.literal("")),
  address: z.string().trim().max(400).optional().default(""),
  dob: z.string().trim().optional().default(""),
  gstin: z.string().trim().max(20).optional().default(""),
  notes: z.string().trim().max(400).optional().default(""),
  status: z.enum(["ACTIVE", "INACTIVE"]).default("ACTIVE"),
});

export const supplierSchema = z.object({
  name: z.string().trim().min(2, "Supplier name is required").max(160),
  contact_person: z.string().trim().max(120).optional().default(""),
  phone: z.string().trim().max(20).optional().default(""),
  alt_phone: z.string().trim().max(20).optional().default(""),
  email: z.string().trim().email("Enter a valid email").optional().or(z.literal("")),
  address: z.string().trim().max(400).optional().default(""),
  gstin: z.string().trim().max(20).optional().default(""),
  opening_balance: z.coerce.number().default(0),
  notes: z.string().trim().max(400).optional().default(""),
  status: z.enum(["ACTIVE", "INACTIVE"]).default("ACTIVE"),
});

export const brandSchema = z.object({
  name: z.string().trim().min(2, "Brand name is required").max(120),
  type: z.enum(["MOBILE", "ACCESSORY"]),
  support_phone: z.string().trim().max(40).optional().default(""),
  support_address: z.string().trim().max(300).optional().default(""),
  description: z.string().trim().max(300).optional().default(""),
  status: z.enum(["ACTIVE", "INACTIVE"]).default("ACTIVE"),
});

export const categorySchema = z.object({
  name: z.string().trim().min(2, "Category name is required").max(120),
  description: z.string().trim().max(300).optional().default(""),
  hsn_code: z.string().trim().max(20).optional().default(""),
  gst_rate: z.coerce.number().min(0).max(28).default(18),
  status: z.enum(["ACTIVE", "INACTIVE"]).default("ACTIVE"),
});

export const staffSchema = z.object({
  name: z.string().trim().min(2, "Name is required").max(120),
  email: z.string().trim().email("Enter a valid email"),
  phone: z.string().trim().max(20).optional().default(""),
  address: z.string().trim().max(300).optional().default(""),
  role: z.enum(["ADMIN", "MANAGER", "CASHIER"]),
  salary: z.coerce.number().min(0).default(0),
  joining_date: z.string().optional().default(""),
  password: z.string().min(6, "Password must be at least 6 characters").optional().or(z.literal("")),
  status: z.enum(["ACTIVE", "INACTIVE"]).default("ACTIVE"),
});

export const expenseSchema = z.object({
  category: z.string().trim().min(2, "Category is required").max(80),
  expense_date: z.string().min(1, "Date is required"),
  amount: z.coerce.number().positive("Amount must be greater than zero"),
  method: z.enum(["CASH", "UPI", "CARD", "BANK", "CHEQUE"]).default("CASH"),
  reference: z.string().trim().max(120).optional().default(""),
  note: z.string().trim().max(300).optional().default(""),
});

export const paymentSchema = z.object({
  direction: z.enum(["IN", "OUT"]),
  party_type: z.enum(["CUSTOMER", "SUPPLIER", "OTHER"]),
  party_id: z.coerce.number().int().optional(),
  amount: z.coerce.number().positive("Amount must be greater than zero"),
  method: z.enum(["CASH", "UPI", "CARD", "BANK", "CHEQUE"]).default("CASH"),
  cheque_no: z.string().trim().max(40).optional().default(""),
  cheque_date: z.string().optional().default(""),
  bank_name: z.string().trim().max(80).optional().default(""),
  note: z.string().trim().max(300).optional().default(""),
});

export type FieldErrors = Record<string, string>;

/** Flatten a ZodError into { field: message } pairs. */
export function fieldErrors(error: z.ZodError): FieldErrors {
  const out: FieldErrors = {};
  for (const issue of error.issues) {
    const key = issue.path.join(".") || "_form";
    if (!out[key]) out[key] = issue.message;
  }
  return out;
}
