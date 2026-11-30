<?php
/**
 * Staff list with roles and recent activity.
 *
 * @var list<array<string,mixed>> $users
 * @var list<array<string,mixed>> $activity
 * @var array<string,string> $roles
 */
$roleLabels = ['admin' => 'Administrator', 'manager' => 'Manager', 'cashier' => 'Cashier', 'technician' => 'Technician'];
$roleBadge = ['admin' => 'badge-brand', 'manager' => 'badge-info', 'cashier' => 'badge-success', 'technician' => 'badge-muted'];
?>
<div class="page-head">
    <div>
        <h2>Staff</h2>
        <p><?= count($users) ?> accounts · roles control what each person can open</p>
    </div>
    <div class="spacer"></div>
    <?php if (can('users.manage')): ?>
        <a class="btn btn-primary" href="<?= base_url() ?>/users/create">Add staff</a>
    <?php endif; ?>
</div>

<div class="split">
    <div class="card">
        <div class="card-head"><h3>Accounts</h3></div>
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th>Person</th><th>Role</th><th>Phone</th><th class="num">Sales</th>
                    <th>Last sign-in</th><th>Status</th>
                    <?php if (can('users.manage')): ?><th></th><?php endif; ?></tr></thead>
                <tbody>
                <?php foreach ($users as $staff): ?>
                    <tr>
                        <td>
                            <div class="who">
                                <div class="avatar"><?= e(initials($staff['name'])) ?></div>
                                <div>
                                    <div class="who-name"><?= e($staff['name']) ?>
                                        <?php if ((int) $staff['id'] === (int) $user['id']): ?>
                                            <span class="badge badge-muted">You</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="who-role"><?= e($staff['email']) ?></div>
                                </div>
                            </div>
                        </td>
                        <td><span class="badge <?= $roleBadge[$staff['role']] ?? 'badge-muted' ?>">
                            <?= e($roleLabels[$staff['role']] ?? ucfirst((string) $staff['role'])) ?>
                        </span></td>
                        <td class="mono"><?= e($staff['phone'] ?? '—') ?></td>
                        <td class="num"><?= number_format((int) $staff['sales_count']) ?></td>
                        <td class="nowrap muted"><?= $staff['last_login_at'] ? date_time($staff['last_login_at']) : 'Never' ?></td>
                        <td>
                            <?php if ((int) $staff['is_active'] === 1): ?>
                                <span class="badge badge-success">Active</span>
                            <?php else: ?>
                                <span class="badge badge-danger">Disabled</span>
                            <?php endif; ?>
                        </td>
                        <?php if (can('users.manage')): ?>
                            <td class="right nowrap">
                                <a class="btn btn-sm btn-ghost" href="<?= base_url() ?>/users/<?= (int) $staff['id'] ?>/edit">Edit</a>
                                <?php if ((int) $staff['id'] !== (int) $user['id']): ?>
                                    <form method="post" action="<?= base_url() ?>/users/<?= (int) $staff['id'] ?>/toggle" style="display:inline"
                                          data-confirm="<?= (int) $staff['is_active'] === 1 ? 'Disable this account? They will be signed out on their next request.' : 'Enable this account?' ?>">
                                        <?= csrf_field() ?>
                                        <button class="btn btn-sm btn-ghost" type="submit">
                                            <?= (int) $staff['is_active'] === 1 ? 'Disable' : 'Enable' ?>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-head"><h3>What each role can do</h3></div>
        <div class="card-body">
            <div class="stack">
                <?php foreach ($roles as $key => $description): ?>
                    <div>
                        <span class="badge <?= $roleBadge[$key] ?? 'badge-muted' ?>"><?= e($roleLabels[$key] ?? ucfirst($key)) ?></span>
                        <div class="meta muted" style="margin-top:.35rem"><?= e(explode('—', $description, 2)[1] ?? $description) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-head"><h3>Recent staff activity</h3><div class="spacer"></div>
        <?php if (can('activity.view')): ?><a class="btn btn-sm btn-ghost" href="<?= base_url() ?>/activity">Full log</a><?php endif; ?>
    </div>
    <div class="timeline">
        <?php foreach ($activity as $row): ?>
            <div class="timeline-item">
                <span class="timeline-dot"></span>
                <div class="flex-between">
                    <div>
                        <strong><?= e($row['name'] ?? 'System') ?></strong>
                        <span class="muted"><?= e($row['summary']) ?></span>
                    </div>
                    <span class="muted nowrap"><?= date_time($row['created_at']) ?></span>
                </div>
            </div>
        <?php endforeach; ?>
        <?php if ($activity === []): ?>
            <div class="timeline-item"><span class="timeline-dot"></span><span class="muted">No activity recorded yet.</span></div>
        <?php endif; ?>
    </div>
</div>
