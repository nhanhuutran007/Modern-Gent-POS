/**
 * customers.js – JavaScript for Customer management page.
 *
 * Expects window.CUSTOMERS_CONFIG to be set before this script runs:
 * {
 *   canEdit:  boolean,   // true for admin & staff
 *   isAdmin:  boolean    // true for admin only
 * }
 */

(function () {
    'use strict';

    var cfg = window.CUSTOMERS_CONFIG || { canEdit: false, isAdmin: false };

    /* ── Live search / filter in customer table ── */
    $(document).ready(function () {
        $('#searchCustomer').on('keyup', function () {
            var value = $(this).val().toLowerCase();
            $('#customerTable tbody tr').filter(function () {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
            });
        });

        /* ── Bootstrap Popover for membership tier badges ── */
        var tierBadges = document.querySelectorAll('.member-tier-badge[data-bs-toggle="popover"]');
        tierBadges.forEach(function (el) {
            new bootstrap.Popover(el, {
                html: true,
                trigger: 'hover focus',
                placement: el.dataset.bsPlacement || 'right'
            });
        });
    });

    /* ── Edit customer (open modal) ── */
    window.editCustomer = function (customer) {
        if (!cfg.canEdit) return;
        var modal = document.getElementById('editCustomerModal');
        if (!modal) return;
        document.getElementById('edit_customer_id').value = customer.customer_id;
        document.getElementById('edit_fullname').value = customer.fullname;
        document.getElementById('edit_phone').value = customer.phone || '';
        document.getElementById('edit_address').value = customer.address || '';
        new bootstrap.Modal(modal).show();
    };

    /* Alias used from list-row quick-edit button */
    window.editCustomerFromList = function (customer) {
        window.editCustomer(customer);
    };

    /* ── Confirm delete customer (open modal) ── */
    window.confirmDeleteCustomer = function (id, name) {
        if (!cfg.isAdmin) return;
        var modal = document.getElementById('deleteCustomerModal');
        if (!modal) return;
        document.getElementById('delete_customer_id').value = id;
        document.getElementById('deleteCustomerName').textContent = name;
        new bootstrap.Modal(modal).show();
    };

}());
