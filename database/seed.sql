-- =============================================================================
--  MobiStock — demo data
--
--  A believable mobile shop: 6 staff, 9 brands, 12 categories, 46 products,
--  8 suppliers, 14 customers, 5 finance partners, purchase history with real
--  IMEIs, ~90 days of sales, accessories ledger, expenses, payments.
--
--  Load after schema.sql:
--      mysql -u root -p mobistock < database/seed.sql
--
--  All passwords below are bcrypt hashes of the documented demo passwords.
-- =============================================================================

SET NAMES utf8mb4;

-- ---------------------------------------------------------------- staff
-- admin123 / manager123 / cashier123 / technician123
INSERT INTO users (id, name, email, password_hash, role, phone, is_active) VALUES
(1, 'Nitesh Wankhede', 'admin@mobistock.local',      '$2y$10$Gc8I8yWWFhyHEylUFM6mnuf1NqrMeAk3JoFdJjcPrWjcbIanw6jbq', 'admin',      '+91 98220 11001', 1),
(2, 'Pooja Deshmukh',  'manager@mobistock.local',    '$2y$10$26lZZx5QAA/FGxFbolIxeu5bjHKA2KWqwuPUFyPNm2JelibnSEm56', 'manager',    '+91 98220 11002', 1),
(3, 'Rohit Kamble',    'cashier@mobistock.local',    '$2y$10$ostG/juEEFvtstSQI267FOSENOfp8sO02VJ5UdNVmPtZnifDowK8S', 'cashier',    '+91 98220 11003', 1),
(4, 'Sneha Raut',      'sneha@mobistock.local',      '$2y$10$ostG/juEEFvtstSQI267FOSENOfp8sO02VJ5UdNVmPtZnifDowK8S', 'cashier',    '+91 98220 11004', 1),
(5, 'Imran Shaikh',    'imran@mobistock.local',      '$2y$10$CcLKh2Qsta4vLeSf7x20huvu5kAFZpB8YtCk9Gt0HatbIao6UIdty', 'technician', '+91 98220 11005', 1),
(6, 'Kavita Joshi',    'kavita@mobistock.local',     '$2y$10$26lZZx5QAA/FGxFbolIxeu5bjHKA2KWqwuPUFyPNm2JelibnSEm56', 'manager',    '+91 98220 11006', 0);

-- --------------------------------------------------------------- masters
INSERT INTO brands (id, name) VALUES
(1,'Apple'),(2,'Samsung'),(3,'OnePlus'),(4,'Xiaomi'),(5,'Vivo'),
(6,'OPPO'),(7,'Realme'),(8,'Boat'),(9,'JBL');

INSERT INTO categories (id, name, kind) VALUES
(1,'Smartphones','handset'),(2,'Feature phones','handset'),(3,'Tablets','handset'),
(4,'Chargers','accessory'),(5,'Earphones','accessory'),(6,'Headphones','accessory'),
(7,'Cases & covers','accessory'),(8,'Tempered glass','accessory'),(9,'Power banks','accessory'),
(10,'Memory cards','accessory'),(11,'Smartwatches','handset'),(12,'Service','service');

INSERT INTO finance_companies (id, name, interest, tenure_max, is_active) VALUES
(1,'Bajaj Finserv',     13.50, 18, 1),
(2,'HDB Financial',     14.00, 12, 1),
(3,'IDFC First Bank',   12.75, 24, 1),
(4,'HDFC Bank',         13.00, 18, 1),
(5,'TVS Credit',        15.25, 12, 0);

INSERT INTO suppliers (id, name, contact_name, phone, email, gstin, address, city) VALUES
(1,'Sai Mobile Distributors','Sandeep Patil','+91 90280 44101','sales@saimobile.in','27AABCS1429B1Z8','Shop 14, Itwari Market','Nagpur'),
(2,'Vidarbha Telecom Hub','Manish Agrawal','+91 90280 44102','orders@vidarbhatelecom.in','27AACCV2341C1Z4','12 Central Avenue','Nagpur'),
(3,'Apple Authorised – West','Reshma Nair','+91 90280 44103','b2b@applewest.in','27AAACA8891D1Z2','Bandra Kurla Complex','Mumbai'),
(4,'Samsung Regional Depot','Arjun Menon','+91 90280 44104','depot.kolhapur@samsung.in','27AAACS9910E1Z6','Shiroli Industrial Area','Kolhapur'),
(5,'Gadget Accessories Co.','Fatima Sheikh','+91 90280 44105','hello@gadgetacc.in','27AAFFG4412F1Z9','Sitabuldi','Nagpur'),
(6,'Purple Panda Wholesale','Nikhil Rao','+91 90280 44106','wholesale@purplepanda.in','27AAEPP7719G1Z3','Ring Road','Pune'),
(7,'Realme Trade Partner','Deepak Sinha','+91 90280 44107','trade@realme-partner.in','27AAJJJ2201H1Z7','Wardha Road','Nagpur'),
(8,'JBL Pro Audio Distributors','Sameer Kulkarni','+91 90280 44108','pro@jbl-dist.in','27AAKKL5512J1Z1','Dharampeth','Nagpur');

INSERT INTO customers (id, name, phone, email, gstin, address, city, credit_limit) VALUES
(1,'Aarti Kale','+91 98765 43210','aarti.kale@gmail.com',NULL,'Flat 402, Zenda Chowk','Nagpur',25000.00),
(2,'Vikram Rathod','+91 98765 43211','vikram.r@gmail.com',NULL,'22 Manish Nagar','Nagpur',40000.00),
(3,'Sunita Meshram','+91 98765 43212',NULL,NULL,'Plot 7, Kalamna','Nagpur',15000.00),
(4,'Rahul Bhoyar','+91 98765 43213','rahul.b@outlook.com',NULL,'Near Dharampeth College','Nagpur',30000.00),
(5,'Meera Iyer','+91 98765 43214','meera.iyer@gmail.com',NULL,'5 Ramdaspeth','Nagpur',20000.00),
(6,'Shri Balaji Enterprises','+91 98765 43215','accounts@balaji-ent.in','27AAGCS4412K1Z5','Gandhibagh Market','Nagpur',150000.00),
(7,'Nikhil Chaudhari','+91 98765 43216',NULL,NULL,'Hudkeshwar Road','Nagpur',10000.00),
(8,'Priyanka Gade','+91 98765 43217','priyanka.g@gmail.com',NULL,'Sakkardara Square','Nagpur',18000.00),
(9,'Abdul Karim','+91 98765 43218',NULL,NULL,'Mominpura','Nagpur',12000.00),
(10,'Sanjay Tembhurne','+91 98765 43219','sanjay.t@gmail.com',NULL,'Wardha Road','Nagpur',35000.00),
(11,'Neha Bhagat','+91 98765 43220','neha.bhagat@gmail.com',NULL,'Bajaj Nagar','Nagpur',22000.00),
(12,'Ganesh Naidu','+91 98765 43221',NULL,NULL,'Koradi Road','Nagpur',16000.00),
(13,'Walk-in Customer','0000000000',NULL,NULL,NULL,'Nagpur',0.00),
(14,'Jyoti Verma','+91 98765 43222','jyoti.v@gmail.com',NULL,'Trimurti Nagar','Nagpur',26000.00);

