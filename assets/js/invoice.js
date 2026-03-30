/**
 * invoice.js – HTML-based invoice renderer for Modern Gent POS
 * Renders a printable A4 invoice as HTML inside an iframe.
 * No external library needed. Fully supports Vietnamese (UTF-8).
 *
 * Public API:
 *   window.showInvoicePreview(orderId)  – fetch order → render HTML → show modal
 *   window.printInvoice()               – trigger iframe print
 */

(function () {
    'use strict';

    /* ─── STORE INFO ─────────────────────────────── */
    var STORE = {
        name: 'MODERN GENT',
        tagline: 'Thời trang nam cao cấp',
        address: '123 Đường Thời Trang, Quận 1, TP.HCM',
        phone: '0909 123 456',
        email: 'contact@moderngent.vn',
    };

    /* ─── HELPERS ────────────────────────────────── */
    function fmtCurrency(n) {
        return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(n || 0);
    }

    function fmtDate(dateStr) {
        if (!dateStr) return '—';
        var d = new Date(dateStr);
        var pad = function (n) { return String(n).padStart(2, '0'); };
        return pad(d.getDate()) + '/' + pad(d.getMonth() + 1) + '/' + d.getFullYear()
            + ' ' + pad(d.getHours()) + ':' + pad(d.getMinutes());
    }

    function esc(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function membershipLabel(level) {
        var map = { bronze: 'Bronze', silver: 'Silver', gold: 'Gold', platinum: 'Platinum' };
        return map[level] || '';
    }

    /* ─── HTML BUILDER ────────────────────────────── */
    function buildHtml(order) {
        var cust = order.customer;

        /* Items rows */
        var itemRows = '';
        order.items.forEach(function (item, i) {
            itemRows += '<tr class="' + (i % 2 === 0 ? 'row-even' : 'row-odd') + '">'
                + '<td class="center">' + (i + 1) + '</td>'
                + '<td>' + esc(item.product_name) + '</td>'
                + '<td class="right">' + esc(fmtCurrency(item.selling_price)) + '</td>'
                + '<td class="center">' + item.quantity + '</td>'
                + '<td class="right">' + esc(fmtCurrency(item.subtotal)) + '</td>'
                + '</tr>';
        });

        /* Discount row (only if > 0) */
        var discountRow = '';
        if (order.discount > 0) {
            discountRow = '<tr><td colspan="2" class="label-cell">Giảm giá:</td>'
                + '<td class="value-cell discount">- ' + esc(fmtCurrency(order.discount)) + '</td></tr>';
        }

        return '<!DOCTYPE html>'
            + '<html lang="vi">'
            + '<head>'
            + '<meta charset="UTF-8">'
            + '<meta name="viewport" content="width=device-width, initial-scale=1.0">'
            + '<title>Hóa đơn ' + esc(order.order_number) + '</title>'
            + '<style>'
            + '@import url("https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap");'
            + '* { box-sizing: border-box; margin: 0; padding: 0; }'
            + 'body {'
            + '  font-family: "Be Vietnam Pro", "Segoe UI", Arial, sans-serif;'
            + '  font-size: 12px;'
            + '  color: #222;'
            + '  background: #fff;'
            + '  padding: 0;'
            + '}'
            + '.page {'
            + '  max-width: 210mm;'
            + '  margin: 0 auto;'
            + '  padding: 16mm 14mm 12mm;'
            + '  min-height: 297mm;'
            + '}'
            /* HEADER */
            + '.store-name {'
            + '  text-align: center;'
            + '  font-size: 26px;'
            + '  font-weight: 700;'
            + '  letter-spacing: 3px;'
            + '  color: #111;'
            + '  margin-bottom: 4px;'
            + '}'
            + '.store-tagline {'
            + '  text-align: center;'
            + '  font-size: 11px;'
            + '  color: #888;'
            + '  margin-bottom: 2px;'
            + '}'
            + '.store-contact {'
            + '  text-align: center;'
            + '  font-size: 10.5px;'
            + '  color: #777;'
            + '  margin-bottom: 2px;'
            + '}'
            + '.divider {'
            + '  border: none;'
            + '  border-top: 1.5px solid #ddd;'
            + '  margin: 10px 0;'
            + '}'
            + '.divider-bold {'
            + '  border-top: 2px solid #333;'
            + '}'
            /* TITLE */
            + '.invoice-title {'
            + '  text-align: center;'
            + '  font-size: 18px;'
            + '  font-weight: 700;'
            + '  letter-spacing: 1px;'
            + '  color: #111;'
            + '  margin: 6px 0 10px;'
            + '}'
            /* META GRID */
            + '.meta-grid {'
            + '  display: grid;'
            + '  grid-template-columns: 1fr 1fr;'
            + '  gap: 3px 20px;'
            + '  margin-bottom: 10px;'
            + '  font-size: 11.5px;'
            + '}'
            + '.meta-item { display: flex; gap: 4px; align-items: baseline; }'
            + '.meta-label { color: #888; white-space: nowrap; min-width: 90px; }'
            + '.meta-value { color: #222; font-weight: 500; }'
            /* TABLE */
            + 'table.items {'
            + '  width: 100%;'
            + '  border-collapse: collapse;'
            + '  font-size: 11.5px;'
            + '  margin: 8px 0;'
            + '}'
            + 'table.items thead tr {'
            + '  background: #1e1e1e;'
            + '  color: #fff;'
            + '}'
            + 'table.items thead th {'
            + '  padding: 7px 8px;'
            + '  font-weight: 600;'
            + '  font-size: 11px;'
            + '}'
            + 'table.items tbody td {'
            + '  padding: 6px 8px;'
            + '  border-bottom: 1px solid #f0f0f0;'
            + '}'
            + 'table.items .row-odd { background: #f9f9f9; }'
            + 'table.items .row-even { background: #fff; }'
            + '.center { text-align: center; }'
            + '.right  { text-align: right; }'
            /* TOTALS */
            + '.totals-wrap {'
            + '  display: flex;'
            + '  justify-content: flex-end;'
            + '  margin-top: 6px;'
            + '}'
            + 'table.totals {'
            + '  width: 280px;'
            + '  font-size: 11.5px;'
            + '}'
            + 'table.totals td { padding: 3px 6px; }'
            + '.label-cell { color: #666; text-align: right; }'
            + '.value-cell { text-align: right; font-weight: 500; min-width: 110px; }'
            + '.value-cell.discount { color: #c00; }'
            + '.total-row { font-size: 14px; font-weight: 700; color: #b00; }'
            + '.total-row .label-cell { color: #b00; }'
            /* FOOTER */
            + '.footer {'
            + '  margin-top: 20px;'
            + '  text-align: center;'
            + '  font-size: 10.5px;'
            + '  color: #999;'
            + '  line-height: 1.7;'
            + '}'
            + '.footer .thank-you {'
            + '  font-size: 13px;'
            + '  font-weight: 600;'
            + '  color: #444;'
            + '  margin-bottom: 4px;'
            + '}'
            + '@media print {'
            + '  body { background: #fff; }'
            + '  .page { padding: 10mm 12mm 8mm; }'
            + '}'
            + '</style>'
            + '</head>'
            + '<body>'
            + '<div class="page">'

            /* ── HEADER ── */
            + '<div class="store-name">' + esc(STORE.name) + '</div>'
            + '<div class="store-tagline">' + esc(STORE.tagline) + '</div>'
            + '<div class="store-contact">' + esc(STORE.address) + '</div>'
            + '<div class="store-contact">ĐT: ' + esc(STORE.phone) + '&emsp;|&emsp;' + esc(STORE.email) + '</div>'
            + '<hr class="divider divider-bold">'

            /* ── TITLE ── */
            + '<div class="invoice-title">HÓA ĐƠN BÁN HÀNG</div>'

            /* ── META GRID ── */
            + '<div class="meta-grid">'
            /* Left column */
            + '<div>'
            + '<div class="meta-item"><span class="meta-label">Mã đơn hàng:</span><span class="meta-value">' + esc(order.order_number) + '</span></div>'
            + '<div class="meta-item"><span class="meta-label">Ngày lập:</span><span class="meta-value">' + esc(fmtDate(order.order_date)) + '</span></div>'
            + '<div class="meta-item"><span class="meta-label">Nhân viên:</span><span class="meta-value">' + esc(order.staff_name) + '</span></div>'
            + '<div class="meta-item"><span class="meta-label">Thanh toán:</span><span class="meta-value">' + esc(order.payment_method) + '</span></div>'
            + '</div>'
            /* Right column */
            + '<div>'
            + '<div class="meta-item"><span class="meta-label">Khách hàng:</span><span class="meta-value">' + (cust ? esc(cust.fullname) : 'Khách lẻ') + '</span></div>'
            + '<div class="meta-item"><span class="meta-label">Số điện thoại:</span><span class="meta-value">' + (cust ? esc(cust.phone) : '—') + '</span></div>'
            + '<div class="meta-item"><span class="meta-label">Địa chỉ:</span><span class="meta-value">' + (cust && cust.address ? esc(cust.address) : '—') + '</span></div>'
            + (cust && cust.membership_level ? '<div class="meta-item"><span class="meta-label">Hạng KH:</span><span class="meta-value">' + membershipLabel(cust.membership_level) + '</span></div>' : '')
            + '</div>'
            + '</div>'

            + '<hr class="divider">'

            /* ── ITEMS TABLE ── */
            + '<table class="items">'
            + '<thead><tr>'
            + '<th class="center" style="width:36px">STT</th>'
            + '<th>Tên sản phẩm</th>'
            + '<th class="right" style="width:110px">Đơn giá</th>'
            + '<th class="center" style="width:36px">SL</th>'
            + '<th class="right" style="width:110px">Thành tiền</th>'
            + '</tr></thead>'
            + '<tbody>' + itemRows + '</tbody>'
            + '</table>'

            + '<hr class="divider">'

            /* ── TOTALS ── */
            + '<div class="totals-wrap">'
            + '<table class="totals">'
            + '<tbody>'
            + '<tr><td class="label-cell">Tạm tính:</td><td class="value-cell">' + esc(fmtCurrency(order.subtotal)) + '</td></tr>'
            + discountRow
            + '<tr><td colspan="2"><hr class="divider" style="margin:4px 0"></td></tr>'
            + '<tr class="total-row"><td class="label-cell">TỔNG CỘNG:</td><td class="value-cell">' + esc(fmtCurrency(order.total_amount)) + '</td></tr>'
            + '<tr><td class="label-cell">Tiền khách đưa:</td><td class="value-cell">' + esc(fmtCurrency(order.amount_paid)) + '</td></tr>'
            + '<tr><td class="label-cell">Tiền thừa:</td><td class="value-cell">' + esc(fmtCurrency(order.change_amount)) + '</td></tr>'
            + '</tbody>'
            + '</table>'
            + '</div>'

            /* ── FOOTER ── */
            + '<hr class="divider" style="margin-top:16px">'
            + '<div class="footer">'
            + '<div class="thank-you">Cảm ơn quý khách đã mua hàng tại MODERN GENT!</div>'
            + '<div>Mọi thắc mắc xin liên hệ: ' + esc(STORE.phone) + '</div>'
            + '<div style="margin-top:4px;font-size:10px">* Hàng đã mua không hoàn tiền sau 7 ngày kể từ ngày mua.</div>'
            + '</div>'

            + '</div>'  /* .page */
            + '</body></html>';
    }

    /* ─── PUBLIC: showInvoicePreview ─────────────── */
    window.showInvoicePreview = function (orderId) {
        if (!orderId) return;

        $.ajax({
            url: '/modern-gent/api/get_order.php',
            method: 'GET',
            dataType: 'json',
            data: { order_id: orderId },
            success: function (resp) {
                if (!resp.success) {
                    console.warn('Invoice fetch error:', resp.message);
                    return;
                }

                try {
                    var html = buildHtml(resp.order);
                    var blob = new Blob([html], { type: 'text/html;charset=utf-8' });
                    var blobUrl = URL.createObjectURL(blob);

                    $('#invoiceFrame').attr('src', blobUrl);
                    window._invoiceBlobUrl = blobUrl;

                    var modal = new bootstrap.Modal(document.getElementById('invoiceModal'));
                    modal.show();
                } catch (e) {
                    console.error('Invoice render error:', e);
                }
            },
            error: function (xhr) {
                console.error('Invoice AJAX error:', xhr.status, xhr.responseText);
            }
        });
    };

    /* ─── PUBLIC: printInvoice ───────────────────── */
    window.printInvoice = function () {
        var frame = document.getElementById('invoiceFrame');
        if (frame && frame.contentWindow) {
            frame.contentWindow.focus();
            frame.contentWindow.print();
        }
    };

}());
