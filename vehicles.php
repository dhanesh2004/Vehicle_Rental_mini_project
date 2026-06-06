<?php
$pageTitle = 'Browse Vehicles';
$extraScripts = ['vehicles.js'];
require_once __DIR__ . '/includes/header.php';

$brands = getBrands();
$categories = getCategories();
$fuelTypes = getFuelTypes();
$transmissions = getTransmissionTypes();
?>

<section class="py-4 bg-white">
    <div class="container">
        <h2 class="section-title">Browse Vehicles</h2>
        <p class="section-subtitle">Find the perfect vehicle for your journey</p>
    </div>
</section>

<section class="py-4">
    <div class="container">
        <div class="row">
            <div class="col-lg-3">
                <div class="filter-sidebar">
                    <h5><i class="bi bi-funnel me-2"></i>Filters</h5>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Search</label>
                        <input type="text" id="searchInput" class="form-control form-control-sm" placeholder="Name, brand, model..." value="<?= sanitize($_GET['search'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Category</label>
                        <select id="filterCategory" class="form-select form-select-sm filter-input">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $c): ?>
                                <option value="<?= $c ?>" <?= ($_GET['category'] ?? '') === $c ? 'selected' : '' ?>><?= $c ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Brand</label>
                        <select id="filterBrand" class="form-select form-select-sm filter-input">
                            <option value="">All Brands</option>
                            <?php foreach ($brands as $b): ?>
                                <option value="<?= sanitize($b) ?>"><?= sanitize($b) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Fuel Type</label>
                        <select id="filterFuel" class="form-select form-select-sm filter-input">
                            <option value="">All</option>
                            <?php foreach ($fuelTypes as $f): ?>
                                <option value="<?= $f ?>"><?= $f ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Transmission</label>
                        <select id="filterTransmission" class="form-select form-select-sm filter-input">
                            <option value="">All</option>
                            <?php foreach ($transmissions as $t): ?>
                                <option value="<?= $t ?>"><?= $t ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Price Range (₹/day)</label>
                        <div class="row g-2">
                            <div class="col-6"><input type="number" id="filterMinPrice" class="form-control form-control-sm filter-input" placeholder="Min"></div>
                            <div class="col-6"><input type="number" id="filterMaxPrice" class="form-control form-control-sm filter-input" placeholder="Max"></div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Availability</label>
                        <select id="filterAvailability" class="form-select form-select-sm filter-input">
                            <option value="">All</option>
                            <option value="available">Available</option>
                            <option value="rented">Rented</option>
                            <option value="maintenance">Maintenance</option>
                        </select>
                    </div>
                    <button id="clearFilters" class="btn btn-outline-secondary btn-sm w-100">Clear Filters</button>
                </div>
            </div>
            <div class="col-lg-9">
                <div id="vehicleGrid" class="row g-4"></div>
                <div id="pagination" class="mt-4"></div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
