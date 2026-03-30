<?php
/**
 * InventoryController
 * Handles viewing stock and adding stock to products
 */
class InventoryController {
    private $pdo;
    private $productModel;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        require_once 'models/ProductModel.php';
        $this->productModel = new ProductModel($this->pdo);
    }

    public function index() {
        // Fetch all products (including inactive so we know if we have old stock, but usually active is fine)
        // Let's use active products
        $products = $this->productModel->getAllProducts();
        
        $success = $_SESSION['success'] ?? null;
        $error   = $_SESSION['error']   ?? null;
        unset($_SESSION['success'], $_SESSION['error']);
        
        require_once 'views/admin/inventory.php';
    }

    public function addStock() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Phương thức không được hỗ trợ']);
            return;
        }

        $productId = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
        $quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);

        if (!$productId || !$quantity || $quantity <= 0) {
            echo json_encode(['success' => false, 'message' => 'Tham số không hợp lệ hoặc số lượng phải lớn hơn 0']);
            return;
        }

        try {
            $this->pdo->beginTransaction();

            $product = $this->productModel->getProductById($productId);
            if (!$product) {
                throw new Exception("Sản phẩm không tồn tại");
            }

            // Update Stock
            $this->productModel->updateStock($productId, $quantity);

            // Fetch the updated stock quantity
            $updatedProduct = $this->productModel->getProductById($productId);
            $newStock = $updatedProduct['stock_quantity'];

            // Log activity
            $userId = $_SESSION['user_id'];
            $description = "Nhập thêm " . number_format($quantity) . " sản phẩm [{$product['barcode']}] {$product['product_name']}";
            logActivity($this->pdo, $userId, 'inventory_import', $description, null, 'inventory');

            $this->pdo->commit();
            echo json_encode([
                'success' => true, 
                'message' => 'Nhập kho thành công!',
                'new_stock' => $newStock
            ]);

        } catch (Exception $e) {
            $this->pdo->rollBack();
            error_log("Inventory Add Error: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Lỗi hệ thống: ' . $e->getMessage()]);
        }
    }
}
?>
