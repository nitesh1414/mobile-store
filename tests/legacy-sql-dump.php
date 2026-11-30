<?php
declare(strict_types=1);

require dirname(__DIR__) . '/app/Services/LegacyMigrationException.php';
require dirname(__DIR__) . '/app/Services/LegacySqlDump.php';
require dirname(__DIR__) . '/app/Services/LegacyMigrationAudit.php';

use MobiStock\Services\LegacyMigrationAudit;
use MobiStock\Services\LegacyMigrationException;
use MobiStock\Services\LegacySqlDump;

$checks = 0;
$expect = static function (bool $condition, string $message) use (&$checks): void {
    $checks++;
    if (!$condition) {
        throw new RuntimeException('Test failed: ' . $message);
    }
};

$sql = <<<'SQL'
/* INSERT INTO `company_details` (`id`,`name`,`details`) VALUES (99,'ignored','comment'); */
CREATE TABLE `company_details` (`id` int, `name` text, `details` text);
INSERT INTO `company_details` (`id`,`name`,`details`) VALUES
(1,'ACME','It\'s a phone, model (A) -- INSERT INTO `company_details` (`id`) VALUES (99);'),
(2,'Second','line one\nline two');
-- a second values block must not replace the first one
insert into `company_details` (`details`,`name`,`id`) values (NULL,'Third',3);
INSERT INTO `users` (`id`,`name`) VALUES (1,'not in the allowlist');
SQL;

$parsed = LegacySqlDump::parseDetailed($sql);
$rows = $parsed['tables'];
$expect(count($rows['company_details'] ?? []) === 3, 'all insert blocks and tuples are retained');
$expect($rows['company_details'][0]['id'] === '1', 'first row id is decoded');
$expect($rows['company_details'][0]['name'] === 'ACME', 'plain string value is decoded');
$expect(
    $rows['company_details'][0]['details'] === "It's a phone, model (A) -- INSERT INTO `company_details` (`id`) VALUES (99);",
    'escaped quote, comma, parentheses and SQL-looking text remain data'
);
$expect($rows['company_details'][1]['details'] === "line one\nline two", 'backslash newline escape is decoded');
$expect($rows['company_details'][2]['id'] === '3', 'reordered insert columns are mapped by name');
$expect($rows['company_details'][2]['details'] === null, 'SQL NULL stays null');
$expect(!isset($rows['users']), 'tables outside the allowlist are ignored');
$expect($parsed['unsupported_insert_tables'] === ['users'], 'unsupported INSERT tables are reported instead of being silently accepted');

$staffSql = "INSERT INTO `salesman_details` (`id`,`name`,`address`,`contact1`,`contact2`,`dob`,`date_join`,`payment`,`username`,`password`,`role`,`img`) VALUES (1,'Salesman','','','','2016-01-01','2016-01-01',0,'legacy','plaintext','admin','user.png');";
$staff = LegacySqlDump::parseDetailed($staffSql);
$expect(!array_key_exists('password', $staff['tables']['salesman_details'][0]), 'legacy plaintext staff passwords are not retained');

$latin1 = "INSERT INTO `company_details` (`id`,`name`) VALUES (4,'Caf\xE9');";
$decoded = LegacySqlDump::parse($latin1);
$expect($decoded['company_details'][0]['name'] === "Caf\xC3\xA9", 'latin1 data is converted to UTF-8');

$threw = false;
try {
    LegacySqlDump::parse("INSERT INTO `company_details` (`id`,`name`) VALUES (1);");
} catch (LegacyMigrationException) {
    $threw = true;
}
$expect($threw, 'a tuple whose value count does not match its column list is rejected');

