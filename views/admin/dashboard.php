<?php
$pageTitle = 'Dashboard - Modern Gent POS';
$currentPage = 'dashboard';

require_once __DIR__ . '/../../models/DashboardModel.php';
$dash = new DashboardModel($pdo);

$revenue     = $dash->getRevenueStats();
$orders      = $dash->getOrderStats();
$products    = $dash->getProductStats();
$customers   = $dash->getCustomerStats();
$profit      = $dash->getProfitStats();
$monthlySales = $dash->getMonthlySales();
$paymentBreakdown = $dash->getPaymentMethodBreakdown();
$membershipBreakdown = $dash->getMembershipBreakdown();
$recentOrders = $dash->getRecentOrders(8);
$topProducts  = $dash->getTopSellingProducts(6);
$lowStock     = $dash->getLowStockProducts(5);
$topStaff     = $dash->getTopStaff(5);
$recentActivity = $dash->getRecentActivity(6);

$contentView = __DIR__ . '/dashboard_content.php';
include __DIR__ . '/../layouts/admin_layout.php';
?>
