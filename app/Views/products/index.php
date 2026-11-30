<?php
/**
 * Catalogue list.
 *
 * @var array<string,mixed> $filters
 * @var list<array<string,mixed>> $products
 * @var list<array<string,mixed>> $brands
 * @var list<array<string,mixed>> $categories
 * @var int $page
 * @var int $pages
 * @var int $total
 * @var array<string,mixed> $summary
 */
$query = array_filter($filters, static fn ($v) => $v !== '' && $v !== 0 && $v !== '0');
?>
<div class="page-head">
    <div>
        <h2>Products</h2>
        <p><?= number_format((int) $summary['active']) ?> active · <?= number_format((int) $summary['low']) ?> at or below
           reorder level · <?= money($summary['value']) ?> at cost</p>
    </div>
    <div class="spacer"></div>
    <?php if (can('products.manage')): ?>
        <a class="btn btn-primary" href="<?= base_url() ?>/products/create">New product</a>
    <?php endif; ?>
</div>

<div class="card">
    <form class="toolbar" method="get" action="<?= base_url() ?>/products">
        <div class="search" style="flex:1;min-width:190px">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <circle cx="11" cy="11" r="7"></circle><path d="M20 20l-3.5-3.5"></path>
            </svg>
            <input class="input" type="search" name="q" value="<?= e($filters['q']) ?>"
                   placeholder="Name, SKU or HSN">
        </div>
        <div class="field" style="min-width:140px">
            <select class="select" name="brand">
                <option value="">All brands</option>
                <?php foreach ($brands as $brand): ?>
                    <option value="<?= (int) $brand['id'] ?>" <?= (int) $filters['brand'] === (int) $brand['id'] ? 'selected' : '' ?>>
                        <?= e($brand['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field" style="min-width:150px">
            <select class="select" name="category">
                <option value="">All categories</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= (int) $category['id'] ?>" <?= (int) $filters['category'] === (int) $category['id'] ? 'selected' : '' ?>>
                        <?= e($category['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field" style="min-width:150px">
            <select class="select" name="stock">
                <option value="">Any stock level</option>
                <option value="low" <?= $filters['stock'] === 'low' ? 'selected' : '' ?>>Low stock</option>
                <option value="out" <?= $filters['stock'] === 'out' ? 'selected' : '' ?>>Out of stock</option>
                <option value="in"  <?= $filters['stock'] === 'in' ? 'selected' : '' ?>>In stock</option>
            </select>
        </div>
        <div class="field" style="min-width:140px">
            <select class="select" name="tracking">
                <option value="">Any tracking</option>
                <option value="imei" <?= $filters['tracking'] === 'imei' ? 'selected' : '' ?>>IMEI handset</option>
                <option value="quantity" <?= $filters['tracking'] === 'quantity' ? 'selected' : '' ?>>Quantity</option>
            </select>
        </div>
        <label class="checkbox">
            <input type="checkbox" name="archived" value="1" <?= $filters['archived'] === '1' ? 'checked' : '' ?>>
            <span>Include archived</span>
        </label>
        <button class="btn" type="submit">Filter</button>
        <a class="btn btn-ghost" href="<?= base_url() ?>/products">Reset</a>
    </form>

    <?php if ($products === []): ?>
        <?= render_partial('empty', [
            'heading'    => 'No products match those filters',
            'message'    => 'Try a different search, or add a product to the catalogue.',
            'action'     => can('products.manage') ? 'Add a product' : null,
            'actionHref' => '/products/create',
        ]) ?>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data">
                <thead>
                <tr>
                    <th>Product</th>
                    <th>Brand</th>
                    <th>Tracking</th>
                    <th class="num">Cost</th>
                    <th class="num">Price</th>
                    <th class="num">GST</th>
                    <th class="num">In stock</th>
                    <th class="num">Value</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($products as $product): ?>
                    <?php
                    $stock = (int) $product['stock'];
                    $low = $stock <= (int) $product['low_stock_at'];
                    [$pill, $label] = $product['tracking'] === 'imei' ? ['badge-info', 'IMEI'] : ['badge-muted', 'Qty'];
                    ?>
                    <tr>
                        <td>
                            <a class="strong" href="<?= base_url() ?>/products/<?= (int) $product['id'] ?>"><?= e($product['name']) ?></a>
                            <div class="meta mono"><?= e($product['sku']) ?><?= (int) $product['is_active'] === 0 ? ' · archived' : '' ?></div>
                        </td>
                        <td><?= e($product['brand_name'] ?? '—') ?></td>
                        <td><span class="badge <?= $pill ?>"><?= $label ?></span></td>
                        <td class="num"><?= money($product['cost_price']) ?></td>
                        <td class="num strong"><?= money($product['sale_price']) ?></td>
                        <td class="num"><?= $product['gst_rate'] > 0 ? rtrim(rtrim(number_format((float) $product['gst_rate'], 2), '0'), '.') . '%' : '—' ?></td>
                        <td class="num">
                            <?php if ($stock === 0): ?>
                                <span class="badge badge-danger">Out</span>
                            <?php elseif ($low): ?>
                                <span class="badge badge-warning"><?= (int) $stock ?></span>
                            <?php else: ?>
                                <?= (int) $stock ?>
                            <?php endif; ?>
                        </td>
                        <td class="num"><?= money($product['stock_value']) ?></td>
                        <td class="right">
                            <?php if (can('products.manage')): ?>
                                <a class="btn btn-sm btn-ghost" href="<?= base_url() ?>/products/<?= (int) $product['id'] ?>/edit">Edit</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?= render_partial('pagination', [
            'page'     => $page,
            'pages'    => $pages,
            'total'    => $total,
            'basePath' => '/products',
            'query'    => $query,
        ]) ?>
    <?php endif; ?>
</div>
