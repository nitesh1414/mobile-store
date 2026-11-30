<?php
/**
 * Create / edit a customer.
 *
 * @var array<string,mixed>|null $customer
 */
$editing = $customer !== null;
$text = static fn (string $key, mixed $fallback = ''): string => (string) old($key, $customer[$key] ?? $fallback);
?>
<div class="page-head">
    <div>
        <div class="crumb"><a href="<?= base_url() ?>/customers">Customers</a> / <?= $editing ? 'Edit' : 'New' ?></div>
        <h2><?= $editing ? e($customer['name']) : 'New customer' ?></h2>
        <p>Phone is the key customers are found by at the till.</p>
    </div>
</div>

<form class="card" method="post" action="<?= $editing ? '/customers/' . (int) $customer['id'] : '/customers' ?>">
    <?= csrf_field() ?>
    <div class="card-body">
        <div class="form-grid">
            <div class="field">
                <label for="name">Name <span class="req">*</span></label>
                <input class="input" id="name" name="name" required maxlength="120" value="<?= e($text('name')) ?>">
                <?= errors_for('name') ?>
            </div>
            <div class="field">
                <label for="phone">Phone <span class="req">*</span></label>
                <input class="input mono" id="phone" name="phone" required maxlength="20"
                       value="<?= e($text('phone')) ?>" placeholder="+91 98765 43210">
                <?= errors_for('phone') ?>
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input class="input" id="email" name="email" type="email" maxlength="120" value="<?= e($text('email')) ?>">
                <?= errors_for('email') ?>
            </div>
            <div class="field">
                <label for="gstin">GSTIN (for business buyers)</label>
                <input class="input mono" id="gstin" name="gstin" maxlength="20" value="<?= e($text('gstin')) ?>">
            </div>
            <div class="field">
                <label for="city">City</label>
                <input class="input" id="city" name="city" maxlength="80" value="<?= e($text('city', 'Nagpur')) ?>">
            </div>
            <div class="field">
                <label for="credit_limit">Credit limit (₹)</label>
                <input class="input" id="credit_limit" name="credit_limit" type="number" step="0.01" min="0"
                       value="<?= e($text('credit_limit', '0')) ?>">
                <div class="hint">Zero means no credit — bills must be paid in full.</div>
            </div>
            <div class="field" style="grid-column:1/-1">
                <label for="address">Address</label>
                <input class="input" id="address" name="address" maxlength="200" value="<?= e($text('address')) ?>">
            </div>
            <?php if ($editing): ?>
                <div class="field">
                    <label class="checkbox">
                        <input type="checkbox" name="is_active" value="1" <?= (int) $customer['is_active'] === 1 ? 'checked' : '' ?>>
                        <span>Active</span>
                    </label>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="card-foot">
        <a class="btn btn-ghost" href="<?= $editing ? '/customers/' . (int) $customer['id'] : '/customers' ?>">Cancel</a>
        <div class="spacer"></div>
        <button class="btn btn-primary" type="submit"><?= $editing ? 'Save changes' : 'Add customer' ?></button>
    </div>
</form>
