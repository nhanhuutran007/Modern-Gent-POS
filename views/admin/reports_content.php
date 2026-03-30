<?php $currentPage = 'reports'; ?>

<h1 class="mb-4">Báo cáo & Thống kê</h1>

<!-- Date Filter -->
<div class="card mb-4" style="overflow: visible; position: relative; z-index: 100;">
    <div class="card-body" style="overflow: visible;">
        <form method="GET" class="row g-3">
            <input type="hidden" name="route" value="admin-reports">
            <!-- Hàng 1: Khoảng thời gian -->
            <div class="col-md-6">
                <label class="form-label">Từ ngày</label>
                <input type="date" name="date_from" class="form-control" value="<?= $dateFrom ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Đến ngày</label>
                <input type="date" name="date_to" class="form-control" value="<?= $dateTo ?>">
            </div>
            <!-- Hàng 2: Nút hành động -->
            <div class="col-6">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-filter"></i> Lọc
                </button>
            </div>
            <div class="col-6">
                <div class="dropdown w-100">
                    <button class="btn btn-success w-100 dropdown-toggle" type="button"
                            id="exportDropdown" data-bs-toggle="dropdown"
                            aria-expanded="false">
                        <i class="fas fa-file-export"></i> Xuất báo cáo
                    </button>
                    <ul class="dropdown-menu w-100 dropdown-menu-end shadow"
                        aria-labelledby="exportDropdown"
                        style="z-index: 9999;">
                        <li>
                            <a class="dropdown-item" href="#" id="exportPdfBtn" target="_blank">
                                <i class="fas fa-file-pdf text-danger me-2"></i>Xuất PDF
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="#" id="exportExcelBtn">
                                <i class="fas fa-file-excel text-success me-2"></i>Xuất Excel (.xls)
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h6><i class="fas fa-shopping-cart"></i> Tổng đơn hàng</h6>
                <h2><?= number_format($stats['total_orders'] ?? 0) ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h6><i class="fas fa-money-bill-wave"></i> Doanh thu</h6>
                <h2><?= formatCurrency($stats['total_revenue'] ?? 0) ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h6><i class="fas fa-chart-line"></i> Lợi nhuận</h6>
                <h2><?= formatCurrency($profit ?? 0) ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h6><i class="fas fa-receipt"></i> Giá trị TB</h6>
                <h2><?= formatCurrency($stats['avg_order_value'] ?? 0) ?></h2>
            </div>
        </div>
    </div>
</div>

<!-- Charts -->
<div class="row mb-4">
    <div class="col-md-8">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Doanh thu theo ngày</h5>
                <small class="text-muted"><?= $dateFrom ?> → <?= $dateTo ?></small>
            </div>
            <div class="card-body">
                <?php if (empty($dailySales)): ?>
                    <div class="empty-state-placeholder">
                        <i class="fas fa-chart-line fa-3x"></i>
                        <p>Không có dữ liệu doanh thu trong khoảng thời gian này.</p>
                    </div>
                <?php else: ?>
                    <div class="report-chart-wrapper">
                        <canvas id="revenueChart"></canvas>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-trophy me-2"></i>Top 5 sản phẩm bán chạy</h5>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <?php if (empty($topProducts)): ?>
                    <div class="empty-state-placeholder">
                        <i class="fas fa-box-open fa-3x"></i>
                        <p>Không có dữ liệu sản phẩm.</p>
                    </div>
                <?php else: ?>
                    <div class="report-donut-wrapper">
                        <canvas id="topProductsChart"></canvas>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Orders Table -->
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="mb-0"><i class="fas fa-list me-2"></i>Danh sách đơn hàng</h5>
        <small class="text-muted"><?= count($orders) ?> đơn</small>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Mã đơn</th>
                        <th>Ngày</th>
                        <th>Khách hàng</th>
                        <th>Nhân viên</th>
                        <th>Tổng tiền</th>
                        <th>Thanh toán</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($orders)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Không có đơn hàng nào</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td>
                                    <button class="btn btn-link p-0 text-decoration-none order-number-btn"
                                            onclick="showInvoicePreview(<?= (int)$order['order_id'] ?>)"
                                            title="Xem hóa đơn">
                                        <?= htmlspecialchars($order['order_number']) ?>
                                        <i class="fas fa-eye ms-1 text-secondary" style="font-size:0.75rem;"></i>
                                    </button>
                                </td>
                                <td><?= formatDateTime($order['order_date']) ?></td>
                                <td><?= htmlspecialchars($order['customer_name'] ?? 'Khách lẻ') ?></td>
                                <td><?= htmlspecialchars($order['staff_name']) ?></td>
                                <td><strong class="text-success"><?= formatCurrency($order['total_amount']) ?></strong></td>
                                <td>
                                    <?php
                                        $pmBadge = ['cash' => 'secondary', 'card' => 'primary', 'transfer' => 'info'];
                                        $pmLabel = ['cash' => 'Tiền mặt', 'card' => 'Thẻ', 'transfer' => 'CK'];
                                        $pm = $order['payment_method'];
                                    ?>
                                    <span class="badge bg-<?= $pmBadge[$pm] ?? 'secondary' ?>">
                                        <?= $pmLabel[$pm] ?? ucfirst($pm) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Truyền dữ liệu PHP sang JS (không chứa logic) -->
<script>
window.REPORTS_DATA = {
    dailySales:  <?= json_encode(array_values($dailySales)) ?>,
    topProducts: <?= json_encode(array_values($topProducts)) ?>
};

// ── Export buttons: lấy date từ filter form ──────────────────────
(function () {
    function buildExportUrl(format) {
        const df = document.querySelector('input[name="date_from"]')?.value || '';
        const dt = document.querySelector('input[name="date_to"]')?.value   || '';
        return `/modern-gent/index.php?route=export-report&format=${format}&date_from=${df}&date_to=${dt}`;
    }

    document.getElementById('exportPdfBtn')?.addEventListener('click', function (e) {
        e.preventDefault();
        window.open(buildExportUrl('pdf'), '_blank', 'noopener');
    });

    document.getElementById('exportExcelBtn')?.addEventListener('click', function (e) {
        e.preventDefault();
        window.location.href = buildExportUrl('excel');
    });
})();

</script>



<!-- Invoice PDF module -->
<script src="/modern-gent/assets/js/invoice.js"></script>

<!-- Invoice Preview Modal -->
<div class="modal fade" id="invoiceModal" tabindex="-1" aria-labelledby="invoiceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content" style="height:92vh;display:flex;flex-direction:column;">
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
            <div class="modal-body p-0 flex-grow-1" style="overflow:hidden;">
                <iframe id="invoiceFrame" style="width:100%;height:100%;border:none;" title="Invoice Preview"></iframe>
            </div>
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
