<?php
/**
 * GST summary: output tax, input credit, net payable and B2B register.
 *
 * @var string $label
 * @var string $from
 * @var string $to
 * @var string $period
 * @var list<array<string,mixed>> $output
 * @var list<array<string,mixed>> $input
 * @var float $salesGst
 * @var float $purchaseGst
 * @var float $netGst
 * @var list<array<string,mixed>> $b2b
 */
$currentRange = $_GET['range'] ?? 'month';
?>
<div class="page-head">
    <div>
        <div class="crumb"><a href="<?= base_url() ?>/reports">Reports</a> / GST</div>
        <h2>GST summary</h2>
        <p><?= e($label) ?> · period <?= e($period) ?> · figures are the GST component inside tax-inclusive prices</p>
    </div>
    <div class="spacer"></div>
    <a class="btn btn-ghost" href="<?= base_url() ?>/reports/export/gst?range=<?= e($currentRange) ?>">Download CSV</a>
</div>

<div class="tabs">
    <?php foreach (['month' => 'This month', 'quarter' => 'This quarter', 'year' => 'This year'] as $key => $name): ?>
        <a class="tab <?= $currentRange === $key ? 'is-active' : '' ?>" href="<?= base_url() ?>/reports/gst?range=<?= e($key) ?>"><?= e($name) ?></a>
    <?php endforeach; ?>
</div>

<div class="metrics">
    <div class="metric">
        <div class="metric-top"><span class="metric-label">Output tax (sales)</span></div>
        <div class="metric-value"><?= money($salesGst) ?></div>
        <div class="metric-foot">Collected from customers</div>
    </div>
    <div class="metric">
        <div class="metric-top"><span class="metric-label">Input credit (purchases)</span></div>
        <div class="metric-value"><?= money($purchaseGst) ?></div>
        <div class="metric-foot">Paid to suppliers</div>
    </div>
    <div class="metric">
        <div class="metric-top"><span class="metric-label">Net <?= $netGst >= 0 ? 'payable' : 'refundable' ?></span></div>
        <div class="metric-value"><?= money(abs($netGst)) ?></div>
        <div class="metric-foot"><?= $netGst >= 0 ? 'To be paid to the department' : 'Credit carried forward' ?></div>
    </div>
    <div class="metric">
        <div class="metric-top"><span class="metric-label">B2B invoices</span></div>
        <div class="metric-value"><?= number_format(count($b2b)) ?></div>
        <div class="metric-foot">Customers with a GSTIN</div>
    </div>
</div>

<div class="split">
    <div class="card">
        <div class="card-head"><h3>Output tax by rate</h3></div>
        <?php if ($output === []): ?>
            <?= render_partial('empty', ['heading' => 'No sales in this period', 'message' => 'Output tax is derived from invoice lines.']) ?>
        <?php else: ?>
            <div class="table-wrap">
                <table class="data">
                    <thead><tr><th>Rate</th><th class="num">Lines</th><th class="num">Taxable value</th><th class="num">GST</th></tr></thead>
                    <tbody>
                    <?php foreach ($output as $row): ?>
                        <tr>
                            <td class="strong"><?= rtrim(rtrim(number_format((float) $row['gst_rate'], 2), '0'), '.') ?>%</td>
                            <td class="num"><?= number_format((int) $row['lines']) ?></td>
                            <td class="num"><?= money((float) $row['taxable'] - (float) $row['gst']) ?></td>
                            <td class="num strong"><?= money($row['gst']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <div class="card">
        <div class="card-head"><h3>Input credit by rate</h3></div>
        <?php if ($input === []): ?>
            <?= render_partial('empty', ['heading' => 'No purchases in this period', 'message' => 'Input credit comes from supplier bills.']) ?>
        <?php else: ?>
            <div class="table-wrap">
                <table class="data">
                    <thead><tr><th>Rate</th><th class="num">Lines</th><th class="num">Taxable value</th><th class="num">GST</th></tr></thead>
                    <tbody>
                    <?php foreach ($input as $row): ?>
                        <tr>
                            <td class="strong"><?= rtrim(rtrim(number_format((float) $row['gst_rate'], 2), '0'), '.') ?>%</td>
                            <td class="num"><?= number_format((int) $row['lines']) ?></td>
                            <td class="num"><?= money((float) $row['taxable'] - (float) $row['gst']) ?></td>
                            <td class="num strong"><?= money($row['gst']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="card">
    <div class="card-head"><h3>B2B register</h3></div>
    <?php if ($b2b === []): ?>
        <?= render_partial('empty', [
            'heading' => 'No B2B sales this period',
            'message' => 'Add a GSTIN to a business customer to include their invoices here.',
        ]) ?>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th>Customer</th><th>GSTIN</th><th class="num">Invoices</th><th class="num">Value</th></tr></thead>
                <tbody>
                <?php foreach ($b2b as $row): ?>
                    <tr>
                        <td class="strong"><?= e($row['name']) ?></td>
                        <td class="mono"><?= e($row['gstin']) ?></td>
                        <td class="num"><?= number_format((int) $row['invoices']) ?></td>
                        <td class="num"><?= money($row['total']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