-- -------------------------------------------------------------- products
-- tracking='imei' for handsets, 'quantity' for accessories
INSERT INTO products (id, sku, name, brand_id, category_id, tracking, cost_price, sale_price, gst_rate, hsn_code, low_stock_at) VALUES
(1,'APL-15P-128','iPhone 15 Plus 128GB',1,1,'imei',72900.00,79900.00,18.00,'8517',2),
(2,'APL-15-128','iPhone 15 128GB',1,1,'imei',67900.00,74900.00,18.00,'8517',2),
(3,'APL-13-128','iPhone 13 128GB',1,1,'imei',44900.00,49900.00,18.00,'8517',2),
(4,'SAM-S24-256','Samsung Galaxy S24 256GB',2,1,'imei',64900.00,72999.00,18.00,'8517',2),
(5,'SAM-A55-128','Samsung Galaxy A55 128GB',2,1,'imei',30900.00,34999.00,18.00,'8517',4),
(6,'SAM-M14-128','Samsung Galaxy M14 128GB',2,1,'imei',11400.00,13499.00,18.00,'8517',6),
(7,'ONE-12R-256','OnePlus 12R 256GB',3,1,'imei',36900.00,39999.00,18.00,'8517',3),
(8,'ONE-N30-128','OnePlus Nord CE4 128GB',3,1,'imei',21900.00,24999.00,18.00,'8517',4),
(9,'XIA-14-256','Xiaomi 14 256GB',4,1,'imei',52900.00,59999.00,18.00,'8517',2),
(10,'XIA-RN13-128','Redmi Note 13 5G 128GB',4,1,'imei',15900.00,18999.00,18.00,'8517',6),
(11,'XIA-13C-64','Redmi 13C 64GB',4,1,'imei',7400.00,8999.00,18.00,'8517',8),
(12,'VIV-V30-256','Vivo V30 256GB',5,1,'imei',31900.00,35999.00,18.00,'8517',3),
(13,'VIV-Y28-128','Vivo Y28 128GB',5,1,'imei',12900.00,15499.00,18.00,'8517',6),
(14,'OPP-R11-256','OPPO Reno 11 256GB',6,1,'imei',28900.00,32999.00,18.00,'8517',3),
(15,'OPP-A79-128','OPPO A79 128GB',6,1,'imei',14400.00,16999.00,18.00,'8517',5),
(16,'REA-12P-256','Realme 12 Pro 256GB',7,1,'imei',23900.00,27499.00,18.00,'8517',3),
(17,'REA-N55-128','Realme Narzo 70 128GB',7,1,'imei',13900.00,16499.00,18.00,'8517',5),
(18,'SAM-F16','Samsung Guru Music 2 (feature)',2,2,'quantity',1290.00,1699.00,18.00,'8517',10),
(19,'NOK-105','Nokia 105 Classic',2,2,'quantity',990.00,1349.00,18.00,'8517',10),
(20,'SAM-TAB-A9','Samsung Galaxy Tab A9',2,3,'imei',15900.00,18999.00,18.00,'8471',2),
(21,'APL-WCH-S9','Apple Watch Series 9 41mm',1,11,'imei',31900.00,36900.00,18.00,'9102',2),
(22,'REA-WCH-S2','Realme Watch S2',7,11,'quantity',3100.00,4299.00,18.00,'9102',6),
(23,'APL-20W','Apple 20W USB-C Adapter',1,4,'quantity',1490.00,1999.00,18.00,'8504',10),
(24,'SAM-25W','Samsung 25W Travel Adapter',2,4,'quantity',990.00,1499.00,18.00,'8504',12),
(25,'XIA-33W','Xiaomi 33W Fast Charger',4,4,'quantity',590.00,899.00,18.00,'8504',15),
(26,'USBC-CABLE-1M','USB-C Braided Cable 1m',8,4,'quantity',180.00,399.00,18.00,'8544',25),
(27,'BOAT-AIRD-141','boAt Airdopes 141 TWS',8,5,'quantity',1090.00,1699.00,18.00,'8518',12),
(28,'BOAT-BASS-100','boAt Bassheads 100 Wired',8,5,'quantity',290.00,499.00,18.00,'8518',20),
(29,'JBL-T110','JBL Tune 110 Wired',9,5,'quantity',690.00,999.00,18.00,'8518',10),
(30,'JBL-T770NC','JBL Tune 770NC',9,6,'quantity',5490.00,6999.00,18.00,'8518',6),
(31,'SONY-CH520','Sony WH-CH520',9,6,'quantity',3290.00,4499.00,18.00,'8518',6),
(32,'COVER-UNIV-S','Universal Silicone Cover (S)',8,7,'quantity',60.00,199.00,18.00,'3926',30),
(33,'COVER-UNIV-L','Universal Silicone Cover (L)',8,7,'quantity',70.00,249.00,18.00,'3926',30),
(34,'TG-UNIV-9H','Tempered Glass 9H Universal',8,8,'quantity',35.00,149.00,18.00,'7007',40),
(35,'TG-IP15','Tempered Glass iPhone 15',8,8,'quantity',90.00,299.00,18.00,'7007',20),
(36,'PB-10000','Power Bank 10000mAh 22.5W',8,9,'quantity',890.00,1499.00,18.00,'8507',8),
(37,'PB-20000','Power Bank 20000mAh 65W',9,9,'quantity',2190.00,2999.00,18.00,'8507',6),
(38,'SD-64','SanDisk 64GB microSD',8,10,'quantity',420.00,699.00,18.00,'8523',15),
(39,'SD-128','SanDisk 128GB microSD',8,10,'quantity',790.00,1199.00,18.00,'8523',12),
(40,'OTG-TYPEC','Type-C OTG Adapter',8,4,'quantity',40.00,149.00,18.00,'8544',25),
(41,'EARBUD-C','boAt C Type-C Earphones',8,5,'quantity',390.00,699.00,18.00,'8518',15),
(42,'SCREEN-GUARD-IP','iPhone Screen Guard (matte)',8,8,'quantity',110.00,349.00,18.00,'7007',20),
(43,'DATA-RECOVERY','Data recovery service',NULL,12,'quantity',0.00,1500.00,18.00,'9987',0),
(44,'SCREEN-REPL-IP','iPhone screen replacement (service)',NULL,12,'quantity',0.00,7999.00,18.00,'9987',0),
(45,'SAM-M35-128','Samsung Galaxy M35 128GB',2,1,'imei',16900.00,19999.00,18.00,'8517',4),
(46,'VIV-T3-128','Vivo T3x 128GB',5,1,'imei',12900.00,15999.00,18.00,'8517',4);


