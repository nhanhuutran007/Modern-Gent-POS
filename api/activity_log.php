<?php
/**
 * API: Activity Log — JSON endpoint for the notification bell popup
 * Admin only
 */
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../models/ActivityLogModel.php';

header('Content-Type: application/json; charset=utf-8');

// Only admin may access this endpoint
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Forbidden']);
    exit;
}

$model  = new ActivityLogModel($pdo);
$limit  = max(1, min(50, (int)($_GET['limit'] ?? 10)));
$logs   = $model->getRecentLogs($limit);
$today  = $model->countTodayLogs();

// Human-friendly label mapping
$actionLabels = [
    'login'               => 'Đăng nhập',
    'logout'              => 'Đăng xuất',
    'create_product'      => 'Thêm sản phẩm',
    'update_product'      => 'Cập nhật sản phẩm',
    'deactivate_product'  => 'Ngừng KD sản phẩm',
    'activate_product'    => 'Kích hoạt sản phẩm',
    'create_category'     => 'Thêm danh mục',
    'update_category'     => 'Cập nhật danh mục',
    'delete_category'     => 'Xoá danh mục',
    'create_order'        => 'Tạo đơn hàng',
    'update_user'         => 'Cập nhật người dùng',
    'delete_user'         => 'Xoá người dùng',
    'toggle_user_status'  => 'Đổi trạng thái tài khoản',
    'reset_password'      => 'Đặt lại mật khẩu',
    'update_profile'      => 'Cập nhật hồ sơ',
    'change_password'     => 'Đổi mật khẩu',
];

$moduleLabels = [
    'auth'     => 'Xác thực',
    'product'  => 'Sản phẩm',
    'category' => 'Danh mục',
    'order'    => 'Đơn hàng',
    'user'     => 'Người dùng',
    'profile'  => 'Hồ sơ',
];

$formatted = array_map(function($log) use ($actionLabels, $moduleLabels) {
    return [
        'log_id'       => $log['log_id'],
        'action'       => $log['action'],
        'action_label' => $actionLabels[$log['action']] ?? ucfirst(str_replace('_', ' ', $log['action'])),
        'module'       => $log['module'] ?? '',
        'module_label' => isset($log['module']) ? ($moduleLabels[$log['module']] ?? ucfirst($log['module'])) : '',
        'description'  => $log['description'],
        'ip_address'   => $log['ip_address'],
        'created_at'   => $log['created_at'],
        'time_ago'     => timeAgo($log['created_at']),
        'fullname'     => $log['fullname'] ?? 'Hệ thống',
        'username'     => $log['username'] ?? '',
        'role'         => $log['role'] ?? '',
    ];
}, $logs);

echo json_encode([
    'success'     => true,
    'logs'        => $formatted,
    'today_count' => $today,
]);
exit;

// ── helper ──────────────────────────────────────────────────────────────────
function timeAgo($datetime) {
    $now  = new DateTime();
    $past = new DateTime($datetime);
    $diff = $now->diff($past);

    if ($diff->days > 6)   return date('d/m/Y', strtotime($datetime));
    if ($diff->days >= 1)  return $diff->days . ' ngày trước';
    if ($diff->h >= 1)     return $diff->h . ' giờ trước';
    if ($diff->i >= 1)     return $diff->i . ' phút trước';
    return 'Vừa xong';
}
?>
