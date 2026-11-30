<?php
/**
 * Stock valuation and ageing.
 *
 * @var list<array<string,mixed>> $rows
 * @var array<string,mixed> $handsets
 * @var list<array<string,mixed>> $ageing
 * @var list<array<string,mixed>> $stale
 */
$totalValue = 0.0;
$lowCount = 0;
foreach ($rows as $row) {
    $totalValue += (float) $row['stock'] * (float) $row['cost_price'];
    if ((int) $row['is_low'] === 1) { $lowCount++; }
}
$retailValue = 0.0;
foreach ($rows as $row) {
    $retailValue += (float) $row['stock'] * (float) $row['sale_price'];
}
?>
<div class="page-head">
    <div>
        <div class="crumb"><a href="<?= base_url() ?>/reports">Reports</a> / Stock</div>
        <h2>Stock valuation</h2>
        <p>What is on the shelf at cost, and how long it has been sitting there.</p>
    </div>
    <div class="spacer"></div>
    <a class="btn btn-ghost" href="<?= base_url() ?>/reports/export/stock">Download catalogue CSV</a>
    <a class="btn btn-ghost" href="<?= base_url() ?>/reports/export/imei">Download IMEI register</a>
</div>

<div class="metrics">
    <div class="metric">
        <div class="metric-top"><span class="metric-label">Stock at cost</span></div>
        <div class="metric-value"><?= money($totalValue) ?></div>
        <div class="metric-foot"><?= number_format(count($rows)) ?> active lines</div>
    </div>
    <div class="metric">
        <div class="metric-top"><span class="metric-label">Stock at retail</span></div>
        <div class="metric-value"><?= money($retailValue) ?></div>
        <div class="metric-foot">Potential revenue if all sells at list</div>
    </div>
    <div class="metric">
        <div class="metric-top"><span class="metric-label">Handsets on hand</span></div>
        <div class="metric-value"><?= number_format((int) $handsets['c']) ?></div>
        <div class="metric-foot"><?= money($handsets['value']) ?> at cost</div>
    </div>
    <div class="metric">
        <div class="metric-top"><span class="metric-label">Need reordering</span></div>
        <div class="metric-value"><?= number_format($lowCount) ?></div>
        <div class="metric-foot">At or below their reorder level</div>
    </div>
</div>

<div class="split">
    <div class="card">
        <div class="card-head"><h3>Handsets by age</h3></div>
        <?php if ($ageing === []): ?>
            <?= render_partial('empty', ['heading' => 'No handsets in stock', 'message' => 'Received IMEIs appear here.']) ?>
        <?php else: ?>
            <div class="table-wrap">
                <table class="data">
                    <thead><tr><th>Days since receipt</th><th class="num">Units</th><th class="num">Value at cost</th></tr></thead>
                    <tbody>
                    <?php foreach ($ageing as $bucket): ?>
                        <tr>
                            <td><?= (int) $bucket['days'] ?> day<?= (int) $bucket['days'] === 1 ? '' : 's' ?></td>
                            <td class="num"><?= number_format((int) $bucket['c']) ?></td>
                            <td class="num"><?= money($bucket['value']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <div class="card">
        <div class="card-head"><h3>Oldest handsets still in stock</h3></div>
        <?php if ($stale === []): ?>
            <?= render_partial('empty', ['heading' => 'Nothing in stock', 'message' => 'Receive a handset to start tracking age.']) ?>
        <?php else: ?>
            <div class="table-wrap">
                <table class="data">
                    <thead><tr><th>IMEI</th><th>Product</th><th class="num">Cost</th><th class="num">Age</th></tr></thead>
                    <tbody>
                    <?php foreach ($stale as $unit): ?>
                        <tr>
                            <td class="mono"><?= e($unit['imei1']) ?></td>
                            <td><?= e($unit['name']) ?></td>
                            <td class="num"><?= money($unit['cost_price']) ?></td>
                            <td class="num <?= (int) $unit['age'] > 90 ? 'text-danger' : '' ?>"><?= (int) $unit['age'] ?>d</td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="card">
    <div class="card-head"><h3>Valuation by product</h3></div>
    <div class="table-wrap">
        <table class="data">
            <thead><tr><th>Product</th><th>Brand</th><th>Tracking</th><th class="num">On hand</th>
                <th class="num">Cost</th><th class="num">Price</th><th class="num">Value at cost</th><th class="num">Retail</th></tr></thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
                <?php $value = (float) $row['stock'] * (float) $row['cost_price']; ?>
                <tr>
                    <td>
                        <a class="strong" href="<?= base_url() ?>/products/<?= (int) $row['id'] ?>"><?= e($row['name']) ?></a>
                        <div class="meta mono"><?= e($row['sku']) ?></div>
                    </td>
                    <td><?= e($row['brand_name'] ?? '—') ?></td>
                    <td class="muted"><?= $row['tracking'] === 'imei' ? 'IMEI' : 'Quantity' ?></td>
                    <td class="num">
                        <?php if ((int) $row['is_low'] === 1): ?>
                            <span class="badge badge-warning"><?= (int) $row['stock'] ?></span>
                        <?php else: ?>
                            <?= (int) $row['stock'] ?>
                        <?php endif; ?>
                    </td>
                    <td class="num"><?= money($row['cost_price']) ?></td>
                    <td class="num"><?= money($row['sale_price']) ?></td>
                    <td class="num strong"><?= money($value) ?></td>
                    <td class="num"><?= money((float) $row['stock'] * (float) $row['sale_price']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot>
            <tr>
                <th colspan="6" class="right">Total</th>
                <th class="num"><?= money($totalValue) ?></th>
                <th class="num"><?= money($retailValue) ?></th>
            </tr>
            </tfoot>
        </table>
    </div>
</div>
