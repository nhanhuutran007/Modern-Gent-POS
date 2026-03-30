<?php
// ── helpers ──────────────────────────────────────────────────────────────────
function fmt($n) { return number_format($n, 0, ',', '.'); }
function fmtCur($n) { return number_format($n, 0, ',', '.') . ' ₫'; }
function badge($val) {
    $arr = $val >= 0;
    $icon = $arr ? 'fa-arrow-up' : 'fa-arrow-down';
    $col  = $arr ? '#12B76A' : '#F04438';
    $bg   = $arr ? 'rgba(18,183,106,.1)' : 'rgba(240,68,56,.1)';
    return "<span style='display:inline-flex;align-items:center;gap:4px;font-size:12px;font-weight:600;color:{$col};background:{$bg};padding:2px 8px;border-radius:20px;'><i class='fas {$icon}' style='font-size:10px;'></i>" . abs($val) . "%</span>";
}
function timeAgoVi($dt) {
    $diff = time() - strtotime($dt);
    if ($diff < 60)   return $diff . 's trước';
    if ($diff < 3600) return floor($diff/60) . ' phút trước';
    if ($diff < 86400) return floor($diff/3600) . ' giờ trước';
    return floor($diff/86400) . ' ngày trước';
}

// ── chart data ────────────────────────────────────────────────────────────────
$chartLabels   = array_column($monthlySales, 'month_label');
$chartRevenue  = array_column($monthlySales, 'revenue');
$chartOrders   = array_column($monthlySales, 'orders');
$chartProfit   = array_column($monthlySales, 'profit');

// Payment method map
$payMap = ['cash'=>'Tiền mặt','card'=>'Thẻ','transfer'=>'CK'];
$payColors = ['cash'=>'#FFAA04','card'=>'#6366F1','transfer'=>'#12B76A'];
$payLabels = $payAmounts = $payBgs = [];
foreach ($paymentBreakdown as $pm) {
    $payLabels[] = $payMap[$pm['payment_method']] ?? $pm['payment_method'];
    $payAmounts[] = $pm['total'];
    $payBgs[] = $payColors[$pm['payment_method']] ?? '#999';
}

// Membership map
$memMap = ['bronze'=>'Đồng','silver'=>'Bạc','gold'=>'Vàng','platinum'=>'Platinum'];
$memColors = ['bronze'=>'#CD7F32','silver'=>'#9EA0B5','gold'=>'#FFAA04','platinum'=>'#6366F1'];
$memLabels = $memCounts = $memBgs = [];
foreach ($membershipBreakdown as $m) {
    $memLabels[] = $memMap[$m['membership_level']] ?? $m['membership_level'];
    $memCounts[] = $m['cnt'];
    $memBgs[] = $memColors[$m['membership_level']] ?? '#ccc';
}

// Module icon map
$modIcons = [
    'auth'=>'fa-key','product'=>'fa-box','category'=>'fa-tags',
    'order'=>'fa-receipt','user'=>'fa-user','profile'=>'fa-id-badge',
];
$modColors2 = [
    'auth'=>['#EFF6FF','#1D4ED8'],'product'=>['#F0FDF4','#15803D'],
    'category'=>['#FFF7ED','#C2410C'],'order'=>['#F5F3FF','#6D28D9'],
    'user'=>['#FFF1F2','#BE123C'],'profile'=>['#ECFEFF','#0E7490'],
];
?>

<link rel="stylesheet" href="/modern-gent/assets/css/dashboard.css?v=<?= time() ?>">


<div class="dash-wrapper">

<!-- ── Header ──────────────────────────────────────────────────────────────── -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color:var(--text-primary);font-size:20px;">Tổng quan</h4>
        <p class="mb-0" style="font-size:13px;color:var(--text-secondary);">
            <i class="fas fa-calendar-alt me-1" style="color:var(--accent);"></i>
            <?= date('l, d/m/Y') ?>
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="?route=admin-reports" class="btn btn-sm" style="background:#fff;border:1px solid var(--border);color:var(--text-secondary);font-size:12px;border-radius:8px;">
            <i class="fas fa-chart-bar me-1"></i> Báo cáo đầy đủ
        </a>
        <a href="?route=admin-activity-log" class="btn btn-sm" style="background:#fff;border:1px solid var(--border);color:var(--text-secondary);font-size:12px;border-radius:8px;">
            <i class="fas fa-history me-1"></i> Nhật ký
        </a>
    </div>
</div>

