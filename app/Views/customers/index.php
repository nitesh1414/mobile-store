<?php
/**
 * Customer book, biggest balance first.
 *
 * @var list<array<string,mixed>> $customers
 * @var string $q
 * @var string $owing
 * @var int $page
 * @var int $pages
 * @var int $total
 * @var array<string,mixed> $summary
 */
$query = array_filter(['q' => $q, 'owing' => $owing]);
?>
<div class="page-head">
    <div>
        <h2>Customers</h2>
        <p><?= number_format((int) $summary['c']) ?> customers · <?= money($summary['outstanding']) ?> outstanding
           against <?= money($summary['billed']) ?> billed</p>
    </div>
    <div class="spacer"></div>
    <?php if (can('customers.manage')): ?>
        <a class="btn btn-primary" href="<?= base_url() ?>/customers/create">New customer</a>
    <?php endif; ?>
</div>

<div class="card">
    <form class="toolbar" method="get" action="<?= base_url() ?>/customers">
        <div class="search" style="flex:1;min-width:210px">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <circle cx="11" cy="11" r="7"></circle><path d="M20 20l-3.5-3.5"></path>
            </svg>
            <input class="input" type="search" name="q" value="<?= e($q) ?>" placeholder="Name, phone or email">
        </div>
        <label class="checkbox">
            <input type="checkbox" name="owing" value="1" <?= $owing === '1' ? 'checked' : '' ?>>
            <span>Only customers who owe</span>
        </label>
        <button class="btn" type="submit">Filter</button>
        <a class="btn btn-ghost" href="<?= base_url() ?>/customers">Reset</a>
    </form>

    <?php if ($customers === []): ?>
        <?= render_partial('empty', [
            'heading'    => 'No customers match',
            'message'    => 'Customers are created at the till or added here.',
            'action'     => can('customers.manage') ? 'Add a customer' : null,
            'actionHref' => '/customers/create',
        ]) ?>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data">
                <thead>
                <tr><th>Customer</th><th>Phone</th><th>City</th><th class="num">Invoices</th>
                    <th class="num">Billed</th><th class="num">Outstanding</th><th>Last purchase</th><th></th></tr>
                </thead>
                <tbody>
                <?php foreach ($customers as $customer): ?>
                    <?php $outstanding = (float) $customer['outstanding']; ?>
                    <tr>
                        <td>
                            <a class="strong" href="<?= base_url() ?>/customers/<?= (int) $customer['id'] ?>"><?= e($customer['name']) ?></a>
                            <?php if ($customer['credit_limit'] > 0 && $outstanding > (float) $customer['credit_limit']): ?>
                                <span class="badge badge-danger">Over limit</span>
                            <?php endif; ?>
                        </td>
                        <td class="mono"><?= e($customer['phone']) ?></td>
                        <td><?= e($customer['city'] ?? '—') ?></td>
                        <td class="num"><?= number_format((int) $customer['invoices']) ?></td>
                        <td class="num"><?= money($customer['billed']) ?></td>
                        <td class="num <?= $outstanding > 0.009 ? 'strong' : 'muted' ?>">
                            <?= $outstanding > 0.009 ? money($outstanding) : '—' ?>
                        </td>
                        <td class="nowrap"><?= $customer['last_purchase'] ? short_date($customer['last_purchase']) : '—' ?></td>
                        <td class="right"><a class="btn btn-sm btn-ghost" href="<?= base_url() ?>/customers/<?= (int) $customer['id'] ?>">Open</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?= render_partial('pagination', [
            'page' => $page, 'pages' => $pages, 'total' => $total,
            'basePath' => '/customers', 'query' => $query,
        ]) ?>
    <?php endif; ?>
</div>
