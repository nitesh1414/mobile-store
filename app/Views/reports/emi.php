<?php
/**
 * EMI register: financed sales by company and tenure.
 *
 * @var list<array<string,mixed>> $plans
 * @var array<string,mixed> $summary
 * @var list<array<string,mixed>> $byCompany
 */
?>
<div class="page-head">
    <div>
        <div class="crumb"><a href="<?= base_url() ?>/reports">Reports</a> / EMI</div>
        <h2>EMI register</h2>
        <p>Financed handset sales and the exposure each finance company carries.</p>
    </div>
    <div class="spacer"></div>
    <a class="btn btn-ghost" href="<?= base_url() ?>/reports/export/emi">Download CSV</a>
</div>

<div class="metrics">
    <div class="metric">
        <div class="metric-top"><span class="metric-label">EMI plans</span></div>
        <div class="metric-value"><?= number_format((int) $summary['plans']) ?></div>
        <div class="metric-foot">Active financed sales</div>
    </div>
    <div class="metric">
        <div class="metric-top"><span class="metric-label">Invoice value</span></div>
        <div class="metric-value"><?= money($summary['value']) ?></div>
        <div class="metric-foot">Across all plans</div>
    </div>
    <div class="metric">
        <div class="metric-top"><span class="metric-label">Down payments</span></div>
        <div class="metric-value"><?= money($summary['down_payments']) ?></div>
        <div class="metric-foot">Collected at the counter</div>
    </div>
    <div class="metric">
        <div class="metric-top"><span class="metric-label">Financed</span></div>
        <div class="metric-value"><?= money($summary['financed']) ?></div>
        <div class="metric-foot">Carried by finance companies</div>
    </div>
</div>

<div class="split">
    <div class="card">
        <div class="card-head"><h3>By finance company</h3></div>
        <?php if ($byCompany === []): ?>
            <?= render_partial('empty', ['heading' => 'No EMI sales yet', 'message' => 'Choose EMI at the till to create a plan.']) ?>
        <?php else: ?>
            <div class="table-wrap">
                <table class="data">
                    <thead><tr><th>Company</th><th class="num">Plans</th><th class="num">Value</th><th class="num">Financed</th></tr></thead>
                    <tbody>
                    <?php foreach ($byCompany as $row): ?>
                        <tr>
                            <td class="strong"><?= e($row['name']) ?></td>
                            <td class="num"><?= number_format((int) $row['plans']) ?></td>
                            <td class="num"><?= money($row['value']) ?></td>
                            <td class="num strong"><?= money($row['financed']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <div class="card">
        <div class="card-head"><h3>How EMI is recorded</h3></div>
        <div class="card-body muted" style="font-size:13.5px">
            <p>The invoice is raised for the full selling price. The down payment is taken as cash,
               and the remainder is marked as financed against the chosen company.</p>
            <p style="margin-bottom:0">The customer's outstanding balance therefore reflects only the
               down payment, not the financed amount — that liability belongs to the finance company.</p>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-head"><h3>All plans</h3></div>
    <?php if ($plans === []): ?>
        <?= render_partial('empty', ['heading' => 'No EMI plans', 'message' => 'Financed sales appear here.']) ?>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th>Invoice</th><th>Customer</th><th>Finance company</th><th class="num">Total</th>
                    <th class="num">Down</th><th class="num">Months</th><th class="num">Monthly</th><th>Date</th></tr></thead>
                <tbody>
                <?php foreach ($plans as $plan): ?>
                    <?php $financed = (float) $plan['total'] - (float) $plan['emi_down_payment']; ?>
                    <tr>
                        <td><a class="mono strong" href="<?= base_url() ?>/sales/<?= (int) $plan['id'] ?>"><?= e($plan['invoice_no']) ?></a></td>
                        <td>
                            <a href="<?= base_url() ?>/customers/<?= (int) $plan['customer_id'] ?>"><?= e($plan['customer_name']) ?></a>
                            <div class="meta mono"><?= e($plan['customer_phone']) ?></div>
                        </td>
                        <td>
                            <?= e($plan['finance_name'] ?? '—') ?>
                            <?php if (!empty($plan['interest'])): ?>
                                <div class="meta muted"><?= rtrim(rtrim(number_format((float) $plan['interest'], 2), '0'), '.') ?>% p.a.</div>
                            <?php endif; ?>
                        </td>
                        <td class="num"><?= money($plan['total']) ?></td>
                        <td class="num"><?= money($plan['emi_down_payment']) ?></td>
                        <td class="num"><?= (int) $plan['emi_months'] ?></td>
                        <td class="num strong"><?= money($plan['emi_amount']) ?></td>
                        <td class="nowrap"><?= short_date($plan['sale_date']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
