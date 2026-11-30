<?php
/**
 * Pagination control. Expects $page, $pages, $total, and a base path plus
 * current query string for link building.
 *
 * @var int $page
 * @var int $pages
 * @var int $total
 * @var string $basePath
 * @var array<string,mixed> $query
 */
$query = $query ?? [];
$link = static function (int $p) use ($basePath, $query): string {
    $q = $query;
    $q['page'] = $p;
    return base_url() . $basePath . '?' . http_build_query(array_filter(
        $q,
        static fn ($v) => $v !== null && $v !== ''
    ));
};
$window = [];
for ($p = max(1, $page - 2); $p <= min($pages, $page + 2); $p++) {
    $window[] = $p;
}
?>
<?php if ($pages > 1): ?>
    <div class="pagination">
        <span class="meta">Page <?= (int) $page ?> of <?= (int) $pages ?> · <?= number_format($total) ?> record<?= $total === 1 ? '' : 's' ?></span>
        <a class="page-link <?= $page <= 1 ? 'is-disabled' : '' ?>" href="<?= e($link(max(1, $page - 1))) ?>" aria-label="Previous">&larr;</a>
        <?php if ($window[0] > 1): ?>
            <a class="page-link" href="<?= e($link(1)) ?>">1</a>
            <?php if ($window[0] > 2): ?><span class="muted">…</span><?php endif; ?>
        <?php endif; ?>
        <?php foreach ($window as $p): ?>
            <a class="page-link <?= $p === $page ? 'is-active' : '' ?>" href="<?= e($link($p)) ?>"><?= $p ?></a>
        <?php endforeach; ?>
        <?php if (end($window) < $pages): ?>
            <?php if (end($window) < $pages - 1): ?><span class="muted">…</span><?php endif; ?>
            <a class="page-link" href="<?= e($link($pages)) ?>"><?= $pages ?></a>
        <?php endif; ?>
        <a class="page-link <?= $page >= $pages ? 'is-disabled' : '' ?>" href="<?= e($link(min($pages, $page + 1))) ?>" aria-label="Next">&rarr;</a>
    </div>
<?php endif; ?>
