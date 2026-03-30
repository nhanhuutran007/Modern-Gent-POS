<?php
/**
 * Account Activation Controller
 * Handles email activation with 60-second token expiry
 */

require_once __DIR__ . '/../models/AuthModel.php';

class AuthActivateController {
    private $pdo;
    private $authModel;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->authModel = new AuthModel($pdo);
    }
    
    public function activate() {
        $error = '';
        $success = '';
        
        // Get token from URL
        $token = $_GET['token'] ?? '';
        
        if (empty($token)) {
            $error = 'Không tìm thấy token kích hoạt!';
        } else {
            // Verify token
            $user = $this->authModel->verifyActivationToken($token);
            
            if ($user) {
                // Activate user
                if ($this->authModel->activateUser($user['user_id'])) {
                    // Set session for first login
                    $_SESSION['activation_user_id'] = $user['user_id'];
                    $_SESSION['activation_username'] = $user['username'];
                    
                    // Log activity
                    logActivity($this->pdo, $user['user_id'], 'account_activated', 'Account activated via email link');
                    
                    // Redirect to login with success message
                    header('Location: /modern-gent/index.php?route=login&success=activated');
                    exit;
                } else {
                    $error = 'Lỗi khi kích hoạt tài khoản. Vui lòng thử lại!';
                }
            } else {
                // Token expired or invalid
                $error = 'Link kích hoạt không hợp lệ hoặc đã hết hạn (5 phút)!<br>';
                $error .= 'Vui lòng liên hệ Admin để cấp lại link mới.';
            }
        }
        
        // Load activation view
        require_once __DIR__ . '/../views/auth/activate.php';
    }
}
?>
