<?php
declare(strict_types=1);

namespace MobiStock\Controllers;

use MobiStock\Core\Database;
use MobiStock\Core\Response;
use MobiStock\Http\Controller;

/**
 * Reports. Every figure is computed from the ledger tables rather than from a
 * stored total, so a cancelled invoice or a stock adjustment is reflected the
 * moment it happens.
 */
final class ReportController extends Controller
{
    private const RANGES = [
        'today'   => 'Today',
        'week'    => 'This week',
        'month'   => 'This month',
        'quarter' => 'This quarter',
        'year'    => 'This year',
        'all'     => 'All time',
    ];

    public function index(): Response
    {
        $monthStart = date('Y-m-01');
        $monthEnd = date('Y-m-t');
        $yearStart = date('Y-01-01');

        $today = Database::first(
            "SELECT COUNT(*) invoices, COALESCE(SUM(total), 0) revenue
               FROM sales WHERE sale_date = ? AND status <> 'cancelled'",
            [date('Y-m-d')]
        );

        $month = Database::first(
            "SELECT COUNT(*) invoices, COALESCE(SUM(total), 0) revenue, COALESCE(SUM(paid_amount), 0) collected
               FROM sales WHERE sale_date BETWEEN ? AND ? AND status <> 'cancelled'",
            [$monthStart, $monthEnd]
        );

        $year = Database::first(
            "SELECT COUNT(*) invoices, COALESCE(SUM(total), 0) revenue
               FROM sales WHERE sale_date >= ? AND status <> 'cancelled'",
            [$yearStart]
        );

        $expensesMonth = (float) Database::scalar(
            'SELECT COALESCE(SUM(amount), 0) FROM expenses WHERE paid_at BETWEEN ? AND ?',
            [$monthStart, $monthEnd]
        );

        $cogsMonth = (float) Database::scalar(
            "SELECT COALESCE(SUM(u.cost_price), 0)
               FROM sale_items si
               JOIN sales s ON s.id = si.sale_id
               LEFT JOIN stock_units u ON u.id = si.stock_unit_id
              WHERE s.sale_date BETWEEN ? AND ? AND s.status <> 'cancelled'",
            [$monthStart, $monthEnd]
        );

        $monthly = Database::select(
            'SELECT * FROM v_monthly_sales ORDER BY ym DESC LIMIT 12'
        );

        $topProducts = Database::select(
            "SELECT p.name, p.sku, SUM(si.qty) qty, SUM(si.line_total) revenue
               FROM sale_items si
               JOIN sales s ON s.id = si.sale_id
               JOIN products p ON p.id = si.product_id
              WHERE s.status <> 'cancelled' AND s.sale_date >= ?
              GROUP BY p.id, p.name, p.sku
              ORDER BY revenue DESC LIMIT 8",
            [date('Y-m-d', strtotime('-90 days'))]
        );

        $paymentMix = Database::select(
            "SELECT payment_mode, COUNT(*) c, SUM(total) total
               FROM sales WHERE status <> 'cancelled' AND sale_date >= ?
              GROUP BY payment_mode ORDER BY total DESC",
            [$monthStart]
        );

        return $this->view('reports/index', [
            'title'        => 'Reports',
            'ranges'       => self::RANGES,
            'today'        => $today,
            'month'        => $month,
            'year'         => $year,
            'expensesMonth' => $expensesMonth,
            'cogsMonth'    => $cogsMonth,
            'monthly'      => $monthly,
            'topProducts'  => $topProducts,
            'paymentMix'   => $paymentMix,
        ]);
    }

    public function sales(): Response
    {
        [$from, $to, $label] = $this->range();

        $summary = Database::first(
            "SELECT COUNT(*) invoices,
                    COALESCE(SUM(total), 0) revenue,
                    COALESCE(SUM(paid_amount), 0) collected,
                    COALESCE(SUM(discount), 0) discount,
                    COALESCE(SUM(gst_total), 0) gst,
                    COALESCE(SUM(CASE WHEN is_emi = 1 THEN 1 ELSE 0 END), 0) emi_count
               FROM sales
              WHERE status <> 'cancelled' AND sale_date BETWEEN ? AND ?",
            [$from, $to]
        );

        $daily = Database::select(
            "SELECT sale_date, COUNT(*) invoices, SUM(total) revenue, SUM(paid_amount) collected
               FROM sales
              WHERE status <> 'cancelled' AND sale_date BETWEEN ? AND ?
              GROUP BY sale_date ORDER BY sale_date DESC",
            [$from, $to]
        );

        $byMode = Database::select(
            "SELECT payment_mode, COUNT(*) c, SUM(total) total
               FROM sales WHERE status <> 'cancelled' AND sale_date BETWEEN ? AND ?
              GROUP BY payment_mode ORDER BY total DESC",
            [$from, $to]
        );

        $byCashier = Database::select(
            "SELECT u.name, COUNT(*) c, SUM(s.total) total
               FROM sales s LEFT JOIN users u ON u.id = s.created_by
              WHERE s.status <> 'cancelled' AND s.sale_date BETWEEN ? AND ?
              GROUP BY u.id, u.name ORDER BY total DESC",
            [$from, $to]
        );

        return $this->view('reports/sales', [
            'title'     => 'Sales report',
            'label'     => $label,
            'from'      => $from,
            'to'        => $to,
            'summary'   => $summary,
            'daily'     => $daily,
            'byMode'    => $byMode,
            'byCashier' => $byCashier,
            'ranges'    => self::RANGES,
        ]);
    }

