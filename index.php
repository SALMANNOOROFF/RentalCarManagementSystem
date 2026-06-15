<?php
// index.php
require_once 'includes/header.php';
?>

<!-- KPI Cards Grid -->
<div class="row g-4 mb-4">
    <!-- Total Cars -->
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="kpi-card skeleton-card">
            <div class="kpi-icon gold">
                <i class="fa-solid fa-car-side"></i>
            </div>
            <div class="kpi-details">
                <div class="kpi-value" id="kpi_total_cars">-</div>
                <div class="kpi-label">Total Cars</div>
            </div>
        </div>
    </div>
    <!-- Available Cars -->
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="kpi-card skeleton-card">
            <div class="kpi-icon green">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div class="kpi-details">
                <div class="kpi-value" id="kpi_available_cars">-</div>
                <div class="kpi-label">Available</div>
            </div>
        </div>
    </div>
    <!-- Rented Cars -->
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="kpi-card skeleton-card">
            <div class="kpi-icon yellow">
                <i class="fa-solid fa-key"></i>
            </div>
            <div class="kpi-details">
                <div class="kpi-value" id="kpi_rented_cars">-</div>
                <div class="kpi-label">Currently Rented</div>
            </div>
        </div>
    </div>
    <!-- Total Customers -->
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="kpi-card skeleton-card">
            <div class="kpi-icon blue">
                <i class="fa-solid fa-user-group"></i>
            </div>
            <div class="kpi-details">
                <div class="kpi-value" id="kpi_total_customers">-</div>
                <div class="kpi-label">Total Customers</div>
            </div>
        </div>
    </div>
    <!-- Revenue This Month -->
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="kpi-card skeleton-card">
            <div class="kpi-icon green">
                <i class="fa-solid fa-money-bill-trend-up"></i>
            </div>
            <div class="kpi-details">
                <div class="kpi-value" id="kpi_revenue" style="font-size: 1.3rem;">-</div>
                <div class="kpi-label">Revenue (<?= htmlspecialchars($currency) ?>)</div>
            </div>
        </div>
    </div>
    <!-- Overdue Rentals -->
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="kpi-card skeleton-card">
            <div class="kpi-icon red">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <div class="kpi-details">
                <div class="kpi-value" id="kpi_overdue">-</div>
                <div class="kpi-label">Overdue Alerts</div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Grid -->
<div class="row g-4 mb-4">
    <!-- Bar Chart: Rentals Per Week -->
    <div class="col-lg-8">
        <div class="table-card p-4">
            <h3 class="h6 mb-4 text-white">
                <i class="fa-solid fa-chart-simple text-accent me-2"></i> Weekly Rentals Activity (Last 4 Weeks)
            </h3>
            <div style="position: relative; height: 300px;">
                <canvas id="weeklyRentalsChart"></canvas>
            </div>
        </div>
    </div>
    <!-- Pie Chart: Car Utilization -->
    <div class="col-lg-4">
        <div class="table-card p-4">
            <h3 class="h6 mb-4 text-white">
                <i class="fa-solid fa-chart-pie text-accent me-2"></i> Fleet Utilization
            </h3>
            <div style="position: relative; height: 300px; display: flex; justify-content: center; align-items: center;">
                <canvas id="carUtilizationChart" style="max-height: 250px; max-width: 250px;"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Tables Grid -->
