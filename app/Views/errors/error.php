<?php
/**
 * Error page for 4xx/5xx responses.
 *
 * @var int $status
 * @var string $message
 */
$titles = [
    403 => 'Not allowed',
    404 => 'Page not found',
    405 => 'Method not allowed',
    419 => 'Session expired',
    500 => 'Something went wrong',
];
$heading = $titles[$status] ?? 'Request failed';
?>
<div style="min-height:70vh;display:grid;place-items:center;padding:40px 20px">
    <div style="max-width:460px;text-align:center">
        <div style="font-size:64px;font-weight:800;letter-spacing:-.04em;color:var(--ink-200);line-height:1">
            <?= (int) $status ?>
        </div>
        <h2 style="font-size:20px;font-weight:700;margin:10px 0 6px;letter-spacing:-.02em"><?= e($heading) ?></h2>
        <p class="muted" style="font-size:13.5px;margin-bottom:20px"><?= e($message) ?></p>
        <div class="flex" style="justify-content:center">
            <a class="btn" href="<?= base_url() ?>/dashboard">Go to dashboard</a>
            <a class="btn btn-ghost" href="javascript:history.back()">Go back</a>
        </div>
    </div>
</div>