<!-- ── KPI Cards ───────────────────────────────────────────────────────────── -->
<div class="kpi-grid">

    <!-- Revenue today -->
    <div class="kpi-card">
        <div class="kpi-row">
            <span class="kpi-label">Doanh thu hôm nay</span>
            <div class="kpi-icon" style="background:#FFF7E6;color:#D97706;"><i class="fas fa-coins"></i></div>
        </div>
        <div class="kpi-value"><?= fmtCur($revenue['today']) ?></div>
        <div class="kpi-sub">
            <?= badge($revenue['day_change']) ?>
            <span>so với hôm qua</span>
        </div>
        <div style="font-size:11px;color:var(--text-muted);">Tháng này: <strong style="color:var(--text-primary);"><?= fmtCur($revenue['this_month']) ?></strong></div>
    </div>

    <!-- Profit today -->
    <div class="kpi-card">
        <div class="kpi-row">
            <span class="kpi-label">Lợi nhuận hôm nay</span>
            <div class="kpi-icon" style="background:#ECFDF5;color:#059669;"><i class="fas fa-trending-up"></i></div>
        </div>
        <div class="kpi-value"><?= fmtCur($profit['today']) ?></div>
        <div class="kpi-sub"><span style="color:var(--text-muted);">Tháng này:</span></div>
        <div style="font-size:11px;color:var(--text-muted);">Lợi nhuận tháng: <strong style="color:var(--text-primary);"><?= fmtCur($profit['this_month']) ?></strong></div>
    </div>

    <!-- Orders today -->
    <div class="kpi-card">
        <div class="kpi-row">
            <span class="kpi-label">Đơn hàng hôm nay</span>
            <div class="kpi-icon" style="background:#EEF2FF;color:#4F46E5;"><i class="fas fa-shopping-bag"></i></div>
        </div>
        <div class="kpi-value"><?= fmt($orders['today']) ?></div>
        <div class="kpi-sub">
            <?= badge($orders['day_change']) ?>
            <span>so với hôm qua</span>
        </div>
        <div style="font-size:11px;color:var(--text-muted);">Tháng này: <strong style="color:var(--text-primary);"><?= fmt($orders['this_month']) ?> đơn</strong></div>
    </div>

    <!-- Customers -->
    <div class="kpi-card">
        <div class="kpi-row">
            <span class="kpi-label">Khách hàng</span>
            <div class="kpi-icon" style="background:#F0F4FF;color:#6366F1;"><i class="fas fa-users"></i></div>
        </div>
        <div class="kpi-value"><?= fmt($customers['total']) ?></div>
        <div class="kpi-sub">
            <span style="color:#12B76A;font-weight:600;">+<?= $customers['new_month'] ?></span>
            <span>mới trong tháng</span>
        </div>
        <div style="font-size:11px;color:var(--text-muted);">Hôm nay: <strong style="color:var(--text-primary);">+<?= $customers['new_today'] ?> khách mới</strong></div>
    </div>

</div>

<!-- ── Row 2: Revenue Chart + Low Stock ───────────────────────────────────── -->
<div class="section-grid grid-2-1">

    <!-- Revenue / Profit Chart -->
    <div class="panel">
        <div class="panel-header">
            <div>
                <div class="panel-title">Doanh thu &amp; Lợi nhuận 12 tháng</div>
                <div class="panel-sub">Đơn vị: VNĐ</div>
            </div>
            <div class="d-flex gap-2" style="font-size:11px;">
                <span style="display:flex;align-items:center;gap:4px;"><span style="width:10px;height:10px;background:#FFAA04;border-radius:3px;display:inline-block;"></span>Doanh thu</span>
                <span style="display:flex;align-items:center;gap:4px;"><span style="width:10px;height:10px;background:#12B76A;border-radius:3px;display:inline-block;"></span>Lợi nhuận</span>
            </div>
        </div>
        <div class="panel-body" style="padding-top:6px;height:220px;">
            <canvas id="revenueChart" style="width:100%;height:100%;"></canvas>
        </div>
    </div>

    <!-- Low Stock Warning -->
    <div class="panel">
        <div class="panel-header">
            <div class="panel-title" style="color:#BE123C;"><i class="fas fa-exclamation-triangle me-1" style="color:#F59E0B;"></i>Tồn kho thấp</div>
            <a href="?route=admin-products" class="panel-link">Xem tất cả</a>
        </div>
        <?php if (empty($lowStock)): ?>
        <div class="panel-body text-center py-3" style="font-size:13px;color:#12B76A;"><i class="fas fa-check-circle me-1"></i>Tất cả sản phẩm đủ hàng</div>
        <?php else: ?>
        <div style="padding: 0 16px;">
            <?php foreach ($lowStock as $p): ?>
            <div style="display:flex;align-items:center;justify-content:space-between;padding:9px 0;border-bottom:1px solid #F8FAFC;">
                <div style="flex:1;min-width:0;font-size:12px;color:var(--text-primary);font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= htmlspecialchars($p['product_name']) ?></div>
                <span class="pay-badge <?= $p['stock_quantity']==0 ? 'stock-0' : 'stock-low' ?>" style="flex-shrink:0;margin-left:8px;">
                    <?= $p['stock_quantity']==0 ? 'Hết hàng' : 'Còn '.$p['stock_quantity'] ?>
                </span>
            </div>
            <?php endforeach; ?>
        </div>
        <div style="padding:10px 16px;text-align:center;">
            <a href="?route=admin-products" class="panel-link">Xem toàn bộ sản phẩm →</a>
        </div>
        <?php endif; ?>
    </div>

