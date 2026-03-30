/**
 * POS Page JavaScript
 * File: assets/js/pos.js
 *
 * Yêu cầu:
 *  - jQuery
 *  - Bootstrap (spinner)
 *  - Font Awesome (icons)
 *  - Biến toàn cục: POS_CSRF_TOKEN (inject từ PHP trong pos_content.php)
 */

$(document).ready(function () {
    console.log('POS JavaScript loaded, jQuery version:', $.fn.jquery);

    // ===================== TOAST SYSTEM =====================
    window.showToast = function (message, type, duration) {
        type = type || 'info';
        duration = duration || 5000;

        var icons = {
            success: '<i class="fas fa-check-circle"></i>',
            error: '<i class="fas fa-times-circle"></i>',
            warning: '<i class="fas fa-exclamation-triangle"></i>',
            info: '<i class="fas fa-info-circle"></i>'
        };

        var $toast = $(
            '<div class="pos-toast toast-' + type + '">' +
            '<span class="toast-icon">' + (icons[type] || icons.info) + '</span>' +
            '<span class="toast-body">' + message + '</span>' +
            '<button class="toast-close" title="Đóng">&times;</button>' +
            '<span class="toast-bar"></span>' +
            '</div>'
        );

        $('#toastContainer').append($toast);

        // Trigger slide-in (double rAF để CSS transition kích hoạt)
        requestAnimationFrame(function () {
            requestAnimationFrame(function () {
                $toast.addClass('show');
            });
        });

        // Auto dismiss
        var timer = setTimeout(function () { dismissToast($toast); }, duration);

        // Click để đóng sớm
        $toast.on('click', function () {
            clearTimeout(timer);
            dismissToast($toast);
        });
    };

    function dismissToast($toast) {
        $toast.removeClass('show').addClass('hide');
        setTimeout(function () { $toast.remove(); }, 380);
    }
    // =========================================================

    var cart = [];
    var customerId = null;
    var searchTimeout = null;
    var selectedSuggestionIndex = -1;

    // =================== BARCODE / PRODUCT SEARCH ===================

    $('#barcodeInput').on('input', function () {
        var keyword = $(this).val().trim();
        console.log('Input event triggered, keyword:', keyword);

        if (searchTimeout) clearTimeout(searchTimeout);

        if (!keyword) {
            $('#searchResults').html('');
            return;
        }

        // Debounce 500ms — đủ để barcode scanner gửi Enter trước
        searchTimeout = setTimeout(function () {
            searchProductAutocomplete(keyword);
        }, 500);
    });

    $('#barcodeInput').on('keydown', function (e) {
        var suggestions = $('#searchResults .autocomplete-item');

        if (e.which === 13) { // Enter
            e.preventDefault();
            if (searchTimeout) { clearTimeout(searchTimeout); searchTimeout = null; }

            if (selectedSuggestionIndex >= 0 && suggestions.length > 0) {
                $(suggestions[selectedSuggestionIndex]).click();
            } else {
                searchByBarcode();
            }
        } else if (e.which === 38) { // Arrow Up
            e.preventDefault();
            if (suggestions.length > 0) {
                selectedSuggestionIndex = selectedSuggestionIndex <= 0
                    ? suggestions.length - 1
                    : selectedSuggestionIndex - 1;
                updateSuggestionHighlight(suggestions);
            }
        } else if (e.which === 40) { // Arrow Down
            e.preventDefault();
            if (suggestions.length > 0) {
                selectedSuggestionIndex = selectedSuggestionIndex >= suggestions.length - 1
                    ? 0
                    : selectedSuggestionIndex + 1;
                updateSuggestionHighlight(suggestions);
            }
        } else if (e.which === 27) { // Escape
            $('#searchResults').html('');
            selectedSuggestionIndex = -1;
        }
    });

    function updateSuggestionHighlight(suggestions) {
        suggestions.removeClass('active');
        if (selectedSuggestionIndex >= 0) {
            $(suggestions[selectedSuggestionIndex]).addClass('active');
        }
    }

    function searchByBarcode() {
        var keyword = $('#barcodeInput').val().trim();
        if (!keyword) return;
        console.log('Barcode lookup:', keyword);

        $.ajax({
            url: '/modern-gent/api/barcode_lookup.php',
            method: 'GET',
            dataType: 'json',
            data: { barcode: keyword },
            success: function (response) {
                console.log('Barcode lookup response:', response);
                if (response.success && response.found) {
                    if (response.multiple && response.all_products && response.all_products.length > 1) {
                        showAutocompleteResults(response.all_products);
                    } else {
                        selectProduct(response.product);
                        $('#barcodeInput').val('').focus();
                        $('#searchResults').html('');
                    }
                } else {
                    $('#searchResults').html(
                        '<div class="autocomplete-no-results">' +
                        '<i class="fas fa-exclamation-circle"></i> Không tìm thấy sản phẩm với mã vạch: <strong>' + keyword + '</strong>' +
                        '</div>'
                    );
                    $('#barcodeInput').select();
                }
            },
            error: function (xhr, status, error) {
                console.error('Barcode lookup error:', { xhr: xhr, status: status, error: error });
                $('#searchResults').html('<div class="autocomplete-no-results">Lỗi khi tìm kiếm sản phẩm!</div>');
            }
        });
    }

    function searchProductAutocomplete(keyword) {
        console.log('Autocomplete searching for:', keyword);
        $.ajax({
            url: '/modern-gent/api/product_search.php',
            method: 'GET',
            dataType: 'json',
            data: { keyword: keyword },
            success: function (response) {
                console.log('Autocomplete response:', response);
                if (response.success && response.products && response.products.length > 0) {
                    showAutocompleteResults(response.products);
                } else {
                    $('#searchResults').html('');
                }
            },
            error: function (xhr, status, error) {
                console.error('Autocomplete error:', { xhr: xhr, status: status, error: error });
                console.error('Response text:', xhr.responseText);
            }
        });
    }

    function showAutocompleteResults(products) {
        selectedSuggestionIndex = -1;
        var html = '<div class="autocomplete-dropdown">';

        products.forEach(function (product, index) {
            var stockBadge = product.stock_quantity > 0
                ? '<span class="badge bg-success">Còn ' + product.stock_quantity + '</span>'
                : '<span class="badge bg-danger">Hết hàng</span>';

            html +=
                '<div class="autocomplete-item" data-index="' + index + '" onclick=\'selectProduct(' + JSON.stringify(product) + ')\'>' +
                '<div class="d-flex justify-content-between align-items-start">' +
                '<div class="flex-grow-1">' +
                '<strong>' + product.product_name + '</strong><br>' +
                '<small class="text-muted">Mã: ' + (product.barcode || 'N/A') + '</small>' +
                '</div>' +
                '<div class="text-end">' +
                '<div class="text-success fw-bold">' + formatCurrency(product.selling_price) + '</div>' +
                stockBadge +
                '</div>' +
                '</div>' +
                '</div>';
        });

        html += '</div>';
        $('#searchResults').html(html);
        console.log('HTML set, element count:', $('#searchResults .autocomplete-item').length);
    }

    window.selectProduct = function (product) {
        if (product.stock_quantity <= 0) {
            showToast('Sản phẩm <strong>' + product.product_name + '</strong> đã hết hàng!', 'warning');
            return;
        }
        addToCart(product);
        $('#searchResults').html('');
        selectedSuggestionIndex = -1;
    };

    // =================== CUSTOMER LOOKUP + AUTOCOMPLETE ===================

    var phoneSearchTimeout = null;
    var customerDropdownIndex = -1;

    // Bất kỳ gõ gì vào ô SĐT → hiện form mới ngay + gọi autocomplete
    $('#customerPhone').on('input', function () {
        var keyword = $(this).val().trim();
        $('#phoneMessage').html('');
        if (phoneSearchTimeout) clearTimeout(phoneSearchTimeout);

        if (!keyword) {
            clearCustomer(true);
            closeCustomerDropdown();
            return;
        }

        // Hiện form khách mới ngay khi bắt đầu gõ (sẽ ẩn lại nếu tìm được khách)
        $('#customerInfo').hide();
        $('#newCustomerForm').show();
        $('#btnClearCustomer').removeClass('d-none');

        // Debounce 350ms cho autocomplete
        phoneSearchTimeout = setTimeout(function () {
            searchCustomerAutocomplete(keyword);
        }, 350);
    });

    // Điều hướng dropdown bằng bàn phím
    $('#customerPhone').on('keydown', function (e) {
        var $items = $('#customerDropdown .customer-dropdown-item');

        if (e.which === 40) { // Arrow Down
            e.preventDefault();
            customerDropdownIndex = customerDropdownIndex >= $items.length - 1 ? 0 : customerDropdownIndex + 1;
            $items.removeClass('active').eq(customerDropdownIndex).addClass('active');
        } else if (e.which === 38) { // Arrow Up
            e.preventDefault();
            customerDropdownIndex = customerDropdownIndex <= 0 ? $items.length - 1 : customerDropdownIndex - 1;
            $items.removeClass('active').eq(customerDropdownIndex).addClass('active');
        } else if (e.which === 13) { // Enter
            e.preventDefault();
            if (phoneSearchTimeout) clearTimeout(phoneSearchTimeout);
            if ($items.length > 0 && customerDropdownIndex >= 0) {
                // Chọn item đang highlight trong dropdown
                $items.eq(customerDropdownIndex).trigger('click');
            } else {
                // Không có dropdown → tìm chính xác theo SĐT
                var phone = $(this).val().trim();
                if (phone) doExactLookupCustomer(phone);
            }
        } else if (e.which === 27) { // Escape
            closeCustomerDropdown();
        }
    });

    // Đóng dropdown khi click ngoài
    $(document).on('click', function (e) {
        if (!$(e.target).closest('.customer-phone-wrapper').length) {
            closeCustomerDropdown();
        }
    });

    // Tìm kiếm gợi ý theo tên hoặc SĐT
    function searchCustomerAutocomplete(keyword) {
        $.ajax({
            url: '/modern-gent/api/customer_search.php',
            method: 'GET',
            dataType: 'json',
            data: { keyword: keyword },
            success: function (response) {
                if (response.success && response.customers && response.customers.length > 0) {
                    renderCustomerDropdown(response.customers, keyword);
                } else {
                    closeCustomerDropdown();
                }
            },
            error: function () {
                closeCustomerDropdown();
            }
        });
    }

    // Render dropdown gợi ý khách hàng
    function renderCustomerDropdown(customers, keyword) {
        customerDropdownIndex = -1;
        var html = '';

        customers.forEach(function (c) {
            var initial = c.fullname ? c.fullname.charAt(0).toUpperCase() : '?';
            var levelBadge = {
                bronze: '<span class="badge bg-secondary">Bronze</span>',
                silver: '<span class="badge bg-secondary" style="background:#aaa!important">Silver</span>',
                gold: '<span class="badge bg-warning text-dark">Gold</span>',
                platinum: '<span class="badge bg-info">Platinum</span>'
            }[c.membership_level] || '';

            html +=
                '<div class="customer-dropdown-item" data-customer=\'' + JSON.stringify(c).replace(/'/g, '&#39;') + '\'>' +
                '<div class="cdi-avatar">' + initial + '</div>' +
                '<div class="cdi-info">' +
                '<div class="cdi-name">' + escapeHtml(c.fullname) + ' ' + levelBadge + '</div>' +
                '<div class="cdi-phone"><i class="fas fa-phone fa-xs me-1"></i>' + escapeHtml(c.phone) + '</div>' +
                '</div>' +
                '</div>';
        });

        // Thêm option "Tạo khách mới" ở cuối
        html +=
            '<div class="customer-dropdown-item customer-dropdown-new" data-new="1">' +
            '<div class="cdi-avatar" style="background:linear-gradient(135deg,#22c55e,#16a34a)"><i class="fas fa-user-plus"></i></div>' +
            '<div class="cdi-info">' +
            '<div class="cdi-name">Tạo khách hàng mới</div>' +
            '<div class="cdi-phone">Nhập tên để hoàn tất đăng ký</div>' +
            '</div>' +
            '</div>';

        var $dropdown = $('#customerDropdown');
        $dropdown.html(html).show();

        // Sự kiện click cho từng item
        $dropdown.find('.customer-dropdown-item:not([data-new])').on('click', function () {
            var customer = JSON.parse($(this).attr('data-customer'));
            selectCustomerFromDropdown(customer);
        });

        $dropdown.find('[data-new]').on('click', function () {
            closeCustomerDropdown();
            showNewCustomerHint($('#customerPhone').val().trim());
        });
    }

    // Chọn khách từ dropdown → điền thông tin
    function selectCustomerFromDropdown(customer) {
        customerId = customer.customer_id;
        $('#customerPhone').val(customer.phone);
        $('#customerName').text(customer.fullname);
        $('#customerAddress').text(customer.address || 'Chưa có');

        var levelMap = { bronze: 'BRONZE', silver: 'SILVER', gold: 'GOLD', platinum: 'PLATINUM' };
        var badgeColor = { bronze: 'secondary', silver: 'secondary', gold: 'warning', platinum: 'info' };
        var lvl = customer.membership_level || 'bronze';
        $('#customerLevel').html('<span class="badge bg-' + (badgeColor[lvl] || 'secondary') + '">' + (levelMap[lvl] || lvl.toUpperCase()) + '</span>');

        $('#customerInfo').show();
        $('#newCustomerForm').hide();
        $('#btnClearCustomer').removeClass('d-none');
        $('#phoneMessage').html('<span class="text-success"><i class="fas fa-check-circle"></i> Đã chọn: <strong>' + escapeHtml(customer.fullname) + '</strong></span>');
        closeCustomerDropdown();
    }

    // Hiện form khách mới (silent, không thông báo)
    function showNewCustomerHint() {
        $('#customerInfo').hide();
        $('#newCustomerForm').show();
        $('#btnClearCustomer').removeClass('d-none');
    }

    // Tìm chính xác theo SĐT (khi nhấn nút search hoặc Enter mà không có dropdown)
    function doExactLookupCustomer(phone) {
        $('#lookupIcon').addClass('d-none');
        $('#lookupSpinner').removeClass('d-none');
        $('#btnLookupCustomer').prop('disabled', true);

        $.ajax({
            url: '/modern-gent/api/customer_lookup.php',
            method: 'GET',
            dataType: 'json',
            data: { phone: phone },
            success: function (response) {
                if (response.success && response.found) {
                    selectCustomerFromDropdown(response.customer);
                } else {
                    customerId = null;
                    showNewCustomerHint();
                }
            },
            error: function () {
                customerId = null;
                $('#phoneMessage').html('<span class="text-danger"><i class="fas fa-times-circle"></i> Lỗi kết nối!</span>');
            },
            complete: function () {
                $('#lookupIcon').removeClass('d-none');
                $('#lookupSpinner').addClass('d-none');
                $('#btnLookupCustomer').prop('disabled', false);
            }
        });
    }

    function closeCustomerDropdown() {
        $('#customerDropdown').hide().html('');
        customerDropdownIndex = -1;
    }

    function escapeHtml(str) {
        if (!str) return '';
        return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    window.lookupCustomer = function () {
        var phone = $('#customerPhone').val().trim();
        if (!phone) {
            $('#phoneMessage').html('<span class="text-danger"><i class="fas fa-exclamation-circle"></i> Vui lòng nhập số điện thoại!</span>');
            $('#customerPhone').focus();
            return;
        }
        if (phoneSearchTimeout) clearTimeout(phoneSearchTimeout);
        closeCustomerDropdown();
        doExactLookupCustomer(phone);
    };

    window.clearCustomer = function (softReset) {
        customerId = null;
        if (!softReset) $('#customerPhone').val('');
        $('#newCustomerName').val('');
        $('#newCustomerAddress').val('');
        $('#customerInfo').hide();
        $('#newCustomerForm').hide();
        $('#btnClearCustomer').addClass('d-none');
        $('#phoneMessage').html('');
        closeCustomerDropdown();
    };


    // =================== CART ===================

    window.updateQuantity = function (index, newQuantity) {
        if (newQuantity < 1) {
            window.removeFromCart(index);
            return;
        }
        cart[index].quantity = newQuantity;
        cart[index].subtotal = cart[index].quantity * cart[index].selling_price;
        renderCart();
    };

    window.removeFromCart = function (index) {
        cart.splice(index, 1);
        renderCart();
    };

    window.clearCart = function () {
        if (confirm('Xóa toàn bộ giỏ hàng?')) {
            cart = [];
            $('#discountValue').val('');
            $('#discountDisplay').text('');
            renderCart();
        }
    };

    // Tính giảm giá và cập nhật tổng
    window.recalcTotals = function () {
        var subtotal = cart.reduce(function (sum, item) { return sum + item.subtotal; }, 0);
        var discountVal = parseFloat($('#discountValue').val()) || 0;
        var discountType = $('#discountType').val();
        var discountAmount = 0;

        if (discountVal > 0) {
            if (discountType === 'percent') {
                // Giới hạn tối đa 100%
                discountVal = Math.min(discountVal, 100);
                discountAmount = subtotal * discountVal / 100;
                $('#discountDisplay').text('- ' + formatCurrency(discountAmount));
            } else {
                // Giảm cố định, không vượt subtotal
                discountAmount = Math.min(discountVal, subtotal);
                $('#discountDisplay').text('- ' + formatCurrency(discountAmount));
            }
        } else {
            $('#discountDisplay').text('');
        }

        var total = Math.max(subtotal - discountAmount, 0);
        $('#totalDisplay').text(formatCurrency(total));
        window.calculateChange();
    };

    window.calculateChange = function () {
        var subtotal = cart.reduce(function (sum, item) { return sum + item.subtotal; }, 0);
        var discountVal = parseFloat($('#discountValue').val()) || 0;
        var discountType = $('#discountType').val();
        var discountAmount = 0;
        if (discountVal > 0) {
            discountAmount = discountType === 'percent'
                ? subtotal * Math.min(discountVal, 100) / 100
                : Math.min(discountVal, subtotal);
        }
        var total = Math.max(subtotal - discountAmount, 0);
        var paid = parseFloat($('#amountPaid').val()) || 0;
        var change = paid - total;
        $('#changeAmount').val(change >= 0 ? formatCurrency(change) : '0 ₫');
    };


    // =================== CHECKOUT ===================

    window.processCheckout = function () {
        if (cart.length === 0) {
            showToast('Giỏ hàng trống! Vui lòng thêm sản phẩm.', 'warning');
            return;
        }

        var subtotal = cart.reduce(function (sum, item) { return sum + item.subtotal; }, 0);
        var discountVal = parseFloat($('#discountValue').val()) || 0;
        var discountType = $('#discountType').val();
        var discountAmount = 0;
        if (discountVal > 0) {
            discountAmount = discountType === 'percent'
                ? subtotal * Math.min(discountVal, 100) / 100
                : Math.min(discountVal, subtotal);
        }
        var total = Math.max(subtotal - discountAmount, 0);
        var paid = parseFloat($('#amountPaid').val()) || 0;

        if (paid < total) {
            showToast('Số tiền khách đưa không đủ để thanh toán!', 'warning');
            return;
        }

        var customerPhone = $('#customerPhone').val().trim();
        var customerName = $('#newCustomerName').val().trim();
        var customerAddress = $('#newCustomerAddress').val().trim();

        if (customerPhone && !customerId && !customerName) {
            showToast('Vui lòng nhập tên khách hàng mới!', 'warning');
            return;
        }

        var formData = new FormData();
        formData.append('csrf_token', window.POS_CSRF_TOKEN || '');
        formData.append('customer_phone', customerPhone);
        formData.append('customer_name', customerName);
        formData.append('customer_address', customerAddress);
        formData.append('cart_items', JSON.stringify(cart));
        formData.append('subtotal', subtotal);
        formData.append('discount', discountAmount);
        formData.append('total_amount', total);
        formData.append('amount_paid', paid);
        formData.append('payment_method', $('#paymentMethod').val());

        $.ajax({
            url: '/modern-gent/index.php?route=checkout',
            method: 'POST',
            dataType: 'json',
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                if (response.success) {
                    showToast('✅ Thanh toán thành công! Mã đơn: <strong>' + response.order_number + '</strong>', 'success', 6000);

                    // Hiển thị hóa đơn PDF để nhân viên xem và xác nhận in
                    if (typeof window.showInvoicePreview === 'function') {
                        window.showInvoicePreview(response.order_id);
                    }

                    cart = [];
                    window.clearCustomer();
                    $('#amountPaid').val('');
                    $('#discountValue').val('');
                    $('#discountDisplay').text('');
                    renderCart();
                    $('#barcodeInput').focus();
                } else {
                    showToast('Lỗi: ' + (response.message || 'Không xác định'), 'error');
                }
            },
            error: function (xhr) {
                console.error('Checkout error:', xhr.status, xhr.responseText);
                showToast('Lỗi khi xử lý thanh toán! (HTTP ' + xhr.status + ')', 'error');
            }
        });
    };

    // =================== HELPERS ===================

    function addToCart(product) {
        var totalInCart = cart
            .filter(function (item) { return item.product_id === product.product_id; })
            .reduce(function (sum, item) { return sum + item.quantity; }, 0);

        if (totalInCart >= product.stock_quantity) {
            showToast('Không đủ tồn kho! <strong>' + product.product_name + '</strong> chỉ còn ' + product.stock_quantity + ' sản phẩm.', 'warning');
            return;
        }

        var existingItem = cart.find(function (item) { return item.product_id === product.product_id; });
        if (existingItem) {
            existingItem.quantity++;
            existingItem.subtotal = existingItem.quantity * existingItem.selling_price;
        } else {
            cart.push({
                product_id: product.product_id,
                product_name: product.product_name,
                selling_price: parseFloat(product.selling_price),
                stock_quantity: parseInt(product.stock_quantity),
                quantity: 1,
                subtotal: parseFloat(product.selling_price)
            });
        }

        renderCart();
        $('#barcodeInput').val('').focus();
        $('#searchResults').html('');
    }

    function renderCart() {
        if (cart.length === 0) {
            $('#cartItems').html(
                '<p class="text-muted text-center py-5">' +
                '<i class="fas fa-shopping-cart fa-3x mb-3"></i><br>' +
                'Giỏ hàng trống. Quét mã vạch để thêm sản phẩm.' +
                '</p>'
            );
            updateTotals();
            return;
        }

        var html = '';
        cart.forEach(function (item, index) {
            var atMax = item.quantity >= item.stock_quantity;
            var stockLabel = atMax
                ? '<span class="text-danger fw-semibold">Tồn: ' + item.stock_quantity + '</span>'
                : '<span class="text-muted">Tồn: ' + item.stock_quantity + '</span>';

            html +=
                '<div class="cart-item">' +
                '<div class="d-flex justify-content-between align-items-start">' +
                '<div class="flex-grow-1">' +
                '<h6 class="mb-1">' + item.product_name + '</h6>' +
                '<p class="mb-0">' +
                '<span class="text-muted">' + formatCurrency(item.selling_price) + ' &times; ' + item.quantity + '</span>' +
                '&ensp;' + stockLabel +
                '</p>' +
                '</div>' +
                '<div class="text-end">' +
                '<h6 class="text-success mb-2">' + formatCurrency(item.subtotal) + '</h6>' +
                '<div class="btn-group btn-group-sm">' +
                '<button class="btn btn-outline-secondary" onclick="updateQuantity(' + index + ',' + (item.quantity - 1) + ')">' +
                '<i class="fas fa-minus"></i>' +
                '</button>' +
                '<button class="btn btn-outline-secondary' + (atMax ? ' disabled' : '') + '"' +
                (atMax ? ' disabled title="Đã đạt tồn kho tối đa"' : ' onclick="updateQuantity(' + index + ',' + (item.quantity + 1) + ')"') +
                '><i class="fas fa-plus"></i></button>' +
                '<button class="btn btn-outline-danger" onclick="removeFromCart(' + index + ')">' +
                '<i class="fas fa-trash"></i>' +
                '</button>' +
                '</div>' +
                '</div>' +
                '</div>' +
                '</div>';
        });

        $('#cartItems').html(html);
        updateTotals();
    }


    function updateTotals() {
        var subtotal = cart.reduce(function (sum, item) { return sum + item.subtotal; }, 0);
        $('#subtotalDisplay').text(formatCurrency(subtotal));
        // recalcTotals sẽ tự cập nhật discountDisplay, totalDisplay và changeAmount
        window.recalcTotals();
    }

    function formatCurrency(amount) {
        return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(amount);
    }

    // =================== INIT ===================
    renderCart();
    $('#barcodeInput').focus();
});
