<?php
/**
 * Invoice list with filters and summary.
 *
 * @var array<string,string> $filters
 * @var list<array<string,mixed>> $sales
 * @var int $page
 * @var int $pages
 * @var int $total
 * @var array<string,mixed> $summary
 * @var string $basePath
 */
?>
<div class="page-head">
    <div>
        <h2>Sales</h2>
        <p><?= number_format((int) $summary['c']) ?> invoices · <?= money($summary['revenue']) ?> billed ·
           <?= money($summary['collected']) ?> collected</p>
    </div>
    <div class="spacer"></div>
    <?php if (can('sales.create')): ?>
        <a class="btn btn-primary" href="<?= base_url() ?>/pos">New sale</a>
    <?php endif; ?>
</div>

<div class="card">
    <form class="toolbar" method="get" action="<?= base_url() ?>/sales">
        <div class="search" style="flex:1;min-width:200px">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <circle cx="11" cy="11" r="7"></circle><path d="M20 20l-3.5-3.5"></path>
            </svg>
            <input class="input" type="search" name="q" value="<?= e($filters['q']) ?>"
                   placeholder="Invoice number, customer name or phone">
        </div>
        <div class="field" style="min-width:130px">
            <select class="select" name="status">
                <option value="">All statuses</option>
                <?php foreach (['completed' => 'Completed', 'cancelled' => 'Cancelled', 'returned' => 'Returned'] as $value => $label): ?>
                    <option value="<?= e($value) ?>" <?= $filters['status'] === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field" style="min-width:120px">
            <select class="select" name="mode">
                <option value="">All payments</option>
                <?php foreach (['cash' => 'Cash', 'upi' => 'UPI', 'card' => 'Card', 'bank' => 'Bank', 'credit' => 'Credit', 'emi' => 'EMI'] as $value => $label): ?>
                    <option value="<?= e($value) ?>" <?= $filters['mode'] === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field" style="min-width:140px">
            <input class="input" type="date" name="from" value="<?= e($filters['from']) ?>" aria-label="From date">
        </div>
        <div class="field" style="min-width:140px">
            <input class="input" type="date" name="to" value="<?= e($filters['to']) ?>" aria-label="To date">
        </div>
        <button class="btn" type="submit">Filter</button>
        <a class="btn btn-ghost" href="<?= base_url() ?>/sales">Reset</a>
    </form>

    <div class="table-wrap">
        <table class="data">
            <thead>
            <tr>
                <th>Invoice</th>
                <th>Customer</th>
                <th>Date</th>
                <th class="num">Total</th>
                <th class="num">Collected</th>
                <th>Payment</th>
                <th>Status</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($sales as $sale): ?>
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
                    <td class="num <?= (float) $sale['paid_amount'] < (float) $sale['total'] ? 'muted' : '' ?>">
                        <?= money($sale['collected'] ?? $sale['paid_amount']) ?>
                    </td>
                    <td>
                        <span class="chip" style="text-transform:uppercase;font-size:11px"><?= e($sale['payment_mode']) ?></span>
                        <?php if ((int) $sale['is_emi'] === 1): ?>
                            <span class="badge badge-brand" style="margin-left:4px">EMI</span>
                        <?php endif; ?>
                    </td>
                    <td><span class="badge <?= e($badgeClass) ?>"><?= e($badgeLabel) ?></span></td>
                    <td class="actions">
                        <a class="btn btn-sm btn-ghost" href="<?= base_url() ?>/sales/<?= (int) $sale['id'] ?>">Open</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if ($sales === []): ?>
                <tr>
                    <td colspan="8">
                        <?php
                        $heading = 'No invoices match';
                        $message = 'Try clearing the filters or raise a new bill at the counter.';
                        $action = can('sales.create') ? 'Open point of sale' : null;
                        $actionHref = '/pos';
                        include __DIR__ . '/../partials/empty.php';
                        ?>
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php include __DIR__ . '/../partials/pagination.php'; ?>
</div>
