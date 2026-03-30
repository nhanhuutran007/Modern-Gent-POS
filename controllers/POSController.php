<?php
/**
 * POS Controller
 * Handles point of sale operations
 */

require_once __DIR__ . '/../models/ProductModel.php';
require_once __DIR__ . '/../models/CustomerModel.php';
require_once __DIR__ . '/../models/OrderModel.php';

class POSController {
    private $pdo;
    private $productModel;
    private $customerModel;
    private $orderModel;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->productModel = new ProductModel($pdo);
        $this->customerModel = new CustomerModel($pdo);
        $this->orderModel = new OrderModel($pdo);
    }
    
    public function index() {
        requireRole(['admin', 'staff']);
        checkPasswordChangeRequired();
        
        $error = '';
        $success = '';
        
        // Load POS view
        require_once __DIR__ . '/../views/staff/pos.php';
    }
    
    public function checkout() {
        requireRole(['admin', 'staff']);
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }
        
        $csrfToken = $_POST['csrf_token'] ?? '';
        if (!validateCSRFToken($csrfToken)) {
            echo json_encode(['success' => false, 'message' => 'Invalid CSRF token']);
            exit;
        }
        
        // Get checkout data
        $customerPhone = trim($_POST['customer_phone'] ?? '');
        $customerName = trim($_POST['customer_name'] ?? '');
        $customerAddress = trim($_POST['customer_address'] ?? '');
        $cartItems = json_decode($_POST['cart_items'] ?? '[]', true);
        $subtotal = floatval($_POST['subtotal'] ?? 0);
        $discount = floatval($_POST['discount'] ?? 0);
        $totalAmount = floatval($_POST['total_amount'] ?? 0);
        $amountPaid = floatval($_POST['amount_paid'] ?? 0);
        $paymentMethod = $_POST['payment_method'] ?? 'cash';
        
        // Validation
        if (empty($cartItems)) {
            echo json_encode(['success' => false, 'message' => 'Giỏ hàng trống!']);
            exit;
        }
        
        if ($amountPaid < $totalAmount) {
            echo json_encode(['success' => false, 'message' => 'Số tiền thanh toán không đủ!']);
            exit;
        }
        
        try {
            // Handle customer
            $customerId = null;
            if (!empty($customerPhone)) {
                $customer = $this->customerModel->getCustomerByPhone($customerPhone);
                if ($customer) {
                    $customerId = $customer['customer_id'];
                } else {
                    // Create new customer
                    if (empty($customerName)) {
                        echo json_encode(['success' => false, 'message' => 'Vui lòng nhập tên khách hàng mới!']);
                        exit;
                    }
                    $customerId = $this->customerModel->createCustomer($customerPhone, $customerName, $customerAddress);
                }
            }
            
            // Prepare order data
            $orderNumber = generateOrderNumber();
            $changeAmount = $amountPaid - $totalAmount;
            
            $orderData = [
                'order_number'   => $orderNumber,
                'customer_id'    => $customerId,
                'staff_id'       => $_SESSION['user_id'],
                'subtotal'       => $subtotal,
                'discount'       => $discount,
                'total_amount'   => $totalAmount,
                'amount_paid'    => $amountPaid,
                'change_amount'  => $changeAmount,
                'payment_method' => $paymentMethod,
                'items'          => []
            ];

            
            // Prepare order items
            foreach ($cartItems as $item) {
                $product = $this->productModel->getProductById($item['product_id']);
                if (!$product) {
                    echo json_encode(['success' => false, 'message' => 'Sản phẩm không tồn tại: ' . $item['product_name']]);
                    exit;
                }
                
                if ($product['stock_quantity'] < $item['quantity']) {
                    echo json_encode(['success' => false, 'message' => 'Không đủ tồn kho cho: ' . $product['product_name']]);
                    exit;
                }
                
                $orderData['items'][] = [
                    'product_id' => $product['product_id'],
                    'product_name' => $product['product_name'],
                    'cost_price' => $product['cost_price'],
                    'selling_price' => $product['selling_price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $product['selling_price'] * $item['quantity']
                ];
            }
            
            // Create order
            $result = $this->orderModel->createOrder($orderData);
            
            if ($result['success']) {
                // Update customer total spent
                if ($customerId) {
                    $this->customerModel->updateTotalSpent($customerId, $totalAmount);
                }
                
                // Log activity
                logActivity($this->pdo, $_SESSION['user_id'], 'create_order', "Tạo đơn hàng: $orderNumber (Tổng: " . number_format($totalAmount, 0, ',', '.') . " ₫)", null, 'order');
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Thanh toán thành công!',
                    'order_id' => $result['order_id'],
                    'order_number' => $orderNumber
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Lỗi khi tạo đơn hàng: ' . $result['message']]);
            }
            
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Lỗi hệ thống: ' . $e->getMessage()]);
        }
        
        exit;
    }
}
?>
