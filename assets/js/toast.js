/**
 * Global Toast Notification System
 * Dùng chung cho tất cả các trang (admin, staff)
 */

(function () {
    // Tạo container nếu chưa có
    function getContainer() {
        var c = document.getElementById('globalToastContainer');
        if (!c) {
            c = document.createElement('div');
            c.id = 'globalToastContainer';
            document.body.appendChild(c);
        }
        return c;
    }

    /**
     * Hiển thị toast notification
     * @param {string} message  - Nội dung (hỗ trợ HTML)
     * @param {string} type     - 'success' | 'error' | 'warning' | 'info'
     * @param {number} duration - Thời gian hiển thị (ms), mặc định 5000
     */
    window.showToast = function (message, type, duration) {
        type = type || 'info';
        duration = duration !== undefined ? duration : 5000;

        var icons = {
            success: '<i class="fas fa-check-circle"></i>',
            error: '<i class="fas fa-times-circle"></i>',
            warning: '<i class="fas fa-exclamation-triangle"></i>',
            info: '<i class="fas fa-info-circle"></i>'
        };

        var id = 'toast-' + Date.now() + '-' + Math.floor(Math.random() * 1000);
        var toast = document.createElement('div');
        toast.className = 'g-toast g-toast-' + type;
        toast.id = id;
        toast.innerHTML =
            '<span class="g-toast-icon">' + (icons[type] || icons.info) + '</span>' +
            '<span class="g-toast-message">' + message + '</span>' +
            '<button class="g-toast-close" onclick="dismissToast(\'' + id + '\')">' +
            '<i class="fas fa-times"></i></button>' +
            '<div class="g-toast-progress"></div>';

        getContainer().appendChild(toast);

        // Trigger animation
        requestAnimationFrame(function () {
            requestAnimationFrame(function () {
                toast.classList.add('g-toast-show');
            });
        });

        // Progress bar
        var progress = toast.querySelector('.g-toast-progress');
        if (duration > 0 && progress) {
            progress.style.transition = 'width ' + duration + 'ms linear';
            requestAnimationFrame(function () {
                requestAnimationFrame(function () {
                    progress.style.width = '0%';
                });
            });
        }

        // Auto dismiss
        if (duration > 0) {
            setTimeout(function () { dismissToast(id); }, duration);
        }

        return id;
    };

    window.dismissToast = function (id) {
        var toast = document.getElementById(id);
        if (!toast) return;
        toast.classList.remove('g-toast-show');
        toast.classList.add('g-toast-hide');
        setTimeout(function () {
            if (toast.parentNode) toast.parentNode.removeChild(toast);
        }, 350);
    };

    /**
     * Đọc hidden alert divs từ PHP và hiển thị toast
     * Được gọi sau DOMContentLoaded
     */
    function processPhpAlerts() {
        var alertMap = {
            'alert-success': 'success',
            'alert-danger': 'error',
            'alert-warning': 'warning',
            'alert-info': 'info'
        };

        var alerts = document.querySelectorAll('.php-alert[data-toast]');
        alerts.forEach(function (el) {
            var type = el.getAttribute('data-toast-type') || 'info';
            var msg = el.getAttribute('data-toast-msg') || el.textContent.trim();
            if (msg) {
                showToast(msg, type, 5000);
            }
            el.remove();
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', processPhpAlerts);
    } else {
        processPhpAlerts();
    }
})();
