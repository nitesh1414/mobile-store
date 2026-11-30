<?php
declare(strict_types=1);

namespace MobiStock\Services;

/**
 * Read-only reconciliation of the supported LivePros dump tables.
 *
 * The report intentionally does not select a winning financial header, invent
 * a payment history, or change a stock status. Its output is a preflight for a
 * later import after the source exceptions have been reconciled.
 */
final class LegacyMigrationAudit
{
    /** @var array<string,int> Counts confirmed against livepros_mobile_new.sql. */
    public const FIXTURE_COUNTS = [
        'acc_avail' => 1,
        'acc_entries' => 1,
        'acc_transactions' => 1,
        'bank_account' => 1,
        'category_details' => 2,
        'chequebook' => 2126,
        'cmp_credit' => 172,
        'company_details' => 2,
        'company_model' => 1619,
        'cus_chequebook' => 63,
        'finance' => 10,
        'gst_pur_trans' => 1907,
        'gst_transaction' => 5486,
        'mobile_gst' => 2,
        'mobile_hsn' => 14,
        'product_details' => 88,
        'sales_return' => 131,
        'salesman_details' => 1,
        'scheme' => 1,
        'stock_avail' => 79,
        'stock_entries' => 5883,
        'stock_sales' => 5471,
        'supplier_details' => 75,
        'total_trans' => 12019,
        'transactions' => 7355,
        'wishesh' => 1,
    ];

