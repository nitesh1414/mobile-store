<?php
declare(strict_types=1);

namespace MobiStock\Services;

use MobiStock\Core\Database;
use MobiStock\Core\HttpException;

/**
 * Sales: the counter workflow.
 *
 * One transaction does all of it -- number reservation, header, lines, IMEI
 * assignment, accessory ledger, payment row, audit entry -- so a till crash
 * can never leave stock and invoices disagreeing.
 */
final class Sales
{
    /**
     * Compute totals for a set of cart lines without touching the database.
     *
     * @param  list<array{product_id:int, qty:int, unit_price:float, discount:float, gst_rate:float}> $lines
     * @return array{subtotal:float, discount:float, gst_total:float, total:float, lines:list<array<string,mixed>>}
     */
    public static function calculate(array $lines, float $billDiscount = 0.0): array
    {
        $subtotal = 0.0;
        $discount = 0.0;
        $gst = 0.0;
        $computed = [];

        foreach ($lines as $line) {
            $qty = max(1, (int) $line['qty']);
            $price = max(0.0, (float) $line['unit_price']);
            $lineDiscount = max(0.0, (float) ($line['discount'] ?? 0.0));
            $gross = $price * $qty;
            $net = max(0.0, $gross - $lineDiscount);
            $rate = max(0.0, (float) ($line['gst_rate'] ?? 0.0));

            // GST is inclusive in the sticker price: back it out of the net.
            $lineGst = $rate > 0 ? $net - ($net / (1 + $rate / 100)) : 0.0;

            $subtotal += $gross;
            $discount += $lineDiscount;
            $gst += $lineGst;

            $computed[] = [
                'product_id' => (int) $line['product_id'],
                'stock_unit_id' => $line['stock_unit_id'] ?? null,
                'description' => $line['description'] ?? null,
                'qty' => $qty,
                'unit_price' => $price,
                'discount' => $lineDiscount,
                'gst_rate' => $rate,
                'line_total' => round($net, 2),
                'line_gst' => round($lineGst, 2),
            ];
        }

        $total = max(0.0, $subtotal - $discount - $billDiscount);

        return [
            'subtotal' => round($subtotal, 2),
            'discount' => round($discount + $billDiscount, 2),
            'gst_total' => round($gst, 2),
            'total' => round($total, 2),
            'lines' => $computed,
        ];
    }

