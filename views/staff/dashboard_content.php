<?php 
$currentPage = 'dashboard'; 
$staffId = $_SESSION['user_id'] ?? 0;

// Fetch today's orders
$stmtOrders = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE staff_id = ? AND DATE(order_date) = CURDATE()");
$stmtOrders->execute([$staffId]);
$todayOrders = $stmtOrders->fetchColumn() ?: 0;

// Fetch today's sales
$stmtSales = $pdo->prepare("SELECT SUM(total_amount) FROM orders WHERE staff_id = ? AND DATE(order_date) = CURDATE()");
$stmtSales->execute([$staffId]);
$todaySales = $stmtSales->fetchColumn() ?: 0;

// Fetch today's products sold
$stmtItems = $pdo->prepare("
    SELECT SUM(oi.quantity) 
    FROM order_items oi 
    JOIN orders o ON oi.order_id = o.order_id 
    WHERE o.staff_id = ? AND DATE(o.order_date) = CURDATE()
");
$stmtItems->execute([$staffId]);
$todayItemsSold = $stmtItems->fetchColumn() ?: 0;
?>

<h1 class="mb-4">Dashboard Nhân viên</h1>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-shopping-cart"></i> Đơn hàng của tôi hôm nay</h5>
                <h2 class="mb-0"><?= number_format($todayOrders, 0, ',', '.') ?></h2>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-money-bill-wave"></i> Doanh số của tôi</h5>
                <h2 class="mb-0"><?= number_format($todaySales, 0, ',', '.') ?> ₫</h2>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-box"></i> Sản phẩm đã bán</h5>
                <h2 class="mb-0"><?= number_format($todayItemsSold, 0, ',', '.') ?></h2>
            </div>
        </div>
    </div>
</div>

<div class="alert alert-success">
    <i class="fas fa-check-circle"></i>
    <strong>Chào mừng, <?= htmlspecialchars($_SESSION['fullname']) ?>!</strong> 
    Bắt đầu bán hàng bằng cách vào menu <a href="/modern-gent/index.php?route=staff-pos" class="alert-link">Bán hàng</a>.
</div>