-- ------------------------------------------------- opening stock (accessories)
-- One consignment that stocked the accessories shelf before the demo window.
INSERT INTO purchases (id, bill_no, supplier_id, bill_date, subtotal, gst_total, total, paid_amount, status, notes, created_by, created_at) VALUES
(9,'PUR-00009',5,'2026-08-15',146930.00,22410.00,146930.00,146930.00,'paid','Opening accessories stock',1,'2026-08-15 09:40:00');

INSERT INTO purchase_items (purchase_id, product_id, qty, unit_cost, gst_rate, line_total) VALUES
(9,18,15,1290.00,18.00,19350.00),
(9,19,20,990.00,18.00,19800.00),
(9,22,12,3100.00,18.00,37200.00),
(9,24,25,990.00,18.00,24750.00),
(9,25,20,590.00,18.00,11800.00),
(9,26,50,180.00,18.00,9000.00),
(9,28,40,290.00,18.00,11600.00),
(9,33,40,70.00,18.00,2800.00),
(9,35,30,90.00,18.00,2700.00),
(9,39,25,790.00,18.00,19750.00),
(9,40,40,40.00,18.00,1600.00),
(9,41,25,390.00,18.00,9750.00),
(9,42,30,110.00,18.00,3300.00);

INSERT INTO stock_movements (product_id, qty_change, reason, ref_type, ref_id, note, created_by, created_at) VALUES
(18,15,'purchase','purchase',9,'Opening stock',1,'2026-08-15 09:45:00'),
(19,20,'purchase','purchase',9,'Opening stock',1,'2026-08-15 09:45:00'),
(22,12,'purchase','purchase',9,'Opening stock',1,'2026-08-15 09:45:00'),
(24,25,'purchase','purchase',9,'Opening stock',1,'2026-08-15 09:45:00'),
(25,20,'purchase','purchase',9,'Opening stock',1,'2026-08-15 09:45:00'),
(26,50,'purchase','purchase',9,'Opening stock',1,'2026-08-15 09:45:00'),
(28,40,'purchase','purchase',9,'Opening stock',1,'2026-08-15 09:45:00'),
(33,40,'purchase','purchase',9,'Opening stock',1,'2026-08-15 09:45:00'),
(35,30,'purchase','purchase',9,'Opening stock',1,'2026-08-15 09:45:00'),
(39,25,'purchase','purchase',9,'Opening stock',1,'2026-08-15 09:45:00'),
(40,40,'purchase','purchase',9,'Opening stock',1,'2026-08-15 09:45:00'),
(41,25,'purchase','purchase',9,'Opening stock',1,'2026-08-15 09:45:00'),
(42,30,'purchase','purchase',9,'Opening stock',1,'2026-08-15 09:45:00');

INSERT INTO payments (party_type, party_id, purchase_id, amount, method, reference, paid_at, created_by) VALUES
('supplier',5,9,146930.00,'bank','NEFT-OPEN-ACC','2026-08-15 16:00:00',1);

-- ------------------------------------------------------ purchase history
INSERT INTO purchases (id, bill_no, supplier_id, bill_date, subtotal, gst_total, total, paid_amount, status, notes, created_by, created_at) VALUES
(1,'PUR-00001',1,'2026-08-18',741900.00,113172.20,741900.00,741900.00,'paid','Opening consignment',1,'2026-08-18 10:20:00'),
(2,'PUR-00002',4,'2026-09-02',268400.00,40942.37,268400.00,200000.00,'partial','Samsung Sept restock',2,'2026-09-02 11:05:00'),
(3,'PUR-00003',5,'2026-09-12',68420.00,10436.95,68420.00,68420.00,'paid','Accessories – chargers, glass',2,'2026-09-12 16:40:00'),
(4,'PUR-00004',3,'2026-09-28',220600.00,33650.85,220600.00,220600.00,'paid','Apple September allocation',1,'2026-09-28 09:55:00'),
(5,'PUR-00005',6,'2026-10-08',92760.00,14149.83,92760.00,50000.00,'partial','Audio + power banks',2,'2026-10-08 14:12:00'),
(6,'PUR-00006',2,'2026-10-21',189900.00,28967.80,189900.00,189900.00,'paid','OnePlus / Vivo restock',2,'2026-10-21 12:30:00'),
(7,'PUR-00007',7,'2026-11-04',56300.00,8588.14,56300.00,56300.00,'paid','Realme November',2,'2026-11-04 10:45:00'),
(8,'PUR-00008',8,'2026-11-16',34680.00,5290.17,34680.00,0.00,'open','JBL order – 30 day credit',1,'2026-11-16 15:20:00');

INSERT INTO purchase_items (purchase_id, product_id, qty, unit_cost, gst_rate, line_total) VALUES
(1,1,2,72900.00,18.00,145800.00),
(1,2,3,67900.00,18.00,203700.00),
(1,3,4,44900.00,18.00,179600.00),
(1,4,1,64900.00,18.00,64900.00),
(1,5,4,30900.00,18.00,123600.00),
(1,11,3,7400.00,18.00,22200.00),
(2,5,4,30900.00,18.00,123600.00),
(2,6,6,11400.00,18.00,68400.00),
(2,45,4,16900.00,18.00,67600.00),
(2,18,4,1290.00,18.00,5160.00),
(3,23,20,1490.00,18.00,29800.00),
(3,25,10,590.00,18.00,5900.00),
(3,32,40,60.00,18.00,2400.00),
(3,34,40,35.00,18.00,1400.00),
(3,38,20,420.00,18.00,8400.00),
(3,27,20,1090.00,18.00,21800.00),
(3,40,20,40.00,18.00,800.00),
(4,2,2,67900.00,18.00,135800.00),
(4,3,1,44900.00,18.00,44900.00),
(4,21,1,31900.00,18.00,31900.00),
(5,30,8,5490.00,18.00,43920.00),
(5,36,20,890.00,18.00,17800.00),
(5,37,8,2190.00,18.00,17520.00),
(6,7,3,36900.00,18.00,110700.00),
(6,8,3,21900.00,18.00,65700.00),
(6,13,3,12900.00,18.00,38700.00),
(7,16,2,23900.00,18.00,47800.00),
(7,17,1,13900.00,18.00,13900.00),
(8,31,6,3290.00,18.00,19740.00),
(8,29,20,690.00,18.00,9480.00),
(8,41,10,390.00,18.00,3900.00);

