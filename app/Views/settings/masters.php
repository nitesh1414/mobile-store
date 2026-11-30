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
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th>Brand</th><th class="num">Products</th></tr></thead>
                <tbody>
                <?php foreach ($brands as $brand): ?>
                    <tr>
                        <td class="strong"><?= e($brand['name']) ?></td>
                        <td class="num"><?= number_format((int) $brand['products']) ?></td>
                    </tr>
                <?php endforeach; ?>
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
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th>Category</th><th>Kind</th><th class="num">Products</th></tr></thead>
                <tbody>
                <?php foreach ($categories as $category): ?>
                    <tr>
                        <td class="strong"><?= e($category['name']) ?></td>
                        <td><span class="badge badge-muted"><?= e($kinds[$category['kind']] ?? ucfirst((string) $category['kind'])) ?></span></td>
                        <td class="num"><?= number_format((int) $category['products']) ?></td>
                    </tr>
                <?php endforeach; ?>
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
    <div class="table-wrap">
        <table class="data">
            <thead><tr><th>Company</th><th class="num">Interest</th><th class="num">Max tenure</th>
                <th class="num">EMI sales</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($finance as $company): ?>
                <tr>
                    <td class="strong"><?= e($company['name']) ?></td>
                    <td class="num"><?= rtrim(rtrim(number_format((float) $company['interest'], 2), '0'), '.') ?>%</td>
                    <td class="num"><?= (int) $company['tenure_max'] ?> mo</td>
                    <td class="num"><?= number_format((int) $company['sales']) ?></td>
                    <td>
                        <?php if ((int) $company['is_active'] === 1): ?>
                            <span class="badge badge-success">Active</span>
                        <?php else: ?>
                            <span class="badge badge-muted">Inactive</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
