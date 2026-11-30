<?php
declare(strict_types=1);

namespace MobiStock\Controllers;

use MobiStock\Core\Database;
use MobiStock\Core\HttpException;
use MobiStock\Core\Response;
use MobiStock\Core\Validate;
use MobiStock\Http\Controller;

/**
 * Suppliers, their bills and what the store still owes them.
 */
final class SupplierController extends Controller
{
    public function index(): Response
    {
        $q = $this->request->string('q');
        $owing = $this->request->string('owing');

        $where = ['1 = 1'];
        $params = [];
        if ($q !== '') {
            $where[] = '(s.name LIKE ? OR s.contact_name LIKE ? OR s.phone LIKE ?)';
            $like = '%' . $q . '%';
            array_push($params, $like, $like, $like);
        }
        if ($owing === '1') {
            $where[] = 'COALESCE(b.payable, 0) > 0.009';
        }
        $whereSql = implode(' AND ', $where);

        $suppliers = Database::select(
            "SELECT s.*, COALESCE(b.lifetime_purchases, 0) billed, COALESCE(b.paid_total, 0) paid,
                    COALESCE(b.payable, 0) outstanding,
                    (SELECT COUNT(*) FROM purchases p WHERE p.supplier_id = s.id AND p.status <> 'cancelled') bills,
                    (SELECT MAX(p.bill_date) FROM purchases p WHERE p.supplier_id = s.id) last_bill
               FROM suppliers s LEFT JOIN v_supplier_balances b ON b.supplier_id = s.id
              WHERE $whereSql
              ORDER BY outstanding DESC, s.name",
            $params
        );

        $summary = Database::first(
            'SELECT COUNT(*) c, COALESCE(SUM(b.payable), 0) outstanding, COALESCE(SUM(b.lifetime_purchases), 0) billed
               FROM suppliers s LEFT JOIN v_supplier_balances b ON b.supplier_id = s.id'
        );

        return $this->view('suppliers/index', [
            'title'     => 'Suppliers',
            'suppliers' => $suppliers,
            'q'         => $q,
            'owing'     => $owing,
            'summary'   => $summary,
        ]);
    }

    public function show(array $params): Response
    {
        $id = (int) ($params['id'] ?? 0);
        $supplier = Database::first(
            'SELECT s.*, COALESCE(b.lifetime_purchases, 0) billed, COALESCE(b.paid_total, 0) paid,
                    COALESCE(b.payable, 0) outstanding,
                    (SELECT COUNT(*) FROM purchases p WHERE p.supplier_id = s.id AND p.status <> \'cancelled\') bills
               FROM suppliers s LEFT JOIN v_supplier_balances b ON b.supplier_id = s.id
              WHERE s.id = ?',
            [$id]
        );
        if ($supplier === null) {
            throw new HttpException(404, 'That supplier does not exist.');
        }

        return $this->view('suppliers/show', [
            'title'     => $supplier['name'],
            'supplier'  => $supplier,
            'purchases' => Database::select(
                'SELECT * FROM purchases WHERE supplier_id = ? ORDER BY id DESC LIMIT 50',
                [$id]
            ),
            'payments' => Database::select(
                "SELECT p.*, pu.bill_no FROM payments p LEFT JOIN purchases pu ON pu.id = p.purchase_id
                  WHERE p.party_type = 'supplier' AND p.party_id = ? ORDER BY p.paid_at DESC LIMIT 50",
                [$id]
            ),
            'products' => Database::select(
                "SELECT DISTINCT p.id, p.name, p.sku
                   FROM purchase_items pi
                   JOIN purchases pu ON pu.id = pi.purchase_id
                   JOIN products p ON p.id = pi.product_id
                  WHERE pu.supplier_id = ?
                  ORDER BY p.name",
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
        $supplier = Database::first('SELECT * FROM suppliers WHERE id = ?', [(int) ($params['id'] ?? 0)]);
        if ($supplier === null) {
            throw new HttpException(404, 'That supplier does not exist.');
        }
        return $this->form($supplier);
    }

    /** @param array<string,mixed>|null $supplier */
    private function form(?array $supplier): Response
    {
        return $this->view('suppliers/form', [
            'title'    => $supplier === null ? 'New supplier' : 'Edit ' . $supplier['name'],
            'supplier' => $supplier,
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
            'INSERT INTO suppliers (name, contact_name, phone, email, gstin, address, city, is_active, created_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, 1, ?)',
            [
                $data['name'], $data['contact_name'], $data['phone'], $data['email'], $data['gstin'],
                $data['address'], $data['city'], date('Y-m-d H:i:s'),
            ]
        );

        return $this->redirect('/suppliers/' . $id, $data['name'] . ' added.');
    }

    public function update(array $params): Response
    {
        $this->verifyCsrf();
        $id = (int) ($params['id'] ?? 0);
        $data = $this->validated();
        if ($data === null) {
            return $this->back();
        }
        if (Database::first('SELECT id FROM suppliers WHERE id = ?', [$id]) === null) {
            throw new HttpException(404, 'That supplier does not exist.');
        }

        Database::execute(
            'UPDATE suppliers SET name = ?, contact_name = ?, phone = ?, email = ?, gstin = ?,
                    address = ?, city = ?, is_active = ? WHERE id = ?',
            [
                $data['name'], $data['contact_name'], $data['phone'], $data['email'], $data['gstin'],
                $data['address'], $data['city'], $this->request->bool('is_active') ? 1 : 0, $id,
            ]
        );

        return $this->redirect('/suppliers/' . $id, 'Supplier updated.');
    }

    /** @return array<string,mixed>|null */
    private function validated(): ?array
    {
        $v = new Validate($this->request->post);
        $v->required('name', 'Supplier name')->required('phone', 'Phone');
        if ($this->request->string('email') !== '') {
            $v->email('email', 'Email');
        }
        if ($v->fails()) {
            $this->back($v->errors());
            return null;
        }

        return [
            'name'         => $this->request->string('name'),
            'contact_name' => $this->request->string('contact_name') ?: null,
            'phone'        => $this->request->string('phone'),
            'email'        => $this->request->string('email') ?: null,
            'gstin'        => strtoupper($this->request->string('gstin')) ?: null,
            'address'      => $this->request->string('address') ?: null,
            'city'         => $this->request->string('city') ?: 'Nagpur',
        ];
    }
}
