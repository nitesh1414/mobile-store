<?php
/**
 * Manual stock adjustment.
 *
 * @var list<array<string,mixed>> $products
 * @var int $preselect
 */
?>
<div class="page-head">
    <div>
        <div class="crumb"><a href="<?= base_url() ?>/stock">Stock</a> / Adjust</div>
        <h2>Adjust stock</h2>
        <p>For damage, physical counts and corrections. A reason is required and every adjustment is logged.</p>
    </div>
</div>

<form class="card" method="post" action="<?= base_url() ?>/stock/adjust" id="adjust-form">
    <?= csrf_field() ?>
    <div class="card-body">
        <div class="form-grid">
            <div class="field" style="grid-column:1/-1">
                <label for="product_id">Product <span class="req">*</span></label>
                <select class="select" id="product_id" name="product_id" required
                        onchange="var o=this.options[this.selectedIndex];document.getElementById('tracking-hint').textContent=o.dataset.tracking||'';">
                    <option value="">Choose a product</option>
                    <?php foreach ($products as $product): ?>
                        <option value="<?= (int) $product['id'] ?>"
                                data-tracking="<?= e($product['tracking']) ?>"
                                data-stock="<?= (int) $product['stock'] ?>"
                            <?= $preselect === (int) $product['id'] ? 'selected' : '' ?>>
                            <?= e($product['name']) ?> · <?= e($product['sku']) ?> · <?= (int) $product['stock'] ?> on hand
                        </option>
                    <?php endforeach; ?>
                </select>
                <?= errors_for('product_id') ?>
                <div class="hint" id="tracking-hint"></div>
            </div>

            <div class="field">
                <label for="qty_change">Quantity change</label>
                <input class="input" id="qty_change" name="qty_change" type="number" step="1" value="-1">
                <div class="hint">Use a negative number to remove stock (damage, loss), positive to add (found stock).</div>
                <?= errors_for('qty_change') ?>
                <?= errors_for('stock_unit_id') ?>
            </div>
            <div class="field">
                <label for="stock_unit_id">Handset IMEI (only for IMEI-tracked)</label>
                <input class="input mono" id="stock_unit_id" name="stock_unit_id" placeholder="Stock unit id"
                       value="<?= e(old('stock_unit_id')) ?>">
                <div class="hint">Leave blank for quantity-tracked accessories.</div>
            </div>
            <div class="field">
                <label for="reason">Reason <span class="req">*</span></label>
                <select class="select" id="reason" name="reason" required>
                    <option value="adjustment" <?= old('reason') === 'adjustment' ? 'selected' : '' ?>>Adjustment / count correction</option>
                    <option value="damage" <?= old('reason') === 'damage' ? 'selected' : '' ?>>Damage / write-off</option>
                    <option value="return" <?= old('reason') === 'return' ? 'selected' : '' ?>>Returned by customer</option>
                    <option value="correction" <?= old('reason') === 'correction' ? 'selected' : '' ?>>Data correction</option>
                </select>
                <?= errors_for('reason') ?>
            </div>
            <div class="field" style="grid-column:1/-1">
                <label for="note">Note</label>
                <input class="input" id="note" name="note" maxlength="200" value="<?= e(old('note')) ?>"
                       placeholder="Screen cracked during handling, disposed 30 Nov">
            </div>
        </div>
    </div>
    <div class="card-foot">
        <a class="btn btn-ghost" href="<?= base_url() ?>/stock">Cancel</a>
        <div class="spacer"></div>
        <button class="btn btn-primary" type="submit">Record adjustment</button>
    </div>
</form>
