<?php
/**
 * Customer Controller
 * Handles customer management
 */

require_once __DIR__ . '/../models/CustomerModel.php';

class CustomerController {
    private $pdo;
    private $customerModel;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->customerModel = new CustomerModel($pdo);
    }
    
    public function index() {
        requireRole(['admin', 'staff']);
        checkPasswordChangeRequired();
        
        $error = '';
        $success = '';
        $customers = $this->customerModel->getAllCustomers();
        
        // Handle view customer details
        $selectedCustomer = null;
        $customerOrders = [];
        
        if (isset($_GET['view'])) {
            $customerId = $_GET['view'];
            $selectedCustomer = $this->customerModel->getCustomerById($customerId);
            if ($selectedCustomer) {
                $customerOrders = $this->customerModel->getCustomerOrders($customerId);
            }
        }
        
        // Handle form submissions
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            $csrfToken = $_POST['csrf_token'] ?? '';
            
            if (!validateCSRFToken($csrfToken)) {
                $error = 'Invalid request. Please try again.';
            } else {
                switch ($action) {
                    case 'update':
                        // Both admin and staff can edit customer info
                        $result = $this->updateCustomer();
                        if ($result['success']) {
                            $success = $result['message'];
                            $customers = $this->customerModel->getAllCustomers();
                            // Refresh selected customer after update
                            if ($selectedCustomer) {
                                $selectedCustomer = $this->customerModel->getCustomerById($selectedCustomer['customer_id']);
                            }
                        } else {
                            $error = $result['message'];
                        }
                        break;

                    case 'delete':
                        // Delete is admin-only
                        if ($_SESSION['role'] !== 'admin') {
                            $error = 'Bạn không có quyền xóa khách hàng!';
                            break;
                        }
                        $result = $this->deleteCustomer();
                        if ($result['success']) {
                            $success = $result['message'];
                            $customers = $this->customerModel->getAllCustomers();
                            // Reset view về danh sách sau khi xóa
                            $selectedCustomer = null;
                            $customerOrders = [];
                        } else {
                            $error = $result['message'];
                        }
                        break;
                }
            }
        }
        
        // Load view
        require_once __DIR__ . '/../views/staff/customers.php';
    }
    
    private function updateCustomer() {
        $customerId = intval($_POST['customer_id'] ?? 0);
        $fullname   = trim($_POST['fullname'] ?? '');
        $address    = trim($_POST['address']  ?? '');
        $phone      = trim($_POST['phone']    ?? '');

        if (empty($fullname)) {
            return ['success' => false, 'message' => 'Tên khách hàng không được để trống!'];
        }

        if (empty($phone)) {
            return ['success' => false, 'message' => 'Số điện thoại không được để trống!'];
        }

        // Validate phone format (10-11 digits, optionally starting with +84)
        if (!preg_match('/^(\+84|0)\d{9,10}$/', $phone)) {
            return ['success' => false, 'message' => 'Số điện thoại không hợp lệ (VD: 0901234567)!'];
        }

        // Check phone uniqueness (exclude current customer)
        if ($this->customerModel->phoneExists($phone, $customerId)) {
            return ['success' => false, 'message' => 'Số điện thoại này đã được dùng bởi khách hàng khác!'];
        }

        try {
            $this->customerModel->updateCustomer($customerId, $fullname, $address, $phone);
            logActivity($this->pdo, $_SESSION['user_id'], 'update_customer', "Updated customer ID: $customerId");
            return ['success' => true, 'message' => 'Cập nhật thông tin khách hàng thành công!'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Lỗi khi cập nhật: ' . $e->getMessage()];
        }
    }

    private function deleteCustomer() {
        $customerId = intval($_POST['customer_id'] ?? 0);

        if (!$customerId) {
            return ['success' => false, 'message' => 'ID khách hàng không hợp lệ!'];
        }

        // Kiểm tra khách có đơn hàng không
        $orders = $this->customerModel->getCustomerOrders($customerId);
        if (!empty($orders)) {
            return [
                'success' => false,
                'message' => 'Không thể xóa! Khách hàng này đã có ' . count($orders) . ' đơn hàng trong hệ thống.'
            ];
        }

        try {
            $stmt = $this->pdo->prepare('DELETE FROM customers WHERE customer_id = ?');
            $stmt->execute([$customerId]);
            logActivity($this->pdo, $_SESSION['user_id'], 'delete_customer', "Deleted customer ID: $customerId");
            return ['success' => true, 'message' => 'Xóa khách hàng thành công!'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Lỗi khi xóa: ' . $e->getMessage()];
        }
    }
}
?>
