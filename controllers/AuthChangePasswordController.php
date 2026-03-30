<?php
/**
 * Change Password Controller
 * Forces password change on first login
 */

require_once __DIR__ . '/../models/AuthModel.php';

class AuthChangePasswordController {
    private $pdo;
    private $authModel;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->authModel = new AuthModel($pdo);
    }
    
    public function changePassword() {
        $error = '';
        $success = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $currentPassword = trim($_POST['current_password'] ?? '');
            $newPassword = trim($_POST['new_password'] ?? '');
            $confirmPassword = trim($_POST['confirm_password'] ?? '');
            $csrfToken = $_POST['csrf_token'] ?? '';
            
            // Validate CSRF token
            if (!validateCSRFToken($csrfToken)) {
                $error = 'Invalid request. Please try again.';
            }
            // Validate inputs
            elseif (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
                $error = 'Vui lòng nhập đầy đủ thông tin!';
            }
            // Check password match
            elseif ($newPassword !== $confirmPassword) {
                $error = 'Mật khẩu mới và xác nhận mật khẩu không khớp!';
            }
            // Check password length
            elseif (strlen($newPassword) < 6) {
                $error = 'Mật khẩu mới phải có ít nhất 6 ký tự!';
            }
            else {
                // Get current user
                $user = $this->authModel->getUserById($_SESSION['user_id']);
                
                // Verify current password
                if (!password_verify($currentPassword, $user['password'])) {
                    $error = 'Mật khẩu hiện tại không chính xác!';
                } else {
                    // Update password
                    $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
                    
                    if ($this->authModel->updatePassword($user['user_id'], $hashedPassword)) {
                        // Update session
                        $_SESSION['must_change_password'] = 0;
                        
                        // Log activity
                        logActivity($this->pdo, $user['user_id'], 'password_changed', 'User changed password');
                        
                        $success = 'Đổi mật khẩu thành công! Bạn có thể sử dụng hệ thống ngay bây giờ.';
                        
                        // Redirect to dashboard after 2 seconds
                        $redirectRoute = $user['role'] === 'admin' ? 'admin-dashboard' : 'staff-dashboard';
                        header("refresh:2;url=/modern-gent/index.php?route=$redirectRoute");
                    } else {
                        $error = 'Lỗi khi cập nhật mật khẩu. Vui lòng thử lại!';
                    }
                }
            }
        }
        
        // Load change password view
        require_once __DIR__ . '/../views/auth/change_password.php';
    }
}
?>