    /**
     * @param array<string,list<array<string,string|null>>> $tables
     * @param list<string> $unsupportedInsertTables
     */
    public static function build(array $tables, array $unsupportedInsertTables = []): array
    {
        $counts = [];
        foreach (self::FIXTURE_COUNTS as $table => $_) {
            $counts[$table] = count($tables[$table] ?? []);
        }
        foreach ($tables as $table => $rows) {
            if (!array_key_exists($table, $counts)) {
                $counts[$table] = count($rows);
            }
        }
        ksort($counts);

        $expectedMismatches = [];
        foreach (self::FIXTURE_COUNTS as $table => $expected) {
            $actual = count($tables[$table] ?? []);
            if ($actual !== $expected) {
                $expectedMismatches[$table] = ['expected' => $expected, 'actual' => $actual];
            }
        }

        $stockEntries = $tables['stock_entries'] ?? [];
        $stockSales = $tables['stock_sales'] ?? [];
        $transactions = $tables['transactions'] ?? [];
        $totalTransactions = $tables['total_trans'] ?? [];
        $gstSales = $tables['gst_transaction'] ?? [];
        $gstPurchases = $tables['gst_pur_trans'] ?? [];
        $returns = $tables['sales_return'] ?? [];

        $stockByBill = self::group($stockEntries, 'billnumber');
        $stockSalesByBill = self::group($stockSales, 'billnumber');
        $purchaseTransactions = self::groupByType($transactions, 'entry', 'bill_no');
        $saleTransactions = self::groupByType($transactions, 'sales', 'bill_no');
        $saleTransactionsIncludingBlank = self::groupByType($transactions, 'sales', 'bill_no', true);
        $gstSalesByBill = self::group($gstSales, 'billno');
        $gstPurchasesByBill = self::group($gstPurchases, 'billno');
        $purchaseTotalTransactionsByBill = self::groupByType($totalTransactions, 'entry', 'bill_no');
        $saleTotalTransactionsByBill = self::groupByType($totalTransactions, 'sales', 'bill_no');
        $gstInvoiceTotals = self::amountGroups($gstSalesByBill, 'total');

        $purchaseLineHeaderDiffs = [];
        foreach ($stockByBill as $bill => $lines) {
            $headers = $purchaseTransactions[$bill] ?? [];
            if ($headers === []) {
                continue;
            }
            $lineTotal = self::sumMoney($lines, 'total');
            $headerTotals = self::uniqueMoney($headers, 'ftotal');
            if (!in_array($lineTotal, $headerTotals, true)) {
                $purchaseLineHeaderDiffs[] = [
                    'bill_no' => (string) $bill,
                    'stock_entries_total' => self::formatMoney($lineTotal),
                    'transactions_ftotal' => array_map(self::formatMoney(...), $headerTotals),
                ];
            }
        }

        $salesLineGstDiffs = [];
        $salesGstTransactionDiffs = [];
        foreach ($stockSalesByBill as $bill => $saleRows) {
            $gstTotals = $gstInvoiceTotals[$bill] ?? [];
            if ($gstTotals !== []) {
                $stockTotal = self::sumMoney($saleRows, 'total');
                if (!in_array($stockTotal, $gstTotals, true)) {
                    $salesLineGstDiffs[] = [
                        'bill_no' => (string) $bill,
                        'stock_sales_total' => self::formatMoney($stockTotal),
                        'gst_transaction_totals' => array_map(self::formatMoney(...), $gstTotals),
                    ];
                }
            }

            $transactionTotals = self::uniqueMoney($saleTransactions[$bill] ?? [], 'ftotal');
            if ($gstTotals !== [] && $transactionTotals !== []
                && array_intersect($gstTotals, $transactionTotals) === []) {
                $salesGstTransactionDiffs[] = [
                    'bill_no' => (string) $bill,
                    'gst_transaction_totals' => array_map(self::formatMoney(...), $gstTotals),
                    'transactions_ftotal' => array_map(self::formatMoney(...), $transactionTotals),
                ];
            }
        }

        $stockModelIds = self::idSet($tables['company_model'] ?? []);
        $productIds = self::idSet($tables['product_details'] ?? []);
        $supplierIds = self::idSet($tables['supplier_details'] ?? []);
        $invalidStockModelRows = [];
        $invalidSaleModelRows = [];
        foreach ($stockEntries as $row) {
            $model = self::text($row, 'model_no');
            if ($model === '' || !isset($stockModelIds[$model])) {
                $invalidStockModelRows[] = self::sourceRow($row, 'stock_entries');
            }
        }
        foreach ($stockSales as $row) {
            $model = self::text($row, 'model_no');
            if ($model === '' || !isset($stockModelIds[$model])) {
                $invalidSaleModelRows[] = self::sourceRow($row, 'stock_sales');
            }
        }

        $invalidProductRefs = [];
        $invalidSupplierRefs = [];
        $financeIds = self::idSet($tables['finance'] ?? []);
        $invalidFinanceRefs = [];
        $nonzeroFinanceRefRows = 0;
        foreach ($transactions as $row) {
            $financeRef = self::text($row, 'finance');
            if ($financeRef === '' || preg_match('/^0+$/', $financeRef) === 1) {
                continue;
            }
            $nonzeroFinanceRefRows++;
            if (!isset($financeIds[$financeRef])) {
                $invalidFinanceRefs[] = [
                    'table' => 'transactions',
                    'id' => self::text($row, 'id'),
                    'bill_no' => self::text($row, 'bill_no'),
                    'finance_id' => $financeRef,
                ];
            }
        }
        $targetLengthExceptions = [];
        foreach ([
            'stock_entries' => ['imei_1' => 20, 'imei_2' => 20],
            'stock_sales' => ['imei1' => 20, 'imei2' => 20],
        ] as $sourceTable => $fields) {
            foreach ($tables[$sourceTable] ?? [] as $row) {
                foreach ($fields as $field => $limit) {
                    $value = self::text($row, $field);
                    if (strlen($value) > $limit) {
                        $targetLengthExceptions[] = [
                            'source_table' => $sourceTable,
                            'source_id' => self::text($row, 'id'),
                            'field' => $field,
                            'source_length' => strlen($value),
                            'target_limit' => $limit,
                        ];
                    }
                }
            }
        }

        $customerIdentityAudit = self::customerIdentityAudit($stockSales);
        foreach ($stockEntries as $row) {
            $productId = self::text($row, 'product_id');
            $supplierId = self::text($row, 'supplier_id');
            if ($productId === '' || !isset($productIds[$productId])) {
                $invalidProductRefs[] = self::sourceRow($row, 'stock_entries');
            }
            if ($supplierId === '' || !isset($supplierIds[$supplierId])) {
                $invalidSupplierRefs[] = self::sourceRow($row, 'stock_entries');
            }
        }

        $brandNames = [];
        foreach ($tables['product_details'] ?? [] as $brand) {
            $name = self::text($brand, 'name');
            if ($name !== '') {
                $brandNames[self::normalName($name)] = true;
            }
        }
        $unmatchedModelBrands = [];
        foreach ($tables['company_model'] ?? [] as $model) {
            $brand = self::text($model, 'product');
            if ($brand !== '' && !isset($brandNames[self::normalName($brand)])) {
                $unmatchedModelBrands[$brand] = ($unmatchedModelBrands[$brand] ?? 0) + 1;
            }
        }
        arsort($unmatchedModelBrands);

        $stockImeiByValue = self::stockIdentifiers($stockEntries);
        $saleImeiAudit = self::linkAudit($stockSales, $stockImeiByValue, 'imei1', 'imei2', '1', 'stock_sales');
        $returnImeiAudit = self::linkAudit($returns, $stockImeiByValue, 'imei1', 'imei2', '2', 'sales_return');
        $duplicatePrimaryImeis = self::duplicateIdentifiers($stockEntries, 'imei_1');

        $salesDuplicateTransactions = self::duplicateGroups($saleTransactions);
        $purchaseDuplicateTransactions = self::duplicateGroups($purchaseTransactions);
        $purchaseTotalTransactionDuplicates = self::duplicateGroups($purchaseTotalTransactionsByBill);
        $saleTotalTransactionDuplicates = self::duplicateGroups($saleTotalTransactionsByBill);
        $salesGstDuplicates = self::duplicateGroups($gstSalesByBill);
        $purchaseGstDuplicates = self::duplicateGroups($gstPurchasesByBill);

        $salesGstPayloadConflicts = self::nonIdenticalGroups(
            $gstSalesByBill,
            ['subtotal', 'cgst_amt', 'sgst_amt', 'total', 'tax_value', 'payment', 'balance', 'cust_name', 'type']
        );
        $salesTransactionPayloadConflicts = self::nonIdenticalGroups(
            $saleTransactions,
            ['ftotal', 'payment', 'balance', 'customer', 'date']
        );

        $purchaseBillsWithRepeatedTotalRows = 0;
        $purchaseBillsWithPositiveCount2Payment = 0;
        foreach ($stockByBill as $bill => $_) {
            $rows = $purchaseTotalTransactionsByBill[$bill] ?? [];
            if (count($rows) > 1) {
                $purchaseBillsWithRepeatedTotalRows++;
            }
            foreach ($rows as $row) {
                if (self::text($row, 'count') === '2' && self::money($row['payment'] ?? null) > 0) {
                    $purchaseBillsWithPositiveCount2Payment++;
                    break;
                }
            }
        }

        $statusCounts = [];
        foreach ($stockEntries as $row) {
            $status = self::text($row, 'status');
            $key = $status === '' ? 'blank' : 'status_' . $status;
            $statusCounts[$key] = ($statusCounts[$key] ?? 0) + 1;
        }
        ksort($statusCounts);

        $salesTypes = self::valueCounts($stockSales, 'category');
        $chequeSummary = [
            'supplier_cheques' => self::chequeTableSummary($tables['chequebook'] ?? []),
            'customer_cheques' => self::chequeTableSummary($tables['cus_chequebook'] ?? []),
        ];

        $purchaseTransactionRows = $purchaseTransactions;
        $gstPurchaseNonStockBills = array_values(array_diff(array_keys($gstPurchasesByBill), array_keys($stockByBill)));
        $stockBillsWithoutGstPurchase = array_values(array_diff(array_keys($stockByBill), array_keys($gstPurchasesByBill)));

        $sourceRowTotal = array_sum($counts);
        $issues = [
            'source_count_mismatches' => $expectedMismatches,
            'unsupported_insert_tables' => count($unsupportedInsertTables),
            'unmatched_stock_entries_model_refs' => count($invalidStockModelRows),
            'unmatched_stock_sales_model_refs' => count($invalidSaleModelRows),
            'unmatched_transaction_finance_refs' => count($invalidFinanceRefs),
            'sale_total_disagreements' => count($salesLineGstDiffs),
            'purchase_total_disagreements' => count($purchaseLineHeaderDiffs),
            'sale_header_total_disagreements' => count($salesGstTransactionDiffs),
            'ambiguous_sale_to_stock_links' => $saleImeiAudit['ambiguous_rows'],
            'unmatched_sale_to_stock_links' => $saleImeiAudit['unmatched_rows'],
            'supplier_return_status_exceptions' => $returnImeiAudit['rows_with_candidate_status_not_expected'],
            'unmatched_supplier_returns' => $returnImeiAudit['unmatched_rows'],
            'customer_phone_collision_groups' => $customerIdentityAudit['phone_groups_with_multiple_names'],
            'customer_phone_values_over_target_length' => $customerIdentityAudit['contact_rows_over_target_length'],
            'overlength_stock_identifiers' => count($targetLengthExceptions),
            'accessory_sales_source_missing' => count($tables['acc_sales'] ?? []) === 0,
        ];

        $blockingReasons = [];
        if ($expectedMismatches !== [] || $unsupportedInsertTables !== []) {
            $blockingReasons[] = 'source_fixture_counts_or_table_coverage_need_review';
        }
        if ($purchaseLineHeaderDiffs !== []) {
            $blockingReasons[] = 'purchase_totals_need_per_bill_reconciliation';
        }
        if ($salesLineGstDiffs !== [] || $salesGstTransactionDiffs !== []) {
            $blockingReasons[] = 'sales_totals_need_per_bill_reconciliation';
        }
        if ($salesGstPayloadConflicts !== [] || $salesTransactionPayloadConflicts !== []) {
            $blockingReasons[] = 'duplicate_sales_headers_have_conflicting_payloads';
        }
        $blockingReasons[] = 'payment_history_is_not_reconciled';
        if ($customerIdentityAudit['customer_auto_merge_safe'] !== true) {
            $blockingReasons[] = 'customer_identity_requires_an_explicit_mapping';
        }
        if ($invalidProductRefs !== [] || $invalidSupplierRefs !== [] || $invalidFinanceRefs !== []
            || $invalidStockModelRows !== [] || $invalidSaleModelRows !== [] || $unmatchedModelBrands !== []) {
            $blockingReasons[] = 'master_and_model_references_need_review';
        }
        if ($targetLengthExceptions !== []) {
            $blockingReasons[] = 'stock_identifiers_exceed_target_column_limits';
        }
        if ($stockEntries !== []) {
            $blockingReasons[] = 'legacy_stock_status_semantics_are_unconfirmed';
        }
        if ($saleImeiAudit['unmatched_rows'] > 0 || $saleImeiAudit['ambiguous_rows'] > 0
            || $saleImeiAudit['rows_with_candidate_status_not_expected'] > 0) {
            $blockingReasons[] = 'sale_to_stock_links_need_review';
        }
        if ($returns !== []) {
            $blockingReasons[] = 'supplier_returns_have_no_approved_target_mapping';
        }
        if (($tables['acc_sales'] ?? []) === [] && (($tables['stock_avail'] ?? []) !== [] || ($tables['acc_entries'] ?? []) !== [])) {
            $blockingReasons[] = 'accessory_history_is_incomplete';
        }

        return [
            'read_only' => true,
            'import_performed' => false,
            'financial_and_stock_mutations' => false,
            'readiness' => [
                'import_ready' => false,
                'importer_implemented' => false,
                'blocking_reasons' => $blockingReasons,
                'recommended_disposition' => 'Keep this as a read-only preflight. Reconcile exceptions explicitly; do not infer totals, payments, customer merges, stock statuses, or return mappings.',
            ],
            'source' => [
                'fixture_row_total' => array_sum(self::FIXTURE_COUNTS),
                'parsed_row_total' => $sourceRowTotal,
                'fixture_table_count' => count(self::FIXTURE_COUNTS),
                'parsed_table_count' => count($counts),
                'fixture_counts_match' => $expectedMismatches === []
                    && count($counts) === count(self::FIXTURE_COUNTS)
                    && $unsupportedInsertTables === [],
                'count_mismatches' => $expectedMismatches,
                'unsupported_insert_tables' => array_values($unsupportedInsertTables),
                'table_counts' => $counts,
            ],
            'masters_and_references' => [
                'legacy_brands' => count($tables['product_details'] ?? []),
                'legacy_models' => count($tables['company_model'] ?? []),
                'legacy_suppliers' => count($tables['supplier_details'] ?? []),
                'legacy_finance_companies' => count($tables['finance'] ?? []),
                'transactions_with_nonzero_finance_ref' => $nonzeroFinanceRefRows,
                'transactions_invalid_finance_refs' => count($invalidFinanceRefs),
                'transactions_invalid_finance_ref_examples' => array_slice($invalidFinanceRefs, 0, 20),
                'company_model_brand_values_without_exact_brand_match' => array_sum($unmatchedModelBrands),
                'unmatched_model_brand_values' => array_slice($unmatchedModelBrands, 0, 20, true),
                'stock_entries_invalid_product_refs' => count($invalidProductRefs),
                'stock_entries_invalid_supplier_refs' => count($invalidSupplierRefs),
                'stock_entries_invalid_model_refs' => count($invalidStockModelRows),
                'stock_sales_blank_or_invalid_model_refs' => count($invalidSaleModelRows),
                'stock_sales_blank_model_refs' => count(array_filter(
                    $invalidSaleModelRows,
                    static fn (array $row): bool => ($row['model_no'] ?? '') === ''
                )),
                'stock_sales_invalid_nonblank_model_refs' => count(array_filter(
                    $invalidSaleModelRows,
                    static fn (array $row): bool => ($row['model_no'] ?? '') !== ''
                )),
                'stock_entries_model_ref_examples' => array_slice($invalidStockModelRows, 0, 10),
                'stock_sales_model_ref_examples' => array_slice($invalidSaleModelRows, 0, 10),
                'identifier_fields_over_target_length' => count($targetLengthExceptions),
                'identifier_length_exception_examples' => array_slice($targetLengthExceptions, 0, 20),
            ],
            'customer_identity' => $customerIdentityAudit,
            'purchases' => [
                'stock_entry_rows' => count($stockEntries),
                'stock_entry_bill_count' => count($stockByBill),
                'transaction_entry_rows' => array_sum(array_map('count', $purchaseTransactionRows)),
                'transaction_entry_bill_count' => count($purchaseTransactions),
                'stock_bills_without_transaction_header' => count(array_diff(array_keys($stockByBill), array_keys($purchaseTransactions))),
                'transaction_bills_without_stock_entries' => count(array_diff(array_keys($purchaseTransactions), array_keys($stockByBill))),
                'transaction_entry_duplicate_bill_keys' => $purchaseDuplicateTransactions['keys'],
                'transaction_entry_duplicate_extra_rows' => $purchaseDuplicateTransactions['extra_rows'],
                'stock_bills_without_gst_purchase_row' => count($stockBillsWithoutGstPurchase),
                'gst_purchase_bills_without_stock_entries' => count($gstPurchaseNonStockBills),
                'gst_purchase_duplicate_bill_keys' => $purchaseGstDuplicates['keys'],
                'gst_purchase_duplicate_extra_rows' => $purchaseGstDuplicates['extra_rows'],
                'stock_line_total_vs_transaction_ftotal_mismatches' => count($purchaseLineHeaderDiffs),
                'mismatch_examples' => array_slice($purchaseLineHeaderDiffs, 0, 20),
                'transactions_header_amounts' => self::financialSummary($purchaseTransactions, 'ftotal', 'payment', 'balance'),
                'payment_history' => [
                    'total_trans_purchase_bills_with_multiple_rows' => $purchaseBillsWithRepeatedTotalRows,
                    'total_trans_purchase_bills_with_positive_count_2_payment' => $purchaseBillsWithPositiveCount2Payment,
                    'total_trans_purchase_duplicate_bill_keys' => $purchaseTotalTransactionDuplicates['keys'],
                    'total_trans_purchase_duplicate_extra_rows' => $purchaseTotalTransactionDuplicates['extra_rows'],
                    'total_trans_purchase_rows' => count(array_filter(
                        $totalTransactions,
                        static fn (array $row): bool => strtolower(self::text($row, 'type')) === 'entry'
                    )),
                    'payment_history_reconciled' => false,
                    'safe_to_import_payments' => false,
                ],
            ],
            'sales' => [
                'stock_sale_rows' => count($stockSales),
                'stock_sale_bill_count' => count($stockSalesByBill),
                'stock_sales_bills_without_gst_header' => count(array_diff(array_keys($stockSalesByBill), array_keys($gstSalesByBill))),
                'gst_sale_bill_keys_including_blank' => count(self::group($gstSales, 'billno', true)),
                'gst_sale_duplicate_bill_keys' => $salesGstDuplicates['keys'],
                'gst_sale_duplicate_extra_rows' => $salesGstDuplicates['extra_rows'],
                'gst_sale_duplicate_keys_with_different_payloads' => count($salesGstPayloadConflicts),
                'stock_sales_total_vs_gst_total_mismatches' => count($salesLineGstDiffs),
                'stock_sales_total_mismatch_examples' => array_slice($salesLineGstDiffs, 0, 20),
                'transaction_sale_rows' => array_sum(array_map('count', $saleTransactionsIncludingBlank)),
                'transaction_sale_bill_count' => count($saleTransactions),
                'transaction_sale_bill_keys_including_blank' => count($saleTransactionsIncludingBlank),
                'transaction_sale_rows_with_blank_bill_no' => count($saleTransactionsIncludingBlank[''] ?? []),
                'transaction_sale_duplicate_bill_keys' => $salesDuplicateTransactions['keys'],
                'transaction_sale_duplicate_extra_rows' => $salesDuplicateTransactions['extra_rows'],
                'transaction_sale_duplicate_keys_with_different_payloads' => count($salesTransactionPayloadConflicts),
                'gst_total_vs_transactions_ftotal_mismatches' => count($salesGstTransactionDiffs),
                'gst_transaction_total_mismatch_examples' => array_slice($salesGstTransactionDiffs, 0, 10),
                'transaction_header_amounts' => self::financialSummary($saleTransactionsIncludingBlank, 'ftotal', 'payment', 'balance'),
                'stock_linkage' => $saleImeiAudit,
                'stock_status_code_counts' => $statusCounts,
                'duplicate_stock_imei1_keys' => $duplicatePrimaryImeis,
                'status_mapping_confirmed' => false,
                'stock_status_changes_safe' => false,
                'customer_identity' => $customerIdentityAudit,
                'stock_sales_category_counts' => $salesTypes,
                'payment_history' => [
                    'total_trans_sale_duplicate_bill_keys' => $saleTotalTransactionDuplicates['keys'],
                    'total_trans_sale_duplicate_extra_rows' => $saleTotalTransactionDuplicates['extra_rows'],
                    'payment_history_reconciled' => false,
                    'safe_to_import_payments' => false,
                ],
            ],
            'accessories' => [
                'stock_avail_snapshot_rows' => count($tables['stock_avail'] ?? []),
                'acc_entries_rows' => count($tables['acc_entries'] ?? []),
                'acc_sales_rows' => count($tables['acc_sales'] ?? []),
                'acc_transactions_rows' => count($tables['acc_transactions'] ?? []),
                'complete_accessory_history_present' => count($tables['acc_sales'] ?? []) > 0,
                'snapshot_can_replace_full_stock_ledger_safely' => false,
            ],
            'returns' => [
                'legacy_sales_return_rows' => count($returns),
                'target_customer_return_mapping_safe' => false,
                'source_semantics' => 'Supplier-return records; do not import as customer sale_returns without an explicit mapping.',
                'stock_linkage' => $returnImeiAudit,
            ],
            'payment_sources' => [
                'transactions_sales_rows' => count(array_filter(
                    $transactions,
                    static fn (array $row): bool => strtolower(self::text($row, 'type')) === 'sales'
                )),
                'transactions_purchase_rows' => count(array_filter(
                    $transactions,
                    static fn (array $row): bool => strtolower(self::text($row, 'type')) === 'entry'
                )),
                'total_trans_rows' => count($totalTransactions),
                'total_trans_sales_duplicate_bill_keys' => $saleTotalTransactionDuplicates['keys'],
                'total_trans_sales_duplicate_extra_rows' => $saleTotalTransactionDuplicates['extra_rows'],
                'total_trans_purchase_duplicate_bill_keys' => $purchaseTotalTransactionDuplicates['keys'],
                'total_trans_purchase_duplicate_extra_rows' => $purchaseTotalTransactionDuplicates['extra_rows'],
                'supplier_cheques' => $chequeSummary['supplier_cheques'],
                'customer_cheques' => $chequeSummary['customer_cheques'],
                'reconciled' => false,
                'import_safe' => false,
            ],
            'issues' => $issues,
        ];
    }

