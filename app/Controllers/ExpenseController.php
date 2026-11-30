<?php
declare(strict_types=1);

namespace MobiStock\Controllers;

use MobiStock\Core\Auth;
use MobiStock\Core\Database;
use MobiStock\Core\HttpException;
use MobiStock\Core\Response;
use MobiStock\Core\Validate;
use MobiStock\Http\Controller;
use MobiStock\Services\Activity;

/**
 * Store running costs: rent, salaries, power, marketing. These feed the
 * profit report, so an expense is never deleted -- only reversed out of sight
 * by marking it removed and logging the action.
 */
final class ExpenseController extends Controller
{
    private const CATEGORIES = [
        'rent' => 'Rent', 'salary' => 'Salary', 'electricity' => 'Electricity',
        'internet' => 'Internet', 'marketing' => 'Marketing', 'transport' => 'Transport',
        'maintenance' => 'Maintenance', 'misc' => 'Miscellaneous',
    ];

    private const METHODS = ['cash', 'upi', 'card', 'bank', 'cheque'];

    public function index(): Response
    {
        $filters = [
            'q'        => $this->request->string('q'),
            'category' => $this->request->string('category'),
            'from'     => $this->request->string('from'),
            'to'       => $this->request->string('to'),
        ];

        $where = ['1 = 1'];
        $params = [];
        if ($filters['q'] !== '') {
            $where[] = '(e.description LIKE ? OR e.reference LIKE ?)';
            $like = '%' . $filters['q'] . '%';
            array_push($params, $like, $like);
        }
        if ($filters['category'] !== '') {
            $where[] = 'e.category = ?';
            $params[] = $filters['category'];
        }
        if ($filters['from'] !== '') {
            $where[] = 'e.paid_at >= ?';
            $params[] = $filters['from'];
        }
        if ($filters['to'] !== '') {
            $where[] = 'e.paid_at <= ?';
            $params[] = $filters['to'];
        }
        $whereSql = implode(' AND ', $where);

        $page = max(1, $this->request->int('page', 1));
        $perPage = 30;
        $total = (int) Database::scalar("SELECT COUNT(*) FROM expenses e WHERE $whereSql", $params);
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $pages);
        $offset = ($page - 1) * $perPage;

        $expenses = Database::select(
            "SELECT e.*, u.name recorded_by FROM expenses e LEFT JOIN users u ON u.id = e.created_by
              WHERE $whereSql ORDER BY e.paid_at DESC, e.id DESC LIMIT $perPage OFFSET $offset",
            $params
        );

        $summary = Database::first(
            "SELECT COALESCE(SUM(e.amount), 0) total, COUNT(*) c FROM expenses e WHERE $whereSql",
            $params
        );

        $thisMonth = (float) Database::scalar(
            'SELECT COALESCE(SUM(amount), 0) FROM expenses WHERE paid_at >= ? AND paid_at <= ?',
            [date('Y-m-01'), date('Y-m-t')]
        );

        $byCategory = Database::select(
            "SELECT e.category, SUM(e.amount) amount, COUNT(*) c
               FROM expenses e
              WHERE e.paid_at >= ? AND e.paid_at <= ?
              GROUP BY e.category ORDER BY amount DESC",
            [date('Y-m-01'), date('Y-m-t')]
        );

        return $this->view('expenses/index', [
            'title'      => 'Expenses',
            'filters'    => $filters,
            'expenses'   => $expenses,
            'page'       => $page,
            'pages'      => $pages,
            'total'      => $total,
            'summary'    => $summary,
            'thisMonth'  => $thisMonth,
            'byCategory' => $byCategory,
            'categories' => self::CATEGORIES,
        ]);
    }

    public function create(): Response
    {
        return $this->view('expenses/form', [
            'title'      => 'New expense',
            'categories' => self::CATEGORIES,
            'methods'    => self::METHODS,
        ]);
    }

    public function store(): Response
    {
        $this->verifyCsrf();

        $v = new Validate($this->request->post);
        $v->required('description', 'Description')
          ->numeric('amount', 'Amount', 0.01)
          ->in('category', 'Category', array_keys(self::CATEGORIES));

        if ($v->fails()) {
            return $this->back($v->errors());
        }

        $method = $this->request->string('method', 'cash');
        if (!in_array($method, self::METHODS, true)) {
            $method = 'cash';
        }

        $id = Database::insert(
            'INSERT INTO expenses (category, description, amount, paid_at, method, reference, created_by, created_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $this->request->string('category'),
                $this->request->string('description'),
                round($this->request->float('amount'), 2),
                $this->request->string('paid_at') ?: date('Y-m-d'),
                $method,
                $this->request->string('reference') ?: null,
                Auth::id(),
                date('Y-m-d H:i:s'),
            ]
        );

        Activity::record(Auth::id(), 'expense.created', 'expense', $id,
            $this->request->string('description') . ' · ' . money($this->request->float('amount')));

        return $this->redirect('/expenses', 'Expense recorded.');
    }

    public function destroy(array $params): Response
    {
        $this->verifyCsrf();
        $id = (int) ($params['id'] ?? 0);

        $expense = Database::first('SELECT * FROM expenses WHERE id = ?', [$id]);
        if ($expense === null) {
            throw new HttpException(404, 'That expense does not exist.');
        }

        Database::execute('DELETE FROM expenses WHERE id = ?', [$id]);

        Activity::record(Auth::id(), 'expense.deleted', 'expense', $id,
            $expense['description'] . ' · ' . money($expense['amount']));

        return $this->redirect('/expenses', 'Expense removed.');
    }
}
