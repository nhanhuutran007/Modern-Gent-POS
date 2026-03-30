<?php
/**
 * User Registration Controller (Admin Only)
 * Creates staff accounts and sends activation emails
 */

require_once __DIR__ . '/../models/AuthModel.php';

class AuthRegisterController {
    private $pdo;
    private $authModel;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->authModel = new AuthModel($pdo);
    }
    
    public function register() {
        // Only admin can register new staff
        requireAdmin();
        
        $error = '';
        $success = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fullname = trim($_POST['fullname'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $role = $_POST['role'] ?? 'staff'; // Get role from form, default to staff
            $csrfToken = $_POST['csrf_token'] ?? '';
            
            // Validate CSRF token
            if (!validateCSRFToken($csrfToken)) {
                $error = 'Invalid request. Please try again.';
            }
            // Validate inputs
            elseif (empty($fullname) || empty($email)) {
                $error = 'Vui lòng nhập đầy đủ thông tin!';
            }
            // Validate email format
            elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Email không hợp lệ!';
            }
            // Check if email is Gmail
            elseif (!preg_match('/@gmail\.com$/i', $email)) {
                $error = 'Chỉ chấp nhận địa chỉ Gmail!';
            }
            // Check if email already exists
            elseif ($this->authModel->emailExists($email)) {
                $error = 'Email đã tồn tại trong hệ thống!';
            }
            else {
                try {
                    // Extract username from email
                    $username = extractUsernameFromEmail($email);
                    
                    // Check if username already exists
                    if ($this->authModel->usernameExists($username)) {
                        $error = 'Username (từ email) đã tồn tại! Vui lòng sử dụng email khác.';
                    } else {
                        // Default temporary password: 52300265
                        $tempPassword = '52300265';
                        $hashedPassword = password_hash($tempPassword, PASSWORD_BCRYPT);
                        
                        // Create user with selected role
                        $userId = $this->authModel->createUser($username, $fullname, $email, $hashedPassword, $role);
                        
                        // Generate activation token
                        $token = generateActivationToken();
                        $this->authModel->setActivationToken($userId, $token);
                        
                        // Send activation email
                        $activationLink = "http://" . $_SERVER['HTTP_HOST'] . "/modern-gent/index.php?route=activate&token=$token";
                        
                        require_once __DIR__ . '/../includes/mail_helper.php';
                        $mailResult = sendActivationEmail($email, $fullname, $activationLink, $username, $tempPassword);
                        
                        $roleLabel = $role === 'admin' ? 'Admin' : 'Staff';
                        $success = "Tài khoản đã được tạo thành công!<br>";
                        $success .= "Username: <strong>$username</strong><br>";
                        $success .= "Vai trò: <strong>$roleLabel</strong><br>";
                        if ($mailResult['success']) {
                            $success .= "<br /><em>" . $mailResult['message'] . "</em>";
                        } else {
                            $success .= "<br /><span class='text-danger'>" . $mailResult['message'] . "</span><br>";
                            $success .= "Link kích hoạt (có hiệu lực 60 giây): <a href='$activationLink' target='_blank'>$activationLink</a><br>";
                            $success .= "Mật khẩu tạm thời: <strong>$tempPassword</strong>";
                        }
                        
                        // Log activity
                        logActivity($this->pdo, $_SESSION['user_id'], 'create_user', "Created staff account: $username");
                    }
                } catch (PDOException $e) {
                    $error = 'Lỗi khi tạo tài khoản: ' . $e->getMessage();
                }
            }
        }
        
        // Load registration view
        require_once __DIR__ . '/../views/admin/register.php';
    }
}
?>
