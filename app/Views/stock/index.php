<?php
/**
 * Stock on hand across the catalogue, replenishment first.
 *
 * @var list<array<string,mixed>> $rows
 * @var array<string,mixed> $totals
 */
?>
<div class="page-head">
    <div>
        <h2>Stock</h2>
        <p><?= number_format((int) $totals['handsets']) ?> handsets · <?= number_format((int) $totals['low']) ?> lines need
           attention · <?= money($totals['value']) ?> at cost</p>
    </div>
    <div class="spacer"></div>
    <?php if (can('stock.adjust')): ?>
        <a class="btn" href="<?= base_url() ?>/stock/adjust">Adjust stock</a>
    <?php endif; ?>
    <a class="btn btn-ghost" href="<?= base_url() ?>/stock/units">IMEI register</a>
</div>

<div class="metrics">
    <div class="metric">
        <div class="metric-top"><span class="metric-label">Handsets in stock</span></div>
        <div class="metric-value"><?= number_format((int) $totals['handsets']) ?></div>
        <div class="metric-foot">Each one tied to a physical IMEI</div>
    </div>
    <div class="metric">
        <div class="metric-top"><span class="metric-label">Stock value</span></div>
        <div class="metric-value"><?= money($totals['value']) ?></div>
        <div class="metric-foot">At cost, across <?= number_format((int) $totals['products']) ?> active lines</div>
    </div>
    <div class="metric">
        <div class="metric-top"><span class="metric-label">Low stock</span></div>
        <div class="metric-value"><?= number_format((int) $totals['low']) ?></div>
        <div class="metric-foot">At or below the reorder level</div>
    </div>
    <div class="metric">
        <div class="metric-top"><span class="metric-label">Out of stock</span></div>
        <div class="metric-value"><?= number_format((int) $totals['out']) ?></div>
        <div class="metric-foot">Selling is blocked until replenished</div>
    </div>
</div>

<div class="card">
    <div class="card-head">
        <h3>On hand</h3>
        <div class="spacer"></div>
        <span class="muted">Sorted by what needs ordering first</span>
    </div>
    <?php if ($rows === []): ?>
        <?= render_partial('empty', [
            'heading'    => 'No active products',
            'message'    => 'Add products or restore archived ones to track stock.',
            'action'     => can('products.manage') ? 'Add a product' : null,
            'actionHref' => '/products/create',
        ]) ?>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data">
                <thead>
                <tr>
                    <th>Product</th><th>Brand</th><th>Tracking</th>
                    <th class="num">On hand</th><th class="num">Reorder at</th>
                    <th class="num">Cost</th><th class="num">Value</th><th></th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($rows as $row): ?>
                    <?php $stock = (int) $row['stock']; $low = (int) $row['is_low'] === 1; ?>
                    <tr>
                        <td>
                            <a class="strong" href="<?= base_url() ?>/products/<?= (int) $row['id'] ?>"><?= e($row['name']) ?></a>
                            <div class="meta mono"><?= e($row['sku']) ?></div>
                        </td>
                        <td><?= e($row['brand_name'] ?? '—') ?></td>
                        <td class="muted"><?= $row['tracking'] === 'imei' ? 'IMEI' : 'Quantity' ?></td>
                        <td class="num">
                            <?php if ($stock === 0): ?><span class="badge badge-danger">0</span>
                            <?php elseif ($low): ?><span class="badge badge-warning"><?= $stock ?></span>
                            <?php else: ?><strong><?= $stock ?></strong><?php endif; ?>
                        </td>
                        <td class="num muted"><?= (int) $row['low_stock_at'] ?></td>
                        <td class="num"><?= money($row['cost_price']) ?></td>
                        <td class="num"><?= money($stock * (float) $row['cost_price']) ?></td>
                        <td class="right">
                            <?php if (can('stock.adjust')): ?>
                                <a class="btn btn-sm btn-ghost" href="<?= base_url() ?>/stock/adjust?product=<?= (int) $row['id'] ?>">Adjust</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
