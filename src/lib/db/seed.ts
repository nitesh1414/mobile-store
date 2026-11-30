import type { PGlite } from "@electric-sql/pglite";
import bcrypt from "bcryptjs";
import { round2 } from "@/lib/utils";

/**
 * Demo dataset for MobiStock.
 * Mirrors the legacy "Bhawna Mobs" dataset shape (brands → models → IMEI units,
 * accessories categories → purchases → POS sales → ledgers) with clean,
 * referentially-sound data so every screen has something real to show.
 */

const BRANDS: Array<{
  name: string;
  type: "MOBILE" | "ACCESSORY";
  phone: string;
  address: string;
  products: Array<{
    name: string;
    model: string;
    cost: number;
    sell: number;
    mrp: number;
    gst: number;
    colors: string[];
    reorder: number;
  }>;
}> = [
  {
    name: "Samsung",
    type: "MOBILE",
    phone: "+91 1800 407 267864",
    address: "Samsung Service Centre, Dharampeth, Nagpur",
    products: [
      { name: "Samsung Galaxy M15 5G", model: "M15-5G", cost: 12450, sell: 13999, mrp: 15499, gst: 18, colors: ["Celadon Green", "Stone Black"], reorder: 5 },
      { name: "Samsung Galaxy A35 5G", model: "A35-5G", cost: 24800, sell: 27499, mrp: 30999, gst: 18, colors: ["Awesome Iceblue", "Awesome Lilac"], reorder: 4 },
      { name: "Samsung Galaxy S24 FE", model: "S24-FE", cost: 51800, sell: 55999, mrp: 59999, gst: 18, colors: ["Graphite", "Mint"], reorder: 2 },
    ],
  },
  {
    name: "Apple",
    type: "MOBILE",
    phone: "+91 1800 275 2273",
    address: "iCare Service, Itwari Road, Nagpur",
    products: [
      { name: "iPhone 15 128GB", model: "IP15-128", cost: 62500, sell: 67999, mrp: 69900, gst: 18, colors: ["Blue", "Black"], reorder: 2 },
      { name: "iPhone 16 128GB", model: "IP16-128", cost: 71000, sell: 75999, mrp: 79900, gst: 18, colors: ["Ultramarine", "Teal"], reorder: 2 },
      { name: "iPhone 13 128GB", model: "IP13-128", cost: 45500, sell: 48999, mrp: 52900, gst: 18, colors: ["Midnight", "Pink"], reorder: 3 },
    ],
  },
  {
    name: "Xiaomi",
    type: "MOBILE",
    phone: "+91 1800 103 6286",
    address: "Xiaomi Service, Sadar, Nagpur",
    products: [
      { name: "Redmi Note 13 5G", model: "RN13-5G", cost: 15200, sell: 16999, mrp: 19999, gst: 18, colors: ["Arctic White", "Prism Gold"], reorder: 6 },
      { name: "Redmi 13C", model: "R13C", cost: 8100, sell: 8999, mrp: 9999, gst: 18, colors: ["Stardust Purple", "Navy Blue"], reorder: 8 },
      { name: "Xiaomi 14 Civi", model: "X14C", cost: 39500, sell: 42999, mrp: 45999, gst: 18, colors: ["Shadow Black", "Matcha"], reorder: 2 },
    ],
  },
  {
    name: "Vivo",
    type: "MOBILE",
    phone: "+91 1800 208 3388",
    address: "Vivo Service, Gokulpeth, Nagpur",
    products: [
      { name: "Vivo T3x 5G", model: "T3X-5G", cost: 12800, sell: 14499, mrp: 16499, gst: 18, colors: ["Celestial Green", "Crimson"], reorder: 5 },
      { name: "Vivo V30e", model: "V30E", cost: 24200, sell: 26999, mrp: 28999, gst: 18, colors: ["Silk Blue", "Velvet Red"], reorder: 3 },
    ],
  },
  {
    name: "Realme",
    type: "MOBILE",
    phone: "+91 1800 102 2777",
    address: "Realme Care, Sitabuldi, Nagpur",
    products: [
      { name: "Realme Narzo 70x 5G", model: "NRZ70X", cost: 11200, sell: 12499, mrp: 14999, gst: 18, colors: ["Ice Blue", "Forest Green"], reorder: 6 },
      { name: "Realme 12 Pro+ 5G", model: "R12PP", cost: 27600, sell: 29999, mrp: 32999, gst: 18, colors: ["Submarine Blue", "Navigator Beige"], reorder: 3 },
    ],
  },
  {
    name: "OnePlus",
    type: "MOBILE",
    phone: "+91 1800 123 4636",
    address: "OnePlus Experience Store, Nagpur",
    products: [
      { name: "OnePlus Nord CE4", model: "NCE4", cost: 22300, sell: 24999, mrp: 26999, gst: 18, colors: ["Celadon Marble", "Dark Chrome"], reorder: 3 },
      { name: "OnePlus 12R", model: "OP12R", cost: 37800, sell: 39999, mrp: 42999, gst: 18, colors: ["Iron Gray", "Cool Blue"], reorder: 2 },
    ],
  },
  {
    name: "Boat",
    type: "ACCESSORY",
    phone: "+91 8826 000 700",
    address: "Imagine Retail, Nagpur",
    products: [
      { name: "boAt Airdopes 141 TWS", model: "AD141", cost: 1100, sell: 1499, mrp: 2990, gst: 18, colors: ["Black", "White"], reorder: 10 },
      { name: "boAt Rockerz 450 Headphones", model: "RZ450", cost: 1250, sell: 1799, mrp: 3990, gst: 18, colors: ["Luscious Black"], reorder: 8 },
      { name: "boAt Storm Call Smartwatch", model: "STMC", cost: 1850, sell: 2499, mrp: 5999, gst: 18, colors: ["Active Black"], reorder: 6 },
    ],
  },
  {
    name: "Portronics",
    type: "ACCESSORY",
    phone: "+91 9555 000 700",
    address: "Portronics Distribution, Nagpur",
    products: [
      { name: "Portronics 20W Fast Charger", model: "POR-1061", cost: 480, sell: 699, mrp: 1299, gst: 18, colors: ["White"], reorder: 20 },
      { name: "Portronics Type-C Cable 1m", model: "POR-1381", cost: 145, sell: 249, mrp: 599, gst: 18, colors: ["Black"], reorder: 40 },
      { name: "Portronics 10000mAh Power Bank", model: "POWER-10K", cost: 780, sell: 1099, mrp: 2499, gst: 18, colors: ["Blue"], reorder: 12 },
    ],
  },
  {
    name: "Ambrane",
    type: "ACCESSORY",
    phone: "+91 8800 600 600",
    address: "Ambrane Warehouse, Nagpur",
    products: [
      { name: "Ambrane 33W GaN Charger", model: "AMB-GAN33", cost: 690, sell: 999, mrp: 1999, gst: 18, colors: ["White"], reorder: 15 },
      { name: "Ambrane 20000mAh Power Bank", model: "AMB-20K", cost: 1240, sell: 1699, mrp: 3499, gst: 18, colors: ["Black"], reorder: 10 },
    ],
  },
  {
    name: "Spigen",
    type: "ACCESSORY",
    phone: "+91 7900 112 233",
    address: "Spigen India, Nagpur",
    products: [
      { name: "Spigen Rugged Armor Case", model: "SPG-RGO", cost: 290, sell: 499, mrp: 1499, gst: 18, colors: ["Matte Black"], reorder: 25 },
      { name: "Spigen Tempered Glass", model: "SPG-TG", cost: 110, sell: 249, mrp: 999, gst: 18, colors: ["Clear"], reorder: 50 },
    ],
  },
];