-- ------------------------------------------------------ IMEI stock units
-- in_stock units (some will be sold by the sales below)
INSERT INTO stock_units (product_id, imei1, imei2, purchase_id, cost_price, status, received_at) VALUES
(1,'357981020001001','357981020001009',1,72900.00,'in_stock','2026-08-18 10:30:00'),
(1,'357981020001002','357981020001010',1,72900.00,'in_stock','2026-08-18 10:30:00'),
(2,'357981020002001','357981020002009',1,67900.00,'in_stock','2026-08-18 10:30:00'),
(2,'357981020002002','357981020002010',1,67900.00,'in_stock','2026-08-18 10:30:00'),
(2,'357981020002003','357981020002011',1,67900.00,'in_stock','2026-08-18 10:30:00'),
(2,'357981020002004','357981020002012',4,67900.00,'in_stock','2026-09-28 10:05:00'),
(2,'357981020002005','357981020002013',4,67900.00,'in_stock','2026-09-28 10:05:00'),
(3,'357981020003001','357981020003009',1,44900.00,'in_stock','2026-08-18 10:30:00'),
(3,'357981020003002','357981020003010',1,44900.00,'in_stock','2026-08-18 10:30:00'),
(3,'357981020003003','357981020003011',1,44900.00,'in_stock','2026-08-18 10:30:00'),
(3,'357981020003004','357981020003012',4,44900.00,'in_stock','2026-09-28 10:05:00'),
(4,'357981020004001',NULL,1,64900.00,'in_stock','2026-08-18 10:30:00'),
(5,'357981020005001','357981020005009',1,30900.00,'in_stock','2026-08-18 10:30:00'),
(5,'357981020005002','357981020005010',1,30900.00,'in_stock','2026-08-18 10:30:00'),
(5,'357981020005003','357981020005011',1,30900.00,'in_stock','2026-08-18 10:30:00'),
(5,'357981020005004','357981020005012',1,30900.00,'in_stock','2026-08-18 10:30:00'),
(6,'357981020006001','357981020006009',2,11400.00,'in_stock','2026-09-02 11:20:00'),
(6,'357981020006002','357981020006010',2,11400.00,'in_stock','2026-09-02 11:20:00'),
(6,'357981020006003','357981020006011',2,11400.00,'in_stock','2026-09-02 11:20:00'),
(7,'357981020007001','357981020007009',6,36900.00,'in_stock','2026-10-21 12:45:00'),
(7,'357981020007002','357981020007010',6,36900.00,'in_stock','2026-10-21 12:45:00'),
(8,'357981020008001','357981020008009',6,21900.00,'in_stock','2026-10-21 12:45:00'),
(8,'357981020008002','357981020008010',6,21900.00,'in_stock','2026-10-21 12:45:00'),
(11,'357981020011001','357981020011009',1,7400.00,'in_stock','2026-08-18 10:30:00'),
(11,'357981020011002','357981020011010',1,7400.00,'in_stock','2026-08-18 10:30:00'),
(13,'357981020013001','357981020013009',6,12900.00,'in_stock','2026-10-21 12:45:00'),
(13,'357981020013002','357981020013010',6,12900.00,'in_stock','2026-10-21 12:45:00'),
(16,'357981020016001','357981020016009',7,23900.00,'in_stock','2026-11-04 11:00:00'),
(16,'357981020016002','357981020016010',7,23900.00,'in_stock','2026-11-04 11:00:00'),
(17,'357981020017001','357981020017009',7,13900.00,'in_stock','2026-11-04 11:00:00'),
(20,'357981020020001',NULL,1,15900.00,'in_stock','2026-08-18 10:30:00'),
(21,'357981020021001',NULL,4,31900.00,'in_stock','2026-09-28 10:05:00'),
(45,'357981020045001','357981020045009',2,16900.00,'in_stock','2026-09-02 11:20:00'),
(45,'357981020045002','357981020045010',2,16900.00,'in_stock','2026-09-02 11:20:00'),
(45,'357981020045003','357981020045011',2,16900.00,'in_stock','2026-09-02 11:20:00'),
(46,'357981020046001','357981020046009',6,12900.00,'in_stock','2026-10-21 12:45:00'),
(9,'357981020009001','357981020009010',1,52900.00,'in_stock','2026-08-18 10:30:00'),
(10,'357981020010001','357981020010009',1,15900.00,'in_stock','2026-08-18 10:30:00'),
(10,'357981020010002','357981020010010',1,15900.00,'in_stock','2026-08-18 10:30:00');

-- --------------------------------------------------- accessory movements
INSERT INTO stock_movements (product_id, qty_change, reason, ref_type, ref_id, note, created_by, created_at) VALUES
(18,4,'purchase','purchase',2,'Bill PUR-00002',2,'2026-09-02 11:20:00'),
(23,20,'purchase','purchase',3,'Bill PUR-00003',2,'2026-09-12 16:50:00'),
(25,10,'purchase','purchase',3,'Bill PUR-00003',2,'2026-09-12 16:50:00'),
(32,40,'purchase','purchase',3,'Bill PUR-00003',2,'2026-09-12 16:50:00'),
(34,40,'purchase','purchase',3,'Bill PUR-00003',2,'2026-09-12 16:50:00'),
(38,20,'purchase','purchase',3,'Bill PUR-00003',2,'2026-09-12 16:50:00'),
(27,20,'purchase','purchase',3,'Bill PUR-00003',2,'2026-09-12 16:50:00'),
(40,20,'purchase','purchase',3,'Bill PUR-00003',2,'2026-09-12 16:50:00'),
(30,8,'purchase','purchase',5,'Bill PUR-00005',2,'2026-10-08 14:20:00'),
(36,20,'purchase','purchase',5,'Bill PUR-00005',2,'2026-10-08 14:20:00'),
(37,8,'purchase','purchase',5,'Bill PUR-00005',2,'2026-10-08 14:20:00'),
(31,6,'purchase','purchase',8,'Bill PUR-00008',1,'2026-11-16 15:30:00'),
(29,20,'purchase','purchase',8,'Bill PUR-00008',1,'2026-11-16 15:30:00'),
(41,10,'purchase','purchase',8,'Bill PUR-00008',1,'2026-11-16 15:30:00');

