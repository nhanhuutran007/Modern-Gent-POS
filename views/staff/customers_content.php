<?php 
$currentPage = 'customers';
$isAdmin = $_SESSION['role'] === 'admin';
$canEdit = in_array($_SESSION['role'], ['admin', 'staff']); // edit allowed for both

if (!function_exists('buildTierPopover')) {
    function buildTierPopover($currentLevel) {
        $tiers = [
            'bronze'   => ['icon' => '&#x1F949;', 'label' => 'Bronze',   'color' => '#6c757d', 'bg' => '#f8f9fa', 'min' => '< 5.000.000₫'],
            'silver'   => ['icon' => '&#x1F948;', 'label' => 'Silver',   'color' => '#0dcaf0', 'bg' => '#e7f9fd', 'min' => '≥ 5.000.000₫'],
            'gold'     => ['icon' => '&#x1F947;', 'label' => 'Gold',     'color' => '#ffc107', 'bg' => '#fff9e6', 'min' => '≥ 20.000.000₫'],
            'platinum' => ['icon' => '&#x1F48E;', 'label' => 'Platinum', 'color' => '#343a40', 'bg' => '#e9ecef', 'min' => '≥ 50.000.000₫'],
        ];
        $html = '<div style="min-width:230px;padding:4px 0;font-size:0.83rem;">';
        $html .= '<div style="font-weight:600;margin-bottom:8px;color:#475569;">&#x1F3C5; Tiêu chí xếp hạng</div>';
        foreach ($tiers as $key => $t) {
            $isActive = ($key === $currentLevel);
            $style = $isActive
                ? 'background:' . $t['bg'] . ';border:1.5px solid ' . $t['color'] . ';border-radius:6px;padding:5px 8px;margin-bottom:5px;display:flex;align-items:center;gap:8px;'
                : 'padding:5px 8px;margin-bottom:5px;border-radius:6px;display:flex;align-items:center;gap:8px;opacity:0.65;';
            $check = $isActive ? '<span style="margin-left:auto;color:' . $t['color'] . ';">&#x2714;</span>' : '';
            $html .= '<div style="' . $style . '">';
            $html .= '<span>' . $t['icon'] . '</span>';
            $html .= '<span style="font-weight:' . ($isActive ? '700' : '500') . ';color:' . $t['color'] . ';">' . $t['label'] . '</span>';
            $html .= '<span style="margin-left:auto;color:#64748b;font-size:0.78rem;">' . $t['min'] . '</span>';
            $html .= $check;
            $html .= '</div>';
        }
        $html .= '</div>';
        return $html;
    }
}
?>

<h1 class="mb-4">Quản lý khách hàng</h1>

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

<?php if ($selectedCustomer): ?>
    <!-- Customer Detail View -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                <i class="fas fa-user"></i> Chi tiết khách hàng
                <a href="/modern-gent/index.php?route=staff-customers" class="btn btn-sm btn-light float-end">
                    <i class="fas fa-arrow-left"></i> Quay lại
                </a>
            </h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Họ tên:</strong> <?= htmlspecialchars($selectedCustomer['fullname']) ?></p>
                    <p><strong>Số điện thoại:</strong> <?= htmlspecialchars($selectedCustomer['phone']) ?></p>
                    <p><strong>Địa chỉ:</strong> <?= htmlspecialchars($selectedCustomer['address'] ?? 'N/A') ?></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Tổng chi tiêu:</strong> <span class="text-success"><?= formatCurrency($selectedCustomer['total_spent']) ?></span></p>
                    <p><strong>Hạng thành viên:</strong>
                        <?php
                        $badges = [
                            'bronze'   => 'secondary',
                            'silver'   => 'info',
                            'gold'     => 'warning',
                            'platinum' => 'dark'
                        ];
                        $level = $selectedCustomer['membership_level'] ?? 'bronze';
                        $badgeClass = $badges[$level] ?? 'secondary';
                        $popoverHtml = buildTierPopover($level);
                        ?>
                        <span class="badge bg-<?= $badgeClass ?> member-tier-badge"
                              tabindex="0"
                              data-bs-toggle="popover"
                              data-bs-trigger="hover focus"
                              data-bs-placement="right"
                              data-bs-html="true"
                              data-bs-content="<?= htmlspecialchars($popoverHtml) ?>">
                            <?= strtoupper($level) ?>
                        </span>
                    </p>
                    <p><strong>Ngày tạo:</strong> <?= formatDateTime($selectedCustomer['created_at']) ?></p>
                </div>
            </div>
            
            <?php if ($canEdit): ?>
                <button class="btn btn-warning btn-sm" onclick='editCustomer(<?= json_encode($selectedCustomer) ?>)'>
                    <i class="fas fa-edit"></i> Sửa thông tin
                </button>
            <?php endif; ?>
            <?php if ($isAdmin): ?>
                <button class="btn btn-danger btn-sm ms-2" onclick="confirmDeleteCustomer(<?= $selectedCustomer['customer_id'] ?>, '<?= htmlspecialchars(addslashes($selectedCustomer['fullname'])) ?>')">
                    <i class="fas fa-trash"></i> Xóa khách hàng
                </button>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Purchase History -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-history"></i> Lịch sử mua hàng</h5>
        </div>
        <div class="card-body">
            <?php if (empty($customerOrders)): ?>
                <p class="text-muted text-center">
                    <i class="fas fa-inbox"></i> Chưa có đơn hàng nào
                </p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Mã đơn</th>
                                <th>Ngày mua</th>
                                <th>Nhân viên</th>
                                <th>Tổng tiền</th>
                                <th>Thanh toán</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($customerOrders as $order): ?>
                                <tr>
                                    <td><code><?= htmlspecialchars($order['order_number']) ?></code></td>
                                    <td><?= formatDateTime($order['order_date']) ?></td>
                                    <td><?= htmlspecialchars($order['staff_name']) ?></td>
                                    <td><strong class="text-success"><?= formatCurrency($order['total_amount']) ?></strong></td>
                                    <td><span class="badge bg-info"><?= ucfirst($order['payment_method']) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
