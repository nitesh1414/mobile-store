<?php
/**
 * Bare layout for documents that are meant to be printed or saved as PDF.
 *
 * @var string $content
 * @var string $title
 */
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'MobiStock') ?></title>
    <link rel="stylesheet" href="<?= base_url() ?>/assets/css/app.css">
    <style>
        body { background: #f1f4f9; }
        .print-bar {
            max-width: 820px; margin: 18px auto 0; padding: 0 12px;
            display: flex; gap: 8px; justify-content: flex-end;
        }
        @media print { .print-bar { display: none !important; } body { background: #fff; } }
    </style>
    <script>window.MOBISTOCK_BASE = <?= json_encode(base_url()) ?>;</script>
</head>
<body>
<div class="print-bar no-print">
    <a class="btn btn-ghost" href="<?= base_url() ?>/sales">Back to sales</a>
    <button class="btn btn-primary" type="button" onclick="window.print()">Print / save PDF</button>
</div>
<?= $content ?>
<script src="<?= base_url() ?>/assets/js/app.js" defer></script>
</body>
</html>
