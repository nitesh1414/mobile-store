<?php
/**
 * Point of sale — search on the left, cart and payment on the right.
 *
 * @var list<array<string,mixed>> $customers
 * @var list<array<string,mixed>> $finance
 * @var array<string,mixed> $today
 * @var string $nextInvoice
 */

use MobiStock\Core\Config;
?>
<div class="page-head">
    <div>
        <h2>Point of sale</h2>
        <p>Search a product, build the bill, take payment. Stock and IMEI are checked when you save.</p>
    </div>
    <div class="spacer"></div>
    <span class="chip"><?= number_format((int) $today['invoices']) ?> invoices today · <?= money($today['revenue']) ?></span>
</div>

<div class="pos-grid" data-pos>
    <!-- ------------------------------------------------------------ search -->
    <div class="card">
        <div class="pos-search">
            <div class="search">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <circle cx="11" cy="11" r="7"></circle><path d="M20 20l-3.5-3.5"></path>
                </svg>
                <input class="input" type="search" data-pos-search autocomplete="off" autofocus
                       placeholder="Search by name, SKU or brand — e.g. iPhone, APL-15, Samsung">
            </div>
        </div>
        <div class="product-results" data-pos-results>
            <div class="cart-empty">Start typing to search products…</div>
        </div>
    </div>

    <!-- -------------------------------------------------------------- cart -->
    <form class="card cart" method="post" action="<?= base_url() ?>/pos/checkout" data-checkout-form>
        <?= csrf_field() ?>
        <input type="hidden" name="items_json" value="[]" data-cart-json>

        <div class="card-head">
            <h3>Current bill</h3>
            <span class="spacer"></span>
            <span class="chip" data-cart-count>0 items</span>
        </div>

        <div data-cart-lines></div>
        <div class="cart-empty" data-cart-empty>No items yet. Search on the left to add the first product.</div>

        <div class="totals">
            <div class="total-row"><span>Subtotal</span><span class="num" data-total-subtotal><?= money(0) ?></span></div>
            <div class="total-row"><span>Discount</span><span class="num" data-total-discount><?= money(0) ?></span></div>
            <div class="total-row"><span>GST included</span><span class="num" data-total-gst><?= money(0) ?></span></div>
            <div class="total-row grand"><span>Total payable</span><span class="num" data-total-grand><?= money(0) ?></span></div>
        </div>

        <div class="card-body" style="display:flex;flex-direction:column;gap:12px">
            <div class="field">
                <label for="customer_id">Customer</label>
                <select class="select" id="customer_id" name="customer_id" data-customer-select>
                    <option value="">Walk-in customer</option>
                    <?php foreach ($customers as $customer): ?>
                        <option value="<?= (int) $customer['id'] ?>">
                            <?= e($customer['name']) ?> · <?= e($customer['phone']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="field">
                <label>Payment</label>
                <div class="pay-modes">
                    <?php foreach (['cash' => 'Cash', 'upi' => 'UPI', 'card' => 'Card', 'credit' => 'Credit', 'emi' => 'EMI'] as $mode => $label): ?>
                        <button type="button" class="pay-mode <?= $mode === 'cash' ? 'is-active' : '' ?>"
                                data-mode="<?= e($mode) ?>"><?= e($label) ?></button>
                    <?php endforeach; ?>
                </div>
                <input type="hidden" name="payment_mode" value="cash" id="payment_mode">
            </div>

            <div class="field">
                <label for="bill_discount">Bill discount</label>
                <input class="input" type="number" step="0.01" min="0" id="bill_discount" name="bill_discount"
                       value="0" data-bill-discount>
            </div>

            <div class="field">
                <label for="paid_amount">Amount received</label>
                <input class="input" type="number" step="0.01" min="0" id="paid_amount" name="paid_amount"
                       data-paid value="0">
                <span class="hint">Change due: <strong data-change><?= money(0) ?></strong></span>
            </div>

            <div data-emi-panel style="display:none;flex-direction:column;gap:12px">
                <div class="field">
                    <label for="finance_company_id">Finance company</label>
                    <select class="select" id="finance_company_id" name="finance_company_id">
                        <option value="">Choose a partner</option>
                        <?php foreach ($finance as $company): ?>
                            <option value="<?= (int) $company['id'] ?>">
                                <?= e($company['name']) ?> · <?= e($company['interest']) ?>% p.a. · up to <?= (int) $company['tenure_max'] ?> months
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-grid" style="grid-template-columns:repeat(2,minmax(0,1fr))">
                    <div class="field">
                        <label for="emi_months">Tenure (months)</label>
                        <input class="input" type="number" min="1" max="36" id="emi_months" name="emi_months" value="12">
                    </div>
                    <div class="field">
                        <label for="emi_amount">Monthly EMI</label>
                        <input class="input" type="number" step="0.01" min="0" id="emi_amount" name="emi_amount" value="0">
                    </div>
                </div>
            </div>

            <div class="field">
                <label for="notes">Note (optional)</label>
                <input class="input" type="text" id="notes" name="notes" maxlength="255"
                       placeholder="e.g. screen protector fitted">
            </div>
        </div>

        <div class="card-foot" style="display:flex;gap:8px">
            <button class="btn btn-primary btn-lg" type="submit" data-checkout style="flex:1">
                Save invoice &amp; print
            </button>
        </div>
        <div class="card-foot muted" style="font-size:11.5px;border-top:0;background:transparent">
            Next invoice number: <span class="mono"><?= e($nextInvoice) ?></span>
        </div>
    </form>
</div>

<script>
// Payment-mode selection is small enough to keep inline and dependency-free.
document.addEventListener('click', function (event) {
    var btn = event.target.closest('.pay-mode');
    if (!btn) return;
    document.querySelectorAll('.pay-mode').forEach(function (b) { b.classList.remove('is-active'); });
    btn.classList.add('is-active');
    var field = document.getElementById('payment_mode');
    if (field) field.value = btn.getAttribute('data-mode');
});
</script>
