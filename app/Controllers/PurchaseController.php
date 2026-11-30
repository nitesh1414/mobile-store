<?php
declare(strict_types=1);

namespace MobiStock\Controllers;

use MobiStock\Core\Auth;
use MobiStock\Core\Database;
use MobiStock\Core\HttpException;
use MobiStock\Core\Response;
use MobiStock\Core\Validate;
use MobiStock\Http\Controller;
use MobiStock\Services\Purchases;

/**
 * Supplier bills coming in. Receiving a handset purchase is the only way new
 * IMEIs enter the system.
 */
final class PurchaseController extends Controller
{
    public function index(): Response
    {
        $filters = [
            'q'      => $this->request->string('q'),
            'status' => $this->request->string('status'),
            'from'   => $this->request->string('from'),
            'to'     => $this->request->string('to'),
        ];

        $result = Purchases::paginate($filters, max(1, $this->request->int('page', 1)), 20);

        $summary = Database::first(
            "SELECT COUNT(*) c, COALESCE(SUM(total), 0) value, COALESCE(SUM(paid_amount), 0) paid
               FROM purchases WHERE status <> 'cancelled'
                AND (? = '' OR bill_date >= ?) AND (? = '' OR bill_date <= ?)",
            [$filters['from'], $filters['from'], $filters['to'], $filters['to']]
        );

        return $this->view('purchases/index', [
            'title'    => 'Purchases',
            'filters'  => $filters,
            'purchases' => $result['rows'],
            'page'     => $result['page'],
            'pages'    => $result['pages'],
            'total'    => $result['total'],
            'summary'  => $summary,
        ]);
    }

    public function create(): Response
    {
        return $this->view('purchases/create', [
            'title'     => 'Receive stock',
            'suppliers' => Database::select('SELECT id, name, phone FROM suppliers WHERE is_active = 1 ORDER BY name'),
            'products'  => Database::select(
                "SELECT p.id, p.sku, p.name, p.tracking, p.cost_price, p.gst_rate, b.name brand_name
                   FROM products p LEFT JOIN brands b ON b.id = p.brand_id
                  WHERE p.is_active = 1 ORDER BY p.name"
            ),
        ]);
    }

    public function store(): Response
    {
        $this->verifyCsrf();

        $lines = [];
        $productIds = $this->request->array('product_id');
        $quantities = $this->request->array('qty');
        $costs = $this->request->array('unit_cost');
        $imeiLines = $this->request->array('imeis');

        foreach ($productIds as $index => $productId) {
            $productId = (int) $productId;
            if ($productId < 1) {
                continue;
            }
            $qty = max(1, (int) ($quantities[$index] ?? 1));
            $imeiText = (string) ($imeiLines[$index] ?? '');
            $imeis = preg_split('/[\s,;]+/', trim($imeiText)) ?: [];

            $lines[] = [
                'product_id' => $productId,
                'qty'        => $qty,
                'unit_cost'  => (float) ($costs[$index] ?? 0),
                'imeis'      => array_values(array_filter($imeis, static fn ($v) => $v !== '')),
            ];
        }

        if ($lines === []) {
            return $this->back(['items' => 'Add at least one product line.']);
        }

        $v = new Validate($this->request->post);
        $v->required('supplier_id', 'Supplier')->numeric('paid_amount', 'Amount paid');
        if ($v->fails()) {
            return $this->back($v->errors());
        }

        try {
            $purchase = Purchases::create([
                'supplier_id' => $this->request->int('supplier_id'),
                'bill_no'     => $this->request->string('bill_no'),
                'bill_date'   => $this->request->string('bill_date') ?: null,
                'paid_amount' => $this->request->float('paid_amount'),
                'notes'       => $this->request->string('notes') ?: null,
                'lines'       => $lines,
            ], Auth::id());
        } catch (HttpException $e) {
            return $this->back(['items' => $e->getMessage()]);
        }

        return $this->redirect(
            '/purchases/' . $purchase['id'],
            'Received ' . $purchase['bill_no'] . ' · ' . money($purchase['total'])
        );
    }

    public function show(array $params): Response
    {
        $id = (int) ($params['id'] ?? 0);
        $purchase = Purchases::find($id);
        if ($purchase === null) {
            throw new HttpException(404, 'That purchase does not exist.');
        }

        return $this->view('purchases/show', [
            'title'    => $purchase['bill_no'],
            'purchase' => $purchase,
            'items'    => Purchases::items($id),
            'units'    => Purchases::unitsFor($id),
            'payments' => Database::select(
                'SELECT * FROM payments WHERE party_type = ? AND purchase_id = ? ORDER BY paid_at DESC',
                ['supplier', $id]
            ),
        ]);
    }

    public function cancel(array $params): Response
    {
        $this->verifyCsrf();
        $id = (int) ($params['id'] ?? 0);

        try {
            Purchases::cancel($id, Auth::id(), $this->request->string('reason'));
        } catch (HttpException $e) {
            return $this->back(['reason' => $e->getMessage()]);
        }

        return $this->redirect('/purchases/' . $id, 'Purchase cancelled and stock reversed.');
    }
}
