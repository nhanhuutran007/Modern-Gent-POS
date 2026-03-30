<?php
/**
 * API: Get Order Data for Invoice
 * GET /modern-gent/api/get_order.php?order_id=N
 */

require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../config/db.php';

header('Content-Type: application/json; charset=utf-8');

// Must be logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$orderId = intval($_GET['order_id'] ?? 0);
if ($orderId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid order_id']);
    exit;
}

try {
    // Fetch order with customer and staff
    $stmt = $pdo->prepare("
        SELECT
            o.order_id,
            o.order_number,
            o.order_date,
            o.payment_method,
            o.subtotal,
            o.discount,
            o.total_amount,
            o.amount_paid,
            o.change_amount,
            u.fullname  AS staff_name,
            c.fullname  AS customer_name,
            c.phone     AS customer_phone,
            c.address   AS customer_address,
            c.membership_level
        FROM orders o
        JOIN users u ON u.user_id = o.staff_id
        LEFT JOIN customers c ON c.customer_id = o.customer_id
        WHERE o.order_id = ?
        LIMIT 1
    ");
    $stmt->execute([$orderId]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$order) {
        echo json_encode(['success' => false, 'message' => 'Order not found']);
        exit;
    }

    // Fetch items
    $stmt2 = $pdo->prepare("
        SELECT
            oi.product_name,
            oi.selling_price,
            oi.quantity,
            oi.subtotal
        FROM order_items oi
        WHERE oi.order_id = ?
        ORDER BY oi.item_id ASC
    ");
    $stmt2->execute([$orderId]);
    $items = $stmt2->fetchAll(PDO::FETCH_ASSOC);

    // Payment method labels 
    $pmLabels = [
        'cash'     => 'Tiền mặt',
        'card'     => 'Thẻ',
        'transfer' => 'Chuyển khoản',
    ];

    echo json_encode([
        'success' => true,
        'order'   => [
            'order_id'       => (int)$order['order_id'],
            'order_number'   => $order['order_number'],
            'order_date'     => $order['order_date'],
            'payment_method' => $pmLabels[$order['payment_method']] ?? $order['payment_method'],
            'subtotal'       => (float)$order['subtotal'],
            'discount'       => (float)$order['discount'],
            'total_amount'   => (float)$order['total_amount'],
            'amount_paid'    => (float)$order['amount_paid'],
            'change_amount'  => (float)$order['change_amount'],
            'staff_name'     => $order['staff_name'],
            'customer'       => $order['customer_name'] ? [
                'fullname'         => $order['customer_name'],
                'phone'            => $order['customer_phone'],
                'address'          => $order['customer_address'] ?? '',
                'membership_level' => $order['membership_level'],
            ] : null,
            'items' => array_map(function ($item) {
                return [
                    'product_name'  => $item['product_name'],
                    'selling_price' => (float)$item['selling_price'],
                    'quantity'      => (int)$item['quantity'],
                    'subtotal'      => (float)$item['subtotal'],
                ];
            }, $items),
        ],
    ]);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'DB error: ' . $e->getMessage()]);
}
exit;
