<?php
/**
 * Customer account: balance, invoices, receipts, EMI plans.
 *
 * @var array<string,mixed> $customer
 * @var list<array<string,mixed>> $sales
 * @var list<array<string,mixed>> $payments
 * @var list<array<string,mixed>> $emi
 * @var list<array<string,mixed>> $units
 */
$outstanding = (float) $customer['outstanding'];
$emiOutstanding = 0.0;
foreach ($emi as $plan) {
    $emiOutstanding += (float) $plan['total'] - (float) $plan['emi_down_payment'];
}
?>
<div class="page-head">
    <div>
        <div class="crumb"><a href="<?= base_url() ?>/customers">Customers</a> / <?= e($customer['name']) ?></div>
        <h2><?= e($customer['name']) ?></h2>
        <p>
            <?= e($customer['phone']) ?>
            <?php if (!empty($customer['email'])): ?> · <?= e($customer['email']) ?><?php endif; ?>
            <?php if (!empty($customer['city'])): ?> · <?= e($customer['city']) ?><?php endif; ?>
            <?php if ((int) $customer['is_active'] === 0): ?> · <span class="badge badge-muted">Inactive</span><?php endif; ?>
        </p>
    </div>
    <div class="spacer"></div>
    <?php if (can('payments.record')): ?>
        <a class="btn" href="<?= base_url() ?>/payments?customer=<?= (int) $customer['id'] ?>">Record payment</a>
    <?php endif; ?>
    <?php if (can('customers.manage')): ?>
        <a class="btn btn-ghost" href="<?= base_url() ?>/customers/<?= (int) $customer['id'] ?>/edit">Edit</a>
    <?php endif; ?>
    <?php if (can('pos.view')): ?>
        <a class="btn btn-primary" href="<?= base_url() ?>/pos?customer=<?= (int) $customer['id'] ?>">New sale</a>
    <?php endif; ?>
</div>

<div class="metrics">
    <div class="metric">
        <div class="metric-top"><span class="metric-label">Outstanding</span></div>
        <div class="metric-value"><?= money($outstanding) ?></div>
        <div class="metric-foot">
            <?php if ($customer['credit_limit'] > 0): ?>Credit limit <?= money($customer['credit_limit']) ?>
            <?php else: ?>No credit limit set<?php endif; ?>
        </div>
    </div>
    <div class="metric">
        <div class="metric-top"><span class="metric-label">Lifetime billed</span></div>
        <div class="metric-value"><?= money($customer['billed']) ?></div>
        <div class="metric-foot"><?= number_format((int) $customer['invoices']) ?> invoices</div>
    </div>
    <div class="metric">
        <div class="metric-top"><span class="metric-label">Received</span></div>
        <div class="metric-value"><?= money($customer['paid']) ?></div>
        <div class="metric-foot">Cash, UPI, card and bank</div>
    </div>
    <div class="metric">
        <div class="metric-top"><span class="metric-label">EMI financed</span></div>
        <div class="metric-value"><?= money($emiOutstanding) ?></div>
        <div class="metric-foot"><?= count($emi) ?> active plan<?= count($emi) === 1 ? '' : 's' ?></div>
    </div>
</div>

<?php if ($emi !== []): ?>
    <div class="card">
        <div class="card-head"><h3>EMI plans</h3></div>
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th>Invoice</th><th>Finance company</th><th class="num">Tenure</th>
                    <th class="num">Down payment</th><th class="num">Financed</th><th class="num">Monthly</th><th>Date</th></tr></thead>
                <tbody>
                <?php foreach ($emi as $plan): ?>
                    <tr>
                        <td><a class="mono" href="<?= base_url() ?>/sales/<?= (int) $plan['id'] ?>"><?= e($plan['invoice_no']) ?></a></td>
                        <td><?= e($plan['finance_name'] ?? '—') ?></td>
                        <td class="num"><?= (int) $plan['emi_months'] ?> mo</td>
                        <td class="num"><?= money($plan['emi_down_payment']) ?></td>
                        <td class="num strong"><?= money((float) $plan['total'] - (float) $plan['emi_down_payment']) ?></td>
                        <td class="num"><?= money($plan['emi_amount']) ?></td>
                        <td class="nowrap"><?= short_date($plan['sale_date']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<div class="split">
    <div class="card">
        <div class="card-head"><h3>Invoices</h3></div>
        <?php if ($sales === []): ?>
            <?= render_partial('empty', ['heading' => 'No invoices yet', 'message' => 'Sales rung up for this customer appear here.']) ?>
        <?php else: ?>
            <div class="table-wrap">
                <table class="data">
                    <thead><tr><th>Invoice</th><th>Date</th><th class="num">Total</th><th class="num">Paid</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php foreach ($sales as $sale): ?>
                        <?php [$b, $l] = status_badge((string) $sale['status']); ?>
                        <tr>
                            <td><a class="mono strong" href="<?= base_url() ?>/sales/<?= (int) $sale['id'] ?>"><?= e($sale['invoice_no']) ?></a></td>
                            <td class="nowrap"><?= short_date($sale['sale_date']) ?></td>
                            <td class="num"><?= money($sale['total']) ?></td>
                            <td class="num"><?= money($sale['paid_amount']) ?></td>
                            <td><span class="badge <?= $b ?>"><?= e($l) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <div class="card">
        <div class="card-head"><h3>Receipts</h3></div>
        <?php if ($payments === []): ?>
            <?= render_partial('empty', ['heading' => 'No payments', 'message' => 'Payments recorded against this customer show here.']) ?>
        <?php else: ?>
            <div class="table-wrap">
                <table class="data">
                    <thead><tr><th>When</th><th>Against</th><th>Method</th><th class="num">Amount</th></tr></thead>
                    <tbody>
                    <?php foreach ($payments as $payment): ?>
                        <tr>
                            <td class="nowrap"><?= date_time($payment['paid_at']) ?></td>
                            <td>
                                <?php if (!empty($payment['invoice_no'])): ?>
                                    <a class="mono" href="<?= base_url() ?>/sales/<?= (int) $payment['sale_id'] ?>"><?= e($payment['invoice_no']) ?></a>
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

<?php if ($units !== []): ?>
    <div class="card">
        <div class="card-head"><h3>Handsets bought here</h3></div>
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th>IMEI</th><th>Product</th><th>Invoice</th><th>State</th><th>Sold on</th></tr></thead>
                <tbody>
                <?php foreach ($units as $unit): ?>
                    <?php [$ub, $ul] = status_badge((string) $unit['status']); ?>
                    <tr>
                        <td class="mono strong"><?= e($unit['imei1']) ?></td>
                        <td><?= e($unit['product_name']) ?></td>
                        <td><a class="mono" href="<?= base_url() ?>/sales/<?= (int) $unit['sale_id'] ?>"><?= e($unit['invoice_no']) ?></a></td>
                        <td><span class="badge <?= $ub ?>"><?= e($ul) ?></span></td>
                        <td class="nowrap"><?= $unit['sold_at'] ? short_date($unit['sold_at']) : '—' ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>
