<?php
/**
 * Reference lists: brands, categories, finance companies.
 *
 * @var list<array<string,mixed>> $brands
 * @var list<array<string,mixed>> $categories
 * @var list<array<string,mixed>> $finance
 */
$kinds = ['handset' => 'Handset', 'accessory' => 'Accessory', 'service' => 'Service'];
?>
<div class="page-head">
    <div>
        <h2>Masters</h2>
        <p>Reference lists used by the product form and the till.</p>
    </div>
    <div class="spacer"></div>
    <a class="btn btn-ghost" href="<?= base_url() ?>/settings">Settings</a>
</div>

<div class="split">
    <div class="card">
        <div class="card-head"><h3>Brands</h3><div class="spacer"></div>
            <span class="muted"><?= count($brands) ?></span></div>
        <form class="toolbar" method="post" action="<?= base_url() ?>/masters/brands">
            <?= csrf_field() ?>
            <input class="input" name="name" placeholder="Add a brand" maxlength="80" required style="flex:1">
            <button class="btn btn-primary" type="submit">Add</button>
        </form>
        <?= errors_for('brand') ?>
        <?= errors_for('brand_edit') ?>
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th>Brand</th><th class="num">Products</th><th class="right">Actions</th></tr></thead>
                <tbody>
                <?php foreach ($brands as $brand): ?>
                    <tr data-row>
                        <td class="strong" data-view><?= e($brand['name']) ?></td>
                        <td class="num" data-view><?= number_format((int) $brand['products']) ?></td>
                        <td class="right nowrap" data-view>
                            <button class="btn btn-sm btn-ghost" type="button" data-edit-toggle>Edit</button>
                            <form method="post" style="display:inline"
                                  action="<?= base_url() ?>/masters/brands/<?= (int) $brand['id'] ?>/delete"
                                  data-confirm="Delete the brand <?= e($brand['name']) ?>? This cannot be undone.">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-ghost" type="submit">Delete</button>
                            </form>
                        </td>
                        <td colspan="3" data-edit hidden>
                            <form class="toolbar" method="post" style="margin:0"
                                  action="<?= base_url() ?>/masters/brands/<?= (int) $brand['id'] ?>">
                                <?= csrf_field() ?>
                                <input class="input" name="name" value="<?= e($brand['name']) ?>"
                                       maxlength="80" required style="flex:1" aria-label="Brand name">
                                <button class="btn btn-primary btn-sm" type="submit">Save</button>
                                <button class="btn btn-ghost btn-sm" type="button" data-edit-cancel>Cancel</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if ($brands === []): ?>
                    <tr><td colspan="3" class="muted">No brands yet.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-head"><h3>Categories</h3><div class="spacer"></div>
            <span class="muted"><?= count($categories) ?></span></div>
        <form class="toolbar" method="post" action="<?= base_url() ?>/masters/categories">
            <?= csrf_field() ?>
            <input class="input" name="name" placeholder="Add a category" maxlength="80" required style="flex:1">
            <select class="select" name="kind" style="max-width:140px">
                <?php foreach ($kinds as $value => $label): ?>
                    <option value="<?= e($value) ?>"><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
            <button class="btn btn-primary" type="submit">Add</button>
        </form>
        <?= errors_for('category') ?>
        <?= errors_for('category_edit') ?>
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th>Category</th><th>Kind</th><th class="num">Products</th><th class="right">Actions</th></tr></thead>
                <tbody>
                <?php foreach ($categories as $category): ?>
                    <tr data-row>
                        <td class="strong" data-view><?= e($category['name']) ?></td>
                        <td data-view><span class="badge badge-muted"><?= e($kinds[$category['kind']] ?? ucfirst((string) $category['kind'])) ?></span></td>
                        <td class="num" data-view><?= number_format((int) $category['products']) ?></td>
                        <td class="right nowrap" data-view>
                            <button class="btn btn-sm btn-ghost" type="button" data-edit-toggle>Edit</button>
                            <form method="post" style="display:inline"
                                  action="<?= base_url() ?>/masters/categories/<?= (int) $category['id'] ?>/delete"
                                  data-confirm="Delete the category <?= e($category['name']) ?>? This cannot be undone.">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-ghost" type="submit">Delete</button>
                            </form>
                        </td>
                        <td colspan="4" data-edit hidden>
                            <form class="toolbar" method="post" style="margin:0"
                                  action="<?= base_url() ?>/masters/categories/<?= (int) $category['id'] ?>">
                                <?= csrf_field() ?>
                                <input class="input" name="name" value="<?= e($category['name']) ?>"
                                       maxlength="80" required style="flex:1" aria-label="Category name">
                                <select class="select" name="kind" style="max-width:140px" aria-label="Category kind">
                                    <?php foreach ($kinds as $value => $label): ?>
                                        <option value="<?= e($value) ?>" <?= $category['kind'] === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button class="btn btn-primary btn-sm" type="submit">Save</button>
                                <button class="btn btn-ghost btn-sm" type="button" data-edit-cancel>Cancel</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if ($categories === []): ?>
                    <tr><td colspan="4" class="muted">No categories yet.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-head"><h3>Finance companies</h3><div class="spacer"></div>
        <span class="muted"><?= count($finance) ?> · used for EMI sales</span></div>
    <form class="toolbar" method="post" action="<?= base_url() ?>/masters/finance">
        <?= csrf_field() ?>
        <input class="input" name="name" placeholder="Company name" maxlength="80" required style="flex:1;min-width:180px">
        <div class="field" style="min-width:130px">
            <input class="input" name="interest" type="number" step="0.01" min="0" placeholder="Interest % p.a." required>
        </div>
        <div class="field" style="min-width:130px">
            <input class="input" name="tenure_max" type="number" step="1" min="1" placeholder="Max months" value="12" required>
        </div>
        <button class="btn btn-primary" type="submit">Add</button>
    </form>
    <?= errors_for('name') ?>
    <?= errors_for('finance_edit') ?>
    <div class="table-wrap">
        <table class="data">
            <thead><tr><th>Company</th><th class="num">Interest</th><th class="num">Max tenure</th>
                <th class="num">EMI sales</th><th>Status</th><th class="right">Actions</th></tr></thead>
            <tbody>
            <?php foreach ($finance as $company): ?>
                <?php $isActive = (int) $company['is_active'] === 1; ?>
                <tr data-row>
                    <td class="strong" data-view><?= e($company['name']) ?></td>
                    <td class="num" data-view><?= rtrim(rtrim(number_format((float) $company['interest'], 2), '0'), '.') ?>%</td>
                    <td class="num" data-view><?= (int) $company['tenure_max'] ?> mo</td>
                    <td class="num" data-view><?= number_format((int) $company['sales']) ?></td>
                    <td data-view>
                        <?php if ($isActive): ?>
                            <span class="badge badge-success">Active</span>
                        <?php else: ?>
                            <span class="badge badge-muted">Inactive</span>
                        <?php endif; ?>
                    </td>
                    <td class="right nowrap" data-view>
                        <button class="btn btn-sm btn-ghost" type="button" data-edit-toggle>Edit</button>
                        <form method="post" style="display:inline"
                              action="<?= base_url() ?>/masters/finance/<?= (int) $company['id'] ?>/toggle"
                              data-confirm="<?= $isActive
                                  ? 'Mark ' . e($company['name']) . ' inactive? It stops appearing on EMI sales; past sales keep their record.'
                                  : 'Make ' . e($company['name']) . ' available for EMI sales again?' ?>">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-ghost" type="submit"><?= $isActive ? 'Disable' : 'Enable' ?></button>
                        </form>
                        <form method="post" style="display:inline"
                              action="<?= base_url() ?>/masters/finance/<?= (int) $company['id'] ?>/delete"
                              data-confirm="Delete <?= e($company['name']) ?>? Only possible when no EMI sale refers to it.">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-ghost" type="submit">Delete</button>
                        </form>
                    </td>
                    <td colspan="6" data-edit hidden>
                        <form class="toolbar" method="post" style="margin:0"
                              action="<?= base_url() ?>/masters/finance/<?= (int) $company['id'] ?>">
                            <?= csrf_field() ?>
                            <input class="input" name="name" value="<?= e($company['name']) ?>"
                                   maxlength="120" required style="flex:1;min-width:170px" aria-label="Company name">
                            <input class="input" name="interest" type="number" step="0.01" min="0"
                                   value="<?= e((string) $company['interest']) ?>" required
                                   style="max-width:120px" aria-label="Interest rate">
                            <input class="input" name="tenure_max" type="number" step="1" min="1"
                                   value="<?= (int) $company['tenure_max'] ?>" required
                                   style="max-width:110px" aria-label="Maximum tenure">
                            <button class="btn btn-primary btn-sm" type="submit">Save</button>
                            <button class="btn btn-ghost btn-sm" type="button" data-edit-cancel>Cancel</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if ($finance === []): ?>
                <tr><td colspan="6" class="muted">No finance companies yet.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
/* Inline row editing, local to this screen.
   Without JavaScript the Edit buttons do nothing and the Add forms still
   work, so the page degrades to create-only rather than breaking. */
(function () {
  document.querySelectorAll('[data-row]').forEach(function (row) {
    var views = row.querySelectorAll('[data-view]');
    var edit = row.querySelector('[data-edit]');
    var start = row.querySelector('[data-edit-toggle]');
    var cancel = row.querySelector('[data-edit-cancel]');
    if (!edit || !start) return;

    function show(on) {
      views.forEach(function (cell) { cell.hidden = on; });
      edit.hidden = !on;
      if (on) {
        var input = edit.querySelector('input');
        if (input) { input.focus(); input.select(); }
      }
    }

    start.addEventListener('click', function () { show(true); });
    if (cancel) { cancel.addEventListener('click', function () { show(false); }); }
    row.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') { show(false); }
    });
  });
})();
</script>
