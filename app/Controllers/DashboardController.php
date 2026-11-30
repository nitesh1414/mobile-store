<?php
declare(strict_types=1);

namespace MobiStock\Controllers;

use MobiStock\Core\Database;
use MobiStock\Core\Response;
use MobiStock\Http\Controller;
use MobiStock\Services\Inventory;

final class DashboardController extends Controller
{
    public function index(): Response
    {
        $today = date('Y-m-d');
        $monthStart = date('Y-m-01');
        $prevMonthStart = date('Y-m-01', strtotime('-1 month'));
        $prevMonthEnd = date('Y-m-t', strtotime('-1 month'));

        // --- today at the counter -------------------------------------------
        $todayStats = Database::first(
            "SELECT COUNT(*) invoices,
                    COALESCE(SUM(total), 0) revenue,
                    COALESCE(SUM(paid_amount), 0) collected,
                    COALESCE(SUM(CASE WHEN payment_mode = 'emi' THEN 1 ELSE 0 END), 0) emi_count
               FROM sales
              WHERE sale_date = ? AND status <> 'cancelled'",
            [$today]
        ) ?? ['invoices' => 0, 'revenue' => 0, 'collected' => 0, 'emi_count' => 0];

        $yesterday = date('Y-m-d', strtotime('-1 day'));
        $yesterdayRevenue = (float) Database::scalar(
            "SELECT COALESCE(SUM(total), 0) FROM sales WHERE sale_date = ? AND status <> 'cancelled'",
            [$yesterday]
        );

        // --- month to date ---------------------------------------------------
        $month = Database::first(
            "SELECT COUNT(*) invoices, COALESCE(SUM(total), 0) revenue, COALESCE(SUM(gst_total), 0) gst
               FROM sales WHERE sale_date >= ? AND status <> 'cancelled'",
            [$monthStart]
        ) ?? ['invoices' => 0, 'revenue' => 0, 'gst' => 0];

        $prevMonthRevenue = (float) Database::scalar(
            "SELECT COALESCE(SUM(total), 0) FROM sales
              WHERE sale_date BETWEEN ? AND ? AND status <> 'cancelled'",
            [$prevMonthStart, $prevMonthEnd]
        );

        // --- stock health ----------------------------------------------------
        $handsetValue = (float) Database::scalar(
            "SELECT COALESCE(SUM(cost_price), 0) FROM stock_units WHERE status = 'in_stock'"
        );
        $accessoryValue = (float) Database::scalar(
            "SELECT COALESCE(SUM(sm.qty_total * p.cost_price), 0)
               FROM (SELECT product_id, SUM(qty_change) qty_total FROM stock_movements GROUP BY product_id) sm
               JOIN products p ON p.id = sm.product_id
              WHERE p.tracking = 'quantity'"
        );
        $unitsInStock = (int) Database::scalar(
            "SELECT COUNT(*) FROM stock_units WHERE status = 'in_stock'"
        );
        $lowStock = Inventory::lowStock(8);
        $lowCount = (int) Database::scalar('SELECT COUNT(*) FROM v_product_stock WHERE is_low = 1');

        // --- receivables / payables -----------------------------------------
        $receivables = (float) Database::scalar(
            'SELECT COALESCE(SUM(outstanding), 0) FROM v_customer_balances WHERE outstanding > 0'
        );
        $payables = (float) Database::scalar(
            'SELECT COALESCE(SUM(payable), 0) FROM v_supplier_balances WHERE payable > 0'
        );

        // --- expense of the month -------------------------------------------
        $monthExpenses = (float) Database::scalar(
            'SELECT COALESCE(SUM(amount), 0) FROM expenses WHERE paid_at >= ?',
            [$monthStart]
        );

        // --- 6 month trend ---------------------------------------------------
        $trend = Database::select(
            "SELECT DATE_FORMAT(sale_date, '%Y-%m') ym, SUM(total) revenue, COUNT(*) invoices
               FROM sales
              WHERE sale_date >= DATE_SUB(CURDATE(), INTERVAL 5 MONTH) AND status <> 'cancelled'
              GROUP BY DATE_FORMAT(sale_date, '%Y-%m')
              ORDER BY ym"
        );
        $trend = $this->fillMonths($trend, 6);

        // --- latest documents ------------------------------------------------
        $recentSales = Database::select(
            'SELECT s.id, s.invoice_no, s.sale_date, s.total, s.status, s.payment_mode,
                    c.name customer_name, c.phone customer_phone
               FROM sales s LEFT JOIN customers c ON c.id = s.customer_id
              ORDER BY s.id DESC LIMIT 8'
        );
        $recentPurchases = Database::select(
            'SELECT p.id, p.bill_no, p.bill_date, p.total, p.status, s.name supplier_name
               FROM purchases p JOIN suppliers s ON s.id = p.supplier_id
              ORDER BY p.id DESC LIMIT 5'
        );

        $topProducts = Database::select(
            "SELECT p.name, p.sku, SUM(si.qty) qty, SUM(si.line_total) revenue
               FROM sale_items si
               JOIN sales s ON s.id = si.sale_id AND s.status <> 'cancelled'
               JOIN products p ON p.id = si.product_id
              WHERE s.sale_date >= ?
              GROUP BY p.id, p.name, p.sku
              ORDER BY revenue DESC
              LIMIT 6",
            [$monthStart]
        );

        $emiOutstanding = (float) Database::scalar(
            "SELECT COALESCE(SUM(total - paid_amount), 0) FROM sales
              WHERE is_emi = 1 AND status <> 'cancelled'"
        );

        return $this->view('dashboard/index', [
            'title' => 'Dashboard',
            'today' => $todayStats,
            'yesterdayRevenue' => $yesterdayRevenue,
            'todayDelta' => $this->percentChange((float) $todayStats['revenue'], $yesterdayRevenue),
            'month' => $month,
            'monthDelta' => $this->percentChange((float) $month['revenue'], $prevMonthRevenue),
            'stockValue' => $handsetValue + $accessoryValue,
            'unitsInStock' => $unitsInStock,
            'lowStock' => $lowStock,
            'lowCount' => $lowCount,
            'receivables' => $receivables,
            'payables' => $payables,
            'monthExpenses' => $monthExpenses,
            'trend' => $trend,
            'recentSales' => $recentSales,
            'recentPurchases' => $recentPurchases,
            'topProducts' => $topProducts,
            'emiOutstanding' => $emiOutstanding,
            'grossMarginMonth' => $this->grossMargin($monthStart),
        ]);
    }