    public function profit(): Response
    {
        [$from, $to, $label] = $this->range();

        $revenue = (float) Database::scalar(
            "SELECT COALESCE(SUM(total), 0) FROM sales WHERE status <> 'cancelled' AND sale_date BETWEEN ? AND ?",
            [$from, $to]
        );
        $cogs = (float) Database::scalar(
            "SELECT COALESCE(SUM(COALESCE(u.cost_price, p.cost_price)), 0)
               FROM sale_items si
               JOIN sales s ON s.id = si.sale_id
               JOIN products p ON p.id = si.product_id
               LEFT JOIN stock_units u ON u.id = si.stock_unit_id
              WHERE s.status <> 'cancelled' AND s.sale_date BETWEEN ? AND ?",
            [$from, $to]
        );
        $expenses = (float) Database::scalar(
            'SELECT COALESCE(SUM(amount), 0) FROM expenses WHERE paid_at BETWEEN ? AND ?',
            [$from, $to]
        );
        $returns = (float) Database::scalar(
            "SELECT COALESCE(SUM(total), 0) FROM sales WHERE status = 'returned' AND sale_date BETWEEN ? AND ?",
            [$from, $to]
        );

        $grossProfit = $revenue - $cogs;
        $netProfit = $grossProfit - $expenses - $returns;

        $byMonth = Database::select(
            "SELECT DATE_FORMAT(s.sale_date, '%Y-%m') month,
                    COALESCE(SUM(s.total), 0) revenue,
                    COALESCE(SUM(COALESCE(u.cost_price, p.cost_price)), 0) cogs
               FROM sale_items si
               JOIN sales s ON s.id = si.sale_id
               JOIN products p ON p.id = si.product_id
               LEFT JOIN stock_units u ON u.id = si.stock_unit_id
              WHERE s.status <> 'cancelled' AND s.sale_date BETWEEN ? AND ?
              GROUP BY month ORDER BY month DESC",
            [$from, $to]
        );

        $expenseByCategory = Database::select(
            'SELECT category, SUM(amount) amount FROM expenses WHERE paid_at BETWEEN ? AND ?
              GROUP BY category ORDER BY amount DESC',
            [$from, $to]
        );

        return $this->view('reports/profit', [
            'title'       => 'Profit report',
            'label'       => $label,
            'from'        => $from,
            'to'          => $to,
            'revenue'     => $revenue,
            'cogs'        => $cogs,
            'expenses'    => $expenses,
            'returns'     => $returns,
            'grossProfit' => $grossProfit,
            'netProfit'   => $netProfit,
            'byMonth'     => $byMonth,
            'expenseByCategory' => $expenseByCategory,
        ]);
    }

    public function stock(): Response
    {
        $rows = Database::select(
            "SELECT p.id, p.name, p.sku, p.tracking, p.cost_price, p.sale_price, p.low_stock_at,
                    COALESCE(v.stock, 0) stock, COALESCE(v.is_low, 0) is_low, b.name brand_name
               FROM products p
               LEFT JOIN v_product_stock v ON v.product_id = p.id
               LEFT JOIN brands b ON b.id = p.brand_id
              WHERE p.is_active = 1
              ORDER BY COALESCE(v.stock, 0) * p.cost_price DESC"
        );

        $handsets = Database::first(
            "SELECT COUNT(*) c, COALESCE(SUM(cost_price), 0) value
               FROM stock_units WHERE status = 'in_stock'"
        );

        $ageing = Database::select(
            "SELECT DATEDIFF(CURDATE(), DATE(received_at)) days, COUNT(*) c, SUM(cost_price) value
               FROM stock_units WHERE status = 'in_stock'
              GROUP BY days ORDER BY days DESC"
        );

        $stale = Database::select(
            "SELECT u.imei1, p.name, u.cost_price, u.received_at, DATEDIFF(CURDATE(), DATE(u.received_at)) age
               FROM stock_units u JOIN products p ON p.id = u.product_id
              WHERE u.status = 'in_stock'
              ORDER BY u.received_at ASC LIMIT 15"
        );

        return $this->view('reports/stock', [
            'title'    => 'Stock report',
            'rows'     => $rows,
            'handsets' => $handsets,
            'ageing'   => $ageing,
            'stale'    => $stale,
        ]);
    }