-- --------------------------------------------------------------- sales
-- 30 invoices across Sep–Nov 2026, mixed cash/UPI/card/credit/EMI.
INSERT INTO sales (id, invoice_no, customer_id, sale_date, subtotal, discount, gst_total, total, paid_amount, payment_mode, status, is_emi, finance_company_id, emi_down_payment, emi_months, emi_amount, created_by, created_at) VALUES
(1,'INV-00001',1,'2026-09-05',74900.00,500.00,10855.93,74400.00,74400.00,'upi','completed',0,NULL,0.00,0,0.00,3,'2026-09-05 11:20:00'),
(2,'INV-00002',2,'2026-09-06',34999.00,0.00,5338.83,34999.00,34999.00,'card','completed',0,NULL,0.00,0,0.00,3,'2026-09-06 12:10:00'),
(3,'INV-00003',3,'2026-09-08',13499.00,0.00,2059.17,13499.00,13499.00,'cash','completed',0,NULL,0.00,0,0.00,4,'2026-09-08 16:45:00'),
(4,'INV-00004',NULL,'2026-09-09',1999.00,0.00,304.93,1999.00,1999.00,'cash','completed',0,NULL,0.00,0,0.00,4,'2026-09-09 10:05:00'),
(5,'INV-00005',4,'2026-09-12',49900.00,900.00,7474.58,49000.00,49000.00,'bank','completed',0,NULL,0.00,0,0.00,3,'2026-09-12 17:30:00'),
(6,'INV-00006',5,'2026-09-15',18999.00,0.00,2898.15,18999.00,18999.00,'upi','completed',0,NULL,0.00,0,0.00,4,'2026-09-15 11:55:00'),
(7,'INV-00007',6,'2026-09-18',72999.00,2000.00,10830.36,70999.00,70999.00,'bank','completed',0,NULL,0.00,0,0.00,3,'2026-09-18 15:20:00'),
(8,'INV-00008',7,'2026-09-20',18999.00,0.00,2898.15,18999.00,5000.00,'credit','completed',0,NULL,0.00,0,0.00,4,'2026-09-20 12:40:00'),
(9,'INV-00009',8,'2026-09-22',8999.00,0.00,1372.73,8999.00,8999.00,'cash','completed',0,NULL,0.00,0,0.00,3,'2026-09-22 10:15:00'),
(10,'INV-00010',9,'2026-09-25',36900.00,0.00,5628.81,36900.00,12000.00,'emi','completed',1,1,12000.00,12,2500.00,3,'2026-09-25 18:05:00'),
(11,'INV-00011',10,'2026-10-02',39999.00,1000.00,6101.54,38999.00,38999.00,'card','completed',0,NULL,0.00,0,0.00,4,'2026-10-02 11:35:00'),
(12,'INV-00012',11,'2026-10-04',24999.00,0.00,3813.41,24999.00,24999.00,'upi','completed',0,NULL,0.00,0,0.00,3,'2026-10-04 14:25:00'),
(13,'INV-00013',NULL,'2026-10-06',6999.00,0.00,1067.64,6999.00,6999.00,'cash','completed',0,NULL,0.00,0,0.00,4,'2026-10-06 09:50:00'),
(14,'INV-00014',12,'2026-10-09',72999.00,0.00,11135.44,72999.00,22000.00,'emi','completed',1,2,22000.00,9,6100.00,3,'2026-10-09 16:15:00'),
(15,'INV-00015',1,'2026-10-12',4499.00,0.00,686.29,4499.00,4499.00,'upi','completed',0,NULL,0.00,0,0.00,4,'2026-10-12 12:00:00'),
(16,'INV-00016',13,'2026-10-14',1199.00,0.00,182.90,1199.00,1199.00,'cash','completed',0,NULL,0.00,0,0.00,3,'2026-10-14 10:30:00'),
(17,'INV-00017',14,'2026-10-16',18999.00,500.00,2898.15,18499.00,18499.00,'card','completed',0,NULL,0.00,0,0.00,4,'2026-10-16 15:45:00'),
(18,'INV-00018',2,'2026-10-19',34999.00,1500.00,5338.83,33499.00,33499.00,'bank','completed',0,NULL,0.00,0,0.00,3,'2026-10-19 11:10:00'),
(19,'INV-00019',5,'2026-10-22',2797.00,0.00,426.66,2797.00,2797.00,'upi','completed',0,NULL,0.00,0,0.00,4,'2026-10-22 17:20:00'),
(20,'INV-00020',3,'2026-10-26',16499.00,0.00,2516.80,16499.00,16499.00,'cash','completed',0,NULL,0.00,0,0.00,3,'2026-10-26 12:35:00'),
(21,'INV-00021',4,'2026-11-02',79900.00,2500.00,11840.34,77400.00,77400.00,'bank','completed',0,NULL,0.00,0,0.00,3,'2026-11-02 13:15:00'),
(22,'INV-00022',7,'2026-11-04',4498.00,0.00,686.08,4498.00,4498.00,'upi','completed',0,NULL,0.00,0,0.00,4,'2026-11-04 10:05:00'),
(23,'INV-00023',13,'2026-11-06',999.00,0.00,152.39,999.00,999.00,'cash','completed',0,NULL,0.00,0,0.00,4,'2026-11-06 09:40:00'),
(24,'INV-00024',8,'2026-11-09',16499.00,0.00,2516.80,16499.00,16499.00,'card','completed',0,NULL,0.00,0,0.00,3,'2026-11-09 16:30:00'),
(25,'INV-00025',9,'2026-11-12',59999.00,0.00,9152.39,59999.00,59999.00,'upi','completed',0,NULL,0.00,0,0.00,3,'2026-11-12 11:25:00'),
(26,'INV-00026',10,'2026-11-16',13499.00,0.00,2059.17,13499.00,13499.00,'cash','completed',0,NULL,0.00,0,0.00,4,'2026-11-16 14:50:00'),
(27,'INV-00027',11,'2026-11-20',49900.00,0.00,7611.86,49900.00,15000.00,'emi','completed',1,3,15000.00,18,2100.00,3,'2026-11-20 17:05:00'),
(28,'INV-00028',12,'2026-11-23',8999.00,0.00,1372.73,8999.00,8999.00,'upi','completed',0,NULL,0.00,0,0.00,4,'2026-11-23 12:15:00'),
(29,'INV-00029',14,'2026-11-26',36900.00,0.00,5628.81,36900.00,8000.00,'credit','completed',0,NULL,0.00,0,0.00,3,'2026-11-26 15:40:00'),
(30,'INV-00030',1,'2026-11-28',1798.00,0.00,274.27,1798.00,1798.00,'cash','cancelled',0,NULL,0.00,0,0.00,4,'2026-11-28 10:20:00');

