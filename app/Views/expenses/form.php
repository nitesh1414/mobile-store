<?php
/**
 * Record an expense.
 *
 * @var array<string,string> $categories
 * @var list<string> $methods
 */
?>
<div class="page-head">
    <div>
        <div class="crumb"><a href="<?= base_url() ?>/expenses">Expenses</a> / New</div>
        <h2>Record expense</h2>
        <p>Running costs reduce the month's profit in reports.</p>
    </div>
</div>

<form class="card" method="post" action="<?= base_url() ?>/expenses">
    <?= csrf_field() ?>
    <div class="card-body">
        <div class="form-grid">
            <div class="field" style="grid-column:1/-1">
                <label for="description">Description <span class="req">*</span></label>
                <input class="input" id="description" name="description" required maxlength="200"
                       value="<?= e(old('description')) ?>" placeholder="November shop rent">
                <?= errors_for('description') ?>
            </div>
            <div class="field">
                <label for="amount">Amount (₹) <span class="req">*</span></label>
                <input class="input" id="amount" name="amount" type="number" step="0.01" min="0.01" required
                       value="<?= e(old('amount')) ?>">
                <?= errors_for('amount') ?>
            </div>
            <div class="field">
                <label for="category">Category <span class="req">*</span></label>
                <select class="select" id="category" name="category" required>
                    <?php foreach ($categories as $value => $label): ?>
                        <option value="<?= e($value) ?>" <?= old('category') === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= errors_for('category') ?>
            </div>
            <div class="field">
                <label for="paid_at">Date paid</label>
                <input class="input" id="paid_at" name="paid_at" type="date" value="<?= e(old('paid_at', date('Y-m-d'))) ?>">
            </div>
            <div class="field">
                <label for="method">Method</label>
                <select class="select" id="method" name="method">
                    <?php foreach ($methods as $method): ?>
                        <option value="<?= e($method) ?>" <?= old('method') === $method ? 'selected' : '' ?>>
                            <?= e(ucfirst($method)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field" style="grid-column:1/-1">
                <label for="reference">Reference</label>
                <input class="input" id="reference" name="reference" maxlength="80" value="<?= e(old('reference')) ?>"
                       placeholder="Receipt number, UPI reference">
            </div>
        </div>
    </div>
    <div class="card-foot">
        <a class="btn btn-ghost" href="<?= base_url() ?>/expenses">Cancel</a>
        <div class="spacer"></div>
        <button class="btn btn-primary" type="submit">Save expense</button>
    </div>
</form>
