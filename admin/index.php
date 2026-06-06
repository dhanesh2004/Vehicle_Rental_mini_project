<?php
$pageTitle = 'Dashboard';
require_once __DIR__ . '/includes/header.php';
?>

<div class="row g-4 mb-4">
    <div class="col-md-4 col-lg-2">
        <div class="admin-stat-card">
            <div class="icon-box" style="background:#dbeafe;color:#2563eb;"><i class="bi bi-people"></i></div>
            <div><div class="text-muted small">Users</div><h4 class="mb-0" id="statUsers">-</h4></div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="admin-stat-card">
            <div class="icon-box" style="background:#ede9fe;color:#7c3aed;"><i class="bi bi-car-front"></i></div>
            <div><div class="text-muted small">Vehicles</div><h4 class="mb-0" id="statVehicles">-</h4></div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="admin-stat-card">
            <div class="icon-box" style="background:#d1fae5;color:#10b981;"><i class="bi bi-calendar-check"></i></div>
            <div><div class="text-muted small">Active Bookings</div><h4 class="mb-0" id="statBookings">-</h4></div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="admin-stat-card">
            <div class="icon-box" style="background:#fef3c7;color:#f59e0b;"><i class="bi bi-currency-rupee"></i></div>
            <div><div class="text-muted small">Revenue</div><h4 class="mb-0" id="statRevenue">-</h4></div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="admin-stat-card">
            <div class="icon-box" style="background:#cffafe;color:#06b6d4;"><i class="bi bi-check-circle"></i></div>
            <div><div class="text-muted small">Available</div><h4 class="mb-0" id="statAvailable">-</h4></div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="admin-stat-card">
            <div class="icon-box" style="background:#fee2e2;color:#ef4444;"><i class="bi bi-clock"></i></div>
            <div><div class="text-muted small">Pending</div><h4 class="mb-0" id="statPending">-</h4></div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="table-card p-3">
            <h6 class="mb-3">Monthly Revenue</h6>
            <canvas id="revenueChart" height="120"></canvas>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="table-card p-3">
            <h6 class="mb-3">Vehicle Utilization</h6>
            <canvas id="utilChart" height="200"></canvas>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="table-card p-3">
            <h6 class="mb-3">Booking Trends</h6>
            <canvas id="bookingChart" height="150"></canvas>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="table-card">
            <div class="p-3 border-bottom"><h6 class="mb-0">Recent Bookings</h6></div>
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead><tr><th>Booking #</th><th>Customer</th><th>Vehicle</th><th>Amount</th><th>Status</th></tr></thead>
                    <tbody id="recentBookingsBody"><tr><td colspan="5" class="text-center">Loading...</td></tr></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
