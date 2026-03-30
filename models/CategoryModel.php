<?php
/**
 * Category Model
 * Handles category data operations
 */

class CategoryModel {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
        public function getAllCategories() {
        $stmt = $this->pdo->prepare("
            SELECT c.*, u.fullname as creator_name 
            FROM categories c
            LEFT JOIN users u ON c.created_by = u.user_id
            ORDER BY c.created_at DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
        public function getCategoryById($categoryId) {
        $stmt = $this->pdo->prepare("SELECT * FROM categories WHERE category_id = ?");
        $stmt->execute([$categoryId]);
        return $stmt->fetch();
    }
    
        public function createCategory($categoryName, $description, $createdBy) {
        $stmt = $this->pdo->prepare("
            INSERT INTO categories (category_name, description, created_by) 
            VALUES (?, ?, ?)
        ");
        $stmt->execute([$categoryName, $description, $createdBy]);
        return $this->pdo->lastInsertId();
    }
    
        public function updateCategory($categoryId, $categoryName, $description) {
        $stmt = $this->pdo->prepare("
            UPDATE categories 
            SET category_name = ?, description = ? 
            WHERE category_id = ?
        ");
        return $stmt->execute([$categoryName, $description, $categoryId]);
    }
    
        public function deleteCategory($categoryId) {
        // Check if category has products
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM products WHERE category_id = ?");
        $stmt->execute([$categoryId]);
        $productCount = $stmt->fetchColumn();
        
        if ($productCount > 0) {
            return ['success' => false, 'message' => 'Không thể xóa danh mục có sản phẩm!'];
        }
        
        $stmt = $this->pdo->prepare("DELETE FROM categories WHERE category_id = ?");
        $stmt->execute([$categoryId]);
        return ['success' => true, 'message' => 'Xóa danh mục thành công!'];
    }
    
        public function categoryNameExists($categoryName, $excludeId = null) {
        if ($excludeId) {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM categories WHERE category_name = ? AND category_id != ?");
            $stmt->execute([$categoryName, $excludeId]);
        } else {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM categories WHERE category_name = ?");
            $stmt->execute([$categoryName]);
        }
        return $stmt->fetchColumn() > 0;
    }
}
?>
