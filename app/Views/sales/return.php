<?php
/**
 * Return form for one invoice.
 *
 * @var array<string,mixed> $sale
 * @var list<array<string,mixed>> $items
 * @var array<int,int> $returnedQty
 */
?>
<div class="page-head">
    <div>
        <h2>Return items · <?= e($sale['invoice_no']) ?></h2>
        <p>Choose how many units of each line are coming back. Stock is restored automatically.</p>
    </div>
    <div class="spacer"></div>
    <a class="btn btn-ghost" href="<?= base_url() ?>/sales/<?= (int) $sale['id'] ?>">Cancel</a>
</div>

<form method="post" action="<?= base_url() ?>/sales/<?= (int) $sale['id'] ?>/return" class="card">
    <?= csrf_field() ?>
    <div class="table-wrap">
        <table class="data">
            <thead>
            <tr>
                <th>Product</th>
                <th>IMEI</th>
                <th class="num">Sold</th>
                <th class="num">Already returned</th>
                <th class="num">Return now</th>
                <th class="num">Amount</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($items as $item): ?>
                <?php
                $already = (int) ($returnedQty[(int) $item['id']] ?? 0);
                $remaining = (int) $item['qty'] - $already;
                $perUnit = (float) $item['line_total'] / max(1, (int) $item['qty']);
                ?>
                <tr>
                    <td>
                        <div class="strong"><?= e($item['product_name']) ?></div>
                        <div class="muted mono"><?= e($item['sku']) ?></div>
                    </td>
                    <td class="mono muted"><?= e($item['imei1'] ?? '—') ?></td>
                    <td class="num"><?= (int) $item['qty'] ?></td>
                    <td class="num muted"><?= $already ?></td>
                    <td class="num">
                        <?php if ($remaining > 0): ?>
                            <input class="input num" type="number" min="0" max="<?= $remaining ?>"
                                   name="return_qty[<?= (int) $item['id'] ?>]" value="0"
                                   style="width:84px;text-align:right">
                        <?php else: ?>
                            <span class="badge badge-muted">Fully returned</span>
                        <?php endif; ?>
                    </td>
                    <td class="num muted"><?= money($perUnit) ?> each</td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="card-body">
        <div class="field" style="max-width:520px">
            <label for="reason">Reason</label>
            <input class="input" type="text" id="reason" name="reason" maxlength="200"
                   placeholder="e.g. display defect, customer changed mind">
        </div>
        <div class="flex mt-2">
            <button class="btn btn-primary" type="submit"
                    data-confirm="Record this return and restore stock?">Record return</button>
            <span class="muted" style="font-size:12.5px">Refunds are recorded as a negative payment on the invoice.</span>
        </div>
    </div>
</form>
