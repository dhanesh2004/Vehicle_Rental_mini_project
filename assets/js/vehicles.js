/**
 * Vehicles Search & Filter JavaScript
 */

let currentPage = 1;
let searchTimeout = null;

function loadVehicles(page = 1) {
    currentPage = page;
    const params = {
        search: $('#searchInput').val(),
        category: $('#filterCategory').val(),
        brand: $('#filterBrand').val(),
        fuel_type: $('#filterFuel').val(),
        transmission: $('#filterTransmission').val(),
        min_price: $('#filterMinPrice').val(),
        max_price: $('#filterMaxPrice').val(),
        availability: $('#filterAvailability').val(),
        page: page,
    };

    $('#vehicleGrid').html('<div class="col-12 text-center py-5"><div class="spinner-custom mx-auto"></div></div>');

    $.get(APP_URL + '/api/vehicles/search.php', params, function(res) {
        if (!res.success || res.vehicles.length === 0) {
            $('#vehicleGrid').html(`
                <div class="col-12">
                    <div class="empty-state">
                        <i class="bi bi-car-front"></i>
                        <h5>No vehicles found</h5>
                        <p>Try adjusting your search or filters.</p>
                    </div>
                </div>`);
            $('#pagination').empty();
            return;
        }

        let html = '';
        res.vehicles.forEach(v => {
            const statusClass = v.availability_status === 'available' ? 'badge-available' : 'badge-rented';
            html += `
            <div class="col-md-6 col-lg-4 fade-in">
                <div class="card vehicle-card h-100">
                    <div class="card-img-wrapper">
                        <img src="${v.image_url}" class="card-img-top" alt="${v.vehicle_name}">
                        <span class="badge-category">${v.category}</span>
                        <span class="badge-status ${statusClass}">${v.availability_status}</span>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title mb-1">${v.vehicle_name}</h5>
                        <p class="text-muted small mb-2">${v.brand} ${v.model}</p>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="price-tag">${v.price_formatted}<small>/day</small></span>
                            ${VRS.renderStars(v.avg_rating)} <small class="text-muted">(${v.review_count})</small>
                        </div>
                        <div class="d-flex gap-2 small text-muted mb-3">
                            <span><i class="bi bi-fuel-pump"></i> ${v.fuel_type}</span>
                            <span><i class="bi bi-gear"></i> ${v.transmission}</span>
                            <span><i class="bi bi-people"></i> ${v.seating_capacity}</span>
                        </div>
                        <a href="${APP_URL}/vehicle-details.php?id=${v.id}" class="btn btn-primary w-100">
                            View Details <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>`;
        });
        $('#vehicleGrid').html(html);
        renderPagination(res.pagination);
    });
}

function renderPagination(pagination) {
    if (pagination.total_pages <= 1) {
        $('#pagination').empty();
        return;
    }
    let html = '<nav><ul class="pagination justify-content-center">';
    html += `<li class="page-item ${pagination.page <= 1 ? 'disabled' : ''}">
        <a class="page-link" href="#" data-page="${pagination.page - 1}">Previous</a></li>`;
    for (let i = 1; i <= pagination.total_pages; i++) {
        html += `<li class="page-item ${i === pagination.page ? 'active' : ''}">
            <a class="page-link" href="#" data-page="${i}">${i}</a></li>`;
    }
    html += `<li class="page-item ${pagination.page >= pagination.total_pages ? 'disabled' : ''}">
        <a class="page-link" href="#" data-page="${pagination.page + 1}">Next</a></li>`;
    html += '</ul></nav>';
    $('#pagination').html(html);
}

$(document).ready(function() {
    if ($('#vehicleGrid').length) {
        loadVehicles();

        $('#searchInput').on('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => loadVehicles(1), 400);
        });

        $('.filter-input').on('change', () => loadVehicles(1));

        $('#clearFilters').on('click', function() {
            $('#searchInput').val('');
            $('.filter-input').val('');
            loadVehicles(1);
        });

        $(document).on('click', '#pagination .page-link', function(e) {
            e.preventDefault();
            const page = $(this).data('page');
            if (page >= 1) loadVehicles(page);
        });
    }

    // Vehicle Details - Booking Calculator
    if ($('#bookingForm').length) {
        const vehicleId = $('#bookingForm').data('vehicle-id');
        const pricePerDay = parseFloat($('#bookingForm').data('price'));

        function calculateCost() {
            const pickup = $('#pickupDate').val();
            const returnDate = $('#returnDate').val();
            if (!pickup || !returnDate) return;

            $.get(APP_URL + '/api/bookings/calculate.php', {
                vehicle_id: vehicleId,
                pickup_date: pickup,
                return_date: returnDate,
            }, function(res) {
                if (res.success) {
                    $('#totalDays').text(res.total_days);
                    $('#rentalCost').text(res.rental_cost_formatted);
                    $('#taxAmount').text(res.tax_amount_formatted);
                    $('#totalCost').text(res.total_cost_formatted);
                    if (!res.available) {
                        $('#availabilityWarning').removeClass('d-none');
                        $('#confirmBooking').prop('disabled', true);
                    } else {
                        $('#availabilityWarning').addClass('d-none');
                        $('#confirmBooking').prop('disabled', false);
                    }
                }
            });
        }

        $('#pickupDate, #returnDate').on('change', calculateCost);

        $('#bookingForm').on('submit', function(e) {
            e.preventDefault();
            VRS.showLoading();
            VRS.ajax(APP_URL + '/api/bookings/create.php', {
                data: $(this).serialize(),
                success: function(res) {
                    VRS.hideLoading();
                    if (res.success) {
                        VRS.showToast(res.message);
                        setTimeout(() => window.location.href = APP_URL + '/user/bookings.php', 1500);
                    } else {
                        VRS.showToast(res.message, 'error');
                    }
                },
            });
        });

        // Review Form
        $('#reviewForm').on('submit', function(e) {
            e.preventDefault();
            VRS.ajax(APP_URL + '/api/reviews/submit.php', {
                data: $(this).serialize(),
                success: function(res) {
                    VRS.showToast(res.message, res.success ? 'success' : 'error');
                    if (res.success) $('#reviewForm')[0].reset();
                },
            });
        });
    }
});
