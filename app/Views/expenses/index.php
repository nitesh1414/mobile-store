<?php
/**
 * Expenses with this-month breakdown.
 *
 * @var array<string,mixed> $filters
 * @var list<array<string,mixed>> $expenses
 * @var int $page
 * @var int $pages
 * @var int $total
 * @var array<string,mixed> $summary
 * @var float $thisMonth
 * @var list<array<string,mixed>> $byCategory
 * @var array<string,string> $categories
 */
$query = array_filter($filters, static fn ($v) => $v !== '');
$monthTotal = max(0.0001, $thisMonth);
?>
<div class="page-head">
    <div>
        <h2>Expenses</h2>
        <p><?= money($thisMonth) ?> this month · <?= money($summary['total']) ?> across the current filter ·
           <?= number_format($total) ?> entries</p>
    </div>
    <div class="spacer"></div>
    <?php if (can('expenses.manage')): ?>
        <a class="btn btn-primary" href="<?= base_url() ?>/expenses/create">Record expense</a>
    <?php endif; ?>
</div>

<div class="split">
    <div class="card">
        <div class="card-head"><h3>This month by category</h3></div>
        <div class="card-body">
            <?php if ($byCategory === []): ?>
                <p class="muted">No expenses recorded this month yet.</p>
            <?php else: ?>
                <div class="bars">
                    <?php foreach ($byCategory as $row): ?>
                        <?php $pct = (float) $row['amount'] / $monthTotal * 100; ?>
                        <div class="bar-col">
                            <div class="bar-label">
                                <span><?= e($categories[$row['category']] ?? ucfirst((string) $row['category'])) ?></span>
                                <strong><?= money($row['amount']) ?></strong>
                            </div>
                            <div class="progress"><span style="width:<?= number_format(min(100, $pct), 1) ?>%"></span></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="card">
        <div class="card-head"><h3>Fixed costs insight</h3></div>
        <div class="card-body">
            <div class="kv">
                <dt>Average per month</dt><dd><?= money($thisMonth) ?></dd>
                <dt>Largest category</dt><dd><?= $byCategory === [] ? '—' : e($categories[$byCategory[0]['category']] ?? ucfirst((string) $byCategory[0]['category'])) . ' · ' . money($byCategory[0]['amount']) ?></dd>
                <dt>Entries this month</dt><dd><?= number_format(array_sum(array_map(static fn ($r) => (int) $r['c'], $byCategory))) ?></dd>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <form class="toolbar" method="get" action="<?= base_url() ?>/expenses">
        <div class="search" style="flex:1;min-width:200px">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <circle cx="11" cy="11" r="7"></circle><path d="M20 20l-3.5-3.5"></path>
            </svg>
            <input class="input" type="search" name="q" value="<?= e($filters['q']) ?>" placeholder="Description or reference">
        </div>
        <div class="field" style="min-width:150px">
            <select class="select" name="category">
                <option value="">All categories</option>
                <?php foreach ($categories as $value => $label): ?>
                    <option value="<?= e($value) ?>" <?= $filters['category'] === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field" style="min-width:140px"><input class="input" type="date" name="from" value="<?= e($filters['from']) ?>"></div>
        <div class="field" style="min-width:140px"><input class="input" type="date" name="to" value="<?= e($filters['to']) ?>"></div>
        <button class="btn" type="submit">Filter</button>
        <a class="btn btn-ghost" href="<?= base_url() ?>/expenses">Reset</a>
    </form>

    <?php if ($expenses === []): ?>
        <?= render_partial('empty', [
            'heading'    => 'No expenses match',
            'message'    => 'Rent, salaries, power and other running costs are recorded here.',
            'action'     => can('expenses.manage') ? 'Record an expense' : null,
            'actionHref' => '/expenses/create',
        ]) ?>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th>Date</th><th>Description</th><th>Category</th><th>Method</th>
                    <th>Reference</th><th class="num">Amount</th><th>By</th>
                    <?php if (can('expenses.manage')): ?><th></th><?php endif; ?></tr></thead>
                <tbody>
                <?php foreach ($expenses as $expense): ?>
                    <tr>
                        <td class="nowrap"><?= short_date($expense['paid_at']) ?></td>
                        <td class="strong"><?= e($expense['description']) ?></td>
                        <td><span class="badge badge-muted"><?= e($categories[$expense['category']] ?? ucfirst((string) $expense['category'])) ?></span></td>
                        <td><?= e(ucfirst((string) $expense['method'])) ?></td>
                        <td class="mono muted"><?= e($expense['reference'] ?? '—') ?></td>
                        <td class="num strong"><?= money($expense['amount']) ?></td>
                        <td class="muted"><?= e($expense['recorded_by'] ?? '—') ?></td>
                        <?php if (can('expenses.manage')): ?>
                            <td class="right">
                                <form method="post" action="<?= base_url() ?>/expenses/<?= (int) $expense['id'] ?>/delete"
                                      data-confirm="Remove this expense? This cannot be undone.">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-sm btn-ghost" type="submit">Delete</button>
                                </form>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?= render_partial('pagination', [
            'page' => $page, 'pages' => $pages, 'total' => $total,
            'basePath' => '/expenses', 'query' => $query,
        ]) ?>
    <?php endif; ?>
</div>
