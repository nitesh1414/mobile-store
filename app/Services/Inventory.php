<?php
declare(strict_types=1);

namespace MobiStock\Services;

use MobiStock\Core\Database;
use MobiStock\Core\HttpException;

/**
 * Stock rules.
 *
 * Two tracking models, one source of truth:
 *   - IMEI handsets: one stock_units row per physical phone. Selling flips
 *     status to 'sold' and pins sale_id; stock is COUNT(status='in_stock').
 *   - Accessories: an append-only stock_movements ledger. Stock is SUM(qty_change).
 *
 * Nothing writes a mutable "qty" column, so stock cannot drift below zero or
 * out of sync with sales -- the legacy app's stock_avail table did exactly that.
 */
final class Inventory
{
    /**
     * Current stock for a product.
     */
    public static function onHand(int $productId): int
    {
        $tracking = (string) Database::scalar(
            'SELECT tracking FROM products WHERE id = ?',
            [$productId]
        );

        if ($tracking === 'imei') {
            return (int) Database::scalar(
                "SELECT COUNT(*) FROM stock_units WHERE product_id = ? AND status = 'in_stock'",
                [$productId]
            );
        }

        return (int) Database::scalar(
            'SELECT COALESCE(SUM(qty_change), 0) FROM stock_movements WHERE product_id = ?',
            [$productId]
        );
    }

    /**
     * Record a movement in the accessory ledger.
     */
    public static function move(
        int $productId,
        int $qtyChange,
        string $reason,
        ?string $refType = null,
        ?int $refId = null,
        ?int $stockUnitId = null,
        ?string $note = null,
        ?int $userId = null
    ): void {
        Database::execute(
            'INSERT INTO stock_movements
               (product_id, stock_unit_id, qty_change, reason, ref_type, ref_id, note, created_by)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            [$productId, $stockUnitId, $qtyChange, $reason, $refType, $refId, $note, $userId]
        );
    }

    /**
     * Assert that a product can satisfy a requested quantity, and return
     * the IMEI units that would be consumed.
     *
     * @return list<array<string, mixed>> stock_units rows (empty for accessories)
     */
    public static function reserveUnits(int $productId, int $qty): array
    {
        $product = Database::first('SELECT * FROM products WHERE id = ?', [$productId]);
        if ($product === null) {
            throw new HttpException(422, 'Product #' . $productId . ' does not exist.');
        }

        if ($product['tracking'] === 'imei') {
            $units = Database::select(
                "SELECT * FROM stock_units
                  WHERE product_id = ? AND status = 'in_stock'
                  ORDER BY id LIMIT " . max(1, $qty) . ' FOR UPDATE',
                [$productId]
            );
            if (count($units) < $qty) {
                throw new HttpException(
                    422,
                    'Only ' . count($units) . ' unit(s) of ' . $product['name'] . ' in stock.'
                );
            }
            return $units;
        }

        $available = self::onHand($productId);
        if ($available < $qty) {
            throw new HttpException(
                422,
                'Only ' . $available . ' unit(s) of ' . $product['name'] . ' in stock.'
            );
        }
        return [];
    }

    /**
     * Sell one IMEI unit: mark sold, stamp the sale. Throws if it was already
     * taken by a concurrent transaction.
     */
    public static function sellUnit(int $unitId, int $saleId): void
    {
        $changed = Database::execute(
            "UPDATE stock_units
                SET status = 'sold', sale_id = ?, sold_at = NOW()
              WHERE id = ? AND status = 'in_stock'",
            [$saleId, $unitId]
        );
        if ($changed !== 1) {
            throw new HttpException(409, 'That IMEI was sold by another till. Please refresh.');
        }
    }

    /** Put a unit back on the shelf (sale cancelled or returned). */
    public static function returnUnit(int $unitId, string $status = 'in_stock'): void
    {
        Database::execute(
            'UPDATE stock_units SET status = ?, sale_id = NULL, sold_at = NULL WHERE id = ?',
            [$status, $unitId]
        );
    }

    /**
     * Units available for a product, joined to their purchase for cost data.
     *
     * @return list<array<string, mixed>>
     */
    public static function availableUnits(int $productId, int $limit = 200): array
    {
        return Database::select(
            "SELECT su.id, su.imei1, su.imei2, su.cost_price, su.received_at
               FROM stock_units su
              WHERE su.product_id = ? AND su.status = 'in_stock'
              ORDER BY su.id ASC
              LIMIT " . max(1, $limit),
            [$productId]
        );
    }

    /**
     * Products at or below their low-stock threshold.
     *
     * @return list<array<string, mixed>>
     */
    public static function lowStock(int $limit = 50): array
    {
        return Database::select(
            'SELECT * FROM v_product_stock WHERE is_low = 1 ORDER BY stock ASC LIMIT ' . max(1, $limit)
        );
    }

    /**
     * Weighted average cost of the units currently in stock -- the basis for
     * margin reporting.
     */
    public static function averageCost(int $productId): float
    {
        $tracking = (string) Database::scalar('SELECT tracking FROM products WHERE id = ?', [$productId]);
        if ($tracking === 'imei') {
            $avg = Database::scalar(
                "SELECT AVG(cost_price) FROM stock_units WHERE product_id = ? AND status = 'in_stock'",
                [$productId]
            );
            if ($avg !== null) {
                return (float) $avg;
            }
        }
        $cost = Database::scalar('SELECT cost_price FROM products WHERE id = ?', [$productId]);
        return (float) ($cost ?? 0.0);
    }
}
