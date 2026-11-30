<?php
/**
 * Payments in and out, plus a record-payment form.
 *
 * @var array<string,mixed> $filters
 * @var list<array<string,mixed>> $payments
 * @var int $page
 * @var int $pages
 * @var int $total
 * @var array<string,mixed> $summary
 * @var list<array<string,mixed>> $openSales
 * @var list<array<string,mixed>> $openPurchases
 * @var list<array<string,mixed>> $customers
 * @var list<array<string,mixed>> $suppliers
 */
$query = array_filter($filters, static fn ($v) => $v !== '' && $v !== 0);
$preselectSale = (int) ($_GET['sale'] ?? 0);
$preselectPurchase = (int) ($_GET['purchase'] ?? 0);
?>
<div class="page-head">
    <div>
        <h2>Payments</h2>
        <p><?= money($summary['received']) ?> received · <?= money($summary['paid_out']) ?> paid out ·
           <?= number_format($total) ?> records in this view</p>
    </div>
</div>

<div class="split">
    <div class="card">
        <div class="card-head"><h3>Record a payment</h3></div>
        <form method="post" action="<?= base_url() ?>/payments" class="card-body">
            <?= csrf_field() ?>
            <div class="form-grid">
                <div class="field" style="grid-column:1/-1">
                    <label>Direction</label>
                    <div class="pay-modes">
                        <label class="pay-mode">
                            <input type="radio" name="direction" value="in" checked onchange="payToggle(this)">
                            <span>Received from customer</span>
                        </label>
                        <label class="pay-mode">
                            <input type="radio" name="direction" value="out" onchange="payToggle(this)">
                            <span>Paid to supplier</span>
                        </label>
                    </div>
                </div>

                <div class="field" style="grid-column:1/-1" data-in>
                    <label for="sale_id">Settle an invoice <span class="muted">(optional)</span></label>
                    <select class="select" id="sale_id" name="sale_id">
                        <option value="">— On account (applies to oldest unpaid first) —</option>
                        <?php foreach ($openSales as $sale): ?>
                            <option value="<?= (int) $sale['id'] ?>" <?= $preselectSale === (int) $sale['id'] ? 'selected' : '' ?>>
                                <?= e($sale['invoice_no']) ?> · <?= e($sale['customer_name'] ?? 'Walk-in') ?> ·
                                <?= money($sale['due']) ?> due
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field" style="grid-column:1/-1" data-in>
                    <label for="customer_id">Customer <span class="muted">(for on-account money)</span></label>
                    <select class="select" id="customer_id" name="customer_id">
                        <option value="">Choose a customer</option>
                        <?php foreach ($customers as $customer): ?>
                            <option value="<?= (int) $customer['id'] ?>"><?= e($customer['name']) ?> · <?= e($customer['phone']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="field" style="grid-column:1/-1;display:none" data-out>
                    <label for="purchase_id">Settle a supplier bill <span class="muted">(optional)</span></label>
                    <select class="select" id="purchase_id" name="purchase_id">
                        <option value="">— On account (applies to oldest bill first) —</option>
                        <?php foreach ($openPurchases as $bill): ?>
                            <option value="<?= (int) $bill['id'] ?>" <?= $preselectPurchase === (int) $bill['id'] ? 'selected' : '' ?>>
                                <?= e($bill['bill_no']) ?> · <?= e($bill['supplier_name']) ?> · <?= money($bill['due']) ?> due
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field" style="grid-column:1/-1;display:none" data-out>
                    <label for="supplier_id">Supplier <span class="muted">(for on-account money)</span></label>
                    <select class="select" id="supplier_id" name="supplier_id">
                        <option value="">Choose a supplier</option>
                        <?php foreach ($suppliers as $supplier): ?>
                            <option value="<?= (int) $supplier['id'] ?>"><?= e($supplier['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="field">
                    <label for="amount">Amount (₹) <span class="req">*</span></label>
                    <input class="input" id="amount" name="amount" type="number" step="0.01" min="1" required>
                    <?= errors_for('amount') ?>
                </div>
                <div class="field">
                    <label for="method">Method</label>
                    <select class="select" id="method" name="method">
                        <?php foreach (['cash' => 'Cash', 'upi' => 'UPI', 'card' => 'Card', 'bank' => 'Bank transfer', 'cheque' => 'Cheque'] as $value => $label): ?>
                            <option value="<?= e($value) ?>"><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="paid_at">Date</label>
                    <input class="input" id="paid_at" name="paid_at" type="date" value="<?= date('Y-m-d') ?>">
                </div>
                <div class="field">
                    <label for="reference">Reference</label>
                    <input class="input" id="reference" name="reference" maxlength="80" placeholder="UPI / cheque number">
                </div>
            </div>
            <?= errors_for('sale_id') ?>
            <?= errors_for('customer_id') ?>
            <?= errors_for('purchase_id') ?>
            <?= errors_for('supplier_id') ?>
            <div class="mt-2 right">
                <button class="btn btn-primary" type="submit">Record payment</button>
            </div>
        </form>
    </div>

    <div class="stack">
        <div class="card">
            <div class="card-head"><h3>Unpaid invoices</h3><div class="spacer"></div>
                <span class="muted"><?= count($openSales) ?> open</span></div>
            <?php if ($openSales === []): ?>
                <?= render_partial('empty', ['heading' => 'Everything is settled', 'message' => 'No customer invoice has a balance due.']) ?>
            <?php else: ?>
                <div class="table-wrap">
                    <table class="data">
                        <thead><tr><th>Invoice</th><th>Customer</th><th class="num">Due</th><th></th></tr></thead>
                        <tbody>
                        <?php foreach (array_slice($openSales, 0, 8) as $sale): ?>
                            <tr>
                                <td><a class="mono" href="<?= base_url() ?>/sales/<?= (int) $sale['id'] ?>"><?= e($sale['invoice_no']) ?></a></td>
                                <td><?= e($sale['customer_name'] ?? 'Walk-in') ?></td>
                                <td class="num strong"><?= money($sale['due']) ?></td>
                                <td class="right">
                                    <a class="btn btn-sm btn-ghost" href="<?= base_url() ?>/payments?sale=<?= (int) $sale['id'] ?>">Settle</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <div class="card">
            <div class="card-head"><h3>Unpaid supplier bills</h3><div class="spacer"></div>
                <span class="muted"><?= count($openPurchases) ?> open</span></div>
            <?php if ($openPurchases === []): ?>
                <?= render_partial('empty', ['heading' => 'No payables', 'message' => 'Every supplier bill is paid in full.']) ?>
            <?php else: ?>
                <div class="table-wrap">
                    <table class="data">
                        <thead><tr><th>Bill</th><th>Supplier</th><th class="num">Due</th><th></th></tr></thead>
                        <tbody>
                        <?php foreach (array_slice($openPurchases, 0, 8) as $bill): ?>
                            <tr>
                                <td><a class="mono" href="<?= base_url() ?>/purchases/<?= (int) $bill['id'] ?>"><?= e($bill['bill_no']) ?></a></td>
                                <td><?= e($bill['supplier_name']) ?></td>
                                <td class="num strong"><?= money($bill['due']) ?></td>
                                <td class="right">
                                    <a class="btn btn-sm btn-ghost" href="<?= base_url() ?>/payments?purchase=<?= (int) $bill['id'] ?>">Settle</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="card">
    <form class="toolbar" method="get" action="<?= base_url() ?>/payments">
        <div class="search" style="flex:1;min-width:200px">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <circle cx="11" cy="11" r="7"></circle><path d="M20 20l-3.5-3.5"></path>
            </svg>
            <input class="input" type="search" name="q" value="<?= e($filters['q']) ?>" placeholder="Party, invoice, bill or reference">
        </div>
        <div class="field" style="min-width:150px">
            <select class="select" name="party">
                <option value="">In and out</option>
                <option value="customer" <?= $filters['party'] === 'customer' ? 'selected' : '' ?>>Received</option>
                <option value="supplier" <?= $filters['party'] === 'supplier' ? 'selected' : '' ?>>Paid out</option>
            </select>
        </div>
        <div class="field" style="min-width:130px">
            <select class="select" name="method">
                <option value="">Any method</option>
                <?php foreach (['cash', 'upi', 'card', 'bank', 'cheque'] as $method): ?>
                    <option value="<?= e($method) ?>" <?= $filters['method'] === $method ? 'selected' : '' ?>>
                        <?= e(ucfirst($method)) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field" style="min-width:140px"><input class="input" type="date" name="from" value="<?= e($filters['from']) ?>"></div>
        <div class="field" style="min-width:140px"><input class="input" type="date" name="to" value="<?= e($filters['to']) ?>"></div>
        <button class="btn" type="submit">Filter</button>
        <a class="btn btn-ghost" href="<?= base_url() ?>/payments">Reset</a>
    </form>

    <?php if ($payments === []): ?>
        <?= render_partial('empty', ['heading' => 'No payments match', 'message' => 'Adjust the filters or record a payment above.']) ?>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th>When</th><th>Direction</th><th>Party</th><th>Against</th>
                    <th>Method</th><th>Reference</th><th class="num">Amount</th><th>By</th></tr></thead>
                <tbody>
                <?php foreach ($payments as $payment): ?>
                    <?php $isIn = $payment['party_type'] === 'customer'; ?>
                    <tr>
                        <td class="nowrap"><?= date_time($payment['paid_at']) ?></td>
                        <td>
                            <span class="badge <?= $isIn ? 'badge-success' : 'badge-info' ?>">
                                <?= $isIn ? 'Received' : 'Paid out' ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($isIn): ?>
                                <a href="<?= base_url() ?>/customers/<?= (int) $payment['party_id'] ?>"><?= e($payment['party_name'] ?? '—') ?></a>
                            <?php else: ?>
                                <a href="<?= base_url() ?>/suppliers/<?= (int) $payment['party_id'] ?>"><?= e($payment['party_name'] ?? '—') ?></a>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (!empty($payment['invoice_no'])): ?>
                                <a class="mono" href="<?= base_url() ?>/sales/<?= (int) $payment['sale_id'] ?>"><?= e($payment['invoice_no']) ?></a>
                            <?php elseif (!empty($payment['bill_no'])): ?>
                                <a class="mono" href="<?= base_url() ?>/purchases/<?= (int) $payment['purchase_id'] ?>"><?= e($payment['bill_no']) ?></a>
                            <?php else: ?>
                                <span class="muted">On account</span>
                            <?php endif; ?>
                        </td>
                        <td><?= e(ucfirst((string) $payment['method'])) ?></td>
                        <td class="mono muted"><?= e($payment['reference'] ?? '—') ?></td>
                        <td class="num strong <?= $isIn ? 'text-success' : '' ?>"><?= money($payment['amount']) ?></td>
                        <td class="muted"><?= e($payment['recorded_by'] ?? '—') ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?= render_partial('pagination', [
            'page' => $page, 'pages' => $pages, 'total' => $total,
            'basePath' => '/payments', 'query' => $query,
        ]) ?>
    <?php endif; ?>
</div>

<script>
/** Swap the invoice and bill pickers with the direction toggle. */
function payToggle(radio) {
    var out = radio.value === 'out';
    document.querySelectorAll('[data-in]').forEach(function (el) { el.style.display = out ? 'none' : ''; });
    document.querySelectorAll('[data-out]').forEach(function (el) { el.style.display = out ? '' : 'none'; });
}
<?php if ($preselectPurchase > 0): ?>
document.querySelector('input[name="direction"][value="out"]').checked = true;
payToggle(document.querySelector('input[name="direction"][value="out"]'));
<?php endif; ?>
</script>
