<?php
/**
 * Purchase list.
 *
 * @var array<string,mixed> $filters
 * @var list<array<string,mixed>> $purchases
 * @var int $page
 * @var int $pages
 * @var int $total
 * @var array<string,mixed> $summary
 */
$query = array_filter($filters, static fn ($v) => $v !== '');
?>
<div class="page-head">
    <div>
        <h2>Purchases</h2>
        <p><?= number_format((int) $summary['c']) ?> bills · <?= money($summary['value']) ?> received ·
           <?= money($summary['paid']) ?> paid · <?= money((float) $summary['value'] - (float) $summary['paid']) ?> owing</p>
    </div>
    <div class="spacer"></div>
    <?php if (can('purchases.create')): ?>
        <a class="btn btn-primary" href="<?= base_url() ?>/purchases/create">Receive stock</a>
    <?php endif; ?>
</div>

<div class="card">
    <form class="toolbar" method="get" action="<?= base_url() ?>/purchases">
        <div class="search" style="flex:1;min-width:190px">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <circle cx="11" cy="11" r="7"></circle><path d="M20 20l-3.5-3.5"></path>
            </svg>
            <input class="input" type="search" name="q" value="<?= e($filters['q']) ?>" placeholder="Bill number or supplier">
        </div>
        <div class="field" style="min-width:140px">
            <select class="select" name="status">
                <option value="">All statuses</option>
                <?php foreach (['paid' => 'Paid', 'partial' => 'Part paid', 'open' => 'Unpaid', 'cancelled' => 'Cancelled'] as $value => $label): ?>
                    <option value="<?= e($value) ?>" <?= $filters['status'] === $value ? 'selected' : '' ?>><?= e($label) ?></option>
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
        <a class="btn btn-ghost" href="<?= base_url() ?>/purchases">Reset</a>
    </form>

    <?php if ($purchases === []): ?>
        <?= render_partial('empty', [
            'heading'    => 'No purchase bills yet',
            'message'    => 'Receiving a supplier bill is how handsets and accessories enter stock.',
            'action'     => can('purchases.create') ? 'Receive stock' : null,
            'actionHref' => '/purchases/create',
        ]) ?>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data">
                <thead>
                <tr><th>Bill</th><th>Supplier</th><th>Date</th><th class="num">Total</th>
                    <th class="num">Paid</th><th class="num">Owing</th><th>Status</th><th></th></tr>
                </thead>
                <tbody>
                <?php foreach ($purchases as $purchase): ?>
                    <?php
                    [$badge, $label] = status_badge((string) $purchase['status']);
                    $owing = (float) $purchase['total'] - (float) $purchase['paid_amount'];
                    ?>
                    <tr>
                        <td><a class="mono strong" href="<?= base_url() ?>/purchases/<?= (int) $purchase['id'] ?>"><?= e($purchase['bill_no']) ?></a></td>
                        <td><?= e($purchase['supplier_name']) ?></td>
                        <td class="nowrap"><?= short_date($purchase['bill_date']) ?></td>
                        <td class="num strong"><?= money($purchase['total']) ?></td>
                        <td class="num"><?= money($purchase['paid_amount']) ?></td>
                        <td class="num"><?= $owing > 0.009 ? money($owing) : '—' ?></td>
                        <td><span class="badge <?= $badge ?>"><?= e($label) ?></span></td>
                        <td class="right"><a class="btn btn-sm btn-ghost" href="<?= base_url() ?>/purchases/<?= (int) $purchase['id'] ?>">Open</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?= render_partial('pagination', [
            'page' => $page, 'pages' => $pages, 'total' => $total,
            'basePath' => '/purchases', 'query' => $query,
        ]) ?>
    <?php endif; ?>
</div>
