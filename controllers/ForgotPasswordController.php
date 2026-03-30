<?php

require_once __DIR__ . '/../models/AuthModel.php';

class ForgotPasswordController {
    private $pdo;
    private $authModel;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->authModel = new AuthModel($pdo);
    }
    
    public function forgotPassword() {
        $error = '';
        $success = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $csrfToken = $_POST['csrf_token'] ?? '';
            
            if (!validateCSRFToken($csrfToken)) {
                $error = 'Invalid request. Please try again.';
            } elseif (empty($email)) {
                $error = 'Vui lòng nhập email!';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Email không hợp lệ!';
            } else {
                $user = $this->authModel->getUserByEmail($email);
                
                if ($user) {
                    $code = sprintf('%06d', rand(0, 999999));
                    $_SESSION['reset_code'] = $code;
                    $_SESSION['reset_email'] = $email;
                    $_SESSION['reset_expiry'] = time() + 300;
                    
                    $success = "Mã xác nhận đã được gửi! (Demo: $code)";
                    
                    header('Location: /modern-gent/index.php?route=validate-code');
                    exit;
                } else {
                    $error = 'Email không tồn tại trong hệ thống!';
                }
            }
        }
        
        require_once __DIR__ . '/../views/auth/forgot_password.php';
    }
    
    public function validateCode() {
        $error = '';
        $email = $_SESSION['reset_email'] ?? '';
        
        if (empty($email)) {
            header('Location: /modern-gent/index.php?route=forgot-password');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $code = trim($_POST['code'] ?? '');
            $csrfToken = $_POST['csrf_token'] ?? '';
            
            if (!validateCSRFToken($csrfToken)) {
                $error = 'Invalid request. Please try again.';
            } elseif (empty($code)) {
                $error = 'Vui lòng nhập mã xác nhận!';
            } elseif (time() > ($_SESSION['reset_expiry'] ?? 0)) {
                $error = 'Mã xác nhận đã hết hạn!';
                unset($_SESSION['reset_code'], $_SESSION['reset_email'], $_SESSION['reset_expiry']);
            } elseif ($code !== $_SESSION['reset_code']) {
                $error = 'Mã xác nhận không chính xác!';
            } else {
                $_SESSION['code_validated'] = true;
                header('Location: /modern-gent/index.php?route=reset-password');
                exit;
            }
        }
        
        require_once __DIR__ . '/../views/auth/validate_code.php';
    }
}
?>
