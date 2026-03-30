<?php $currentPage = 'users'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Quản lý người dùng</h1>
    <a href="/modern-gent/index.php?route=register" class="btn btn-primary">
        <i class="fas fa-user-plus"></i> Thêm người dùng
    </a>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="fas fa-exclamation-circle"></i> <?= $error ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (!empty($success)): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle"></i> <?= $success ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tên đăng nhập</th>
                        <th>Họ tên</th>
                        <th>Email</th>
                        <th>Vai trò</th>
                        <th>Trạng thái</th>
                        <th>Kích hoạt</th>
                        <th>Ngày tạo</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted">
                                <i class="fas fa-inbox"></i> Chưa có người dùng nào
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?= $user['user_id'] ?></td>
                                <td><strong><?= htmlspecialchars($user['username']) ?></strong></td>
                                <td><?= htmlspecialchars($user['fullname']) ?></td>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                                <td>
                                    <?php if ($user['role'] === 'admin'): ?>
                                        <span class="badge bg-danger">Admin</span>
                                    <?php else: ?>
                                        <span class="badge bg-info">Staff</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                    $statusColors = [
                                        'active' => 'success',
                                        'inactive' => 'secondary',
                                        'locked' => 'danger'
                                    ];
                                    $statusLabels = [
                                        'active' => 'Hoạt động',
                                        'inactive' => 'Không hoạt động',
                                        'locked' => 'Khóa'
                                    ];
                                    $color = $statusColors[$user['status']] ?? 'secondary';
                                    $label = $statusLabels[$user['status']] ?? $user['status'];
                                    ?>
                                    <span class="badge bg-<?= $color ?>"><?= $label ?></span>
                                </td>
                                <td>
                                    <?php if ($user['is_active']): ?>
                                        <span class="badge bg-success"><i class="fas fa-check"></i> Đã kích hoạt</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning"><i class="fas fa-clock"></i> Chưa kích hoạt</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= formatDateTime($user['created_at']) ?></td>
                                <td>
                                    <?php if ($user['user_id'] != $_SESSION['user_id']): ?>
                                        <button class="btn btn-sm btn-warning" onclick="editUser(<?= htmlspecialchars(json_encode($user)) ?>)">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-info" onclick="resetPassword(<?= $user['user_id'] ?>, '<?= htmlspecialchars($user['username']) ?>')">
                                            <i class="fas fa-key"></i>
                                        </button>
                                        <?php if (!$user['is_active']): ?>
                                        <button class="btn btn-sm btn-success" onclick="resendActivation(<?= $user['user_id'] ?>, '<?= htmlspecialchars($user['fullname']) ?>')" title="Gửi lại email kích hoạt">
                                            <i class="fas fa-envelope"></i>
                                        </button>
                                        <?php endif; ?>
                                        <button class="btn btn-sm btn-danger" onclick="deleteUser(<?= $user['user_id'] ?>, '<?= htmlspecialchars($user['username']) ?>')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Tài khoản của bạn</span>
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