const ACCESSORY_CATEGORIES: Array<{ name: string; hsn: string; gst: number; desc: string }> = [
  { name: "Audio & Wearables", hsn: "8518", gst: 18, desc: "Earbuds, headphones, smartwatches, speakers" },
  { name: "Chargers & Cables", hsn: "8504", gst: 18, desc: "Wall chargers, car chargers, data cables" },
  { name: "Power Banks", hsn: "8507", gst: 18, desc: "Portable batteries and fast-charge packs" },
  { name: "Protection", hsn: "3926", gst: 18, desc: "Cases, covers, tempered glass, skins" },
  { name: "SIM & Recharge", hsn: "9984", gst: 18, desc: "SIM cards, recharge plans, DTH" },
];

const MOBILE_CATEGORIES: Array<{ name: string; hsn: string; gst: number; desc: string }> = [
  { name: "Smartphones", hsn: "8517", gst: 18, desc: "Android and iOS handsets" },
  { name: "Feature Phones", hsn: "8517", gst: 18, desc: "Keypad phones and basic handsets" },
];

const SUPPLIERS: Array<{ name: string; person: string; phone: string; address: string; gstin: string }> = [
  { name: "Sai Distributors Pvt Ltd", person: "Rakesh Agrawal", phone: "9822011223", address: "Wholesale Market, Itwari, Nagpur", gstin: "27AAACS1234A1Z2" },
  { name: "Nagpur Mobile Hub", person: "Suresh Wankhede", phone: "9765432109", address: "Sitabuldi Main Road, Nagpur", gstin: "27AABCN5678B1Z4" },
  { name: "Deccan Telecom Supply", person: "Imran Sheikh", phone: "9890012345", address: "Gandhibagh, Nagpur", gstin: "27AACCD9012C1Z6" },
  { name: "Vidarbha Accessories Mart", person: "Pooja Deshmukh", phone: "9657087654", address: "Sadar Bazaar, Nagpur", gstin: "27AAECV3456D1Z8" },
  { name: "Apple Premium Distributor", person: "Nitin Kulkarni", phone: "9028011223", address: "Mihan SEZ, Nagpur", gstin: "27AAICA7890E1Z1" },
];

