<?php
/**
 * Customer Model
 * Handles customer data operations
 */

class CustomerModel {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
        public function getAllCustomers() {
        $stmt = $this->pdo->prepare("
            SELECT * FROM customers 
            ORDER BY created_at DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
        public function getCustomerById($customerId) {
        $stmt = $this->pdo->prepare("SELECT * FROM customers WHERE customer_id = ?");
        $stmt->execute([$customerId]);
        return $stmt->fetch();
    }
    
        public function getCustomerByPhone($phone) {
        $stmt = $this->pdo->prepare("SELECT * FROM customers WHERE phone = ?");
        $stmt->execute([$phone]);
        return $stmt->fetch();
    }
    
        public function searchCustomers($keyword) {
        $stmt = $this->pdo->prepare("
            SELECT * FROM customers 
            WHERE phone LIKE ? OR fullname LIKE ?
            ORDER BY fullname
            LIMIT 20
        ");
        $searchTerm = "%$keyword%";
        $stmt->execute([$searchTerm, $searchTerm]);
        return $stmt->fetchAll();
    }
    
        public function createCustomer($phone, $fullname, $address = null) {
        $stmt = $this->pdo->prepare("
            INSERT INTO customers (phone, fullname, address, membership_level) 
            VALUES (?, ?, ?, 'bronze')
        ");
        $stmt->execute([$phone, $fullname, $address]);
        return $this->pdo->lastInsertId();
    }
    
        public function updateCustomer($customerId, $fullname, $address, $phone = null) {
        if ($phone !== null) {
            $stmt = $this->pdo->prepare("
                UPDATE customers 
                SET fullname = ?, address = ?, phone = ?
                WHERE customer_id = ?
            ");
            return $stmt->execute([$fullname, $address, $phone, $customerId]);
        }
        $stmt = $this->pdo->prepare("
            UPDATE customers 
            SET fullname = ?, address = ? 
            WHERE customer_id = ?
        ");
        return $stmt->execute([$fullname, $address, $customerId]);
    }
    
        public function updateTotalSpent($customerId, $amount) {
        // Get current total
        $customer = $this->getCustomerById($customerId);
        $newTotal = $customer['total_spent'] + $amount;
        
        // Determine membership level based on total spent
        $membershipLevel = 'bronze';
        if ($newTotal >= 50000000) { // 50 million VND
            $membershipLevel = 'platinum';
        } elseif ($newTotal >= 20000000) { // 20 million VND
            $membershipLevel = 'gold';
        } elseif ($newTotal >= 5000000) { // 5 million VND
            $membershipLevel = 'silver';
        }
        
        $stmt = $this->pdo->prepare("
            UPDATE customers 
            SET total_spent = ?, membership_level = ? 
            WHERE customer_id = ?
        ");
        return $stmt->execute([$newTotal, $membershipLevel, $customerId]);
    }
    
        public function getCustomerOrders($customerId) {
        $stmt = $this->pdo->prepare("
            SELECT o.*, u.fullname as staff_name
            FROM orders o
            LEFT JOIN users u ON o.staff_id = u.user_id
            WHERE o.customer_id = ?
            ORDER BY o.order_date DESC
        ");
        $stmt->execute([$customerId]);
        return $stmt->fetchAll();
    }
    
        public function getOrderItems($orderId) {
        $stmt = $this->pdo->prepare("
            SELECT * FROM order_items 
            WHERE order_id = ?
        ");
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }
    
        public function phoneExists($phone, $excludeId = null) {
        if ($excludeId) {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM customers WHERE phone = ? AND customer_id != ?");
            $stmt->execute([$phone, $excludeId]);
        } else {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM customers WHERE phone = ?");
            $stmt->execute([$phone]);
        }
        return $stmt->fetchColumn() > 0;
    }
    
        public function getCustomerStats($customerId) {
        $stmt = $this->pdo->prepare("
            SELECT 
                COUNT(*) as total_orders,
                SUM(total_amount) as total_spent,
                SUM((SELECT SUM(quantity) FROM order_items WHERE order_id = orders.order_id)) as total_items
            FROM orders
            WHERE customer_id = ?
        ");
        $stmt->execute([$customerId]);
        return $stmt->fetch();
    }
}
?>
