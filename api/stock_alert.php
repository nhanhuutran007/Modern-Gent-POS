<?php
/**
 * API: Stock Alert — JSON endpoint for the notification bell popup
 * Returns products that are out of stock or low stock (< 5)
 * Admin only
 */
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth_check.php';

header('Content-Type: application/json; charset=utf-8');

// Must be logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Forbidden']);
    exit;
}

try {
    // Products completely out of stock
    $stmtOut = $pdo->query(
        "SELECT product_id, product_name, stock_quantity, barcode
         FROM products
         WHERE is_active = 1 AND stock_quantity = 0
         ORDER BY product_name"
    );
    $outOfStock = $stmtOut->fetchAll(PDO::FETCH_ASSOC);

    // Products low stock (1–4)
    $stmtLow = $pdo->query(
        "SELECT product_id, product_name, stock_quantity, barcode
         FROM products
         WHERE is_active = 1 AND stock_quantity > 0 AND stock_quantity < 5
         ORDER BY stock_quantity ASC, product_name"
    );
    $lowStock = $stmtLow->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success'       => true,
        'out_of_stock'  => $outOfStock,
        'low_stock'     => $lowStock,
        'out_count'     => count($outOfStock),
        'low_count'     => count($lowStock),
        'total'         => count($outOfStock) + count($lowStock),
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Lỗi truy vấn']);
}
exit;
?>
