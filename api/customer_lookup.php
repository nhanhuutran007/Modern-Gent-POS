<?php
/**
 * AJAX Customer Lookup API
 * Returns customer data by phone number
 */

require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/CustomerModel.php';

header('Content-Type: application/json; charset=utf-8');


// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

// Get phone from request
$phone = trim($_GET['phone'] ?? '');

if (empty($phone)) {
    echo json_encode(['success' => false, 'message' => 'Phone number is required']);
    exit;
}

try {
    $customerModel = new CustomerModel($pdo);
    $customer = $customerModel->getCustomerByPhone($phone);
    
    if ($customer) {
        // Customer found
        echo json_encode([
            'success' => true,
            'found' => true,
            'customer' => [
                'customer_id' => $customer['customer_id'],
                'phone' => $customer['phone'],
                'fullname' => $customer['fullname'],
                'address' => $customer['address'],
                'total_spent' => $customer['total_spent'],
                'membership_level' => $customer['membership_level']
            ]
        ]);
    } else {
        // Customer not found
        echo json_encode([
            'success' => true,
            'found' => false,
            'message' => 'Khách hàng mới'
        ]);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
