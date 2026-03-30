<?php
/**
 * Export Report Controller
 * Xuất báo cáo dạng PDF (HTML print) hoặc Excel (vnd.ms-excel)
 */

require_once __DIR__ . '/../models/OrderModel.php';

class ExportReportController {
    private $pdo;
    private $orderModel;

    public function __construct($pdo) {
        $this->pdo    = $pdo;
        $this->orderModel = new OrderModel($pdo);
    }

    public function export() {
        requireAdmin();

        $format   = $_GET['format']    ?? 'pdf';   // 'pdf' | 'excel'
        $dateFrom = $_GET['date_from'] ?? date('Y-m-01');
        $dateTo   = $_GET['date_to']   ?? date('Y-m-d');

        // ── Lấy dữ liệu ──────────────────────────────────────────────
        $stats = $this->orderModel->getSalesStats([
            'date_from' => $dateFrom,
            'date_to'   => $dateTo,
        ]);

        $profit = $this->orderModel->calculateProfit([
            'date_from' => $dateFrom,
            'date_to'   => $dateTo,
        ]);

        $orders = $this->orderModel->getOrders([
            'date_from' => $dateFrom,
            'date_to'   => $dateTo,
            'limit'     => 1000, // lấy tất cả cho báo cáo
        ]);

        $topProducts = $this->getTopProducts($dateFrom, $dateTo);

        // Thông tin người lập biểu (lấy từ session admin hiện tại)
        $reporterName = $_SESSION['fullname'] ?? $_SESSION['username'] ?? 'Admin';
        $reportDate   = date('d/m/Y H:i');

        // ── Xuất theo định dạng ───────────────────────────────────────
        if ($format === 'excel') {
            $filename = 'BaoCaoDoanhthu_' . $dateFrom . '_' . $dateTo . '.xls';
            header('Content-Type: application/vnd.ms-excel; charset=utf-8');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            header('Cache-Control: max-age=0');
            require_once __DIR__ . '/../views/admin/export_report_excel.php';
            exit;
        }

        // Mặc định: PDF (HTML print window)
        require_once __DIR__ . '/../views/admin/export_report_pdf.php';
        exit;
    }

    private function getTopProducts($dateFrom, $dateTo, $limit = 10) {
        $stmt = $this->pdo->prepare("
            SELECT
                oi.product_name,
                SUM(oi.quantity)  AS total_quantity,
                SUM(oi.subtotal)  AS total_revenue
            FROM order_items oi
            INNER JOIN orders o ON oi.order_id = o.order_id
            WHERE DATE(o.order_date) BETWEEN ? AND ?
            GROUP BY oi.product_id, oi.product_name
            ORDER BY total_quantity DESC
            LIMIT ?
        ");
        $stmt->execute([$dateFrom, $dateTo, $limit]);
        return $stmt->fetchAll();
    }
}
?>
