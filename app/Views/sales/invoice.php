<?php
/**
 * Printable invoice (A4).
 *
 * @var array<string,mixed> $sale
 * @var list<array<string,mixed>> $items
 * @var list<array<string,mixed>> $payments
 * @var array<string,string> $store
 * @var bool $justCreated
 */
$subtotal = (float) $sale['subtotal'];
$discount = (float) $sale['discount'];
$gst = (float) $sale['gst_total'];
$total = (float) $sale['total'];
$taxable = $total - $gst;
?>
<div class="invoice">
    <div class="invoice-head">
        <div class="invoice-store">
            <h2><?= e($store['name']) ?></h2>
            <?php if (!empty($store['address'])): ?><div><?= e($store['address']) ?></div><?php endif; ?>
            <div>
                <?php if (!empty($store['phone'])): ?><?= e($store['phone']) ?><?php endif; ?>
                <?php if (!empty($store['gstin'])): ?> · GSTIN <?= e($store['gstin']) ?><?php endif; ?>
            </div>
        </div>
        <div class="invoice-no">
            <div class="label">Tax invoice</div>
            <div class="value"><?= e($sale['invoice_no']) ?></div>
            <div class="muted" style="font-size:12.5px"><?= e(short_date($sale['sale_date'])) ?></div>
            <?php [$badgeClass, $badgeLabel] = status_badge((string) $sale['status']); ?>
            <div class="mt-1"><span class="badge <?= e($badgeClass) ?>"><?= e($badgeLabel) ?></span></div>
        </div>
    </div>

    <div class="invoice-parties">
        <div>
            <div class="label">Billed to</div>
            <?php if (!empty($sale['customer_name'])): ?>
                <div class="strong" style="font-size:14px"><?= e($sale['customer_name']) ?></div>
                <div class="muted"><?= e($sale['customer_phone']) ?></div>
                <?php if (!empty($sale['customer_address'])): ?>
                    <div class="muted" style="font-size:12px"><?= e($sale['customer_address']) ?></div>
                <?php endif; ?>
                <?php if (!empty($sale['customer_gstin'])): ?>
                    <div class="muted" style="font-size:12px">GSTIN <?= e($sale['customer_gstin']) ?></div>
                <?php endif; ?>
            <?php else: ?>
                <div class="strong">Walk-in customer</div>
            <?php endif; ?>
        </div>
        <div>
            <div class="label">Payment</div>
            <div style="text-transform:capitalize"><?= e($sale['payment_mode']) ?></div>
            <div class="muted" style="font-size:12px">Billed by <?= e($sale['cashier_name'] ?? 'counter') ?></div>
            <?php if ((int) $sale['is_emi'] === 1): ?>
                <div class="muted" style="font-size:12px">
                    EMI <?= (int) $sale['emi_months'] ?>m × <?= money($sale['emi_amount']) ?>
                    via <?= e($sale['finance_name'] ?? '') ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <table class="data">
        <thead>
        <tr>
            <th style="width:44%">Description</th>
            <th class="num">Qty</th>
            <th class="num">Rate</th>
            <th class="num">Taxable</th>
            <th class="num">GST</th>
            <th class="num">Amount</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($items as $item): ?>
            <?php
            $lineGst = (float) $item['gst_rate'] > 0
                ? (float) $item['line_total'] - ((float) $item['line_total'] / (1 + (float) $item['gst_rate'] / 100))
                : 0.0;
            ?>
            <tr>
                <td>
                    <div class="strong"><?= e($item['product_name']) ?></div>
                    <div class="muted mono" style="font-size:11px"><?= e($item['sku']) ?></div>
                    <?php if (!empty($item['imei1'])): ?>
                        <div class="muted mono" style="font-size:11px">IMEI <?= e($item['imei1']) ?></div>
                    <?php endif; ?>
                </td>
                <td class="num"><?= (int) $item['qty'] ?></td>
                <td class="num"><?= money($item['unit_price']) ?></td>
                <td class="num"><?= money((float) $item['line_total'] - $lineGst) ?></td>
                <td class="num muted"><?= money($lineGst) ?></td>
                <td class="num strong"><?= money($item['line_total']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <div class="invoice-totals">
        <div class="total-row"><span>Subtotal</span><span class="num"><?= money($subtotal) ?></span></div>
        <?php if ($discount > 0): ?>
            <div class="total-row"><span>Discount</span><span class="num">-<?= money($discount) ?></span></div>
        <?php endif; ?>
        <div class="total-row"><span>Taxable value</span><span class="num"><?= money($taxable) ?></span></div>
        <div class="total-row"><span>GST (18% incl.)</span><span class="num"><?= money($gst) ?></span></div>
        <div class="total-row grand"><span>Invoice total</span><span class="num"><?= money($total) ?></span></div>
        <div class="total-row"><span>Paid</span><span class="num"><?= money($sale['paid_amount']) ?></span></div>
        <?php if ((float) $sale['total'] - (float) $sale['paid_amount'] > 0.009): ?>
            <div class="total-row"><span>Balance</span><span class="num" style="color:var(--warn-600);font-weight:650">
                <?= money((float) $sale['total'] - (float) $sale['paid_amount']) ?></span></div>
        <?php endif; ?>
    </div>

    <div class="invoice-foot">
        <p>Thank you for shopping with <?= e($store['name']) ?>.</p>
        <p style="margin-top:6px">
            Goods once sold are returnable within 7 days with this invoice.
            IMEI numbers above are recorded against this sale.
        </p>
        <p style="margin-top:8px;font-size:10.5px;color:var(--ink-400)">
            This is a computer-generated invoice — no signature required.
        </p>
    </div>
</div>
