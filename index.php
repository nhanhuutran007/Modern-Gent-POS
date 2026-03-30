<?php
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth_check.php';

$route = $_GET['route'] ?? 'home';

switch ($route) {
    case 'home':
        if (isset($_SESSION['user_id'])) {
            $dashboardRoute = $_SESSION['role'] === 'admin' ? 'admin-dashboard' : 'staff-dashboard';
            header("Location: /modern-gent/index.php?route=$dashboardRoute");
        } else {
            header('Location: /modern-gent/index.php?route=login');
        }
        exit;
        
    case 'login':
        require_once 'controllers/AuthLoginController.php';
        $controller = new AuthLoginController($pdo);
        $controller->login();
        break;
        
    case 'logout':
        require_once 'controllers/AuthLoginController.php';
        $controller = new AuthLoginController($pdo);
        $controller->logout();
        break;
        
    case 'activate':
        require_once 'controllers/AuthActivateController.php';
        $controller = new AuthActivateController($pdo);
        $controller->activate();
        break;

    case 'export-report':
        requireAdmin();
        require_once 'controllers/ExportReportController.php';
        $controller = new ExportReportController($pdo);
        $controller->export();
        break;
        
    case 'change-password':
        requireLogin();
        require_once 'controllers/AuthChangePasswordController.php';
        $controller = new AuthChangePasswordController($pdo);
        $controller->changePassword();
        break;
        
    case 'profile-settings':
        requireLogin();
        require_once 'controllers/ProfileController.php';
        $controller = new ProfileController($pdo);
        $controller->index();
        break;
        
    case 'register':
        requireAdmin(); // Only admin can register new users
        require_once 'controllers/AuthRegisterController.php';
        $controller = new AuthRegisterController($pdo);
        $controller->register();
        break;
        
        
    case 'forgot-password':
        require_once 'controllers/ForgotPasswordController.php';
        $controller = new ForgotPasswordController($pdo);
        $controller->forgotPassword();
        break;
        
    case 'validate-code':
        require_once 'controllers/ForgotPasswordController.php';
        $controller = new ForgotPasswordController($pdo);
        $controller->validateCode();
        break;
        
    case 'admin-dashboard':
        requireAdmin();
        checkPasswordChangeRequired();
        require_once 'views/admin/dashboard.php';
        break;
        
    case 'admin-users':
        requireAdmin();
        checkPasswordChangeRequired();
        require_once 'controllers/UserController.php';
        $controller = new UserController($pdo);
        $controller->index();
        break;
        
    case 'admin-categories':
        requireAdmin();
        checkPasswordChangeRequired();
        require_once 'controllers/CategoryController.php';
        $controller = new CategoryController($pdo);
        $controller->index();
        break;
        
    case 'admin-products':
        requireRole(['admin', 'staff']);
        checkPasswordChangeRequired();
        require_once 'controllers/ProductController.php';
        $controller = new ProductController($pdo);
        $controller->index();
        break;
        
    case 'admin-inventory':
        requireAdmin();
        checkPasswordChangeRequired();
        require_once 'controllers/InventoryController.php';
        $controller = new InventoryController($pdo);
        $controller->index();
        break;
        
    case 'inventory-add':
        // AJAX endpoint
        header('Content-Type: application/json');
        requireAdmin();
        require_once 'controllers/InventoryController.php';
        $controller = new InventoryController($pdo);
        $controller->addStock();
        break;
        
    case 'admin-reports':
        requireAdmin();
        checkPasswordChangeRequired();
        require_once 'controllers/ReportController.php';
        $controller = new ReportController($pdo);
        $controller->adminReports();
        break;
        
    case 'staff-dashboard':
        requireRole(['staff']);
        checkPasswordChangeRequired();
        require_once 'views/staff/dashboard.php';
        break;
        
    case 'staff-pos':
        requireRole(['staff', 'admin']);
        checkPasswordChangeRequired();
        require_once 'controllers/POSController.php';
        $controller = new POSController($pdo);
        $controller->index();
        break;
        
    case 'staff-customers':
        requireRole(['staff', 'admin']);
        checkPasswordChangeRequired();
        require_once 'controllers/CustomerController.php';
        $controller = new CustomerController($pdo);
        $controller->index();
        break;
        
    case 'staff-my-sales':
        requireRole(['staff']);
        checkPasswordChangeRequired();
        require_once 'controllers/ReportController.php';
        $controller = new ReportController($pdo);
        $controller->staffReports();
        break;
        
    case 'checkout':
        // AJAX endpoint - không gọi checkPasswordChangeRequired() vì sẽ làm nhiễm JSON response
        header('Content-Type: application/json');
        requireRole(['staff', 'admin']);
        require_once 'controllers/POSController.php';
        $controller = new POSController($pdo);
        $controller->checkout();
        break;
        
    case 'admin-activity-log':
        requireAdmin();
        checkPasswordChangeRequired();
        require_once 'controllers/ActivityLogController.php';
        $controller = new ActivityLogController($pdo);
        $controller->index();
        break;

    default:
        header("HTTP/1.0 404 Not Found");
        include __DIR__ . '/includes/404.php';
        exit;
}
?>
