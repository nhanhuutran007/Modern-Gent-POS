<?php
/**
 * ActivityLogModel
 * Handles reading activity logs for the audit trail / notification bell
 */
class ActivityLogModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Get N most recent logs (with user info) for the notification bell popup
     */
    public function getRecentLogs($limit = 10) {
        $stmt = $this->pdo->prepare(
            "SELECT al.log_id, al.action, al.module, al.description, al.created_at,
                    u.fullname, u.username, u.role
             FROM activity_logs al
             LEFT JOIN users u ON al.user_id = u.user_id
             ORDER BY al.created_at DESC
             LIMIT :limit"
        );
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get paginated logs with optional filters
     * Filters: date_from, date_to, module, user_id, search
     */
    public function getAllLogs($filters = [], $page = 1, $perPage = 20) {
        [$where, $params] = $this->buildWhere($filters);
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT al.log_id, al.action, al.module, al.description, al.created_at,
                       u.fullname, u.username, u.role
                FROM activity_logs al
                LEFT JOIN users u ON al.user_id = u.user_id
                {$where}
                ORDER BY al.created_at DESC
                LIMIT :limit OFFSET :offset";

        $stmt = $this->pdo->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        $stmt->bindValue(':limit',  (int)$perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset,  PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Count total matching logs (for pagination)
     */
    public function countLogs($filters = []) {
        [$where, $params] = $this->buildWhere($filters);

        $sql = "SELECT COUNT(*) FROM activity_logs al
                LEFT JOIN users u ON al.user_id = u.user_id
                {$where}";
        $stmt = $this->pdo->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    /**
     * Get distinct module values for filter dropdown
     */
    public function getModules() {
        $stmt = $this->pdo->query(
            "SELECT DISTINCT module FROM activity_logs WHERE module IS NOT NULL ORDER BY module"
        );
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    /**
     * Get all users who have any log entry (for filter dropdown)
     */
    public function getLogUsers() {
        $stmt = $this->pdo->query(
            "SELECT DISTINCT u.user_id, u.fullname, u.username
             FROM activity_logs al
             JOIN users u ON al.user_id = u.user_id
             ORDER BY u.fullname"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Count today's log entries (for bell badge)
     */
    public function countTodayLogs() {
        $stmt = $this->pdo->query(
            "SELECT COUNT(*) FROM activity_logs WHERE DATE(created_at) = CURDATE()"
        );
        return (int)$stmt->fetchColumn();
    }

    // ── private helpers ─────────────────────────────────────────────────────

    private function buildWhere($filters) {
        $conditions = [];
        $params = [];

        if (!empty($filters['date_from'])) {
            $conditions[] = 'al.created_at >= :date_from';
            $params[':date_from'] = $filters['date_from'] . ' 00:00:00';
        }
        if (!empty($filters['date_to'])) {
            $conditions[] = 'al.created_at <= :date_to';
            $params[':date_to'] = $filters['date_to'] . ' 23:59:59';
        }
        if (!empty($filters['module'])) {
            $conditions[] = 'al.module = :module';
            $params[':module'] = $filters['module'];
        }
        if (!empty($filters['user_id'])) {
            $conditions[] = 'al.user_id = :user_id';
            $params[':user_id'] = $filters['user_id'];
        }
        if (!empty($filters['search'])) {
            $conditions[] = '(al.description LIKE :search1 OR al.action LIKE :search2 OR u.fullname LIKE :search3)';
            $searchVal = '%' . $filters['search'] . '%';
            $params[':search1'] = $searchVal;
            $params[':search2'] = $searchVal;
            $params[':search3'] = $searchVal;
        }

        $where = count($conditions) ? 'WHERE ' . implode(' AND ', $conditions) : '';
        return [$where, $params];
    }
}
?>
