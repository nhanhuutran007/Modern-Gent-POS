<?php
$pageTitle = 'Quản lý sản phẩm - Modern Gent POS';
$currentPage = 'products';
$contentView = __DIR__ . '/products_content.php';
$layoutFile = $_SESSION['role'] === 'admin' ? 'admin_layout.php' : 'staff_layout.php';
include __DIR__ . '/../layouts/' . $layoutFile;
?>
