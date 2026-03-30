<?php
$pageTitle = 'Báo cáo & Thống kê - Modern Gent POS';
$currentPage = 'reports';
$dateFrom = $_GET['date_from'] ?? date('Y-m-01');
$dateTo = $_GET['date_to'] ?? date('Y-m-d');
$contentView = __DIR__ . '/reports_content.php';

// CSS loaded in <head>
$additionalCSS = '
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="/modern-gent/assets/css/reports.css?v=' . time() . '" rel="stylesheet">
';

// JS loaded at end of <body> (after Bootstrap)
$additionalJS = '<script src="/modern-gent/assets/js/reports.js?v=' . time() . '"></script>';

include __DIR__ . '/../layouts/admin_layout.php';
?>