-- sale lines: handsets reference a specific stock unit, accessories qty only
INSERT INTO sale_items (id, sale_id, product_id, stock_unit_id, description, qty, unit_price, discount, gst_rate, line_total) VALUES
(1,1,2,(SELECT id FROM stock_units WHERE imei1='357981020002001'),NULL,1,74900.00,500.00,18.00,74400.00),
(2,2,5,(SELECT id FROM stock_units WHERE imei1='357981020005001'),NULL,1,34999.00,0.00,18.00,34999.00),
(3,3,6,(SELECT id FROM stock_units WHERE imei1='357981020006001'),NULL,1,13499.00,0.00,18.00,13499.00),
(4,4,23,NULL,NULL,1,1999.00,0.00,18.00,1999.00),
(5,5,3,(SELECT id FROM stock_units WHERE imei1='357981020003001'),NULL,1,49900.00,900.00,18.00,49000.00),
(6,6,20,(SELECT id FROM stock_units WHERE imei1='357981020020001'),NULL,1,18999.00,0.00,18.00,18999.00),
(7,7,4,(SELECT id FROM stock_units WHERE imei1='357981020004001'),NULL,1,72999.00,2000.00,18.00,70999.00),
(8,8,10,(SELECT id FROM stock_units WHERE imei1='357981020010001'),NULL,1,18999.00,0.00,18.00,18999.00),
(9,9,11,(SELECT id FROM stock_units WHERE imei1='357981020011001'),NULL,1,8999.00,0.00,18.00,8999.00),
(10,10,21,(SELECT id FROM stock_units WHERE imei1='357981020021001'),NULL,1,36900.00,0.00,18.00,36900.00),
(11,11,7,(SELECT id FROM stock_units WHERE imei1='357981020007001'),NULL,1,39999.00,1000.00,18.00,38999.00),
(12,12,8,(SELECT id FROM stock_units WHERE imei1='357981020008001'),NULL,1,24999.00,0.00,18.00,24999.00),
(13,13,30,NULL,NULL,1,6999.00,0.00,18.00,6999.00),
(14,14,2,(SELECT id FROM stock_units WHERE imei1='357981020002002'),NULL,1,72999.00,0.00,18.00,72999.00),
(15,15,31,NULL,NULL,1,4499.00,0.00,18.00,4499.00),
(16,16,24,NULL,NULL,1,1199.00,0.00,18.00,1199.00),
(17,17,45,(SELECT id FROM stock_units WHERE imei1='357981020045001'),NULL,1,19999.00,500.00,18.00,18499.00),
(18,18,5,(SELECT id FROM stock_units WHERE imei1='357981020005002'),NULL,1,34999.00,1500.00,18.00,33499.00),
(19,19,27,NULL,NULL,1,1699.00,0.00,18.00,1699.00),
(20,19,26,NULL,NULL,1,399.00,0.00,18.00,399.00),
(21,19,38,NULL,NULL,1,699.00,0.00,18.00,699.00),
(22,20,13,(SELECT id FROM stock_units WHERE imei1='357981020013001'),NULL,1,16499.00,0.00,18.00,16499.00),
(23,21,1,(SELECT id FROM stock_units WHERE imei1='357981020001001'),NULL,1,79900.00,2500.00,18.00,77400.00),
(24,22,36,NULL,NULL,1,1499.00,0.00,18.00,1499.00),
(25,22,37,NULL,NULL,1,2999.00,0.00,18.00,2999.00),
(26,23,29,NULL,NULL,1,999.00,0.00,18.00,999.00),
(27,24,17,(SELECT id FROM stock_units WHERE imei1='357981020017001'),NULL,1,16499.00,0.00,18.00,16499.00),
(28,25,9,(SELECT id FROM stock_units WHERE imei1='357981020009001'),NULL,1,59999.00,0.00,18.00,59999.00),
(29,26,6,(SELECT id FROM stock_units WHERE imei1='357981020006002'),NULL,1,13499.00,0.00,18.00,13499.00),
(30,27,3,(SELECT id FROM stock_units WHERE imei1='357981020003002'),NULL,1,49900.00,0.00,18.00,49900.00),
(31,28,11,(SELECT id FROM stock_units WHERE imei1='357981020011002'),NULL,1,8999.00,0.00,18.00,8999.00),
(32,29,16,(SELECT id FROM stock_units WHERE imei1='357981020016001'),NULL,1,36900.00,0.00,18.00,36900.00),
(33,30,25,NULL,NULL,2,899.00,0.00,18.00,1798.00);

