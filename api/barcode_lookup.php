<?php
/**
 * AJAX Barcode Lookup API
 * Returns exact product match by barcode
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

// Get barcode
$barcode = trim($_GET['barcode'] ?? '');

if (empty($barcode)) {
    echo json_encode(['success' => false, 'message' => 'Barcode is required']);
    exit;
}

try {
    $productModel = new ProductModel($pdo);

    // First try exact barcode match
    $product = $productModel->getProductByBarcode($barcode);

    if ($product) {
        echo json_encode([
            'success' => true,
            'found' => true,
            'product' => $product
        ]);
    } else {
        // If not found by exact barcode, fallback to LIKE search
        $products = $productModel->searchProducts($barcode);
        if (!empty($products)) {
            echo json_encode([
                'success' => true,
                'found' => true,
                'product' => $products[0],
                'multiple' => count($products) > 1,
                'all_products' => $products
            ]);
        } else {
            echo json_encode([
                'success' => true,
                'found' => false,
                'message' => 'Không tìm thấy sản phẩm với mã vạch: ' . htmlspecialchars($barcode)
            ]);
        }
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
