<?php
/**
 * Login Controller
 * Handles user authentication
 */

require_once __DIR__ . '/../models/AuthModel.php';

class AuthLoginController {
    private $pdo;
    private $authModel;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->authModel = new AuthModel($pdo);
    }
    
    public function login() {
        $error = '';
        $success = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = trim($_POST['password'] ?? '');
            $csrfToken = $_POST['csrf_token'] ?? '';
            
            // Validate CSRF token
            if (!validateCSRFToken($csrfToken)) {
                $error = 'Invalid request. Please try again.';
            } elseif (empty($username) || empty($password)) {
                $error = 'Vui lòng nhập đầy đủ thông tin!';
            } else {
                $user = $this->authModel->getUserByUsername($username);
                
                if ($user) {
                    if ($user['is_active'] != 1) {
                        $error = 'Vui lòng đăng nhập bằng cách nhấp vào liên kết trong email của bạn.';
                    }
                    // Check account status
                    elseif ($user['status'] === 'inactive') {
                        $error = 'Tài khoản của bạn đã bị tạm khóa!';
                    }
                    elseif ($user['status'] === 'locked') {
                        $error = 'Tài khoản không có quyền truy cập!';
                    }
                    // Verify password
                    elseif (password_verify($password, $user['password'])) {
                        // Prevent session fixation
                        session_regenerate_id(true);
                        
                        // Set session variables
                        $_SESSION['user_id'] = $user['user_id'];
                        $_SESSION['username'] = $user['username'];
                        $_SESSION['fullname'] = $user['fullname'];
                        $_SESSION['role'] = $user['role'];
                        $_SESSION['must_change_password'] = ($user['role'] === 'admin') ? 0 : $user['must_change_password'];
                        $_SESSION['profile_picture'] = $user['profile_picture'] ?? null;
                        $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'] ?? '';
                        
                        // Log activity
                        logActivity($this->pdo, $user['user_id'], 'login', "Người dùng đăng nhập thành công: {$user['username']}", null, 'auth');
                        
                        // Check if password change is required
                        if ($user['must_change_password'] == 1 && $user['role'] !== 'admin') {
                            header('Location: /modern-gent/index.php?route=change-password');
                            exit;
                        }
                        
                        // Redirect based on role
                        $redirectRoute = $user['role'] === 'admin' ? 'admin-dashboard' : 'staff-dashboard';
                        header("Location: /modern-gent/index.php?route=$redirectRoute");
                        exit;
                    } else {
                        $error = 'Mật khẩu không chính xác!';
                    }
                } else {
                    $error = 'Tên đăng nhập không tồn tại!';
                }
            }
        }
        
        // Check for success messages from activation
        if (isset($_GET['success'])) {
            if ($_GET['success'] === 'activated') {
                $success = 'Tài khoản đã được kích hoạt thành công! Vui lòng đăng nhập.';
            }
        }
        
        // Load login view
        require_once __DIR__ . '/../views/auth/login.php';
    }
    
    public function logout() {
        if (isset($_SESSION['user_id'])) {
            $uname = $_SESSION['username'] ?? '';
            logActivity($this->pdo, $_SESSION['user_id'], 'logout', "Người dùng đăng xuất: $uname", null, 'auth');
        }
        
        session_destroy();
        header('Location: /modern-gent/index.php?route=login');
        exit;
    }
}
?>
