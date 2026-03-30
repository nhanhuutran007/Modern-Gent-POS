<?php $currentPage = 'inventory'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">Quản lý Nhập kho </h1>
    <button class="btn btn-primary" onclick="window.location.reload();">
        <i class="fas fa-sync-alt me-2"></i>Làm mới
    </button>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header py-3">
        <div class="input-group" style="max-width: 500px;">
            <span class="input-group-text bg-white"><i class="fas fa-search text-primary"></i></span>
            <input type="text" id="inventorySearch" class="form-control" placeholder="Tìm kiếm sản phẩm (Nhập mã hoặc tên)...">
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle" id="inventoryTable" width="100%" cellspacing="0">
                <thead class="table-light">
                    <tr>
                        <th>Mã Vạch</th>
                        <th>Tên Sản Phẩm</th>
                        <th>Danh Mục</th>
                        <th class="text-end">Giá Nhập (Cost)</th>
                        <th class="text-end">Tồn Hiện Tại</th>
                        <th class="text-center">Thao Tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($products)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Không có dữ liệu sản phẩm.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($products as $p): ?>
                            <tr id="row-<?= $p['product_id'] ?>" data-search="<?= strtolower(htmlspecialchars($p['barcode'] . ' ' . $p['product_name'] . ' ' . ($p['category_name'] ?? ''), ENT_QUOTES, 'UTF-8')) ?>">
                                <td><span class="badge bg-secondary"><?= htmlspecialchars($p['barcode']) ?></span></td>
                                <td class="fw-bold text-primary"><?= htmlspecialchars($p['product_name']) ?></td>
                                <td><?= htmlspecialchars($p['category_name'] ?? 'Không có') ?></td>
                                <td class="text-end"><?= formatCurrency($p['cost_price']) ?></td>
                                <td class="text-end">
                                    <span class="stock-qty <?= $p['stock_quantity'] <= 5 ? 'stock-low' : 'stock-ok' ?>" style="font-size: 1.1rem;">
                                        <?= number_format($p['stock_quantity']) ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-success" 
                                            onclick="openImportModal(<?= $p['product_id'] ?>, '<?= htmlspecialchars($p['product_name'], ENT_QUOTES) ?>')">
                                        <i class="fas fa-plus me-1"></i>Nhập Thêm
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Nhập Kho -->
<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="importModalLabel"><i class="fas fa-truck-loading me-2"></i>Nhập Kho Sản Phẩm</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="importForm">
                    <input type="hidden" id="import_product_id" name="product_id">
                    
                    <div class="mb-3">
                        <label class="form-label text-muted">Sản phẩm đang chọn</label>
                        <br>
                        <strong id="import_product_name" class="fs-5"></strong>
                    </div>
                    
                    <div class="mb-3">
                        <label for="import_quantity" class="form-label fw-bold">Số lượng nhập thêm <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" class="form-control form-control-lg text-center" id="import_quantity" name="quantity" min="1" value="1" required>
                            <span class="input-group-text">Cái/Chiếc</span>
                        </div>
                        <small class="text-muted">Nhập số nguyên dương lớn hơn 0.</small>
                    </div>
                </form>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy bỏ</button>
                <button type="button" class="btn btn-primary" id="btnSubmitImport">
                    <i class="fas fa-check me-2"></i>Xác Nhận Nhập
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Auto init simple filter/sort if DataTables is loaded, though we'll keep it simple vanilla JS for now -->
<script>
    let importModalInstance;

    document.addEventListener('DOMContentLoaded', () => {
        importModalInstance = new bootstrap.Modal(document.getElementById('importModal'));

        document.getElementById('btnSubmitImport').addEventListener('click', function(e) {
            e.preventDefault();
            const pid = document.getElementById('import_product_id').value;
            const qtyStr = document.getElementById('import_quantity').value;
            const qty = parseInt(qtyStr, 10);

            if (!pid || isNaN(qty) || qty <= 0) {
                if (typeof showToast === 'function') {
                    showToast('Vui lòng nhập số lượng hợp lệ lớn hơn 0', 'error');
                } else {
                    alert('Vui lòng nhập số lượng hợp lệ lớn hơn 0');
                }
                return;
            }

            const btnSubmit = this;
            btnSubmit.disabled = true;
            btnSubmit.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Đang xử lý...';

            // Gửi dữ liệu qua AJAX POST
            const formData = new FormData();
            formData.append('product_id', pid);
            formData.append('quantity', qty);

            fetch('/modern-gent/index.php?route=inventory-add', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                btnSubmit.disabled = false;
                btnSubmit.innerHTML = '<i class="fas fa-check me-2"></i>Xác Nhận Nhập';

                if (data.success) {
                    if (typeof showToast === 'function') {
                        showToast(data.message, 'success');
                    }
                    
                    // Cập nhật giao diện số lượng trực tiếp không cần load lại trang
                    const row = document.getElementById('row-' + pid);
                    if (row) {
                        const stockEl = row.querySelector('.stock-qty');
                        if (stockEl) {
                            const newStock = parseInt(data.new_stock, 10);
                            stockEl.textContent = new Intl.NumberFormat('vi-VN').format(newStock);
                            
                            // Đổi màu nếu thoát cảnh báo hết hàng
                            stockEl.classList.remove('stock-low', 'stock-ok');
                            stockEl.classList.add(newStock <= 5 ? 'stock-low' : 'stock-ok');
                            
                            // Highlight effect
                            stockEl.style.transition = 'background-color 0.5s';
                            stockEl.style.backgroundColor = '#d1e7dd';
                            setTimeout(() => {
                                stockEl.style.backgroundColor = 'transparent';
                            }, 1500);
                        }
                    }

                    document.getElementById('importForm').reset();
                    importModalInstance.hide();
                } else {
                    if (typeof showToast === 'function') {
                        showToast(data.message || 'Lỗi không xác định', 'error');
                    } else {
                        alert(data.message || 'Lỗi không xác định');
                    }
                }
            })
            .catch(err => {
                console.error(err);
                btnSubmit.disabled = false;
                btnSubmit.innerHTML = '<i class="fas fa-check me-2"></i>Xác Nhận Nhập';
                if (typeof showToast === 'function') {
                    showToast('Có lỗi xảy ra khi kết nối đến máy chủ.', 'error');
                }
            });
        });
    });

    function openImportModal(productId, productName) {
        document.getElementById('import_product_id').value = productId;
        document.getElementById('import_product_name').textContent = productName;
        document.getElementById('import_quantity').value = 1; // Reset to 1 default
        if (importModalInstance) {
            importModalInstance.show();
        }
    }

    // Search filter functionality
    const searchInput = document.getElementById('inventorySearch');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('#inventoryTable tbody tr[id^="row-"]');
            
            rows.forEach(row => {
                const text = row.getAttribute('data-search') || '';
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });
    }
</script>
