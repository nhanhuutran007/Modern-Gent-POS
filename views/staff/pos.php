<?php
$pageTitle = 'Bán hàng (POS) - Modern Gent POS';
$currentPage = 'pos';
$contentView = __DIR__ . '/pos_content.php';
$additionalCSS = '
<link href="/modern-gent/assets/css/pos-autocomplete.css?v=' . time() . '" rel="stylesheet">
<style>
    .pos-container { min-height: calc(100vh - 100px); }
    .product-search { position: sticky; top: 0; z-index: 100; background: var(--card-bg); padding: 15px; border-bottom: 2px solid var(--border-color); }
    .cart-section { background: var(--bg-secondary); padding: 20px; border-radius: 10px; }
    .cart-item { background: var(--card-bg); padding: 15px; margin-bottom: 10px; border-radius: 8px; border-left: 4px solid #3498db; }
    .total-section { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 10px; margin-top: 20px; }
    .customer-info { background: #e8f5e9; padding: 15px; border-radius: 8px; margin-bottom: 15px; }
    .barcode-input { font-size: 1.2rem; font-weight: bold; }
</style>';
$layoutFile = $_SESSION['role'] === 'admin' ? 'admin_layout.php' : 'staff_layout.php';
include __DIR__ . '/../layouts/' . $layoutFile;
?>