<!-- ===================================================== -->
<!--  STAFF REVENUE SECTION                                 -->
<!-- ===================================================== -->
<div class="card mt-4" id="revenueSection">
    <div class="card-body">

        <!-- Header + Controls -->
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
            <h5 class="mb-0 fw-semibold" style="color:#3B4758;">
                <i class="fas fa-chart-bar me-2" style="color:#FF7A00;"></i>Doanh Thu Nhân Viên
            </h5>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <!-- Mode toggle -->
                <div class="btn-group" id="revenueModeGroup" role="group">
                    <button type="button" class="btn btn-sm btn-primary active" id="btnDaily" onclick="setRevenueMode('daily')">
                        <i class="fas fa-calendar-day me-1"></i>Theo ngày
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="btnMonthly" onclick="setRevenueMode('monthly')">
                        <i class="fas fa-calendar-alt me-1"></i>Theo tháng
                    </button>
                </div>
                <!-- Date picker -->
                <input type="date"  id="revenueDatePicker"  class="form-control form-control-sm" style="width:160px;"
                       value="<?= date('Y-m-d') ?>" onchange="loadRevenue()">
                <input type="month" id="revenueMonthPicker" class="form-control form-control-sm d-none" style="width:160px;"
                       value="<?= date('Y-m') ?>" onchange="loadRevenue()">
                <!-- Reload button -->
                <button class="btn btn-sm btn-outline-secondary" onclick="loadRevenue()" title="Làm mới">
                    <i class="fas fa-sync-alt" id="revenueSpinner"></i>
                </button>
            </div>
        </div>

        <!-- Revenue table -->
        <div id="revenueTableWrapper">
            <?php
            // Initial render (server-side, today/daily)
            $maxRev = 0;
            foreach ($staffRevenue as $row) {
                if ($row['total_revenue'] > $maxRev) $maxRev = $row['total_revenue'];
            }
            ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0" id="revenueTable">
                    <thead class="table-light">
                        <tr>
                            <th style="width:32px;">#</th>
                            <th>Nhân viên</th>
                            <th class="text-center" style="width:90px;">Số đơn</th>
                            <th style="width:200px;">Doanh thu</th>
                            <th>Tiến độ</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($staffRevenue)): ?>
                        <tr><td colspan="5" class="text-center text-muted py-3">
                            <i class="fas fa-inbox me-1"></i>Chưa có dữ liệu doanh thu
                        </td></tr>
                    <?php else: ?>
                        <?php foreach ($staffRevenue as $i => $row):
                            $pct = $maxRev > 0 ? round($row['total_revenue'] / $maxRev * 100) : 0;
                            $revenueFormatted = number_format($row['total_revenue'], 0, ',', '.');
                            $barColor = $i === 0 ? '#FF7A00' : ($pct >= 60 ? '#3B82F6' : '#94A3B8');
                        ?>
                        <tr>
                            <td class="text-muted" style="font-size:13px;"><?= $i + 1 ?></td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width:32px;height:32px;border-radius:50%;background:#E5F3FF;display:flex;align-items:center;justify-content:center;">
                                        <i class="fas fa-user" style="color:#3B82F6;font-size:13px;"></i>
                                    </div>
                                    <div>
                                        <div class="fw-semibold" style="font-size:14px;color:#3B4758;"><?= htmlspecialchars($row['fullname']) ?></div>
                                        <div class="text-muted" style="font-size:12px;">@<?= htmlspecialchars($row['username']) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border"><?= $row['order_count'] ?> đơn</span>
                            </td>
                            <td>
                                <span class="fw-semibold" style="color:<?= $barColor ?>;font-size:14px;">
                                    <?= $revenueFormatted ?> ₫
                                </span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress flex-grow-1" style="height:8px;border-radius:99px;">
                                        <div class="progress-bar" role="progressbar"
                                             style="width:<?= $pct ?>%;background:<?= $barColor ?>;border-radius:99px;transition:width .5s ease;">
                                        </div>
                                    </div>
                                    <span style="font-size:12px;color:#94A3B8;min-width:34px;"><?= $pct ?>%</span>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div><!-- /revenueTableWrapper -->

    </div>
</div><!-- /revenueSection -->

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="user_id" id="edit_user_id">
                
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-edit"></i> Sửa thông tin người dùng</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Họ tên <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="fullname" id="edit_fullname" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" name="email" id="edit_email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Vai trò <span class="text-danger">*</span></label>
                        <select class="form-select" name="role" id="edit_role" required>
                            <option value="staff">Staff</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Trạng thái <span class="text-danger">*</span></label>
                        <select class="form-select" name="status" id="edit_status" required>
                            <option value="active">Hoạt động</option>
                            <option value="inactive">Không hoạt động</option>
                            <option value="locked">Khóa</option>
                        </select>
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

<!-- Delete User Form -->
<form method="POST" id="deleteUserForm" style="display: none;">
    <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
    <input type="hidden" name="action" value="delete">
    <input type="hidden" name="user_id" id="delete_user_id">
</form>

<!-- Reset Password Form -->
<form method="POST" id="resetPasswordForm" style="display: none;">
    <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
    <input type="hidden" name="action" value="reset_password">
    <input type="hidden" name="user_id" id="reset_user_id">
</form>

<!-- Resend Activation Form -->
<form method="POST" id="resendActivationForm" style="display: none;">
    <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
    <input type="hidden" name="action" value="resend_activation">
    <input type="hidden" name="user_id" id="resend_activation_user_id">
</form>

