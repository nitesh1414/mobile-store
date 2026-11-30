<?php
declare(strict_types=1);

namespace MobiStock\Services;

use MobiStock\Core\Database;
use MobiStock\Core\HttpException;

/**
 * Purchases: stock in.
 *
 * Handset lines carry a list of IMEIs; each becomes a stock_units row.
 * Accessory lines increase the quantity ledger.
 */
final class Purchases
{
    /**
     * @param array{
     *   supplier_id:int, bill_no?:string, bill_date?:string, notes?:string,
     *   paid_amount?:float,
     *   lines: list<array{product_id:int, qty:int, unit_cost:float, gst_rate:float, imeis?:list<string>}>
     * } $data
     * @return array{id:int, bill_no:string, total:float}
     */
    public static function create(array $data, int $userId): array
    {
        $lines = $data['lines'] ?? [];
        if ($lines === []) {
            throw new HttpException(422, 'Add at least one item to the purchase.');
        }
        $supplierId = (int) ($data['supplier_id'] ?? 0);
        if ($supplierId < 1) {
            throw new HttpException(422, 'Choose a supplier.');
        }

        $billDate = date('Y-m-d', strtotime((string) ($data['bill_date'] ?? 'today')) ?: time());

        return Database::transaction(static function () use ($lines, $supplierId, $billDate, $data, $userId): array {
            $billNo = trim((string) ($data['bill_no'] ?? ''));
            if ($billNo === '') {
                $billNo = Sequences::next('purchase', 'PUR');
            }

            // Resolve products and compute money first.
            $subtotal = 0.0;
            $gst = 0.0;
            $resolved = [];
            foreach ($lines as $line) {
                $productId = (int) ($line['product_id'] ?? 0);
                $product = Database::first('SELECT * FROM products WHERE id = ?', [$productId]);
                if ($product === null) {
                    throw new HttpException(422, 'A product on this bill no longer exists.');
                }
                $qty = max(1, (int) ($line['qty'] ?? 1));
                $cost = max(0.0, (float) ($line['unit_cost'] ?? 0.0));
                $rate = max(0.0, (float) ($line['gst_rate'] ?? $product['gst_rate']));

                $imeis = array_values(array_filter(array_map(
                    static fn ($v): string => trim((string) $v),
                    (array) ($line['imeis'] ?? [])
                ), static fn (string $v): bool => $v !== ''));

                if ($product['tracking'] === 'imei') {
                    if (count($imeis) !== $qty) {
                        throw new HttpException(
                            422,
                            'Enter one IMEI per unit for ' . $product['name'] . ' (expected ' . $qty . ').'
                        );
                    }
                    foreach ($imeis as $imei) {
                        if (!preg_match('/^\d{14,17}$/', $imei)) {
                            throw new HttpException(422, 'IMEI "' . $imei . '" must be 14-17 digits.');
                        }
                        $exists = Database::scalar('SELECT id FROM stock_units WHERE imei1 = ?', [$imei]);
                        if ($exists !== null) {
                            throw new HttpException(422, 'IMEI ' . $imei . ' is already in the system.');
                        }
                    }
                } else {
                    $imeis = [];
                }

                $gross = $cost * $qty;
                $lineGst = $rate > 0 ? $gross - ($gross / (1 + $rate / 100)) : 0.0;
                $subtotal += $gross;
                $gst += $lineGst;
                $resolved[] = [
                    'product' => $product,
                    'qty' => $qty,
                    'cost' => $cost,
                    'rate' => $rate,
                    'total' => round($gross, 2),
                    'imeis' => $imeis,
                ];
            }

            $total = round($subtotal, 2);
            $paid = round(max(0.0, (float) ($data['paid_amount'] ?? 0.0)), 2);
            if ($paid > $total + 0.01) {
                throw new HttpException(422, 'Amount paid cannot exceed the bill total.');
            }
            $status = match (true) {
                $paid <= 0.0 => 'open',
                $paid < $total - 0.01 => 'partial',
                default => 'paid',
            };

            $purchaseId = Database::insert(
                'INSERT INTO purchases
                   (bill_no, supplier_id, bill_date, subtotal, gst_total, total, paid_amount, status, notes, created_by)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $billNo,
                    $supplierId,
                    $billDate,
                    round($subtotal, 2),
                    round($gst, 2),
                    $total,
                    $paid,
                    $status,
                    $data['notes'] ?? null,
                    $userId,
                ]
            );

            foreach ($resolved as $line) {
                /** @var array<string, mixed> $product */
                $product = $line['product'];
                Database::execute(
                    'INSERT INTO purchase_items (purchase_id, product_id, qty, unit_cost, gst_rate, line_total)
                     VALUES (?, ?, ?, ?, ?, ?)',
                    [$purchaseId, (int) $product['id'], $line['qty'], $line['cost'], $line['rate'], $line['total']]
                );

                if ($product['tracking'] === 'imei') {
                    foreach ($line['imeis'] as $imei) {
                        $unitId = Database::insert(
                            "INSERT INTO stock_units (product_id, imei1, purchase_id, cost_price, status, received_at)
                             VALUES (?, ?, ?, ?, 'in_stock', NOW())",
                            [(int) $product['id'], $imei, $purchaseId, $line['cost']]
                        );
                        Inventory::move(
                            (int) $product['id'],
                            1,
                            'purchase',
                            'purchase',
                            $purchaseId,
                            $unitId,
                            'Bill ' . $billNo,
                            $userId
                        );
                    }
                } else {
                    Inventory::move(
                        (int) $product['id'],
                        $line['qty'],
                        'purchase',
                        'purchase',
                        $purchaseId,
                        null,
                        'Bill ' . $billNo,
                        $userId
                    );
                }

                // Keep the catalogue cost current (latest landed cost).
                Database::execute(
                    'UPDATE products SET cost_price = ? WHERE id = ?',
                    [$line['cost'], (int) $product['id']]
                );
            }

            if ($paid > 0) {
                Database::execute(
                    'INSERT INTO payments (party_type, party_id, purchase_id, amount, method, paid_at, created_by)
                     VALUES (?, ?, ?, ?, ?, NOW(), ?)',
                    ['supplier', $supplierId, $purchaseId, $paid, 'cash', $userId]
                );
            }

            Activity::record($userId, 'purchase.create', 'purchase', $purchaseId, 'Bill ' . $billNo . ' · ' . money($total));

            return ['id' => $purchaseId, 'bill_no' => $billNo, 'total' => $total];
        });
    }

    /** Cancel a purchase and remove the stock it brought in. */
    public static function cancel(int $purchaseId, int $userId, string $reason = ''): void
    {
        Database::transaction(static function () use ($purchaseId, $userId, $reason): void {
            $purchase = Database::first('SELECT * FROM purchases WHERE id = ? FOR UPDATE', [$purchaseId]);
            if ($purchase === null) {
                throw new HttpException(404, 'Purchase not found.');
            }
            if ($purchase['status'] === 'cancelled') {
                throw new HttpException(409, 'That purchase is already cancelled.');
            }

            $sold = (int) Database::scalar(
                "SELECT COUNT(*) FROM stock_units WHERE purchase_id = ? AND status <> 'in_stock'",
                [$purchaseId]
            );
            if ($sold > 0) {
                throw new HttpException(
                    409,
                    'Units from this purchase have already been sold or returned; it cannot be cancelled.'
                );
            }

            foreach (Database::select('SELECT * FROM purchase_items WHERE purchase_id = ?', [$purchaseId]) as $item) {
                $tracking = (string) Database::scalar(
                    'SELECT tracking FROM products WHERE id = ?',
                    [(int) $item['product_id']]
                );
                if ($tracking === 'imei') {
                    Database::execute(
                        "DELETE FROM stock_units WHERE purchase_id = ? AND product_id = ? AND status = 'in_stock'",
                        [$purchaseId, (int) $item['product_id']]
                    );
                }
                Inventory::move(
                    (int) $item['product_id'],
                    -(int) $item['qty'],
                    'adjustment',
                    'purchase',
                    $purchaseId,
                    null,
                    'Cancelled purchase ' . $purchase['bill_no'],
                    $userId
                );
            }

            Database::execute("UPDATE purchases SET status = 'cancelled' WHERE id = ?", [$purchaseId]);
            Activity::record(
                $userId,
                'purchase.cancel',
                'purchase',
                $purchaseId,
                'Cancelled ' . $purchase['bill_no'] . ($reason !== '' ? ' · ' . $reason : '')
            );
        });
    }

    public static function find(int $id): ?array
    {
        return Database::first(
            'SELECT p.*, s.name supplier_name, s.phone supplier_phone, s.gstin supplier_gstin,
                    s.address supplier_address, u.name created_by_name
               FROM purchases p
               JOIN suppliers s ON s.id = p.supplier_id
               LEFT JOIN users u ON u.id = p.created_by
              WHERE p.id = ?',
            [$id]
        );
    }

    /** @return list<array<string, mixed>> */
    public static function items(int $purchaseId): array
    {
        return Database::select(
            'SELECT pi.*, pr.name product_name, pr.sku, pr.tracking
               FROM purchase_items pi
               JOIN products pr ON pr.id = pi.product_id
              WHERE pi.purchase_id = ?
              ORDER BY pi.id',
            [$purchaseId]
        );
    }

    /** @return list<array<string, mixed>> */
    public static function unitsFor(int $purchaseId): array
    {
        return Database::select(
            'SELECT su.*, p.name product_name
               FROM stock_units su JOIN products p ON p.id = su.product_id
              WHERE su.purchase_id = ? ORDER BY su.id',
            [$purchaseId]
        );
    }

    /**
     * @return array{rows:list<array<string,mixed>>, total:int, page:int, pages:int}
     */
    public static function paginate(array $filters, int $page = 1, int $perPage = 20): array
    {
        $where = ['1 = 1'];
        $params = [];
        if (($filters['q'] ?? '') !== '') {
            $where[] = '(p.bill_no LIKE ? OR s.name LIKE ?)';
            $term = '%' . $filters['q'] . '%';
            array_push($params, $term, $term);
        }
        if (($filters['status'] ?? '') !== '') {
            $where[] = 'p.status = ?';
            $params[] = $filters['status'];
        }
        if (($filters['from'] ?? '') !== '') {
            $where[] = 'p.bill_date >= ?';
            $params[] = $filters['from'];
        }
        if (($filters['to'] ?? '') !== '') {
            $where[] = 'p.bill_date <= ?';
            $params[] = $filters['to'];
        }
        $whereSql = implode(' AND ', $where);

        $total = (int) Database::scalar(
            "SELECT COUNT(*) FROM purchases p JOIN suppliers s ON s.id = p.supplier_id WHERE $whereSql",
            $params
        );
        $page = max(1, $page);
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $pages);
        $offset = ($page - 1) * $perPage;

        $rows = Database::select(
            "SELECT p.*, s.name supplier_name
               FROM purchases p JOIN suppliers s ON s.id = p.supplier_id
              WHERE $whereSql
              ORDER BY p.id DESC
              LIMIT $perPage OFFSET $offset",
            $params
        );

        return ['rows' => $rows, 'total' => $total, 'page' => $page, 'pages' => $pages];
    }
}
