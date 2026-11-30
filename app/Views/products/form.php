<?php
/**
 * Create / edit a product. $product is null when creating.
 *
 * @var array<string,mixed>|null $product
 * @var list<array<string,mixed>> $brands
 * @var list<array<string,mixed>> $categories
 */
$editing = $product !== null;
$action = $editing ? '/products/' . (int) $product['id'] : '/products';
$text = static fn (string $key, mixed $fallback = ''): string => (string) old($key, $product[$key] ?? $fallback);
?>
<div class="page-head">
    <div>
        <div class="crumb"><a href="<?= base_url() ?>/products">Products</a> / <?= $editing ? 'Edit' : 'New' ?></div>
        <h2><?= $editing ? e($product['name']) : 'New product' ?></h2>
        <p>Handsets are tracked unit by unit with IMEIs; accessories are tracked by quantity.</p>
    </div>
</div>

<form class="card" method="post" action="<?= e(base_url() . $action) ?>">
    <?= csrf_field() ?>
    <div class="card-body">
        <div class="form-grid">
            <div class="field">
                <label for="name">Product name <span class="req">*</span></label>
                <input class="input" id="name" name="name" value="<?= e($text('name')) ?>" required maxlength="160"
                       placeholder="Samsung Galaxy S24 Ultra 256 GB">
                <?= errors_for('name') ?>
            </div>
            <div class="field">
                <label for="sku">SKU <span class="req">*</span></label>
                <input class="input mono" id="sku" name="sku" value="<?= e($text('sku')) ?>" required maxlength="40"
                       placeholder="SAM-S24U-256">
                <?= errors_for('sku') ?>
            </div>
            <div class="field">
                <label for="brand_id">Brand</label>
                <select class="select" id="brand_id" name="brand_id">
                    <option value="">No brand</option>
                    <?php foreach ($brands as $brand): ?>
                        <option value="<?= (int) $brand['id'] ?>"
                            <?= (string) old('brand_id', $product['brand_id'] ?? '') === (string) $brand['id'] ? 'selected' : '' ?>>
                            <?= e($brand['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="category_id">Category</label>
                <select class="select" id="category_id" name="category_id">
                    <option value="">Uncategorised</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= (int) $category['id'] ?>"
                            <?= (string) old('category_id', $product['category_id'] ?? '') === (string) $category['id'] ? 'selected' : '' ?>>
                            <?= e($category['name']) ?> (<?= e($category['kind']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="tracking">Stock tracking <span class="req">*</span></label>
                <?php $tracking = (string) old('tracking', $product['tracking'] ?? 'quantity'); ?>
                <select class="select" id="tracking" name="tracking" required>
                    <option value="imei" <?= $tracking === 'imei' ? 'selected' : '' ?>>IMEI — one record per handset</option>
                    <option value="quantity" <?= $tracking === 'quantity' ? 'selected' : '' ?>>Quantity — accessories</option>
                </select>
                <?= errors_for('tracking') ?>
                <div class="hint">Changing a phone to quantity needs all its units sold first.</div>
            </div>
            <div class="field">
                <label for="hsn_code">HSN code</label>
                <input class="input mono" id="hsn_code" name="hsn_code" value="<?= e($text('hsn_code')) ?>" maxlength="12"
                       placeholder="8517">
            </div>
            <div class="field">
                <label for="cost_price">Cost price (₹) <span class="req">*</span></label>
                <input class="input" id="cost_price" name="cost_price" type="number" step="0.01" min="0"
                       value="<?= e($text('cost_price', '0')) ?>" required>
                <?= errors_for('cost_price') ?>
            </div>
            <div class="field">
                <label for="sale_price">Sale price (₹) <span class="req">*</span></label>
                <input class="input" id="sale_price" name="sale_price" type="number" step="0.01" min="0"
                       value="<?= e($text('sale_price', '0')) ?>" required>
                <?= errors_for('sale_price') ?>
            </div>
            <div class="field">
                <label for="gst_rate">GST rate (%)</label>
                <select class="select" id="gst_rate" name="gst_rate">
                    <?php foreach ([0, 5, 12, 18, 28] as $rate): ?>
                        <option value="<?= $rate ?>" <?= (string) old('gst_rate', $product['gst_rate'] ?? 18) === (string) $rate ? 'selected' : '' ?>>
                            <?= $rate ?>%
                        </option>
                    <?php endforeach; ?>
                </select>
                <div class="hint">Prices are GST-inclusive, as customers see them.</div>
            </div>
            <div class="field">
                <label for="low_stock_at">Low stock alert at</label>
                <input class="input" id="low_stock_at" name="low_stock_at" type="number" min="0" step="1"
                       value="<?= e($text('low_stock_at', '3')) ?>">
            </div>
        </div>
    </div>
    <div class="card-foot">
        <a class="btn btn-ghost" href="<?= $editing ? '/products/' . (int) $product['id'] : '/products' ?>">Cancel</a>
        <div class="spacer"></div>
        <button class="btn btn-primary" type="submit"><?= $editing ? 'Save changes' : 'Add product' ?></button>
    </div>
</form>
