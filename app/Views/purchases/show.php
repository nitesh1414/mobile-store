<?php
/**
 * Purchase detail with received IMEIs and payments.
 *
 * @var array<string,mixed> $purchase
 * @var list<array<string,mixed>> $items
 * @var list<array<string,mixed>> $units
 * @var list<array<string,mixed>> $payments
 */
[$badge, $label] = status_badge((string) $purchase['status']);
$owing = (float) $purchase['total'] - (float) $purchase['paid_amount'];
?>
<div class="page-head">
    <div>
        <div class="crumb"><a href="<?= base_url() ?>/purchases">Purchases</a> / <?= e($purchase['bill_no']) ?></div>
        <h2><?= e($purchase['bill_no']) ?> <span class="badge <?= $badge ?>"><?= e($label) ?></span></h2>
        <p><?= e($purchase['supplier_name']) ?> · <?= short_date($purchase['bill_date']) ?>
           <?php if (!empty($purchase['created_by_name'])): ?> · received by <?= e($purchase['created_by_name']) ?><?php endif; ?></p>
    </div>
    <div class="spacer"></div>
    <?php if (can('purchases.cancel') && $purchase['status'] !== 'cancelled'): ?>
        <form method="post" action="<?= base_url() ?>/purchases/<?= (int) $purchase['id'] ?>/cancel"
              data-confirm="Cancel this purchase? Stock received on it is reversed.">
            <?= csrf_field() ?>
            <button class="btn btn-danger" type="submit">Cancel purchase</button>
        </form>
    <?php endif; ?>
</div>

<div class="split">
    <div class="stack">
        <div class="card">
            <div class="card-head"><h3>Items received</h3></div>
            <div class="table-wrap">
                <table class="data">
                    <thead><tr><th>Product</th><th class="num">Qty</th><th class="num">Unit cost</th>
                        <th class="num">GST</th><th class="num">Line total</th></tr></thead>
                    <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td>
                                <a href="<?= base_url() ?>/products/<?= (int) $item['product_id'] ?>"><?= e($item['product_name']) ?></a>
                                <div class="meta mono"><?= e($item['sku']) ?></div>
                            </td>
                            <td class="num"><?= (int) $item['qty'] ?></td>
                            <td class="num"><?= money($item['unit_cost']) ?></td>
                            <td class="num"><?= rtrim(rtrim(number_format((float) $item['gst_rate'], 2), '0'), '.') ?>%</td>
                            <td class="num strong"><?= money($item['line_total']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php if ($units !== []): ?>
            <div class="card">
                <div class="card-head"><h3>IMEIs received (<?= count($units) ?>)</h3></div>
                <div class="table-wrap">
                    <table class="data">
                        <thead><tr><th>IMEI</th><th>Product</th><th>State</th><th class="num">Cost</th></tr></thead>
                        <tbody>
                        <?php foreach ($units as $unit): ?>
                            <?php [$ub, $ul] = status_badge((string) $unit['status']); ?>
                            <tr>
                                <td class="mono strong"><?= e($unit['imei1']) ?></td>
                                <td><?= e($unit['product_name'] ?? '—') ?></td>
                                <td><span class="badge <?= $ub ?>"><?= e($ul) ?></span></td>
                                <td class="num"><?= money($unit['cost_price']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="stack">
        <div class="card">
            <div class="card-head"><h3>Totals</h3></div>
            <div class="card-body">
                <div class="totals">
                    <div class="total-row"><span>Subtotal</span><span><?= money($purchase['subtotal']) ?></span></div>
                    <div class="total-row"><span>GST included</span><span><?= money($purchase['gst_total']) ?></span></div>
                    <div class="total-row grand"><span>Total</span><span><?= money($purchase['total']) ?></span></div>
                    <div class="total-row"><span>Paid</span><span><?= money($purchase['paid_amount']) ?></span></div>
                    <div class="total-row" <?= $owing > 0.009 ? 'style="color:var(--warn-600);font-weight:650"' : '' ?>><span>Balance owing</span><span><?= money($owing) ?></span></div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-head"><h3>Supplier</h3></div>
            <div class="card-body">
                <div class="kv">
                    <dt>Name</dt><dd><?= e($purchase['supplier_name']) ?></dd>
                    <?php if (!empty($purchase['supplier_phone'])): ?>
                        <dt>Phone</dt><dd><?= e($purchase['supplier_phone']) ?></dd>
                    <?php endif; ?>
                    <?php if (!empty($purchase['supplier_gstin'])): ?>
                        <dt>GSTIN</dt><dd><?= e($purchase['supplier_gstin']) ?></dd>
                    <?php endif; ?>
                    <?php if (!empty($purchase['supplier_address'])): ?>
                        <dt>Address</dt><dd><?= e($purchase['supplier_address']) ?></dd>
                    <?php endif; ?>
                </div>
            </div>
            <?php if (can('suppliers.view')): ?>
                <div class="card-foot"><a class="btn btn-sm btn-ghost" href="<?= base_url() ?>/suppliers/<?= (int) $purchase['supplier_id'] ?>">Open supplier</a></div>
            <?php endif; ?>
        </div>

        <?php if ($payments !== []): ?>
            <div class="card">
                <div class="card-head"><h3>Payments made</h3></div>
                <div class="table-wrap">
                    <table class="data">
                        <thead><tr><th>When</th><th>Method</th><th class="num">Amount</th></tr></thead>
                        <tbody>
                        <?php foreach ($payments as $payment): ?>
                            <tr>
                                <td class="nowrap"><?= date_time($payment['paid_at']) ?></td>
                                <td><?= e(ucfirst((string) $payment['method'])) ?></td>
                                <td class="num"><?= money($payment['amount']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

        <?php if (!empty($purchase['notes'])): ?>
            <div class="card">
                <div class="card-head"><h3>Notes</h3></div>
                <div class="card-body muted"><?= nl2br(e($purchase['notes'])) ?></div>
            </div>
        <?php endif; ?>
    </div>
</div>