    public function gst(): Response
    {
        [$from, $to, $label] = $this->range();
        $period = date('m/Y', strtotime($from));

        $output = Database::select(
            "SELECT p.gst_rate, COALESCE(SUM(si.line_total), 0) taxable, COUNT(*) `lines`,
                    COALESCE(SUM(CASE WHEN p.gst_rate > 0
                        THEN si.line_total - (si.line_total / (1 + p.gst_rate / 100)) ELSE 0 END), 0) gst
               FROM sale_items si
               JOIN sales s ON s.id = si.sale_id
               JOIN products p ON p.id = si.product_id
              WHERE s.status <> 'cancelled' AND s.sale_date BETWEEN ? AND ?
              GROUP BY p.gst_rate ORDER BY p.gst_rate",
            [$from, $to]
        );

        $input = Database::select(
            "SELECT p.gst_rate, COALESCE(SUM(pi.line_total), 0) taxable, COUNT(*) lines,
                    COALESCE(SUM(CASE WHEN p.gst_rate > 0
                        THEN pi.line_total - (pi.line_total / (1 + p.gst_rate / 100)) ELSE 0 END), 0) gst
               FROM purchase_items pi
               JOIN purchases pu ON pu.id = pi.purchase_id
               JOIN products p ON p.id = pi.product_id
              WHERE pu.status <> 'cancelled' AND pu.bill_date BETWEEN ? AND ?
              GROUP BY p.gst_rate ORDER BY p.gst_rate",
            [$from, $to]
        );

        $salesGst = (float) Database::scalar(
            "SELECT COALESCE(SUM(gst_total), 0) FROM sales WHERE status <> 'cancelled' AND sale_date BETWEEN ? AND ?",
            [$from, $to]
        );
        $purchaseGst = (float) Database::scalar(
            "SELECT COALESCE(SUM(gst_total), 0) FROM purchases WHERE status <> 'cancelled' AND bill_date BETWEEN ? AND ?",
            [$from, $to]
        );

        $b2b = Database::select(
            "SELECT c.name, c.gstin, COUNT(*) invoices, SUM(s.total) total
               FROM sales s JOIN customers c ON c.id = s.customer_id
              WHERE s.status <> 'cancelled' AND s.sale_date BETWEEN ? AND ? AND c.gstin IS NOT NULL
              GROUP BY c.id, c.name, c.gstin ORDER BY total DESC",
            [$from, $to]
        );

        return $this->view('reports/gst', [
            'title'       => 'GST summary',
            'label'       => $label,
            'from'        => $from,
            'to'          => $to,
            'period'      => $period,
            'output'      => $output,
            'input'       => $input,
            'salesGst'    => $salesGst,
            'purchaseGst' => $purchaseGst,
            'netGst'      => $salesGst - $purchaseGst,
            'b2b'         => $b2b,
        ]);
    }

    public function emi(): Response
    {
        $plans = Database::select(
            "SELECT s.*, c.name customer_name, c.phone customer_phone, f.name finance_name, f.interest
               FROM sales s
               JOIN customers c ON c.id = s.customer_id
               LEFT JOIN finance_companies f ON f.id = s.finance_company_id
              WHERE s.is_emi = 1 AND s.status = 'completed'
              ORDER BY s.id DESC"
        );

        $summary = Database::first(
            "SELECT COUNT(*) plans, COALESCE(SUM(total), 0) value,
                    COALESCE(SUM(emi_down_payment), 0) down_payments,
                    COALESCE(SUM(total - emi_down_payment), 0) financed
               FROM sales WHERE is_emi = 1 AND status = 'completed'"
        );

        $byCompany = Database::select(
            "SELECT f.name, COUNT(*) plans, COALESCE(SUM(s.total), 0) value,
                    COALESCE(SUM(s.total - s.emi_down_payment), 0) financed
               FROM sales s JOIN finance_companies f ON f.id = s.finance_company_id
              WHERE s.is_emi = 1 AND s.status = 'completed'
              GROUP BY f.id, f.name ORDER BY financed DESC"
        );

        return $this->view('reports/emi', [
            'title'     => 'EMI register',
            'plans'     => $plans,
            'summary'   => $summary,
            'byCompany' => $byCompany,
        ]);
    }

