/**
 * dashboard.js — Admin Dashboard Charts
 * Data is injected by PHP via window.dashData before this script runs.
 */
(function () {
    'use strict';

    var d = window.dashData || {};

    Chart.defaults.font.family = "'Plus Jakarta Sans','Segoe UI',sans-serif";
    Chart.defaults.color = '#94A3B8';

    // ── Revenue / Profit Chart ──────────────────────────────────────────────
    var revCtx = document.getElementById('revenueChart');
    if (revCtx && d.chartLabels) {
        new Chart(revCtx, {
            type: 'bar',
            data: {
                labels: d.chartLabels,
                datasets: [
                    {
                        label: 'Doanh thu',
                        data: d.chartRevenue,
                        backgroundColor: 'rgba(255,170,4,.2)',
                        borderColor: '#FFAA04',
                        borderWidth: 2,
                        borderRadius: 6,
                        order: 2,
                    },
                    {
                        label: 'Lợi nhuận',
                        data: d.chartProfit,
                        type: 'line',
                        borderColor: '#12B76A',
                        backgroundColor: 'rgba(18,183,106,.08)',
                        borderWidth: 2.5,
                        pointRadius: 4,
                        pointBackgroundColor: '#12B76A',
                        tension: 0.4,
                        fill: true,
                        order: 1,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1E2A3B',
                        titleColor: '#fff',
                        bodyColor: '#CBD5E1',
                        padding: 10,
                        callbacks: {
                            label: function (c) {
                                return c.dataset.label + ': ' + Number(c.raw).toLocaleString('vi-VN') + ' ₫';
                            }
                        }
                    }
                },
                scales: {
                    x: { grid: { display: false }, ticks: { font: { size: 11 } } },
                    y: {
                        grid: { color: '#F2F6FA', borderDash: [3, 3] },
                        ticks: {
                            font: { size: 11 },
                            callback: function (v) {
                                if (v >= 1000000) return (v / 1000000).toFixed(0) + 'M';
                                if (v >= 1000) return (v / 1000).toFixed(0) + 'K';
                                return v;
                            }
                        }
                    }
                }
            }
        });
    }

})();