-- mark sold units + link them to their invoice
UPDATE stock_units SET status='sold', sale_id=1,  sold_at='2026-09-05 11:20:00' WHERE imei1='357981020002001';
UPDATE stock_units SET status='sold', sale_id=2,  sold_at='2026-09-06 12:10:00' WHERE imei1='357981020005001';
UPDATE stock_units SET status='sold', sale_id=3,  sold_at='2026-09-08 16:45:00' WHERE imei1='357981020006001';
UPDATE stock_units SET status='sold', sale_id=5,  sold_at='2026-09-12 17:30:00' WHERE imei1='357981020003001';
UPDATE stock_units SET status='sold', sale_id=6,  sold_at='2026-09-15 11:55:00' WHERE imei1='357981020020001';
UPDATE stock_units SET status='sold', sale_id=7,  sold_at='2026-09-18 15:20:00' WHERE imei1='357981020004001';
UPDATE stock_units SET status='sold', sale_id=8,  sold_at='2026-09-20 12:40:00' WHERE imei1='357981020010001';
UPDATE stock_units SET status='sold', sale_id=10, sold_at='2026-09-25 18:05:00' WHERE imei1='357981020021001';
UPDATE stock_units SET status='sold', sale_id=11, sold_at='2026-10-02 11:35:00' WHERE imei1='357981020007001';
UPDATE stock_units SET status='sold', sale_id=12, sold_at='2026-10-04 14:25:00' WHERE imei1='357981020008001';
UPDATE stock_units SET status='sold', sale_id=14, sold_at='2026-10-09 16:15:00' WHERE imei1='357981020002002';
UPDATE stock_units SET status='sold', sale_id=17, sold_at='2026-10-16 15:45:00' WHERE imei1='357981020045001';
UPDATE stock_units SET status='sold', sale_id=18, sold_at='2026-10-19 11:10:00' WHERE imei1='357981020005002';
UPDATE stock_units SET status='sold', sale_id=20, sold_at='2026-10-26 12:35:00' WHERE imei1='357981020013001';
UPDATE stock_units SET status='sold', sale_id=21, sold_at='2026-11-02 13:15:00' WHERE imei1='357981020001001';
UPDATE stock_units SET status='sold', sale_id=24, sold_at='2026-11-09 16:30:00' WHERE imei1='357981020017001';
UPDATE stock_units SET status='sold', sale_id=25, sold_at='2026-11-12 11:25:00' WHERE imei1='357981020009001';
UPDATE stock_units SET status='sold', sale_id=26, sold_at='2026-11-16 14:50:00' WHERE imei1='357981020006002';
UPDATE stock_units SET status='sold', sale_id=27, sold_at='2026-11-20 17:05:00' WHERE imei1='357981020003002';
UPDATE stock_units SET status='sold', sale_id=28, sold_at='2026-11-23 12:15:00' WHERE imei1='357981020011002';
UPDATE stock_units SET status='sold', sale_id=29, sold_at='2026-11-26 15:40:00' WHERE imei1='357981020016001';

-- accessory outflows matching the lines above
INSERT INTO stock_movements (product_id, qty_change, reason, ref_type, ref_id, note, created_by, created_at) VALUES
(23,-1,'sale','sale',4,'Invoice INV-00004',4,'2026-09-09 10:05:00'),
(30,-1,'sale','sale',13,'Invoice INV-00013',4,'2026-10-06 09:50:00'),
(31,-1,'sale','sale',15,'Invoice INV-00015',4,'2026-10-12 12:00:00'),
(24,-1,'sale','sale',16,'Invoice INV-00016',3,'2026-10-14 10:30:00'),
(27,-1,'sale','sale',19,'Invoice INV-00019',4,'2026-10-22 17:20:00'),
(26,-1,'sale','sale',19,'Invoice INV-00019',4,'2026-10-22 17:20:00'),
(38,-1,'sale','sale',19,'Invoice INV-00019',4,'2026-10-22 17:20:00'),
(36,-1,'sale','sale',22,'Invoice INV-00022',4,'2026-11-04 10:05:00'),
(37,-1,'sale','sale',22,'Invoice INV-00022',4,'2026-11-04 10:05:00'),
(29,-1,'sale','sale',23,'Invoice INV-00023',4,'2026-11-06 09:40:00'),
(25,-2,'sale','sale',30,'Cancelled invoice INV-00030',4,'2026-11-28 10:20:00'),
(25,2,'return','sale',30,'Cancelled invoice INV-00030',4,'2026-11-28 10:35:00');

-- ------------------------------------------------------------- payments
INSERT INTO payments (party_type, party_id, sale_id, purchase_id, amount, method, reference, paid_at, created_by) VALUES
('customer',1,1,NULL,74400.00,'upi','UPI-9823-4412','2026-09-05 11:20:00',3),
('customer',2,2,NULL,34999.00,'card','HDFC-POS-77341','2026-09-06 12:10:00',3),
('customer',3,3,NULL,13499.00,'cash',NULL,'2026-09-08 16:45:00',4),
('customer',0,4,NULL,1999.00,'cash',NULL,'2026-09-09 10:05:00',4),
('customer',4,5,NULL,49000.00,'bank','NEFT-998211','2026-09-12 17:30:00',3),
('customer',5,6,NULL,18999.00,'upi','UPI-4410-9921','2026-09-15 11:55:00',4),
('customer',6,7,NULL,70999.00,'bank','RTGS-778122','2026-09-18 15:20:00',3),
('customer',7,8,NULL,5000.00,'cash',NULL,'2026-09-20 12:40:00',4),
('customer',8,9,NULL,8999.00,'cash',NULL,'2026-09-22 10:15:00',3),
('customer',9,10,NULL,12000.00,'cash','EMI down payment','2026-09-25 18:05:00',3),
('customer',10,11,NULL,38999.00,'card','ICICI-POS-11209','2026-10-02 11:35:00',4),
('customer',11,12,NULL,24999.00,'upi','UPI-7712-3380','2026-10-04 14:25:00',3),
('customer',0,13,NULL,6999.00,'cash',NULL,'2026-10-06 09:50:00',4),
('customer',12,14,NULL,22000.00,'cash','EMI down payment','2026-10-09 16:15:00',3),
('customer',1,15,NULL,4499.00,'upi','UPI-3310-9981','2026-10-12 12:00:00',4),
('customer',0,16,NULL,1199.00,'cash',NULL,'2026-10-14 10:30:00',3),
('customer',14,17,NULL,18499.00,'card','SBI-POS-44129','2026-10-16 15:45:00',4),
('customer',2,18,NULL,33499.00,'bank','NEFT-120933','2026-10-19 11:10:00',3),
('customer',5,19,NULL,2797.00,'upi','UPI-8812-4410','2026-10-22 17:20:00',4),
('customer',3,20,NULL,16499.00,'cash',NULL,'2026-10-26 12:35:00',3),
('customer',4,21,NULL,77400.00,'bank','RTGS-882910','2026-11-02 13:15:00',3),
('customer',7,22,NULL,4498.00,'upi','UPI-1102-7734','2026-11-04 10:05:00',4),
('customer',0,23,NULL,999.00,'cash',NULL,'2026-11-06 09:40:00',4),
('customer',8,24,NULL,16499.00,'card','AXIS-POS-55210','2026-11-09 16:30:00',3),
('customer',9,25,NULL,59999.00,'upi','UPI-9910-2201','2026-11-12 11:25:00',3),
('customer',10,26,NULL,13499.00,'cash',NULL,'2026-11-16 14:50:00',4),
('customer',11,27,NULL,15000.00,'cash','EMI down payment','2026-11-20 17:05:00',3),
('customer',12,28,NULL,8999.00,'upi','UPI-4412-9901','2026-11-23 12:15:00',4),
('customer',14,29,NULL,8000.00,'cash',NULL,'2026-11-26 15:40:00',3),
('customer',1,30,NULL,-1798.00,'cash','Refund – invoice cancelled','2026-11-28 10:35:00',4),
-- supplier payments matching the purchase paid_amount column
('supplier',1,NULL,1,741900.00,'bank','NEFT-OPEN-001','2026-08-20 10:00:00',1),
('supplier',4,NULL,2,200000.00,'bank','NEFT-SAM-441','2026-09-05 11:00:00',2),
('supplier',5,NULL,3,68420.00,'cash',NULL,'2026-09-12 17:00:00',2),
('supplier',3,NULL,4,220600.00,'bank','RTGS-APPLE-22','2026-09-30 09:30:00',1),
('supplier',6,NULL,5,50000.00,'bank','NEFT-PP-771','2026-10-10 10:15:00',2),
('supplier',2,NULL,6,189900.00,'bank','NEFT-VTH-991','2026-10-23 12:00:00',2),
('supplier',7,NULL,7,56300.00,'upi','UPI-REALME-88','2026-11-04 11:30:00',2);

