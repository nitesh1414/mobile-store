<?php
/**
 * Reports home: the month at a glance and links to each ledger report.
 *
 * @var array<string,string> $ranges
 * @var array<string,mixed> $today
 * @var array<string,mixed> $month
 * @var array<string,mixed> $year
 * @var float $expensesMonth
 * @var float $cogsMonth
 * @var list<array<string,mixed>> $monthly
 * @var list<array<string,mixed>> $topProducts
 * @var list<array<string,mixed>> $paymentMix
 */
$gross = (float) $month['revenue'] - $cogsMonth;
$net = $gross - $expensesMonth;
$maxRevenue = 1.0;
foreach ($monthly as $row) {
    $maxRevenue = max($maxRevenue, (float) $row['revenue']);
}
$reports = [
    ['/reports/sales',  'Sales register',   'Daily takings, payment mix and cashier performance.', 'M4 4h16v16H4zM8 9h8M8 13h8M8 17h5'],
    ['/reports/profit', 'Profit & loss',    'Revenue less cost of goods, returns and running costs.', 'M3 3v18h18M8 17V9M13 17V5M18 17v-6'],
    ['/reports/stock',  'Stock valuation',  'What is on the shelf, what it cost, and what is ageing.', 'M3 3h18v5H3zM5 8v13h14V8M9 12h6'],
    ['/reports/gst',    'GST summary',      'Output tax, input credit and the B2B register.', 'M6 2h9l3 3v17H6zM9 12h6M9 16h6'],
    ['/reports/emi',    'EMI register',     'Financed sales by company, tenure and down payment.', 'M2 7h20v10H2zM2 11h20'],
];
?>
<div class="page-head">
    <div>
        <h2>Reports</h2>
        <p><?= date('F Y') ?> · <?= number_format((int) $month['invoices']) ?> invoices ·
           <?= money($month['revenue']) ?> revenue</p>
    </div>
</div>

<div class="metrics">
    <div class="metric">
        <div class="metric-top"><span class="metric-label">Today</span></div>
        <div class="metric-value"><?= money($today['revenue']) ?></div>
        <div class="metric-foot"><?= number_format((int) $today['invoices']) ?> invoice<?= (int) $today['invoices'] === 1 ? '' : 's' ?></div>
    </div>
    <div class="metric">
        <div class="metric-top"><span class="metric-label">This month</span></div>
        <div class="metric-value"><?= money($month['revenue']) ?></div>
        <div class="metric-foot"><?= money($month['collected']) ?> collected</div>
    </div>
    <div class="metric">
        <div class="metric-top"><span class="metric-label">Gross margin</span></div>
        <div class="metric-value"><?= money($gross) ?></div>
        <div class="metric-foot">COGS <?= money($cogsMonth) ?></div>
    </div>
    <div class="metric">
        <div class="metric-top"><span class="metric-label">Net after expenses</span></div>
        <div class="metric-value"><?= money($net) ?></div>
        <div class="metric-foot">Expenses <?= money($expensesMonth) ?></div>
    </div>
</div>

<div class="split">
    <div class="card">
        <div class="card-head"><h3>Revenue, last 12 months</h3></div>
        <div class="card-body">
            <?php if ($monthly === []): ?>
                <p class="muted">No sales recorded yet.</p>
            <?php else: ?>
                <div class="bars" style="height:180px">
                    <?php foreach (array_reverse($monthly) as $row): ?>
                        <?php
                        $height = (float) $row['revenue'] / $maxRevenue * 100;
                        $label = date('M', strtotime($row['ym'] . '-01'));
                        ?>
                        <div class="bar-col" title="<?= e($label) ?>: <?= money($row['revenue']) ?>">
                            <div class="bar" style="height:<?= number_format(max(2, $height), 1) ?>%"></div>
                            <div class="bar-label"><?= e($label) ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        <div class="card-foot">
            <a class="btn btn-sm btn-ghost" href="<?= base_url() ?>/reports/sales">Open sales register</a>
        </div>
    </div>

    <div class="card">
        <div class="card-head"><h3>Payment mix this month</h3></div>
        <?php if ($paymentMix === []): ?>
            <?= render_partial('empty', ['heading' => 'No sales this month', 'message' => 'Ring up a sale to see the mix.']) ?>
        <?php else: ?>
            <?php
            $mixTotal = 0.0;
            foreach ($paymentMix as $row) { $mixTotal += (float) $row['total']; }
            $mixTotal = max(0.0001, $mixTotal);
            ?>
            <div class="card-body">
                <div class="bars">
                    <?php foreach ($paymentMix as $row): ?>
                        <?php $pct = (float) $row['total'] / $mixTotal * 100; ?>
                        <div class="bar-col">
                            <div class="bar-label">
                                <span><?= e(ucfirst((string) $row['payment_mode'])) ?></span>
                                <strong><?= money($row['total']) ?></strong>
                            </div>
                            <div class="progress"><span style="width:<?= number_format($pct, 1) ?>%"></span></div>
                            <div class="bar-label muted"><?= number_format((int) $row['c']) ?> bills · <?= number_format($pct, 0) ?>%</div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="split">
    <div class="card">
        <div class="card-head"><h3>Top products, last 90 days</h3></div>
        <?php if ($topProducts === []): ?>
            <?= render_partial('empty', ['heading' => 'Nothing sold', 'message' => 'Product performance appears after the first sale.']) ?>
        <?php else: ?>
            <div class="table-wrap">
                <table class="data">
                    <thead><tr><th>Product</th><th class="num">Units</th><th class="num">Revenue</th></tr></thead>
                    <tbody>
                    <?php foreach ($topProducts as $product): ?>
                        <tr>
                            <td>
                                <strong><?= e($product['name']) ?></strong>
                                <div class="meta mono"><?= e($product['sku']) ?></div>
                            </td>
                            <td class="num"><?= number_format((int) $product['qty']) ?></td>
                            <td class="num strong"><?= money($product['revenue']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <div class="card">
        <div class="card-head"><h3>All reports</h3></div>
        <div class="card-body">
            <div class="stack">
                <?php foreach ($reports as [$href, $name, $desc]): ?>
                    <a class="flex-between" href="<?= e(base_url() . $href) ?>"
                       style="text-decoration:none;color:inherit;padding:.65rem 0;border-bottom:1px solid var(--ink-200)">
                        <div>
                            <div class="strong"><?= e($name) ?></div>
                            <div class="meta muted"><?= e($desc) ?></div>
                        </div>
                        <span class="muted">→</span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