    /** CSV download for any report. */
    public function export(array $params): Response
    {
        $report = (string) ($params['report'] ?? 'sales');
        [$from, $to] = $this->range();

        switch ($report) {
            case 'gst':
                $rows = Database::select(
                    "SELECT s.invoice_no, s.sale_date, s.total, s.gst_total, c.name, c.gstin
                       FROM sales s LEFT JOIN customers c ON c.id = s.customer_id
                      WHERE s.status <> 'cancelled' AND s.sale_date BETWEEN ? AND ?
                      ORDER BY s.sale_date",
                    [$from, $to]
                );
                $head = ['Invoice', 'Date', 'Total', 'GST', 'Customer', 'GSTIN'];
                $map = static fn (array $r): array => [$r['invoice_no'], $r['sale_date'], $r['total'], $r['gst_total'], $r['name'], $r['gstin']];
                break;

            case 'stock':
                $rows = Database::select(
                    "SELECT p.name, p.sku, p.tracking, p.cost_price, p.sale_price,
                            COALESCE(v.stock, 0) stock
                       FROM products p LEFT JOIN v_product_stock v ON v.product_id = p.id
                      WHERE p.is_active = 1 ORDER BY p.name"
                );
                $head = ['Product', 'SKU', 'Tracking', 'Cost', 'Price', 'Stock'];
                $map = static fn (array $r): array => [$r['name'], $r['sku'], $r['tracking'], $r['cost_price'], $r['sale_price'], $r['stock']];
                break;

            case 'imei':
                $rows = Database::select(
                    "SELECT u.imei1, p.name, u.status, u.cost_price, u.received_at
                       FROM stock_units u JOIN products p ON p.id = u.product_id
                      ORDER BY u.id"
                );
                $head = ['IMEI', 'Product', 'Status', 'Cost', 'Received'];
                $map = static fn (array $r): array => [$r['imei1'], $r['name'], $r['status'], $r['cost_price'], $r['received_at']];
                break;

            case 'emi':
                $rows = Database::select(
                    "SELECT s.invoice_no, s.sale_date, c.name, f.name finance, s.total, s.emi_months, s.emi_amount
                       FROM sales s
                       LEFT JOIN customers c ON c.id = s.customer_id
                       LEFT JOIN finance_companies f ON f.id = s.finance_company_id
                      WHERE s.is_emi = 1 AND s.status = 'completed' ORDER BY s.id"
                );
                $head = ['Invoice', 'Date', 'Customer', 'Finance company', 'Total', 'Months', 'Monthly'];
                $map = static fn (array $r): array => [$r['invoice_no'], $r['sale_date'], $r['name'], $r['finance'], $r['total'], $r['emi_months'], $r['emi_amount']];
                break;

            default:
                $rows = Database::select(
                    "SELECT s.invoice_no, s.sale_date, c.name, s.payment_mode, s.subtotal, s.discount,
                            s.gst_total, s.total, s.paid_amount, s.status
                       FROM sales s LEFT JOIN customers c ON c.id = s.customer_id
                      WHERE s.sale_date BETWEEN ? AND ? ORDER BY s.sale_date, s.id",
                    [$from, $to]
                );
                $head = ['Invoice', 'Date', 'Customer', 'Mode', 'Subtotal', 'Discount', 'GST', 'Total', 'Paid', 'Status'];
                $map = static fn (array $r): array => [
                    $r['invoice_no'], $r['sale_date'], $r['name'], $r['payment_mode'],
                    $r['subtotal'], $r['discount'], $r['gst_total'], $r['total'], $r['paid_amount'], $r['status'],
                ];
        }

        return Response::csv('mobistock-' . $report . '-' . $from . '-to-' . $to . '.csv', $head, $rows, $map);
    }

    /** @return array{0:string,1:string,2:string} [from, to, label] */
    private function range(): array
    {
        $key = $this->request->string('range', 'month');
        if (!isset(self::RANGES[$key])) {
            $key = 'month';
        }

        [$from, $to] = match ($key) {
            'today'   => [date('Y-m-d'), date('Y-m-d')],
            'week'    => [date('Y-m-d', strtotime('monday this week')), date('Y-m-d', strtotime('sunday this week'))],
            'quarter' => [date('Y-m-01', strtotime('-' . ((int) date('n') - 1) % 3 . ' months')), date('Y-m-t')],
            'year'    => [date('Y-01-01'), date('Y-12-31')],
            'all'     => ['1970-01-01', '2999-12-31'],
            default   => [date('Y-m-01'), date('Y-m-t')],
        };

        return [$from, $to, self::RANGES[$key]];
    }
}
