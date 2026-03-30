<?php
/**
 * Audit Trail — Full activity log view
 * Variables injected by ActivityLogController:
 *   $logs, $modules, $logUsers, $filters, $page, $totalPages, $totalLogs, $perPage
 */

// ── helper maps ───────────────────────────────────────────────────────────
$actionLabels = [
    'login'               => 'Đăng nhập',
    'logout'              => 'Đăng xuất',
    'create_product'      => 'Thêm sản phẩm',
    'update_product'      => 'Cập nhật sản phẩm',
    'deactivate_product'  => 'Ngừng KD sản phẩm',
    'activate_product'    => 'Kích hoạt sản phẩm',
    'create_category'     => 'Thêm danh mục',
    'update_category'     => 'Cập nhật danh mục',
    'delete_category'     => 'Xoá danh mục',
    'create_order'        => 'Tạo đơn hàng',
    'update_user'         => 'Cập nhật người dùng',
    'delete_user'         => 'Xoá người dùng',
    'toggle_user_status'  => 'Đổi trạng thái tài khoản',
    'reset_password'      => 'Đặt lại mật khẩu',
    'update_profile'      => 'Cập nhật hồ sơ',
    'change_password'     => 'Đổi mật khẩu',
];

$moduleColors = [
    'auth'     => ['bg' => '#EFF6FF', 'color' => '#1D4ED8', 'icon' => 'fas fa-key'],
    'product'  => ['bg' => '#F0FDF4', 'color' => '#15803D', 'icon' => 'fas fa-box'],
    'category' => ['bg' => '#FFF7ED', 'color' => '#C2410C', 'icon' => 'fas fa-tags'],
    'order'    => ['bg' => '#F5F3FF', 'color' => '#6D28D9', 'icon' => 'fas fa-receipt'],
    'user'     => ['bg' => '#FFF1F2', 'color' => '#BE123C', 'icon' => 'fas fa-user'],
    'profile'  => ['bg' => '#ECFEFF', 'color' => '#0E7490', 'icon' => 'fas fa-id-badge'],
];

$moduleLabels = [
    'auth'     => 'Xác thực',
    'product'  => 'Sản phẩm',
    'category' => 'Danh mục',
    'order'    => 'Đơn hàng',
    'user'     => 'Người dùng',
    'profile'  => 'Hồ sơ',
];

// build query string without page for filter form
$baseQuery = http_build_query(array_filter([
    'route'     => 'admin-activity-log',
    'date_from' => $filters['date_from'] ?? '',
    'date_to'   => $filters['date_to'] ?? '',
    'module'    => $filters['module'] ?? '',
    'user_id'   => $filters['user_id'] ?? '',
    'search'    => $filters['search'] ?? '',
]));

function pagUrl($baseQuery, $p) {
    return '/modern-gent/index.php?' . $baseQuery . '&page=' . $p;
}
?>
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="mb-1 fw-bold" style="color:#3B4758;">
            Nhật ký hoạt động
        </h4>
        <p class="text-muted mb-0" style="font-size:14px;">
            Theo dõi các hành động quan trọng trong hệ thống
        </p>
    </div>
    <span class="badge rounded-pill" style="background:#F0FDF4;color:#15803D;font-size:13px;padding:8px 16px;">
        Tổng: <?= number_format($totalLogs) ?> bản ghi
    </span>
</div>

