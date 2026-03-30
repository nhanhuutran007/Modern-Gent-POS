<?php
/**
 * Report Controller
 * Handles reporting and analytics
 */

require_once __DIR__ . '/../models/OrderModel.php';
require_once __DIR__ . '/../models/ProductModel.php';
require_once __DIR__ . '/../models/CustomerModel.php';

class ReportController {
    private $pdo;
    private $orderModel;
    private $productModel;
    private $customerModel;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->orderModel = new OrderModel($pdo);
        $this->productModel = new ProductModel($pdo);
        $this->customerModel = new CustomerModel($pdo);
    }
    
    public function adminReports() {
        requireAdmin();
        checkPasswordChangeRequired();
        
        // Get date filters
        $dateFrom = $_GET['date_from'] ?? date('Y-m-01');
        $dateTo = $_GET['date_to'] ?? date('Y-m-d');
        
        // Get statistics
        $stats = $this->orderModel->getSalesStats([
            'date_from' => $dateFrom,
            'date_to' => $dateTo
        ]);
        
        $profit = $this->orderModel->calculateProfit([
            'date_from' => $dateFrom,
            'date_to' => $dateTo
        ]);
        
        // Get recent orders
        $orders = $this->orderModel->getOrders([
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
            'limit' => 50
        ]);
        
        // Get top products
        $topProducts = $this->getTopProducts($dateFrom, $dateTo);
        
        // Get daily sales for chart
        $dailySales = $this->getDailySales($dateFrom, $dateTo);
        
        require_once __DIR__ . '/../views/admin/reports.php';
    }
    
    public function staffReports() {
        requireRole(['staff']);
        checkPasswordChangeRequired();
        
        // Get date filters
        $dateFrom = $_GET['date_from'] ?? date('Y-m-01');
        $dateTo = $_GET['date_to'] ?? date('Y-m-d');
        
        // Get staff's own statistics
        $stats = $this->orderModel->getSalesStats([
            'staff_id' => $_SESSION['user_id'],
            'date_from' => $dateFrom,
            'date_to' => $dateTo
        ]);
        
        // Get staff's orders
        $orders = $this->orderModel->getOrders([
            'staff_id' => $_SESSION['user_id'],
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
            'limit' => 50
        ]);
        
        // Get daily sales for chart
        $dailySales = $this->getDailySales($dateFrom, $dateTo, $_SESSION['user_id']);
        
        require_once __DIR__ . '/../views/staff/my_sales.php';
    }
    
    private function getTopProducts($dateFrom, $dateTo, $limit = 10) {
        $stmt = $this->pdo->prepare("
            SELECT 
                oi.product_name,
                SUM(oi.quantity) as total_quantity,
                SUM(oi.subtotal) as total_revenue
            FROM order_items oi
            INNER JOIN orders o ON oi.order_id = o.order_id
            WHERE DATE(o.order_date) BETWEEN ? AND ?
            GROUP BY oi.product_id, oi.product_name
            ORDER BY total_quantity DESC
            LIMIT ?
        ");
        $stmt->execute([$dateFrom, $dateTo, $limit]);
        return $stmt->fetchAll();
    }
    
    private function getDailySales($dateFrom, $dateTo, $staffId = null) {
        $sql = "
            SELECT 
                DATE(order_date) as date,
                COUNT(*) as order_count,
                SUM(total_amount) as revenue
            FROM orders
            WHERE DATE(order_date) BETWEEN ? AND ?
        ";
        $params = [$dateFrom, $dateTo];
        
        if ($staffId) {
            $sql .= " AND staff_id = ?";
            $params[] = $staffId;
        }
        
        $sql .= " GROUP BY DATE(order_date) ORDER BY date ASC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $dbResults = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Organize results by date string
        $salesByDate = [];
        foreach ($dbResults as $row) {
            $salesByDate[$row['date']] = [
                'order_count' => (int)$row['order_count'],
                'revenue' => (float)$row['revenue']
            ];
        }
        
        // Fill dates with 0 if no sales
        $results = [];
        $currentDate = strtotime($dateFrom);
        $endDate = strtotime($dateTo);
        
        // Sanity check to avoid memory limits (max ~1 year)
        if (($endDate - $currentDate) / 86400 > 366) {
            $currentDate = strtotime('-365 days', $endDate);
        }

        while ($currentDate <= $endDate) {
            $dateStr = date('Y-m-d', $currentDate);
            $displayDate = date('d/m', $currentDate); // Format as DD/MM for chart
            
            if (isset($salesByDate[$dateStr])) {
                $results[] = [
                    'date' => $dateStr,
                    'display_date' => $displayDate,
                    'order_count' => $salesByDate[$dateStr]['order_count'],
                    'revenue' => $salesByDate[$dateStr]['revenue']
                ];
            } else {
                $results[] = [
                    'date' => $dateStr,
                    'display_date' => $displayDate,
                    'order_count' => 0,
                    'revenue' => 0
                ];
            }
            $currentDate = strtotime('+1 day', $currentDate);
        }
        
        return $results;
    }
}
?>
