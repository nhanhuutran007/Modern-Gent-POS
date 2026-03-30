<?php
/**
 * Excel Export – HTML table layout theo mẫu chuẩn
 * Landscape, khớp với mẫu PDF
 */
echo "\xEF\xBB\xBF"; // UTF-8 BOM
?>
<html xmlns:o="urn:schemas-microsoft-com:office:office"
      xmlns:x="urn:schemas-microsoft-com:office:excel"
      xmlns="http://www.w3.org/TR/REC-html40">
<head>
<meta charset="UTF-8">
<!--[if gte mso 9]>
<xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet>
<x:Name>Báo cáo</x:Name>
<x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions>
</x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml>
<![endif]-->
<style>
  body  { font-family: 'Times New Roman', Times, serif; font-size: 12px; }

  /* Header */
  .hdr-company { font-size: 12px; font-weight: bold; text-transform: uppercase; }
  .hdr-address { font-size: 11px; }

  /* Title */
  .rpt-title {
    font-size: 20px; font-weight: bold; text-transform: uppercase;
    text-align: center; padding: 10px 0 4px;
    letter-spacing: 1px;
  }
  .rpt-meta {
    text-align: center; font-size: 11px; padding-bottom: 8px;
  }
  .rpt-meta .sep { color: #666; margin: 0 10px; }

  /* Table */
  table { width: 100%; border-collapse: collapse; font-size: 12px; margin-top: 4px; }
  th {
    background: #cccccc; color: #000;
    padding: 5px 6px; text-align: center;
    border: 1px solid #888; font-weight: bold;
    font-size: 12px;
  }
  td { padding: 4px 6px; border: 1px solid #bbb; vertical-align: middle; font-size: 12px; }
  .right  { text-align: right; }
  .center { text-align: center; }
  .total-row td {
    font-weight: bold;
    background: #e0e0e0 !important;
    border: 1px solid #888;
    text-align: center;
  }

  /* Notes */
  .notes { margin-top: 12px; font-size: 11px; line-height: 1.9; }

  /* Signature */
  .sig-wrap {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    margin-top: 28px;
  }
  .sig-col { width: 45%; text-align: center; }
  .sig-col-title { font-weight: bold; text-transform: uppercase; font-size: 12px; }
  .sig-col-note  { font-size: 11px; font-style: italic; color: #444; margin-top: 2px; }
  .sig-space { height: 52px; }
  .sig-date { font-size: 11px; font-style: italic; margin-bottom: 4px; }
</style>
</head>
<body>

<!-- Hàng 1: Tên hệ thống -->
<div class="hdr-company">MODERN-GENT – HỆ THỐNG QUẢN LÝ BÁN HÀNG POS</div>
<!-- Hàng 2: Địa chỉ -->
<div class="hdr-address">ĐỊA CHỈ: 19, NGUYỄN HỮU THỌ, P. TÂN HƯNG, TP.HCM</div>

<!-- Hàng 3: Trống -->
<br>

<!-- Hàng 4: Tiêu đề -->
<div class="rpt-title">Báo cáo doanh thu</div>

<!-- Hàng 5: Kỳ báo cáo + Xuất lúc cùng hàng -->
<div class="rpt-meta">
  TỪ NGÀY: <?= date('d/m/Y', strtotime($dateFrom)) ?> ĐẾN NGÀY: <?= date('d/m/Y', strtotime($dateTo)) ?>
  <span class="sep">|</span>
  Xuất lúc: <?= $reportDate ?>
</div>

<!-- Hàng 6: Trống -->
<br>

<!-- Hàng 7+: Bảng đơn hàng -->
<?php
  $totalAmt     = 0;
  $totalRevenue = $stats['total_revenue']  ?? 0;
  $totalProfit  = $profit ?? 0;
?>
<table>
  <thead>
    <tr>
      <th style="width:4%">STT</th>
      <th style="width:12%">Mã đơn hàng</th>
      <th style="width:12%">Ngày giờ</th>
      <th style="width:18%">Khách hàng</th>
      <th style="width:15%">Nhân viên</th>
      <th style="width:11%">Tổng tiền (₫)</th>
      <th style="width:9%">Thanh toán</th>
      <th style="width:10%">Doanh thu (₫)</th>
      <th style="width:10%">Lợi nhuận (₫)</th>
    </tr>
  </thead>
  <tbody>
    <?php if (empty($orders)): ?>
    <tr><td colspan="9" class="center" style="padding:10px;color:#888;">Không có đơn hàng trong kỳ này</td></tr>
    <?php else: ?>
      <?php
        $i = 1;
        foreach ($orders as $o):
          $totalAmt  += $o['total_amount'];
          $lineProfit = isset($o['cost_total']) ? ($o['total_amount'] - $o['cost_total']) : '';
          $pmLabel    = ['cash'=>'Tiền mặt','card'=>'Thẻ','transfer'=>'Chuyển khoản'][$o['payment_method']] ?? ucfirst($o['payment_method']);
      ?>
      <tr>
        <td class="center"><?= $i++ ?></td>
        <td><?= htmlspecialchars($o['order_number']) ?></td>
        <td class="center"><?= date('d/m/Y H:i', strtotime($o['order_date'])) ?></td>
        <td><?= htmlspecialchars($o['customer_name'] ?? 'Khách lẻ') ?></td>
        <td><?= htmlspecialchars($o['staff_name']) ?></td>
        <td class="right"><?= number_format($o['total_amount'], 0, ',', '.') ?></td>
        <td class="center"><?= $pmLabel ?></td>
        <td class="right"><?= number_format($o['total_amount'], 0, ',', '.') ?></td>
        <td class="right"><?= $lineProfit !== '' ? number_format($lineProfit, 0, ',', '.') : '–' ?></td>
      </tr>
      <?php endforeach; ?>
    <?php endif; ?>
    <!-- TỔNG CỘNG -->
    <tr class="total-row">
      <td colspan="5">TỔNG CỘNG:</td>
      <td class="right"><?= number_format($totalAmt, 0, ',', '.') ?></td>
      <td></td>
      <td class="right"><?= number_format($totalRevenue, 0, ',', '.') ?></td>
      <td class="right"><?= number_format($totalProfit, 0, ',', '.') ?></td>
    </tr>
  </tbody>
</table>

<!-- Lưu ý -->
<div class="notes">
  Lưu ý:<br>
  • Doanh thu = Tổng tiền thu từ khách hàng trong kỳ báo cáo.<br>
  • Lợi nhuận = Doanh thu – Chi phí nhập hàng (giá vốn). Giá trị âm thể hiện lỗ.<br>
  • Số liệu chỉ bao gồm đơn hàng đã hoàn thành trong khoảng thời gian được chọn.
</div>

<!-- Chữ ký 2 cột – ngang nhau -->
<!-- Dòng ngày tháng năm căn phải, nằm trên Kế toán trưởng -->
<div style="text-align:right; font-size:11px; font-style:italic; margin-top:28px; width:100%;">
  <span style="display:inline-block; width:45%; text-align:center;">Ngày.....tháng.....năm..........</span>
</div>
<table style="width:100%; border:none; border-collapse:collapse; margin-top:0;">
  <tr>
    <td style="width:45%; text-align:center; border:none; padding-top:4px;">
      <div style="font-weight:bold; text-transform:uppercase; font-size:12px;">Người lập biểu</div>
      <div style="font-size:11px; font-style:italic; color:#444; margin-top:2px;">(Ký, họ tên)</div>
      <div style="height:52px;"></div>
    </td>
    <td style="width:10%; border:none;"></td>
    <td style="width:45%; text-align:center; border:none; padding-top:4px;">
      <div style="font-weight:bold; text-transform:uppercase; font-size:12px;">Kế toán trưởng</div>
      <div style="font-size:11px; font-style:italic; color:#444; margin-top:2px;">(Ký, họ tên)</div>
      <div style="height:52px;"></div>
    </td>
  </tr>
</table>

</body>
</html>
