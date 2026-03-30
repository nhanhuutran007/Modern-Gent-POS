<?php $currentPage = 'pos'; ?>

<!-- CSS riêng cho trang POS -->
<link rel="stylesheet" href="/modern-gent/assets/css/pos.css">

<!-- Toast Notification Container -->
<div id="toastContainer"></div>

<h1 class="mb-4">Bán hàng (POS)</h1>

<div class="row">
    <!-- Left: Product Search & Cart -->
    <div class="col-md-8">
        <!-- Product Search -->
        <div class="product-search">
            <div class="input-group input-group-lg">
                <span class="input-group-text"><i class="fas fa-barcode"></i></span>
                <input type="text" id="barcodeInput" class="form-control barcode-input" 
                       placeholder="Quét mã vạch hoặc nhập tên sản phẩm..." autofocus>
            </div>
            <div id="searchResults" class="mt-2"></div>
        </div>
        
        <!-- Cart Items -->
        <div class="mt-4">
            <h4><i class="fas fa-shopping-cart"></i> Giỏ hàng</h4>
            <div id="cartItems">
                <p class="text-muted text-center py-5">
                    <i class="fas fa-shopping-cart fa-3x mb-3"></i><br>
                    Giỏ hàng trống. Quét mã vạch để thêm sản phẩm.
                </p>
            </div>
        </div>
    </div>
    
    <!-- Right: Customer & Checkout -->
    <div class="col-md-4">
        <div class="cart-section">
            <h5><i class="fas fa-user"></i> Thông tin khách hàng</h5>
            <div class="mb-3 customer-phone-wrapper">
                <label class="form-label">Số điện thoại / Tên khách hàng</label>
                <div class="input-group">
                    <input type="text" id="customerPhone" class="form-control" placeholder="Nhập SĐT hoặc tên để tìm kiếm..."
                           maxlength="50" autocomplete="off">
                    <button class="btn btn-secondary" id="btnLookupCustomer" onclick="lookupCustomer()" title="Tìm kiếm">
                        <i class="fas fa-search" id="lookupIcon"></i>
                        <span class="spinner-border spinner-border-sm d-none" id="lookupSpinner"></span>
                    </button>
                    <button class="btn btn-outline-secondary d-none" id="btnClearCustomer" onclick="clearCustomer()" title="Xóa khách hàng">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <!-- Dropdown gợi ý khách hàng -->
                <div id="customerDropdown" class="customer-dropdown" style="display:none;"></div>
                <div id="phoneMessage" class="mt-1" style="font-size: 0.85em;"></div>
            </div>
            
            <div id="customerInfo" style="display: none;">
                <div class="customer-info">
                    <p class="mb-1"><strong>Tên:</strong> <span id="customerName"></span></p>
                    <p class="mb-1"><strong>Địa chỉ:</strong> <span id="customerAddress"></span></p>
                    <p class="mb-0"><strong>Hạng:</strong> <span id="customerLevel"></span></p>
                </div>
            </div>
            
            <div id="newCustomerForm" style="display: none;">
                <div class="alert alert-warning py-2">
                    <i class="fas fa-user-plus"></i> Không tìm thấy khách hàng &mdash; nhập thông tin để tạo mới
                </div>
                <div class="mb-3">
                    <label class="form-label">Tên khách hàng <span class="text-danger">*</span></label>
                    <input type="text" id="newCustomerName" class="form-control" placeholder="Nhập tên khách hàng">
                </div>
                <div class="mb-3">
                    <label class="form-label">Địa chỉ</label>
                    <input type="text" id="newCustomerAddress" class="form-control" placeholder="Nhập địa chỉ (tuỳ chọn)">
                </div>
            </div>
            
            <!-- Total Section -->
            <div class="total-section">
                <div class="d-flex justify-content-between mb-2">
                    <span>Tạm tính:</span>
                    <strong id="subtotalDisplay">0 ₫</strong>
                </div>

                <!-- Giảm giá -->
                <div class="discount-row mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <label class="mb-0 text-nowrap" style="font-size:0.9rem;">Giảm giá:</label>
                        <div class="input-group input-group-sm flex-grow-1">
                            <input type="number" id="discountValue" class="form-control text-end"
                                   min="0" step="1" placeholder="0"
                                   oninput="recalcTotals()" style="max-width:90px;">
                            <select id="discountType" class="form-select" style="max-width:80px;" onchange="recalcTotals()">
                                <option value="amount">₫</option>
                                <option value="percent">%</option>
                            </select>
                        </div>
                        <span id="discountDisplay" class="text-danger fw-semibold text-nowrap" style="font-size:0.9rem;min-width:60px;text-align:right;"></span>
                    </div>
                </div>

                <hr class="bg-white">
                <div class="d-flex justify-content-between mb-3">
                    <h4>Tổng cộng:</h4>
                    <h4 id="totalDisplay">0 ₫</h4>
                </div>

                
                <div class="mb-3">
                    <label class="form-label" style="color:#fff; font-size:0.95rem; font-weight:500;">Phương thức thanh toán</label>
                    <select id="paymentMethod" class="form-select">
                        <option value="cash">Tiền mặt</option>
                        <option value="card">Thẻ</option>
                        <option value="transfer">Chuyển khoản</option>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label class="form-label" style="color:#fff; font-size:0.95rem; font-weight:500;">Tiền khách đưa</label>
                    <input type="number" id="amountPaid" class="form-control" min="0" step="1000" 
                           placeholder="Nhập số tiền" onkeyup="calculateChange()">
                </div>
                
                <div class="mb-3">
                    <label class="form-label" style="color:#fff; font-size:0.95rem; font-weight:500;">Tiền thừa</label>
                    <input type="text" id="changeAmount" class="form-control" readonly>
                </div>
                
                <button class="btn btn-success btn-lg w-100" onclick="processCheckout()">
                    <i class="fas fa-check-circle"></i> Thanh toán
                </button>
                
                <button class="btn btn-danger btn-lg w-100 mt-2" onclick="clearCart()">
                    <i class="fas fa-trash"></i> Xóa giỏ hàng
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Inject CSRF token để file JS bên ngoài sử dụng (không cần PHP trong JS) -->
<script>
    window.POS_CSRF_TOKEN = '<?= generateCSRFToken() ?>';