    /** @param list<array<string,string|null>> $rows @return array<string,list<array<string,string|null>>> */
    private static function group(array $rows, string $key, bool $includeBlank = false): array
    {
        $groups = [];
        foreach ($rows as $row) {
            $value = self::text($row, $key);
            if ($value === '' && !$includeBlank) {
                continue;
            }
            $groups[$value][] = $row;
        }
        return $groups;
    }

    /** @param list<array<string,string|null>> $rows @return array<string,list<array<string,string|null>>> */
    private static function groupByType(array $rows, string $type, string $key, bool $includeBlank = false): array
    {
        $filtered = array_values(array_filter(
            $rows,
            static fn (array $row): bool => strtolower(self::text($row, 'type')) === $type
        ));
        return self::group($filtered, $key, $includeBlank);
    }

    /** @param array<string,list<array<string,string|null>>> $groups @return array<string,list<int>> */
    private static function amountGroups(array $groups, string $field): array
    {
        $result = [];
        foreach ($groups as $key => $rows) {
            $result[$key] = self::uniqueMoney($rows, $field);
        }
        return $result;
    }

    /** @param list<array<string,string|null>> $rows @return list<int> */
    private static function uniqueMoney(array $rows, string $field): array
    {
        $values = [];
        foreach ($rows as $row) {
            $values[self::money($row[$field] ?? null)] = true;
        }
        $result = array_map('intval', array_keys($values));
        sort($result);
        return $result;
    }

