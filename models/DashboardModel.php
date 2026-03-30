<?php

class DashboardModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // ── Revenue ─────────────────────────────────────────────────────────────

    public function getRevenueStats() {
        $today = $this->scalar("SELECT COALESCE(SUM(total_amount),0) FROM orders WHERE DATE(order_date)=CURDATE()");
        $yesterday = $this->scalar("SELECT COALESCE(SUM(total_amount),0) FROM orders WHERE DATE(order_date)=DATE_SUB(CURDATE(),INTERVAL 1 DAY)");
        $thisMonth = $this->scalar("SELECT COALESCE(SUM(total_amount),0) FROM orders WHERE YEAR(order_date)=YEAR(CURDATE()) AND MONTH(order_date)=MONTH(CURDATE())");
        $lastMonth = $this->scalar("SELECT COALESCE(SUM(total_amount),0) FROM orders WHERE YEAR(order_date)=YEAR(DATE_SUB(CURDATE(),INTERVAL 1 MONTH)) AND MONTH(order_date)=MONTH(DATE_SUB(CURDATE(),INTERVAL 1 MONTH))");
        return [
            'today'          => $today,
            'yesterday'      => $yesterday,
            'this_month'     => $thisMonth,
            'last_month'     => $lastMonth,
            'day_change'     => $this->pctChange($today, $yesterday),
            'month_change'   => $this->pctChange($thisMonth, $lastMonth),
        ];
    }

    public function getOrderStats() {
        $today = $this->scalar("SELECT COUNT(*) FROM orders WHERE DATE(order_date)=CURDATE()");
        $yesterday = $this->scalar("SELECT COUNT(*) FROM orders WHERE DATE(order_date)=DATE_SUB(CURDATE(),INTERVAL 1 DAY)");
        $thisMonth = $this->scalar("SELECT COUNT(*) FROM orders WHERE YEAR(order_date)=YEAR(CURDATE()) AND MONTH(order_date)=MONTH(CURDATE())");
        return [
            'today'       => $today,
            'yesterday'   => $yesterday,
            'this_month'  => $thisMonth,
            'day_change'  => $this->pctChange($today, $yesterday),
        ];
    }

    public function getProductStats() {
        $todaySold = $this->scalar("SELECT COALESCE(SUM(oi.quantity),0) FROM order_items oi JOIN orders o ON oi.order_id=o.order_id WHERE DATE(o.order_date)=CURDATE()");
        $totalActive = $this->scalar("SELECT COUNT(*) FROM products WHERE is_active=1");
        $lowStock = $this->scalar("SELECT COUNT(*) FROM products WHERE is_active=1 AND stock_quantity>0 AND stock_quantity<5");
        $outOfStock = $this->scalar("SELECT COUNT(*) FROM products WHERE is_active=1 AND stock_quantity=0");
        return [
            'today_sold'  => $todaySold,
            'total'       => $totalActive,
            'low_stock'   => $lowStock,
            'out_of_stock'=> $outOfStock,
        ];
    }

    public function getCustomerStats() {
        $total = $this->scalar("SELECT COUNT(*) FROM customers");
        $newToday = $this->scalar("SELECT COUNT(*) FROM customers WHERE DATE(created_at)=CURDATE()");
        $newMonth = $this->scalar("SELECT COUNT(*) FROM customers WHERE YEAR(created_at)=YEAR(CURDATE()) AND MONTH(created_at)=MONTH(CURDATE())");
        return [
            'total'     => $total,
            'new_today' => $newToday,
            'new_month' => $newMonth,
        ];
    }

    // ── Profit ──────────────────────────────────────────────────────────────

    public function getProfitStats() {
        $today = $this->scalar("
            SELECT COALESCE(SUM((oi.selling_price - oi.cost_price)*oi.quantity),0)
            FROM order_items oi JOIN orders o ON oi.order_id=o.order_id
            WHERE DATE(o.order_date)=CURDATE()
        ");
        $thisMonth = $this->scalar("
            SELECT COALESCE(SUM((oi.selling_price - oi.cost_price)*oi.quantity),0)
            FROM order_items oi JOIN orders o ON oi.order_id=o.order_id
            WHERE YEAR(o.order_date)=YEAR(CURDATE()) AND MONTH(o.order_date)=MONTH(CURDATE())
        ");
        return [
            'today'      => $today,
            'this_month' => $thisMonth,
        ];
    }

    // ── Charts ──────────────────────────────────────────────────────────────

    public function getMonthlySales() {
        $stmt = $this->pdo->prepare("
            SELECT
                DATE_FORMAT(order_date,'%Y-%m') as month,
                DATE_FORMAT(order_date,'%b %Y') as month_label,
                SUM(total_amount) as revenue,
                COUNT(*) as orders,
                COALESCE(SUM((oi.selling_price - oi.cost_price)*oi.quantity),0) as profit
            FROM orders o
            JOIN order_items oi ON oi.order_id = o.order_id
            WHERE order_date >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
            GROUP BY DATE_FORMAT(order_date,'%Y-%m')
            ORDER BY month ASC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getWeeklySales() {
        $stmt = $this->pdo->prepare("
            SELECT
                DAYOFWEEK(order_date) as dow,
                DAYNAME(order_date)   as day_name,
                SUM(total_amount)     as revenue,
                COUNT(*)              as orders
            FROM orders
            WHERE order_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
            GROUP BY DAYOFWEEK(order_date), DAYNAME(order_date)
            ORDER BY dow ASC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getPaymentMethodBreakdown() {
        $stmt = $this->pdo->prepare("
            SELECT payment_method, COUNT(*) as cnt, SUM(total_amount) as total
            FROM orders
            WHERE YEAR(order_date)=YEAR(CURDATE()) AND MONTH(order_date)=MONTH(CURDATE())
            GROUP BY payment_method
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMembershipBreakdown() {
        $stmt = $this->pdo->prepare("
            SELECT membership_level, COUNT(*) as cnt
            FROM customers
            GROUP BY membership_level
            ORDER BY FIELD(membership_level,'platinum','gold','silver','bronze')
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ── Tables ──────────────────────────────────────────────────────────────

    public function getRecentOrders($limit = 8) {
        $stmt = $this->pdo->prepare("
            SELECT
                o.order_id, o.order_number, o.total_amount, o.payment_method, o.order_date,
                COALESCE(c.fullname,'Khách lẻ') as customer_name,
                u.fullname as staff_name,
                COUNT(oi.item_id) as item_count
            FROM orders o
            LEFT JOIN customers c ON o.customer_id = c.customer_id
            LEFT JOIN users u ON o.staff_id = u.user_id
            LEFT JOIN order_items oi ON oi.order_id = o.order_id
            GROUP BY o.order_id
            ORDER BY o.order_date DESC
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTopSellingProducts($limit = 6) {
        $stmt = $this->pdo->prepare("
            SELECT
                p.product_id, p.product_name, p.selling_price, p.image,
                c.category_name,
                SUM(oi.quantity) as total_qty,
                SUM(oi.quantity * oi.selling_price) as total_revenue
            FROM order_items oi
            JOIN products p ON oi.product_id = p.product_id
            LEFT JOIN categories c ON p.category_id = c.category_id
            GROUP BY p.product_id
            ORDER BY total_qty DESC
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getLowStockProducts($limit = 6) {
        $stmt = $this->pdo->prepare("
            SELECT p.product_id, p.product_name, p.stock_quantity, p.image,
                   c.category_name
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.category_id
            WHERE p.is_active=1 AND p.stock_quantity < 5
            ORDER BY p.stock_quantity ASC, p.product_name ASC
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTopStaff($limit = 5) {
        $stmt = $this->pdo->prepare("
            SELECT u.fullname, u.username,
                   COUNT(o.order_id) as order_count,
                   COALESCE(SUM(o.total_amount),0) as total_revenue
            FROM users u
            LEFT JOIN orders o ON o.staff_id = u.user_id
                AND YEAR(o.order_date)=YEAR(CURDATE())
                AND MONTH(o.order_date)=MONTH(CURDATE())
            WHERE u.role='staff' AND u.status='active'
            GROUP BY u.user_id
            ORDER BY total_revenue DESC
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRecentActivity($limit = 6) {
        $stmt = $this->pdo->prepare("
            SELECT al.action, al.module, al.description, al.created_at,
                   COALESCE(u.fullname, 'Hệ thống') as fullname
            FROM activity_logs al
            LEFT JOIN users u ON al.user_id = u.user_id
            ORDER BY al.created_at DESC
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ── Helpers ─────────────────────────────────────────────────────────────

    private function scalar($sql) {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchColumn();
    }

    private function pctChange($current, $previous) {
        if ($previous > 0) return round((($current - $previous) / $previous) * 100, 1);
        return $current > 0 ? 100 : 0;
    }
}
?>