</div>

<!-- ── Row 3: Recent Orders ──────────────────────────────────────────────── -->
<div class="panel mb-5">
    <div class="panel-header">
        <div>
            <div class="panel-title">Đơn hàng gần đây</div>
            <div class="panel-sub">8 đơn mới nhất</div>
        </div>
        <a href="?route=admin-reports" class="panel-link">Xem báo cáo →</a>
    </div>
    <div style="overflow-x:auto;">
        <table class="dash-table">
            <thead>
                <tr>
                    <th>Mã đơn</th>
                    <th>Khách hàng</th>
                    <th>Nhân viên</th>
                    <th>Sản phẩm</th>
                    <th>Thanh toán</th>
                    <th>Tổng tiền</th>
                    <th>Thời gian</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recentOrders)): ?>
                <tr><td colspan="7" class="text-center py-4 text-muted"><i class="fas fa-inbox me-1"></i>Chưa có đơn hàng nào</td></tr>
                <?php else: ?>
                <?php foreach ($recentOrders as $o): ?>
                <tr>
                    <td><code style="font-size:12px;background:#F2F6FA;padding:2px 7px;border-radius:5px;color:#6366F1;"><?= htmlspecialchars($o['order_number']) ?></code></td>
                    <td>
                        <div style="font-size:13px;font-weight:600;color:var(--text-primary);"><?= htmlspecialchars($o['customer_name']) ?></div>
                    </td>
                    <td style="font-size:12px;color:var(--text-secondary);"><?= htmlspecialchars($o['staff_name'] ?? '—') ?></td>
                    <td style="font-size:12px;color:var(--text-secondary);"><?= $o['item_count'] ?> sản phẩm</td>
                    <td>
                        <?php
                        $pmClass = ['cash'=>'pay-cash','card'=>'pay-card','transfer'=>'pay-transfer'];
                        $pmLabel = ['cash'=>'Tiền mặt','card'=>'Thẻ','transfer'=>'CK'];
                        ?>
                        <span class="pay-badge <?= $pmClass[$o['payment_method']] ?? '' ?>"><?= $pmLabel[$o['payment_method']] ?? $o['payment_method'] ?></span>
                    </td>
                    <td style="font-weight:700;color:var(--text-primary);"><?= fmtCur($o['total_amount']) ?></td>
                    <td style="font-size:11px;color:var(--text-muted);"><?= timeAgoVi($o['order_date']) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ── Row 4: Top Products + Recent Activity ───────────────────────────────── -->
