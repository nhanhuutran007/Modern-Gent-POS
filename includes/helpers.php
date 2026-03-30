<?php
/**
 * Helper functions for Modern Gent POS System
 */

// Generate CSRF token
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Validate CSRF token
function validateCSRFToken($token) {
    if (!isset($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

// Generate random token for email activation
function generateActivationToken() {
    return bin2hex(random_bytes(16));
}

// Format currency (VND)
function formatCurrency($amount) {
    return number_format($amount, 0, ',', '.') . ' ₫';
}

// Format date time
function formatDateTime($datetime) {
    return date('d/m/Y H:i', strtotime($datetime));
}

// Format date only
function formatDate($date) {
    return date('d/m/Y', strtotime($date));
}

// Sanitize input
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

// Generate unique order number
function generateOrderNumber() {
    return 'MG' . date('Ymd') . strtoupper(substr(uniqid(), -6));
}

// Extract username from email
function extractUsernameFromEmail($email) {
    $parts = explode('@', $email);
    return $parts[0];
}

// Log activity
function logActivity($pdo, $userId, $action, $description, $ipAddress = null, $module = null) {
    try {
        // ip_address removed since it doesn't exist in the activity_logs schema
        $stmt = $pdo->prepare(
            "INSERT INTO activity_logs (user_id, action, module, description) VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([$userId, $action, $module, $description]);
    } catch (PDOException $e) {
        error_log("Failed to log activity: " . $e->getMessage());
    }
}

// Upload image file
function uploadImage($file, $uploadDir, $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg']) {
    if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
        return ['success' => false, 'message' => 'Không có file được tải lên'];
    }
    
    // Check file type
    $fileType = mime_content_type($file['tmp_name']);
    if (!in_array($fileType, $allowedTypes)) {
        return ['success' => false, 'message' => 'Chỉ chấp nhận file ảnh JPG, JPEG, PNG'];
    }
    
    // Check file size (max 5MB)
    if ($file['size'] > 5 * 1024 * 1024) {
        return ['success' => false, 'message' => 'Kích thước file không được vượt quá 5MB'];
    }
    
    // Generate unique filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $targetPath = $uploadDir . '/' . $filename;
    
    // Create directory if not exists
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        return ['success' => true, 'filename' => $filename];
    } else {
        return ['success' => false, 'message' => 'Lỗi khi tải file lên server'];
    }
}
?>
