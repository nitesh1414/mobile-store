<?php
declare(strict_types=1);

namespace MobiStock\Controllers;

use MobiStock\Core\Database;
use MobiStock\Core\Auth;
use MobiStock\Core\HttpException;
use MobiStock\Core\Response;
use MobiStock\Core\Session;
use MobiStock\Http\Controller;
use MobiStock\Services\Inventory;
use MobiStock\Services\Sales;

/**
 * Point of sale: the counter screen.
 *
 * The page is server-rendered; a little vanilla JS handles the cart and posts
 * a JSON line list back here. Stock checks happen inside the sales
 * transaction, so the figures on screen are only a hint -- the database has
 * the final say.
 */
final class PosController extends Controller
{
    public function index(): Response
    {
        // Product search is served to the same route as JSON.
        if ($this->request->has('ajax') || $this->request->wantsJson()) {
            return $this->search((string) $this->request->input('q', ''));
        }

        $customers = Database::select(
            'SELECT id, name, phone FROM customers WHERE is_active = 1 ORDER BY name'
        );

        $finance = Database::select(
            'SELECT id, name, interest, tenure_max FROM finance_companies WHERE is_active = 1 ORDER BY name'
        );

        $today = Database::first(
            "SELECT COUNT(*) invoices, COALESCE(SUM(total), 0) revenue
               FROM sales WHERE sale_date = CURDATE() AND status <> 'cancelled'"
        );

        return $this->view('pos/index', [
            'title'     => 'Point of sale',
            'customers' => $customers,
            'finance'   => $finance,
            'today'     => $today,
            'nextInvoice' => 'INV-' . str_pad((string) \MobiStock\Services\Sequences::peek('sale'), 5, '0', STR_PAD_LEFT),
        ]);
    }

    /** JSON: matching in-stock products. */
    private function search(string $term): Response
    {
        $term = trim($term);
        if ($term === '') {
            return $this->json(['products' => []]);
        }

        $like = '%' . $term . '%';
        $rows = Database::select(
            "SELECT p.id, p.sku, p.name, p.tracking, p.sale_price, p.gst_rate,
                    COALESCE(v.stock, 0) AS stock, b.name AS brand
               FROM products p
               LEFT JOIN v_product_stock v ON v.product_id = p.id
               LEFT JOIN brands b ON b.id = p.brand_id
              WHERE p.is_active = 1
                AND (p.name LIKE ? OR p.sku LIKE ? OR b.name LIKE ?)
              ORDER BY (p.sku = ?) DESC, v.stock DESC, p.name
              LIMIT 24",
            [$like, $like, $like, $term]
        );

        // The compatibility view exposes stock as a string; normalise for JS.
        foreach ($rows as &$row) {
            $row['id'] = (int) $row['id'];
            $row['stock'] = (int) $row['stock'];
            $row['sale_price'] = (float) $row['sale_price'];
            $row['gst_rate'] = (float) $row['gst_rate'];
        }
        unset($row);

        return $this->json(['products' => $rows]);
    }

    /** JSON: IMEI units available for a product (used when a handset is picked). */
    public function units(): Response
    {
        $productId = $this->request->int('product_id');
        $units = Inventory::availableUnits($productId);

        return $this->json(['units' => array_map(
            static fn (array $u): array => [
                'id' => (int) $u['id'],
                'imei1' => $u['imei1'],
                'imei2' => $u['imei2'],
            ],
            $units
        )]);
    }

    /** JSON: customer search for the picker. */
    public function customers(): Response
    {
        $term = '%' . $this->request->string('q') . '%';
        $rows = Database::select(
            'SELECT id, name, phone FROM customers
              WHERE is_active = 1 AND (name LIKE ? OR phone LIKE ?)
              ORDER BY name LIMIT 20',
            [$term, $term]
        );
        return $this->json(['customers' => $rows]);
    }

    /**
     * Check out the cart.
     */
    public function checkout(): Response
    {
        $this->verifyCsrf();

        $raw = (string) $this->request->input('items_json', '[]');
        $lines = json_decode($raw, true);
        if (!is_array($lines) || $lines === []) {
            if ($this->request->wantsJson() || str_contains($this->request->header('Accept'), 'json')) {
                return $this->json(['ok' => false, 'error' => 'The cart is empty.'], 422);
            }
            return $this->redirect('/pos', 'The cart is empty.', 'error');
        }

        $paymentMode = $this->request->string('payment_mode', 'cash');
        $isEmi = $paymentMode === 'emi';
        $paid = $this->request->float('paid_amount');

        try {
            $sale = Sales::create([
                'customer_id'       => $this->request->int('customer_id') ?: null,
                'lines'             => array_map(
                    static fn (array $line): array => [
                        'product_id'    => (int) ($line['product_id'] ?? 0),
                        'stock_unit_id' => isset($line['stock_unit_id']) && $line['stock_unit_id'] !== null
                            ? (int) $line['stock_unit_id'] : null,
                        'qty'           => (int) ($line['qty'] ?? 1),
                        'unit_price'    => (float) ($line['unit_price'] ?? 0),
                        'discount'      => (float) ($line['discount'] ?? 0),
                        'gst_rate'      => (float) ($line['gst_rate'] ?? 0),
                    ],
                    array_values($lines)
                ),
                'discount'          => $this->request->float('bill_discount'),
                'paid_amount'       => $paid,
                'payment_mode'      => $paymentMode,
                'is_emi'            => $isEmi,
                'finance_company_id' => $isEmi ? $this->request->int('finance_company_id') : null,
                'emi_down_payment'  => $isEmi ? $paid : 0.0,
                'emi_months'        => $this->request->int('emi_months'),
                'emi_amount'        => $this->request->float('emi_amount'),
                'notes'             => $this->request->string('notes') ?: null,
            ], Auth::id());
        } catch (HttpException $e) {
            if ($this->request->wantsJson()) {
                return $this->json(['ok' => false, 'error' => $e->getMessage()], $e->status);
            }
            return $this->redirect('/pos', $e->getMessage(), 'error');
        }

        Session::flash('success', 'Invoice ' . $sale['invoice_no'] . ' saved · ' . money($sale['total']));

        return $this->redirect('/sales/' . $sale['id'] . '/invoice?created=1');
    }
}