const CUSTOMERS: Array<{ name: string; phone: string; address: string; dob?: string }> = [
  { name: "Aarav Sharma", phone: "9822114477", address: "Vasant Nagar, Nagpur", dob: "1992-03-14" },
  { name: "Priya Deshmukh", phone: "9766558811", address: "Ramdaspeth, Nagpur", dob: "1995-07-22" },
  { name: "Rohit Wagh", phone: "9890334455", address: "Manish Nagar, Nagpur", dob: "1988-11-02" },
  { name: "Sneha Kulkarni", phone: "9657123987", address: "Dharampeth, Nagpur", dob: "1998-01-18" },
  { name: "Vikram Rathod", phone: "9028117722", address: "Hudkeshwar Road, Nagpur", dob: "1990-05-30" },
  { name: "Meera Joshi", phone: "9370165544", address: "Surendra Nagar, Nagpur", dob: "1985-09-09" },
  { name: "Aditya Nair", phone: "9975443311", address: "Bajaj Nagar, Nagpur", dob: "1996-12-25" },
  { name: "Kavita Chavan", phone: "9764219087", address: "Nandanvan, Nagpur", dob: "1993-04-11" },
  { name: "Sameer Khan", phone: "9822990011", address: "Mominpura, Nagpur", dob: "1991-08-08" },
  { name: "Anjali Tiwari", phone: "9096332211", address: "Trimurti Nagar, Nagpur", dob: "1999-02-16" },
  { name: "Nikhil Bhagat", phone: "9552011234", address: "Wardha Road, Nagpur", dob: "1987-06-21" },
  { name: "Ritu Agrawal", phone: "9765887744", address: "Gandhibagh, Nagpur", dob: "1994-10-05" },
];

const STAFF = [
  { name: "Nitesh Kumar", email: "admin@mobistock.local", role: "ADMIN", phone: "9822011001", salary: 48000, password: "admin123" },
  { name: "Sanjay Borkar", email: "manager@mobistock.local", role: "MANAGER", phone: "9765422002", salary: 32000, password: "manager123" },
  { name: "Akash Dhote", email: "cashier@mobistock.local", role: "CASHIER", phone: "9890033003", salary: 18000, password: "cashier123" },
  { name: "Pooja Rane", email: "pooja@mobistock.local", role: "CASHIER", phone: "9657044004", salary: 17500, password: "pooja123" },
];

