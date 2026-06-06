/**
 * User Bookings Page
 */

let currentStatus = '';

function loadBookings(status = '') {
    currentStatus = status;
    $('#bookingsList').html('<div class="text-center py-5"><div class="spinner-custom mx-auto"></div></div>');

    $.ajax({
        url: APP_URL + '/api/bookings/list.php',
        type: 'GET',
        data: { status: status },
        dataType: 'json',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        success: function(res) {
            if (!res.success || !res.bookings || res.bookings.length === 0) {
                $('#bookingsList').html(
                    '<div class="empty-state"><i class="bi bi-calendar-x"></i><h5>No bookings found</h5></div>'
                );
                return;
            }

            let html = '<div class="row g-4">';
            res.bookings.forEach(b => {
                const canCancel = ['pending', 'approved'].includes(b.status);
                const canInvoice = ['approved', 'active', 'completed'].includes(b.status);
                html += `<div class="col-md-6 col-lg-4">
                    <div class="card h-100">
                        <img src="${b.image_url}" class="card-img-top" style="height:160px;object-fit:cover;" alt="${b.vehicle_name}">
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <strong>${b.booking_number}</strong>
                                ${VRS.statusBadge(b.status)}
                            </div>
                            <h6>${b.vehicle_name}</h6>
                            <p class="small text-muted mb-1"><i class="bi bi-calendar me-1"></i>${b.pickup_formatted} - ${b.return_formatted}</p>
                            <p class="small text-muted mb-2">${b.total_days} days</p>
                            <h5 class="price-tag mb-3">${b.total_cost_formatted}</h5>
                            <div class="d-flex gap-2">
                                ${canInvoice ? `<a href="${APP_URL}/user/invoice.php?id=${b.id}" class="btn btn-sm btn-outline-primary flex-fill"><i class="bi bi-receipt"></i> Invoice</a>` : ''}
                                ${canCancel ? `<button class="btn btn-sm btn-outline-danger flex-fill" onclick="cancelBooking(${b.id})"><i class="bi bi-x-circle"></i> Cancel</button>` : ''}
                            </div>
                        </div>
                    </div>
                </div>`;
            });
            html += '</div>';
            $('#bookingsList').html(html);
        },
        error: function(xhr) {
            let message = 'Unable to load bookings. Please try again.';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                message = xhr.responseJSON.message;
            }
            if (xhr.responseJSON && xhr.responseJSON.redirect) {
                window.location.href = xhr.responseJSON.redirect;
                return;
            }
            $('#bookingsList').html(
                `<div class="empty-state"><i class="bi bi-exclamation-circle"></i><h5>${message}</h5></div>`
            );
        },
    });
}

function cancelBooking(id) {
    if (!confirm('Are you sure you want to cancel this booking?')) return;
    VRS.ajax(APP_URL + '/api/bookings/cancel.php', {
        data: { csrf_token: VRS.csrfToken(), booking_id: id },
        success: function(res) {
            VRS.showToast(res.message, res.success ? 'success' : 'error');
            if (res.success) loadBookings(currentStatus);
        },
    });
}

$(document).ready(function() {
    loadBookings();

    $('.filter-status').on('click', function() {
        $('.filter-status').removeClass('active');
        $(this).addClass('active');
        loadBookings($(this).data('status') || '');
    });
});
