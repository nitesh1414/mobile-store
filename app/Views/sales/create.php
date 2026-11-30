<?php
/**
 * Keyboard-friendly bill form (alternative to the POS screen).
 *
 * @var list<array<string,mixed>> $products
 * @var list<array<string,mixed>> $customers
 */
?>
<div class="page-head">
    <div>
        <h2>New sale</h2>
        <p>Raise an invoice line by line. IMEI units are assigned automatically when you save.</p>
    </div>
    <div class="spacer"></div>
    <a class="btn btn-ghost" href="<?= base_url() ?>/pos">Use point of sale instead</a>
</div>

<form method="post" action="<?= base_url() ?>/sales" class="card">
    <?= csrf_field() ?>
    <div class="card-body">
        <div class="form-grid">
            <div class="field">
                <label for="customer_id">Customer</label>
                <select class="select" id="customer_id" name="customer_id">
                    <option value="">Walk-in customer</option>
                    <?php foreach ($customers as $customer): ?>
                        <option value="<?= (int) $customer['id'] ?>"><?= e($customer['name']) ?> · <?= e($customer['phone']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="sale_date">Sale date</label>
                <input class="input" type="date" id="sale_date" name="sale_date" value="<?= e(date('Y-m-d')) ?>">
            </div>
            <div class="field">
                <label for="payment_mode">Payment mode</label>
                <select class="select" id="payment_mode" name="payment_mode">
                    <?php foreach (['cash' => 'Cash', 'upi' => 'UPI', 'card' => 'Card', 'bank' => 'Bank', 'credit' => 'Credit'] as $value => $label): ?>
                        <option value="<?= e($value) ?>"><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </div>

    <div class="table-wrap">
        <table class="data">
            <thead>
            <tr>
                <th style="width:46%">Product</th>
                <th class="num">Qty</th>
                <th class="num">Unit price</th>
                <th class="num">Line discount</th>
            </tr>
            </thead>
            <tbody>
            <?php for ($row = 0; $row < 3; $row++): ?>
                <tr>
                    <td>
                        <select class="select" name="product_id[]">
                            <option value="">Choose a product…</option>
                            <?php foreach ($products as $product): ?>
                                <option value="<?= (int) $product['id'] ?>" <?= $row === 0 && $product === $products[0] ? 'selected' : '' ?>>
                                    <?= e($product['name']) ?> · <?= e($product['sku']) ?> · <?= (int) $product['stock'] ?> in stock
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                    <td><input class="input num" type="number" name="qty[]" value="1" min="1" style="width:80px;text-align:right"></td>
                    <td><input class="input num" type="number" name="unit_price[]" step="0.01" min="0" value="0" style="width:120px;text-align:right"></td>
                    <td><input class="input num" type="number" name="line_discount[]" step="0.01" min="0" value="0" style="width:120px;text-align:right"></td>
                </tr>
            <?php endfor; ?>
            </tbody>
        </table>
    </div>

    <div class="card-body" style="border-top:1px solid var(--ink-100)">
        <div class="form-grid">
            <div class="field">
                <label for="discount">Bill discount</label>
                <input class="input num" type="number" id="discount" name="discount" step="0.01" min="0" value="0">
            </div>
            <div class="field">
                <label for="paid_amount">Amount received</label>
                <input class="input num" type="number" id="paid_amount" name="paid_amount" step="0.01" min="0" value="0">
                <span class="hint">Leave as the full total for a paid invoice, or lower for credit.</span>
            </div>
            <div class="field">
                <label for="notes">Note</label>
                <input class="input" type="text" id="notes" name="notes" maxlength="255">
            </div>
        </div>
        <div class="flex mt-2">
            <button class="btn btn-primary" type="submit">Save invoice</button>
            <a class="btn btn-ghost" href="<?= base_url() ?>/sales">Cancel</a>
        </div>
    </div>
</form>