    /**
     * Create a sale.
     *
     * @param array{
     *   customer_id?: ?int, lines: list<array<string,mixed>>, discount?: float,
     *   paid_amount?: float, payment_mode?: string, is_emi?: bool,
     *   finance_company_id?: ?int, emi_down_payment?: float, emi_months?: int,
     *   emi_amount?: float, sale_date?: string, notes?: string
     * } $data
     * @return array{id:int, invoice_no:string, total:float}
     */
    public static function create(array $data, int $userId): array
    {
        $lines = $data['lines'] ?? [];
        if ($lines === []) {
            throw new HttpException(422, 'Add at least one item to the bill.');
        }

        $billDiscount = max(0.0, (float) ($data['discount'] ?? 0.0));
        $totals = self::calculate($lines, $billDiscount);

        $isEmi = (bool) ($data['is_emi'] ?? false);
        $mode = (string) ($data['payment_mode'] ?? 'cash');
        $paid = round(max(0.0, (float) ($data['paid_amount'] ?? 0.0)), 2);
        $saleDate = self::validDate($data['sale_date'] ?? null);

        if ($paid > $totals['total'] + 0.01) {
            throw new HttpException(422, 'Amount received cannot exceed the bill total.');
        }
        if (!$isEmi && $mode !== 'credit' && $paid < $totals['total'] - 0.01) {
            throw new HttpException(422, 'Amount received is less than the bill total. Choose Credit or EMI.');
        }
        if ($isEmi) {
            $mode = 'emi';
            if (empty($data['finance_company_id'])) {
                throw new HttpException(422, 'Choose a finance company for an EMI sale.');
            }
            if ((int) ($data['emi_months'] ?? 0) < 1) {
                throw new HttpException(422, 'EMI tenure must be at least one month.');
            }
            $paid = round((float) ($data['emi_down_payment'] ?? 0.0), 2);
        }

        $customerId = !empty($data['customer_id']) ? (int) $data['customer_id'] : null;

        return Database::transaction(static function () use (
            $lines, $totals, $billDiscount, $customerId, $paid, $mode, $isEmi, $data, $saleDate, $userId
        ): array {
            $invoiceNo = Sequences::next('sale', 'INV');

            $saleId = Database::insert(
                'INSERT INTO sales
                   (invoice_no, customer_id, sale_date, subtotal, discount, gst_total, total,
                    paid_amount, payment_mode, status, is_emi, finance_company_id,
                    emi_down_payment, emi_months, emi_amount, notes, created_by)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $invoiceNo,
                    $customerId,
                    $saleDate,
                    $totals['subtotal'],
                    $totals['discount'],
                    $totals['gst_total'],
                    $totals['total'],
                    $paid,
                    $mode,
                    'completed',
                    $isEmi ? 1 : 0,
                    $isEmi ? (int) $data['finance_company_id'] : null,
                    $isEmi ? $paid : 0.0,
                    $isEmi ? (int) ($data['emi_months'] ?? 0) : 0,
                    $isEmi ? round((float) ($data['emi_amount'] ?? 0.0), 2) : 0.0,
                    $data['notes'] ?? null,
                    $userId,
                ]
            );

            foreach ($totals['lines'] as $index => $line) {
                $chosenUnit = $lines[$index]['stock_unit_id'] ?? null;

                if ($chosenUnit !== null && $chosenUnit !== '') {
                    // The till picked a specific IMEI.
                    $unit = Database::first(
                        "SELECT * FROM stock_units WHERE id = ? AND product_id = ? AND status = 'in_stock' FOR UPDATE",
                        [(int) $chosenUnit, $line['product_id']]
                    );
                    if ($unit === null) {
                        throw new HttpException(409, 'An IMEI in this bill is no longer available.');
                    }
                    $unitIds = [(int) $unit['id']];
                } else {
                    $units = Inventory::reserveUnits($line['product_id'], $line['qty']);
                    $unitIds = array_map(static fn (array $u): int => (int) $u['id'], $units);
                }

                Database::insert(
                    'INSERT INTO sale_items
                       (sale_id, product_id, stock_unit_id, description, qty, unit_price,
                        discount, gst_rate, line_total)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
                    [
                        $saleId,
                        $line['product_id'],
                        $unitIds[0] ?? null,
                        $line['description'],
                        $line['qty'],
                        $line['unit_price'],
                        $line['discount'],
                        $line['gst_rate'],
                        $line['line_total'],
                    ]
                );

                foreach ($unitIds as $unitId) {
                    Inventory::sellUnit($unitId, $saleId);
                }

                // Accessories (and a parallel audit trail for handsets).
                Inventory::move(
                    $line['product_id'],
                    -$line['qty'],
                    'sale',
                    'sale',
                    $saleId,
                    $unitIds[0] ?? null,
                    'Invoice ' . $invoiceNo,
                    $userId
                );
            }

            if ($paid > 0) {
                Database::execute(
                    'INSERT INTO payments (party_type, party_id, sale_id, amount, method, paid_at, created_by)
                     VALUES (?, ?, ?, ?, ?, NOW(), ?)',
                    [
                        'customer',
                        $customerId ?? 0,
                        $saleId,
                        $paid,
                        $mode === 'emi' ? 'cash' : self::paymentMethod($mode),
                        $userId,
                    ]
                );
            }

            Activity::record($userId, 'sale.create', 'sale', $saleId, 'Invoice ' . $invoiceNo . ' · ' . money($totals['total']));

            return ['id' => $saleId, 'invoice_no' => $invoiceNo, 'total' => $totals['total']];
        });
    }

    /**
     * Cancel a sale: restock every unit, reverse accessory quantities, mark
     * the bill cancelled. Refunds are recorded, not silently dropped.
     */
    public static function cancel(int $saleId, int $userId, string $reason = ''): void
    {
        Database::transaction(static function () use ($saleId, $userId, $reason): void {
            $sale = Database::first('SELECT * FROM sales WHERE id = ? FOR UPDATE', [$saleId]);
            if ($sale === null) {
                throw new HttpException(404, 'Invoice not found.');
            }
            if ($sale['status'] === 'cancelled') {
                throw new HttpException(409, 'That invoice is already cancelled.');
            }

            $items = Database::select('SELECT * FROM sale_items WHERE sale_id = ?', [$saleId]);
            foreach ($items as $item) {
                if (!empty($item['stock_unit_id'])) {
                    Inventory::returnUnit((int) $item['stock_unit_id']);
                }
                Inventory::move(
                    (int) $item['product_id'],
                    (int) $item['qty'],
                    'return',
                    'sale',
                    $saleId,
                    $item['stock_unit_id'] !== null ? (int) $item['stock_unit_id'] : null,
                    'Cancelled ' . $sale['invoice_no'],
                    $userId
                );
            }

            Database::execute("UPDATE sales SET status = 'cancelled' WHERE id = ?", [$saleId]);

            if ((float) $sale['paid_amount'] > 0) {
                Database::execute(
                    'INSERT INTO payments (party_type, party_id, sale_id, amount, method, reference, paid_at, created_by)
                     VALUES (?, ?, ?, ?, ?, ?, NOW(), ?)',
                    [
                        'customer',
                        (int) ($sale['customer_id'] ?? 0),
                        $saleId,
                        -(float) $sale['paid_amount'],
                        'cash',
                        'Refund on cancellation',
                        $userId,
                    ]
                );
            }

            Activity::record(
                $userId,
                'sale.cancel',
                'sale',
                $saleId,
                'Cancelled ' . $sale['invoice_no'] . ($reason !== '' ? ' · ' . $reason : '')
            );
        });
    }

    /**
     * Partial or full return against an invoice.
     *
     * @param array<int, int> $quantities sale_item_id => qty to return
     */
    public static function createReturn(int $saleId, array $quantities, int $userId, string $reason = ''): array
    {
        return Database::transaction(static function () use ($saleId, $quantities, $userId, $reason): array {
            $sale = Database::first('SELECT * FROM sales WHERE id = ? FOR UPDATE', [$saleId]);
            if ($sale === null) {
                throw new HttpException(404, 'Invoice not found.');
            }
            if ($sale['status'] === 'cancelled') {
                throw new HttpException(409, 'Cancelled invoices cannot be returned.');
            }

            $alreadyReturned = [];
            foreach (Database::select(
                'SELECT sri.sale_item_id, SUM(sri.qty) qty
                   FROM sale_return_items sri
                   JOIN sale_returns sr ON sr.id = sri.return_id
                  WHERE sr.sale_id = ?
                  GROUP BY sri.sale_item_id',
                [$saleId]
            ) as $row) {
                $alreadyReturned[(int) $row['sale_item_id']] = (int) $row['qty'];
            }

            $refund = 0.0;
            $linesToReturn = [];
            foreach (Database::select('SELECT * FROM sale_items WHERE sale_id = ?', [$saleId]) as $item) {
                $itemId = (int) $item['id'];
                $wanted = (int) ($quantities[$itemId] ?? 0);
                if ($wanted < 1) {
                    continue;
                }
                $available = (int) $item['qty'] - ($alreadyReturned[$itemId] ?? 0);
                if ($wanted > $available) {
                    throw new HttpException(
                        422,
                        'Only ' . $available . ' more unit(s) can be returned on that line.'
                    );
                }
                $perUnit = (float) $item['line_total'] / max(1, (int) $item['qty']);
                $refund += $perUnit * $wanted;
                $linesToReturn[] = ['item' => $item, 'qty' => $wanted, 'amount' => round($perUnit * $wanted, 2)];
            }

            if ($linesToReturn === []) {
                throw new HttpException(422, 'Choose at least one item to return.');
            }

            $returnNo = Sequences::next('sale_return', 'RET');
            $returnId = Database::insert(
                'INSERT INTO sale_returns (return_no, sale_id, return_date, reason, refund_amount, restock, created_by)
                 VALUES (?, ?, CURDATE(), ?, ?, 1, ?)',
                [$returnNo, $saleId, $reason !== '' ? $reason : null, round($refund, 2), $userId]
            );

            foreach ($linesToReturn as $line) {
                /** @var array<string, mixed> $item */
                $item = $line['item'];
                Database::execute(
                    'INSERT INTO sale_return_items (return_id, sale_item_id, qty, amount) VALUES (?, ?, ?, ?)',
                    [$returnId, (int) $item['id'], $line['qty'], $line['amount']]
                );

                if (!empty($item['stock_unit_id'])) {
                    Inventory::returnUnit((int) $item['stock_unit_id'], 'returned');
                }
                Inventory::move(
                    (int) $item['product_id'],
                    $line['qty'],
                    'return',
                    'return',
                    $returnId,
                    $item['stock_unit_id'] !== null ? (int) $item['stock_unit_id'] : null,
                    'Return ' . $returnNo,
                    $userId
                );
            }

            // Mark fully returned bills.
            $totalQty = (int) Database::scalar('SELECT SUM(qty) FROM sale_items WHERE sale_id = ?', [$saleId]);
            $returnedQty = (int) Database::scalar(
                'SELECT COALESCE(SUM(sri.qty), 0)
                   FROM sale_return_items sri
                   JOIN sale_returns sr ON sr.id = sri.return_id
                  WHERE sr.sale_id = ?',
                [$saleId]
            );
            if ($returnedQty >= $totalQty) {
                Database::execute("UPDATE sales SET status = 'returned' WHERE id = ?", [$saleId]);
            }

            Activity::record($userId, 'sale.return', 'sale', $saleId, 'Return ' . $returnNo . ' · ' . money($refund));

            return ['return_no' => $returnNo, 'refund' => round($refund, 2)];
        });
    }

    public static function find(int $id): ?array
    {
        return Database::first(
            'SELECT s.*, c.name customer_name, c.phone customer_phone, c.address customer_address,
                    c.gstin customer_gstin, u.name cashier_name, f.name finance_name
               FROM sales s
               LEFT JOIN customers c ON c.id = s.customer_id
               LEFT JOIN users u ON u.id = s.created_by
               LEFT JOIN finance_companies f ON f.id = s.finance_company_id
              WHERE s.id = ?',
            [$id]
        );
    }

    /** @return list<array<string, mixed>> */
    public static function items(int $saleId): array
    {
        return Database::select(
            'SELECT si.*, p.name product_name, p.sku, su.imei1, su.imei2
               FROM sale_items si
               JOIN products p ON p.id = si.product_id
               LEFT JOIN stock_units su ON su.id = si.stock_unit_id
              WHERE si.sale_id = ?
              ORDER BY si.id',
            [$saleId]
        );
    }

    /** @return list<array<string, mixed>> */
    public static function payments(int $saleId): array
    {
        return Database::select(
            'SELECT * FROM payments WHERE sale_id = ? ORDER BY paid_at, id',
            [$saleId]
        );
    }

    /** @return list<array<string, mixed>> */
    public static function returns(int $saleId): array
    {
        return Database::select(
            'SELECT * FROM sale_returns WHERE sale_id = ? ORDER BY id DESC',
            [$saleId]
        );
    }

    /**
     * Paginated invoice list with filters.
     *
     * @param array{q?:string,status?:string,from?:string,to?:string,mode?:string} $filters
     * @return array{rows:list<array<string,mixed>>, total:int, page:int, pages:int}
     */
    public static function paginate(array $filters, int $page = 1, int $perPage = 20): array
    {
        $where = ['1 = 1'];
        $params = [];

        if (($filters['q'] ?? '') !== '') {
            $where[] = '(s.invoice_no LIKE ? OR c.name LIKE ? OR c.phone LIKE ?)';
            $term = '%' . $filters['q'] . '%';
            array_push($params, $term, $term, $term);
        }
        if (($filters['status'] ?? '') !== '') {
            $where[] = 's.status = ?';
            $params[] = $filters['status'];
        }
        if (($filters['mode'] ?? '') !== '') {
            $where[] = 's.payment_mode = ?';
            $params[] = $filters['mode'];
        }
        if (($filters['from'] ?? '') !== '') {
            $where[] = 's.sale_date >= ?';
            $params[] = $filters['from'];
        }
        if (($filters['to'] ?? '') !== '') {
            $where[] = 's.sale_date <= ?';
            $params[] = $filters['to'];
        }

        $whereSql = implode(' AND ', $where);
        $total = (int) Database::scalar(
            "SELECT COUNT(*) FROM sales s LEFT JOIN customers c ON c.id = s.customer_id WHERE $whereSql",
            $params
        );

        $page = max(1, $page);
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $pages);
        $offset = ($page - 1) * $perPage;

        $rows = Database::select(
            "SELECT s.*, c.name customer_name, c.phone customer_phone, u.name cashier_name,
                    (SELECT COALESCE(SUM(amount), 0) FROM payments p WHERE p.sale_id = s.id AND p.amount > 0) collected
               FROM sales s
               LEFT JOIN customers c ON c.id = s.customer_id
               LEFT JOIN users u ON u.id = s.created_by
              WHERE $whereSql
              ORDER BY s.id DESC
              LIMIT $perPage OFFSET $offset",
            $params
        );

        return ['rows' => $rows, 'total' => $total, 'page' => $page, 'pages' => $pages];
    }

    private static function paymentMethod(string $mode): string
    {
        return match ($mode) {
            'upi'   => 'upi',
            'card'  => 'card',
            'bank'  => 'bank',
            'credit' => 'cash',
            default => 'cash',
        };
    }

    private static function validDate(mixed $value): string
    {
        $date = is_string($value) && $value !== '' ? $value : date('Y-m-d');
        $ts = strtotime($date);
        if ($ts === false) {
            throw new HttpException(422, 'That sale date is not a valid date.');
        }
        return date('Y-m-d', $ts);
    }
}
