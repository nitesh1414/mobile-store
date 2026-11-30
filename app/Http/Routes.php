<?php
declare(strict_types=1);

namespace MobiStock\Http;

use MobiStock\Controllers\ActivityController;
use MobiStock\Controllers\AuthController;
use MobiStock\Controllers\CustomerController;
use MobiStock\Controllers\DashboardController;
use MobiStock\Controllers\ExpenseController;
use MobiStock\Controllers\PaymentController;
use MobiStock\Controllers\PosController;
use MobiStock\Controllers\ProductController;
use MobiStock\Controllers\PurchaseController;
use MobiStock\Controllers\ReportController;
use MobiStock\Controllers\SaleController;
use MobiStock\Controllers\SettingController;
use MobiStock\Controllers\StockController;
use MobiStock\Controllers\SupplierController;
use MobiStock\Controllers\UserController;

/**
 * The whole address space of the application.
 *
 * The 4th argument is the capability required; the router enforces it before
 * the controller is constructed. `null` means "signed in", and those routes
 * live in AuthController which handles the login flow itself.
 */
final class Routes
{
    public static function register(Router $r): void
    {
        // ------------------------------------------------------------- auth
        $r->get('/', AuthController::class, 'home');
        $r->get('/login', AuthController::class, 'showLogin');
        $r->post('/login', AuthController::class, 'login');
        $r->post('/logout', AuthController::class, 'logout');
        $r->get('/health', AuthController::class, 'health');

        // -------------------------------------------------------- dashboard
        $r->get('/dashboard', DashboardController::class, 'index', 'dashboard.view');

        // -------------------------------------------------------------- POS
        $r->get('/pos', PosController::class, 'index', 'pos.view');
        $r->post('/pos/checkout', PosController::class, 'checkout', 'sales.create');
        $r->get('/pos/units', PosController::class, 'units', 'pos.view');
        $r->get('/pos/customers', PosController::class, 'customers', 'pos.view');

        // ------------------------------------------------------------ sales
        $r->get('/sales', SaleController::class, 'index', 'sales.view');
        $r->get('/sales/create', SaleController::class, 'create', 'sales.create');
        $r->post('/sales', SaleController::class, 'store', 'sales.create');
        $r->get('/sales/{id}', SaleController::class, 'show', 'sales.view');
        $r->get('/sales/{id}/invoice', SaleController::class, 'invoice', 'sales.view');
        $r->post('/sales/{id}/cancel', SaleController::class, 'cancel', 'sales.cancel');
        $r->get('/sales/{id}/return', SaleController::class, 'returnForm', 'sales.return');
        $r->post('/sales/{id}/return', SaleController::class, 'storeReturn', 'sales.return');

        // -------------------------------------------------------- purchases
        $r->get('/purchases', PurchaseController::class, 'index', 'purchases.view');
        $r->get('/purchases/create', PurchaseController::class, 'create', 'purchases.create');
        $r->post('/purchases', PurchaseController::class, 'store', 'purchases.create');
        $r->get('/purchases/{id}', PurchaseController::class, 'show', 'purchases.view');
        $r->post('/purchases/{id}/cancel', PurchaseController::class, 'cancel', 'purchases.cancel');

        // --------------------------------------------------------- products
        $r->get('/products', ProductController::class, 'index', 'products.view');
        $r->get('/products/create', ProductController::class, 'create', 'products.manage');
        $r->post('/products', ProductController::class, 'store', 'products.manage');
        $r->get('/products/{id}', ProductController::class, 'show', 'products.view');
        $r->get('/products/{id}/edit', ProductController::class, 'edit', 'products.manage');
        $r->post('/products/{id}', ProductController::class, 'update', 'products.manage');
        $r->post('/products/{id}/archive', ProductController::class, 'archive', 'products.manage');

        // ------------------------------------------------------------ stock
        $r->get('/stock', StockController::class, 'index', 'stock.view');
        $r->get('/stock/units', StockController::class, 'units', 'stock.view');
        $r->get('/stock/movements', StockController::class, 'movements', 'stock.view');
        $r->get('/stock/adjust', StockController::class, 'adjustForm', 'stock.adjust');
        $r->post('/stock/adjust', StockController::class, 'adjust', 'stock.adjust');
        $r->post('/stock/units/{id}/status', StockController::class, 'unitStatus', 'stock.adjust');

        // -------------------------------------------------------- customers
        $r->get('/customers', CustomerController::class, 'index', 'customers.view');
        $r->get('/customers/create', CustomerController::class, 'create', 'customers.manage');
        $r->post('/customers', CustomerController::class, 'store', 'customers.manage');
        $r->get('/customers/{id}', CustomerController::class, 'show', 'customers.view');
        $r->get('/customers/{id}/edit', CustomerController::class, 'edit', 'customers.manage');
        $r->post('/customers/{id}', CustomerController::class, 'update', 'customers.manage');

        // -------------------------------------------------------- suppliers
        $r->get('/suppliers', SupplierController::class, 'index', 'suppliers.view');
        $r->get('/suppliers/create', SupplierController::class, 'create', 'suppliers.manage');
        $r->post('/suppliers', SupplierController::class, 'store', 'suppliers.manage');
        $r->get('/suppliers/{id}', SupplierController::class, 'show', 'suppliers.view');
        $r->get('/suppliers/{id}/edit', SupplierController::class, 'edit', 'suppliers.manage');
        $r->post('/suppliers/{id}', SupplierController::class, 'update', 'suppliers.manage');

        // --------------------------------------------------------- payments
        $r->get('/payments', PaymentController::class, 'index', 'payments.view');
        $r->post('/payments', PaymentController::class, 'store', 'payments.record');

        // --------------------------------------------------------- expenses
        $r->get('/expenses', ExpenseController::class, 'index', 'expenses.view');
        $r->get('/expenses/create', ExpenseController::class, 'create', 'expenses.manage');
        $r->post('/expenses', ExpenseController::class, 'store', 'expenses.manage');
        $r->post('/expenses/{id}/delete', ExpenseController::class, 'destroy', 'expenses.manage');

        // ---------------------------------------------------------- reports
        $r->get('/reports', ReportController::class, 'index', 'reports.view');
        $r->get('/reports/sales', ReportController::class, 'sales', 'reports.view');
        $r->get('/reports/stock', ReportController::class, 'stock', 'reports.view');
        $r->get('/reports/profit', ReportController::class, 'profit', 'reports.view');
        $r->get('/reports/gst', ReportController::class, 'gst', 'reports.view');
        $r->get('/reports/emi', ReportController::class, 'emi', 'reports.view');
        $r->get('/reports/export/{report}', ReportController::class, 'export', 'reports.view');

        // ------------------------------------------------------------ users
        $r->get('/users', UserController::class, 'index', 'users.view');
        $r->get('/users/create', UserController::class, 'create', 'users.manage');
        $r->post('/users', UserController::class, 'store', 'users.manage');
        $r->get('/users/{id}/edit', UserController::class, 'edit', 'users.manage');
        $r->post('/users/{id}', UserController::class, 'update', 'users.manage');
        $r->post('/users/{id}/toggle', UserController::class, 'toggle', 'users.manage');

        // --------------------------------------------------------- settings
        $r->get('/settings', SettingController::class, 'index', 'settings.manage');
        $r->post('/settings', SettingController::class, 'update', 'settings.manage');
        $r->get('/masters', SettingController::class, 'masters', 'masters.manage');
        $r->post('/masters/brands', SettingController::class, 'storeBrand', 'masters.manage');
        $r->post('/masters/categories', SettingController::class, 'storeCategory', 'masters.manage');
        $r->post('/masters/finance', SettingController::class, 'storeFinance', 'masters.manage');

        // Edit and remove reference data. Deletes refuse while anything still
        // points at the record, so history cannot be silently orphaned.
        $r->post('/masters/brands/{id}', SettingController::class, 'updateBrand', 'masters.manage');
        $r->post('/masters/brands/{id}/delete', SettingController::class, 'destroyBrand', 'masters.manage');
        $r->post('/masters/categories/{id}', SettingController::class, 'updateCategory', 'masters.manage');
        $r->post('/masters/categories/{id}/delete', SettingController::class, 'destroyCategory', 'masters.manage');
        $r->post('/masters/finance/{id}', SettingController::class, 'updateFinance', 'masters.manage');
        $r->post('/masters/finance/{id}/delete', SettingController::class, 'destroyFinance', 'masters.manage');
        $r->post('/masters/finance/{id}/toggle', SettingController::class, 'toggleFinance', 'masters.manage');

        // --------------------------------------------------------- activity
        $r->get('/activity', ActivityController::class, 'index', 'activity.view');
    }
}
