<?php
$pageTitle = 'Reports';
require_once __DIR__ . '/includes/header.php';
?>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card p-4 text-center">
            <h5>Daily Report</h5>
            <p class="text-muted small">Today's bookings and revenue</p>
            <div class="d-flex gap-2 justify-content-center">
                <button class="btn btn-sm btn-outline-primary" onclick="loadReport('daily')">View</button>
                <button class="btn btn-sm btn-primary" onclick="exportReport('daily', 'csv')"><i class="bi bi-download"></i> CSV</button>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-4 text-center">
            <h5>Monthly Report</h5>
            <p class="text-muted small">Current month's data</p>
            <div class="d-flex gap-2 justify-content-center">
                <button class="btn btn-sm btn-outline-primary" onclick="loadReport('monthly')">View</button>
                <button class="btn btn-sm btn-primary" onclick="exportReport('monthly', 'csv')"><i class="bi bi-download"></i> CSV</button>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-4 text-center">
            <h5>Yearly Report</h5>
            <p class="text-muted small">Current year's data</p>
            <div class="d-flex gap-2 justify-content-center">
                <button class="btn btn-sm btn-outline-primary" onclick="loadReport('yearly')">View</button>
                <button class="btn btn-sm btn-primary" onclick="exportReport('yearly', 'csv')"><i class="bi bi-download"></i> CSV</button>
            </div>
        </div>
    </div>
</div>

<div id="reportSummary" class="row g-4 mb-4 d-none">
    <div class="col-md-3"><div class="stat-card"><div class="stat-value" id="rTotalBookings">0</div><div class="stat-label">Total Bookings</div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-value" id="rRevenue">₹0</div><div class="stat-label">Revenue</div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-value" id="rCompleted">0</div><div class="stat-label">Completed</div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-value" id="rCancelled">0</div><div class="stat-label">Cancelled</div></div></div>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Booking #</th><th>Customer</th><th>Vehicle</th><th>Pickup</th><th>Return</th><th>Amount</th><th>Status</th></tr></thead>
            <tbody id="reportTableBody"><tr><td colspan="7" class="text-center py-4 text-muted">Select a report type above</td></tr></tbody>
        </table>
    </div>
</div>

<script>
function loadReport(type) {
    $.get(APP_URL + '/api/admin/reports.php', { type: type }, function(res) {
        if (!res.success) return;
        $('#reportSummary').removeClass('d-none');
        $('#rTotalBookings').text(res.summary.total_bookings);
        $('#rRevenue').text(VRS.formatCurrency(res.summary.total_revenue));
        $('#rCompleted').text(res.summary.completed);
        $('#rCancelled').text(res.summary.cancelled);
        let html = '';
        res.bookings.forEach(b => {
            html += `<tr>
                <td>${b.booking_number}</td><td>${b.full_name}</td><td>${b.vehicle_name}</td>
                <td>${b.pickup_date}</td><td>${b.return_date}</td>
                <td>${VRS.formatCurrency(b.total_cost)}</td>
                <td>${VRS.statusBadge(b.status)}</td>
            </tr>`;
        });
        $('#reportTableBody').html(html || '<tr><td colspan="7" class="text-center">No data</td></tr>');
    });
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
