<?php
/**
 * Store settings, grouped.
 *
 * @var array<string, array<string, array{0:string,1:string,2:string}>> $groups
 * @var array<string,string> $stored
 */
?>
<div class="page-head">
    <div>
        <h2>Settings</h2>
        <p>Store identity and receipt details. These print on every invoice.</p>
    </div>
    <div class="spacer"></div>
    <?php if (can('masters.manage')): ?>
        <a class="btn btn-ghost" href="<?= base_url() ?>/masters">Masters</a>
    <?php endif; ?>
</div>

<form class="stack" method="post" action="<?= base_url() ?>/settings">
    <?= csrf_field() ?>
    <?php foreach ($groups as $groupName => $fields): ?>
        <div class="card">
            <div class="card-head"><h3><?= e($groupName) ?></h3></div>
            <div class="card-body">
                <div class="form-grid">
                    <?php foreach ($fields as $key => [$label, $type]): ?>
                        <?php $value = $stored[$key] ?? ''; ?>
                        <?php if ($type === 'toggle'): ?>
                            <div class="field">
                                <label class="checkbox">
                                    <input type="checkbox" name="<?= e($key) ?>" value="1" <?= $value === '1' ? 'checked' : '' ?>>
                                    <span><?= e($label) ?></span>
                                </label>
                            </div>
                        <?php elseif ($type === 'textarea'): ?>
                            <div class="field" style="grid-column:1/-1">
                                <label for="<?= e($key) ?>"><?= e($label) ?></label>
                                <textarea class="textarea" id="<?= e($key) ?>" name="<?= e($key) ?>" rows="2"><?= e($value) ?></textarea>
                            </div>
                        <?php else: ?>
                            <div class="field">
                                <label for="<?= e($key) ?>"><?= e($label) ?></label>
                                <input class="input" id="<?= e($key) ?>" name="<?= e($key) ?>"
                                       type="<?= $type === 'number' ? 'number' : 'text' ?>"
                                       value="<?= e($value) ?>" maxlength="255">
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>

    <div class="card">
        <div class="card-foot">
            <a class="btn btn-ghost" href="<?= base_url() ?>/dashboard">Cancel</a>
            <div class="spacer"></div>
            <button class="btn btn-primary" type="submit">Save settings</button>
        </div>
    </div>
</form>
