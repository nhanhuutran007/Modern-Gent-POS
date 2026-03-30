<?php
$pageTitle = 'Quản lý Nhập kho - Modern Gent POS';
$currentPage = 'inventory';
$contentView = __DIR__ . '/inventory_content.php';

// Add inline styles or scripts here if needed
$additionalCSS = '
<style>
.stock-low { color: #dc3545; font-weight: bold; }
.stock-ok { color: #198754; font-weight: bold; }
.table-hover tbody tr { transition: background-color 0.2s; }
</style>
';

include __DIR__ . '/../layouts/admin_layout.php';
?>
