<?php
/**
 * Chromeless layout for auth pages and error screens.
 *
 * @var string $content
 * @var string $title
 */
use MobiStock\Core\Config;
$storeName = (string) Config::get('STORE_NAME', 'MobiStock');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'MobiStock') ?></title>
    <link rel="stylesheet" href="/assets/css/app.css">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='22' fill='%232f6bff'/><text y='68' x='50' font-size='54' font-family='sans-serif' font-weight='bold' fill='white' text-anchor='middle'>M</text></svg>">
</head>
<body>
<?= $content ?>
<script src="/assets/js/app.js" defer></script>
</body>
</html>
