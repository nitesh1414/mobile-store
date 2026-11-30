<?php
declare(strict_types=1);

namespace MobiStock\Controllers;

use MobiStock\Core\Auth;
use MobiStock\Core\Database;
use MobiStock\Core\Response;
use MobiStock\Core\Validate;
use MobiStock\Http\Controller;
use MobiStock\Services\Activity;

/**
 * Store settings (receipt header, GSTIN, invoice terms) and the reference
 * lists -- brands, categories and finance companies -- that power the forms.
 */
final class SettingController extends Controller
{
    /**
     * Editable key/value settings, grouped for the settings screen.
     * The key is what lands in the settings table.
     */
    private const SETTINGS = [
        'Store identity' => [
            'store_name'    => ['Store name', 'text', 'MobiStock'],
            'store_address' => ['Address', 'text', ''],
            'store_phone'   => ['Phone', 'text', ''],
            'store_email'   => ['Email', 'text', ''],
        ],
        'Tax' => [
            'store_gstin' => ['GSTIN', 'text', ''],
            'invoice_terms' => ['Invoice terms', 'textarea', 'Goods once sold are not returnable without the original invoice.'],
        ],
        'Operations' => [
            'low_stock_default' => ['Default low-stock level', 'number', '3'],
            'emi_enabled'       => ['Enable EMI at the till', 'toggle', '1'],
        ],
    ];

    public function index(): Response
    {
        $rows = Database::select('SELECT * FROM settings');
        $stored = [];
        foreach ($rows as $row) {
            $stored[$row['key']] = $row['value'];
        }

        return $this->view('settings/index', [
            'title'    => 'Settings',
            'groups'   => self::SETTINGS,
            'stored'   => $stored,
        ]);
    }

    public function update(): Response
    {
        $this->verifyCsrf();

        $saved = 0;
        foreach (self::SETTINGS as $fields) {
            foreach ($fields as $key => [$label, $type]) {
                if ($type === 'toggle') {
                    $value = $this->request->bool($key) ? '1' : '0';
                } else {
                    if (!$this->request->has($key)) {
                        continue;
                    }
                    $value = trim($this->request->string($key));
                }

                $exists = Database::first('SELECT `key` FROM settings WHERE `key` = ?', [$key]);
                if ($exists === null) {
                    Database::insert('INSERT INTO settings (`key`, `value`, updated_at) VALUES (?, ?, ?)',
                        [$key, $value, date('Y-m-d H:i:s')]);
                } else {
                    Database::execute('UPDATE settings SET `value` = ?, updated_at = ? WHERE `key` = ?',
                        [$value, date('Y-m-d H:i:s'), $key]);
                }
                $saved++;
            }
        }

        Activity::record(Auth::id(), 'settings.updated', 'settings', null, $saved . ' settings updated');

        return $this->redirect('/settings', 'Settings saved.');
    }

    public function masters(): Response
    {
        return $this->view('settings/masters', [
            'title'      => 'Masters',
            'brands'     => Database::select(
                'SELECT b.*, (SELECT COUNT(*) FROM products p WHERE p.brand_id = b.id) products
                   FROM brands b ORDER BY b.name'
            ),
            'categories' => Database::select(
                'SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) products
                   FROM categories c ORDER BY c.kind, c.name'
            ),
            'finance'    => Database::select(
                "SELECT f.*, (SELECT COUNT(*) FROM sales s WHERE s.finance_company_id = f.id) sales
                   FROM finance_companies f ORDER BY f.name"
            ),
        ]);
    }

    public function storeBrand(): Response
    {
        $this->verifyCsrf();
        $name = trim($this->request->string('name'));
        if ($name === '') {
            return $this->back(['brand' => 'Enter a brand name.']);
        }
        if (Database::first('SELECT id FROM brands WHERE name = ?', [$name]) !== null) {
            return $this->back(['brand' => 'That brand already exists.']);
        }

        Database::insert('INSERT INTO brands (name, created_at) VALUES (?, ?)', [$name, date('Y-m-d H:i:s')]);
        Activity::record(Auth::id(), 'brand.created', 'brand', null, $name);

        return $this->redirect('/masters', 'Brand added.');
    }

    public function storeCategory(): Response
    {
        $this->verifyCsrf();
        $name = trim($this->request->string('name'));
        $kind = $this->request->string('kind', 'handset');

        if ($name === '') {
            return $this->back(['category' => 'Enter a category name.']);
        }
        if (!in_array($kind, ['handset', 'accessory', 'service'], true)) {
            $kind = 'handset';
        }
        if (Database::first('SELECT id FROM categories WHERE name = ?', [$name]) !== null) {
            return $this->back(['category' => 'That category already exists.']);
        }

        Database::insert('INSERT INTO categories (name, kind, created_at) VALUES (?, ?, ?)',
            [$name, $kind, date('Y-m-d H:i:s')]);
        Activity::record(Auth::id(), 'category.created', 'category', null, $name . ' (' . $kind . ')');

        return $this->redirect('/masters', 'Category added.');
    }

    public function storeFinance(): Response
    {
        $this->verifyCsrf();

        $v = new Validate($this->request->post);
        $v->required('name', 'Company name')->numeric('interest', 'Interest rate')->numeric('tenure_max', 'Maximum tenure');
        if ($v->fails()) {
            return $this->back($v->errors());
        }

        $name = trim($this->request->string('name'));
        if (Database::first('SELECT id FROM finance_companies WHERE name = ?', [$name]) !== null) {
            return $this->back(['name' => 'That finance company already exists.']);
        }

        Database::insert(
            'INSERT INTO finance_companies (name, interest, tenure_max, is_active) VALUES (?, ?, ?, 1)',
            [$name, $this->request->float('interest'), max(1, $this->request->int('tenure_max', 12))]
        );
        Activity::record(Auth::id(), 'finance.created', 'finance_company', null, $name);

        return $this->redirect('/masters', 'Finance company added.');
    }
}
