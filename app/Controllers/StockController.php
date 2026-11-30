<?php
declare(strict_types=1);

namespace MobiStock\Controllers;

use MobiStock\Core\Auth;
use MobiStock\Core\Database;
use MobiStock\Core\HttpException;
use MobiStock\Core\Response;
use MobiStock\Core\Validate;
use MobiStock\Http\Controller;
use MobiStock\Services\Activity;
use MobiStock\Services\Inventory;

/**
 * Stock control: what is on the shelf, which IMEIs are where, every movement,
 * and manual adjustments with a reason.
 */
final class StockController extends Controller
{
    public function index(): Response
    {
        $rows = Database::select(
            "SELECT p.id, p.name, p.sku, p.tracking, p.low_stock_at, p.cost_price, p.sale_price,
                    COALESCE(v.stock, 0) stock, COALESCE(v.is_low, 0) is_low, b.name brand_name
               FROM products p
               LEFT JOIN v_product_stock v ON v.product_id = p.id
               LEFT JOIN brands b ON b.id = p.brand_id
              WHERE p.is_active = 1
              ORDER BY is_low DESC, stock ASC, p.name"
        );

        $totals = Database::first(
            // Aliases are back-quoted: "out" is a reserved word in MySQL and
            // MariaDB, and an unquoted one is a syntax error there (SQLite
            // accepts it, which is how this reached a real server).
            'SELECT COUNT(*) `products`,
                    SUM(CASE WHEN COALESCE(v.stock,0) <= p.low_stock_at THEN 1 ELSE 0 END) `low`,
                    SUM(CASE WHEN COALESCE(v.stock,0) = 0 THEN 1 ELSE 0 END) `out`,
                    SUM(COALESCE(v.stock,0) * p.cost_price) `value`,
                    SUM(CASE WHEN p.tracking = ? THEN COALESCE(v.stock,0) ELSE 0 END) `handsets`
               FROM products p LEFT JOIN v_product_stock v ON v.product_id = p.id
              WHERE p.is_active = 1',
            ['imei']
        );

        return $this->view('stock/index', [
            'title'  => 'Stock',
            'rows'   => $rows,
            'totals' => $totals,
        ]);
    }

    /** Every IMEI with its lifecycle state, searchable. */
    public function units(): Response
    {
        $q = $this->request->string('q');
        $status = $this->request->string('status');
        $productId = $this->request->int('product');

        $where = ['1 = 1'];
        $params = [];
        if ($q !== '') {
            $where[] = '(u.imei1 LIKE ? OR u.serial_no LIKE ? OR p.name LIKE ?)';
            $like = '%' . $q . '%';
            array_push($params, $like, $like, $like);
        }
        if ($status !== '') {
            $where[] = 'u.status = ?';
            $params[] = $status;
        }
        if ($productId > 0) {
            $where[] = 'u.product_id = ?';
            $params[] = $productId;
        }
        $whereSql = implode(' AND ', $where);

        $page = max(1, $this->request->int('page', 1));
        $perPage = 30;
        $total = (int) Database::scalar(
            "SELECT COUNT(*) FROM stock_units u JOIN products p ON p.id = u.product_id WHERE $whereSql",
            $params
        );
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $pages);
        $offset = ($page - 1) * $perPage;

        $units = Database::select(
            "SELECT u.*, p.name product_name, p.sku, s.invoice_no, pu.bill_no
               FROM stock_units u
               JOIN products p ON p.id = u.product_id
               LEFT JOIN sales s ON s.id = u.sale_id
               LEFT JOIN purchases pu ON pu.id = u.purchase_id
              WHERE $whereSql
              ORDER BY u.id DESC
              LIMIT $perPage OFFSET $offset",
            $params
        );

