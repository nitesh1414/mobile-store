<?php
/**
 * Append-only stock ledger.
 *
 * @var list<array<string,mixed>> $movements
 * @var string $q
 * @var string $reason
 * @var int $productId
 * @var list<array<string,mixed>> $products
 * @var int $page
 * @var int $pages
 * @var int $total
 */
$query = array_filter(['q' => $q, 'reason' => $reason, 'product' => $productId ?: '']);
$reasons = ['purchase' => 'Purchase', 'sale' => 'Sale', 'return' => 'Return', 'adjustment' => 'Adjustment', 'damage' => 'Damage'];
?>
<div class="page-head">
    <div>
        <h2>Stock movements</h2>
        <p>Every quantity change, in order. Nothing edits or deletes a movement.</p>
    </div>
    <div class="spacer"></div>
    <a class="btn btn-ghost" href="<?= base_url() ?>/stock">Stock overview</a>
</div>

<div class="card">
    <form class="toolbar" method="get" action="<?= base_url() ?>/stock/movements">
        <div class="search" style="flex:1;min-width:210px">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <circle cx="11" cy="11" r="7"></circle><path d="M20 20l-3.5-3.5"></path>
            </svg>
            <input class="input" type="search" name="q" value="<?= e($q) ?>" placeholder="Product, IMEI or note">
        </div>
        <div class="field" style="min-width:150px">
            <select class="select" name="reason">
                <option value="">Any reason</option>
                <?php foreach ($reasons as $value => $label): ?>
                    <option value="<?= e($value) ?>" <?= $reason === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field" style="min-width:180px">
            <select class="select" name="product">
                <option value="">All products</option>
                <?php foreach ($products as $product): ?>
                    <option value="<?= (int) $product['id'] ?>" <?= $productId === (int) $product['id'] ? 'selected' : '' ?>>
                        <?= e($product['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button class="btn" type="submit">Filter</button>
        <a class="btn btn-ghost" href="<?= base_url() ?>/stock/movements">Reset</a>
    </form>

    <?php if ($movements === []): ?>
        <?= render_partial('empty', ['heading' => 'No movements match', 'message' => 'Purchases, sales and adjustments all appear here.']) ?>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data">
                <thead>
                <tr><th>When</th><th>Product</th><th>Reason</th><th class="num">Change</th><th>Reference</th><th>Note</th><th>By</th></tr>
                </thead>
                <tbody>
                <?php foreach ($movements as $move): ?>
                    <tr>
                        <td class="nowrap"><?= date_time($move['created_at']) ?></td>
                        <td>
                            <a href="<?= base_url() ?>/products/<?= (int) $move['product_id'] ?>"><?= e($move['product_name']) ?></a>
                            <?php if (!empty($move['imei1'])): ?>
                                <div class="meta mono"><?= e($move['imei1']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td><?= e($reasons[$move['reason']] ?? ucfirst((string) $move['reason'])) ?></td>
                        <td class="num strong <?= (int) $move['qty_change'] < 0 ? 'text-danger' : 'text-success' ?>">
                            <?= (int) $move['qty_change'] > 0 ? '+' : '' ?><?= (int) $move['qty_change'] ?>
                        </td>
                        <td class="mono muted"><?= e($move['ref_type'] ?? '—') ?><?= $move['ref_id'] ? ' #' . (int) $move['ref_id'] : '' ?></td>
                        <td class="muted"><?= e($move['note'] ?? '—') ?></td>
                        <td class="muted"><?= e($move['user_name'] ?? 'System') ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?= render_partial('pagination', [
            'page' => $page, 'pages' => $pages, 'total' => $total,
            'basePath' => '/stock/movements', 'query' => $query,
        ]) ?>
    <?php endif; ?>
</div>