<div class="row g-4">
    <!-- Recent Rentals -->
    <div class="col-xl-8 col-lg-7">
        <div class="table-card">
            <div class="table-card-header">
                <h3 class="h6 mb-0 text-white">
                    <i class="fa-solid fa-clock-rotate-left text-accent me-2"></i> Recent 10 Rental Transactions
                </h3>
                <a href="rent-a-car.php" class="btn-rcms py-1.5 px-3" style="font-size: 12px;">
                    <i class="fa-solid fa-plus"></i> New Rental
                </a>
            </div>
            <div class="table-responsive">
                <table class="rcms-table">
                    <thead>
                        <tr>
                            <th>Serial No</th>
                            <th>Customer</th>
                            <th>Vehicle</th>
                            <th>Departure</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="recent_rentals_body">
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Loading transactions...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Top Frequent Customers -->
    <div class="col-xl-4 col-lg-5">
        <div class="table-card">
            <div class="table-card-header">
                <h3 class="h6 mb-0 text-white">
                    <i class="fa-solid fa-medal text-accent me-2"></i> Star Customers (Top 5)
                </h3>
            </div>
            <div class="table-responsive">
                <table class="rcms-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Rentals</th>
                            <th class="text-end">Last Booking</th>
                        </tr>
                    </thead>
                    <tbody id="frequent_customers_body">
                        <tr>
                            <td colspan="3" class="text-center py-4 text-muted">Loading customers...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    let weeklyChart = null;
    let utilizationChart = null;

    window.loadDashboardStats = function() {
        showLoader();
        fetch('ajax/get_stats.php')
            .then(res => res.json())
            .then(data => {
                hideLoader();
                if (data.status === 'success') {
                    // Update KPIs
                    document.getElementById('kpi_total_cars').textContent = data.kpis.total_cars;
                    document.getElementById('kpi_available_cars').textContent = data.kpis.available_cars;
                    document.getElementById('kpi_rented_cars').textContent = data.kpis.rented_cars;
                    document.getElementById('kpi_total_customers').textContent = data.kpis.total_customers;
                    document.getElementById('kpi_revenue').textContent = data.kpis.revenue_this_month;
                    document.getElementById('kpi_overdue').textContent = data.kpis.overdue_rentals;

                    // Update Recent Rentals Table
                    const rentalsBody = document.getElementById('recent_rentals_body');
                    if (data.recent_rentals.length === 0) {
                        rentalsBody.innerHTML = '<tr><td colspan="6" class="text-center py-4 text-muted">No rental records found.</td></tr>';
                    } else {
                        let html = '';
                        data.recent_rentals.forEach(r => {
                            let statusBadge = '';
                            let actionButtons = '';
                            
                            if (r.status === 'active') {
                                statusBadge = `<span class="badge-rcms badge-active">Active</span>`;
                                actionButtons = `
                                    <button class="btn-success-rcms btn-trigger-return me-1 py-1 px-2" data-rental-id="${r.id}" style="font-size: 11px;" title="Process Return">
                                        <i class="fa-solid fa-rotate-left"></i> Return
                                    </button>
                                `;
                            } else if (r.status === 'overdue') {
                                statusBadge = `<span class="badge-rcms badge-overdue">Overdue</span>`;
                                actionButtons = `
                                    <button class="btn-success-rcms btn-trigger-return me-1 py-1 px-2" data-rental-id="${r.id}" style="font-size: 11px;" title="Process Return">
                                        <i class="fa-solid fa-rotate-left"></i> Return
                                    </button>
                                `;
                            } else {
                                statusBadge = `<span class="badge-rcms badge-returned">Returned</span>`;
                                actionButtons = `
                                    <button class="btn btn-rcms-outline py-1 px-2 me-1" style="font-size: 11px; opacity:0.5; cursor:not-allowed;" disabled>
                                        <i class="fa-solid fa-ban text-muted"></i> Return
                                    </button>
                                `;
                            }

                            actionButtons += `
                                <a href="invoice.php?serial=${r.serial_no}" target="_blank" class="btn btn-rcms-outline py-1 px-2" style="font-size: 11px;" title="View printable Invoice">
                                    <i class="fa-solid fa-eye"></i> View
                                </a>
                            `;

                            html += `
                                <tr>
                                    <td data-label="Serial No" class="text-accent font-monospace">${r.serial_no}</td>
                                    <td data-label="Customer">${r.customer_name}</td>
                                    <td data-label="Vehicle">${r.car_name}</td>
                                    <td data-label="Departure">${r.departure}</td>
                                    <td data-label="Status">${statusBadge}</td>
                                    <td data-label="Actions" class="text-end">${actionButtons}</td>
                                </tr>
                            `;
                        });
                        rentalsBody.innerHTML = html;
                    }

                    // Update Top Customers Table
                    const custBody = document.getElementById('frequent_customers_body');
                    if (data.top_customers.length === 0) {
                        custBody.innerHTML = '<tr><td colspan="3" class="text-center py-4 text-muted">No booking activity recorded.</td></tr>';
                    } else {
                        let html = '';
                        data.top_customers.forEach(c => {
                            html += `
                                <tr>
                                    <td data-label="Name">
                                        <strong>${c.name}</strong><br>
                                        <small class="text-muted">${c.phone}</small>
                                    </td>
                                    <td data-label="Rentals"><span class="badge bg-dark text-accent border border-secondary px-2.5 py-1 rounded">${c.total_rentals} Booking(s)</span></td>
                                    <td data-label="Last Booking" class="text-end text-muted font-monospace" style="font-size: 12px;">${c.last_rental}</td>
                                </tr>
                            `;
                        });
                        custBody.innerHTML = html;
                    }

                    // Build Chart.js Bar Chart (Weekly activity)
                    const barCtx = document.getElementById('weeklyRentalsChart').getContext('2d');
                    if (weeklyChart) weeklyChart.destroy();
                    weeklyChart = new Chart(barCtx, {
                        type: 'bar',
                        data: {
                            labels: data.charts.weeks_labels,
                            datasets: [{
                                label: 'Number of Bookings',
                                data: data.charts.weeks_data,
                                backgroundColor: '#f0a500',
                                hoverBackgroundColor: '#d4920a',
                                borderRadius: 4,
                                borderWidth: 0
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { display: false }
                            },
                            scales: {
                                y: {
                                    grid: { color: '#30363d' },
                                    ticks: { color: '#8b949e', stepSize: 1 }
                                },
                                x: {
                                    grid: { display: false },
                                    ticks: { color: '#8b949e' }
                                }
                            }
                        }
                    });

                    // Build Chart.js Pie Chart (Utilization)
                    const pieCtx = document.getElementById('carUtilizationChart').getContext('2d');
                    if (utilizationChart) utilizationChart.destroy();
                    utilizationChart = new Chart(pieCtx, {
                        type: 'doughnut',
                        data: {
                            labels: ['Available', 'Rented'],
                            datasets: [{
                                data: [data.charts.utilization.available, data.charts.utilization.rented],
                                backgroundColor: ['#2ea043', '#e3b341'],
                                borderWidth: 2,
                                borderColor: '#161b22'
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    position: 'bottom',
                                    labels: { color: '#e6edf3', boxWidth: 12, font: { size: 12 } }
                                }
                            },
                            cutout: '70%'
                        }
                    });

                } else {
                    console.error('Error returned from server stats:', data.message);
                }
            })
            .catch(err => {
                hideLoader();
                console.error('AJAX Load stats failed:', err);
            });
    };

    // Initial Stats Load
    window.loadDashboardStats();
});
</script>

<?php
require_once 'includes/footer.php';
?>
