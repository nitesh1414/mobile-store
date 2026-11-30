<?php
/**
 * Invoice detail: lines, payments, returns, actions.
 *
 * @var array<string,mixed> $sale
 * @var list<array<string,mixed>> $items
 * @var list<array<string,mixed>> $payments
 * @var list<array<string,mixed>> $returns
 * @var array<int,int> $returnedQty
 */
[$badgeClass, $badgeLabel] = status_badge((string) $sale['status']);
$balance = (float) $sale['total'] - (float) $sale['paid_amount'];
$canReturn = can('sales.return') && $sale['status'] !== 'cancelled';
?>
<div class="page-head">
    <div>
        <h2><?= e($sale['invoice_no']) ?>
            <span class="badge <?= e($badgeClass) ?>" style="vertical-align:middle"><?= e($badgeLabel) ?></span>
        </h2>
        <p><?= e(short_date($sale['sale_date'])) ?> · raised by <?= e($sale['cashier_name'] ?? 'system') ?></p>
    </div>
    <div class="spacer"></div>
    <a class="btn" href="<?= base_url() ?>/sales/<?= (int) $sale['id'] ?>/invoice">Invoice</a>
    <?php if ($canReturn): ?>
        <a class="btn" href="<?= base_url() ?>/sales/<?= (int) $sale['id'] ?>/return">Return items</a>
    <?php endif; ?>
    <?php if (can('sales.cancel') && $sale['status'] === 'completed'): ?>
        <form method="post" action="<?= base_url() ?>/sales/<?= (int) $sale['id'] ?>/cancel" style="display:inline">
            <?= csrf_field() ?>
            <button class="btn btn-danger" type="submit"
                    data-confirm="Cancel <?= e($sale['invoice_no']) ?>? Stock will be restored to the shelf.">
                Cancel invoice
            </button>
        </form>
    <?php endif; ?>
</div>

