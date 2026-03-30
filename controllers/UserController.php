<?php
/**
 * User Controller
 * Handles user management for admin
 */

require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/AuthModel.php';

class UserController {
    private $pdo;
    private $userModel;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->userModel = new UserModel($pdo);
    }
    
    public function index() {
        requireAdmin();
        checkPasswordChangeRequired();
        
        $error = '';
        $success = '';
        $users = $this->userModel->getAllUsers();
        
        // Default staff revenue: today, daily mode
        $revenueMode = 'daily';
        $revenueDate = date('Y-m-d');
        $staffRevenue = $this->userModel->getStaffRevenue($revenueMode, $revenueDate);

        // Handle AJAX revenue request
        if (isset($_GET['action']) && $_GET['action'] === 'get_revenue') {
            requireAdmin();
            $mode = in_array($_GET['mode'] ?? '', ['daily', 'monthly']) ? $_GET['mode'] : 'daily';
            $date = trim($_GET['date'] ?? '');
            if (empty($date)) {
                $date = ($mode === 'daily') ? date('Y-m-d') : date('Y-m');
            }
            $data = $this->userModel->getStaffRevenue($mode, $date);
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'data' => $data]);
            exit;
        }
        
        // Handle view user details
        $selectedUser = null;
        $userLogs = [];
        
        if (isset($_GET['view'])) {
            $userId = $_GET['view'];
            $selectedUser = $this->userModel->getUserById($userId);
            if ($selectedUser) {
                $userLogs = $this->userModel->getUserActivityLogs($userId, 20);
            }
        }
        
        // Handle form submissions
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            $csrfToken = $_POST['csrf_token'] ?? '';
            
            if (!validateCSRFToken($csrfToken)) {
                $error = 'Invalid request. Please try again.';
            } else {
                switch ($action) {
                    case 'update':
                        $result = $this->updateUser();
                        if ($result['success']) {
                            $success = $result['message'];
                            $users = $this->userModel->getAllUsers();
                        } else {
                            $error = $result['message'];
                        }
                        break;
                        
                    case 'delete':
                        $result = $this->deleteUser();
                        if ($result['success']) {
                            $success = $result['message'];
                            $users = $this->userModel->getAllUsers();
                        } else {
                            $error = $result['message'];
                        }
                        break;
                        
                    case 'toggle_status':
                        $result = $this->toggleStatus();
                        if ($result['success']) {
                            $success = $result['message'];
                            $users = $this->userModel->getAllUsers();
                        } else {
                            $error = $result['message'];
                        }
                        break;
                        
                    case 'reset_password':
                        $result = $this->resetPassword();
                        if ($result['success']) {
                            $success = $result['message'];
                        } else {
                            $error = $result['message'];
                        }
                        break;

                    case 'resend_activation':
                        $result = $this->resendActivation();
                        if ($result['success']) {
                            $success = $result['message'];
                        } else {
                            $error = $result['message'];
                        }
                        break;
                }
            }
        }
        
        // Load view
        require_once __DIR__ . '/../views/admin/users.php';
    }
    
    private function updateUser() {
        $userId = $_POST['user_id'] ?? 0;
        $fullname = trim($_POST['fullname'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $role = $_POST['role'] ?? 'staff';
        $status = $_POST['status'] ?? 'active';
        
        // Prevent admin from modifying their own account
        if ($userId == $_SESSION['user_id']) {
            return ['success' => false, 'message' => 'Bạn không thể chỉnh sửa tài khoản của chính mình!'];
        }
        
        if (empty($fullname) || empty($email)) {
            return ['success' => false, 'message' => 'Tên và email không được để trống!'];
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Email không hợp lệ!'];
        }
        
        try {
            $targetUser = $this->userModel->getUserById($userId);
            $targetName = $targetUser ? $targetUser['fullname'] : "ID $userId";
            $this->userModel->updateUser($userId, $fullname, $email, $role, $status);
            logActivity($this->pdo, $_SESSION['user_id'], 'update_user', "Cập nhật người dùng: $targetName (vai trò: $role, trạng thái: $status)", null, 'user');
            return ['success' => true, 'message' => 'Cập nhật thông tin người dùng thành công!'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Lỗi khi cập nhật: ' . $e->getMessage()];
        }
    }
    
    private function deleteUser() {
        $userId = $_POST['user_id'] ?? 0;
        
        // Prevent admin from deleting their own account
        if ($userId == $_SESSION['user_id']) {
            return ['success' => false, 'message' => 'Bạn không thể xóa tài khoản của chính mình!'];
        }
        
        try {
            $targetUser = $this->userModel->getUserById($userId);
            $targetName = $targetUser ? $targetUser['fullname'] : "ID $userId";
            $this->userModel->deleteUser($userId);
            logActivity($this->pdo, $_SESSION['user_id'], 'delete_user', "Xoá người dùng: $targetName", null, 'user');
            return ['success' => true, 'message' => 'Xóa người dùng thành công!'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Lỗi khi xóa: ' . $e->getMessage()];
        }
    }
    
    private function toggleStatus() {
        $userId = $_POST['user_id'] ?? 0;
        $newStatus = $_POST['new_status'] ?? 'active';
        
        // Prevent admin from modifying their own status
        if ($userId == $_SESSION['user_id']) {
            return ['success' => false, 'message' => 'Bạn không thể thay đổi trạng thái của chính mình!'];
        }
        
        try {
            $targetUser = $this->userModel->getUserById($userId);
            $targetName = $targetUser ? $targetUser['fullname'] : "ID $userId";
            $this->userModel->toggleUserStatus($userId, $newStatus);
            logActivity($this->pdo, $_SESSION['user_id'], 'toggle_user_status', "Đổi trạng thái tài khoản: $targetName → $newStatus", null, 'user');
            return ['success' => true, 'message' => 'Cập nhật trạng thái thành công!'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Lỗi khi cập nhật trạng thái: ' . $e->getMessage()];
        }
    }
    
    private function resetPassword() {
        $userId = $_POST['user_id'] ?? 0;
        
        // Generate a random password
        $newPassword = bin2hex(random_bytes(4)); // 8 character password
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        
        try {
            $this->userModel->resetPassword($userId, $hashedPassword);
            $targetUser = $this->userModel->getUserById($userId);
            $targetName = $targetUser ? $targetUser['fullname'] : "ID $userId";
            logActivity($this->pdo, $_SESSION['user_id'], 'reset_password', "Đặt lại mật khẩu cho: $targetName", null, 'user');
            return ['success' => true, 'message' => "Mật khẩu mới: <strong>$newPassword</strong><br>Người dùng sẽ phải đổi mật khẩu khi đăng nhập lần tiếp theo."];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Lỗi khi reset mật khẩu: ' . $e->getMessage()];
        }
    }

    private function resendActivation() {
        $userId = $_POST['user_id'] ?? 0;

        if ($userId == $_SESSION['user_id']) {
            return ['success' => false, 'message' => 'Không thể gửi lại kích hoạt cho tài khoản của chính mình!'];
        }

        try {
            $authModel = new AuthModel($this->pdo);
            $targetUser = $this->userModel->getUserById($userId);

            if (!$targetUser) {
                return ['success' => false, 'message' => 'Người dùng không tồn tại!'];
            }

            if ($targetUser['is_active']) {
                return ['success' => false, 'message' => 'Tài khoản này đã được kích hoạt rồi!'];
            }

            // Generate new token (60 seconds validity per spec)
            $token = generateActivationToken();
            $authModel->setActivationToken($userId, $token);

            // Build activation link
            $activationLink = "http://" . $_SERVER['HTTP_HOST'] . "/modern-gent/index.php?route=activate&token=$token";

            // Send email
            require_once __DIR__ . '/../includes/mail_helper.php';
            $mailResult = sendActivationEmail(
                $targetUser['email'],
                $targetUser['fullname'],
                $activationLink,
                $targetUser['username'],
                '52300265'
            );

            logActivity($this->pdo, $_SESSION['user_id'], 'resend_activation', "Gửi lại link kích hoạt cho: {$targetUser['fullname']}", null, 'user');

            if ($mailResult['success']) {
                return ['success' => true, 'message' => "Đã gửi lại link kích hoạt đến <strong>{$targetUser['email']}</strong>.<br><span class='text-warning'><i class='fas fa-clock'></i> Link có hiệu lực trong <strong>5 phút</strong> — thông báo staff nhấn ngay!</span>"];
            } else {
                return ['success' => false, 'message' => "Không thể gửi email. Lỗi: {$mailResult['message']}<br>Link kích hoạt (5 phút): <a href='$activationLink' target='_blank'>$activationLink</a>"];
            }
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Lỗi hệ thống: ' . $e->getMessage()];
        }
    }
}
?>
