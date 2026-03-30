<?php
/**
 * AJAX Product Search API
 * Returns products matching search keyword
 */

require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/ProductModel.php';

header('Content-Type: application/json; charset=utf-8');


// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

// Get search keyword
$keyword = trim($_GET['keyword'] ?? '');

if (empty($keyword)) {
    echo json_encode(['success' => false, 'message' => 'Keyword is required']);
    exit;
}

try {
    $productModel = new ProductModel($pdo);
    $products = $productModel->searchProducts($keyword);
    
    echo json_encode([
        'success' => true,
        'products' => $products
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