    /**
     * Pad a monthly series so the chart always shows N buckets, newest last.
     *
     * @param  list<array<string, mixed>> $rows
     * @return list<array{label:string, ym:string, revenue:float, invoices:int}>
     */
    private function fillMonths(array $rows, int $months): array
    {
        $byMonth = [];
        foreach ($rows as $row) {
            $byMonth[(string) $row['ym']] = $row;
        }
        $series = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $ts = strtotime('first day of -' . $i . ' month');
            $ym = date('Y-m', (int) $ts);
            $series[] = [
                'ym' => $ym,
                'label' => date('M', (int) $ts),
                'revenue' => (float) ($byMonth[$ym]['revenue'] ?? 0),
                'invoices' => (int) ($byMonth[$ym]['invoices'] ?? 0),
            ];
        }
        return $series;
    }

    private function percentChange(float $current, float $previous): ?float
    {
        if ($previous <= 0.0) {
            return $current > 0 ? 100.0 : null;
        }
        return round((($current - $previous) / $previous) * 100, 1);
    }

    /** Revenue minus cost of goods for the month's sold lines. */
    private function grossMargin(string $monthStart): float
    {
        $revenue = (float) Database::scalar(
            "SELECT COALESCE(SUM(si.line_total), 0)
               FROM sale_items si JOIN sales s ON s.id = si.sale_id
              WHERE s.sale_date >= ? AND s.status <> 'cancelled'",
            [$monthStart]
        );
        $cost = (float) Database::scalar(
            "SELECT COALESCE(SUM(COALESCE(su.cost_price, p.cost_price) * si.qty), 0)
               FROM sale_items si
               JOIN sales s ON s.id = si.sale_id
               JOIN products p ON p.id = si.product_id
               LEFT JOIN stock_units su ON su.id = si.stock_unit_id
              WHERE s.sale_date >= ? AND s.status <> 'cancelled'",
            [$monthStart]
        );
        return round($revenue - $cost, 2);
    }
}
