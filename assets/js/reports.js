/**
 * reports.js – Chart initialization for Admin Reports page.
 *
 * Expects window.REPORTS_DATA to be set before this script runs:
 * {
 *   dailySales:   [{ date, revenue, order_count }, ...],
 *   topProducts:  [{ product_name, total_quantity, total_revenue }, ...]
 * }
 */

(function () {
    'use strict';

    var data = window.REPORTS_DATA || { dailySales: [], topProducts: [] };
    var viVN = new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' });

    /* ── Helper: format date yyyy-mm-dd → dd/MM ── */
    function fmtDate(d) {
        var p = d.split('-');
        return p[2] + '/' + p[1];
    }

    /* ════════════════════════════════════════════
       Biểu đồ: Doanh thu theo ngày (Line)
    ════════════════════════════════════════════ */
    var revenueEl = document.getElementById('revenueChart');
    if (revenueEl && data.dailySales.length) {
        var rawDates = data.dailySales.map(function (r) { return r.date; });
        var rawRevenue = data.dailySales.map(function (r) { return parseFloat(r.revenue); });
        var rawOrders = data.dailySales.map(function (r) { return parseInt(r.order_count, 10); });

        new Chart(revenueEl, {
            type: 'line',
            data: {
                labels: rawDates.map(fmtDate),
                datasets: [
                    {
                        label: 'Doanh thu',
                        data: rawRevenue,
                        borderColor: 'rgb(59,130,246)',
                        backgroundColor: 'rgba(59,130,246,0.12)',
                        borderWidth: 2.5,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        tension: 0.35,
                        fill: true,
                        yAxisID: 'yRevenue'
                    },
                    {
                        label: 'Số đơn',
                        data: rawOrders,
                        borderColor: 'rgb(16,185,129)',
                        backgroundColor: 'transparent',
                        borderWidth: 2,
                        borderDash: [5, 4],
                        pointRadius: 3,
                        tension: 0.35,
                        yAxisID: 'yOrders'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { position: 'top', labels: { boxWidth: 12 } },
                    tooltip: {
                        callbacks: {
                            label: function (ctx) {
                                if (ctx.dataset.yAxisID === 'yRevenue') {
                                    return ' ' + ctx.dataset.label + ': ' + viVN.format(ctx.raw);
                                }
                                return ' ' + ctx.dataset.label + ': ' + ctx.raw + ' đơn';
                            }
                        }
                    }
                },
                scales: {
                    yRevenue: {
                        type: 'linear',
                        position: 'left',
                        beginAtZero: true,
                        ticks: {
                            callback: function (v) {
                                return v >= 1000000
                                    ? (v / 1000000).toFixed(1) + 'M ₫'
                                    : new Intl.NumberFormat('vi-VN').format(v) + ' ₫';
                            }
                        },
                        grid: { color: 'rgba(0,0,0,0.06)' }
                    },
                    yOrders: {
                        type: 'linear',
                        position: 'right',
                        beginAtZero: true,
                        ticks: { stepSize: 1 },
                        grid: { drawOnChartArea: false }
                    }
                }
            }
        });
    }

    /* ════════════════════════════════════════════
       Biểu đồ: Top 5 sản phẩm bán chạy (Doughnut)
    ════════════════════════════════════════════ */
    var topEl = document.getElementById('topProductsChart');
    if (topEl && data.topProducts.length) {
        var top5 = data.topProducts.slice(0, 5);
        var topLabels = top5.map(function (r) { return r.product_name; });
        var topQty = top5.map(function (r) { return parseInt(r.total_quantity, 10); });
        var topRevenue = top5.map(function (r) { return parseFloat(r.total_revenue); });

        new Chart(topEl, {
            type: 'doughnut',
            data: {
                labels: topLabels,
                datasets: [{
                    label: 'Đã bán',
                    data: topQty,
                    backgroundColor: [
                        'rgba(59,130,246,0.85)',
                        'rgba(16,185,129,0.85)',
                        'rgba(245,158,11,0.85)',
                        'rgba(239,68,68,0.85)',
                        'rgba(139,92,246,0.85)'
                    ],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                cutout: '60%',
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11 } } },
                    tooltip: {
                        callbacks: {
                            label: function (ctx) {
                                var rev = topRevenue[ctx.dataIndex];
                                return [
                                    ' Đã bán: ' + ctx.raw + ' sản phẩm',
                                    ' Doanh thu: ' + viVN.format(rev)
                                ];
                            }
                        }
                    }
                }
            }
        });
    }

}());