<div class="section-grid grid-equal mb-4">

    <!-- Top Products -->
    <div class="panel">
        <div class="panel-header">
            <div class="panel-title"><i class="fas fa-fire me-1" style="color:#FFAA04;"></i>Sản phẩm bán chạy</div>
            <div class="panel-sub">Tất cả thời gian</div>
        </div>
        <div style="padding: 0 16px;">
            <?php if (empty($topProducts)): ?>
            <div class="text-center py-4 text-muted" style="font-size:13px;"><i class="fas fa-inbox me-1"></i>Chưa có dữ liệu</div>
            <?php else: ?>
            <?php
            $maxQty = max(array_column($topProducts, 'total_qty')) ?: 1;
            foreach ($topProducts as $i => $p):
                $pct = round($p['total_qty'] / $maxQty * 100);
                $barColors = ['#FFAA04','#6366F1','#12B76A','#F04438','#0EA5E9','#EC4899'];
                $bc = $barColors[$i % count($barColors)];
            ?>
            <div style="padding: 10px 0; border-bottom:1px solid #F8FAFC;">
                <div style="display:flex;align-items:center;gap:10px;">
                    <img src="/modern-gent/uploads/products/<?= htmlspecialchars($p['image']) ?>"
                         onerror="this.src='/modern-gent/assets/images/default-product.png'"
                         class="prod-img" alt="">
                    <div style="flex:1;min-width:0;">
                        <div class="prod-name" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;font-size:13px;"><?= htmlspecialchars($p['product_name']) ?></div>
                        <div class="prod-cat" style="font-size:12px;"><?= htmlspecialchars($p['category_name'] ?? '') ?></div>
                        <div class="mini-bar-wrap">
                            <div class="mini-bar" style="width:<?= $pct ?>%;background:<?= $bc ?>;"></div>
                        </div>
                    </div>
                    <div style="text-align:right;flex-shrink:0;">
                        <div style="font-size:13px;font-weight:700;color:var(--text-primary);"><?= fmt($p['total_qty']) ?></div>
                        <div style="font-size:11px;color:var(--text-muted);">đã bán</div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="panel">
        <div class="panel-header">
            <div class="panel-title"><i class="fas fa-history me-1" style="color:#6366F1;"></i>Hoạt động gần đây</div>
            <a href="?route=admin-activity-log" class="panel-link">Xem tất cả</a>
        </div>
        <div class="panel-body" style="padding-top:8px;">
            <?php if (empty($recentActivity)): ?>
            <div class="text-center py-4 text-muted" style="font-size:13px;"><i class="fas fa-inbox me-1"></i>Chưa có hoạt động</div>
            <?php else: ?>
            <?php
            $actModIcons = ['auth'=>'fa-key','product'=>'fa-box','category'=>'fa-tags','order'=>'fa-receipt','user'=>'fa-user','profile'=>'fa-id-badge'];
            $actModColors = [
                'auth'    => ['bg'=>'#EFF6FF','c'=>'#1D4ED8'],
                'product' => ['bg'=>'#F0FDF4','c'=>'#15803D'],
                'category'=> ['bg'=>'#FFF7ED','c'=>'#C2410C'],
                'order'   => ['bg'=>'#F5F3FF','c'=>'#6D28D9'],
                'user'    => ['bg'=>'#FFF1F2','c'=>'#BE123C'],
                'profile' => ['bg'=>'#ECFEFF','c'=>'#0E7490'],
            ];
            $actLabels = ['login'=>'Đăng nhập','logout'=>'Đăng xuất','create_product'=>'Thêm sản phẩm','update_product'=>'Cập nhật sản phẩm','deactivate_product'=>'Ngừng kinh doanh','activate_product'=>'Kích hoạt sản phẩm','create_order'=>'Tạo đơn hàng','create_category'=>'Thêm danh mục','update_category'=>'Cập nhật danh mục','delete_category'=>'Xoá danh mục','update_user'=>'Cập nhật người dùng','delete_user'=>'Xoá người dùng','toggle_user_status'=>'Đổi trạng thái user','reset_password'=>'Reset mật khẩu'];
            foreach ($recentActivity as $act):
                $mod = $act['module'] ?? 'profile';
                $mc = $actModColors[$mod] ?? ['bg'=>'#F8FAFC','c'=>'#586A84'];
                $icon = $actModIcons[$mod] ?? 'fa-circle';
                $label = $actLabels[$act['action']] ?? ucfirst(str_replace('_',' ',$act['action']));
            ?>
            <div class="act-item">
                <div class="act-icon" style="background:<?= $mc['bg'] ?>;color:<?= $mc['c'] ?>;"><i class="fas <?= $icon ?>"></i></div>
                <div style="flex:1;min-width:0;">
                    <div style="font-size:13px;font-weight:600;color:var(--text-primary);"><?= htmlspecialchars($label) ?></div>
                    <div class="act-desc" style="font-size:12px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" title="<?= htmlspecialchars($act['description'] ?? '') ?>"><?= htmlspecialchars($act['description'] ?? '—') ?></div>
                    <div class="act-who" style="font-size:12px;"><i class="fas fa-user" style="font-size:9px;"></i> <?= htmlspecialchars($act['fullname']) ?></div>
                </div>
                <div class="act-time"><?= timeAgoVi($act['created_at']) ?></div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

</div>

</div><!-- end dash-wrapper -->

<!-- ── Chart Data + Scripts ──────────────────────────────────────────────── -->
<script>
window.dashData = {
    chartLabels:  <?= json_encode($chartLabels) ?>,
    chartRevenue: <?= json_encode($chartRevenue) ?>,
    chartProfit:  <?= json_encode($chartProfit) ?>
};
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
<script src="/modern-gent/assets/js/dashboard.js?v=<?= time() ?>"></script>
