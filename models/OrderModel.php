<?php
/**
 * Order Model
 * Handles order/invoice operations
 */

class OrderModel {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
        public function createOrder($data) {
        try {
            $this->pdo->beginTransaction();
            
            // Insert order
            $stmt = $this->pdo->prepare("
                INSERT INTO orders (
                    order_number, customer_id, staff_id, subtotal, 
                    discount, total_amount, amount_paid, change_amount, payment_method
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $data['order_number'],
                $data['customer_id'],
                $data['staff_id'],
                $data['subtotal'],
                $data['discount'] ?? 0,
                $data['total_amount'],
                $data['amount_paid'],
                $data['change_amount'],
                $data['payment_method']
            ]);
            
            $orderId = $this->pdo->lastInsertId();
            
            // Insert order items
            $stmt = $this->pdo->prepare("
                INSERT INTO order_items (
                    order_id, product_id, product_name, cost_price, 
                    selling_price, quantity, subtotal
                ) VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            
            foreach ($data['items'] as $item) {
                $stmt->execute([
                    $orderId,
                    $item['product_id'],
                    $item['product_name'],
                    $item['cost_price'],
                    $item['selling_price'],
                    $item['quantity'],
                    $item['subtotal']
                ]);
                
                // Update product stock
                $updateStmt = $this->pdo->prepare("
                    UPDATE products 
                    SET stock_quantity = stock_quantity - ? 
                    WHERE product_id = ?
                ");
                $updateStmt->execute([$item['quantity'], $item['product_id']]);
            }
            
            $this->pdo->commit();
            return ['success' => true, 'order_id' => $orderId];
            
        } catch (PDOException $e) {
            $this->pdo->rollBack();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
    
        public function getOrderById($orderId) {
        $stmt = $this->pdo->prepare("
            SELECT o.*, c.fullname as customer_name, c.phone as customer_phone,
                   u.fullname as staff_name
            FROM orders o
            LEFT JOIN customers c ON o.customer_id = c.customer_id
            LEFT JOIN users u ON o.staff_id = u.user_id
            WHERE o.order_id = ?
        ");
        $stmt->execute([$orderId]);
        return $stmt->fetch();
    }
    
        public function getOrderItems($orderId) {
        $stmt = $this->pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }
    
        public function getOrders($filters = []) {
        $sql = "
            SELECT o.*, c.fullname as customer_name, u.fullname as staff_name
            FROM orders o
            LEFT JOIN customers c ON o.customer_id = c.customer_id
            LEFT JOIN users u ON o.staff_id = u.user_id
            WHERE 1=1
        ";
        $params = [];
        
        if (!empty($filters['staff_id'])) {
            $sql .= " AND o.staff_id = ?";
            $params[] = $filters['staff_id'];
        }
        
        if (!empty($filters['date_from'])) {
            $sql .= " AND DATE(o.order_date) >= ?";
            $params[] = $filters['date_from'];
        }
        
        if (!empty($filters['date_to'])) {
            $sql .= " AND DATE(o.order_date) <= ?";
            $params[] = $filters['date_to'];
        }
        
        $sql .= " ORDER BY o.order_date DESC";
        
        if (!empty($filters['limit'])) {
            $sql .= " LIMIT ?";
            $params[] = $filters['limit'];
        }
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
        public function getSalesStats($filters = []) {
        $sql = "
            SELECT 
                COUNT(*) as total_orders,
                SUM(total_amount) as total_revenue,
                SUM(subtotal) as total_subtotal,
                AVG(total_amount) as avg_order_value
            FROM orders
            WHERE 1=1
        ";
        $params = [];
        
        if (!empty($filters['staff_id'])) {
            $sql .= " AND staff_id = ?";
            $params[] = $filters['staff_id'];
        }
        
        if (!empty($filters['date_from'])) {
            $sql .= " AND DATE(order_date) >= ?";
            $params[] = $filters['date_from'];
        }
        
        if (!empty($filters['date_to'])) {
            $sql .= " AND DATE(order_date) <= ?";
            $params[] = $filters['date_to'];
        }
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch();
    }
    
        public function calculateProfit($filters = []) {
        $sql = "
            SELECT 
                SUM((oi.selling_price - oi.cost_price) * oi.quantity) as total_profit
            FROM order_items oi
            INNER JOIN orders o ON oi.order_id = o.order_id
            WHERE 1=1
        ";
        $params = [];
        
        if (!empty($filters['date_from'])) {
            $sql .= " AND DATE(o.order_date) >= ?";
            $params[] = $filters['date_from'];
        }
        
        if (!empty($filters['date_to'])) {
            $sql .= " AND DATE(o.order_date) <= ?";
            $params[] = $filters['date_to'];
        }
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch();
        return $result['total_profit'] ?? 0;
    }
}
?>
