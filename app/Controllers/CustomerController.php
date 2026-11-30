<?php
declare(strict_types=1);

namespace MobiStock\Controllers;

use MobiStock\Core\Auth;
use MobiStock\Core\Database;
use MobiStock\Core\HttpException;
use MobiStock\Core\Response;
use MobiStock\Core\Validate;
use MobiStock\Http\Controller;

/**
 * Customers with their running balance, purchase history and EMI exposure.
 */
final class CustomerController extends Controller
{
    public function index(): Response
    {
        $q = $this->request->string('q');
        $owing = $this->request->string('owing');

        $where = ['1 = 1'];
        $params = [];
        if ($q !== '') {
            $where[] = '(c.name LIKE ? OR c.phone LIKE ? OR c.email LIKE ?)';
            $like = '%' . $q . '%';
            array_push($params, $like, $like, $like);
        }
        if ($owing === '1') {
            $where[] = 'COALESCE(b.outstanding, 0) > 0.009';
        }
        $whereSql = implode(' AND ', $where);

        $page = max(1, $this->request->int('page', 1));
        $perPage = 25;
        $total = (int) Database::scalar("SELECT COUNT(*) FROM customers c WHERE $whereSql", $params);
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $pages);
        $offset = ($page - 1) * $perPage;

        $customers = Database::select(
            "SELECT c.*, COALESCE(b.lifetime_sales, 0) billed, COALESCE(b.paid_total, 0) paid,
                    COALESCE(b.outstanding, 0) outstanding,
                    (SELECT COUNT(*) FROM sales s WHERE s.customer_id = c.id AND s.status <> 'cancelled') invoices,
                    (SELECT MAX(s.sale_date) FROM sales s WHERE s.customer_id = c.id) last_purchase,
                    COALESCE(e.emi_outstanding, 0) emi_outstanding
               FROM customers c
               LEFT JOIN v_customer_balances b ON b.customer_id = c.id
               LEFT JOIN (
                   SELECT customer_id, SUM(total - emi_down_payment) emi_outstanding
                     FROM sales
                    WHERE is_emi = 1 AND status = 'completed'
                    GROUP BY customer_id
               ) e ON e.customer_id = c.id
              WHERE $whereSql
              ORDER BY outstanding DESC, c.name
              LIMIT $perPage OFFSET $offset",
            $params
        );

        $summary = Database::first(
            'SELECT COUNT(*) c, COALESCE(SUM(b.outstanding), 0) outstanding,
                    COALESCE(SUM(b.lifetime_sales), 0) billed
               FROM customers c LEFT JOIN v_customer_balances b ON b.customer_id = c.id'
        );