<?php else: ?>
    <!-- Customer List -->
    <div class="card">
        <div class="card-body">
            <div class="mb-3">
                <input type="text" id="searchCustomer" class="form-control" placeholder="Tìm kiếm theo tên hoặc số điện thoại...">
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover" id="customerTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Số điện thoại</th>
                            <th>Họ tên</th>
                            <th>Địa chỉ</th>
                            <th>Tổng chi tiêu</th>
                            <th>Hạng</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($customers)): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    <i class="fas fa-inbox"></i> Chưa có khách hàng nào
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($customers as $customer): ?>
                                <tr>
                                    <td><?= $customer['customer_id'] ?></td>
                                    <td><strong><?= htmlspecialchars($customer['phone']) ?></strong></td>
                                    <td><?= htmlspecialchars($customer['fullname']) ?></td>
                                    <td><?= htmlspecialchars($customer['address'] ?? 'N/A') ?></td>
                                    <td><?= formatCurrency($customer['total_spent']) ?></td>
                                    <td>
                                        <?php
                                        $badges2 = [
                                            'bronze'   => 'secondary',
                                            'silver'   => 'info',
                                            'gold'     => 'warning',
                                            'platinum' => 'dark'
                                        ];
                                        $lvl = $customer['membership_level'] ?? 'bronze';
                                        $badgeClass2 = $badges2[$lvl] ?? 'secondary';
                                        $popoverHtml2 = buildTierPopover($lvl);
                                        ?>
                                        <span class="badge bg-<?= $badgeClass2 ?> member-tier-badge"
                                              tabindex="0"
                                              data-bs-toggle="popover"
                                              data-bs-trigger="hover focus"
                                              data-bs-placement="right"
                                              data-bs-html="true"
                                              data-bs-content="<?= htmlspecialchars($popoverHtml2) ?>">
                                            <?= strtoupper($lvl) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="/modern-gent/index.php?route=staff-customers&view=<?= $customer['customer_id'] ?>" class="btn btn-sm btn-info" title="Xem chi tiết">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <?php if ($canEdit): ?>
                                        <button class="btn btn-sm btn-warning ms-1"
                                                onclick='editCustomerFromList(<?= json_encode($customer) ?>)' title="Sửa nhanh">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <?php endif; ?>
                                        <?php if ($isAdmin): ?>
                                        <button class="btn btn-sm btn-danger ms-1"
                                                onclick="confirmDeleteCustomer(<?= $customer['customer_id'] ?>, '<?= htmlspecialchars(addslashes($customer['fullname'])) ?>')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php if ($isAdmin): ?>
<!-- Delete Customer Modal -->
<div class="modal fade" id="deleteCustomerModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-danger">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-exclamation-triangle"></i> Xác nhận xóa</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Bạn có chắc chắn muốn xóa khách hàng <strong id="deleteCustomerName"></strong>?</p>
                <p class="text-danger mb-0"><i class="fas fa-info-circle"></i> Lưu ý: không thể xóa khách hàng đã có đơn hàng.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <form method="POST" id="deleteCustomerForm">
                    <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="customer_id" id="delete_customer_id">
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Xóa
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php if ($canEdit): ?>
<!-- Edit Customer Modal (available to admin & staff) -->
<div class="modal fade" id="editCustomerModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="customer_id" id="edit_customer_id">
                
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-edit"></i> Sửa thông tin khách hàng</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Họ tên <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="fullname" id="edit_fullname" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Số điện thoại <span class="text-danger">*</span></label>
                        <input type="tel" class="form-control" name="phone" id="edit_phone"
                               placeholder="VD: 0901234567" required>
                        <div class="form-text">10–11 chữ số, bắt đầu bằng 0 hoặc +84.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Địa chỉ</label>
                        <textarea class="form-control" name="address" id="edit_address" rows="3"></textarea>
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
<?php endif; ?>

<!-- Truyền cấu hình phân quyền sang JS -->
<script>
window.CUSTOMERS_CONFIG = {
    canEdit: <?= json_encode($canEdit) ?>,
    isAdmin: <?= json_encode($isAdmin) ?>
};
</script>


