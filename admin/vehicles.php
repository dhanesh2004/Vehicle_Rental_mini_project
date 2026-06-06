<?php
$pageTitle = 'Manage Vehicles';
require_once __DIR__ . '/includes/header.php';
$categories = getCategories();
$fuelTypes = getFuelTypes();
$transmissions = getTransmissionTypes();
?>

<div class="d-flex justify-content-between mb-4">
    <p class="text-muted mb-0">Add, edit, and manage vehicle inventory</p>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#vehicleModal" onclick="resetVehicleForm()">
        <i class="bi bi-plus-circle me-1"></i> Add Vehicle
    </button>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Image</th><th>Name</th><th>Brand</th><th>Category</th><th>Price/Day</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody id="vehiclesTableBody"><tr><td colspan="7" class="text-center py-4">Loading...</td></tr></tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="vehicleModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="vehicleModalTitle">Add Vehicle</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="vehicleForm" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="action" id="vehicleAction" value="create">
                    <input type="hidden" name="id" id="vehicleId" value="">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Vehicle Name *</label><input type="text" name="vehicle_name" id="vName" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label">Registration No. *</label><input type="text" name="registration_number" id="vReg" class="form-control" required></div>
                        <div class="col-md-4"><label class="form-label">Brand *</label><input type="text" name="brand" id="vBrand" class="form-control" required></div>
                        <div class="col-md-4"><label class="form-label">Model *</label><input type="text" name="model" id="vModel" class="form-control" required></div>
                        <div class="col-md-4"><label class="form-label">Category *</label>
                            <select name="category" id="vCategory" class="form-select" required>
                                <?php foreach ($categories as $c): ?><option value="<?= $c ?>"><?= $c ?></option><?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4"><label class="form-label">Fuel Type</label>
                            <select name="fuel_type" id="vFuel" class="form-select">
                                <?php foreach ($fuelTypes as $f): ?><option value="<?= $f ?>"><?= $f ?></option><?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4"><label class="form-label">Transmission</label>
                            <select name="transmission" id="vTrans" class="form-select">
                                <?php foreach ($transmissions as $t): ?><option value="<?= $t ?>"><?= $t ?></option><?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4"><label class="form-label">Seating</label><input type="number" name="seating_capacity" id="vSeats" class="form-control" value="5" min="1"></div>
                        <div class="col-md-4"><label class="form-label">Price/Day (₹) *</label><input type="number" name="rental_price_per_day" id="vPrice" class="form-control" step="0.01" required></div>
                        <div class="col-md-4"><label class="form-label">Availability</label>
                            <select name="availability_status" id="vStatus" class="form-select">
                                <option value="available">Available</option>
                                <option value="rented">Rented</option>
                                <option value="maintenance">Maintenance</option>
                                <option value="unavailable">Unavailable</option>
                            </select>
                        </div>
                        <div class="col-12"><label class="form-label">Description</label><textarea name="description" id="vDesc" class="form-control" rows="3"></textarea></div>
                        <div class="col-12"><label class="form-label">Images (JPG, PNG, WEBP - Max 5MB each)</label>
                            <input type="file" name="images[]" id="vehicleImages" class="form-control" multiple accept="image/jpeg,image/png,image/webp">
                            <div id="imagePreview" class="mt-2 d-flex flex-wrap"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Vehicle</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function resetVehicleForm() {
    $('#vehicleForm')[0].reset();
    $('#vehicleAction').val('create');
    $('#vehicleId').val('');
    $('#vehicleModalTitle').text('Add Vehicle');
    $('#imagePreview').empty();
}

function editVehicle(id) {
    $.get(APP_URL + '/api/admin/vehicles.php', { id: id }, function(res) {
        if (!res.success) return;
        const v = res.vehicle;
        $('#vehicleAction').val('update');
        $('#vehicleId').val(v.id);
        $('#vName').val(v.vehicle_name);
        $('#vReg').val(v.registration_number);
        $('#vBrand').val(v.brand);
        $('#vModel').val(v.model);
        $('#vCategory').val(v.category);
        $('#vFuel').val(v.fuel_type);
        $('#vTrans').val(v.transmission);
        $('#vSeats').val(v.seating_capacity);
        $('#vPrice').val(v.rental_price_per_day);
        $('#vStatus').val(v.availability_status);
        $('#vDesc').val(v.description);
        $('#vehicleModalTitle').text('Edit Vehicle');
        $('#vehicleModal').modal('show');
    });
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
