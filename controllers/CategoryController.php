<?php
/**
 * Category Controller
 * Handles category CRUD operations (Admin only)
 */

require_once __DIR__ . '/../models/CategoryModel.php';

class CategoryController {
    private $pdo;
    private $categoryModel;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->categoryModel = new CategoryModel($pdo);
    }
    
    public function index() {
        requireAdmin();
        checkPasswordChangeRequired();
        
        $error = '';
        $success = '';
        $categories = $this->categoryModel->getAllCategories();
        
        // Handle form submissions
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            $csrfToken = $_POST['csrf_token'] ?? '';
            
            if (!validateCSRFToken($csrfToken)) {
                $error = 'Invalid request. Please try again.';
            } else {
                switch ($action) {
                    case 'create':
                        $result = $this->createCategory();
                        if ($result['success']) {
                            $success = $result['message'];
                            $categories = $this->categoryModel->getAllCategories();
                        } else {
                            $error = $result['message'];
                        }
                        break;
                        
                    case 'update':
                        $result = $this->updateCategory();
                        if ($result['success']) {
                            $success = $result['message'];
                            $categories = $this->categoryModel->getAllCategories();
                        } else {
                            $error = $result['message'];
                        }
                        break;
                        
                    case 'delete':
                        $result = $this->deleteCategory();
                        if ($result['success']) {
                            $success = $result['message'];
                            $categories = $this->categoryModel->getAllCategories();
                        } else {
                            $error = $result['message'];
                        }
                        break;
                }
            }
        }
        
        // Load view
        require_once __DIR__ . '/../views/admin/categories.php';
    }
    
    private function createCategory() {
        $categoryName = trim($_POST['category_name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        
        if (empty($categoryName)) {
            return ['success' => false, 'message' => 'Tên danh mục không được để trống!'];
        }
        
        if ($this->categoryModel->categoryNameExists($categoryName)) {
            return ['success' => false, 'message' => 'Tên danh mục đã tồn tại!'];
        }
        
        try {
            $categoryId = $this->categoryModel->createCategory($categoryName, $description, $_SESSION['user_id']);
            logActivity($this->pdo, $_SESSION['user_id'], 'create_category', "Thêm danh mục: $categoryName", null, 'category');
            return ['success' => true, 'message' => 'Thêm danh mục thành công!'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Lỗi khi thêm danh mục: ' . $e->getMessage()];
        }
    }
    
    private function updateCategory() {
        $categoryId = $_POST['category_id'] ?? 0;
        $categoryName = trim($_POST['category_name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        
        if (empty($categoryName)) {
            return ['success' => false, 'message' => 'Tên danh mục không được để trống!'];
        }
        
        if ($this->categoryModel->categoryNameExists($categoryName, $categoryId)) {
            return ['success' => false, 'message' => 'Tên danh mục đã tồn tại!'];
        }
        
        try {
            $this->categoryModel->updateCategory($categoryId, $categoryName, $description);
            logActivity($this->pdo, $_SESSION['user_id'], 'update_category', "Cập nhật danh mục: $categoryName (ID: $categoryId)", null, 'category');
            return ['success' => true, 'message' => 'Cập nhật danh mục thành công!'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Lỗi khi cập nhật danh mục: ' . $e->getMessage()];
        }
    }
    
    private function deleteCategory() {
        $categoryId = $_POST['category_id'] ?? 0;
        
        try {
            $result = $this->categoryModel->deleteCategory($categoryId);
            if ($result['success']) {
                logActivity($this->pdo, $_SESSION['user_id'], 'delete_category', "Xoá danh mục ID: $categoryId", null, 'category');
            }
            return $result;
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Lỗi khi xóa danh mục: ' . $e->getMessage()];
        }
    }
}
?>