const FINANCE = ["Bajaj Finserv EMI", "HDB Financial Services", "ICICI Bank Card EMI"];

/* deterministic pseudo-random so every reset looks the same */
let seedState = 42;
function rand(): number {
  seedState = (seedState * 1103515245 + 12345) % 2147483648;
  return seedState / 2147483648;
}
const pick = <T,>(arr: T[]): T => arr[Math.floor(rand() * arr.length)]!;
const int = (min: number, max: number) => min + Math.floor(rand() * (max - min + 1));

function imeiFor(seq: number): string {
  return "35" + String(1000000000000 + seq * 7919).slice(0, 13);
}

function isoDaysAgo(days: number): string {
  const d = new Date();
  d.setDate(d.getDate() - days);
  return d.toISOString().slice(0, 10);
}

export async function seedDatabase(db: PGlite): Promise<void> {
  const q = <T = Record<string, unknown>>(sql: string, params?: unknown[]) =>
    db.query<T>(sql, params);

  /* ---------------- users ---------------- */
  for (const staff of STAFF) {
    const hash = await bcrypt.hash(staff.password, 10);
    await q(
      `INSERT INTO users (name, email, password_hash, role, phone, address, joining_date, salary)
       VALUES ($1,$2,$3,$4,$5,$6,$7,$8)`,
      [
        staff.name,
        staff.email,
        hash,
        staff.role,
        staff.phone,
        "Nagpur, Maharashtra",
        isoDaysAgo(int(400, 1200)),
        staff.salary,
      ]
    );
  }

  /* ---------------- categories ---------------- */
  const catIds: Record<string, number> = {};
  for (const cat of [...MOBILE_CATEGORIES, ...ACCESSORY_CATEGORIES]) {
    const res = await q<{ id: number }>(
      `INSERT INTO categories (name, description, hsn_code, gst_rate) VALUES ($1,$2,$3,$4) RETURNING id`,
      [cat.name, cat.desc, cat.hsn, cat.gst]
    );
    catIds[cat.name] = res.rows[0]!.id;
  }

  /* ---------------- brands + products ---------------- */
  const products: Array<{
    id: number;
    name: string;
    type: "MOBILE" | "ACCESSORY";
    cost: number;
    sell: number;
    mrp: number;
    gst: number;
    colors: string[];
    reorder: number;
  }> = [];

  for (const brand of BRANDS) {
    const brandRes = await q<{ id: number }>(
      `INSERT INTO brands (name, type, support_phone, support_address, description)
       VALUES ($1,$2,$3,$4,$5) RETURNING id`,
      [
        brand.name,
        brand.type,
        brand.phone,
        brand.address,
        `${brand.name} ${brand.type === "MOBILE" ? "handsets" : "accessories"} authorised brand`,
      ]
    );
    const brandId = brandRes.rows[0]!.id;

    for (const p of brand.products) {
      const categoryName =
        p.gst === 18 && p.name.match(/charger|power|cable/i)
          ? "Chargers & Cables"
          : p.name.match(/power bank/i)
            ? "Power Banks"
            : p.name.match(/earbud|headphone|watch|airdopes|rockerz/i)
              ? "Audio & Wearables"
              : p.name.match(/case|glass|armor/i)
                ? "Protection"
                : brand.type === "MOBILE"
                  ? "Smartphones"
                  : "Protection";

      const productRes = await q<{ id: number }>(
        `INSERT INTO products (type, name, brand_id, category_id, model_no, sku, barcode, hsn_code,
           gst_rate, cost_price, selling_price, mrp, reorder_level, track_imei, description)
         VALUES ($1,$2,$3,$4,$5,$6,$7,$8,$9,$10,$11,$12,$13,$14,$15) RETURNING id`,
        [
          brand.type,
          p.name,
          brandId,
          catIds[categoryName] ?? catIds["Smartphones"]!,
          p.model,
          `SKU-${p.model}`,
          `89${String(1000000000 + products.length * 137).slice(0, 9)}`,
          brand.type === "MOBILE" ? "8517" : "8518",
          p.gst,
          p.cost,
          p.sell,
          p.mrp,
          p.reorder,
          brand.type === "MOBILE",
          `${p.name} — ${brand.name} authorised stock`,
        ]
      );
      products.push({
        id: productRes.rows[0]!.id,
        name: p.name,
        type: brand.type,
        cost: p.cost,
        sell: p.sell,
        mrp: p.mrp,
        gst: p.gst,
        colors: p.colors,
        reorder: p.reorder,
      });
    }
  }

  /* ---------------- suppliers ---------------- */
  const supplierIds: number[] = [];
  for (const s of SUPPLIERS) {
    const res = await q<{ id: number }>(
      `INSERT INTO suppliers (name, contact_person, phone, address, gstin, opening_balance)
       VALUES ($1,$2,$3,$4,$5,$6) RETURNING id`,
      [s.name, s.person, s.phone, s.address, s.gstin, pick([0, 0, 0, 12500, 4800])]
    );
    supplierIds.push(res.rows[0]!.id);
  }

  /* ---------------- customers ---------------- */
  const customerIds: number[] = [];
  for (const c of CUSTOMERS) {
    const res = await q<{ id: number }>(
      `INSERT INTO customers (name, phone, address, dob, loyalty_points)
       VALUES ($1,$2,$3,$4,$5) RETURNING id`,
      [c.name, c.phone, c.address, c.dob ?? null, int(0, 400)]
    );
    customerIds.push(res.rows[0]!.id);
  }

  /* ---------------- finance companies ---------------- */
  const financeIds: number[] = [];
  for (const f of FINANCE) {
    const res = await q<{ id: number }>(`INSERT INTO finance_companies (name) VALUES ($1) RETURNING id`, [f]);
    financeIds.push(res.rows[0]!.id);
  }

  /* ---------------- document sequences ---------------- */
  await q(
    `INSERT INTO document_sequences (doc_type, prefix, next_number) VALUES
       ('PURCHASE','PUR',1),('SALE','INV',1),('PAYMENT','PAY',1),('EXPENSE','EXP',1)`
  );

  /* ---------------- purchases (last 90 days) ---------------- */
  let imeiSeq = 1;
  let saleCount = 0;
  const stockUnitsByProduct = new Map<number, Array<{ id: number; cost: number; mrp: number }>>();
  const purchaseBatches: Array<{ id: number; date: string; supplier: number; items: typeof products }> = [];

  for (let p = 1; p <= 9; p++) {
    const supplierId = supplierIds[(p - 1) % supplierIds.length]!;
    const purchaseDate = isoDaysAgo(95 - p * 9);
    const chosen = p === 1 ? products : Array.from({ length: int(3, 5) }, () => pick(products));

    const items: typeof products = [];
    const itemRows: Array<{ productId: number; qty: number; cost: number; mrp: number; gst: number }> = [];

    for (const prod of chosen) {
      if (items.find((i) => i.id === prod.id)) continue;
      items.push(prod);
      const qty = prod.type === "MOBILE" ? int(2, 6) : int(8, 20);
      itemRows.push({ productId: prod.id, qty, cost: prod.cost, mrp: prod.mrp, gst: prod.gst });
    }

    const subtotal = round2(itemRows.reduce((s, i) => s + i.cost * i.qty, 0));
    const discount = round2(subtotal * (rand() < 0.3 ? 0.01 : 0));
    const tax = round2(itemRows.reduce((s, i) => s + (i.cost * i.qty * i.gst) / 100, 0));
    const total = round2(subtotal - discount + tax);
    const paid = round2(total * pick([1, 1, 1, 0.7, 0.5]));
    const voucher = `PUR-${String(p).padStart(4, "0")}`;

    const purchaseRes = await q<{ id: number }>(
      `INSERT INTO purchases (invoice_no, voucher_no, supplier_id, purchase_date, due_date, subtotal,
         discount, tax_amount, total, paid_amount, balance, payment_method, created_by, notes)
       VALUES ($1,$2,$3,$4,$5,$6,$7,$8,$9,$10,$11,$12,$13,$14) RETURNING id`,
      [
        `SPL-${8000 + p}`,
        voucher,
        supplierId,
        purchaseDate,
        isoDaysAgo(95 - p * 9 - 15),
        subtotal,
        discount,
        tax,
        total,
        paid,
        round2(total - paid),
        pick(["CASH", "UPI", "BANK", "CHEQUE"]),
        1,
        "Regular stock replenishment",
      ]
    );
    const purchaseId = purchaseRes.rows[0]!.id;

    for (const item of itemRows) {
      const piRes = await q<{ id: number }>(
        `INSERT INTO purchase_items (purchase_id, product_id, quantity, unit_cost, mrp, gst_rate, tax_amount, discount, line_total)
         VALUES ($1,$2,$3,$4,$5,$6,$7,$8,$9) RETURNING id`,
        [
          purchaseId,
          item.productId,
          item.qty,
          item.cost,
          item.mrp,
          item.gst,
          round2((item.cost * item.qty * item.gst) / 100),
          0,
          round2(item.cost * item.qty),
        ]
      );

      const prod = products.find((x) => x.id === item.productId)!;
      if (prod.type === "MOBILE") {
        for (let u = 0; u < item.qty; u++) {
          const imei = imeiFor(imeiSeq++);
          const unitRes = await q<{ id: number }>(
            `INSERT INTO stock_units (product_id, purchase_id, purchase_item_id, supplier_id, imei1,
               imei2, color, battery_no, charger_no, cost_price, mrp, status)
             VALUES ($1,$2,$3,$4,$5,$6,$7,$8,$9,$10,$11,'IN_STOCK') RETURNING id`,
            [
              prod.id,
              purchaseId,
              piRes.rows[0]!.id,
              supplierId,
              imei,
              imei + "1",
              pick(prod.colors),
              `BAT-${int(10000, 99999)}`,
              `CHR-${int(10000, 99999)}`,
              item.cost,
              item.mrp,
            ]
          );
          const arr = stockUnitsByProduct.get(prod.id) ?? [];
          arr.push({ id: unitRes.rows[0]!.id, cost: item.cost, mrp: item.mrp });
          stockUnitsByProduct.set(prod.id, arr);
        }
      } else {
        await q(
          `INSERT INTO stock_movements (product_id, movement_type, quantity, unit_cost, reference_type, reference_id, note, created_by)
           VALUES ($1,'PURCHASE',$2,$3,'PURCHASE',$4,$5,1)`,
          [prod.id, item.qty, item.cost, purchaseId, "Accessory stock inward"]
        );
      }
    }

    await q(
      `INSERT INTO payments (direction, party_type, party_id, reference_type, reference_id, amount, method, created_by, created_at)
       VALUES ('OUT','SUPPLIER',$1,'PURCHASE',$2,$3,$4,1,$5)`,
      [supplierId, purchaseId, paid, pick(["CASH", "UPI", "BANK"]), purchaseDate + "T11:00:00"]
    );

    purchaseBatches.push({ id: purchaseId, date: purchaseDate, supplier: supplierId, items });
  }

  /* ---------------- sales (last 45 days) ---------------- */
  const staffIds = [1, 2, 3, 4];
  for (let d = 45; d >= 0; d--) {
    const date = isoDaysAgo(d);
    const salesToday = int(1, 3);
    for (let s = 0; s < salesToday; s++) {
      saleCount++;
      const isEmi = rand() < 0.18;
      const customerIndex = rand() < 0.55 ? int(0, CUSTOMERS.length - 1) : null;
      const customerName = customerIndex !== null ? CUSTOMERS[customerIndex]!.name : "Walk-in Customer";
      const customerPhone = customerIndex !== null ? CUSTOMERS[customerIndex]!.phone : null;

      // build items: 1-2 items, handset only, accessory only, or both
      const typeRoll = rand();
      const handset = products.filter((x) => x.type === "MOBILE");
      const accessory = products.filter((x) => x.type === "ACCESSORY");
      const chosenProducts: typeof products = [];
      if (typeRoll < 0.55) chosenProducts.push(pick(handset));
      else if (typeRoll < 0.75) chosenProducts.push(...Array.from({ length: int(1, 3) }, () => pick(accessory)));
      else {
        chosenProducts.push(pick(handset));
        chosenProducts.push(...Array.from({ length: int(1, 2) }, () => pick(accessory)));
      }

      const uniqueChosen = Array.from(new Map(chosenProducts.map((x) => [x.id, x])).values());

      const itemPlans: Array<{
        product: (typeof products)[number];
        qty: number;
        unitPrice: number;
        cost: number;
        gst: number;
        stockUnit?: { id: number; cost: number; mrp: number };
      }> = [];

      for (const prod of uniqueChosen) {
        if (prod.type === "MOBILE") {
          const units = stockUnitsByProduct.get(prod.id) ?? [];
          if (units.length === 0) continue;
          const unit = units.shift()!;
          itemPlans.push({ product: prod, qty: 1, unitPrice: prod.sell, cost: unit.cost, gst: prod.gst, stockUnit: unit });
        } else {
          itemPlans.push({ product: prod, qty: int(1, 2), unitPrice: prod.sell, cost: prod.cost, gst: prod.gst });
        }
      }
      if (itemPlans.length === 0) continue;

      const subtotal = round2(itemPlans.reduce((sum, i) => sum + i.unitPrice * i.qty, 0));
      const discount = round2(subtotal * pick([0, 0, 0, 0.01, 0.02, 0.05]));
      const taxableBase = subtotal - discount;
      const tax = round2(
        itemPlans.reduce((sum, i) => {
          const share = (i.unitPrice * i.qty - (subtotal ? (discount * (i.unitPrice * i.qty)) / subtotal : 0));
          return sum + (share * i.gst) / 100;
        }, 0)
      );
      const total = round2(taxableBase + tax);
      const paid = isEmi ? round2(total * 0.35) : round2(rand() < 0.85 ? total : total * 0.6);
      const invoiceNo = `INV-${String(saleCount).padStart(5, "0")}`;
      const financeCompanyId = isEmi ? pick(financeIds) : null;

      const saleRes = await q<{ id: number }>(
        `INSERT INTO sales (invoice_no, customer_id, customer_name, customer_phone, salesman_id, sale_date,
           due_date, subtotal, discount, tax_amount, total, paid_amount, balance, payment_method,
           finance_company_id, down_payment, emi_amount, emi_months, created_by, created_at)
         VALUES ($1,$2,$3,$4,$5,$6,$7,$8,$9,$10,$11,$12,$13,$14,$15,$16,$17,$18,$19,$20) RETURNING id`,
        [
          invoiceNo,
          customerIndex !== null ? customerIds[customerIndex] : null,
          customerName,
          customerPhone,
          pick(staffIds),
          date,
          null,
          subtotal,
          discount,
          tax,
          total,
          paid,
          round2(total - paid),
          isEmi ? "EMI" : pick(["CASH", "CASH", "UPI", "UPI", "CARD"]),
          financeCompanyId,
          isEmi ? paid : 0,
          isEmi ? round2((total - paid) / 9) : 0,
          isEmi ? 9 : null,
          1,
          date + `T${String(int(10, 20)).padStart(2, "0")}:${String(int(0, 59)).padStart(2, "0")}:00`,
        ]
      );
      const saleId = saleRes.rows[0]!.id;

      for (const plan of itemPlans) {
        const lineTotal = round2(plan.unitPrice * plan.qty);
        const lineTax = round2((lineTotal * plan.gst) / 100);
        let imei: string | null = null;
        if (plan.stockUnit) {
          const unitRow = await q<{ imei1: string }>(`SELECT imei1 FROM stock_units WHERE id = $1`, [
            plan.stockUnit.id,
          ]);
          imei = unitRow.rows[0]!.imei1;
          await q(
            `UPDATE stock_units SET status = 'SOLD', sale_id = $1, sold_at = $2 WHERE id = $3`,
            [saleId, date + "T15:00:00", plan.stockUnit.id]
          );
        } else {
          await q(
            `INSERT INTO stock_movements (product_id, movement_type, quantity, unit_cost, reference_type, reference_id, note, created_by)
             VALUES ($1,'SALE',$2,$3,'SALE',$4,$5,1)`,
            [plan.product.id, -plan.qty, plan.cost, saleId, "POS sale"]
          );
        }

        await q(
          `INSERT INTO sale_items (sale_id, product_id, stock_unit_id, product_name, imei, quantity,
             unit_price, cost_price, discount, gst_rate, tax_amount, line_total)
           VALUES ($1,$2,$3,$4,$5,$6,$7,$8,$9,$10,$11,$12)`,
          [
            saleId,
            plan.product.id,
            plan.stockUnit?.id ?? null,
            plan.product.name,
            imei,
            plan.qty,
            plan.unitPrice,
            plan.cost,
            0,
            plan.gst,
            lineTax,
            lineTotal,
          ]
        );
      }

      if (paid > 0) {
        await q(
          `INSERT INTO payments (direction, party_type, party_id, reference_type, reference_id, amount, method, created_by, created_at)
           VALUES ('IN','CUSTOMER',$1,'SALE',$2,$3,$4,$5,$6)`,
          [
            customerIndex !== null ? customerIds[customerIndex] : null,
            saleId,
            paid,
            isEmi ? "EMI" : "CASH",
            pick(staffIds),
            date + "T16:00:00",
          ]
        );
      }
    }
  }

  /* keep document numbering ahead of the seeded history */
  await q(
    `UPDATE document_sequences SET next_number = $1 WHERE doc_type = 'SALE'`,
    [saleCount + 1]
  );
  await q(`UPDATE document_sequences SET next_number = 10 WHERE doc_type = 'PURCHASE'`);

  /* ---------------- expenses ---------------- */
  const expenseTypes = [
    { category: "Rent", amount: 25000, note: "Shop rent — Sitabuldi" },
    { category: "Electricity", amount: 4200, note: "MSEDCL bill" },
    { category: "Salary", amount: 48000, note: "Staff salary payout" },
    { category: "Internet", amount: 1499, note: "Broadband + POS line" },
    { category: "Marketing", amount: 3600, note: "Flex board & pamphlets" },
    { category: "Maintenance", amount: 1800, note: "AC servicing" },
    { category: "Transport", amount: 950, note: "Stock pickup" },
  ];
  for (let m = 0; m < 4; m++) {
    for (const e of expenseTypes) {
      if (rand() < 0.25) continue;
      await q(
        `INSERT INTO expenses (category, expense_date, amount, method, note, created_by)
         VALUES ($1,$2,$3,$4,$5,1)`,
        [e.category, isoDaysAgo(m * 30 + int(1, 25)), round2(e.amount * (0.9 + rand() * 0.2)), pick(["CASH", "UPI", "BANK"]), e.note]
      );
    }
  }

  /* ---------------- supplier ledger adjustments ---------------- */
  for (const supplierId of supplierIds.slice(0, 3)) {
    await q(
      `INSERT INTO payments (direction, party_type, party_id, reference_type, amount, method, note, created_by, created_at)
       VALUES ('OUT','SUPPLIER',$1,'ON_ACCOUNT',$2,'CHEQUE',$3,2,$4)`,
      [supplierId, int(5000, 22000), "Part settlement against running account", isoDaysAgo(int(5, 40)) + "T12:00:00"]
    );
  }

  /* ---------------- activity log ---------------- */
  await q(
    `INSERT INTO activity_log (user_id, user_name, action, entity_type, detail, created_at) VALUES
       (1,'Nitesh Kumar','LOGIN','SYSTEM','Signed in from Nagpur head office', now() - interval '2 hours'),
       (2,'Sanjay Borkar','CREATE','PURCHASE','Recorded purchase voucher PUR-0009', now() - interval '5 hours'),
       (3,'Akash Dhote','CREATE','SALE','Billed INV-00087 to Walk-in Customer', now() - interval '1 day'),
       (1,'Nitesh Kumar','UPDATE','PRODUCT','Updated selling price for Galaxy M15 5G', now() - interval '2 days')`
  );
}
