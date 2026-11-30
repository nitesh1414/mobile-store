<?php
/**
 * Create / edit a staff account.
 *
 * @var array<string,mixed>|null $staff
 * @var array<string,string> $roles
 */
$editing = $staff !== null;
$userUrl = url($editing ? '/users/' . (int) $staff['id'] : '/users');
$text = static fn (string $key, mixed $fallback = ''): string => (string) old($key, $staff[$key] ?? $fallback);
$roleLabels = ['admin' => 'Administrator', 'manager' => 'Manager', 'cashier' => 'Cashier', 'technician' => 'Technician'];
?>
<div class="page-head">
    <div>
        <div class="crumb"><a href="<?= base_url() ?>/users">Staff</a> / <?= $editing ? 'Edit' : 'New' ?></div>
        <h2><?= $editing ? e($staff['name']) : 'New staff account' ?></h2>
        <p><?= $editing ? 'Leave the password blank to keep the current one.' : 'They sign in with this email and password.' ?></p>
    </div>
</div>

<form class="card" method="post" action="<?= e($userUrl) ?>">
    <?= csrf_field() ?>
    <div class="card-body">
        <div class="form-grid">
            <div class="field">
                <label for="name">Full name <span class="req">*</span></label>
                <input class="input" id="name" name="name" required maxlength="120" value="<?= e($text('name')) ?>">
                <?= errors_for('name') ?>
            </div>
            <div class="field">
                <label for="email">Email <span class="req">*</span></label>
                <input class="input" id="email" name="email" type="email" required maxlength="160" value="<?= e($text('email')) ?>">
                <?= errors_for('email') ?>
            </div>
            <div class="field">
                <label for="phone">Phone</label>
                <input class="input mono" id="phone" name="phone" maxlength="20" value="<?= e($text('phone')) ?>">
            </div>
            <div class="field">
                <label for="role">Role <span class="req">*</span></label>
                <select class="select" id="role" name="role" required>
                    <?php foreach ($roles as $key => $description): ?>
                        <option value="<?= e($key) ?>" <?= (string) old('role', $staff['role'] ?? 'cashier') === $key ? 'selected' : '' ?>>
                            <?= e($roleLabels[$key] ?? ucfirst($key)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?= errors_for('role') ?>
                <div class="hint"><?= e($roles[old('role', $staff['role'] ?? 'cashier')] ?? '') ?></div>
            </div>
            <div class="field">
                <label for="password"><?= $editing ? 'New password' : 'Password' ?>
                    <?php if (!$editing): ?><span class="req">*</span><?php endif; ?></label>
                <input class="input" id="password" name="password" type="password" minlength="8"
                       autocomplete="new-password" <?= $editing ? '' : 'required' ?>
                       placeholder="<?= $editing ? 'Unchanged if left blank' : 'At least 8 characters' ?>">
                <?= errors_for('password') ?>
            </div>
            <?php if ($editing): ?>
                <div class="field">
                    <label class="checkbox">
                        <input type="checkbox" name="is_active" value="1" <?= (int) $staff['is_active'] === 1 ? 'checked' : '' ?>>
                        <span>Account is active</span>
                    </label>
                    <div class="hint">A disabled account cannot sign in, but keeps all its history.</div>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="card-foot">
        <a class="btn btn-ghost" href="<?= e(url('/users')) ?>">Cancel</a>
        <div class="spacer"></div>
        <button class="btn btn-primary" type="submit"><?= $editing ? 'Save changes' : 'Create account' ?></button>
    </div>
</form>
