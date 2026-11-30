<?php
/**
 * Supplier book with payables.
 *
 * @var list<array<string,mixed>> $suppliers
 * @var string $q
 * @var string $owing
 * @var array<string,mixed> $summary
 */
?>
<div class="page-head">
    <div>
        <h2>Suppliers</h2>
        <p><?= number_format((int) $summary['c']) ?> suppliers · <?= money($summary['outstanding']) ?> payable
           on <?= money($summary['billed']) ?> purchased</p>
    </div>
    <div class="spacer"></div>
    <?php if (can('suppliers.manage')): ?>
        <a class="btn btn-primary" href="<?= base_url() ?>/suppliers/create">New supplier</a>
    <?php endif; ?>
</div>

<div class="card">
    <form class="toolbar" method="get" action="<?= base_url() ?>/suppliers">
        <div class="search" style="flex:1;min-width:210px">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <circle cx="11" cy="11" r="7"></circle><path d="M20 20l-3.5-3.5"></path>
            </svg>
            <input class="input" type="search" name="q" value="<?= e($q) ?>" placeholder="Name, contact or phone">
        </div>
        <label class="checkbox">
            <input type="checkbox" name="owing" value="1" <?= $owing === '1' ? 'checked' : '' ?>>
            <span>Only suppliers we owe</span>
        </label>
        <button class="btn" type="submit">Filter</button>
        <a class="btn btn-ghost" href="<?= base_url() ?>/suppliers">Reset</a>
    </form>

    <?php if ($suppliers === []): ?>
        <?= render_partial('empty', [
            'heading'    => 'No suppliers match',
            'message'    => 'Add the distributors you buy handsets and accessories from.',
            'action'     => can('suppliers.manage') ? 'Add a supplier' : null,
            'actionHref' => '/suppliers/create',
        ]) ?>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data">
                <thead>
                <tr><th>Supplier</th><th>Contact</th><th>Phone</th><th>GSTIN</th><th class="num">Bills</th>
                    <th class="num">Purchased</th><th class="num">Payable</th><th>Last bill</th><th></th></tr>
                </thead>
                <tbody>
                <?php foreach ($suppliers as $supplier): ?>
                    <?php $payable = (float) $supplier['outstanding']; ?>
                    <tr>
                        <td>
                            <a class="strong" href="<?= base_url() ?>/suppliers/<?= (int) $supplier['id'] ?>"><?= e($supplier['name']) ?></a>
                            <?php if ((int) $supplier['is_active'] === 0): ?> <span class="badge badge-muted">Inactive</span><?php endif; ?>
                        </td>
                        <td><?= e($supplier['contact_name'] ?? '—') ?></td>
                        <td class="mono"><?= e($supplier['phone']) ?></td>
                        <td class="mono muted"><?= e($supplier['gstin'] ?? '—') ?></td>
                        <td class="num"><?= number_format((int) $supplier['bills']) ?></td>
                        <td class="num"><?= money($supplier['billed']) ?></td>
                        <td class="num <?= $payable > 0.009 ? 'strong' : 'muted' ?>">
                            <?= $payable > 0.009 ? money($payable) : '—' ?>
                        </td>
                        <td class="nowrap"><?= $supplier['last_bill'] ? short_date($supplier['last_bill']) : '—' ?></td>
                        <td class="right"><a class="btn btn-sm btn-ghost" href="<?= base_url() ?>/suppliers/<?= (int) $supplier['id'] ?>">Open</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
