<?php
/**
 * Dashboard: today at the counter, month performance, stock and dues health.
 *
 * @var array<string,mixed> $today
 * @var float $yesterdayRevenue
 * @var float|null $todayDelta
 * @var array<string,mixed> $month
 * @var float|null $monthDelta
 * @var float $stockValue
 * @var int $unitsInStock
 * @var list<array<string,mixed>> $lowStock
 * @var int $lowCount
 * @var float $receivables
 * @var float $payables
 * @var float $monthExpenses
 * @var list<array<string,mixed>> $trend
 * @var list<array<string,mixed>> $recentSales
 * @var list<array<string,mixed>> $recentPurchases
 * @var list<array<string,mixed>> $topProducts
 * @var float $emiOutstanding
 * @var float $grossMarginMonth
 */

$maxTrend = max(1.0, ...array_map(static fn (array $r): float => (float) $r['revenue'], $trend));

$delta = static function (?float $value): string {
    if ($value === null) {
        return '<span class="muted">no baseline</span>';
    }
    $up = $value >= 0;
    return '<span class="trend ' . ($up ? 'up' : 'down') . '">'
        . ($up ? '▲' : '▼') . ' ' . number_format(abs($value), 1) . '%</span>';
};
?>

<div class="page-head">
    <div>
        <h2>Good <?= (int) date('H') < 12 ? 'morning' : ((int) date('H') < 17 ? 'afternoon' : 'evening') ?>, <?= e(explode(' ', (string) ($user['name'] ?? 'there'))[0]) ?></h2>
        <p>Here is how <?= e($storeName ?? 'the shop') ?> is doing today, <?= e(date('l, d F Y')) ?>.</p>
    </div>
    <div class="spacer"></div>
    <?php if (can('reports.view')): ?>
        <a class="btn" href="<?= base_url() ?>/reports">View reports</a>
    <?php endif; ?>
</div>

<!-- today + month -->
<div class="metrics">
    <div class="metric">
        <div class="metric-top">
            <span class="metric-label">Today's revenue</span>
            <span class="metric-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 1v22M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"></path></svg>
            </span>
        </div>
        <div class="metric-value"><?= money($today['revenue']) ?></div>
        <div class="metric-foot">
            <?= $delta($todayDelta) ?>
            <span class="muted">vs <?= money($yesterdayRevenue) ?> yesterday</span>
        </div>
    </div>

    <div class="metric">
        <div class="metric-top">
            <span class="metric-label">Invoices today</span>
            <span class="metric-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16v16H4zM8 9h8M8 13h8M8 17h5"></path></svg>
            </span>
        </div>
        <div class="metric-value"><?= number_format((int) $today['invoices']) ?></div>
        <div class="metric-foot muted">
            <?= money($today['collected']) ?> collected · <?= (int) $today['emi_count'] ?> EMI
        </div>
    </div>

    <div class="metric">
        <div class="metric-top">
            <span class="metric-label">This month</span>
            <span class="metric-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18M8 17V9M13 17V5M18 17v-6"></path></svg>
            </span>
        </div>
        <div class="metric-value"><?= money($month['revenue']) ?></div>
        <div class="metric-foot">
            <?= $delta($monthDelta) ?>
            <span class="muted"><?= number_format((int) $month['invoices']) ?> invoices</span>
        </div>
    </div>

    <div class="metric">
        <div class="metric-top">
            <span class="metric-label">Gross margin</span>
            <span class="metric-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18M7 14l4-4 4 4 5-6"></path></svg>
            </span>
        </div>
        <div class="metric-value"><?= money($grossMarginMonth) ?></div>
        <div class="metric-foot muted">
            <?= (float) $month['revenue'] > 0 ? number_format($grossMarginMonth / (float) $month['revenue'] * 100, 1) : '0.0' ?>% of revenue
        </div>
    </div>
</div>

<div class="metrics">
    <div class="metric">
        <div class="metric-top"><span class="metric-label">Stock value</span></div>
        <div class="metric-value"><?= money($stockValue) ?></div>
        <div class="metric-foot muted"><?= number_format($unitsInStock) ?> handsets on the shelf</div>
    </div>
    <div class="metric">
        <div class="metric-top"><span class="metric-label">Receivables</span></div>
        <div class="metric-value" style="color:var(--warn-600)"><?= money($receivables) ?></div>
        <div class="metric-foot muted">owed by customers</div>
    </div>
    <div class="metric">
        <div class="metric-top"><span class="metric-label">Payables</span></div>
        <div class="metric-value" style="color:var(--bad-600)"><?= money($payables) ?></div>
        <div class="metric-foot muted">owed to suppliers</div>
    </div>
    <div class="metric">
        <div class="metric-top"><span class="metric-label">EMI outstanding</span></div>
        <div class="metric-value"><?= money($emiOutstanding) ?></div>
        <div class="metric-foot muted">finance share pending</div>
    </div>
</div>

