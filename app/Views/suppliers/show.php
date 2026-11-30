<?php
/**
 * Supplier account: payables, bills and payments.
 *
 * @var array<string,mixed> $supplier
 * @var list<array<string,mixed>> $purchases
 * @var list<array<string,mixed>> $payments
 * @var list<array<string,mixed>> $products
 */
$payable = (float) $supplier['outstanding'];
?>
<div class="page-head">
    <div>
        <div class="crumb"><a href="<?= base_url() ?>/suppliers">Suppliers</a> / <?= e($supplier['name']) ?></div>
        <h2><?= e($supplier['name']) ?></h2>
        <p>
            <?= e($supplier['phone']) ?>
            <?php if (!empty($supplier['contact_name'])): ?> · <?= e($supplier['contact_name']) ?><?php endif; ?>
            <?php if (!empty($supplier['city'])): ?> · <?= e($supplier['city']) ?><?php endif; ?>
            <?php if ((int) $supplier['is_active'] === 0): ?> · <span class="badge badge-muted">Inactive</span><?php endif; ?>
        </p>
    </div>
    <div class="spacer"></div>
    <?php if (can('payments.record')): ?>
        <a class="btn" href="<?= base_url() ?>/payments?supplier=<?= (int) $supplier['id'] ?>">Record payment</a>
    <?php endif; ?>
    <?php if (can('suppliers.manage')): ?>
        <a class="btn btn-ghost" href="<?= base_url() ?>/suppliers/<?= (int) $supplier['id'] ?>/edit">Edit</a>
    <?php endif; ?>
    <?php if (can('purchases.create')): ?>
        <a class="btn btn-primary" href="<?= base_url() ?>/purchases/create?supplier=<?= (int) $supplier['id'] ?>">Receive stock</a>
    <?php endif; ?>
</div>

<div class="metrics">
    <div class="metric">
        <div class="metric-top"><span class="metric-label">Payable</span></div>
        <div class="metric-value"><?= money($payable) ?></div>
        <div class="metric-foot"><?= $payable > 0.009 ? 'Owed to this supplier' : 'Settled in full' ?></div>
    </div>
    <div class="metric">
        <div class="metric-top"><span class="metric-label">Lifetime purchases</span></div>
        <div class="metric-value"><?= money($supplier['billed']) ?></div>
        <div class="metric-foot"><?= number_format((int) $supplier['bills']) ?> bills</div>
    </div>
    <div class="metric">
        <div class="metric-top"><span class="metric-label">Paid</span></div>
        <div class="metric-value"><?= money($supplier['paid']) ?></div>
        <div class="metric-foot">Recorded against bills</div>
    </div>
    <div class="metric">
        <div class="metric-top"><span class="metric-label">Products supplied</span></div>
        <div class="metric-value"><?= number_format(count($products)) ?></div>
        <div class="metric-foot">Distinct catalogue lines</div>
    </div>
</div>

<div class="split">
    <div class="card">
        <div class="card-head"><h3>Bills</h3></div>
        <?php if ($purchases === []): ?>
            <?= render_partial('empty', ['heading' => 'No bills yet', 'message' => 'Receiving stock from this supplier creates a bill.']) ?>
        <?php else: ?>
            <div class="table-wrap">
                <table class="data">
                    <thead><tr><th>Bill</th><th>Date</th><th class="num">Total</th><th class="num">Paid</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php foreach ($purchases as $purchase): ?>
                        <?php [$b, $l] = status_badge((string) $purchase['status']); ?>
                        <tr>
                            <td><a class="mono strong" href="<?= base_url() ?>/purchases/<?= (int) $purchase['id'] ?>"><?= e($purchase['bill_no']) ?></a></td>
                            <td class="nowrap"><?= short_date($purchase['bill_date']) ?></td>
                            <td class="num"><?= money($purchase['total']) ?></td>
                            <td class="num"><?= money($purchase['paid_amount']) ?></td>
                            <td><span class="badge <?= $b ?>"><?= e($l) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <div class="card">
        <div class="card-head"><h3>Payments</h3></div>
        <?php if ($payments === []): ?>
            <?= render_partial('empty', ['heading' => 'No payments', 'message' => 'Payments to this supplier appear here.']) ?>
        <?php else: ?>
            <div class="table-wrap">
                <table class="data">
                    <thead><tr><th>When</th><th>Against</th><th>Method</th><th class="num">Amount</th></tr></thead>
                    <tbody>
                    <?php foreach ($payments as $payment): ?>
                        <tr>
                            <td class="nowrap"><?= date_time($payment['paid_at']) ?></td>
                            <td>
                                <?php if (!empty($payment['bill_no'])): ?>
                                    <a class="mono" href="<?= base_url() ?>/purchases/<?= (int) $payment['purchase_id'] ?>"><?= e($payment['bill_no']) ?></a>
                                <?php else: ?>
                                    <span class="muted">On account</span>
                                <?php endif; ?>
                            </td>
                            <td><?= e(ucfirst((string) $payment['method'])) ?></td>
                            <td class="num strong"><?= money($payment['amount']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php if ($products !== []): ?>
    <div class="card">
        <div class="card-head"><h3>Catalogue from this supplier</h3></div>
        <div class="card-body">
            <div class="flex" style="flex-wrap:wrap;gap:.5rem">
                <?php foreach ($products as $product): ?>
                    <a class="chip" href="<?= base_url() ?>/products/<?= (int) $product['id'] ?>"><?= e($product['name']) ?>
                        <span class="muted mono"><?= e($product['sku']) ?></span></a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
<?php endif; ?>