    /** @param list<array<string,string|null>> $rows */
    private static function sumMoney(array $rows, string $field): int
    {
        $sum = 0;
        foreach ($rows as $row) {
            $sum += self::money($row[$field] ?? null);
        }
        return $sum;
    }

    private static function money(mixed $value): int
    {
        $value = trim((string) ($value ?? ''));
        if ($value === '' || !is_numeric($value)) {
            return 0;
        }
        return (int) round((float) $value * 100);
    }

    private static function formatMoney(int $cents): string
    {
        return ($cents < 0 ? '-' : '') . number_format(abs($cents) / 100, 2, '.', '');
    }

    /** @param array<string,list<array<string,string|null>>> $groups */
    private static function duplicateGroups(array $groups): array
    {
        $keys = 0;
        $extraRows = 0;
        foreach ($groups as $rows) {
            if (count($rows) > 1) {
                $keys++;
                $extraRows += count($rows) - 1;
            }
        }
        return ['keys' => $keys, 'extra_rows' => $extraRows];
    }

    /** @param array<string,list<array<string,string|null>>> $groups @param list<string> $fields */
    private static function nonIdenticalGroups(array $groups, array $fields): array
    {
        $conflicts = [];
        foreach ($groups as $key => $rows) {
            if (count($rows) < 2) {
                continue;
            }
            $signatures = [];
            foreach ($rows as $row) {
                $values = [];
                foreach ($fields as $field) {
                    $values[] = self::text($row, $field);
                }
                $signatures[json_encode($values, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)] = true;
            }
            if (count($signatures) > 1) {
                $conflicts[] = ['key' => (string) $key, 'rows' => array_map(
                    static fn (array $row): array => array_intersect_key(
                        $row,
                        array_flip(array_merge(['id'], $fields))
                    ),
                    $rows
                )];
            }
        }
        return $conflicts;
    }