<!-- ── Filter Bar ────────────────────────────────────────────────────────── -->
<div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
    <div class="card-body p-3">
        <form method="GET" action="/modern-gent/index.php" class="row g-2 align-items-end">
            <input type="hidden" name="route" value="admin-activity-log">

            <div class="col-12 col-md-2">
                <label class="form-label mb-1" style="font-size:12px;color:#586A84;font-weight:600;">TỪ NGÀY</label>
                <input type="date" name="date_from" class="form-control form-control-sm"
                    value="<?= htmlspecialchars($filters['date_from'] ?? '') ?>">
            </div>

            <div class="col-12 col-md-2">
                <label class="form-label mb-1" style="font-size:12px;color:#586A84;font-weight:600;">ĐẾN NGÀY</label>
                <input type="date" name="date_to" class="form-control form-control-sm"
                    value="<?= htmlspecialchars($filters['date_to'] ?? '') ?>">
            </div>

            <div class="col-12 col-md-2">
                <label class="form-label mb-1" style="font-size:12px;color:#586A84;font-weight:600;">MODULE</label>
                <select name="module" class="form-select form-select-sm">
                    <option value="">Tất cả</option>
                    <?php foreach ($modules as $m): ?>
                        <option value="<?= htmlspecialchars($m) ?>"
                            <?= (($filters['module'] ?? '') === $m) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($moduleLabels[$m] ?? ucfirst($m)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-12 col-md-2">
                <label class="form-label mb-1" style="font-size:12px;color:#586A84;font-weight:600;">NGƯỜI DÙNG</label>
                <select name="user_id" class="form-select form-select-sm">
                    <option value="">Tất cả</option>
                    <?php foreach ($logUsers as $u): ?>
                        <option value="<?= $u['user_id'] ?>"
                            <?= (($filters['user_id'] ?? '') == $u['user_id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($u['fullname']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label mb-1" style="font-size:12px;color:#586A84;font-weight:600;">TÌM KIẾM</label>
                <input type="text" name="search" class="form-control form-control-sm"
                    placeholder="Tìm theo mô tả, hành động..."
                    value="<?= htmlspecialchars($filters['search'] ?? '') ?>">
            </div>

            <div class="col-12 col-md-1 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-primary flex-fill">
                    <i class="fas fa-search"></i>
                </button>
                <a href="/modern-gent/index.php?route=admin-activity-log" class="btn btn-sm btn-outline-secondary flex-fill">
                    <i class="fas fa-times"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<!-- ── Table ─────────────────────────────────────────────────────────────── -->
<div class="card border-0 shadow-sm" style="border-radius:12px; overflow:hidden;">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle" id="activityLogTable">
            <thead style="background:#F8FAFC;">
                <tr>
                    <th style="padding:14px 16px;font-size:12px;color:#586A84;font-weight:600;border:none;">THỜI GIAN</th>
                    <th style="padding:14px 16px;font-size:12px;color:#586A84;font-weight:600;border:none;">NGƯỜI DÙNG</th>
                    <th style="padding:14px 16px;font-size:12px;color:#586A84;font-weight:600;border:none;">MODULE</th>
                    <th style="padding:14px 16px;font-size:12px;color:#586A84;font-weight:600;border:none;">HÀNH ĐỘNG</th>
                    <th style="padding:14px 16px;font-size:12px;color:#586A84;font-weight:600;border:none;">MÔ TẢ</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($logs)): ?>
                <tr>
                    <td colspan="5" class="text-center py-5 text-muted">
                        <i class="fas fa-inbox fa-2x mb-3 d-block" style="opacity:.3;"></i>
                        Không có dữ liệu
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($logs as $log):
                    $mod = $log['module'] ?? '';
                    $mc  = $moduleColors[$mod] ?? ['bg'=>'#F8FAFC','color'=>'#586A84','icon'=>'fas fa-circle'];
                    $actionLabel = $actionLabels[$log['action']] ?? ucfirst(str_replace('_',' ',$log['action']));
                ?>
                <tr class="log-row" style="border-top:1px solid #F2F6FA;">
                    <td style="padding:12px 16px;">
                        <div style="font-size:13px;font-weight:600;color:#3B4758;">
                            <?= date('H:i:s', strtotime($log['created_at'])) ?>
                        </div>
                        <div style="font-size:11px;color:#7D8FA9;">
                            <?= date('d/m/Y', strtotime($log['created_at'])) ?>
                        </div>
                    </td>
                    <td style="padding:12px 16px;">
                        <?php if ($log['fullname']): ?>
                            <div style="font-size:13px;font-weight:600;color:#3B4758;">
                                <?= htmlspecialchars($log['fullname']) ?>
                            </div>
                            <div style="font-size:11px;color:#7D8FA9;">
                                <?= htmlspecialchars($log['username'] ?? '') ?>
                                <?php if ($log['role']): ?>
                                    · <span style="color:<?= $log['role']==='admin'?'#9333EA':'#0369A1' ?>">
                                        <?= $log['role'] === 'admin' ? 'Admin' : 'Staff' ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            <span style="color:#7D8FA9;font-size:13px;">Hệ thống</span>
                        <?php endif; ?>
                    </td>
                    <td style="padding:12px 16px;">
                        <?php if ($mod): ?>
                            <span class="module-badge" style="
                                background:<?= $mc['bg'] ?>;
                                color:<?= $mc['color'] ?>;
                                padding:4px 10px;border-radius:20px;font-size:12px;font-weight:600;
                                display:inline-flex;align-items:center;gap:5px;">
                                <i class="<?= $mc['icon'] ?>" style="font-size:10px;"></i>
                                <?= htmlspecialchars($moduleLabels[$mod] ?? ucfirst($mod)) ?>
                            </span>
                        <?php else: ?>
                            <span style="color:#7D8FA9;font-size:13px;">—</span>
                        <?php endif; ?>
                    </td>
                    <td style="padding:12px 16px;">
                        <span style="font-size:13px;color:#3B4758;font-weight:500;">
                            <?= htmlspecialchars($actionLabel) ?>
                        </span>
                    </td>
                    <td style="padding:12px 16px;max-width:340px;">
                        <span style="font-size:13px;color:#586A84;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;display:block;" title="<?= htmlspecialchars($log['description'] ?? '') ?>">
                            <?= htmlspecialchars($log['description'] ?? '—') ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if ($totalPages > 1): ?>
    <!-- Pagination -->
    <div class="d-flex justify-content-between align-items-center p-3" style="border-top:1px solid #F2F6FA;">
        <div style="font-size:13px;color:#586A84;">
            Trang <?= $page ?> / <?= $totalPages ?> &nbsp;·&nbsp;
            <?= number_format($totalLogs) ?> bản ghi
        </div>
        <nav>
            <ul class="pagination pagination-sm mb-0 gap-1">
                <?php if ($page > 1): ?>
                    <li class="page-item">
                        <a class="page-link" href="<?= pagUrl($baseQuery, $page - 1) ?>" style="border-radius:6px;border:1px solid #E2E8F0;">
                            <i class="fas fa-chevron-left" style="font-size:11px;"></i>
                        </a>
                    </li>
                <?php endif; ?>

                <?php
                $start = max(1, $page - 2);
                $end   = min($totalPages, $page + 2);
                for ($p = $start; $p <= $end; $p++):
                ?>
                    <li class="page-item <?= $p === $page ? 'active' : '' ?>">
                        <a class="page-link" href="<?= pagUrl($baseQuery, $p) ?>"
                           style="border-radius:6px;<?= $p===$page?'background:#FFAA04;border-color:#FFAA04;color:#fff;':' border:1px solid #E2E8F0;' ?>">
                            <?= $p ?>
                        </a>
                    </li>
                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>
                    <li class="page-item">
                        <a class="page-link" href="<?= pagUrl($baseQuery, $page + 1) ?>" style="border-radius:6px;border:1px solid #E2E8F0;">
                            <i class="fas fa-chevron-right" style="font-size:11px;"></i>
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
    <?php endif; ?>
</div>

<style>
.log-row:hover { background: #FAFBFC !important; }
.log-row:hover .module-badge { opacity: 0.85; }
</style>
