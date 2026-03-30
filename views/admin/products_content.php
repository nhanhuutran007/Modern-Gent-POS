<?php 
$currentPage = 'products';
$isAdmin = $_SESSION['role'] === 'admin';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Quản lý sản phẩm</h1>
    <?php if ($isAdmin): ?>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProductModal">
            <i class="fas fa-plus"></i> Thêm sản phẩm
        </button>
    <?php endif; ?>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (!empty($success)): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle"></i> <?= htmlspecialchars($success) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (!$isAdmin): ?>
    <div class="alert alert-info">
        <i class="fas fa-info-circle"></i> Bạn đang xem danh sách sản phẩm ở chế độ chỉ đọc.
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-header py-3">
        <div class="input-group" style="max-width: 500px;">
            <span class="input-group-text bg-white"><i class="fas fa-search text-primary"></i></span>
            <input type="text" id="productSearch" class="form-control" placeholder="Tìm kiếm sản phẩm (Nhập mã hoặc tên)...">
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Hình ảnh</th>
                        <th>Mã vạch</th>
                        <th>Tên sản phẩm</th>
                        <th>Danh mục</th>
                        <?php if ($isAdmin): ?>
                            <th>Giá nhập</th>
                        <?php endif; ?>
                        <th>Giá bán</th>
                        <th>Chất liệu</th>
                        <th>Tồn kho</th>
                        <th>Trạng thái</th>
                        <?php if ($isAdmin): ?>
                            <th>Thao tác</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($products)): ?>
                        <tr>
                            <td colspan="<?= $isAdmin ? 10 : 8 ?>" class="text-center text-muted">
                                <i class="fas fa-inbox"></i> Chưa có sản phẩm nào
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($products as $product): ?>
                            <tr class="<?= $product['is_active'] == 0 ? 'table-secondary' : '' ?>" data-search="<?= strtolower(htmlspecialchars($product['barcode'] . ' ' . $product['product_name'] . ' ' . $product['category_name'], ENT_QUOTES, 'UTF-8')) ?>">
                                <td>
                                    <img src="/modern-gent/uploads/products/<?= htmlspecialchars($product['image']) ?>" 
                                         alt="<?= htmlspecialchars($product['product_name']) ?>"
                                         style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;"
                                         onerror="this.src='/modern-gent/assets/images/default-product.png'">
                                </td>
                                <td><code><?= htmlspecialchars($product['barcode']) ?></code></td>
                                <td><strong><?= htmlspecialchars($product['product_name']) ?></strong></td>
                                <td><span class="badge bg-secondary"><?= htmlspecialchars($product['category_name']) ?></span></td>
                                <?php if ($isAdmin): ?>
                                    <td><?= formatCurrency($product['cost_price']) ?></td>
                                <?php endif; ?>
                                <td><strong class="text-success"><?= formatCurrency($product['selling_price']) ?></strong></td>
                                <td><?= htmlspecialchars($product['material'] ?? 'N/A') ?></td>
                                <td>
                                    <span class="badge <?= $product['stock_quantity'] > 10 ? 'bg-success' : ($product['stock_quantity'] > 0 ? 'bg-warning' : 'bg-danger') ?>">
                                        <?= $product['stock_quantity'] ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($product['is_active'] == 1): ?>
                                        <span class="badge bg-success">Đang bán</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Ngừng bán</span>
                                    <?php endif; ?>
                                </td>
                                <?php if ($isAdmin): ?>
                                    <td>
                                        <button class="btn btn-sm btn-warning" onclick="editProduct(<?= htmlspecialchars(json_encode($product), ENT_QUOTES, 'UTF-8') ?>)">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <?php if ($product['is_active'] == 1): ?>
                                            <button class="btn btn-sm btn-secondary" onclick="toggleProductStatus(<?= $product['product_id'] ?>, 'deactivate', '<?= htmlspecialchars($product['product_name']) ?>')">
                                                <i class="fas fa-ban"></i>
                                            </button>
                                        <?php else: ?>
                                            <button class="btn btn-sm btn-success" onclick="toggleProductStatus(<?= $product['product_id'] ?>, 'activate', '<?= htmlspecialchars($product['product_name']) ?>')">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if ($isAdmin): ?>