    /** @param list<array<string,string|null>> $rows @return array<string,bool> */
    private static function idSet(array $rows): array
    {
        $ids = [];
        foreach ($rows as $row) {
            $id = self::text($row, 'id');
            if ($id !== '') {
                $ids[$id] = true;
            }
        }
        return $ids;
    }

    private static function normalName(string $value): string
    {
        return strtolower((string) preg_replace('/\s+/u', ' ', trim($value)));
    }

    /** @param list<array<string,string|null>> $rows @return array<string,list<array<string,string|null>>> */
    private static function stockIdentifiers(array $rows): array
    {
        $byValue = [];
        foreach ($rows as $row) {
            foreach (['imei_1', 'imei_2'] as $field) {
                $value = self::text($row, $field);
                if (self::isIdentifier($value)) {
                    $byValue[$value][$row['id'] ?? spl_object_id((object) $row)] = $row;
                }
            }
        }
        return $byValue;
    }

    private static function isIdentifier(string $value): bool
    {
        return $value !== '' && preg_match('/^0+$/', $value) !== 1;
    }

    /**
     * Match legacy identifiers to both stock_entries identifier columns. The
     * count is row-based; all-zero placeholders are ignored to avoid turning
     * a shared "0"/"00" into a false many-to-many match.
     *
     * @param list<array<string,string|null>> $sourceRows
     * @param array<string,list<array<string,string|null>>> $stockByIdentifier
     */
    private static function linkAudit(
        array $sourceRows,
        array $stockByIdentifier,
        string $imei1Field,
        string $imei2Field,
        string $expectedStatus,
        string $sourceTable
    ): array {
        $matched = 0;
        $unmatched = [];
        $ambiguous = [];
        $wrongStatus = [];
        $candidateStatusCounts = [];
        foreach ($sourceRows as $row) {
            $identifiers = [];
            foreach ([$imei1Field, $imei2Field] as $field) {
                $value = self::text($row, $field);
                if (self::isIdentifier($value)) {
                    $identifiers[$value] = true;
                }
            }

            $candidates = [];
            foreach (array_keys($identifiers) as $identifier) {
                foreach ($stockByIdentifier[$identifier] ?? [] as $stock) {
                    $id = self::text($stock, 'id');
                    $candidates[$id] = $stock;
                }
            }

            if ($candidates === []) {
                $unmatched[] = self::sourceRow($row, $sourceTable);
                continue;
            }
            $matched++;
            if (count($candidates) > 1) {
                $ambiguous[] = self::sourceRow($row, $sourceTable);
            }

            $hasWrongStatus = false;
            foreach ($candidates as $candidate) {
                $status = self::text($candidate, 'status');
                $statusKey = $status === '' ? 'blank' : 'status_' . $status;
                $candidateStatusCounts[$statusKey] = ($candidateStatusCounts[$statusKey] ?? 0) + 1;
                if ($status !== $expectedStatus) {
                    $hasWrongStatus = true;
                }
            }
            if ($hasWrongStatus) {
                $wrongStatus[] = self::sourceRow($row, $sourceTable);
            }
        }
        ksort($candidateStatusCounts);

        return [
            'source_rows' => count($sourceRows),
            'matched_rows' => $matched,
            'unmatched_rows' => count($unmatched),
            'ambiguous_rows' => count($ambiguous),
            'rows_with_candidate_status_not_expected' => count($wrongStatus),
            'candidate_status_counts' => $candidateStatusCounts,
            'unmatched_examples' => array_slice($unmatched, 0, 10),
            'ambiguous_examples' => array_slice($ambiguous, 0, 10),
            'status_exception_examples' => array_slice($wrongStatus, 0, 10),
            'identifier_matching_is_authoritative' => false,
            'source_status_mapping_confirmed' => false,
        ];
    }

