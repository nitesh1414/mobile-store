<?php
declare(strict_types=1);

namespace MobiStock\Controllers;

use MobiStock\Core\Auth;
use MobiStock\Core\Config;
use MobiStock\Core\Database;
use MobiStock\Core\HttpException;
use MobiStock\Core\Response;
use MobiStock\Core\Validate;
use MobiStock\Http\Controller;
use MobiStock\Services\Sales;

final class SaleController extends Controller
{
    public function index(): Response
    {
        $filters = [
            'q'      => $this->request->string('q'),
            'status' => $this->request->string('status'),
            'mode'   => $this->request->string('mode'),
            'from'   => $this->request->string('from'),
            'to'     => $this->request->string('to'),
        ];

        $result = Sales::paginate($filters, max(1, $this->request->int('page', 1)), 20);

        $summary = Database::first(
            "SELECT COUNT(*) c, COALESCE(SUM(total), 0) revenue, COALESCE(SUM(paid_amount), 0) collected
               FROM sales
              WHERE status <> 'cancelled'
                AND (? = '' OR sale_date >= ?)
                AND (? = '' OR sale_date <= ?)",
            [$filters['from'], $filters['from'], $filters['to'], $filters['to']]
        );

        return $this->view('sales/index', [
            'title'    => 'Sales',
            'filters'  => $filters,
            'sales'    => $result['rows'],
            'page'     => $result['page'],
            'pages'    => $result['pages'],
            'total'    => $result['total'],
            'summary'  => $summary,
            'basePath' => '/sales',
        ]);
    }

    /** Form to raise a bill without the POS screen (keyboard flow). */
    public function create(): Response
    {
        $products = Database::select(
            'SELECT p.id, p.sku, p.name, p.tracking, p.sale_price, p.gst_rate, COALESCE(v.stock, 0) stock
               FROM products p LEFT JOIN v_product_stock v ON v.product_id = p.id
              WHERE p.is_active = 1 ORDER BY p.name'
        );

        $customers = Database::select('SELECT id, name, phone FROM customers WHERE is_active = 1 ORDER BY name');

        return $this->view('sales/create', [
            'title'     => 'New sale',
            'products'  => $products,
            'customers' => $customers,
        ]);
    }

    public function store(): Response
    {
        $this->verifyCsrf();

        $lines = [];
        $productIds = $this->request->array('product_id');
        $quantities = $this->request->array('qty');
        $prices = $this->request->array('unit_price');
        $discounts = $this->request->array('line_discount');

        foreach ($productIds as $index => $productId) {
            $productId = (int) $productId;
            if ($productId < 1) {
                continue;
            }
            $qty = max(1, (int) ($quantities[$index] ?? 1));
            $price = (float) ($prices[$index] ?? 0);
            $rate = (float) Database::scalar('SELECT gst_rate FROM products WHERE id = ?', [$productId]);

            $lines[] = [
                'product_id'  => $productId,
                'qty'         => $qty,
                'unit_price'  => $price,
                'discount'    => (float) ($discounts[$index] ?? 0),
                'gst_rate'    => $rate,
            ];
        }

        if ($lines === []) {
            return $this->back(['items' => 'Add at least one product line.']);
        }

        $validator = new Validate($this->request->post);
        $validator->numeric('discount', 'Bill discount')->numeric('paid_amount', 'Amount received');
        if ($validator->fails()) {
            return $this->back($validator->errors());
        }

        try {
            $sale = Sales::create([
                'customer_id'       => $this->request->int('customer_id') ?: null,
                'lines'             => $lines,
                'discount'          => $this->request->float('discount'),
                'paid_amount'       => $this->request->float('paid_amount'),
                'payment_mode'      => $this->request->string('payment_mode', 'cash'),
                'is_emi'            => $this->request->bool('is_emi'),
                'finance_company_id' => $this->request->int('finance_company_id') ?: null,
                'emi_down_payment'  => $this->request->float('emi_down_payment'),
                'emi_months'        => $this->request->int('emi_months'),
                'emi_amount'        => $this->request->float('emi_amount'),
                'sale_date'         => $this->request->string('sale_date') ?: null,
                'notes'             => $this->request->string('notes') ?: null,
            ], Auth::id());
        } catch (HttpException $e) {
            return $this->back(['items' => $e->getMessage()]);
        }

        return $this->redirect('/sales/' . $sale['id'], 'Invoice ' . $sale['invoice_no'] . ' saved.');
    }