$audit = LegacyMigrationAudit::build([
    'product_details' => [['id' => '1', 'name' => 'Acme']],
    'company_model' => [['id' => '1', 'product' => 'Acme', 'model' => 'Phone A']],
    'supplier_details' => [['id' => '1', 'supplier_name' => 'Supplier A']],
    'finance' => [['id' => '1', 'name' => 'Financer A']],
    'stock_entries' => [[
        'id' => '1', 'billnumber' => 'P-1', 'supplier_id' => '1', 'product_id' => '1',
        'model_no' => '1', 'imei_1' => '12345678901234', 'imei_2' => '0',
        'total' => '100.00', 'status' => '1',
    ]],
    'stock_sales' => [[
        'id' => '1', 'billnumber' => 'S-1', 'model_no' => '1',
        'imei1' => '12345678901234', 'imei2' => '00', 'total' => '120.00', 'category' => 'Mobile',
    ], [
        'id' => '2', 'billnumber' => 'S-2', 'model_no' => '',
        'imei1' => '99999999999999', 'imei2' => '0', 'total' => '50.00', 'category' => 'Mobile',
    ]],
    'transactions' => [[
        'id' => '1', 'bill_no' => 'P-1', 'type' => 'entry', 'finance' => '1', 'ftotal' => '110.00',
        'payment' => '80.00', 'balance' => '30.00',
    ], [
        'id' => '2', 'bill_no' => 'S-1', 'type' => 'sales', 'finance' => '9', 'ftotal' => '125.00',
        'payment' => '125.00', 'balance' => '0.00',
    ]],
    'gst_pur_trans' => [],
    'gst_transaction' => [[
        'id' => '1', 'billno' => 'S-1', 'total' => '125.00', 'payment' => '125.00', 'balance' => '0.00',
    ]],
    'total_trans' => [],
    'sales_return' => [[
        'id' => '1', 'billnumber' => 'R-1', 'model_no' => 'Phone A',
        'imei1' => '12345678901234', 'imei2' => '0', 'status' => 'return',
    ]],
], ['unmapped_table']);
$expect($audit['read_only'] === true && $audit['import_performed'] === false, 'audit never writes imported data');
$expect($audit['readiness']['import_ready'] === false && $audit['readiness']['importer_implemented'] === false, 'the report fails closed and does not claim an importer exists');
$expect(in_array('purchase_totals_need_per_bill_reconciliation', $audit['readiness']['blocking_reasons'], true), 'unresolved purchase totals block migration readiness');
$expect(str_contains($audit['readiness']['recommended_disposition'], 'read-only preflight'), 'the recommended disposition preserves read-only review');
$expect($audit['source']['unsupported_insert_tables'] === ['unmapped_table'], 'unsupported source tables make the report explicit');
$expect($audit['source']['fixture_counts_match'] === false, 'synthetic audit data is not mistaken for the full fixture');
$expect($audit['masters_and_references']['transactions_with_nonzero_finance_ref'] === 2, 'nonzero finance references are counted');
$expect($audit['masters_and_references']['transactions_invalid_finance_refs'] === 1, 'finance references without a matching finance row are flagged');
$expect($audit['purchases']['stock_line_total_vs_transaction_ftotal_mismatches'] === 1, 'purchase total disagreement is reported');
$expect($audit['sales']['stock_sales_total_vs_gst_total_mismatches'] === 1, 'sale line/header disagreement is reported');
$expect($audit['sales']['stock_linkage']['matched_rows'] === 1, 'a unique sale-to-stock identifier is matched');
$expect($audit['sales']['stock_linkage']['unmatched_rows'] === 1, 'an unmatched sale identifier is counted');
$expect($audit['sales']['stock_linkage']['unmatched_examples'][0]['table'] === 'stock_sales', 'sale exceptions identify their source table');
$expect($audit['sales']['stock_status_code_counts']['status_1'] === 1, 'numeric status codes remain labelled in the report');
$expect($audit['returns']['stock_linkage']['rows_with_candidate_status_not_expected'] === 1, 'a matched supplier return with a conflicting status is flagged');
$expect($audit['returns']['stock_linkage']['status_exception_examples'][0]['table'] === 'sales_return', 'return exceptions identify their source table');
$expect($audit['sales']['stock_status_changes_safe'] === false, 'audit never authorizes an inferred status change');

printf("legacy SQL parser and audit: %d checks passed\n", $checks);