<script>
    /* =====================================================
       USER MANAGEMENT FUNCTIONS
    ===================================================== */
    function editUser(user) {
        document.getElementById('edit_user_id').value = user.user_id;
        document.getElementById('edit_fullname').value = user.fullname;
        document.getElementById('edit_email').value = user.email;
        document.getElementById('edit_role').value = user.role;
        document.getElementById('edit_status').value = user.status;
        new bootstrap.Modal(document.getElementById('editUserModal')).show();
    }
    
    function deleteUser(userId, username) {
        if (confirm(`Bạn có chắc chắn muốn xóa người dùng "${username}"?\n\nCảnh báo: Hành động này không thể hoàn tác!`)) {
            document.getElementById('delete_user_id').value = userId;
            document.getElementById('deleteUserForm').submit();
        }
    }
    
    function resetPassword(userId, username) {
        if (confirm(`Bạn có chắc chắn muốn reset mật khẩu cho người dùng "${username}"?\n\nMật khẩu mới sẽ được tạo tự động.`)) {
            document.getElementById('reset_user_id').value = userId;
            document.getElementById('resetPasswordForm').submit();
        }
    }

    function resendActivation(userId, fullname) {
        if (confirm(`Gửi lại email kích hoạt cho "${fullname}"?\n\n⚠️ Link chỉ có hiệu lực 60 giây — hãy thông báo nhân viên mở Gmail sẵn và nhấn ngay!`)) {
            document.getElementById('resend_activation_user_id').value = userId;
            document.getElementById('resendActivationForm').submit();
        }
    }

    /* =====================================================
       REVENUE SECTION
    ===================================================== */
    let _revenueMode = 'daily';

    function setRevenueMode(mode) {
        _revenueMode = mode;
        const datePicker  = document.getElementById('revenueDatePicker');
        const monthPicker = document.getElementById('revenueMonthPicker');
        const btnDaily    = document.getElementById('btnDaily');
        const btnMonthly  = document.getElementById('btnMonthly');

        if (mode === 'daily') {
            datePicker.classList.remove('d-none');
            monthPicker.classList.add('d-none');
            btnDaily.classList.add('btn-primary', 'active');
            btnDaily.classList.remove('btn-outline-primary');
            btnMonthly.classList.remove('btn-primary', 'active');
            btnMonthly.classList.add('btn-outline-primary');
        } else {
            datePicker.classList.add('d-none');
            monthPicker.classList.remove('d-none');
            btnMonthly.classList.add('btn-primary', 'active');
            btnMonthly.classList.remove('btn-outline-primary');
            btnDaily.classList.remove('btn-primary', 'active');
            btnDaily.classList.add('btn-outline-primary');
        }
        loadRevenue();
    }

    function loadRevenue() {
        const spinner = document.getElementById('revenueSpinner');
        spinner.classList.add('fa-spin');

        const picker = _revenueMode === 'daily'
            ? document.getElementById('revenueDatePicker').value
            : document.getElementById('revenueMonthPicker').value;

        const url = `/modern-gent/index.php?route=admin-users&action=get_revenue&mode=${_revenueMode}&date=${encodeURIComponent(picker)}`;

        fetch(url)
            .then(r => r.json())
            .then(res => {
                if (res.success) renderRevenueTable(res.data);
            })
            .catch(() => {})
            .finally(() => spinner.classList.remove('fa-spin'));
    }

    function formatVND(num) {
        return Number(num).toLocaleString('vi-VN') + ' ₫';
    }

    function renderRevenueTable(rows) {
        const wrapper = document.getElementById('revenueTableWrapper');
        const barColors = ['#FF7A00', '#3B82F6', '#94A3B8'];

        const maxRev = rows.reduce((m, r) => Math.max(m, parseFloat(r.total_revenue)), 0);

        let tbody = '';
        if (!rows.length) {
            tbody = `<tr><td colspan="5" class="text-center text-muted py-3"><i class="fas fa-inbox me-1"></i>Chưa có dữ liệu doanh thu</td></tr>`;
        } else {
            rows.forEach((row, i) => {
                const pct   = maxRev > 0 ? Math.round(row.total_revenue / maxRev * 100) : 0;
                const color = i === 0 ? barColors[0] : (pct >= 60 ? barColors[1] : barColors[2]);
                tbody += `
                <tr>
                    <td class="text-muted" style="font-size:13px;">${i + 1}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:32px;height:32px;border-radius:50%;background:#E5F3FF;display:flex;align-items:center;justify-content:center;">
                                <i class="fas fa-user" style="color:#3B82F6;font-size:13px;"></i>
                            </div>
                            <div>
                                <div class="fw-semibold" style="font-size:14px;color:#3B4758;">${row.fullname}</div>
                                <div class="text-muted" style="font-size:12px;">@${row.username}</div>
                            </div>
                        </div>
                    </td>
                    <td class="text-center">
                        <span class="badge bg-light text-dark border">${row.order_count} đơn</span>
                    </td>
                    <td>
                        <span class="fw-semibold" style="color:${color};font-size:14px;">${formatVND(row.total_revenue)}</span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="progress flex-grow-1" style="height:8px;border-radius:99px;">
                                <div class="progress-bar" role="progressbar"
                                     style="width:${pct}%;background:${color};border-radius:99px;transition:width .5s ease;">
                                </div>
                            </div>
                            <span style="font-size:12px;color:#94A3B8;min-width:34px;">${pct}%</span>
                        </div>
                    </td>
                </tr>`;
            });
        }

        wrapper.innerHTML = `
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:32px;">#</th>
                        <th>Nhân viên</th>
                        <th class="text-center" style="width:90px;">Số đơn</th>
                        <th style="width:200px;">Doanh thu</th>
                        <th>Tiến độ</th>
                    </tr>
                </thead>
                <tbody>${tbody}</tbody>
            </table>
        </div>`;
    }
</script>
