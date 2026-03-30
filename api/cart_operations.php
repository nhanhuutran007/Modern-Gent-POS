<?php
/**
 * AJAX Cart Operations API
 * Handles cart management for POS
 */

session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

// Initialize cart in session
if (!isset($_SESSION['pos_cart'])) {
    $_SESSION['pos_cart'] = [];
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    case 'add':
        addToCart();
        break;
    case 'update':
        updateQuantity();
        break;
    case 'remove':
        removeFromCart();
        break;
    case 'clear':
        clearCart();
        break;
    case 'get':
        getCart();
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

function addToCart() {
    $productId = $_POST['product_id'] ?? 0;
    $productName = $_POST['product_name'] ?? '';
    $sellingPrice = floatval($_POST['selling_price'] ?? 0);
    $quantity = intval($_POST['quantity'] ?? 1);
    
    if (empty($productId) || empty($productName) || $sellingPrice <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid product data']);
        return;
    }
    
    // Check if product already in cart
    $found = false;
    foreach ($_SESSION['pos_cart'] as &$item) {
        if ($item['product_id'] == $productId) {
            $item['quantity'] += $quantity;
            $item['subtotal'] = $item['quantity'] * $item['selling_price'];
            $found = true;
            break;
        }
    }
    
    if (!$found) {
        $_SESSION['pos_cart'][] = [
            'product_id' => $productId,
            'product_name' => $productName,
            'selling_price' => $sellingPrice,
            'quantity' => $quantity,
            'subtotal' => $sellingPrice * $quantity
        ];
    }
    
    echo json_encode(['success' => true, 'cart' => $_SESSION['pos_cart']]);
}

function updateQuantity() {
    $productId = $_POST['product_id'] ?? 0;
    $quantity = intval($_POST['quantity'] ?? 1);
    
    if ($quantity < 1) {
        echo json_encode(['success' => false, 'message' => 'Quantity must be at least 1']);
        return;
    }
    
    foreach ($_SESSION['pos_cart'] as &$item) {
        if ($item['product_id'] == $productId) {
            $item['quantity'] = $quantity;
            $item['subtotal'] = $item['quantity'] * $item['selling_price'];
            echo json_encode(['success' => true, 'cart' => $_SESSION['pos_cart']]);
            return;
        }
    }
    
    echo json_encode(['success' => false, 'message' => 'Product not found in cart']);
}

function removeFromCart() {
    $productId = $_POST['product_id'] ?? 0;
    
    $_SESSION['pos_cart'] = array_filter($_SESSION['pos_cart'], function($item) use ($productId) {
        return $item['product_id'] != $productId;
    });
    
    // Reindex array
    $_SESSION['pos_cart'] = array_values($_SESSION['pos_cart']);
    
    echo json_encode(['success' => true, 'cart' => $_SESSION['pos_cart']]);
}

function clearCart() {
    $_SESSION['pos_cart'] = [];
    echo json_encode(['success' => true, 'message' => 'Cart cleared']);
}

function getCart() {
    echo json_encode(['success' => true, 'cart' => $_SESSION['pos_cart']]);
}
?>
