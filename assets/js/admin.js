/**
 * Admin Panel JavaScript
 */

$(document).ready(function() {

    // Sidebar toggle (mobile)
    $('#sidebarToggle').on('click', () => $('.admin-sidebar').toggleClass('show'));

    // Admin logout
    $('#adminLogout').on('click', function(e) {
        e.preventDefault();
        VRS.ajax(APP_URL + '/api/auth/logout.php', {
            data: { csrf_token: VRS.csrfToken(), type: 'admin' },
            success: function() { window.location.href = APP_URL + '/admin/login.php'; },
        });
    });

    // Dashboard charts
    if ($('#revenueChart').length) {
        loadDashboard();
    }

    // Vehicle form
    $('#vehicleForm').on('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        formData.append('csrf_token', VRS.csrfToken());

        VRS.showLoading();
        $.ajax({
            url: APP_URL + '/api/admin/vehicles.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            success: function(res) {
                VRS.hideLoading();
                VRS.showToast(res.message, res.success ? 'success' : 'error');
                if (res.success) {
                    $('#vehicleModal').modal('hide');
                    loadVehiclesTable();
                }
            },
        });
    });

    // Image preview
    $('#vehicleImages').on('change', function() {
        const preview = $('#imagePreview');
        preview.empty();
        Array.from(this.files).forEach(file => {
            const reader = new FileReader();
            reader.onload = e => preview.append(`<img src="${e.target.result}" class="thumb-image me-2">`);
            reader.readAsDataURL(file);
        });
    });
});

let revenueChart, bookingChart, utilChart;

function loadDashboard() {
    $.get(APP_URL + '/api/admin/dashboard.php', function(res) {
        if (!res.success) return;

        const s = res.stats;
        $('#statUsers').text(s.total_users);
        $('#statVehicles').text(s.total_vehicles);
        $('#statBookings').text(s.active_bookings);
        $('#statRevenue').text(VRS.formatCurrency(s.total_revenue));
        $('#statAvailable').text(s.available_vehicles);
        $('#statPending').text(s.pending_bookings);

        // Revenue Chart
        if (revenueChart) revenueChart.destroy();
        revenueChart = new Chart($('#revenueChart'), {
            type: 'bar',
            data: {
                labels: res.monthly_revenue.map(r => r.month),
                datasets: [{
                    label: 'Revenue (₹)',
                    data: res.monthly_revenue.map(r => r.revenue),
                    backgroundColor: 'rgba(37, 99, 235, 0.7)',
                    borderRadius: 6,
                }],
            },
            options: { responsive: true, plugins: { legend: { display: false } } },
        });

        // Booking Trends
        if (bookingChart) bookingChart.destroy();
        bookingChart = new Chart($('#bookingChart'), {
            type: 'line',
            data: {
                labels: res.booking_trends.map(r => r.month),
                datasets: [{
                    label: 'Bookings',
                    data: res.booking_trends.map(r => r.count),
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    fill: true,
                    tension: 0.4,
                }],
            },
            options: { responsive: true, plugins: { legend: { display: false } } },
        });

        // Vehicle Utilization
        if (utilChart) utilChart.destroy();
        utilChart = new Chart($('#utilChart'), {
            type: 'doughnut',
            data: {
                labels: res.vehicle_utilization.map(v => v.vehicle_name),
                datasets: [{
                    data: res.vehicle_utilization.map(v => v.booking_count),
                    backgroundColor: ['#2563eb','#10b981','#f59e0b','#ef4444','#8b5cf6','#ec4899','#06b6d4','#84cc16'],
                }],
            },
            options: { responsive: true },
        });

        // Recent bookings table
        let html = '';
        res.recent_bookings.forEach(b => {
            html += `<tr>
                <td>${b.booking_number}</td>
                <td>${b.full_name}</td>
                <td>${b.vehicle_name}</td>
                <td>${VRS.formatCurrency(b.total_cost)}</td>
                <td>${VRS.statusBadge(b.status)}</td>
            </tr>`;
        });
        $('#recentBookingsBody').html(html || '<tr><td colspan="5" class="text-center">No bookings yet</td></tr>');
    });
}

function loadVehiclesTable() {
    $.get(APP_URL + '/api/admin/vehicles.php', function(res) {
        if (!res.success) return;
        let html = '';
        res.vehicles.forEach(v => {
            html += `<tr>
                <td><img src="${v.image_url}" width="50" height="40" style="object-fit:cover;border-radius:4px"></td>
                <td>${v.vehicle_name}</td>
                <td>${v.brand}</td>
                <td>${v.category}</td>
                <td>${VRS.formatCurrency(v.rental_price_per_day)}</td>
                <td><span class="status-badge status-${v.availability_status === 'available' ? 'active' : 'pending'}">${v.availability_status}</span></td>
                <td>
                    <button class="btn btn-sm btn-outline-primary" onclick="editVehicle(${v.id})"><i class="bi bi-pencil"></i></button>
                    <button class="btn btn-sm btn-outline-danger" onclick="deleteVehicle(${v.id})"><i class="bi bi-trash"></i></button>
                </td>
            </tr>`;
        });
        $('#vehiclesTableBody').html(html);
    });
}

function deleteVehicle(id) {
    if (!confirm('Delete this vehicle?')) return;
    VRS.ajax(APP_URL + '/api/admin/vehicles.php', {
        data: { csrf_token: VRS.csrfToken(), action: 'delete', id: id },
        success: function(res) {
            VRS.showToast(res.message, res.success ? 'success' : 'error');
            if (res.success) loadVehiclesTable();
        },
    });
}

function updateBookingStatus(id, status) {
    VRS.ajax(APP_URL + '/api/admin/bookings.php', {
        data: { csrf_token: VRS.csrfToken(), action: 'update_status', booking_id: id, status: status },
        success: function(res) {
            VRS.showToast(res.message, res.success ? 'success' : 'error');
            if (res.success) location.reload();
        },
    });
}

function updateReviewStatus(id, action) {
    VRS.ajax(APP_URL + '/api/admin/reviews.php', {
        data: { csrf_token: VRS.csrfToken(), action: action, review_id: id },
        success: function(res) {
            VRS.showToast(res.message, res.success ? 'success' : 'error');
            if (res.success) location.reload();
        },
    });
}

function updateUserStatus(id, status) {
    VRS.ajax(APP_URL + '/api/admin/users.php', {
        data: { csrf_token: VRS.csrfToken(), action: 'update_status', user_id: id, status: status },
        success: function(res) {
            VRS.showToast(res.message, res.success ? 'success' : 'error');
            if (res.success) location.reload();
        },
    });
}

function exportReport(type, format) {
    window.open(APP_URL + `/api/admin/reports.php?type=${type}&format=${format}`, '_blank');
}

if ($('#vehiclesTableBody').length) {
    $(document).ready(() => loadVehiclesTable());
}
