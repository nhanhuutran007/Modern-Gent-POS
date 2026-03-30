<?php
$pageTitle    = 'Quản lý khách hàng - Modern Gent POS';
$currentPage  = 'customers';
$contentView  = __DIR__ . '/customers_content.php';

// CSS loaded in <head>
$additionalCSS = '<link href="/modern-gent/assets/css/customers.css?v=' . time() . '" rel="stylesheet">';

// JS loaded at end of <body>
$additionalJS  = '<script src="/modern-gent/assets/js/customers.js?v=' . time() . '"></script>';

$layoutFile = $_SESSION['role'] === 'admin' ? 'admin_layout.php' : 'staff_layout.php';
include __DIR__ . '/../layouts/' . $layoutFile;
?>
