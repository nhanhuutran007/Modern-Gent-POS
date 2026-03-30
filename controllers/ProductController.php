<?php
/**
 * Product Controller
 * Handles product CRUD operations
 */

require_once __DIR__ . '/../models/ProductModel.php';
require_once __DIR__ . '/../models/CategoryModel.php';

class ProductController {
    private $pdo;
    private $productModel;
    private $categoryModel;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->productModel = new ProductModel($pdo);
        $this->categoryModel = new CategoryModel($pdo);
    }
    
    public function index() {
        requireRole(['admin', 'staff']);
        checkPasswordChangeRequired();
        
        $error = '';
        $success = '';
        $isAdmin = $_SESSION['role'] === 'admin';
        
        // Get products and categories
        $products = $this->productModel->getAllProducts(!$isAdmin); // Staff only sees active products
        $categories = $this->categoryModel->getAllCategories();
        
        // Handle form submissions (Admin only)
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $isAdmin) {
            $action = $_POST['action'] ?? '';
            $csrfToken = $_POST['csrf_token'] ?? '';
            
            if (!validateCSRFToken($csrfToken)) {
                $error = 'Invalid request. Please try again.';
            } else {
                switch ($action) {
                    case 'create':
                        $result = $this->createProduct();
                        if ($result['success']) {
                            $success = $result['message'];
                            $products = $this->productModel->getAllProducts(true);
                        } else {
                            $error = $result['message'];
                        }
                        break;
                        
                    case 'update':
                        $result = $this->updateProduct();
                        if ($result['success']) {
                            $success = $result['message'];
                            $products = $this->productModel->getAllProducts(true);
                        } else {
                            $error = $result['message'];
                        }
                        break;
                        
                    case 'deactivate':
                        $result = $this->deactivateProduct();
                        if ($result['success']) {
                            $success = $result['message'];
                            $products = $this->productModel->getAllProducts(true);
                        } else {
                            $error = $result['message'];
                        }
                        break;
                        
                    case 'activate':
                        $result = $this->activateProduct();
                        if ($result['success']) {
                            $success = $result['message'];
                            $products = $this->productModel->getAllProducts(true);
                        } else {
                            $error = $result['message'];
                        }
                        break;
                }
            }
        }
        
        // Load view
        require_once __DIR__ . '/../views/admin/products.php';
    }
    
    private function createProduct() {
        $barcode = trim($_POST['barcode'] ?? '');
        $productName = trim($_POST['product_name'] ?? '');
        $categoryId = $_POST['category_id'] ?? 0;
        $costPrice = $_POST['cost_price'] ?? 0;
        $sellingPrice = $_POST['selling_price'] ?? 0;
        $material = trim($_POST['material'] ?? '');
        $stockQuantity = $_POST['stock_quantity'] ?? 0;
        
        // Validation
        if (empty($barcode) || empty($productName) || empty($categoryId)) {
            return ['success' => false, 'message' => 'Vui lòng nhập đầy đủ thông tin bắt buộc!'];
        }
        
        if ($this->productModel->barcodeExists($barcode)) {
            return ['success' => false, 'message' => 'Mã vạch đã tồn tại!'];
        }
        
        if ($costPrice <= 0 || $sellingPrice <= 0) {
            return ['success' => false, 'message' => 'Giá nhập và giá bán phải lớn hơn 0!'];
        }
        
        if ($sellingPrice < $costPrice) {
            return ['success' => false, 'message' => 'Giá bán không được nhỏ hơn giá nhập!'];
        }
        
        // Handle image upload
        $imageName = 'default-product.png';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = uploadImage($_FILES['image'], __DIR__ . '/../uploads/products');
            if ($uploadResult['success']) {
                $imageName = $uploadResult['filename'];
            } else {
                return ['success' => false, 'message' => $uploadResult['message']];
            }
        }
        
        try {
            $productId = $this->productModel->createProduct([
                'barcode' => $barcode,
                'product_name' => $productName,
                'category_id' => $categoryId,
                'cost_price' => $costPrice,
                'selling_price' => $sellingPrice,
                'material' => $material,
                'image' => $imageName,
                'stock_quantity' => $stockQuantity
            ]);
            
            logActivity($this->pdo, $_SESSION['user_id'], 'create_product', "Thêm sản phẩm: $productName (Mã: $barcode)", null, 'product');
            return ['success' => true, 'message' => 'Thêm sản phẩm thành công!'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Lỗi khi thêm sản phẩm: ' . $e->getMessage()];
        }
    }
    
    private function updateProduct() {
        $productId = $_POST['product_id'] ?? 0;
        $barcode = trim($_POST['barcode'] ?? '');
        $productName = trim($_POST['product_name'] ?? '');
        $categoryId = $_POST['category_id'] ?? 0;
        $costPrice = $_POST['cost_price'] ?? 0;
        $sellingPrice = $_POST['selling_price'] ?? 0;
        $material = trim($_POST['material'] ?? '');
        $stockQuantity = $_POST['stock_quantity'] ?? 0;
        
        // Get current product
        $currentProduct = $this->productModel->getProductById($productId);
        if (!$currentProduct) {
            return ['success' => false, 'message' => 'Sản phẩm không tồn tại!'];
        }
        
        // Validation
        if (empty($barcode) || empty($productName) || empty($categoryId)) {
            return ['success' => false, 'message' => 'Vui lòng nhập đầy đủ thông tin bắt buộc!'];
        }
        
        if ($this->productModel->barcodeExists($barcode, $productId)) {
            return ['success' => false, 'message' => 'Mã vạch đã tồn tại!'];
        }
        
        if ($costPrice <= 0 || $sellingPrice <= 0) {
            return ['success' => false, 'message' => 'Giá nhập và giá bán phải lớn hơn 0!'];
        }
        
        // Handle image upload
        $imageName = $currentProduct['image'];
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = uploadImage($_FILES['image'], __DIR__ . '/../uploads/products');
            if ($uploadResult['success']) {
                $imageName = $uploadResult['filename'];
                // Delete old image if not default
                if ($currentProduct['image'] !== 'default-product.png') {
                    $oldImagePath = __DIR__ . '/../uploads/products/' . $currentProduct['image'];
                    if (file_exists($oldImagePath)) {
                        unlink($oldImagePath);
                    }
                }
            }
        }
        
        try {
            $this->productModel->updateProduct($productId, [
                'barcode' => $barcode,
                'product_name' => $productName,
                'category_id' => $categoryId,
                'cost_price' => $costPrice,
                'selling_price' => $sellingPrice,
                'material' => $material,
                'image' => $imageName,
                'stock_quantity' => $stockQuantity
            ]);
            
            logActivity($this->pdo, $_SESSION['user_id'], 'update_product', "Cập nhật sản phẩm: $productName (ID: $productId)", null, 'product');
            return ['success' => true, 'message' => 'Cập nhật sản phẩm thành công!'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Lỗi khi cập nhật sản phẩm: ' . $e->getMessage()];
        }
    }
    
    private function deactivateProduct() {
        $productId = $_POST['product_id'] ?? 0;
        
        try {
            $prod = $this->productModel->getProductById($productId);
            $pName = $prod ? $prod['product_name'] : "ID $productId";
            $this->productModel->deactivateProduct($productId);
            logActivity($this->pdo, $_SESSION['user_id'], 'deactivate_product', "Ngừng kinh doanh: $pName", null, 'product');
            return ['success' => true, 'message' => 'Ngừng kinh doanh sản phẩm thành công!'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Lỗi khi ngừng kinh doanh sản phẩm: ' . $e->getMessage()];
        }
    }
    
    private function activateProduct() {
        $productId = $_POST['product_id'] ?? 0;
        
        try {
            $prod = $this->productModel->getProductById($productId);
            $pName = $prod ? $prod['product_name'] : "ID $productId";
            $this->productModel->activateProduct($productId);
            logActivity($this->pdo, $_SESSION['user_id'], 'activate_product', "Kích hoạt sản phẩm: $pName", null, 'product');
            return ['success' => true, 'message' => 'Kích hoạt sản phẩm thành công!'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Lỗi khi kích hoạt sản phẩm: ' . $e->getMessage()];
        }
    }
}
?>
