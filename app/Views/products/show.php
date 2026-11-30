<?php
/**
 * Product detail: pricing, live stock, IMEIs on hand, ledger and sales.
 *
 * @var array<string,mixed> $product
 * @var list<array<string,mixed>> $inStock
 * @var list<array<string,mixed>> $movements
 * @var list<array<string,mixed>> $sales
 * @var array<string,mixed> $stats
 */
$stock = (int) $product['stock'];
$low = $stock <= (int) $product['low_stock_at'];
$margin = (float) $product['sale_price'] - (float) $product['cost_price'];
$marginPct = (float) $product['sale_price'] > 0 ? ($margin / (float) $product['sale_price']) * 100 : 0.0;
?>
<div class="page-head">
    <div>
        <div class="crumb"><a href="<?= base_url() ?>/products">Products</a> / <?= e($product['sku']) ?></div>
        <h2><?= e($product['name']) ?></h2>
        <p>
            <?= e($product['brand_name'] ?? 'No brand') ?> ·
            <?= e($product['category_name'] ?? 'Uncategorised') ?> ·
            <?= $product['tracking'] === 'imei' ? 'Tracked by IMEI' : 'Tracked by quantity' ?>
            <?php if ((int) $product['is_active'] === 0): ?>
                · <span class="badge badge-muted">Archived</span>
            <?php endif; ?>
        </p>
    </div>
    <div class="spacer"></div>
    <?php if (can('products.manage')): ?>
        <a class="btn" href="<?= base_url() ?>/products/<?= (int) $product['id'] ?>/edit">Edit</a>
        <form method="post" action="<?= base_url() ?>/products/<?= (int) $product['id'] ?>/archive"
              data-confirm="<?= (int) $product['is_active'] === 1 ? 'Archive this product? Its sales history is kept.' : 'Restore this product to the catalogue?' ?>">
            <?= csrf_field() ?>
            <button class="btn btn-ghost" type="submit">
                <?= (int) $product['is_active'] === 1 ? 'Archive' : 'Restore' ?>
            </button>
        </form>
    <?php endif; ?>
    <?php if (can('stock.adjust')): ?>
        <a class="btn btn-ghost" href="<?= base_url() ?>/stock/adjust?product=<?= (int) $product['id'] ?>">Adjust stock</a>
    <?php endif; ?>
</div>

<div class="metrics">
    <div class="metric">
        <div class="metric-top"><span class="metric-label">In stock</span></div>
        <div class="metric-value"><?= number_format($stock) ?></div>
        <div class="metric-foot">
            <?php if ($stock === 0): ?>
                <span class="badge badge-danger">Out of stock</span>
            <?php elseif ($low): ?>
                <span class="badge badge-warning">At or below <?= (int) $product['low_stock_at'] ?></span>
            <?php else: ?>
                Reorder level <?= (int) $product['low_stock_at'] ?>
            <?php endif; ?>
        </div>
    </div>
    <div class="metric">
        <div class="metric-top"><span class="metric-label">Sale price</span></div>
        <div class="metric-value"><?= money($product['sale_price']) ?></div>
        <div class="metric-foot">
            GST <?= $product['gst_rate'] > 0 ? rtrim(rtrim(number_format((float) $product['gst_rate'], 2), '0'), '.') . '%' : 'exempt' ?>
            <?php if (!empty($product['hsn_code'])): ?> · HSN <?= e($product['hsn_code']) ?><?php endif; ?>
        </div>
    </div>
    <div class="metric">
        <div class="metric-top"><span class="metric-label">Margin per unit</span></div>
        <div class="metric-value"><?= money($margin) ?></div>
        <div class="metric-foot">Cost <?= money($product['cost_price']) ?> · <?= number_format($marginPct, 1) ?>% of price</div>
    </div>
    <div class="metric">
        <div class="metric-top"><span class="metric-label">Stock value</span></div>
        <div class="metric-value"><?= money($product['stock_value']) ?></div>
        <div class="metric-foot"><?= number_format((int) $stats['sold']) ?> sold for <?= money($stats['revenue']) ?></div>
    </div>
</div>

<div class="split">
    <div class="card">
        <div class="card-head">
            <h3><?= $product['tracking'] === 'imei' ? 'Handsets on hand' : 'Recent movements' ?></h3>
            <div class="spacer"></div>
            <a class="btn btn-sm btn-ghost" href="<?= base_url() ?>/stock/movements?product=<?= (int) $product['id'] ?>">Full ledger</a>
        </div>
        <?php if ($product['tracking'] === 'imei'): ?>
            <?php if ($inStock === []): ?>
                <?= render_partial('empty', [
                    'heading' => 'No handsets in stock',
                    'message' => 'Receiving a purchase with IMEIs will list them here.',
                ]) ?>
            <?php else: ?>
                <div class="table-wrap">
                    <table class="data">
                        <thead><tr><th>IMEI</th><th>Serial</th><th class="num">Cost</th><th>Received</th></tr></thead>
                        <tbody>
                        <?php foreach ($inStock as $unit): ?>
                            <tr>
                                <td class="mono strong"><?= e($unit['imei1']) ?></td>
                                <td class="mono"><?= e($unit['serial_no'] ?? '—') ?></td>
                                <td class="num"><?= money($unit['cost_price']) ?></td>
                                <td><?= short_date($unit['received_at']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <?php if ($movements === []): ?>
                <?= render_partial('empty', ['heading' => 'No movements yet', 'message' => 'Receipts, sales and adjustments appear here.']) ?>
            <?php else: ?>
                <div class="table-wrap">
                    <table class="data">
                        <thead><tr><th>When</th><th>Reason</th><th class="num">Change</th><th>Note</th><th>By</th></tr></thead>
                        <tbody>
                        <?php foreach ($movements as $move): ?>
                            <tr>
                                <td class="nowrap"><?= date_time($move['created_at']) ?></td>
                                <td><?= e(ucfirst(str_replace('_', ' ', (string) $move['reason']))) ?></td>
                                <td class="num <?= (int) $move['qty_change'] < 0 ? 'text-danger' : 'text-success' ?>">
                                    <?= (int) $move['qty_change'] > 0 ? '+' : '' ?><?= (int) $move['qty_change'] ?>
                                </td>
                                <td class="muted"><?= e($move['note'] ?? '—') ?></td>
                                <td class="muted"><?= e($move['user_name'] ?? 'System') ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <div class="card">
        <div class="card-head"><h3>Recently sold</h3></div>
        <?php if ($sales === []): ?>
            <?= render_partial('empty', ['heading' => 'Not sold yet', 'message' => 'This product has not appeared on an invoice.']) ?>
        <?php else: ?>
            <div class="table-wrap">
                <table class="data">
                    <thead><tr><th>Invoice</th><th>Customer</th><th class="num">Qty</th><th class="num">Unit</th><th>Date</th></tr></thead>
                    <tbody>
                    <?php foreach ($sales as $sale): ?>
                        <tr>
                            <td><a class="mono" href="<?= base_url() ?>/sales/<?= (int) $sale['sale_id'] ?>"><?= e($sale['invoice_no']) ?></a></td>
                            <td><?= e($sale['customer_name'] ?? 'Walk-in') ?></td>
                            <td class="num"><?= (int) $sale['qty'] ?></td>
                            <td class="num"><?= money($sale['unit_price']) ?></td>
                            <td class="nowrap"><?= short_date($sale['sale_date']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
        <?php if (!empty($stats['last_sale'])): ?>
            <div class="card-foot muted">Last sold <?= short_date($stats['last_sale']) ?></div>
        <?php endif; ?>
    </div>
</div>
