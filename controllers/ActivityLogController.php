<?php
/**
 * ActivityLogController
 * Displays the full audit trail page (Admin only)
 */

require_once __DIR__ . '/../models/ActivityLogModel.php';

class ActivityLogController {
    private $pdo;
    private $model;

    public function __construct($pdo) {
        $this->pdo   = $pdo;
        $this->model = new ActivityLogModel($pdo);
    }

    public function index() {
        requireAdmin();
        checkPasswordChangeRequired();

        $perPage = 25;
        $page    = max(1, (int)($_GET['page'] ?? 1));

        $filters = [];
        if (!empty($_GET['date_from']))  $filters['date_from'] = $_GET['date_from'];
        if (!empty($_GET['date_to']))    $filters['date_to']   = $_GET['date_to'];
        if (!empty($_GET['module']))     $filters['module']    = $_GET['module'];
        if (!empty($_GET['user_id']))    $filters['user_id']   = (int)$_GET['user_id'];
        if (!empty($_GET['search']))     $filters['search']    = trim($_GET['search']);

        $totalLogs  = $this->model->countLogs($filters);
        $totalPages = max(1, (int)ceil($totalLogs / $perPage));
        $page       = min($page, $totalPages);

        $logs       = $this->model->getAllLogs($filters, $page, $perPage);
        $modules    = $this->model->getModules();
        $logUsers   = $this->model->getLogUsers();

        $pageTitle   = 'Nhật ký hoạt động';
        $currentPage = 'activity-log';

        $contentView = __DIR__ . '/../views/admin/activity_log_content.php';
        require_once __DIR__ . '/../views/layouts/admin_layout.php';
    }
}
?>
