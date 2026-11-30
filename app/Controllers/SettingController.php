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

    /**
     * Rename a brand. Product rows point at the id, so a rename updates every
     * product that uses it without touching the products themselves.
     */
    public function updateBrand(array $params): Response
    {
        $this->verifyCsrf();
        $id = (int) ($params['id'] ?? 0);
        $name = trim($this->request->string('name'));

        $brand = Database::first('SELECT id, name FROM brands WHERE id = ?', [$id]);
        if ($brand === null) {
            throw new \MobiStock\Core\HttpException(404, 'That brand no longer exists.');
        }
        if ($name === '') {
            return $this->back(['brand_edit' => 'Enter a brand name.']);
        }
        if (Database::first('SELECT id FROM brands WHERE name = ? AND id <> ?', [$name, $id]) !== null) {
            return $this->back(['brand_edit' => 'Another brand already uses that name.']);
        }

        if ($name !== $brand['name']) {
            Database::execute('UPDATE brands SET name = ? WHERE id = ?', [$name, $id]);
            Activity::record(Auth::id(), 'brand.renamed', 'brand', $id, $brand['name'] . ' to ' . $name);
        }

        return $this->redirect('/masters', 'Brand updated.');
    }

    /**
     * Delete a brand.
     *
     * The foreign key is ON DELETE SET NULL, so the database would happily
     * orphan every product that used it. Refuse instead: a missing brand on a
     * catalogue item is data loss disguised as a successful delete. The
     * products must be recategorised first, or the brand renamed.
     */
    public function destroyBrand(array $params): Response
    {
        $this->verifyCsrf();
        $id = (int) ($params['id'] ?? 0);

        $brand = Database::first('SELECT id, name FROM brands WHERE id = ?', [$id]);
        if ($brand === null) {
            throw new \MobiStock\Core\HttpException(404, 'That brand no longer exists.');
        }

        $used = (int) Database::scalar('SELECT COUNT(*) FROM products WHERE brand_id = ?', [$id]);
        if ($used > 0) {
            return $this->redirect(
                '/masters',
                'Cannot delete ' . $brand['name'] . ': ' . $used . ' product'
                    . ($used === 1 ? '' : 's') . ' still use it. Rename it instead, or change those products first.',
                'error'
            );
        }

        Database::execute('DELETE FROM brands WHERE id = ?', [$id]);
        Activity::record(Auth::id(), 'brand.deleted', 'brand', $id, $brand['name']);

        return $this->redirect('/masters', 'Brand deleted.');
    }

    /** Rename a category, or move it between handset, accessory and service. */
    public function updateCategory(array $params): Response
    {
        $this->verifyCsrf();
        $id = (int) ($params['id'] ?? 0);
        $name = trim($this->request->string('name'));
        $kind = $this->request->string('kind', 'handset');

        $category = Database::first('SELECT id, name, kind FROM categories WHERE id = ?', [$id]);
        if ($category === null) {
            throw new \MobiStock\Core\HttpException(404, 'That category no longer exists.');
        }
        if ($name === '') {
            return $this->back(['category_edit' => 'Enter a category name.']);
        }
        if (!in_array($kind, ['handset', 'accessory', 'service'], true)) {
            $kind = (string) $category['kind'];
        }
        if (Database::first('SELECT id FROM categories WHERE name = ? AND id <> ?', [$name, $id]) !== null) {
            return $this->back(['category_edit' => 'Another category already uses that name.']);
        }

        if ($name !== $category['name'] || $kind !== $category['kind']) {
            Database::execute('UPDATE categories SET name = ?, kind = ? WHERE id = ?', [$name, $kind, $id]);
            Activity::record(Auth::id(), 'category.updated', 'category', $id,
                $category['name'] . ' (' . $category['kind'] . ') to ' . $name . ' (' . $kind . ')');
        }

        return $this->redirect('/masters', 'Category updated.');
    }

    /** Delete a category, refusing while products still reference it. */
    public function destroyCategory(array $params): Response
    {
        $this->verifyCsrf();
        $id = (int) ($params['id'] ?? 0);

        $category = Database::first('SELECT id, name FROM categories WHERE id = ?', [$id]);
        if ($category === null) {
            throw new \MobiStock\Core\HttpException(404, 'That category no longer exists.');
        }

        $used = (int) Database::scalar('SELECT COUNT(*) FROM products WHERE category_id = ?', [$id]);
        if ($used > 0) {
            return $this->redirect(
                '/masters',
                'Cannot delete ' . $category['name'] . ': ' . $used . ' product'
                    . ($used === 1 ? '' : 's') . ' still use it. Rename it instead, or change those products first.',
                'error'
            );
        }

        Database::execute('DELETE FROM categories WHERE id = ?', [$id]);
        Activity::record(Auth::id(), 'category.deleted', 'category', $id, $category['name']);

        return $this->redirect('/masters', 'Category deleted.');
    }

    /**
     * Update a finance company's name, rate and tenure.
     *
     * Existing EMI sales keep the finance_company_id, so a rate change applies
     * to future plans only -- past sales already have their figures stored.
     */
    public function updateFinance(array $params): Response
    {
        $this->verifyCsrf();
        $id = (int) ($params['id'] ?? 0);

        $company = Database::first('SELECT id, name FROM finance_companies WHERE id = ?', [$id]);
        if ($company === null) {
            throw new \MobiStock\Core\HttpException(404, 'That finance company no longer exists.');
        }

        $v = new Validate($this->request->post);
        $v->required('name', 'Company name')->numeric('interest', 'Interest rate')->numeric('tenure_max', 'Maximum tenure');
        if ($v->fails()) {
            return $this->back(['finance_edit' => implode(' ', $v->errors())]);
        }

        $name = trim($this->request->string('name'));
        if (Database::first('SELECT id FROM finance_companies WHERE name = ? AND id <> ?', [$name, $id]) !== null) {
            return $this->back(['finance_edit' => 'Another finance company already uses that name.']);
        }

        Database::execute(
            'UPDATE finance_companies SET name = ?, interest = ?, tenure_max = ? WHERE id = ?',
            [$name, $this->request->float('interest'), max(1, $this->request->int('tenure_max', 12)), $id]
        );
        Activity::record(Auth::id(), 'finance.updated', 'finance_company', $id, $name);

        return $this->redirect('/masters', 'Finance company updated.');
    }

    /**
     * Delete a finance company.
     *
     * The schema is ON DELETE SET NULL, which would erase the scheme name from
     * historical sales. Keep the record if it has been used; the status toggle
     * exists precisely so an unused-so-far company can be retired without
     * rewriting sales history.
     */
    public function destroyFinance(array $params): Response
    {
        $this->verifyCsrf();
        $id = (int) ($params['id'] ?? 0);

        $company = Database::first('SELECT id, name FROM finance_companies WHERE id = ?', [$id]);
        if ($company === null) {
            throw new \MobiStock\Core\HttpException(404, 'That finance company no longer exists.');
        }

        $used = (int) Database::scalar('SELECT COUNT(*) FROM sales WHERE finance_company_id = ?', [$id]);
        if ($used > 0) {
            return $this->redirect(
                '/masters',
                'Cannot delete ' . $company['name'] . ': ' . $used . ' EMI sale'
                    . ($used === 1 ? ' refers' : 's refer') . ' to it. Mark it inactive instead so the history stays intact.',
                'error'
            );
        }

        Database::execute('DELETE FROM finance_companies WHERE id = ?', [$id]);
        Activity::record(Auth::id(), 'finance.deleted', 'finance_company', $id, $company['name']);

        return $this->redirect('/masters', 'Finance company deleted.');
    }

    /** Turn an EMI scheme on or off without touching sales that used it. */
    public function toggleFinance(array $params): Response
    {
        $this->verifyCsrf();
        $id = (int) ($params['id'] ?? 0);

        $company = Database::first('SELECT id, name, is_active FROM finance_companies WHERE id = ?', [$id]);
        if ($company === null) {
            throw new \MobiStock\Core\HttpException(404, 'That finance company no longer exists.');
        }

        $next = (int) $company['is_active'] === 1 ? 0 : 1;
        Database::execute('UPDATE finance_companies SET is_active = ? WHERE id = ?', [$next, $id]);
        Activity::record(Auth::id(), 'finance.' . ($next === 1 ? 'enabled' : 'disabled'),
            'finance_company', $id, (string) $company['name']);

        return $this->redirect('/masters', $company['name'] . ($next === 1 ? ' is now active.' : ' is now inactive.'));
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
