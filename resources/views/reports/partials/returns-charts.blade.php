<div class="row g-4 mb-5">
    <!-- Monthly Trend Line Chart -->
    <div class="col-lg-4">
        <div class="card shadow-sm border-0" style="height: 450px;">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <div class="d-flex align-items-center">
                    <div class="icon-shape bg-light-primary rounded-3 p-2 me-3">
                        <i class="fas fa-chart-line fa-lg text-primary"></i>
                    </div>
                    <h6 class="mb-0 fw-bold text-dark">اتجاه المرتجعات الشهري</h6>
                </div>
            </div>
            <div class="card-body d-flex flex-column justify-content-center p-4">
                <div style="position: relative; height: 300px; width: 100%;">
                    <canvas id="monthlyTrendChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Reasons Pie Chart -->
    <div class="col-lg-4">
        <div class="card shadow-sm border-0" style="height: 450px;">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <div class="d-flex align-items-center">
                    <div class="icon-shape bg-light-info rounded-3 p-2 me-3">
                        <i class="fas fa-chart-pie fa-lg text-info"></i>
                    </div>
                    <h6 class="mb-0 fw-bold text-dark">توزيع أسباب المرتجعات</h6>
                </div>
            </div>
            <div class="card-body d-flex flex-column justify-content-between p-4">
                <div style="position: relative; height: 220px; width: 100%;">
                    <canvas id="reasonsPieChart"></canvas>
                </div>
                <div id="reasonsLegend" class="mt-4 border-top pt-3"></div>
            </div>
        </div>
    </div>

    <!-- Top Customers Bar Chart -->
    <div class="col-lg-4">
        <div class="card shadow-sm border-0" style="height: 450px;">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <div class="d-flex align-items-center">
                    <div class="icon-shape bg-light-danger rounded-3 p-2 me-3">
                        <i class="fas fa-users fa-lg text-danger"></i>
                    </div>
                    <h6 class="mb-0 fw-bold text-dark">أكثر العملاء إرجاعاً</h6>
                </div>
            </div>
            <div class="card-body d-flex flex-column justify-content-center p-4">
                <div style="position: relative; height: 320px; width: 100%;">
                    <canvas id="topCustomersChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-light-primary { background-color: rgba(13, 110, 253, 0.1); }
    .bg-light-info { background-color: rgba(13, 202, 240, 0.1); }
    .bg-light-danger { background-color: rgba(220, 53, 69, 0.1); }
    .icon-shape { width: 48px; height: 48px; display: flex; align-items: center; justify-content: center; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Monthly Trend Chart
    const monthlyCtx = document.getElementById('monthlyTrendChart')?.getContext('2d');
    if (monthlyCtx) {
        new Chart(monthlyCtx, {
            type: 'line',
            data: {
                labels: @json($monthlyTrend->pluck('month')),
                datasets: [{
                    label: 'قيمة المرتجعات',
                    data: @json($monthlyTrend->pluck('total')),
                    borderColor: 'rgb(239 68 68)',
                    backgroundColor: 'rgba(239, 68, 68, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true },
                    x: { reverse: true }
                },
                plugins: { legend: { display: false } }
            }
        });
    }

    // Top Customers Bar Chart
    const topCustomersCtx = document.getElementById('topCustomersChart')?.getContext('2d');
    if (topCustomersCtx) {
        new Chart(topCustomersCtx, {
            type: 'bar',
            data: {
                labels: @json($topCustomers->take(8)->pluck('customer.name')),
                datasets: [{
                    label: 'إجمالي المرتجعات',
                    data: @json($topCustomers->take(8)->pluck('total_returns')),
                    backgroundColor: ['#ef4444', '#f87171', '#fca5a5', '#f4a261', '#e76f51', '#f48c06', '#eab308', '#84d2c8']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } }
            }
        });
    }

    // Reasons Pie Chart
    const reasonsCtx = document.getElementById('reasonsPieChart')?.getContext('2d');
    if (reasonsCtx) {
        const data = @json($reasonsDistribution);
        new Chart(reasonsCtx, {
            type: 'doughnut',
            data: {
                labels: data.map(item => item.label),
                datasets: [{
                    data: data.map(item => item.total),
                    backgroundColor: ['#ef4444', '#f87171', '#fca5a5', '#f4a261', '#e76f51', '#f48c06']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } }
            }
        });

        // Simple legend
        const legendContainer = document.getElementById('reasonsLegend');
        if (legendContainer && data.length) {
            data.slice(0, 3).forEach((item, index) => {
                const colors = ['#ef4444', '#f87171', '#fca5a5', '#f4a261', '#e76f51'];
                legendContainer.innerHTML += `
                    <div class="d-flex justify-content-between align-items-center py-1 small">
                        <span><span class="rounded-circle d-inline-block me-2" style="width: 10px; height: 10px; background: ${colors[index] || '#ccc'};"></span>${item.label}</span>
                        <span class="fw-bold text-danger">ج.م ${item.total.toLocaleString()}</span>
                    </div>
                `;
            });
        }
    }
});
</script>