<div class="split">
    <div class="stack">
        <div class="card">
            <div class="card-head"><h3>Items</h3></div>
            <div class="table-wrap">
                <table class="data">
                    <thead>
                    <tr>
                        <th>Product</th>
                        <th>IMEI</th>
                        <th class="num">Qty</th>
                        <th class="num">Price</th>
                        <th class="num">Discount</th>
                        <th class="num">Line total</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td>
                                <div class="strong"><?= e($item['product_name']) ?></div>
                                <div class="muted mono"><?= e($item['sku']) ?></div>
                            </td>
                            <td class="mono muted"><?= e($item['imei1'] ?? '—') ?></td>
                            <td class="num"><?= (int) $item['qty'] ?></td>
                            <td class="num"><?= money($item['unit_price']) ?></td>
                            <td class="num muted"><?= (float) $item['discount'] > 0 ? money($item['discount']) : '—' ?></td>
                            <td class="num strong"><?= money($item['line_total']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="card-foot">
                <div class="invoice-totals">
                    <div class="total-row"><span>Subtotal</span><span class="num"><?= money($sale['subtotal']) ?></span></div>
                    <div class="total-row"><span>Discount</span><span class="num">-<?= money($sale['discount']) ?></span></div>
                    <div class="total-row"><span>GST (included)</span><span class="num"><?= money($sale['gst_total']) ?></span></div>
                    <div class="total-row grand"><span>Total</span><span class="num"><?= money($sale['total']) ?></span></div>
                    <div class="total-row"><span>Paid</span><span class="num"><?= money($sale['paid_amount']) ?></span></div>
                    <?php if ($balance > 0.009 && $sale['status'] !== 'cancelled'): ?>
                        <div class="total-row" style="color:var(--warn-600);font-weight:650">
                            <span>Balance due</span><span class="num"><?= money($balance) ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php if ($returns !== []): ?>
            <div class="card">
                <div class="card-head"><h3>Returns</h3></div>
                <div class="table-wrap">
                    <table class="data">
                        <thead><tr><th>Return</th><th>Date</th><th>Reason</th><th class="num">Refund</th></tr></thead>
                        <tbody>
                        <?php foreach ($returns as $return): ?>
                            <tr>
                                <td class="mono strong"><?= e($return['return_no']) ?></td>
                                <td class="muted"><?= e(short_date($return['return_date'])) ?></td>
                                <td class="muted"><?= e($return['reason'] ?? '—') ?></td>
                                <td class="num"><?= money($return['refund_amount']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="stack">
        <div class="card">
            <div class="card-head"><h3>Customer</h3></div>
            <div class="card-body">
                <?php if (!empty($sale['customer_name'])): ?>
                    <div class="strong" style="font-size:15px"><?= e($sale['customer_name']) ?></div>
                    <div class="muted"><?= e($sale['customer_phone']) ?></div>
                    <?php if (!empty($sale['customer_address'])): ?>
                        <div class="muted mt-1" style="font-size:12.5px"><?= e($sale['customer_address']) ?></div>
                    <?php endif; ?>
                    <?php if (!empty($sale['customer_gstin'])): ?>
                        <div class="mt-1"><span class="chip">GSTIN <?= e($sale['customer_gstin']) ?></span></div>
                    <?php endif; ?>
                    <a class="btn btn-sm mt-2" href="<?= base_url() ?>/customers/<?= (int) $sale['customer_id'] ?>">Open customer</a>
                <?php else: ?>
                    <div class="muted">Walk-in customer</div>
                <?php endif; ?>
            </div>
        </div>

        <div class="card">
            <div class="card-head"><h3>Payment</h3></div>
            <div class="card-body">
                <div class="kv">
                    <dt>Mode</dt><dd style="text-transform:capitalize"><?= e($sale['payment_mode']) ?></dd>
                    <dt>Total</dt><dd><?= money($sale['total']) ?></dd>
                    <dt>Paid</dt><dd><?= money($sale['paid_amount']) ?></dd>
                </div>

                <?php if ((int) $sale['is_emi'] === 1): ?>
                    <div class="alert alert-info mt-2" style="margin-bottom:0">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                            <circle cx="12" cy="12" r="9"></circle><path d="M12 8v4l3 2"></path>
                        </svg>
                        <span>
                            <strong><?= e($sale['finance_name'] ?? 'EMI') ?></strong><br>
                            <?= (int) $sale['emi_months'] ?> months × <?= money($sale['emi_amount']) ?><br>
                            Down payment <?= money($sale['emi_down_payment']) ?>
                        </span>
                    </div>
                <?php endif; ?>

                <?php if ($payments !== []): ?>
                    <div class="timeline mt-2">
                        <?php foreach ($payments as $payment): ?>
                            <div class="timeline-item">
                                <span class="timeline-dot" style="background:<?= (float) $payment['amount'] < 0 ? 'var(--bad-600)' : 'var(--ok-600)' ?>"></span>
                                <div style="flex:1">
                                    <div class="flex-between">
                                        <span style="text-transform:capitalize"><?= e($payment['method']) ?></span>
                                        <span class="num strong"><?= money($payment['amount']) ?></span>
                                    </div>
                                    <div class="muted" style="font-size:11.5px">
                                        <?= e(date_time($payment['paid_at'])) ?>
                                        <?php if (!empty($payment['reference'])): ?> · <?= e($payment['reference']) ?><?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if ($balance > 0.009 && can('payments.record') && $sale['status'] !== 'cancelled'): ?>
                    <a class="btn btn-primary btn-block mt-2"
                       href="<?= base_url() ?>/payments?sale_id=<?= (int) $sale['id'] ?>">Record payment</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="kv">
                    <dt>Created</dt><dd><?= e(date_time($sale['created_at'])) ?></dd>
                    <dt>Invoice</dt><dd class="mono"><?= e($sale['invoice_no']) ?></dd>
                </div>
                <?php if (!empty($sale['notes'])): ?>
                    <div class="muted mt-2" style="font-size:12.5px"><?= e($sale['notes']) ?></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