</script>

<!-- JS riêng cho trang POS -->
<script src="/modern-gent/assets/js/pos.js"></script>

<!-- Invoice PDF module -->
<script src="/modern-gent/assets/js/invoice.js"></script>

<!-- ===== Invoice Preview Modal ===== -->
<div class="modal fade" id="invoiceModal" tabindex="-1" aria-labelledby="invoiceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content" style="height:92vh;display:flex;flex-direction:column;">
            <!-- Header -->
            <div class="modal-header py-2" style="background:#1e1e1e;">
                <h5 class="modal-title text-white" id="invoiceModalLabel">
                    <i class="fas fa-file-invoice me-2"></i>Xem trước hóa đơn
                </h5>
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-sm btn-success" onclick="printInvoice()">
                        <i class="fas fa-print me-1"></i>In hóa đơn
                    </button>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
            </div>
            <!-- iframe body -->
            <div class="modal-body p-0 flex-grow-1" style="overflow:hidden;">
                <iframe id="invoiceFrame"
                        style="width:100%;height:100%;border:none;"
                        title="Invoice Preview">
                </iframe>
            </div>
            <!-- Footer -->
            <div class="modal-footer py-2" style="background:#f8f9fa;">
                <span class="text-muted small me-auto">
                    <i class="fas fa-info-circle me-1"></i>Kiểm tra hóa đơn trước khi in cho khách.
                </span>
                <button class="btn btn-primary" onclick="printInvoice()">
                    <i class="fas fa-print me-1"></i>In hóa đơn
                </button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Đóng
                </button>
            </div>
        </div>
    </div>
</div>
