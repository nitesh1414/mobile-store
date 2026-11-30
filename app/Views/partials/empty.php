<?php
/** @var string $heading */
/** @var string $message */
/** @var string|null $action */
/** @var string|null $actionHref */
?>
<div class="empty">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
         stroke-linejoin="round" aria-hidden="true">
        <path d="M20 7l-8-4-8 4 8 4 8-4zM4 7v10l8 4 8-4V7"></path>
    </svg>
    <h4><?= e($heading ?? 'Nothing here yet') ?></h4>
    <p><?= e($message ?? '') ?></p>
    <?php if (!empty($action) && !empty($actionHref)): ?>
        <div class="mt-2"><a class="btn btn-sm" href="<?= e(base_url() . $actionHref) ?>"><?= e($action) ?></a></div>
    <?php endif; ?>
</div>
