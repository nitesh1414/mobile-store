<?php
/**
 * Sign-in screen.
 *
 * @var string $store
 * @var array<string,string> $errors
 * @var string $email
 * @var list<array{type:string,message:string}> $flashes
 * @var list<array{email:string,password:string,role:string}> $demoUsers
 */
?>
<div class="auth-shell">
    <div class="auth-panel">
        <form class="auth-form" method="post" action="<?= base_url() ?>/login" autocomplete="on">
            <?= csrf_field() ?>
            <div class="brand" style="padding:0 0 26px;color:var(--ink-900)">
                <span class="brand-mark">M</span>
                <div>
                    <div class="brand-name" style="color:var(--ink-900)"><?= e($store) ?></div>
                    <div class="brand-sub" style="color:var(--ink-500)">Stock &amp; billing</div>
                </div>
            </div>

            <h1>Sign in</h1>
            <p class="sub">Use your staff account to open the counter.</p>

            <?php foreach ($flashes as $flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                         stroke-linejoin="round" aria-hidden="true" style="width:16px;height:16px;flex:none">
                        <circle cx="12" cy="12" r="9"></circle><path d="M12 8v5M12 16h.01"></path>
                    </svg>
                    <span><?= e($flash['message']) ?></span>
                </div>
            <?php endforeach; ?>

            <div class="field">
                <label for="email">Email address</label>
                <input class="input <?= isset($errors['email']) ? 'is-invalid' : '' ?>" type="email" id="email"
                       name="email" value="<?= e($email) ?>" required autofocus autocomplete="username"
                       placeholder="you@mobistock.local">
                <?php if (isset($errors['email'])): ?>
                    <p class="field-error"><?= e($errors['email']) ?></p>
                <?php endif; ?>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input class="input <?= isset($errors['password']) ? 'is-invalid' : '' ?>" type="password"
                       id="password" name="password" required autocomplete="current-password"
                       placeholder="••••••••">
                <?php if (isset($errors['password'])): ?>
                    <p class="field-error"><?= e($errors['password']) ?></p>
                <?php endif; ?>
            </div>

            <button class="btn btn-primary btn-lg btn-block mt-2" type="submit">Sign in</button>

            <?php if ($demoUsers !== []): ?>
                <div class="card mt-3" style="box-shadow:none;background:var(--ink-050)">
                    <div class="card-body" style="padding:14px 16px">
                        <div style="font-size:12px;font-weight:700;letter-spacing:.04em;text-transform:uppercase;color:var(--ink-500);margin-bottom:8px">
                            Demo accounts
                        </div>
                        <?php foreach ($demoUsers as $u): ?>
                            <div class="flex-between" style="padding:4px 0;font-size:12.5px">
                                <span class="mono"><?= e($u['email']) ?></span>
                                <span class="flex" style="gap:6px">
                                    <span class="chip"><?= e($u['password']) ?></span>
                                    <span class="badge badge-muted"><?= e($u['role']) ?></span>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </form>
    </div>

    <aside class="auth-aside">
        <div>
            <div class="brand" style="padding:0">
                <span class="brand-mark">M</span>
                <div>
                    <div class="brand-name"><?= e($store) ?></div>
                    <div class="brand-sub">Stock &amp; billing</div>
                </div>
            </div>
            <h2 style="margin-top:44px">Every handset, every IMEI, every rupee — accounted for.</h2>
            <p>Billing, IMEI-level stock, purchases, EMI, GST and reports in one place.</p>

            <div class="auth-points">
                <div class="auth-point">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"></path></svg>
                    <span><strong>IMEI-level tracking</strong> from purchase to resale, with automatic status changes.</span>
                </div>
                <div class="auth-point">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"></path></svg>
                    <span><strong>Counter billing</strong> in seconds, with GST split and EMI finance partners.</span>
                </div>
                <div class="auth-point">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"></path></svg>
                    <span><strong>Live margins</strong> from derived stock and balance views, not hand-kept ledgers.</span>
                </div>
            </div>
        </div>

        <div class="demo-users">
            <strong>Roles in this build</strong>
            Admin · Manager · Cashier · Technician — each limited to what the job needs.
        </div>
    </aside>
</div>
