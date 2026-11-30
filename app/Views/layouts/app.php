<?php
/**
 * Main application shell: sidebar navigation, top bar, flash messages.
 *
 * @var string $content
 * @var array<string, mixed>|null $user
 * @var string $title
 * @var string $currentPath
 * @var list<array{type:string,message:string}> $flashes
 */

use MobiStock\Core\Settings;

$storeName = Settings::storeName();
$navGroups = [
    'Sell' => [
        ['/dashboard', 'Dashboard', 'dashboard.view', 'M3 12l9-9 9 9M5 10v10h14V10'],
        ['/pos',       'Point of sale', 'pos.view', 'M3 3h18v13H3zM8 21h8M12 16v5'],
        ['/sales',     'Sales', 'sales.view', 'M4 4h16v16H4zM8 9h8M8 13h8M8 17h5'],
        ['/customers', 'Customers', 'customers.view', 'M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2M9 7a4 4 0 100 8 4 4 0 000-8M22 21v-2a4 4 0 00-3-3.87'],
    ],
    'Buy' => [
        ['/purchases', 'Purchases', 'purchases.view', 'M6 2l1.5 4h9L18 2M3 6h18l-2 12H5z'],
        ['/suppliers', 'Suppliers', 'suppliers.view', 'M3 21V8l9-5 9 5v13M9 21v-6h6v6'],
        ['/expenses',  'Expenses', 'expenses.view', 'M12 1v22M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6'],
    ],
    'Stock' => [
        ['/products', 'Products', 'products.view', 'M20 7l-8-4-8 4 8 4 8-4zM4 7v10l8 4 8-4V7'],
        ['/stock',    'Stock', 'stock.view', 'M3 3h18v5H3zM5 8v13h14V8M9 12h6'],
    ],
    'Money' => [
        ['/payments', 'Payments', 'payments.view', 'M2 7h20v10H2zM2 11h20'],
        ['/reports',  'Reports', 'reports.view', 'M3 3v18h18M8 17V9M13 17V5M18 17v-6'],
    ],
    'Admin' => [
        ['/users',    'Staff', 'users.view', 'M12 12a4 4 0 100-8 4 4 0 000 8zM4 21v-1a6 6 0 016-6h4a6 6 0 016 6v1'],
        ['/masters',  'Masters', 'masters.manage', 'M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z'],
        ['/settings', 'Settings', 'settings.manage', 'M12 15a3 3 0 100-6 3 3 0 000 6zM19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 11-2.83 2.83l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 11-4 0v-.09A1.65 1.65 0 008 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 11-2.83-2.83l.06-.06a1.65 1.65 0 00.33-1.82 1.65 1.65 0 00-1.51-1H2a2 2 0 110-4h.09A1.65 1.65 0 004.6 8a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 112.83-2.83l.06.06A1.65 1.65 0 009 4.6 1.65 1.65 0 0010 3.09V3a2 2 0 114 0v.09A1.65 1.65 0 0016 4.6a1.65 1.65 0 001.82-.33l.06-.06a2 2 0 112.83 2.83l-.06.06A1.65 1.65 0 0019.4 9v.09a1.65 1.65 0 001.51 1H21a2 2 0 110 4h-.09a1.65 1.65 0 00-1.51 1z'],
        ['/activity', 'Activity log', 'activity.view', 'M12 8v4l3 3M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
    ],
];

$pageTitle = $title ?? $storeName;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= e($csrf ?? '') ?>">
    <title><?= e($pageTitle) ?> · <?= e($storeName) ?></title>
    <link rel="stylesheet" href="<?= base_url() ?>/assets/css/app.css">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='22' fill='%232f6bff'/><text y='68' x='50' font-size='54' font-family='sans-serif' font-weight='bold' fill='white' text-anchor='middle'>M</text></svg>">
    <script>window.MOBISTOCK_BASE = <?= json_encode(base_url()) ?>;</script>
</head>
<body>
<div class="shell">
    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <span class="brand-mark">M</span>
            <div>
                <div class="brand-name"><?= e($storeName) ?></div>
                <div class="brand-sub">Stock &amp; billing</div>
            </div>
        </div>

        <nav class="nav">
            <?php foreach ($navGroups as $label => $links): ?>
                <?php
                $visible = array_values(array_filter(
                    $links,
                    static fn (array $l): bool => can($l[2])
                ));
                if ($visible === []) {
                    continue;
                }
                ?>
                <div class="nav-group">
                    <div class="nav-label"><?= e($label) ?></div>
                    <?php foreach ($visible as [$href, $text, $cap, $icon]): ?>
                        <a class="nav-link <?= active_if($currentPath === $href || ($href !== '/dashboard' && str_starts_with($currentPath, $href))) ?>"
                           href="<?= e(base_url() . $href) ?>">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                 stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="<?= e($icon) ?>"></path>
                            </svg>
                            <?= e($text) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </nav>

        <div class="sidebar-foot">
            <div class="who">
                <span class="avatar"><?= e(initials((string) ($user['name'] ?? '?'))) ?></span>
                <div style="min-width:0">
                    <div class="who-name"><?= e($user['name'] ?? 'Guest') ?></div>
                    <div class="who-role"><?= e($user['role'] ?? '') ?></div>
                </div>
                <form method="post" action="<?= base_url() ?>/logout" style="margin-left:auto">
                    <?= csrf_field() ?>
                    <button class="btn btn-ghost btn-sm" type="submit" title="Sign out" aria-label="Sign out"
                            style="color:var(--ink-500)">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"></path>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <div class="main">
        <header class="topbar">
            <button class="nav-toggle" type="button" onclick="document.body.classList.toggle('nav-open')"
                    aria-label="Toggle navigation">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round"><path d="M3 6h18M3 12h18M3 18h18"></path></svg>
            </button>
            <div>
                <h1><?= e($pageTitle) ?></h1>
            </div>
            <div class="topbar-actions">
                <?php if (can('sales.create')): ?>
                    <a class="btn btn-primary" href="<?= base_url() ?>/pos">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 5v14M5 12h14"></path>
                        </svg>
                        New sale
                    </a>
                <?php endif; ?>
            </div>
        </header>

        <main class="content">
            <?php $flashes = $flashes ?? []; ?>
            <?php if ($flashes !== []): ?>
                <div class="toast-stack" id="toasts">
                    <?php foreach ($flashes as $flash): ?>
                        <div class="toast <?= e($flash['type']) ?>" role="status">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                                 stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <?php if ($flash['type'] === 'error'): ?>
                                    <circle cx="12" cy="12" r="9"></circle><path d="M12 8v5M12 16h.01"></path>
                                <?php elseif ($flash['type'] === 'warning'): ?>
                                    <path d="M12 3l9 17H3z"></path><path d="M12 9v5M12 17h.01"></path>
                                <?php else: ?>
                                    <circle cx="12" cy="12" r="9"></circle><path d="M8 12.5l3 3 5-6"></path>
                                <?php endif; ?>
                            </svg>
                            <span><?= e($flash['message']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?= $content ?>
        </main>
    </div>
</div>

<script src="<?= base_url() ?>/assets/js/app.js" defer></script>
</body>
</html>
