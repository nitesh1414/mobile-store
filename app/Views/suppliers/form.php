<?php
/**
 * Create / edit a supplier.
 *
 * @var array<string,mixed>|null $supplier
 */
$editing = $supplier !== null;
$text = static fn (string $key, mixed $fallback = ''): string => (string) old($key, $supplier[$key] ?? $fallback);
?>
<div class="page-head">
    <div>
        <div class="crumb"><a href="<?= base_url() ?>/suppliers">Suppliers</a> / <?= $editing ? 'Edit' : 'New' ?></div>
        <h2><?= $editing ? e($supplier['name']) : 'New supplier' ?></h2>
        <p>Distributors, wholesalers and service partners you buy from.</p>
    </div>
</div>

<form class="card" method="post" action="<?= $editing ? '/suppliers/' . (int) $supplier['id'] : '/suppliers' ?>">
    <?= csrf_field() ?>
    <div class="card-body">
        <div class="form-grid">
            <div class="field">
                <label for="name">Supplier name <span class="req">*</span></label>
                <input class="input" id="name" name="name" required maxlength="120" value="<?= e($text('name')) ?>">
                <?= errors_for('name') ?>
            </div>
            <div class="field">
                <label for="contact_name">Contact person</label>
                <input class="input" id="contact_name" name="contact_name" maxlength="120" value="<?= e($text('contact_name')) ?>">
            </div>
            <div class="field">
                <label for="phone">Phone <span class="req">*</span></label>
                <input class="input mono" id="phone" name="phone" required maxlength="20" value="<?= e($text('phone')) ?>">
                <?= errors_for('phone') ?>
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input class="input" id="email" name="email" type="email" maxlength="120" value="<?= e($text('email')) ?>">
                <?= errors_for('email') ?>
            </div>
            <div class="field">
                <label for="gstin">GSTIN</label>
                <input class="input mono" id="gstin" name="gstin" maxlength="20" value="<?= e($text('gstin')) ?>">
            </div>
            <div class="field">
                <label for="city">City</label>
                <input class="input" id="city" name="city" maxlength="80" value="<?= e($text('city', 'Nagpur')) ?>">
            </div>
            <div class="field" style="grid-column:1/-1">
                <label for="address">Address</label>
                <input class="input" id="address" name="address" maxlength="200" value="<?= e($text('address')) ?>">
            </div>
            <?php if ($editing): ?>
                <div class="field">
                    <label class="checkbox">
                        <input type="checkbox" name="is_active" value="1" <?= (int) $supplier['is_active'] === 1 ? 'checked' : '' ?>>
                        <span>Active</span>
                    </label>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="card-foot">
        <a class="btn btn-ghost" href="<?= $editing ? '/suppliers/' . (int) $supplier['id'] : '/suppliers' ?>">Cancel</a>
        <div class="spacer"></div>
        <button class="btn btn-primary" type="submit"><?= $editing ? 'Save changes' : 'Add supplier' ?></button>
    </div>
</form>
