import { loadNodeRuntime } from '@php-wasm/node';
import { PHP } from '@php-wasm/universal';
const id = await loadNodeRuntime('8.4', { emscriptenOptions: { processId: 1 }, withNetworking: true });
const php = new PHP(id);
const r = await php.run({ code: `<?php
mysqli_report(MYSQLI_REPORT_OFF);
$m = mysqli_init(); $m->real_connect('127.0.0.1','root','','mobistock',3306);
echo "-- negative accessory stock --\\n";
$r = $m->query("SELECT p.sku, SUM(sm.qty_change) q FROM stock_movements sm JOIN products p ON p.id=sm.product_id GROUP BY p.id HAVING q < 0");
echo ($r && $r->num_rows) ? "  FOUND\\n" : "  none\\n";
echo "-- invoice totals vs lines --\\n";
$r = $m->query("SELECT s.invoice_no FROM sales s JOIN sale_items si ON si.sale_id=s.id GROUP BY s.id HAVING ABS(s.total - SUM(si.line_total)) > 0.01");
echo ($r && $r->num_rows) ? "  MISMATCH\\n" : "  all match\\n";
echo "-- paid_amount vs payment rows (live invoices) --\\n";
$r = $m->query("SELECT s.invoice_no, s.paid_amount, COALESCE(SUM(p.amount),0) pay FROM sales s LEFT JOIN payments p ON p.sale_id=s.id WHERE s.status <> \'cancelled\' GROUP BY s.id HAVING ABS(s.paid_amount - pay) > 0.01");
if ($r && $r->num_rows) { while ($x=$r->fetch_assoc()) echo "  MISMATCH {$x['invoice_no']} paid={$x['paid_amount']} pay={$x['pay']}\\n"; } else echo "  all match\\n";
echo "-- purchase paid vs payments --\\n";
$r = $m->query("SELECT pu.bill_no, pu.paid_amount, COALESCE(SUM(p.amount),0) pay FROM purchases pu LEFT JOIN payments p ON p.purchase_id=pu.id GROUP BY pu.id HAVING ABS(pu.paid_amount - pay) > 0.01");
if ($r && $r->num_rows) { while ($x=$r->fetch_assoc()) echo "  MISMATCH {$x['bill_no']} paid={$x['paid_amount']} pay={$x['pay']}\\n"; } else echo "  all match\\n";
echo "-- cancelled invoices carry a matching refund --\\n";
$r = $m->query("SELECT s.invoice_no, s.total, COALESCE(SUM(p.amount),0) refunded FROM sales s LEFT JOIN payments p ON p.sale_id=s.id WHERE s.status = \'cancelled\' GROUP BY s.id HAVING ABS(s.refunded + s.total) > 0.01");
echo ($r && $r->num_rows) ? "  MISMATCH\n" : "  all refunded\n";
echo "-- imei sold twice? --\\n";
$r = $m->query("SELECT imei1, COUNT(*) c FROM stock_units GROUP BY imei1 HAVING c > 1");
echo ($r && $r->num_rows) ? "  DUPLICATE\\n" : "  none\\n";
echo "-- low stock --\\n";
$r = $m->query("SELECT COUNT(*) c, SUM(is_low) low FROM v_product_stock");
$x = $r->fetch_assoc(); echo "  products={$x['c']} low={$x['low']}\\n";
echo "-- totals --\\n";
foreach (['revenue'=>'SELECT SUM(revenue) FROM v_monthly_sales','receivables'=>'SELECT SUM(outstanding) FROM v_customer_balances','payables'=>'SELECT SUM(payable) FROM v_supplier_balances'] as $k=>$sql) {
  $r = $m->query($sql); printf("  %-13s %s\\n", $k, number_format((float)$r->fetch_row()[0],2));
}
$r = $m->query("SELECT COUNT(*) c FROM stock_units WHERE status='in_stock'"); echo "  units in stock  " . $r->fetch_row()[0] . "\\n";
` });
console.log(r.text); console.log('ERR:', (r.errors||'').slice(0,300));
process.exit(0);
