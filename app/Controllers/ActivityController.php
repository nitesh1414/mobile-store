<?php
declare(strict_types=1);

namespace MobiStock\Controllers;

use MobiStock\Core\Database;
use MobiStock\Core\Response;
use MobiStock\Http\Controller;
use MobiStock\Services\Activity;

/**
 * The audit trail. Every money or stock action writes here, so a dispute can
 * always be traced to a person and a time.
 */
final class ActivityController extends Controller
{
    public function index(): Response
    {
        $q = $this->request->string('q');
        $userId = $this->request->int('user');
        $page = max(1, $this->request->int('page', 1));

        $result = Activity::paginate($q, $page, 50);
        $rows = $result['rows'];
        $total = $result['total'];
        $pages = $result['pages'];
        $page = $result['page'];

        // A single staff member's history is its own view of the same ledger.
        if ($userId > 0) {
            $params = [$userId];
            $total = (int) Database::scalar('SELECT COUNT(*) FROM activity_log WHERE user_id = ?', $params);
            $pages = max(1, (int) ceil($total / 50));
            $page = min($page, $pages);
            $offset = ($page - 1) * 50;
            $rows = Database::select(
                "SELECT a.*, u.name user_name, u.role
                   FROM activity_log a LEFT JOIN users u ON u.id = a.user_id
                  WHERE a.user_id = ?
                  ORDER BY a.id DESC LIMIT 50 OFFSET $offset",
                $params
            );
        }

        return $this->view('activity/index', [
            'title'   => 'Activity log',
            'rows'    => $rows,
            'q'       => $q,
            'userId'  => $userId,
            'users'   => Database::select('SELECT id, name, role FROM users ORDER BY name'),
            'page'    => $page,
            'pages'   => $pages,
            'total'   => $total,
            'actions' => Database::select(
                'SELECT action, COUNT(*) c FROM activity_log GROUP BY action ORDER BY c DESC LIMIT 10'
            ),
        ]);
    }
}