-- -------------------------------------------------------------- expenses
INSERT INTO expenses (category, description, amount, paid_at, method, reference, created_by, created_at) VALUES
('rent','Shop rent – August 2026',45000.00,'2026-08-01','bank','NEFT-RENT-AUG',1,'2026-08-01 09:00:00'),
('salary','Staff salary – August 2026',98000.00,'2026-08-31','bank','NEFT-SAL-AUG',1,'2026-08-31 18:00:00'),
('electricity','MSEB bill – August',9200.00,'2026-08-12','upi','MSEB-AUG-8821',2,'2026-08-12 11:00:00'),
('rent','Shop rent – September 2026',45000.00,'2026-09-01','bank','NEFT-RENT-SEP',1,'2026-09-01 09:00:00'),
('salary','Staff salary – September 2026',98000.00,'2026-09-30','bank','NEFT-SAL-SEP',1,'2026-09-30 18:00:00'),
('internet','Airtel broadband – Sept',1499.00,'2026-09-08','card','AIR-9912',2,'2026-09-08 10:30:00'),
('marketing','Instagram ads – festive push',12000.00,'2026-09-22','card','META-991',2,'2026-09-22 15:00:00'),
('electricity','MSEB bill – September',10400.00,'2026-09-14','upi','MSEB-SEP-1120',2,'2026-09-14 11:00:00'),
('rent','Shop rent – October 2026',45000.00,'2026-10-01','bank','NEFT-RENT-OCT',1,'2026-10-01 09:00:00'),
('salary','Staff salary – October 2026',101000.00,'2026-10-31','bank','NEFT-SAL-OCT',1,'2026-10-31 18:00:00'),
('internet','Airtel broadband – Oct',1499.00,'2026-10-08','card','AIR-1102',2,'2026-10-08 10:30:00'),
('transport','Courier & stock transport',3400.00,'2026-10-18','cash',NULL,2,'2026-10-18 16:00:00'),
('maintenance','Air-conditioner servicing',2800.00,'2026-10-24','upi','AC-SERV-77',2,'2026-10-24 12:00:00'),
('rent','Shop rent – November 2026',45000.00,'2026-11-01','bank','NEFT-RENT-NOV',1,'2026-11-01 09:00:00'),
('salary','Staff salary – November 2026',101000.00,'2026-11-28','bank','NEFT-SAL-NOV',1,'2026-11-28 18:00:00'),
('internet','Airtel broadband – Nov',1499.00,'2026-11-08','card','AIR-2210',2,'2026-11-08 10:30:00'),
('electricity','MSEB bill – November',11300.00,'2026-11-13','upi','MSEB-NOV-2291',2,'2026-11-13 11:00:00'),
('marketing','Diwali hoardings',18500.00,'2026-11-06','bank','HOARD-221',2,'2026-11-06 14:00:00'),
('misc','Stationery and packaging',2100.00,'2026-11-19','cash',NULL,4,'2026-11-19 17:00:00');

-- --------------------------------------------------------------- returns
INSERT INTO sale_returns (id, return_no, sale_id, return_date, reason, refund_amount, restock, created_by) VALUES
(1,'RET-00001',17,'2026-10-18','Customer changed mind on colour',18499.00,1,2);

INSERT INTO sale_return_items (return_id, sale_item_id, qty, amount) VALUES
(1,17,1,18499.00);

UPDATE stock_units SET status='returned', sale_id=NULL, sold_at=NULL WHERE imei1='357981020045001';

-- ------------------------------------------------------- doc sequences
INSERT INTO document_sequences (doc_type, prefix, next_no) VALUES
('sale','INV',31),
('purchase','PUR',10),
('sale_return','RET',2);

-- ------------------------------------------------------------- settings
INSERT INTO settings (`key`, `value`) VALUES
('store_name','MobiStock'),
('store_tagline','Mobiles · Accessories · Service'),
('store_address','12 Sitabuldi Main Road, Nagpur 440012'),
('store_phone','+91 90000 00000'),
('store_email','counter@mobistock.local'),
('store_gstin','27ABCDE1234F1Z5'),
('currency','INR'),
('invoice_footer','Goods once sold are returnable within 7 days with the original invoice. IMEI is recorded on this bill.'),
('low_stock_default','5'),
('demo_seed','1');

-- ---------------------------------------------------------- audit trail
INSERT INTO activity_log (user_id, action, entity, entity_id, summary, ip, created_at) VALUES
(1,'auth.login','user',1,'Signed in','127.0.0.1','2026-11-29 09:58:12'),
(2,'purchase.create','purchase',8,'Bill PUR-00008 · ₹34,680.00','127.0.0.1','2026-11-16 15:30:00'),
(3,'sale.create','sale',29,'Invoice INV-00029 · ₹36,900.00','127.0.0.1','2026-11-26 15:40:00'),
(4,'sale.cancel','sale',30,'Cancelled INV-00030 · customer changed mind','127.0.0.1','2026-11-28 10:35:00'),
(2,'sale.return','sale',17,'Return RET-00001 · ₹18,499.00','127.0.0.1','2026-10-18 11:20:00'),
(1,'settings.update','settings',NULL,'Updated store phone number','127.0.0.1','2026-11-20 10:05:00');
