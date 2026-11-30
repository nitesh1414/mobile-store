<?php
/**
 * Receive a supplier bill. Handset lines collect one IMEI per unit.
 *
 * @var list<array<string,mixed>> $suppliers
 * @var list<array<string,mixed>> $products
 */
?>
<div class="page-head">
    <div>
        <div class="crumb"><a href="<?= base_url() ?>/purchases">Purchases</a> / Receive</div>
        <h2>Receive stock</h2>
        <p>Enter the supplier bill. Each handset line needs one IMEI per unit.</p>
    </div>
</div>

<form class="card" method="post" action="<?= base_url() ?>/purchases" id="purchase-form">
    <?= csrf_field() ?>
    <div class="card-body">
        <div class="form-grid">
            <div class="field">
                <label for="supplier_id">Supplier <span class="req">*</span></label>
                <select class="select" id="supplier_id" name="supplier_id" required>
                    <option value="">Choose a supplier</option>
                    <?php foreach ($suppliers as $supplier): ?>
                        <option value="<?= (int) $supplier['id'] ?>" <?= (string) old('supplier_id') === (string) $supplier['id'] ? 'selected' : '' ?>>
                            <?= e($supplier['name']) ?><?= $supplier['phone'] ? ' · ' . e($supplier['phone']) : '' ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?= errors_for('supplier_id') ?>
            </div>
            <div class="field">
                <label for="bill_no">Supplier bill number</label>
                <input class="input mono" id="bill_no" name="bill_no" value="<?= e(old('bill_no')) ?>"
                       placeholder="Leave blank to auto-number">
            </div>
            <div class="field">
                <label for="bill_date">Bill date</label>
                <input class="input" id="bill_date" name="bill_date" type="date"
                       value="<?= e(old('bill_date', date('Y-m-d'))) ?>">
            </div>
            <div class="field">
                <label for="paid_amount">Amount paid now (₹)</label>
                <input class="input" id="paid_amount" name="paid_amount" type="number" step="0.01" min="0"
                       value="<?= e(old('paid_amount', '0')) ?>">
                <div class="hint">Anything unpaid becomes a supplier payable.</div>
            </div>
        </div>

        <div class="card-head" style="padding-left:0;padding-right:0;margin-top:1.25rem">
            <h3>Items</h3>
            <div class="spacer"></div>
            <button class="btn btn-sm" type="button" id="add-line">Add line</button>
        </div>

        <div id="lines">
            <div class="purchase-line" data-line>
                <div class="form-grid">
                    <div class="field" style="grid-column:1/-1">
                        <label>Product</label>
                        <select class="select" name="product_id[]" required
                                onchange="purchasePickProduct(this)">
                            <option value="">Choose a product</option>
                            <?php foreach ($products as $product): ?>
                                <option value="<?= (int) $product['id'] ?>"
                                        data-tracking="<?= e($product['tracking']) ?>"
                                        data-cost="<?= e((string) $product['cost_price']) ?>"
                                        data-name="<?= e($product['name']) ?>">
                                    <?= e($product['name']) ?> · <?= e($product['sku']) ?>
                                    (<?= $product['tracking'] === 'imei' ? 'IMEI' : 'Qty' ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label>Quantity</label>
                        <input class="input" name="qty[]" type="number" min="1" step="1" value="1" required
                               oninput="purchaseSyncImei(this)">
                    </div>
                    <div class="field">
                        <label>Unit cost (₹)</label>
                        <input class="input" name="unit_cost[]" type="number" min="0" step="0.01" value="0" required>
                    </div>
                    <div class="field" style="grid-column:1/-1" data-imei-field>
                        <label>IMEIs <span class="req">*</span></label>
                        <textarea class="textarea" name="imeis[]" rows="2"
                                  placeholder="One IMEI per unit — separate with spaces, commas or new lines"></textarea>
                        <div class="hint" data-imei-hint>One 14–17 digit IMEI per unit.</div>
                    </div>
                </div>
                <div class="right"><button class="btn btn-sm btn-ghost" type="button" onclick="purchaseRemoveLine(this)">Remove</button></div>
            </div>
        </div>

        <div class="field">
            <label for="notes">Notes</label>
            <input class="input" id="notes" name="notes" maxlength="200" value="<?= e(old('notes')) ?>"
                   placeholder="Delivery reference, warranty terms">
        </div>
        <?= errors_for('items') ?>
    </div>
    <div class="card-foot">
        <a class="btn btn-ghost" href="<?= base_url() ?>/purchases">Cancel</a>
        <div class="spacer"></div>
        <button class="btn btn-primary" type="submit">Receive stock</button>
    </div>
</form>

<script>
/** Show the IMEI box only for handsets, and preview how many are expected. */
function purchasePickProduct(select) {
    var line = select.closest('[data-line]');
    var option = select.options[select.selectedIndex];
    var tracking = option.dataset.tracking || '';
    var imeiField = line.querySelector('[data-imei-field]');
    var cost = line.querySelector('input[name="unit_cost[]"]');
    imeiField.style.display = tracking === 'imei' ? '' : 'none';
    if (cost && tracking === 'imei' && Number(cost.value) === 0) {
        cost.value = option.dataset.cost || '0';
    }
    purchaseSyncImei(line.querySelector('input[name="qty[]"]'));
}

function purchaseSyncImei(input) {
    var line = input.closest('[data-line]');
    var hint = line.querySelector('[data-imei-hint]');
    var select = line.querySelector('select[name="product_id[]"]');
    var option = select.options[select.selectedIndex];
    if (!option || option.dataset.tracking !== 'imei') return;
    var qty = Math.max(1, parseInt(input.value, 10) || 1);
    hint.textContent = 'One IMEI per unit — ' + qty + ' expected.';
}

function purchaseRemoveLine(button) {
    var lines = document.querySelectorAll('[data-line]');
    if (lines.length === 1) {
        button.closest('[data-line]').querySelector('select').value = '';
        return;
    }
    button.closest('[data-line]').remove();
}

document.getElementById('add-line').addEventListener('click', function () {
    var lines = document.getElementById('lines');
    var template = lines.querySelector('[data-line]').cloneNode(true);
    template.querySelectorAll('input, select, textarea').forEach(function (el) {
        if (el.type === 'number' && el.name === 'qty[]') el.value = '1';
        else if (el.type === 'number') el.value = '0';
        else el.value = '';
    });
    template.querySelector('[data-imei-field]').style.display = 'none';
    lines.appendChild(template);
});
</script>
