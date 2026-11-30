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

/**
 * Money movement. A payment either settles part of a customer invoice or part
 * of a supplier bill; both reduce the balance the views report.
 */
final class PaymentController extends Controller
{
    public function index(): Response
    {
        $filters = [
            'q'        => $this->request->string('q'),
            'party'    => $this->request->string('party'),
            'method'   => $this->request->string('method'),
            'from'     => $this->request->string('from'),
            'to'       => $this->request->string('to'),
            'customer' => $this->request->int('customer'),
            'supplier' => $this->request->int('supplier'),
        ];

        $where = ['1 = 2'];
        $params = [];

        // Customer receipts
        if ($filters['party'] === '' || $filters['party'] === 'customer') {
            $where[0] = "p.party_type = 'customer'";
        }
        if ($filters['party'] === 'supplier') {
            $where[0] = "p.party_type = 'supplier'";
        }

        if ($filters['customer'] > 0) {
            $where[] = 'p.party_type = ? AND p.party_id = ?';
            array_push($params, 'customer', $filters['customer']);
        }
        if ($filters['supplier'] > 0) {
            $where[] = 'p.party_type = ? AND p.party_id = ?';
            array_push($params, 'supplier', $filters['supplier']);
        }
        if ($filters['method'] !== '') {
            $where[] = 'p.method = ?';
            $params[] = $filters['method'];
        }
        if ($filters['from'] !== '') {
            $where[] = 'DATE(p.paid_at) >= ?';
            $params[] = $filters['from'];
        }
        if ($filters['to'] !== '') {
            $where[] = 'DATE(p.paid_at) <= ?';
            $params[] = $filters['to'];
        }
        if ($filters['q'] !== '') {
            $where[] = '(cu.name LIKE ? OR su.name LIKE ? OR s.invoice_no LIKE ? OR pu.bill_no LIKE ? OR p.reference LIKE ?)';
            $like = '%' . $filters['q'] . '%';
            array_push($params, $like, $like, $like, $like, $like);
        }
        $whereSql = implode(' AND ', $where);

        $base = "FROM payments p
                 LEFT JOIN customers cu ON p.party_type = 'customer' AND cu.id = p.party_id
                 LEFT JOIN suppliers su ON p.party_type = 'supplier' AND su.id = p.party_id
                 LEFT JOIN sales s ON s.id = p.sale_id
                 LEFT JOIN purchases pu ON pu.id = p.purchase_id
                 LEFT JOIN users u ON u.id = p.created_by
                 WHERE $whereSql";

        $page = max(1, $this->request->int('page', 1));
        $perPage = 30;
        $total = (int) Database::scalar("SELECT COUNT(*) $base", $params);
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $pages);
        $offset = ($page - 1) * $perPage;

        $payments = Database::select(
            "SELECT p.*, COALESCE(cu.name, su.name) party_name, s.invoice_no, pu.bill_no, u.name recorded_by
             $base ORDER BY p.id DESC LIMIT $perPage OFFSET $offset",
            $params
        );

        $summary = Database::first(
            "SELECT
                COALESCE(SUM(CASE WHEN p.party_type = 'customer' THEN p.amount ELSE 0 END), 0) received,
                COALESCE(SUM(CASE WHEN p.party_type = 'supplier' THEN p.amount ELSE 0 END), 0) paid_out
             FROM payments p
             LEFT JOIN customers cu ON cu.id = p.party_id AND p.party_type = 'customer'
             LEFT JOIN suppliers su ON su.id = p.party_id AND p.party_type = 'supplier'
             LEFT JOIN sales s ON s.id = p.sale_id
             LEFT JOIN purchases pu ON pu.id = p.purchase_id
             WHERE $whereSql",
            $params
        );

        // Outstanding invoices and bills for the record form.
        $openSales = Database::select(
            "SELECT s.id, s.invoice_no, s.sale_date, s.total, s.paid_amount,
                    (s.total - s.paid_amount) due, c.name customer_name
               FROM sales s LEFT JOIN customers c ON c.id = s.customer_id
              WHERE s.status = 'completed' AND s.total - s.paid_amount > 0.009
              ORDER BY s.id DESC LIMIT 200"
        );
        $openPurchases = Database::select(
            "SELECT p.id, p.bill_no, p.bill_date, p.total, p.paid_amount,
                    (p.total - p.paid_amount) due, s.name supplier_name
               FROM purchases p LEFT JOIN suppliers s ON s.id = p.supplier_id
              WHERE p.status <> 'cancelled' AND p.total - p.paid_amount > 0.009
              ORDER BY p.id DESC LIMIT 200"
        );

