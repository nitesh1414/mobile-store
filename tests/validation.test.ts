import { describe, it, expect } from "vitest";
import { productSchema, customerSchema, supplierSchema, expenseSchema, fieldErrors } from "@/lib/validation";

describe("product validation", () => {
  const base = {
    type: "MOBILE",
    name: "Samsung Galaxy M15",
    brand_id: "1",
    category_id: "2",
    gst_rate: "18",
    cost_price: "12450",
    selling_price: "13999",
    mrp: "15499",
    reorder_level: "3",
  };

  it("accepts a valid handset payload", () => {
    const parsed = productSchema.safeParse(base);
    expect(parsed.success).toBe(true);
    if (parsed.success) {
      expect(parsed.data.brand_id).toBe(1);
      expect(parsed.data.gst_rate).toBe(18);
      expect(parsed.data.track_imei).toBe(false);
    }
  });

  it("rejects a missing name", () => {
    const parsed = productSchema.safeParse({ ...base, name: "" });
    expect(parsed.success).toBe(false);
    if (!parsed.success) expect(fieldErrors(parsed.error).name).toBeTruthy();
  });

  it("rejects a non-positive brand", () => {
    const parsed = productSchema.safeParse({ ...base, brand_id: "0" });
    expect(parsed.success).toBe(false);
  });

  it("rejects an impossible GST rate", () => {
    const parsed = productSchema.safeParse({ ...base, gst_rate: "99" });
    expect(parsed.success).toBe(false);
  });

  it("rejects a negative price", () => {
    const parsed = productSchema.safeParse({ ...base, selling_price: "-1" });
    expect(parsed.success).toBe(false);
  });

  it("allows optional fields to be omitted", () => {
    const parsed = productSchema.safeParse(base);
    expect(parsed.success).toBe(true);
    if (parsed.success) {
      expect(parsed.data.sku).toBe("");
      expect(parsed.data.description).toBe("");
    }
  });
});

describe("customer validation", () => {
  it("accepts a minimal customer", () => {
    expect(customerSchema.safeParse({ name: "Priya Deshmukh" }).success).toBe(true);
  });

  it("rejects an invalid email", () => {
    const parsed = customerSchema.safeParse({ name: "Priya", email: "not-an-email" });
    expect(parsed.success).toBe(false);
  });

  it("allows blank email", () => {
    expect(customerSchema.safeParse({ name: "Priya", email: "" }).success).toBe(true);
  });
});

describe("supplier validation", () => {
  it("coerces opening balance", () => {
    const parsed = supplierSchema.safeParse({ name: "Sai Distributors", opening_balance: "12500.75" });
    expect(parsed.success).toBe(true);
    if (parsed.success) expect(parsed.data.opening_balance).toBe(12500.75);
  });
});

describe("expense validation", () => {
  it("requires a positive amount", () => {
    expect(
      expenseSchema.safeParse({ category: "Rent", expense_date: "2026-11-01", amount: "0" }).success
    ).toBe(false);
    expect(
      expenseSchema.safeParse({ category: "Rent", expense_date: "2026-11-01", amount: "25000" }).success
    ).toBe(true);
  });
});