        return $this->view('stock/units', [
            'title'    => 'Handsets & IMEIs',
            'units'    => $units,
            'q'        => $q,
            'status'   => $status,
            'productId' => $productId,
            'products' => Database::select("SELECT id, name FROM products WHERE tracking = 'imei' ORDER BY name"),
            'counts'   => Database::first(
                "SELECT SUM(status = 'in_stock') in_stock, SUM(status = 'sold') sold,
                        SUM(status = 'returned') returned, SUM(status = 'damaged') damaged
                   FROM stock_units"
            ),
            'page'  => $page,
            'pages' => $pages,
            'total' => $total,
        ]);
    }

    /** The accessory ledger plus handset receipts and sales in one stream. */
    public function movements(): Response
    {
        $q = $this->request->string('q');
        $reason = $this->request->string('reason');
        $productId = $this->request->int('product');

        $where = ['1 = 1'];
        $params = [];
        if ($q !== '') {
            $where[] = '(p.name LIKE ? OR u.imei1 LIKE ? OR m.note LIKE ?)';
            $like = '%' . $q . '%';
            array_push($params, $like, $like, $like);
        }
        if ($reason !== '') {
            $where[] = 'm.reason = ?';
            $params[] = $reason;
        }
        if ($productId > 0) {
            $where[] = 'm.product_id = ?';
            $params[] = $productId;
        }
        $whereSql = implode(' AND ', $where);

        $page = max(1, $this->request->int('page', 1));
        $perPage = 40;
        $total = (int) Database::scalar(
            "SELECT COUNT(*) FROM stock_movements m
               JOIN products p ON p.id = m.product_id
               LEFT JOIN stock_units u ON u.id = m.stock_unit_id
              WHERE $whereSql",
            $params
        );
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $pages);
        $offset = ($page - 1) * $perPage;

        $movements = Database::select(
            "SELECT m.*, p.name product_name, p.sku, u.imei1, us.name user_name
               FROM stock_movements m
               JOIN products p ON p.id = m.product_id
               LEFT JOIN stock_units u ON u.id = m.stock_unit_id
               LEFT JOIN users us ON us.id = m.created_by
              WHERE $whereSql
              ORDER BY m.id DESC
              LIMIT $perPage OFFSET $offset",
            $params
        );

        return $this->view('stock/movements', [
            'title'     => 'Stock movements',
            'movements' => $movements,
            'q'         => $q,
            'reason'    => $reason,
            'productId' => $productId,
            'products'  => Database::select('SELECT id, name FROM products ORDER BY name'),
            'page'      => $page,
            'pages'     => $pages,
            'total'     => $total,
        ]);
    }

    public function adjustForm(): Response
    {
        $productId = $this->request->int('product');

        return $this->view('stock/adjust', [
            'title'    => 'Adjust stock',
            'products' => Database::select(
                "SELECT p.id, p.name, p.sku, p.tracking, COALESCE(v.stock, 0) stock
                   FROM products p LEFT JOIN v_product_stock v ON v.product_id = p.id
                  WHERE p.is_active = 1 ORDER BY p.name"
            ),
            'preselect' => $productId,
        ]);
    }

    /**
     * Write an adjustment into the ledger. Quantity items take a signed delta;
     * an IMEI item takes a unit id so the individual phone changes state.
     */
    public function adjust(): Response
    {
        $this->verifyCsrf();

        $v = new Validate($this->request->post);
        $v->required('product_id', 'Product')
          ->required('reason', 'Reason');

        if ($v->fails()) {
            return $this->back($v->errors());
        }

        $productId = $this->request->int('product_id');
        $product = Database::first('SELECT * FROM products WHERE id = ?', [$productId]);
        if ($product === null) {
            throw new HttpException(404, 'That product does not exist.');
        }

        $reason = $this->request->string('reason', 'adjustment');
        $allowed = ['adjustment', 'damage', 'return', 'correction'];
        if (!in_array($reason, $allowed, true)) {
            $reason = 'adjustment';
        }
        $note = trim($this->request->string('note'));

        if ($product['tracking'] === 'imei') {
            $unitId = $this->request->int('stock_unit_id');
            $newStatus = $this->request->string('unit_status', 'damaged');
            $statuses = ['in_stock', 'damaged', 'reserved', 'returned'];
            if ($unitId < 1 || !in_array($newStatus, $statuses, true)) {
                return $this->back(['stock_unit_id' => 'Choose the handset and what happened to it.']);
            }

            $unit = Database::first('SELECT * FROM stock_units WHERE id = ? AND product_id = ?', [$unitId, $productId]);
            if ($unit === null) {
                throw new HttpException(404, 'That handset does not belong to this product.');
            }

            $wasInStock = $unit['status'] === 'in_stock';
            $nowInStock = $newStatus === 'in_stock';
            $delta = ($nowInStock ? 1 : 0) - ($wasInStock ? 1 : 0);

            Database::transaction(static function () use ($unitId, $newStatus, $delta, $productId, $reason, $note, $unit): void {
                Database::execute('UPDATE stock_units SET status = ? WHERE id = ?', [$newStatus, $unitId]);
                if ($delta !== 0) {
                    Inventory::move(
                        $productId,
                        $delta,
                        $reason === 'correction' ? 'adjustment' : $reason,
                        'stock_unit',
                        $unitId,
                        $note !== '' ? $note : 'IMEI ' . $unit['imei1'] . ' marked ' . str_replace('_', ' ', $newStatus),
                        Auth::id()
                    );
                }
            });

            Activity::record(Auth::id(), 'stock.adjust', 'stock_unit', $unitId,
                'IMEI ' . $unit['imei1'] . ' → ' . str_replace('_', ' ', $newStatus));

            return $this->redirect('/stock/units', 'Handset ' . $unit['imei1'] . ' marked ' . str_replace('_', ' ', $newStatus) . '.');
        }

        $delta = $this->request->int('qty_change');
        if ($delta === 0) {
            return $this->back(['qty_change' => 'Enter a non-zero adjustment (for example -2 for damage, 5 for a count correction).']);
        }

        $newStock = Inventory::onHand($productId) + $delta;
        if ($newStock < 0) {
            return $this->back(['qty_change' => 'That would take stock to ' . $newStock . '. Stock cannot be negative.']);
        }

        Database::transaction(static function () use ($productId, $delta, $reason, $note): void {
            Inventory::move(
                $productId,
                $delta,
                $reason === 'correction' ? 'adjustment' : $reason,
                'manual',
                null,
                null,
                $note !== '' ? $note : null,
                Auth::id()
            );
        });

        Activity::record(Auth::id(), 'stock.adjust', 'product', $productId,
            ($delta > 0 ? '+' : '') . $delta . ' · ' . $product['name']);

        return $this->redirect('/stock', 'Stock adjusted by ' . ($delta > 0 ? '+' : '') . $delta . '.');
    }

    /** Mark a handset damaged / available straight from the IMEI list. */
    public function unitStatus(array $params): Response
    {
        $this->verifyCsrf();

        $unitId = (int) ($params['id'] ?? 0);
        $status = $this->request->string('status');
        $allowed = ['in_stock', 'damaged', 'reserved', 'returned'];
        if (!in_array($status, $allowed, true)) {
            return $this->back(['status' => 'Unknown handset state.']);
        }

        $unit = Database::first('SELECT * FROM stock_units WHERE id = ?', [$unitId]);
        if ($unit === null) {
            throw new HttpException(404, 'That handset does not exist.');
        }
        if ($unit['status'] === 'sold') {
            return $this->back(['status' => 'A sold handset cannot change state. Return the invoice first.']);
        }

        $delta = ($status === 'in_stock' ? 1 : 0) - ($unit['status'] === 'in_stock' ? 1 : 0);

        Database::transaction(static function () use ($unit, $unitId, $status, $delta): void {
            Database::execute('UPDATE stock_units SET status = ? WHERE id = ?', [$status, $unitId]);
            if ($delta !== 0) {
                Inventory::move(
                    (int) $unit['product_id'],
                    $delta,
                    'adjustment',
                    'stock_unit',
                    $unitId,
                    'IMEI ' . $unit['imei1'] . ' marked ' . str_replace('_', ' ', $status),
                    Auth::id()
                );
            }
        });

        return $this->redirect('/stock/units?q=' . urlencode((string) $unit['imei1']), 'Handset updated.');
    }
}
