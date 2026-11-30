<?php
/**
 * Profit and loss for a range.
 *
 * @var string $label
 * @var string $from
 * @var string $to
 * @var float $revenue
 * @var float $cogs
 * @var float $expenses
 * @var float $returns
 * @var float $grossProfit
 * @var float $netProfit
 * @var list<array<string,mixed>> $byMonth
 * @var list<array<string,mixed>> $expenseByCategory
 */
$currentRange = $_GET['range'] ?? 'month';
$marginPct = $revenue > 0 ? $grossProfit / $revenue * 100 : 0.0;
$categories = [
    'rent' => 'Rent', 'salary' => 'Salary', 'electricity' => 'Electricity',
    'internet' => 'Internet', 'marketing' => 'Marketing', 'transport' => 'Transport',
    'maintenance' => 'Maintenance', 'misc' => 'Miscellaneous',
];
?>
<div class="page-head">
    <div>
        <div class="crumb"><a href="<?= base_url() ?>/reports">Reports</a> / Profit</div>
        <h2>Profit &amp; loss</h2>
        <p><?= e($label) ?> · <?= short_date($from) ?> to <?= short_date($to) ?></p>
    </div>
    <div class="spacer"></div>
    <a class="btn btn-ghost" href="<?= base_url() ?>/reports/export/sales?range=<?= e($currentRange) ?>">Download CSV</a>
</div>

<div class="tabs">
    <?php foreach (['today' => 'Today', 'week' => 'This week', 'month' => 'This month', 'quarter' => 'This quarter', 'year' => 'This year', 'all' => 'All time'] as $key => $name): ?>
        <a class="tab <?= $currentRange === $key ? 'is-active' : '' ?>" href="<?= base_url() ?>/reports/profit?range=<?= e($key) ?>"><?= e($name) ?></a>
    <?php endforeach; ?>
</div>

<div class="metrics">
    <div class="metric">
        <div class="metric-top"><span class="metric-label">Revenue</span></div>
        <div class="metric-value"><?= money($revenue) ?></div>
        <div class="metric-foot">GST-inclusive takings</div>
    </div>
    <div class="metric">
        <div class="metric-top"><span class="metric-label">Gross profit</span></div>
        <div class="metric-value"><?= money($grossProfit) ?></div>
        <div class="metric-foot"><?= number_format($marginPct, 1) ?>% margin on revenue</div>
    </div>
    <div class="metric">
        <div class="metric-top"><span class="metric-label">Running costs</span></div>
        <div class="metric-value"><?= money($expenses) ?></div>
        <div class="metric-foot">Rent, salaries, power and more</div>
    </div>
    <div class="metric">
        <div class="metric-top"><span class="metric-label">Net profit</span></div>
        <div class="metric-value <?= $netProfit < 0 ? 'text-danger' : '' ?>"><?= money($netProfit) ?></div>
        <div class="metric-foot">After COGS, returns and expenses</div>
    </div>
</div>

<div class="split">
    <div class="card">
        <div class="card-head"><h3>How the profit is built</h3></div>
        <div class="card-body">
            <div class="totals">
                <div class="total-row"><span>Revenue (incl. GST)</span><span class="num"><?= money($revenue) ?></span></div>
                <div class="total-row"><span>Cost of goods sold</span><span class="num">-<?= money($cogs) ?></span></div>
                <div class="total-row grand"><span>Gross profit</span><span class="num"><?= money($grossProfit) ?></span></div>
                <div class="total-row"><span>Running expenses</span><span class="num">-<?= money($expenses) ?></span></div>
                <div class="total-row"><span>Returned sales</span><span class="num">-<?= money($returns) ?></span></div>
                <div class="total-row grand"><span>Net profit</span><span class="num"><?= money($netProfit) ?></span></div>
            </div>
            <p class="meta muted mt-2" style="margin-bottom:0">
                COGS uses the actual purchase cost of each IMEI where the sale is IMEI-tracked, and the
                product cost price for accessories and older sales.
            </p>
        </div>
    </div>

    <div class="card">
        <div class="card-head"><h3>Expenses by category</h3></div>
        <?php if ($expenseByCategory === []): ?>
            <?= render_partial('empty', ['heading' => 'No expenses in this range', 'message' => 'Add running costs to see the net figure.']) ?>
        <?php else: ?>
            <?php $maxExpense = max(array_map(static fn ($r) => (float) $r['amount'], $expenseByCategory)) ?: 1.0; ?>
            <div class="card-body">
                <div class="bars">
                    <?php foreach ($expenseByCategory as $row): ?>
                        <div class="bar-col">
                            <div class="bar-label">
                                <span><?= e($categories[$row['category']] ?? ucfirst((string) $row['category'])) ?></span>
                                <strong><?= money($row['amount']) ?></strong>
                            </div>
                            <div class="progress"><span style="width:<?= number_format((float) $row['amount'] / $maxExpense * 100, 1) ?>%"></span></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="card">
    <div class="card-head"><h3>By month</h3></div>
    <?php if ($byMonth === []): ?>
        <?= render_partial('empty', ['heading' => 'No sales in this range', 'message' => 'Choose a wider period above.']) ?>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th>Month</th><th class="num">Revenue</th><th class="num">COGS</th>
                    <th class="num">Gross profit</th><th class="num">Margin</th></tr></thead>
                <tbody>
                <?php foreach ($byMonth as $row): ?>
                    <?php
                    $gp = (float) $row['revenue'] - (float) $row['cogs'];
                    $pct = (float) $row['revenue'] > 0 ? $gp / (float) $row['revenue'] * 100 : 0;
                    ?>
                    <tr>
                        <td class="strong"><?= e(date('F Y', strtotime($row['month'] . '-01'))) ?></td>
                        <td class="num"><?= money($row['revenue']) ?></td>
                        <td class="num"><?= money($row['cogs']) ?></td>
                        <td class="num strong"><?= money($gp) ?></td>
                        <td class="num"><?= number_format($pct, 1) ?>%</td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
