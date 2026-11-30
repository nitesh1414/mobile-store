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
 * Catalogue: handsets tracked by IMEI, accessories tracked by quantity.
 *
 * Stock is never stored on the product row. It is derived from stock_units
 * (one row per handset) or the stock_movements ledger (accessories), so the
 * number on this screen is always the same number the POS sees.
 */
final class ProductController extends Controller
{
    public function index(): Response
    {
        $filters = [
            'q'        => $this->request->string('q'),
            'brand'    => $this->request->int('brand'),
            'category' => $this->request->int('category'),
            'tracking' => $this->request->string('tracking'),
            'stock'    => $this->request->string('stock'),
            'archived' => $this->request->string('archived'),
        ];

        $where = ['1 = 1'];
        $params = [];

        if ($filters['q'] !== '') {
            $where[] = '(p.name LIKE ? OR p.sku LIKE ? OR p.hsn_code LIKE ?)';
            $term = '%' . $filters['q'] . '%';
            array_push($params, $term, $term, $term);
        }
        if ($filters['brand'] > 0) {
            $where[] = 'p.brand_id = ?';
            $params[] = $filters['brand'];
        }
        if ($filters['category'] > 0) {
            $where[] = 'p.category_id = ?';
            $params[] = $filters['category'];
        }
        if ($filters['tracking'] !== '') {
            $where[] = 'p.tracking = ?';
            $params[] = $filters['tracking'];
        }
        if ($filters['archived'] !== '1') {
            $where[] = 'p.is_active = 1';
        }
        if ($filters['stock'] === 'low') {
            $where[] = 'COALESCE(v.stock, 0) <= p.low_stock_at';
        } elseif ($filters['stock'] === 'out') {
            $where[] = 'COALESCE(v.stock, 0) = 0';
        } elseif ($filters['stock'] === 'in') {
            $where[] = 'COALESCE(v.stock, 0) > 0';
        }

        $whereSql = implode(' AND ', $where);
        $page = max(1, $this->request->int('page', 1));
        $perPage = 24;

        $total = (int) Database::scalar(
            "SELECT COUNT(*) FROM products p LEFT JOIN v_product_stock v ON v.product_id = p.id
              WHERE $whereSql",
            $params
        );
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $pages);
        $offset = ($page - 1) * $perPage;

        $products = Database::select(
            "SELECT p.*, b.name brand_name, c.name category_name, c.kind category_kind,
                    COALESCE(v.stock, 0) stock, COALESCE(v.stock, 0) * p.cost_price stock_value
               FROM products p
               LEFT JOIN brands b ON b.id = p.brand_id
               LEFT JOIN categories c ON c.id = p.category_id
               LEFT JOIN v_product_stock v ON v.product_id = p.id
              WHERE $whereSql
              ORDER BY p.is_active DESC, (COALESCE(v.stock,0) <= p.low_stock_at) DESC, p.name
              LIMIT $perPage OFFSET $offset",
            $params
        );

        $summary = Database::first(
            'SELECT COUNT(*) `products`,
                    SUM(CASE WHEN p.is_active = 1 THEN 1 ELSE 0 END) `active`,
                    SUM(CASE WHEN COALESCE(v.stock,0) <= p.low_stock_at AND p.is_active = 1 THEN 1 ELSE 0 END) `low`,
                    SUM(COALESCE(v.stock, 0) * p.cost_price) `value`
               FROM products p LEFT JOIN v_product_stock v ON v.product_id = p.id'
        );

