<?php
/**
 * AJAX Customer Search API
 * Tìm kiếm khách hàng theo SĐT hoặc tên (autocomplete)
 */

require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/CustomerModel.php';

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$keyword = trim($_GET['keyword'] ?? '');

if (empty($keyword)) {
    echo json_encode(['success' => true, 'customers' => []]);
    exit;
}

try {
    $customerModel = new CustomerModel($pdo);
    $customers = $customerModel->searchCustomers($keyword);

    $result = array_map(function($c) {
        return [
            'customer_id'      => $c['customer_id'],
            'phone'            => $c['phone'],
            'fullname'         => $c['fullname'],
            'address'          => $c['address'] ?? '',
            'membership_level' => $c['membership_level'] ?? 'bronze',
            'total_spent'      => $c['total_spent'] ?? 0,
        ];
    }, $customers);

    echo json_encode(['success' => true, 'customers' => $result]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
