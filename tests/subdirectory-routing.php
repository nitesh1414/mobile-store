<?php
declare(strict_types=1);

function csrf_field(): string
{
    return '';
}

function old(string $key, mixed $default = ''): string
{
    return (string) ($default ?? '');
}

function errors_for(string $key): string
{
    return '';
}

require dirname(__DIR__) . '/app/Core/Config.php';
require dirname(__DIR__) . '/app/Core/Request.php';
require dirname(__DIR__) . '/app/Core/Response.php';
require dirname(__DIR__) . '/app/Core/helpers.php';

$checks = 0;
$expect = static function (bool $condition, string $message) use (&$checks): void {
    $checks++;
    if (!$condition) {
        throw new RuntimeException('Test failed: ' . $message);
    }
};

$render = static function (string $view, array $data): string {
    extract($data, EXTR_SKIP);
    ob_start();
    require dirname(__DIR__) . '/app/Views/' . $view . '.php';
    return (string) ob_get_clean();
};

$_SERVER['SCRIPT_NAME'] = '/LIVEpro/mobile-app/public/index.php';
$_SERVER['REQUEST_URI'] = '/LIVEpro/mobile-app/suppliers/4/edit';
$_SERVER['REQUEST_METHOD'] = 'GET';

$supplierHtml = $render('suppliers/form', [
    'supplier' => ['id' => 4, 'name' => 'Supplier A', 'phone' => '9876543210', 'is_active' => 1],
]);
$expect(str_contains($supplierHtml, 'method="post" action="/LIVEpro/mobile-app/suppliers/4"'), 'supplier edit posts beneath the installation base path');
$expect(str_contains($supplierHtml, 'href="/LIVEpro/mobile-app/suppliers/4">Cancel'), 'supplier edit cancel stays beneath the installation base path');

$customerHtml = $render('customers/form', [
    'customer' => ['id' => 5, 'name' => 'Customer A', 'phone' => '9876543211', 'is_active' => 1],
]);
$expect(str_contains($customerHtml, 'method="post" action="/LIVEpro/mobile-app/customers/5"'), 'customer edit posts beneath the installation base path');
$expect(str_contains($customerHtml, 'href="/LIVEpro/mobile-app/customers/5">Cancel'), 'customer edit cancel stays beneath the installation base path');

$productHtml = $render('products/form', [
    'product' => ['id' => 6, 'name' => 'Phone A', 'sku' => 'PHONE-A', 'tracking' => 'imei', 'gst_rate' => 18],
    'brands' => [],
    'categories' => [],
]);
$expect(str_contains($productHtml, 'method="post" action="/LIVEpro/mobile-app/products/6"'), 'product edit posts beneath the installation base path');
$expect(str_contains($productHtml, 'href="/LIVEpro/mobile-app/products/6">Cancel'), 'product edit cancel stays beneath the installation base path');

$userHtml = $render('users/form', [
    'staff' => ['id' => 7, 'name' => 'Staff A', 'email' => 'staff@example.test', 'phone' => '', 'role' => 'admin', 'is_active' => 1],
    'roles' => ['admin' => 'Administrator'],
]);
$expect(str_contains($userHtml, 'method="post" action="/LIVEpro/mobile-app/users/7"'), 'staff edit posts beneath the installation base path');
$expect(str_contains($userHtml, 'href="/LIVEpro/mobile-app/users">Cancel'), 'staff cancel stays beneath the installation base path');

$_SERVER['REQUEST_METHOD'] = 'POST';
$_SERVER['REQUEST_URI'] = '/LIVEpro/mobile-app/suppliers/4';
$request = \MobiStock\Core\Request::capture();
$expect($request->path === '/suppliers/4', 'the posted subdirectory URL resolves to the supplier update route');
$redirect = \MobiStock\Core\Response::redirect('/suppliers/4');
$expect($redirect->headers['Location'] === '/LIVEpro/mobile-app/suppliers/4', 'the update redirect preserves the installation base path');

$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['REQUEST_URI'] = '/suppliers/4/edit';
$_SERVER['REQUEST_METHOD'] = 'GET';
$rootSupplierHtml = $render('suppliers/form', [
    'supplier' => ['id' => 4, 'name' => 'Supplier A', 'phone' => '9876543210', 'is_active' => 1],
]);
$expect(str_contains($rootSupplierHtml, 'method="post" action="/suppliers/4"'), 'supplier edit still posts correctly at the domain root');

printf("subdirectory form routing: %d checks passed\n", $checks);
