<?php
$pageTitle = 'Doanh số của tôi - Modern Gent POS';
$dateFrom = $_GET['date_from'] ?? date('Y-m-01');
$dateTo = $_GET['date_to'] ?? date('Y-m-d');
$contentView = __DIR__ . '/my_sales_content.php';

$additionalCSS = '
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
';

include __DIR__ . '/../layouts/staff_layout.php';
?>
