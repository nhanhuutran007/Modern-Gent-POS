<?php
/**
 * Product Model
 * Handles product data operations
 */

class ProductModel {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
        public function getAllProducts($includeInactive = false) {
        $sql = "
            SELECT p.*, c.category_name 
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.category_id
        ";
        
        if (!$includeInactive) {
            $sql .= " WHERE p.is_active = 1";
        }
        
        $sql .= " ORDER BY p.created_at DESC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
        public function getProductById($productId) {
        $stmt = $this->pdo->prepare("SELECT * FROM products WHERE product_id = ?");
        $stmt->execute([$productId]);
        return $stmt->fetch();
    }
    
        public function getProductByBarcode($barcode) {
        $stmt = $this->pdo->prepare("SELECT * FROM products WHERE barcode = ? AND is_active = 1");
        $stmt->execute([$barcode]);
        return $stmt->fetch();
    }
    
        public function searchProducts($keyword) {
        $stmt = $this->pdo->prepare("
            SELECT p.*, c.category_name 
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.category_id
            WHERE (p.product_name LIKE ? OR p.barcode LIKE ?) 
            AND p.is_active = 1
            ORDER BY p.product_name
            LIMIT 20
        ");
        $searchTerm = "%$keyword%";
        $stmt->execute([$searchTerm, $searchTerm]);
        return $stmt->fetchAll();
    }
    
        public function createProduct($data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO products (
                barcode, product_name, category_id, cost_price, 
                selling_price, material, image, stock_quantity
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $data['barcode'],
            $data['product_name'],
            $data['category_id'],
            $data['cost_price'],
            $data['selling_price'],
            $data['material'],
            $data['image'] ?? 'default-product.png',
            $data['stock_quantity'] ?? 0
        ]);
        
        return $this->pdo->lastInsertId();
    }
    
        public function updateProduct($productId, $data) {
        $stmt = $this->pdo->prepare("
            UPDATE products 
            SET barcode = ?, product_name = ?, category_id = ?, 
                cost_price = ?, selling_price = ?, material = ?, 
                image = ?, stock_quantity = ?
            WHERE product_id = ?
        ");
        
        return $stmt->execute([
            $data['barcode'],
            $data['product_name'],
            $data['category_id'],
            $data['cost_price'],
            $data['selling_price'],
            $data['material'],
            $data['image'],
            $data['stock_quantity'],
            $productId
        ]);
    }
    
        public function deactivateProduct($productId) {
        $stmt = $this->pdo->prepare("UPDATE products SET is_active = 0 WHERE product_id = ?");
        return $stmt->execute([$productId]);
    }
    
        public function activateProduct($productId) {
        $stmt = $this->pdo->prepare("UPDATE products SET is_active = 1 WHERE product_id = ?");
        return $stmt->execute([$productId]);
    }
    
        public function hasBeenSold($productId) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM order_items WHERE product_id = ?");
        $stmt->execute([$productId]);
        return $stmt->fetchColumn() > 0;
    }
    
        public function barcodeExists($barcode, $excludeId = null) {
        if ($excludeId) {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM products WHERE barcode = ? AND product_id != ?");
            $stmt->execute([$barcode, $excludeId]);
        } else {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM products WHERE barcode = ?");
            $stmt->execute([$barcode]);
        }
        return $stmt->fetchColumn() > 0;
    }
    
        public function updateStock($productId, $quantity) {
        $stmt = $this->pdo->prepare("
            UPDATE products 
            SET stock_quantity = stock_quantity + ? 
            WHERE product_id = ?
        ");
        return $stmt->execute([$quantity, $productId]);
    }
    
        public function getProductsByCategory($categoryId) {
        $stmt = $this->pdo->prepare("
            SELECT * FROM products 
            WHERE category_id = ? AND is_active = 1
            ORDER BY product_name
        ");
        $stmt->execute([$categoryId]);
        return $stmt->fetchAll();
    }
}
?>
