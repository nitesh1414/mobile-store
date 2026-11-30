<?php
/** @var list<array{type:string,message:string}> $flashes */
foreach ($flashes ?? [] as $flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
             stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="9"></circle>
            <?php if ($flash['type'] === 'error'): ?>
                <path d="M12 8v5M12 16h.01"></path>
            <?php else: ?>
                <path d="M8 12.5l3 3 5-6"></path>
            <?php endif; ?>
        </svg>
        <span><?= e($flash['message']) ?></span>
    </div>
<?php endforeach; ?>