<div class="split mt-3">
    <div class="card">
        <div class="card-head">
            <h3>Monthly performance</h3>
            <span class="spacer"></span>
            <span class="chip">last 6 months</span>
        </div>
        <div class="card-body">
            <div class="bars" role="img" aria-label="Revenue for the last six months">
                <?php foreach ($trend as $bucket): ?>
                    <?php $height = max(3, (int) round(((float) $bucket['revenue'] / $maxTrend) * 100)); ?>
                    <div class="bar-col" title="<?= e($bucket['label']) ?>: <?= e(money($bucket['revenue'])) ?>">
                        <div class="bar" style="height:<?= $height ?>%"></div>
                        <span class="bar-label"><?= e($bucket['label']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="flex-between mt-2" style="font-size:12px;color:var(--ink-500)">
                <span>Revenue by month</span>
                <span>Peak <?= money($maxTrend) ?></span>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <h3>Low stock</h3>
            <span class="spacer"></span>
            <a class="btn btn-sm btn-ghost" href="<?= base_url() ?>/stock">All stock</a>
        </div>
        <div class="card-body flush">
            <?php if ($lowStock === []): ?>
                <?php $heading = 'Everything is stocked'; $message = 'No product is at or below its reorder level.'; include __DIR__ . '/../partials/empty.php'; ?>
            <?php else: ?>
                <table class="data">
                    <tbody>
                    <?php foreach ($lowStock as $row): ?>
                        <tr>
                            <td>
                                <div class="strong"><?= e($row['name']) ?></div>
                                <div class="muted mono"><?= e($row['sku']) ?></div>
                            </td>
                            <td class="num">
                                <span class="badge <?= (int) $row['stock'] === 0 ? 'badge-danger' : 'badge-warning' ?>">
                                    <?= (int) $row['stock'] ?> left
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
        <?php if ($lowCount > count($lowStock)): ?>
            <div class="card-foot muted" style="font-size:12.5px">
                <?= (int) ($lowCount - count($lowStock)) ?> more products need attention.
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="split mt-3">
    <div class="card">
        <div class="card-head">
            <h3>Latest invoices</h3>
            <span class="spacer"></span>
            <a class="btn btn-sm btn-ghost" href="<?= base_url() ?>/sales">All sales</a>
        </div>
        <div class="table-wrap">
            <table class="data">
                <thead>
                <tr>
                    <th>Invoice</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th class="num">Total</th>
                    <th>Status</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($recentSales as $sale): ?>
                    <?php [$badgeClass, $badgeLabel] = status_badge((string) $sale['status']); ?>
                    <tr>
                        <td><a class="mono strong" href="<?= base_url() ?>/sales/<?= (int) $sale['id'] ?>"><?= e($sale['invoice_no']) ?></a></td>
                        <td>
                            <?= e($sale['customer_name'] ?? 'Walk-in') ?>
                            <?php if (!empty($sale['customer_phone'])): ?>
                                <div class="muted" style="font-size:11.5px"><?= e($sale['customer_phone']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td class="muted nowrap"><?= e(short_date($sale['sale_date'])) ?></td>
                        <td class="num strong"><?= money($sale['total']) ?></td>
                        <td><span class="badge <?= e($badgeClass) ?>"><?= e($badgeLabel) ?></span></td>
                    </tr>
                <?php endforeach; ?>
                <?php if ($recentSales === []): ?>
                    <tr><td colspan="5" class="muted" style="padding:26px;text-align:center">No invoices yet.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="stack">
        <div class="card">
            <div class="card-head"><h3>Top sellers this month</h3></div>
            <div class="card-body flush">
                <?php if ($topProducts === []): ?>
                    <?php $heading = 'No sales this month'; $message = 'Products will rank here once you bill them.'; include __DIR__ . '/../partials/empty.php'; ?>
                <?php else: ?>
                    <table class="data">
                        <tbody>
                        <?php foreach ($topProducts as $p): ?>
                            <tr>
                                <td>
                                    <div class="strong"><?= e($p['name']) ?></div>
                                    <div class="muted mono"><?= e($p['sku']) ?></div>
                                </td>
                                <td class="num">
                                    <?= money($p['revenue']) ?>
                                    <div class="muted" style="font-size:11.5px"><?= (int) $p['qty'] ?> sold</div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>

        <div class="card">
            <div class="card-head"><h3>Recent purchases</h3></div>
            <div class="card-body flush">
                <?php foreach ($recentPurchases as $purchase): ?>
                    <?php [$badgeClass, $badgeLabel] = status_badge((string) $purchase['status']); ?>
                    <div class="timeline-item" style="padding:10px 18px">
                        <span class="timeline-dot" style="background:<?= $purchase['status'] === 'paid' ? 'var(--ok-600)' : 'var(--warn-600)' ?>"></span>
                        <div style="flex:1">
                            <div class="flex-between">
                                <a class="strong" href="<?= base_url() ?>/purchases/<?= (int) $purchase['id'] ?>"><?= e($purchase['bill_no']) ?></a>
                                <span class="num"><?= money($purchase['total']) ?></span>
                            </div>
                            <div class="muted" style="font-size:11.5px">
                                <?= e($purchase['supplier_name']) ?> · <?= e(short_date($purchase['bill_date'])) ?>
                                <span class="badge <?= e($badgeClass) ?>" style="margin-left:6px"><?= e($badgeLabel) ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
