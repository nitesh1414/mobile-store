<?php
/**
 * The IMEI register: every handset and where it is in its life.
 *
 * @var list<array<string,mixed>> $units
 * @var string $q
 * @var string $status
 * @var int $productId
 * @var list<array<string,mixed>> $products
 * @var array<string,mixed> $counts
 * @var int $page
 * @var int $pages
 * @var int $total
 */
$query = array_filter(['q' => $q, 'status' => $status, 'product' => $productId ?: '']);
?>
<div class="page-head">
    <div>
        <h2>Handsets &amp; IMEIs</h2>
        <p><?= number_format((int) $counts['in_stock']) ?> in stock · <?= number_format((int) $counts['sold']) ?> sold ·
           <?= number_format((int) $counts['returned']) ?> returned · <?= number_format((int) $counts['damaged']) ?> damaged</p>
    </div>
    <div class="spacer"></div>
    <a class="btn btn-ghost" href="<?= base_url() ?>/stock">Stock overview</a>
</div>

<div class="card">
    <form class="toolbar" method="get" action="<?= base_url() ?>/stock/units">
        <div class="search" style="flex:1;min-width:210px">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <circle cx="11" cy="11" r="7"></circle><path d="M20 20l-3.5-3.5"></path>
            </svg>
            <input class="input" type="search" name="q" value="<?= e($q) ?>" placeholder="Scan or type an IMEI, serial or model">
        </div>
        <div class="field" style="min-width:150px">
            <select class="select" name="status">
                <option value="">Any state</option>
                <?php foreach (['in_stock' => 'In stock', 'sold' => 'Sold', 'returned' => 'Returned', 'damaged' => 'Damaged', 'reserved' => 'Reserved'] as $value => $label): ?>
                    <option value="<?= e($value) ?>" <?= $status === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field" style="min-width:170px">
            <select class="select" name="product">
                <option value="">All handsets</option>
                <?php foreach ($products as $product): ?>
                    <option value="<?= (int) $product['id'] ?>" <?= $productId === (int) $product['id'] ? 'selected' : '' ?>>
                        <?= e($product['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button class="btn" type="submit">Filter</button>
        <a class="btn btn-ghost" href="<?= base_url() ?>/stock/units">Reset</a>
    </form>

    <?php if ($units === []): ?>
        <?= render_partial('empty', [
            'heading' => 'No handsets found',
            'message' => 'IMEIs are created when you receive a handset purchase.',
        ]) ?>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data">
                <thead>
                <tr>
                    <th>IMEI</th><th>Product</th><th>State</th>
                    <th>Received</th><th>Sold</th><th class="num">Cost</th><th>Document</th>
                    <?php if (can('stock.adjust')): ?><th></th><?php endif; ?>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($units as $unit): ?>
                    <?php [$badge, $label] = status_badge((string) $unit['status']); ?>
                    <tr>
                        <td class="mono strong"><?= e($unit['imei1']) ?></td>
                        <td>
                            <a href="<?= base_url() ?>/products/<?= (int) $unit['product_id'] ?>"><?= e($unit['product_name']) ?></a>
                            <div class="meta mono"><?= e($unit['sku']) ?></div>
                        </td>
                        <td><span class="badge <?= $badge ?>"><?= e($label) ?></span></td>
                        <td class="nowrap"><?= short_date($unit['received_at']) ?></td>
                        <td class="nowrap"><?= $unit['sold_at'] ? short_date($unit['sold_at']) : '—' ?></td>
                        <td class="num"><?= money($unit['cost_price']) ?></td>
                        <td>
                            <?php if (!empty($unit['invoice_no'])): ?>
                                <a class="mono" href="<?= base_url() ?>/sales/<?= (int) $unit['sale_id'] ?>"><?= e($unit['invoice_no']) ?></a>
                            <?php elseif (!empty($unit['bill_no'])): ?>
                                <span class="mono muted"><?= e($unit['bill_no']) ?></span>
                            <?php else: ?>
                                <span class="muted">—</span>
                            <?php endif; ?>
                        </td>
                        <?php if (can('stock.adjust')): ?>
                            <td class="right">
                                <?php if ($unit['status'] !== 'sold'): ?>
                                    <form method="post" action="<?= base_url() ?>/stock/units/<?= (int) $unit['id'] ?>/status" class="nowrap">
                                        <?= csrf_field() ?>
                                        <select class="select select-sm" name="status" onchange="this.form.submit()"
                                                aria-label="Change state for IMEI <?= e($unit['imei1']) ?>">
                                            <option value="">Change…</option>
                                            <option value="in_stock">Available</option>
                                            <option value="damaged">Damaged</option>
                                            <option value="reserved">Reserved</option>
                                            <option value="returned">Returned</option>
                                        </select>
                                    </form>
                                <?php endif; ?>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?= render_partial('pagination', [
            'page' => $page, 'pages' => $pages, 'total' => $total,
            'basePath' => '/stock/units', 'query' => $query,
        ]) ?>
    <?php endif; ?>
</div>