    /** @param list<array<string,string|null>> $rows */
    private static function duplicateIdentifiers(array $rows, string $field): array
    {
        $groups = [];
        foreach ($rows as $row) {
            $value = self::text($row, $field);
            if (!self::isIdentifier($value)) {
                continue;
            }
            $key = 'identifier:' . $value;
            $groups[$key] ??= ['identifier' => $value, 'source_ids' => []];
            $groups[$key]['source_ids'][] = self::text($row, 'id');
        }
        $duplicates = [];
        foreach ($groups as $group) {
            if (count($group['source_ids']) > 1) {
                $duplicates[] = $group;
            }
        }
        return $duplicates;
    }

    /** @param list<array<string,string|null>> $rows @return array<string,int> */
    private static function valueCounts(array $rows, string $field): array
    {
        $counts = [];
        foreach ($rows as $row) {
            $value = self::text($row, $field);
            $counts[$value] = ($counts[$value] ?? 0) + 1;
        }
        ksort($counts);
        return $counts;
    }

    /** @param list<array<string,string|null>> $rows */
    private static function customerIdentityAudit(array $rows): array
    {
        $names = [];
        $phoneNames = [];
        $blankContacts = 0;
        $overlengthContacts = 0;
        $nonPhoneText = 0;

        foreach ($rows as $row) {
            $name = self::normalName(self::text($row, 'custmer_name'));
            if ($name !== '') {
                $names[$name] = true;
            }

            $contact = self::text($row, 'contact');
            if ($contact === '') {
                $blankContacts++;
                continue;
            }
            if (strlen($contact) > 20) {
                $overlengthContacts++;
            }
            if (preg_match('/^[0-9+ ()\\/-]+$/', $contact) !== 1) {
                $nonPhoneText++;
            }
            $phoneKey = self::normalName($contact);
            $phoneNames[$phoneKey][$name] = true;
        }

        $conflictingPhones = 0;
        foreach ($phoneNames as $customerNames) {
            if (count(array_filter(array_keys($customerNames), static fn (string $name): bool => $name !== '')) > 1) {
                $conflictingPhones++;
            }
        }

        return [
            'source_sale_rows' => count($rows),
            'distinct_normalized_customer_names' => count($names),
            'distinct_nonblank_phone_values' => count($phoneNames),
            'sales_with_blank_phone' => $blankContacts,
            'contact_rows_over_target_length' => $overlengthContacts,
            'contact_rows_with_non_phone_text' => $nonPhoneText,
            'phone_groups_with_multiple_names' => $conflictingPhones,
            'target_phone_required_and_unique' => true,
            'customer_auto_merge_safe' => false,
        ];
    }

