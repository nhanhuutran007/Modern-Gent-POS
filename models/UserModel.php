<?php
/**
 * User Model
 * Handles user data operations
 */

class UserModel {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    public function getAllUsers() {
        $stmt = $this->pdo->prepare("
            SELECT 
                user_id,
                username,
                fullname,
                email,
                role,
                status,
                is_active,
                profile_picture,
                created_at,
                updated_at
            FROM users 
            ORDER BY created_at DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function getUserById($userId) {
        $stmt = $this->pdo->prepare("
            SELECT 
                user_id,
                username,
                fullname,
                email,
                role,
                status,
                is_active,
                must_change_password,
                profile_picture,
                created_at,
                updated_at
            FROM users 
            WHERE user_id = ?
        ");
        $stmt->execute([$userId]);
        return $stmt->fetch();
    }
    
    public function updateUser($userId, $fullname, $email, $role, $status) {
        $stmt = $this->pdo->prepare("
            UPDATE users 
            SET fullname = ?, email = ?, role = ?, status = ?
            WHERE user_id = ?
        ");
        return $stmt->execute([$fullname, $email, $role, $status, $userId]);
    }
    
    public function deleteUser($userId) {
        $stmt = $this->pdo->prepare("DELETE FROM users WHERE user_id = ?");
        return $stmt->execute([$userId]);
    }
    
    public function toggleUserStatus($userId, $newStatus) {
        $stmt = $this->pdo->prepare("
            UPDATE users 
            SET status = ?
            WHERE user_id = ?
        ");
        return $stmt->execute([$newStatus, $userId]);
    }
    
    public function resetPassword($userId, $newPassword) {
        $stmt = $this->pdo->prepare("
            UPDATE users 
            SET password = ?, must_change_password = 1
            WHERE user_id = ?
        ");
        return $stmt->execute([$newPassword, $userId]);
    }
    
    public function getUserActivityLogs($userId, $limit = 10) {
        $stmt = $this->pdo->prepare("
            SELECT 
                action,
                description,
                ip_address,
                created_at
            FROM activity_logs 
            WHERE user_id = ?
            ORDER BY created_at DESC
            LIMIT ?
        ");
        $stmt->execute([$userId, $limit]);
        return $stmt->fetchAll();
    }

    /**
     * Get revenue grouped by staff for a given date (daily) or month (monthly)
     * @param string $mode 'daily' | 'monthly'
     * @param string $date YYYY-MM-DD for daily, YYYY-MM for monthly
     */
    public function getStaffRevenue(string $mode, string $date): array {
        if ($mode === 'daily') {
            $sql = "
                SELECT 
                    u.user_id,
                    u.username,
                    u.fullname,
                    COALESCE(SUM(o.total_amount), 0) AS total_revenue,
                    COUNT(o.order_id)                 AS order_count
                FROM users u
                LEFT JOIN orders o 
                    ON o.staff_id = u.user_id
                    AND DATE(o.order_date) = :date
                WHERE u.role = 'staff'
                GROUP BY u.user_id, u.username, u.fullname
                ORDER BY total_revenue DESC, u.fullname ASC
            ";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':date' => $date]);
        } else {
            // monthly: $date format YYYY-MM
            $parts = explode('-', $date);
            $year  = $parts[0] ?? date('Y');
            $month = $parts[1] ?? date('m');
            $sql = "
                SELECT 
                    u.user_id,
                    u.username,
                    u.fullname,
                    COALESCE(SUM(o.total_amount), 0) AS total_revenue,
                    COUNT(o.order_id)                 AS order_count
                FROM users u
                LEFT JOIN orders o 
                    ON o.staff_id = u.user_id
                    AND YEAR(o.order_date)  = :year
                    AND MONTH(o.order_date) = :month
                WHERE u.role = 'staff'
                GROUP BY u.user_id, u.username, u.fullname
                ORDER BY total_revenue DESC, u.fullname ASC
            ";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':year' => (int)$year, ':month' => (int)$month]);
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
