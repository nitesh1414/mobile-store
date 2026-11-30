<?php
/**
 * Sales register for a chosen range.
 *
 * @var string $label
 * @var string $from
 * @var string $to
 * @var array<string,mixed> $summary
 * @var list<array<string,mixed>> $daily
 * @var list<array<string,mixed>> $byMode
 * @var list<array<string,mixed>> $byCashier
 * @var array<string,string> $ranges
 */
$currentRange = $_GET['range'] ?? 'month';
?>
<div class="page-head">
    <div>
        <div class="crumb"><a href="<?= base_url() ?>/reports">Reports</a> / Sales</div>
        <h2>Sales register</h2>
        <p><?= e($label) ?> · <?= short_date($from) ?> to <?= short_date($to) ?></p>
    </div>
    <div class="spacer"></div>
    <a class="btn btn-ghost" href="<?= base_url() ?>/reports/export/sales?range=<?= e($currentRange) ?>">Download CSV</a>
</div>

<div class="tabs">
    <?php foreach ($ranges as $key => $name): ?>
        <a class="tab <?= $currentRange === $key ? 'is-active' : '' ?>" href="<?= base_url() ?>/reports/sales?range=<?= e($key) ?>"><?= e($name) ?></a>
    <?php endforeach; ?>
</div>

<div class="metrics">
    <div class="metric">
        <div class="metric-top"><span class="metric-label">Revenue</span></div>
        <div class="metric-value"><?= money($summary['revenue']) ?></div>
        <div class="metric-foot"><?= number_format((int) $summary['invoices']) ?> invoices</div>
    </div>
    <div class="metric">
        <div class="metric-top"><span class="metric-label">Collected</span></div>
        <div class="metric-value"><?= money($summary['collected']) ?></div>
        <div class="metric-foot"><?= money((float) $summary['revenue'] - (float) $summary['collected']) ?> still due</div>
    </div>
    <div class="metric">
        <div class="metric-top"><span class="metric-label">Discounts given</span></div>
        <div class="metric-value"><?= money($summary['discount']) ?></div>
        <div class="metric-foot">
            <?php $avg = (int) $summary['invoices'] > 0 ? (float) $summary['revenue'] / (int) $summary['invoices'] : 0; ?>
            Avg bill <?= money($avg) ?>
        </div>
    </div>
    <div class="metric">
        <div class="metric-top"><span class="metric-label">GST collected</span></div>
        <div class="metric-value"><?= money($summary['gst']) ?></div>
        <div class="metric-foot"><?= number_format((int) $summary['emi_count']) ?> EMI sale<?= (int) $summary['emi_count'] === 1 ? '' : 's' ?></div>
    </div>
</div>

<div class="split">
    <div class="card">
        <div class="card-head"><h3>By day</h3></div>
        <?php if ($daily === []): ?>
            <?= render_partial('empty', ['heading' => 'No sales in this range', 'message' => 'Try a wider period.']) ?>
        <?php else: ?>
            <div class="table-wrap">
                <table class="data" style="max-height:420px">
                    <thead><tr><th>Date</th><th class="num">Invoices</th><th class="num">Revenue</th><th class="num">Collected</th></tr></thead>
                    <tbody>
                    <?php foreach ($daily as $day): ?>
                        <tr>
                            <td class="nowrap"><?= short_date($day['sale_date']) ?></td>
                            <td class="num"><?= number_format((int) $day['invoices']) ?></td>
                            <td class="num strong"><?= money($day['revenue']) ?></td>
                            <td class="num"><?= money($day['collected']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <div class="stack">
        <div class="card">
            <div class="card-head"><h3>Payment modes</h3></div>
            <div class="table-wrap">
                <table class="data">
                    <thead><tr><th>Mode</th><th class="num">Bills</th><th class="num">Value</th></tr></thead>
                    <tbody>
                    <?php foreach ($byMode as $mode): ?>
                        <tr>
                            <td><?= e(ucfirst((string) $mode['payment_mode'])) ?></td>
                            <td class="num"><?= number_format((int) $mode['c']) ?></td>
                            <td class="num strong"><?= money($mode['total']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-head"><h3>By cashier</h3></div>
            <div class="table-wrap">
                <table class="data">
                    <thead><tr><th>Cashier</th><th class="num">Bills</th><th class="num">Value</th></tr></thead>
                    <tbody>
                    <?php foreach ($byCashier as $cashier): ?>
                        <tr>
                            <td><?= e($cashier['name'] ?? 'System') ?></td>
                            <td class="num"><?= number_format((int) $cashier['c']) ?></td>
                            <td class="num strong"><?= money($cashier['total']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