<!-- Add Product Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                <input type="hidden" name="action" value="create">
                
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-plus"></i> Thêm sản phẩm mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mã vạch <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="barcode" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tên sản phẩm <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="product_name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Danh mục <span class="text-danger">*</span></label>
                            <select class="form-select" name="category_id" required>
                                <option value="">-- Chọn danh mục --</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['category_id'] ?>"><?= htmlspecialchars($cat['category_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Chất liệu</label>
                            <input type="text" class="form-control" name="material">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Giá nhập <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" name="cost_price" min="0" step="1000" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Giá bán <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" name="selling_price" min="0" step="1000" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Tồn kho</label>
                            <input type="number" class="form-control" name="stock_quantity" value="0" min="0">
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Hình ảnh</label>
                            <input type="file" class="form-control" name="image" accept="image/*">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Lưu
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Product Modal -->
<div class="modal fade" id="editProductModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="product_id" id="edit_product_id">
                
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-edit"></i> Sửa sản phẩm</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mã vạch <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="barcode" id="edit_barcode" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tên sản phẩm <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="product_name" id="edit_product_name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Danh mục <span class="text-danger">*</span></label>
                            <select class="form-select" name="category_id" id="edit_category_id" required>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['category_id'] ?>"><?= htmlspecialchars($cat['category_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Chất liệu</label>
                            <input type="text" class="form-control" name="material" id="edit_material">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Giá nhập <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" name="cost_price" id="edit_cost_price" min="0" step="1000" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Giá bán <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" name="selling_price" id="edit_selling_price" min="0" step="1000" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Tồn kho</label>
                            <input type="number" class="form-control" name="stock_quantity" id="edit_stock_quantity" min="0">
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Hình ảnh mới (để trống nếu không đổi)</label>
                            <input type="file" class="form-control" name="image" accept="image/*">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save"></i> Cập nhật
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Toggle Status Form -->
<form method="POST" id="toggleStatusForm" style="display: none;">
    <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
    <input type="hidden" name="action" id="toggle_action">
    <input type="hidden" name="product_id" id="toggle_product_id">
</form>

<script>
    function editProduct(product) {
        document.getElementById('edit_product_id').value = product.product_id;
        document.getElementById('edit_barcode').value = product.barcode;
        document.getElementById('edit_product_name').value = product.product_name;
        document.getElementById('edit_category_id').value = product.category_id;
        document.getElementById('edit_material').value = product.material || '';
        document.getElementById('edit_cost_price').value = product.cost_price;
        document.getElementById('edit_selling_price').value = product.selling_price;
        document.getElementById('edit_stock_quantity').value = product.stock_quantity;
        new bootstrap.Modal(document.getElementById('editProductModal')).show();
    }
    
    function toggleProductStatus(productId, action, productName) {
        const message = action === 'deactivate' 
            ? `Ngừng kinh doanh sản phẩm "${productName}"?`
            : `Kích hoạt lại sản phẩm "${productName}"?`;
        
        if (confirm(message)) {
            document.getElementById('toggle_action').value = action;
            document.getElementById('toggle_product_id').value = productId;
            document.getElementById('toggleStatusForm').submit();
        }
    }
</script>
<?php endif; ?>

<script>
    // Live Search Filter cho bảng sản phẩm
    document.addEventListener('DOMContentLoaded', () => {
        const searchInput = document.getElementById('productSearch');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                const rows = document.querySelectorAll('.table tbody tr');
                
                rows.forEach(row => {
                    // Bỏ qua dòng "Chưa có sản phẩm nào" (dòng có colspan)
                    if (row.querySelector('td[colspan]')) return;
                    
                    const text = row.getAttribute('data-search') || '';
                    row.style.display = text.includes(searchTerm) ? '' : 'none';
                });
            });
        }
    });
</script>
