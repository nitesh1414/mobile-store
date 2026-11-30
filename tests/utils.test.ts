import { describe, it, expect } from "vitest";
import { round2, num, money, percent, addDaysISO, titleCase } from "@/lib/utils";

describe("money helpers", () => {
  it("rounds to 2 decimals without float drift", () => {
    expect(round2(1.005)).toBe(1.01);
    expect(round2(2.675)).toBe(2.68);
    expect(round2(0.1 + 0.2)).toBe(0.3);
  });

  it("coerces database strings safely", () => {
    expect(num("1234.50")).toBe(1234.5);
    expect(num(null)).toBe(0);
    expect(num("")).toBe(0);
    expect(num("not-a-number")).toBe(0);
  });

  it("formats INR currency", () => {
    expect(money(1234.5)).toMatch(/1,234\.50/);
    expect(money(0)).toMatch(/0\.00/);
  });

  it("computes percentages without dividing by zero", () => {
    expect(percent(25, 100)).toBe(25);
    expect(percent(5, 0)).toBe(0);
  });

  it("adds days across month boundaries", () => {
    expect(addDaysISO("2026-01-31", 1)).toBe("2026-02-01");
    expect(addDaysISO("2026-02-28", 1)).toBe("2026-03-01");
  });

  it("title-cases enum values", () => {
    expect(titleCase("IN_STOCK")).toBe("In Stock");
    expect(titleCase("CASH")).toBe("Cash");
  });
});
