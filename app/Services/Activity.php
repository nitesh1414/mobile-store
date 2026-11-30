<?php
declare(strict_types=1);

namespace MobiStock\Services;

use MobiStock\Core\Database;

/**
 * Audit trail. Every state change calls this, so "who cancelled that invoice"
 * has an answer (the legacy application had no audit log at all).
 */
final class Activity
{
    public static function record(
        ?int $userId,
        string $action,
        string $entity,
        ?int $entityId = null,
        ?string $summary = null,
        ?string $ip = null
    ): void {
        Database::execute(
            'INSERT INTO activity_log (user_id, action, entity, entity_id, summary, ip, created_at)
             VALUES (?, ?, ?, ?, ?, ?, NOW())',
            [$userId, $action, $entity, $entityId, $summary, $ip ?? self::clientIp()]
        );
    }

    /**
     * @return array{rows:list<array<string,mixed>>, total:int, page:int, pages:int}
     */
    public static function paginate(string $q = '', int $page = 1, int $perPage = 40): array
    {
        $where = '1 = 1';
        $params = [];
        if ($q !== '') {
            $where = '(a.action LIKE ? OR a.entity LIKE ? OR a.summary LIKE ? OR u.name LIKE ?)';
            $term = '%' . $q . '%';
            $params = [$term, $term, $term, $term];
        }

        $total = (int) Database::scalar(
            "SELECT COUNT(*) FROM activity_log a LEFT JOIN users u ON u.id = a.user_id WHERE $where",
            $params
        );
        $page = max(1, $page);
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $pages);
        $offset = ($page - 1) * $perPage;

        $rows = Database::select(
            "SELECT a.*, u.name user_name
               FROM activity_log a
               LEFT JOIN users u ON u.id = a.user_id
              WHERE $where
              ORDER BY a.id DESC
              LIMIT $perPage OFFSET $offset",
            $params
        );

        return ['rows' => $rows, 'total' => $total, 'page' => $page, 'pages' => $pages];
    }

    private static function clientIp(): ?string
    {
        return isset($_SERVER['REMOTE_ADDR']) ? (string) $_SERVER['REMOTE_ADDR'] : null;
    }
}