    /** @param list<array<string,string|null>> $rows */
    private static function chequeTableSummary(array $rows): array
    {
        $statusCounts = [];
        $modeCounts = [];
        $amount = 0;
        foreach ($rows as $row) {
            $status = self::text($row, 'status');
            $mode = strtoupper(self::text($row, 'mode'));
            $statusKey = $status === '' ? 'blank' : 'status_' . $status;
            $statusCounts[$statusKey] = ($statusCounts[$statusKey] ?? 0) + 1;
            $modeCounts[$mode] = ($modeCounts[$mode] ?? 0) + 1;
            $amount += self::money($row['amount'] ?? null);
        }
        ksort($statusCounts);
        ksort($modeCounts);
        return [
            'rows' => count($rows),
            'amount_total' => self::formatMoney($amount),
            'status_counts' => $statusCounts,
            'mode_counts' => $modeCounts,
            'status_semantics_confirmed' => false,
        ];
    }

    /** @param array<string,list<array<string,string|null>>> $groups */
    private static function financialSummary(array $groups, string $totalField, string $paymentField, string $balanceField): array
    {
        $rows = [];
        $positiveBalanceRows = 0;
        $positiveBalanceBills = 0;
        foreach ($groups as $billRows) {
            $billHasPositiveBalance = false;
            foreach ($billRows as $row) {
                $rows[] = $row;
                if (self::money($row[$balanceField] ?? null) > 0) {
                    $positiveBalanceRows++;
                    $billHasPositiveBalance = true;
                }
            }
            if ($billHasPositiveBalance) {
                $positiveBalanceBills++;
            }
        }
        return [
            'rows' => count($rows),
            'invoice_total_sum' => self::formatMoney(self::sumMoney($rows, $totalField)),
            'payment_field_sum' => self::formatMoney(self::sumMoney($rows, $paymentField)),
            'balance_field_sum' => self::formatMoney(self::sumMoney($rows, $balanceField)),
            'positive_balance_rows' => $positiveBalanceRows,
            'positive_balance_bill_keys' => $positiveBalanceBills,
            'totals_reconciled' => false,
        ];
    }

    /** @param array<string,string|null> $row */
    private static function text(array $row, string $key): string
    {
        return trim((string) ($row[$key] ?? ''));
    }

    /** @param array<string,string|null> $row */
    private static function sourceRow(array $row, string $table): array
    {
        return [
            'id' => self::text($row, 'id'),
            'table' => $table,
            'bill_no' => self::text($row, 'billnumber') ?: self::text($row, 'bill_no') ?: self::text($row, 'billno'),
            'model_no' => self::text($row, 'model_no'),
            'imei1' => self::text($row, 'imei_1') ?: self::text($row, 'imei1'),
            'imei2' => self::text($row, 'imei_2') ?: self::text($row, 'imei2'),
        ];
    }
}
