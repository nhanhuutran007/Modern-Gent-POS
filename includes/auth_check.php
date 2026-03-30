<?php
// Authentication check middleware
function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: /modern-gent/index.php?route=login');
        exit;
    }
    
    // Check session fingerprint to prevent hijacking
    if (isset($_SESSION['user_agent']) && $_SESSION['user_agent'] !== ($_SERVER['HTTP_USER_AGENT'] ?? '')) {
        session_unset();
        session_destroy();
        header('Location: /modern-gent/index.php?route=login');
        exit;
    }
    
    // Ngăn chặn trình duyệt lưu cache trang đã đăng nhập
    // Để khi người dùng logout rồi ấn nút Back, trình duyệt sẽ phải tải lại từ server và bị chặn
    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Cache-Control: post-check=0, pre-check=0", false);
    header("Pragma: no-cache");
}

function requireRole($allowedRoles) {
    requireLogin();
    
    if (!in_array($_SESSION['role'], $allowedRoles)) {
        header('HTTP/1.0 403 Forbidden');
        die('Access denied. You do not have permission to access this page.');
    }
}

function requireAdmin() {
    requireRole(['admin']);
}

function checkPasswordChangeRequired() {
    if (isset($_SESSION['must_change_password']) && $_SESSION['must_change_password'] == 1) {
        // Allow only change password route
        $currentRoute = $_GET['route'] ?? '';
        if ($currentRoute !== 'change-password' && $currentRoute !== 'logout') {
            header('Location: /modern-gent/index.php?route=change-password');
            exit;
        }
    }
}
?>
