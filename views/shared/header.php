<header class="bg-white shadow-sm p-3 mb-4" style="border-radius: 12px; box-shadow: 0 4px 20px rgba(170, 169, 184, 0.1);">
    <div class="d-flex justify-content-between align-items-center">
        <!-- Left Section -->
        <div class="d-flex align-items-center gap-3">
            <!-- Menu Toggle -->
            <button class="btn btn-light" style="width: 40px; height: 40px; border-radius: 6px; padding: 0; display: flex; align-items: center; justify-content: center;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <mask id="mask0_menu" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="24" height="24">
                        <rect width="24" height="24" fill="#D9D9D9"/>
                    </mask>
                    <g mask="url(#mask0_menu)">
                        <path d="M4 18C3.71667 18 3.47917 17.904 3.2875 17.712C3.09583 17.5207 3 17.2833 3 17C3 16.7167 3.09583 16.4793 3.2875 16.288C3.47917 16.096 3.71667 16 4 16H20C20.2833 16 20.5208 16.096 20.7125 16.288C20.9042 16.4793 21 16.7167 21 17C21 17.2833 20.9042 17.5207 20.7125 17.712C20.5208 17.904 20.2833 18 20 18H4ZM4 13C3.71667 13 3.47917 12.904 3.2875 12.712C3.09583 12.5207 3 12.2833 3 12C3 11.7167 3.09583 11.479 3.2875 11.287C3.47917 11.0957 3.71667 11 4 11H20C20.2833 11 20.5208 11.0957 20.7125 11.287C20.9042 11.479 21 11.7167 21 12C21 12.2833 20.9042 12.5207 20.7125 12.712C20.5208 12.904 20.2833 13 20 13H4ZM4 8C3.71667 8 3.47917 7.90433 3.2875 7.713C3.09583 7.521 3 7.28333 3 7C3 6.71667 3.09583 6.479 3.2875 6.287C3.47917 6.09567 3.71667 6 4 6H20C20.2833 6 20.5208 6.09567 20.7125 6.287C20.9042 6.479 21 6.71667 21 7C21 7.28333 20.9042 7.521 20.7125 7.713C20.5208 7.90433 20.2833 8 20 8H4Z" fill="#586A84"/>
                    </g>
                </svg>
            </button>
            
            <!-- Search Bar -->
            <div class="position-relative" style="width: 260px;" id="globalSearchContainer">
                <svg class="position-absolute" style="left: 14px; top: 50%; transform: translateY(-50%); pointer-events: none; z-index: 10;" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <mask id="mask0_search" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="20" height="20">
                        <rect width="20" height="20" fill="#D9D9D9"/>
                    </mask>
                    <g mask="url(#mask0_search)">
                        <path d="M15.75 16.9167L11.083 12.25C10.667 12.5833 10.187 12.8472 9.646 13.0417C9.104 13.2361 8.528 13.3333 7.917 13.3333C6.403 13.3333 5.122 12.8092 4.073 11.7608C3.024 10.7119 2.5 9.4306 2.5 7.9167C2.5 6.4028 3.024 5.1214 4.073 4.0725C5.122 3.0242 6.403 2.5 7.917 2.5C9.431 2.5 10.712 3.0242 11.761 4.0725C12.809 5.1214 13.333 6.4028 13.333 7.9167C13.333 8.5278 13.236 9.1042 13.042 9.6458C12.847 10.1875 12.583 10.6667 12.25 11.0833L16.938 15.7708C17.09 15.9236 17.167 16.1111 17.167 16.3333C17.167 16.5556 17.083 16.75 16.917 16.9167C16.764 17.0694 16.569 17.1458 16.333 17.1458C16.097 17.1458 15.903 17.0694 15.75 16.9167ZM7.917 11.6667C8.958 11.6667 9.844 11.3022 10.573 10.5733C11.302 9.8439 11.667 8.9583 11.667 7.9167C11.667 6.875 11.302 5.9894 10.573 5.26C9.844 4.5311 8.958 4.1667 7.917 4.1667C6.875 4.1667 5.989 4.5311 5.26 5.26C4.531 5.9894 4.167 6.875 4.167 7.9167C4.167 8.9583 4.531 9.8439 5.26 10.5733C5.989 11.3022 6.875 11.6667 7.917 11.6667Z" fill="#586A84"/>
                    </g>
                </svg>
                <input type="text" id="globalSearchInput" class="form-control" placeholder="Tìm kiếm chức năng..." style="background: #F2F6FA; border: none; height: 40px; padding-left: 44px; font-size: 14px; color: #7D8FA9; position: relative; z-index: 5;" autocomplete="off">
                
                <!-- Dropdown suggestions -->
                <div id="globalSearchSuggestions" class="d-none shadow" style="position: absolute; top: calc(100% + 5px); left: 0; width: 100%; max-height: 350px; overflow-y: auto; background: #fff; border-radius: 8px; border: 1px solid #E2E8F0; z-index: 9999;">
                </div>
            </div>
        </div>
        
        <!-- Right Section -->
        <div class="d-flex align-items-center gap-4">
            <!-- Theme Toggle -->
            <button id="themeToggle" class="btn btn-light d-flex align-items-center gap-2" style="border: none; background: transparent; padding: 8px 12px; border-radius: 8px; cursor: pointer; transition: background 0.3s;">
                <div id="themeToggleTrack" style="width: 44px; height: 24px; background: #FFE6B5; border-radius: 12px; position: relative; transition: all 0.3s;">
                    <div id="themeToggleThumb" style="position: absolute; left: 2px; top: 2px; width: 20px; height: 20px; background: #FFAA04; border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: all 0.3s;">
                        <svg id="sunIcon" width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <mask id="mask0_sun" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="16" height="16">
                                <rect width="16" height="16" fill="#D9D9D9"/>
                            </mask>
                            <g mask="url(#mask0_sun)">
                                <path d="M8 2.6665C7.81 2.6665 7.65 2.6025 7.53 2.4745C7.4 2.3469 7.33 2.1887 7.33 1.9998V1.3332C7.33 1.1443 7.4 0.9858 7.53 0.8578C7.65 0.7303 7.81 0.6665 8 0.6665C8.19 0.6665 8.35 0.7303 8.48 0.8578C8.6 0.9858 8.67 1.1443 8.67 1.3332V1.9998C8.67 2.1887 8.6 2.3469 8.48 2.4745C8.35 2.6025 8.19 2.6665 8 2.6665ZM8 15.3332C7.81 15.3332 7.65 15.2692 7.53 15.1412C7.4 15.0136 7.33 14.8554 7.33 14.6665V13.9998C7.33 13.8109 7.4 13.6527 7.53 13.5252C7.65 13.3972 7.81 13.3332 8 13.3332C8.19 13.3332 8.35 13.3972 8.48 13.5252C8.6 13.6527 8.67 13.8109 8.67 13.9998V14.6665C8.67 14.8554 8.6 15.0136 8.48 15.1412C8.35 15.2692 8.19 15.3332 8 15.3332ZM14 8.6665C13.81 8.6665 13.65 8.6025 13.53 8.4745C13.4 8.3469 13.33 8.1887 13.33 7.9998C13.33 7.8109 13.4 7.6525 13.53 7.5245C13.65 7.3969 13.81 7.3332 14 7.3332H14.67C14.86 7.3332 15.01 7.3969 15.14 7.5245C15.27 7.6525 15.33 7.8109 15.33 7.9998C15.33 8.1887 15.27 8.3469 15.14 8.4745C15.01 8.6025 14.86 8.6665 14.67 8.6665H14ZM1.33 8.6665C1.14 8.6665 0.99 8.6025 0.86 8.4745C0.73 8.3469 0.67 8.1887 0.67 7.9998C0.67 7.8109 0.73 7.6525 0.86 7.5245C0.99 7.3969 1.14 7.3332 1.33 7.3332H2C2.19 7.3332 2.35 7.3969 2.48 7.5245C2.6 7.6525 2.67 7.8109 2.67 7.9998C2.67 8.1887 2.6 8.3469 2.48 8.4745C2.35 8.6025 2.19 8.6665 2 8.6665H1.33ZM12 3.9998C11.88 3.8776 11.82 3.7247 11.82 3.5412C11.82 3.3581 11.88 3.1998 12 3.0665L12.23 2.8165C12.36 2.6832 12.51 2.6165 12.7 2.6165C12.89 2.6165 13.05 2.6832 13.18 2.8165C13.32 2.9498 13.38 3.1109 13.38 3.2998C13.38 3.4887 13.32 3.6498 13.18 3.7832L12.93 4.0165C12.8 4.1387 12.64 4.1998 12.47 4.1998C12.29 4.1998 12.13 4.1332 12 3.9998ZM2.82 13.1832C2.68 13.0498 2.62 12.8887 2.62 12.6998C2.62 12.5109 2.68 12.3498 2.82 12.2165L3.07 11.9832C3.2 11.8609 3.36 11.7998 3.53 11.7998C3.71 11.7998 3.87 11.8665 4 11.9998C4.12 12.1221 4.19 12.2776 4.19 12.4665C4.2 12.6554 4.13 12.8109 4 12.9332L3.77 13.1832C3.64 13.3165 3.49 13.3832 3.3 13.3832C3.11 13.3832 2.95 13.3165 2.82 13.1832ZM12.22 13.1832L11.98 12.9332C11.86 12.7998 11.8 12.6443 11.8 12.4665C11.8 12.2887 11.87 12.1332 12 11.9998C12.12 11.8776 12.28 11.8136 12.47 11.8078C12.66 11.8025 12.81 11.8665 12.93 11.9998L13.18 12.2332C13.32 12.3554 13.38 12.5109 13.38 12.6998C13.38 12.8887 13.32 13.0498 13.18 13.1832C13.05 13.3165 12.89 13.3832 12.7 13.3832C12.51 13.3832 12.35 13.3165 12.22 13.1832ZM3.07 3.9998L2.82 3.7665C2.68 3.6443 2.62 3.4887 2.62 3.2998C2.62 3.1109 2.68 2.9498 2.82 2.8165C2.95 2.6832 3.11 2.6165 3.3 2.6165C3.49 2.6165 3.65 2.6832 3.78 2.8165L4.02 3.0665C4.14 3.1998 4.2 3.3554 4.2 3.5332C4.2 3.7109 4.13 3.8665 4 3.9998C3.88 4.1221 3.72 4.1832 3.54 4.1832C3.36 4.1832 3.2 4.1221 3.07 3.9998ZM8 11.9998C6.89 11.9998 5.94 11.6109 5.17 10.8332C4.39 10.0554 4 9.1109 4 7.9998C4 6.8887 4.39 5.9443 5.17 5.1665C5.94 4.3887 6.89 3.9998 8 3.9998C9.11 3.9998 10.06 4.3887 10.83 5.1665C11.61 5.9443 12 6.8887 12 7.9998C12 9.1109 11.61 10.0554 10.83 10.8332C10.06 11.6109 9.11 11.9998 8 11.9998Z" fill="white"/>
                            </g>
                        </svg>
                        <svg id="moonIcon" width="16" height="16" viewBox="0 0 16 16" fill="none" style="display: none;">
                            <mask id="mask0_moon" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="16" height="16">
                                <rect width="16" height="16" fill="#D9D9D9"/>
                            </mask>
                            <g mask="url(#mask0_moon)">
                                <path d="M8 13.9998C6.32 13.9998 4.9 13.4191 3.74 12.2578C2.58 11.0969 2 9.6776 2 7.9998C2 6.4664 2.5 5.1358 3.5 4.0078C4.5 2.8802 5.78 2.222 7.33 2.0331C7.61 1.9998 7.83 2.0998 7.98 2.3331C8.14 2.5664 8.13 2.8109 7.97 3.0664C7.78 3.3553 7.64 3.6609 7.54 3.9831C7.45 4.3053 7.4 4.6442 7.4 4.9998C7.4 5.9998 7.75 6.8498 8.45 7.5498C9.15 8.2498 10 8.5998 11 8.5998C11.34 8.5998 11.69 8.5498 12.03 8.4498C12.36 8.3498 12.67 8.2109 12.93 8.0331C13.17 7.8776 13.41 7.8691 13.65 8.0078C13.89 8.1469 14 8.3664 13.97 8.6664C13.81 10.1998 13.16 11.472 12.01 12.4831C10.86 13.4942 9.52 13.9998 8 13.9998Z" fill="white"/>
                            </g>
                        </svg>
                    </div>
                </div>
            </button>
            <!-- Notifications (Admin + Staff: stock alert popup) -->
            <?php if (isset($_SESSION['user_id'])): ?>
            <div class="position-relative" id="notifWrapper">
                <button id="notifBell" class="btn btn-light position-relative" title="Cảnh báo tồn kho"
                    style="width:40px;height:40px;border-radius:6px;padding:0;display:flex;align-items:center;justify-content:center;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <mask id="mask0_notif" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="24" height="24">
                            <rect width="24" height="24" fill="#D9D9D9"/>
                        </mask>
                        <g mask="url(#mask0_notif)">
                            <path d="M3 19C2.72 19 2.48 18.904 2.29 18.712C2.1 18.5207 2 18.2833 2 18C2 17.7167 2.1 17.4793 2.29 17.288C2.48 17.096 2.72 17 3 17H4V10C4 8.6167 4.42 7.3873 5.25 6.312C6.08 5.2373 7.17 4.5333 8.5 4.2V3.5C8.5 3.0833 8.65 2.7293 8.94 2.438C9.23 2.146 9.58 2 10 2C10.42 2 10.77 2.146 11.06 2.438C11.35 2.7293 11.5 3.0833 11.5 3.5V4.2C12.83 4.5333 13.92 5.2373 14.75 6.312C15.58 7.3873 16 8.6167 16 10V17H17C17.28 17 17.52 17.096 17.71 17.288C17.9 17.4793 18 17.7167 18 18C18 18.2833 17.9 18.5207 17.71 18.712C17.52 18.904 17.28 19 17 19H3ZM10 22C9.45 22 8.98 21.8043 8.59 21.413C8.2 21.021 8 20.55 8 20H12C12 20.55 11.8 21.021 11.41 21.413C11.02 21.8043 10.55 22 10 22Z" fill="#586A84"/>
                        </g>
                    </svg>
                    <!-- Badge: total problem products -->
                    <span id="notifBadge" class="position-absolute d-none"
                        style="top:5px;right:5px;min-width:16px;height:16px;background:#F21673;border:2px solid white;border-radius:50px;font-size:9px;font-weight:700;color:#fff;display:none;align-items:center;justify-content:center;padding:0 3px;line-height:1;">
                    </span>
                </button>

                <!-- Popup Panel -->
                <div id="notifPanel" class="d-none shadow"
                    style="position:absolute;top:calc(100% + 10px);right:0;width:360px;border-radius:12px;background:#fff;border:1px solid #E2E8F0;z-index:9999;overflow:hidden;">

                    <!-- Header -->
                    <div class="d-flex justify-content-between align-items-center px-3 py-2" style="border-bottom:1px solid #F2F6FA;">
                        <span style="font-size:14px;font-weight:700;color:#3B4758;">
                            <i class="fas fa-warehouse me-1" style="color:#FFAA04;"></i> Cảnh báo tồn kho
                        </span>
                        <span id="notifSummaryBadge" class="badge rounded-pill d-none"
                            style="background:#FFF1F2;color:#BE123C;font-size:11px;"></span>
                    </div>

                    <!-- Alert list -->
                    <div id="notifList" style="max-height:360px;overflow-y:auto;">
                        <div class="text-center py-4 text-muted" style="font-size:13px;">
                            <i class="fas fa-spinner fa-spin me-1"></i> Đang kiểm tra...
                        </div>
                    </div>

                    <!-- Footer -->
                    <div style="border-top:1px solid #F2F6FA;padding:10px 16px;">
                        <a href="/modern-gent/index.php?route=admin-products"
                           style="font-size:13px;color:#FFAA04;font-weight:600;text-decoration:none;display:block;text-align:center;">
                            Xem toàn bộ sản phẩm →
                        </a>
                    </div>
                </div>
            </div>

            <script>
            (function(){
                var bell        = document.getElementById('notifBell');
                var panel       = document.getElementById('notifPanel');
                var list        = document.getElementById('notifList');
                var badge       = document.getElementById('notifBadge');
                var summaryBadge = document.getElementById('notifSummaryBadge');
                var loaded      = false;

                function fetchStockAlerts() {
                    $.ajax({
                        url: '/modern-gent/api/stock_alert.php',
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            if (!data.success) {
                                list.innerHTML = '<div class="text-center py-3 text-danger" style="font-size:13px;">Không thể tải dữ liệu</div>';
                                return;
                            }
                            renderAlerts(data);
                            // Badge on bell
                            if (data.total > 0) {
                                badge.textContent = data.total > 99 ? '99+' : data.total;
                                badge.style.display = 'flex';
                                badge.classList.remove('d-none');
                            } else {
                                badge.style.display = 'none';
                            }
                            // Summary badge in popup header
                            if (data.total > 0) {
                                summaryBadge.textContent = data.total + ' sản phẩm';
                                summaryBadge.classList.remove('d-none');
                            }
                        },
                        error: function() {
                            list.innerHTML = '<div class="text-center py-3 text-danger" style="font-size:13px;">Không thể tải dữ liệu</div>';
                        }
                    });
                }

                function renderAlerts(data) {
                    if (data.total === 0) {
                        list.innerHTML =
                            '<div class="text-center py-5" style="font-size:13px;color:#15803D;">' +
                                '<i class="fas fa-check-circle fa-2x mb-2 d-block" style="opacity:.7;"></i>' +
                                'Tất cả sản phẩm đủ tồn kho!' +
                            '</div>';
                        return;
                    }

                    var html = '';

                    // ── Out of stock section ──────────────────────────────
                    if (data.out_of_stock.length > 0) {
                        html += '<div style="padding:8px 14px 4px;background:#FFF1F2;">' +
                            '<span style="font-size:11px;font-weight:700;color:#BE123C;letter-spacing:.5px;">' +
                                '<i class="fas fa-times-circle me-1"></i>HẾT HÀNG (' + data.out_of_stock.length + ')' +
                            '</span>' +
                        '</div>';
                        data.out_of_stock.forEach(function(p) {
                            html += stockRow(p, 'out');
                        });
                    }

                    // ── Low stock section ─────────────────────────────────
                    if (data.low_stock.length > 0) {
                        html += '<div style="padding:8px 14px 4px;background:#FFF7ED;' + (data.out_of_stock.length > 0 ? 'border-top:1px solid #F2F6FA;' : '') + '">' +
                            '<span style="font-size:11px;font-weight:700;color:#C2410C;letter-spacing:.5px;">' +
                                '<i class="fas fa-exclamation-triangle me-1"></i>SẮP HẾT (' + data.low_stock.length + ')' +
                            '</span>' +
                        '</div>';
                        data.low_stock.forEach(function(p) {
                            html += stockRow(p, 'low');
                        });
                    }

                    list.innerHTML = html;
                }

                function stockRow(p, type) {
                    var isOut  = (type === 'out');
                    var iconBg = isOut ? '#FFF1F2' : '#FFF7ED';
                    var iconCl = isOut ? '#BE123C' : '#C2410C';
                    var icon   = isOut ? 'fa-times-circle' : 'fa-exclamation-triangle';
                    var qtyStr = isOut
                        ? '<span style="color:#BE123C;font-weight:700;font-size:11px;">Hết hàng</span>'
                        : '<span style="color:#C2410C;font-weight:700;font-size:11px;">Còn ' + p.stock_quantity + '</span>';

                    return '<div class="notif-item d-flex align-items-center gap-2" style="padding:9px 14px;border-bottom:1px solid #F8FAFC;">' +
                        '<div style="width:32px;height:32px;border-radius:8px;background:' + iconBg + ';display:flex;align-items:center;justify-content:center;flex-shrink:0;">' +
                            '<i class="fas ' + icon + '" style="font-size:13px;color:' + iconCl + ';"></i>' +
                        '</div>' +
                        '<div style="flex:1;min-width:0;">' +
                            '<div style="font-size:12px;font-weight:600;color:#3B4758;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" title="' + escHtml(p.product_name) + '">' +
                                escHtml(p.product_name) +
                            '</div>' +
                            '<div style="font-size:11px;color:#7D8FA9;margin-top:1px;">' +
                                '<span style="margin-right:8px;"><i class="fas fa-barcode me-1"></i>' + escHtml(p.barcode) + '</span>' +
                                qtyStr +
                            '</div>' +
                        '</div>' +
                    '</div>';
                }

                function escHtml(s) {
                    return String(s||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
                }

                // Toggle panel
                bell.addEventListener('click', function(e){
                    e.stopPropagation();
                    var isHidden = panel.classList.contains('d-none');
                    panel.classList.toggle('d-none');
                    if (isHidden) {
                        // Always refresh on open so data stays current
                        loaded = true;
                        list.innerHTML = '<div class="text-center py-4 text-muted" style="font-size:13px;"><i class="fas fa-spinner fa-spin me-1"></i> Đang kiểm tra...</div>';
                        fetchStockAlerts();
                    }
                });

                // Close on outside click
                document.addEventListener('click', function(e){
                    if (!document.getElementById('notifWrapper').contains(e.target)) {
                        panel.classList.add('d-none');
                    }
                });

                // Auto-fetch badge count on page load (silently)
                fetchStockAlerts();
            })();
            </script>

            <style>
            .notif-item:hover { background:#FAFBFC !important; }
            #notifPanel { animation: slideDown 0.15s ease; }
            @keyframes slideDown { from{opacity:0;transform:translateY(-6px)} to{opacity:1;transform:translateY(0)} }
            #notifBadge { display:none; }
            </style>
            <?php else: ?>
            <!-- Staff: static bell (no popup) -->
            <button class="btn btn-light position-relative"
                style="width:40px;height:40px;border-radius:6px;padding:0;display:flex;align-items:center;justify-content:center;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <mask id="mask0_notif_s" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="24" height="24">
                        <rect width="24" height="24" fill="#D9D9D9"/>
                    </mask>
                    <g mask="url(#mask0_notif_s)">
                        <path d="M3 19C2.72 19 2.48 18.904 2.29 18.712C2.1 18.5207 2 18.2833 2 18C2 17.7167 2.1 17.4793 2.29 17.288C2.48 17.096 2.72 17 3 17H4V10C4 8.6167 4.42 7.3873 5.25 6.312C6.08 5.2373 7.17 4.5333 8.5 4.2V3.5C8.5 3.0833 8.65 2.7293 8.94 2.438C9.23 2.146 9.58 2 10 2C10.42 2 10.77 2.146 11.06 2.438C11.35 2.7293 11.5 3.0833 11.5 3.5V4.2C12.83 4.5333 13.92 5.2373 14.75 6.312C15.58 7.3873 16 8.6167 16 10V17H17C17.28 17 17.52 17.096 17.71 17.288C17.9 17.4793 18 17.7167 18 18C18 18.2833 17.9 18.5207 17.71 18.712C17.52 18.904 17.28 19 17 19H3ZM10 22C9.45 22 8.98 21.8043 8.59 21.413C8.2 21.021 8 20.55 8 20H12C12 20.55 11.8 21.021 11.41 21.413C11.02 21.8043 10.55 22 10 22Z" fill="#586A84"/>
                    </g>
                </svg>
            </button>
            <?php endif; ?>


            
            <!-- Settings -->
            <a href="/modern-gent/index.php?route=profile-settings" class="btn btn-light" style="width: 40px; height: 40px; border-radius: 6px; padding: 0; display: flex; align-items: center; justify-content: center; text-decoration: none; margin-right: 8px;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <mask id="mask0_settings" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="24" height="24">
                        <rect width="24" height="24" fill="#D9D9D9"/>
                    </mask>
                    <g mask="url(#mask0_settings)">
                        <path d="M19.88 22H16.13C15.88 22 15.66 21.9167 15.48 21.75C15.29 21.5833 15.18 21.375 15.15 21.125L14.85 18.8C14.63 18.7167 14.43 18.6167 14.24 18.5C14.05 18.3833 13.86 18.2583 13.68 18.125L11.5 19.025C11.27 19.1083 11.03 19.1167 10.8 19.05C10.57 18.9833 10.38 18.8417 10.25 18.625L8.4 15.4C8.27 15.1833 8.23 14.95 8.28 14.7C8.33 14.45 8.45 14.25 8.65 14.1L10.53 12.675C10.51 12.5583 10.5 12.4457 10.5 12.337V11.662C10.5 11.554 10.51 11.4417 10.53 11.325L8.65 9.9C8.45 9.75 8.33 9.55 8.28 9.3C8.23 9.05 8.27 8.8167 8.4 8.6L10.25 5.375C10.37 5.1417 10.55 4.9957 10.79 4.937C11.03 4.879 11.27 4.8917 11.5 4.975L13.68 5.875C13.86 5.7417 14.05 5.6167 14.25 5.5C14.45 5.3833 14.65 5.2833 14.85 5.2L15.15 2.875C15.18 2.625 15.29 2.4167 15.48 2.25C15.66 2.0833 15.88 2 16.13 2H19.88C20.13 2 20.34 2.0833 20.53 2.25C20.71 2.4167 20.82 2.625 20.85 2.875L21.15 5.2C21.37 5.2833 21.57 5.3833 21.76 5.5C21.95 5.6167 22.14 5.7417 22.33 5.875L24.5 4.975C24.73 4.8917 24.97 4.8833 25.2 4.95C25.43 5.0167 25.62 5.1583 25.75 5.375L27.6 8.6C27.73 8.8167 27.78 9.05 27.73 9.3C27.68 9.55 27.55 9.75 27.35 9.9L25.48 11.325C25.49 11.4417 25.5 11.554 25.5 11.662V12.337C25.5 12.4457 25.48 12.5583 25.45 12.675L27.33 14.1C27.53 14.25 27.65 14.45 27.7 14.7C27.75 14.95 27.71 15.1833 27.58 15.4L25.73 18.6C25.59 18.8167 25.4 18.9627 25.16 19.038C24.92 19.1127 24.68 19.1083 24.45 19.025L22.33 18.125C22.14 18.2583 21.95 18.3833 21.75 18.5C21.55 18.6167 21.35 18.7167 21.15 18.8L20.85 21.125C20.82 21.375 20.71 21.5833 20.53 21.75C20.34 21.9167 20.13 22 19.88 22ZM18.05 15.5C19.02 15.5 19.84 15.1583 20.53 14.475C21.21 13.7917 21.55 12.9667 21.55 12C21.55 11.0333 21.21 10.2083 20.53 9.525C19.84 8.8417 19.02 8.5 18.05 8.5C17.07 8.5 16.24 8.8417 15.56 9.525C14.89 10.2083 14.55 11.0333 14.55 12C14.55 12.9667 14.89 13.7917 15.56 14.475C16.24 15.1583 17.07 15.5 18.05 15.5Z" fill="#586A84"/>
                    </g>
                </svg>
            </a>
            
            <!-- User Avatar with Dropdown -->
            <div class="dropdown">
                <button class="btn p-0" type="button" id="userDropdown" data-bs-toggle="dropdown" style="width: 40px; height: 40px; border-radius: 50%; overflow: hidden; border: none;">
                    <?php 
                    // Check if user has a profile picture and if the file exists
                    $userAvatar = $_SESSION['profile_picture'] ?? null;
                    $avatarPath = '/modern-gent/assets/images/default-avatar.png'; // Default path
                    
                    if ($userAvatar && file_exists(__DIR__ . '/../../uploads/avatars/' . $userAvatar)) {
                        $avatarPath = '/modern-gent/uploads/avatars/' . htmlspecialchars($userAvatar);
                    }
                    ?>
                    <img src="<?= $avatarPath ?>" alt="User Avatar" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.src='/modern-gent/assets/images/default-avatar.png'">
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><span class="dropdown-item-text"><strong>Vai trò:</strong> <?= ucfirst($_SESSION['role'] ?? 'N/A') ?></span></li>
                    <li><span class="dropdown-item-text"><strong><?= htmlspecialchars($_SESSION['fullname'] ?? 'User') ?></strong></span></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="/modern-gent/index.php?route=change-password">
                        <i class="fas fa-key"></i> Đổi mật khẩu
                    </a></li>
                    <li><a class="dropdown-item text-danger" href="/modern-gent/index.php?route=logout">
                        <i class="fas fa-sign-out-alt"></i> Đăng xuất
                    </a></li>
                </ul>
            </div>
        </div>
    </div>
</header>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const userRole = '<?= $_SESSION['role'] ?? "" ?>';
    
    // Define the catalog of search items
    const searchCatalog = [
        // Admin Features
        { title: "Tổng quan (Dashboard)", route: "admin-dashboard", roles: ["admin"], keywords: ["tong quan", "dashboard", "trang chu"] },
        { title: "Quản lý người dùng", route: "admin-users", roles: ["admin"], keywords: ["nguoi dung", "user", "nhan vien", "staff"] },
        { title: "Thêm người dùng mới", route: "register", roles: ["admin"], keywords: ["them nguoi dung", "add user", "tao tai khoan", "dang ky"] },
        { title: "Quản lý danh mục", route: "admin-categories", roles: ["admin"], keywords: ["danh muc", "category", "loai san pham", "them danh muc"] },
        { title: "Quản lý sản phẩm", route: "admin-products", roles: ["admin", "staff"], keywords: ["san pham", "product", "hang hoa", "quan ly san pham", "them san pham"] },
        { title: "Báo cáo doanh thu", route: "admin-reports", roles: ["admin"], keywords: ["bao cao", "doanh thu", "report", "revenue", "xuat bao cao", "thong ke"] },
        { title: "Nhật ký hoạt động", route: "admin-activity-log", roles: ["admin"], keywords: ["nhat ky", "hoat dong", "log", "activity"] },
        
        // Staff Features
        { title: "Tổng quan (Dashboard)", route: "staff-dashboard", roles: ["staff"], keywords: ["tong quan", "dashboard", "trang chu"] },
        { title: "Bán hàng (POS)", route: "staff-pos", roles: ["admin", "staff"], keywords: ["ban hang", "pos", "tao don", "thanh toan", "hoa don"] },
        { title: "Quản lý khách hàng", route: "staff-customers", roles: ["admin", "staff"], keywords: ["khach hang", "customer", "nguoi mua"] },
        { title: "Doanh số của tôi", route: "staff-my-sales", roles: ["staff"], keywords: ["doanh so", "my sales", "bao cao cua toi", "tien ban"] },
        
        // Common
        { title: "Cài đặt tài khoản", route: "profile-settings", roles: ["admin", "staff"], keywords: ["cai dat", "tai khoan", "profile", "settings"] },
        { title: "Đổi mật khẩu", route: "change-password", roles: ["admin", "staff"], keywords: ["doi mat khau", "change password", "mat khau"] }
    ];

    // Filter catalog based on role
    const availableItems = searchCatalog.filter(item => item.roles.includes(userRole));

    const searchInput = document.getElementById('globalSearchInput');
    const suggestionsBox = document.getElementById('globalSearchSuggestions');

    if (!searchInput || !suggestionsBox) return;

    // Helper to remove accents for searching
    function removeAccents(str) {
        return str.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();
    }

    searchInput.addEventListener('input', function() {
        const query = removeAccents(this.value.trim());
        
        if (query.length === 0) {
            suggestionsBox.classList.add('d-none');
            return;
        }

        const matchedItems = availableItems.filter(item => {
            const titleMatch = removeAccents(item.title).includes(query);
            const keywordMatch = item.keywords.some(kw => removeAccents(kw).includes(query));
            return titleMatch || keywordMatch;
        });

        renderSuggestions(matchedItems, this.value.trim());
    });

    function renderSuggestions(items, query) {
        if (items.length === 0) {
            suggestionsBox.innerHTML = '<div class="p-3 text-center text-muted" style="font-size: 13px;">Không tìm thấy chức năng phù hợp.</div>';
            suggestionsBox.classList.remove('d-none');
            return;
        }

        let html = '<div class="list-group list-group-flush">';
        items.forEach(item => {
            html += `
                <a href="/modern-gent/index.php?route=${item.route}" class="list-group-item list-group-item-action border-0" style="padding: 10px 15px; border-bottom: 1px solid #F2F6FA !important; font-size: 13.5px; color: #3B4758; transition: background 0.2s;">
                    <i class="fas fa-search me-2" style="color: #7D8FA9; font-size: 12px;"></i>
                    ${item.title}
                </a>
            `;
        });
        html += '</div>';

        suggestionsBox.innerHTML = html;
        suggestionsBox.classList.remove('d-none');
    }

    // Hide dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (!searchInput.contains(e.target) && !suggestionsBox.contains(e.target)) {
            suggestionsBox.classList.add('d-none');
        }
    });

    // Support keyboard navigation (optional, but good)
    searchInput.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            suggestionsBox.classList.add('d-none');
            searchInput.blur();
        }
    });
});
</script>
<style>
#globalSearchSuggestions .list-group-item:hover {
    background-color: #F8FAFC;
    color: #FFAA04 !important;
}
#globalSearchSuggestions .list-group-item:hover i {
    color: #FFAA04 !important;
}
/* Ensure the list group fits within the container nicely */
#globalSearchSuggestions .list-group {
    margin-bottom: 0;
}
/* Adjust scrollbar for suggestions dropdown */
#globalSearchSuggestions::-webkit-scrollbar {
    width: 6px;
}
#globalSearchSuggestions::-webkit-scrollbar-track {
    background: transparent;
}
#globalSearchSuggestions::-webkit-scrollbar-thumb {
    background: #E2E8F0;
    border-radius: 10px;
}
#globalSearchSuggestions::-webkit-scrollbar-thumb:hover {
    background: #CBD5E1;
}
</style>