        return $this->view('products/index', [
            'title'    => 'Products',
            'filters'  => $filters,
            'products' => $products,
            'brands'   => Database::select('SELECT id, name FROM brands ORDER BY name'),
            'categories' => Database::select('SELECT id, name, kind FROM categories ORDER BY name'),
            'page'     => $page,
            'pages'    => $pages,
            'total'    => $total,
            'summary'  => $summary,
        ]);
    }

    public function show(array $params): Response
    {
        $id = (int) ($params['id'] ?? 0);
        $product = $this->find($id);

        $inStock = Database::select(
            "SELECT id, imei1, serial_no, cost_price, received_at
               FROM stock_units
              WHERE product_id = ? AND status = 'in_stock'
              ORDER BY id DESC LIMIT 50",
            [(int) $id]
        );

        $movements = Database::select(
            "SELECT m.*, u.name user_name
               FROM stock_movements m LEFT JOIN users u ON u.id = m.created_by
              WHERE m.product_id = ?
              ORDER BY m.id DESC LIMIT 25",
            [(int) $id]
        );

        $sales = Database::select(
            "SELECT si.qty, si.unit_price, si.line_total, s.invoice_no, s.sale_date, s.id sale_id,
                    cu.name customer_name
               FROM sale_items si
               JOIN sales s ON s.id = si.sale_id
               LEFT JOIN customers cu ON cu.id = s.customer_id
              WHERE si.product_id = ?
              ORDER BY s.id DESC LIMIT 15",
            [(int) $id]
        );

        $stats = Database::first(
            'SELECT COALESCE(SUM(qty), 0) sold, COALESCE(SUM(line_total), 0) revenue, MAX(s.sale_date) last_sale
               FROM sale_items si JOIN sales s ON s.id = si.sale_id
              WHERE si.product_id = ? AND s.status <> ?',
            [(int) $id, 'cancelled']
        );

        return $this->view('products/show', [
            'title'     => $product['name'],
            'product'   => $product,
            'inStock'   => $inStock,
            'movements' => $movements,
            'sales'     => $sales,
            'stats'     => $stats,
        ]);
    }

    public function create(): Response
    {
        return $this->form(null);
    }

    public function edit(array $params): Response
    {
        return $this->form($this->find((int) ($params['id'] ?? 0)));
    }

    /** Shared shell for the create and edit screens. */
    private function form(?array $product): Response
    {
        return $this->view('products/form', [
            'title'      => $product === null ? 'New product' : 'Edit ' . $product['name'],
            'product'    => $product,
            'brands'     => Database::select('SELECT id, name FROM brands ORDER BY name'),
            'categories' => Database::select('SELECT id, name, kind FROM categories ORDER BY name'),
        ]);
    }

    public function store(): Response
    {
        $this->verifyCsrf();
        $data = $this->validated();

        if ($data === null) {
            return $this->back();
        }

        if ((string) Database::scalar('SELECT id FROM products WHERE sku = ?', [$data['sku']]) !== '') {
            return $this->back(['sku' => 'That SKU is already used by another product.']);
        }

        $data['created_at'] = date('Y-m-d H:i:s');
        $data['is_active'] = 1;

        $id = Database::insert(
            'INSERT INTO products (sku, name, brand_id, category_id, tracking, cost_price, sale_price,
                                   gst_rate, hsn_code, low_stock_at, is_active, created_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1, ?)',
            [
                $data['sku'], $data['name'], $data['brand_id'], $data['category_id'], $data['tracking'],
                $data['cost_price'], $data['sale_price'], $data['gst_rate'], $data['hsn_code'],
                $data['low_stock_at'], $data['created_at'],
            ]
        );

        return $this->redirect('/products/' . $id, 'Product ' . $data['name'] . ' added.');
    }

    public function update(array $params): Response
    {
        $this->verifyCsrf();
        $id = (int) ($params['id'] ?? 0);
        $product = $this->find($id);
        $data = $this->validated();

        if ($data === null) {
            return $this->back();
        }

        $clash = Database::scalar('SELECT id FROM products WHERE sku = ? AND id <> ?', [$data['sku'], $id]);
        if ($clash !== null) {
            return $this->back(['sku' => 'That SKU is already used by another product.']);
        }

        // A phone with units on hand cannot silently become a quantity item:
        // its stock would vanish from every screen that counts IMEIs.
        if ($product['tracking'] === 'imei' && $data['tracking'] === 'quantity') {
            $units = (int) Database::scalar(
                "SELECT COUNT(*) FROM stock_units WHERE product_id = ? AND status = 'in_stock'",
                [(int) $id]
            );
            if ($units > 0) {
                return $this->back([
                    'tracking' => 'Sell or adjust the ' . $units . ' handset(s) in stock before switching this product to quantity tracking.',
                ]);
            }
        }

        Database::execute(
            'UPDATE products
                SET sku = ?, name = ?, brand_id = ?, category_id = ?, tracking = ?, cost_price = ?,
                    sale_price = ?, gst_rate = ?, hsn_code = ?, low_stock_at = ?, updated_at = ?
              WHERE id = ?',
            [
                $data['sku'], $data['name'], $data['brand_id'], $data['category_id'], $data['tracking'],
                $data['cost_price'], $data['sale_price'], $data['gst_rate'], $data['hsn_code'],
                $data['low_stock_at'], date('Y-m-d H:i:s'), $id,
            ]
        );

        return $this->redirect('/products/' . $id, 'Product updated.');
    }

    /** Archive or restore. History is never deleted. */
    public function archive(array $params): Response
    {
        $this->verifyCsrf();
        $id = (int) ($params['id'] ?? 0);
        $product = $this->find($id);
        $active = (int) $product['is_active'] === 1 ? 0 : 1;

        Database::execute('UPDATE products SET is_active = ?, updated_at = ? WHERE id = ?', [
            $active, date('Y-m-d H:i:s'), $id,
        ]);

        return $this->redirect(
            '/products',
            $active === 1 ? 'Product restored to the catalogue.' : 'Product archived. Its history is kept.'
        );
    }

    /** @return array<string,mixed>|null */
    private function validated(): ?array
    {
        $v = new Validate($this->request->post);
        $v->required('sku', 'SKU')
          ->required('name', 'Product name')
          ->numeric('cost_price', 'Cost price')
          ->numeric('sale_price', 'Sale price')
          ->numeric('gst_rate', 'GST rate')
          ->in('tracking', 'Tracking', ['imei', 'quantity']);

        if ($v->fails()) {
            $this->back($v->errors());
            return null;
        }

        $tracking = $this->request->string('tracking', 'quantity');
        $brandId = $this->request->int('brand_id') ?: null;
        $categoryId = $this->request->int('category_id') ?: null;

        return [
            'sku'           => strtoupper($this->request->string('sku')),
            'name'          => $this->request->string('name'),
            'brand_id'      => $brandId,
            'category_id'   => $categoryId,
            'tracking'      => $tracking === 'imei' ? 'imei' : 'quantity',
            'cost_price'    => $this->request->float('cost_price'),
            'sale_price'    => $this->request->float('sale_price'),
            'gst_rate'      => $this->request->float('gst_rate'),
            'hsn_code'      => $this->request->string('hsn_code') ?: null,
            'low_stock_at'  => max(0, $this->request->int('low_stock_at', 3)),
        ];
    }

    /** @return array<string,mixed> */
    private function find(int $id): array
    {
        $product = Database::first(
            'SELECT p.*, b.name brand_name, c.name category_name, c.kind category_kind,
                    COALESCE(v.stock, 0) stock, COALESCE(v.stock, 0) * p.cost_price stock_value
               FROM products p
               LEFT JOIN brands b ON b.id = p.brand_id
               LEFT JOIN categories c ON c.id = p.category_id
               LEFT JOIN v_product_stock v ON v.product_id = p.id
              WHERE p.id = ?',
            [$id]
        );

        if ($product === null) {
            throw new HttpException(404, 'That product does not exist.');
        }

        return $product;
    }
}