        return $this->view('customers/index', [
            'title'     => 'Customers',
            'customers' => $customers,
            'q'         => $q,
            'owing'     => $owing,
            'page'      => $page,
            'pages'     => $pages,
            'total'     => $total,
            'summary'   => $summary,
        ]);
    }

    public function show(array $params): Response
    {
        $id = (int) ($params['id'] ?? 0);
        $customer = Database::first(
            'SELECT c.*, COALESCE(b.lifetime_sales, 0) billed, COALESCE(b.paid_total, 0) paid,
                    COALESCE(b.outstanding, 0) outstanding,
                    (SELECT COUNT(*) FROM sales s WHERE s.customer_id = c.id AND s.status <> \'cancelled\') invoices
               FROM customers c LEFT JOIN v_customer_balances b ON b.customer_id = c.id
              WHERE c.id = ?',
            [$id]
        );
        if ($customer === null) {
            throw new HttpException(404, 'That customer does not exist.');
        }

        return $this->view('customers/show', [
            'title'    => $customer['name'],
            'customer' => $customer,
            'sales'    => Database::select(
                "SELECT s.*, u.name cashier
                   FROM sales s LEFT JOIN users u ON u.id = s.created_by
                  WHERE s.customer_id = ? ORDER BY s.id DESC LIMIT 50",
                [$id]
            ),
            'payments' => Database::select(
                "SELECT p.*, s.invoice_no, u.name recorded_by
                   FROM payments p
                   LEFT JOIN sales s ON s.id = p.sale_id
                   LEFT JOIN users u ON u.id = p.created_by
                  WHERE p.party_type = 'customer' AND p.party_id = ?
                  ORDER BY p.paid_at DESC LIMIT 50",
                [$id]
            ),
            'emi' => Database::select(
                "SELECT s.*, f.name finance_name
                   FROM sales s LEFT JOIN finance_companies f ON f.id = s.finance_company_id
                  WHERE s.customer_id = ? AND s.is_emi = 1 AND s.status = 'completed'
                  ORDER BY s.id DESC",
                [$id]
            ),
            'units' => Database::select(
                "SELECT u.*, p.name product_name, s.invoice_no
                   FROM stock_units u
                   JOIN products p ON p.id = u.product_id
                   JOIN sales s ON s.id = u.sale_id
                  WHERE s.customer_id = ?
                  ORDER BY u.id DESC LIMIT 30",
                [$id]
            ),
        ]);
    }

    public function create(): Response
    {
        return $this->form(null);
    }

    public function edit(array $params): Response
    {
        $customer = Database::first('SELECT * FROM customers WHERE id = ?', [(int) ($params['id'] ?? 0)]);
        if ($customer === null) {
            throw new HttpException(404, 'That customer does not exist.');
        }
        return $this->form($customer);
    }

    /** @param array<string,mixed>|null $customer */
    private function form(?array $customer): Response
    {
        return $this->view('customers/form', [
            'title'    => $customer === null ? 'New customer' : 'Edit ' . $customer['name'],
            'customer' => $customer,
        ]);
    }

    public function store(): Response
    {
        $this->verifyCsrf();
        $data = $this->validated();
        if ($data === null) {
            return $this->back();
        }

        $id = Database::insert(
            'INSERT INTO customers (name, phone, email, gstin, address, city, credit_limit, is_active, created_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, 1, ?)',
            [
                $data['name'], $data['phone'], $data['email'], $data['gstin'], $data['address'],
                $data['city'], $data['credit_limit'], date('Y-m-d H:i:s'),
            ]
        );

        return $this->redirect('/customers/' . $id, $data['name'] . ' added.');
    }

    public function update(array $params): Response
    {
        $this->verifyCsrf();
        $id = (int) ($params['id'] ?? 0);
        $data = $this->validated();
        if ($data === null) {
            return $this->back();
        }
        if (Database::first('SELECT id FROM customers WHERE id = ?', [$id]) === null) {
            throw new HttpException(404, 'That customer does not exist.');
        }

        Database::execute(
            'UPDATE customers SET name = ?, phone = ?, email = ?, gstin = ?, address = ?, city = ?,
                    credit_limit = ?, is_active = ? WHERE id = ?',
            [
                $data['name'], $data['phone'], $data['email'], $data['gstin'], $data['address'],
                $data['city'], $data['credit_limit'], $this->request->bool('is_active') ? 1 : 0, $id,
            ]
        );

        return $this->redirect('/customers/' . $id, 'Customer updated.');
    }

    /** @return array<string,mixed>|null */
    private function validated(): ?array
    {
        $v = new Validate($this->request->post);
        $v->required('name', 'Name')
          ->required('phone', 'Phone')
          ->numeric('credit_limit', 'Credit limit');

        if ($this->request->string('email') !== '') {
            $v->email('email', 'Email');
        }
        if ($v->fails()) {
            $this->back($v->errors());
            return null;
        }

        return [
            'name'         => $this->request->string('name'),
            'phone'        => $this->request->string('phone'),
            'email'        => $this->request->string('email') ?: null,
            'gstin'        => strtoupper($this->request->string('gstin')) ?: null,
            'address'      => $this->request->string('address') ?: null,
            'city'         => $this->request->string('city') ?: 'Nagpur',
            'credit_limit' => $this->request->float('credit_limit'),
        ];
    }
}
