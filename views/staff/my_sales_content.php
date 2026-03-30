<?php $currentPage = 'my-sales'; ?>

<h1 class="mb-4">Doanh số của tôi</h1>

<!-- Date Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <input type="hidden" name="route" value="staff-my-sales">
            <div class="col-md-5">
                <label class="form-label">Từ ngày</label>
                <input type="date" name="date_from" class="form-control" value="<?= $dateFrom ?>">
            </div>
            <div class="col-md-5">
                <label class="form-label">Đến ngày</label>
                <input type="date" name="date_to" class="form-control" value="<?= $dateTo ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-filter"></i> Lọc
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h6><i class="fas fa-shopping-cart"></i> Đơn hàng của tôi</h6>
                <h2><?= number_format($stats['total_orders'] ?? 0) ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h6><i class="fas fa-money-bill-wave"></i> Doanh số của tôi</h6>
                <h2><?= formatCurrency($stats['total_revenue'] ?? 0) ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h6><i class="fas fa-receipt"></i> Giá trị TB</h6>
                <h2><?= formatCurrency($stats['avg_order_value'] ?? 0) ?></h2>
            </div>
        </div>
    </div>
</div>

<!-- Chart -->
<div class="card mb-4">
    <div class="card-header">
        <h5><i class="fas fa-chart-line"></i> Doanh số theo ngày</h5>
    </div>
    <div class="card-body">
        <div style="position: relative; height: 350px; width: 100%;">
            <canvas id="salesChart"></canvas>
        </div>
    </div>
</div>

<!-- Orders Table -->
<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-list"></i> Đơn hàng của tôi</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Mã đơn</th>
                        <th>Ngày</th>
                        <th>Khách hàng</th>
                        <th>Tổng tiền</th>
                        <th>Thanh toán</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($orders)): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted">Chưa có đơn hàng nào</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td>
                                    <button class="btn btn-link p-0 text-decoration-none fw-semibold"
                                            onclick="showInvoicePreview(<?= (int)$order['order_id'] ?>)"
                                            title="Xem hóa đơn">
                                        <code><?= htmlspecialchars($order['order_number']) ?></code>
                                        <i class="fas fa-eye ms-1 text-secondary" style="font-size:0.75rem;"></i>
                                    </button>
                                </td>
                                <td><?= formatDateTime($order['order_date']) ?></td>
                                <td><?= htmlspecialchars($order['customer_name'] ?? 'Khách lẻ') ?></td>
                                <td><strong class="text-success"><?= formatCurrency($order['total_amount']) ?></strong></td>
                                <td><span class="badge bg-info"><?= ucfirst($order['payment_method']) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    const ctx = document.getElementById('salesChart').getContext('2d');
    const salesChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= json_encode(array_column($dailySales, 'display_date')) ?>,
            datasets: [{
                label: 'Doanh số (VND)',
                data: <?= json_encode(array_column($dailySales, 'revenue')) ?>,
                backgroundColor: 'rgba(54, 162, 235, 0.8)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1,
                borderRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        maxTicksLimit: 7,
                        callback: function(value) {
                            if (value >= 1000000) {
                                return (value / 1000000).toLocaleString('vi-VN') + ' Tr';
                            } else if (value >= 1000) {
                                return (value / 1000).toLocaleString('vi-VN') + ' K';
                            }
                            return new Intl.NumberFormat('vi-VN').format(value) + ' ₫';
                        }
                    }
                }
            }
        }
    });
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
