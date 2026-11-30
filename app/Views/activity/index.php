<?php
/**
 * Audit trail.
 *
 * @var list<array<string,mixed>> $rows
 * @var string $q
 * @var int $userId
 * @var list<array<string,mixed>> $users
 * @var int $page
 * @var int $pages
 * @var int $total
 * @var list<array<string,mixed>> $actions
 */
$query = array_filter(['q' => $q, 'user' => $userId ?: '']);
$roles = ['admin' => 'Administrator', 'manager' => 'Manager', 'cashier' => 'Cashier', 'technician' => 'Technician'];
?>
<div class="page-head">
    <div>
        <h2>Activity log</h2>
        <p><?= number_format($total) ?> recorded actions · every stock and money change is attributable</p>
    </div>
</div>

<div class="split">
    <div class="card">
        <form class="toolbar" method="get" action="<?= base_url() ?>/activity">
            <div class="search" style="flex:1;min-width:200px">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <circle cx="11" cy="11" r="7"></circle><path d="M20 20l-3.5-3.5"></path>
                </svg>
                <input class="input" type="search" name="q" value="<?= e($q) ?>" placeholder="Action, person or summary">
            </div>
            <div class="field" style="min-width:160px">
                <select class="select" name="user">
                    <option value="">Everyone</option>
                    <?php foreach ($users as $staff): ?>
                        <option value="<?= (int) $staff['id'] ?>" <?= $userId === (int) $staff['id'] ? 'selected' : '' ?>>
                            <?= e($staff['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button class="btn" type="submit">Filter</button>
            <a class="btn btn-ghost" href="<?= base_url() ?>/activity">Reset</a>
        </form>

        <?php if ($rows === []): ?>
            <?= render_partial('empty', ['heading' => 'Nothing logged', 'message' => 'Actions appear here as staff use the system.']) ?>
        <?php else: ?>
            <div class="timeline">
                <?php foreach ($rows as $row): ?>
                    <div class="timeline-item">
                        <span class="timeline-dot"></span>
                        <div class="flex-between">
                            <div>
                                <strong><?= e($row['user_name'] ?? 'System') ?></strong>
                                <?php if (!empty($row['role'])): ?>
                                    <span class="badge badge-muted"><?= e($roles[$row['role']] ?? ucfirst((string) $row['role'])) ?></span>
                                <?php endif; ?>
                                <div><?= e($row['summary']) ?></div>
                                <div class="meta mono muted">
                                    <?= e($row['action']) ?>
                                    <?php if (!empty($row['entity'])): ?> · <?= e($row['entity']) ?><?= $row['entity_id'] ? ' #' . (int) $row['entity_id'] : '' ?><?php endif; ?>
                                    <?php if (!empty($row['ip'])): ?> · <?= e($row['ip']) ?><?php endif; ?>
                                </div>
                            </div>
                            <span class="muted nowrap"><?= date_time($row['created_at']) ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <?= render_partial('pagination', [
                'page' => $page, 'pages' => $pages, 'total' => $total,
                'basePath' => '/activity', 'query' => $query,
            ]) ?>
        <?php endif; ?>
    </div>

    <div class="card">
        <div class="card-head"><h3>Most frequent actions</h3></div>
        <div class="card-body">
            <?php if ($actions === []): ?>
                <p class="muted">No actions recorded yet.</p>
            <?php else: ?>
                <div class="stack">
                    <?php foreach ($actions as $row): ?>
                        <div class="flex-between">
                            <span class="mono" style="font-size:12.5px"><?= e($row['action']) ?></span>
                            <span class="badge badge-muted"><?= number_format((int) $row['c']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