        return $this->view('payments/index', [
            'title'         => 'Payments',
            'filters'       => $filters,
            'payments'      => $payments,
            'page'          => $page,
            'pages'         => $pages,
            'total'         => $total,
            'summary'       => $summary,
            'openSales'     => $openSales,
            'openPurchases' => $openPurchases,
            'customers'     => Database::select('SELECT id, name, phone FROM customers WHERE is_active = 1 ORDER BY name'),
            'suppliers'     => Database::select('SELECT id, name FROM suppliers WHERE is_active = 1 ORDER BY name'),
        ]);
    }

    public function store(): Response
    {
        $this->verifyCsrf();

        $v = new Validate($this->request->post);
        $v->numeric('amount', 'Amount', 1);
        if ($v->fails()) {
            return $this->back($v->errors());
        }

        $direction = $this->request->string('direction', 'in');
        $amount = round($this->request->float('amount'), 2);
        $method = $this->request->string('method', 'cash');
        if (!in_array($method, ['cash', 'upi', 'card', 'bank', 'cheque'], true)) {
            $method = 'cash';
        }
        $reference = $this->request->string('reference') ?: null;
        $paidAt = $this->request->string('paid_at') ?: date('Y-m-d');

        if ($direction === 'out') {
            return $this->recordSupplierPayment($amount, $method, $reference, $paidAt);
        }

        return $this->recordCustomerReceipt($amount, $method, $reference, $paidAt);
    }

    private function recordCustomerReceipt(float $amount, string $method, ?string $reference, string $paidAt): Response
    {
        $saleId = $this->request->int('sale_id') ?: null;

        if ($saleId !== null) {
            $sale = Database::first('SELECT * FROM sales WHERE id = ?', [$saleId]);
            if ($sale === null) {
                return $this->back(['sale_id' => 'That invoice does not exist.']);
            }
            if ($sale['status'] === 'cancelled') {
                return $this->back(['sale_id' => 'That invoice is cancelled.']);
            }
            $due = round((float) $sale['total'] - (float) $sale['paid_amount'], 2);
            if ($amount > $due + 0.01) {
                return $this->back(['amount' => 'That is more than the ' . money($due) . ' still due on this invoice.']);
            }

            Database::transaction(static function () use ($sale, $saleId, $amount, $method, $reference, $paidAt): void {
                Database::execute(
                    'INSERT INTO payments (party_type, party_id, sale_id, amount, method, reference, paid_at, created_by)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                    ['customer', (int) $sale['customer_id'], $saleId, $amount, $method, $reference,
                     $paidAt . ' ' . date('H:i:s'), Auth::id()]
                );
                Database::execute(
                    'UPDATE sales SET paid_amount = paid_amount + ? WHERE id = ?',
                    [$amount, $saleId]
                );
            });

            Activity::record(Auth::id(), 'payment.received', 'sale', $saleId,
                money($amount) . ' against ' . $sale['invoice_no']);

            return $this->redirect('/sales/' . $saleId, 'Payment of ' . money($amount) . ' recorded.');
        }

        $customerId = $this->request->int('customer_id');
        if ($customerId < 1) {
            return $this->back(['customer_id' => 'Choose the customer, or pick an invoice to settle.']);
        }
        $customer = Database::first('SELECT * FROM customers WHERE id = ?', [$customerId]);
        if ($customer === null) {
            return $this->back(['customer_id' => 'That customer does not exist.']);
        }

        // On-account money is applied to the oldest unpaid invoices first, so
        // the age of the debt always reflects reality.
        $applied = 0.0;
        $remaining = $amount;

        $open = Database::select(
            "SELECT id, invoice_no, total, paid_amount FROM sales
              WHERE customer_id = ? AND status = 'completed' AND total - paid_amount > 0.009
              ORDER BY sale_date, id",
            [$customerId]
        );

        Database::transaction(static function () use ($open, &$remaining, &$applied, $customerId, $method, $reference, $paidAt): void {
            foreach ($open as $sale) {
                if ($remaining <= 0.009) {
                    break;
                }
                $due = round((float) $sale['total'] - (float) $sale['paid_amount'], 2);
                $put = round(min($due, $remaining), 2);

                Database::execute(
                    'INSERT INTO payments (party_type, party_id, sale_id, amount, method, reference, paid_at, created_by)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                    ['customer', $customerId, (int) $sale['id'], $put, $method, $reference,
                     $paidAt . ' ' . date('H:i:s'), Auth::id()]
                );
                Database::execute('UPDATE sales SET paid_amount = paid_amount + ? WHERE id = ?', [$put, (int) $sale['id']]);

                $remaining = round($remaining - $put, 2);
                $applied += $put;
            }

            // Anything left over is an unallocated credit against the customer.
            if ($remaining > 0.009) {
                Database::execute(
                    'INSERT INTO payments (party_type, party_id, sale_id, amount, method, reference, paid_at, created_by)
                     VALUES (?, ?, NULL, ?, ?, ?, ?, ?)',
                    ['customer', $customerId, $remaining, $method, $reference,
                     $paidAt . ' ' . date('H:i:s'), Auth::id()]
                );
                $applied += $remaining;
            }
        });

        Activity::record(Auth::id(), 'payment.received', 'customer', $customerId,
            money($amount) . ' from ' . $customer['name']);

        return $this->redirect(
            '/customers/' . $customerId,
            'Received ' . money($amount) . ' from ' . $customer['name'] . '.'
        );
    }

    private function recordSupplierPayment(float $amount, string $method, ?string $reference, string $paidAt): Response
    {
        $purchaseId = $this->request->int('purchase_id') ?: null;

        if ($purchaseId !== null) {
            $purchase = Database::first('SELECT * FROM purchases WHERE id = ?', [$purchaseId]);
            if ($purchase === null) {
                return $this->back(['purchase_id' => 'That bill does not exist.']);
            }
            if ($purchase['status'] === 'cancelled') {
                return $this->back(['purchase_id' => 'That bill is cancelled.']);
            }
            $due = round((float) $purchase['total'] - (float) $purchase['paid_amount'], 2);
            if ($amount > $due + 0.01) {
                return $this->back(['amount' => 'That is more than the ' . money($due) . ' still owed on this bill.']);
            }

            Database::transaction(static function () use ($purchase, $purchaseId, $amount, $method, $reference, $paidAt): void {
                Database::execute(
                    'INSERT INTO payments (party_type, party_id, purchase_id, amount, method, reference, paid_at, created_by)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                    ['supplier', (int) $purchase['supplier_id'], $purchaseId, $amount, $method, $reference,
                     $paidAt . ' ' . date('H:i:s'), Auth::id()]
                );
                Database::execute(
                    "UPDATE purchases
                        SET paid_amount = paid_amount + ?,
                            status = CASE WHEN paid_amount + ? >= total - 0.01 THEN 'paid' ELSE 'partial' END
                      WHERE id = ?",
                    [$amount, $amount, $purchaseId]
                );
            });

            Activity::record(Auth::id(), 'payment.made', 'purchase', $purchaseId,
                money($amount) . ' against ' . $purchase['bill_no']);

            return $this->redirect('/purchases/' . $purchaseId, 'Payment of ' . money($amount) . ' recorded.');
        }

        $supplierId = $this->request->int('supplier_id');
        if ($supplierId < 1) {
            return $this->back(['supplier_id' => 'Choose the supplier, or pick a bill to settle.']);
        }
        $supplier = Database::first('SELECT * FROM suppliers WHERE id = ?', [$supplierId]);
        if ($supplier === null) {
            return $this->back(['supplier_id' => 'That supplier does not exist.']);
        }

        $open = Database::select(
            "SELECT id, bill_no, total, paid_amount FROM purchases
              WHERE supplier_id = ? AND status <> 'cancelled' AND total - paid_amount > 0.009
              ORDER BY bill_date, id",
            [$supplierId]
        );

        $remaining = $amount;
        Database::transaction(static function () use ($open, &$remaining, $supplierId, $method, $reference, $paidAt): void {
            foreach ($open as $bill) {
                if ($remaining <= 0.009) {
                    break;
                }
                $due = round((float) $bill['total'] - (float) $bill['paid_amount'], 2);
                $put = round(min($due, $remaining), 2);

                Database::execute(
                    'INSERT INTO payments (party_type, party_id, purchase_id, amount, method, reference, paid_at, created_by)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                    ['supplier', $supplierId, (int) $bill['id'], $put, $method, $reference,
                     $paidAt . ' ' . date('H:i:s'), Auth::id()]
                );
                Database::execute(
                    "UPDATE purchases
                        SET paid_amount = paid_amount + ?,
                            status = CASE WHEN paid_amount + ? >= total - 0.01 THEN 'paid' ELSE 'partial' END
                      WHERE id = ?",
                    [$put, $put, (int) $bill['id']]
                );

                $remaining = round($remaining - $put, 2);
            }

            if ($remaining > 0.009) {
                Database::execute(
                    'INSERT INTO payments (party_type, party_id, purchase_id, amount, method, reference, paid_at, created_by)
                     VALUES (?, ?, NULL, ?, ?, ?, ?, ?)',
                    ['supplier', $supplierId, $remaining, $method, $reference,
                     $paidAt . ' ' . date('H:i:s'), Auth::id()]
                );
            }
        });

        Activity::record(Auth::id(), 'payment.made', 'supplier', $supplierId,
            money($amount) . ' to ' . $supplier['name']);

        return $this->redirect('/suppliers/' . $supplierId, 'Paid ' . money($amount) . ' to ' . $supplier['name'] . '.');
    }
}