    public function show(array $params): Response
    {
        $sale = Sales::find((int) ($params['id'] ?? 0));
        if ($sale === null) {
            throw new HttpException(404, 'Invoice not found.');
        }

        $returns = Sales::returns((int) $sale['id']);
        $returnedQty = [];
        foreach (Database::select(
            'SELECT sri.sale_item_id, SUM(sri.qty) qty
               FROM sale_return_items sri JOIN sale_returns sr ON sr.id = sri.return_id
              WHERE sr.sale_id = ? GROUP BY sri.sale_item_id',
            [(int) $sale['id']]
        ) as $row) {
            $returnedQty[(int) $row['sale_item_id']] = (int) $row['qty'];
        }

        return $this->view('sales/show', [
            'title'       => 'Invoice ' . $sale['invoice_no'],
            'sale'        => $sale,
            'items'       => Sales::items((int) $sale['id']),
            'payments'    => Sales::payments((int) $sale['id']),
            'returns'     => $returns,
            'returnedQty' => $returnedQty,
        ]);
    }

    /** Printable A4 invoice. */
    public function invoice(array $params): Response
    {
        $sale = Sales::find((int) ($params['id'] ?? 0));
        if ($sale === null) {
            throw new HttpException(404, 'Invoice not found.');
        }

        $store = [
            'name'    => \MobiStock\Core\Settings::storeName(),
            'address' => (string) Config::get('STORE_ADDRESS', ''),
            'phone'   => (string) Config::get('STORE_PHONE', ''),
            'gstin'   => (string) Config::get('STORE_GSTIN', ''),
            'gstin_display' => (string) Config::get('STORE_GSTIN', ''),
        ];

        return $this->view('sales/invoice', [
            'title'    => 'Invoice ' . $sale['invoice_no'],
            'sale'     => $sale,
            'items'    => Sales::items((int) $sale['id']),
            'payments' => Sales::payments((int) $sale['id']),
            'store'    => $store,
            'justCreated' => $this->request->has('created'),
        ], 'print');
    }

    public function cancel(array $params): Response
    {
        $this->verifyCsrf();
        $id = (int) ($params['id'] ?? 0);

        try {
            Sales::cancel($id, Auth::id(), $this->request->string('reason'));
        } catch (HttpException $e) {
            return $this->redirect('/sales/' . $id, $e->getMessage(), 'error');
        }

        return $this->redirect('/sales/' . $id, 'Invoice cancelled and stock restored.');
    }

    public function returnForm(array $params): Response
    {
        $sale = Sales::find((int) ($params['id'] ?? 0));
        if ($sale === null) {
            throw new HttpException(404, 'Invoice not found.');
        }

        $returnedQty = [];
        foreach (Database::select(
            'SELECT sri.sale_item_id, SUM(sri.qty) qty
               FROM sale_return_items sri JOIN sale_returns sr ON sr.id = sri.return_id
              WHERE sr.sale_id = ? GROUP BY sri.sale_item_id',
            [(int) $sale['id']]
        ) as $row) {
            $returnedQty[(int) $row['sale_item_id']] = (int) $row['qty'];
        }

        return $this->view('sales/return', [
            'title'       => 'Return · ' . $sale['invoice_no'],
            'sale'        => $sale,
            'items'       => Sales::items((int) $sale['id']),
            'returnedQty' => $returnedQty,
        ]);
    }

    public function storeReturn(array $params): Response
    {
        $this->verifyCsrf();
        $id = (int) ($params['id'] ?? 0);

        $quantities = [];
        foreach ($this->request->array('return_qty') as $itemId => $qty) {
            $qty = (int) $qty;
            if ($qty > 0) {
                $quantities[(int) $itemId] = $qty;
            }
        }

        try {
            $result = Sales::createReturn($id, $quantities, Auth::id(), $this->request->string('reason'));
        } catch (HttpException $e) {
            return $this->redirect('/sales/' . $id . '/return', $e->getMessage(), 'error');
        }

        return $this->redirect(
            '/sales/' . $id,
            'Return ' . $result['return_no'] . ' recorded · refund ' . money($result['refund'])
        );
    }
}
