<?php
/**
 * Authentication Model
 * Handles user authentication and account management
 */

class AuthModel {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
        public function getUserByUsername($username) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        return $stmt->fetch();
    }
    
        public function getUserByEmail($email) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }
    
        public function getUserById($userId) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE user_id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetch();
    }
    
        public function createUser($username, $fullname, $email, $password, $role = 'staff') {
        $mustChangePassword = ($role === 'admin') ? 0 : 1;
        $stmt = $this->pdo->prepare("
            INSERT INTO users (username, fullname, email, password, role, is_active, must_change_password) 
            VALUES (?, ?, ?, ?, ?, 0, ?)
        ");
        $stmt->execute([$username, $fullname, $email, $password, $role, $mustChangePassword]);
        return $this->pdo->lastInsertId();
    }
    
        public function setActivationToken($userId, $token) {
        // Use UTC time on both PHP and MySQL sides to avoid timezone mismatch
        $expiry = gmdate('Y-m-d H:i:s', time() + 300); // 5 minutes from now (UTC)
        $stmt = $this->pdo->prepare("
            UPDATE users 
            SET activation_token = ?, token_expiry = ? 
            WHERE user_id = ?
        ");
        return $stmt->execute([$token, $expiry, $userId]);
    }
    
        public function verifyActivationToken($token) {
        // Use UTC_TIMESTAMP() to match the UTC-stored expiry from PHP gmdate()
        $stmt = $this->pdo->prepare("
            SELECT * FROM users 
            WHERE activation_token = ? 
            AND token_expiry > UTC_TIMESTAMP()
            AND is_active = 0
        ");
        $stmt->execute([$token]);
        return $stmt->fetch();
    }
    
        public function activateUser($userId) {
        $stmt = $this->pdo->prepare("
            UPDATE users 
            SET is_active = 1, activation_token = NULL, token_expiry = NULL 
            WHERE user_id = ?
        ");
        return $stmt->execute([$userId]);
    }
    
        public function updatePassword($userId, $newPassword) {
        $stmt = $this->pdo->prepare("
            UPDATE users 
            SET password = ?, must_change_password = 0 
            WHERE user_id = ?
        ");
        return $stmt->execute([$newPassword, $userId]);
    }
    
        public function emailExists($email) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetchColumn() > 0;
    }
    
        public function usernameExists($username) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
        $stmt->execute([$username]);
        return $stmt->fetchColumn() > 0;
    }
}
?>
