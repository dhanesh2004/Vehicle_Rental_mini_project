<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<?php
$pageTitle = 'Home';
require_once __DIR__ . '/includes/header.php';

$stmt = db()->query("SELECT v.*, " . sqlVehicleMainImage() . " as main_img
    FROM vehicles v WHERE availability_status = 'available' ORDER BY created_at DESC LIMIT 6");
$featuredVehicles = $stmt->fetchAll();

$stats = [
    'vehicles' => db()->query("SELECT COUNT(*) FROM vehicles")->fetchColumn(),
    'customers' => db()->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn(),
    'bookings' => db()->query("SELECT COUNT(*) FROM bookings WHERE status IN ('approved','active','completed')")->fetchColumn(),
];
?>

<section class="hero-section">
    <div class="container hero-content">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h1 class="hero-title fade-in">Drive Your Dreams.<br>Rent With Ease.</h1>
                <p class="hero-subtitle fade-in">Premium vehicle rentals at affordable prices. Bikes, cars, SUVs, and luxury vehicles — all in one place.</p>
                <div class="d-flex gap-3 fade-in">
                    <a href="<?= APP_URL ?>/vehicles.php" class="btn btn-accent btn-lg px-4">
                        <i class="bi bi-search me-2"></i>Browse Vehicles
                    </a>
                    <a href="<?= APP_URL ?>/register.php" class="btn btn-outline-light btn-lg px-4">Get Started</a>
                </div>
            </div>
            <div class="col-lg-5 mt-4 mt-lg-0">
                <div class="hero-search fade-in">
                    <h5 class="mb-3"><i class="bi bi-search me-2"></i>Quick Search</h5>
                    <form action="<?= APP_URL ?>/vehicles.php" method="GET">
                        <div class="mb-3">
                            <input type="text" name="search" class="form-control" placeholder="Search by name, brand, model...">
                        </div>
                        <div class="mb-3">
                            <select name="category" class="form-select">
                                <option value="">All Categories</option>
                                <?php foreach (getCategories() as $cat): ?>
                                    <option value="<?= $cat ?>"><?= $cat ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Search Vehicles</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#dbeafe;color:#2563eb;"><i class="bi bi-car-front"></i></div>
                    <div class="stat-value"><?= $stats['vehicles'] ?>+</div>
                    <div class="stat-label">Vehicles Available</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#d1fae5;color:#10b981;"><i class="bi bi-people"></i></div>
                    <div class="stat-value"><?= $stats['customers'] ?>+</div>
                    <div class="stat-label">Happy Customers</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#fef3c7;color:#f59e0b;"><i class="bi bi-calendar-check"></i></div>
                    <div class="stat-value"><?= $stats['bookings'] ?>+</div>
                    <div class="stat-label">Successful Bookings</div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Featured Vehicles</h2>
            <p class="section-subtitle">Explore our most popular rental options</p>
        </div>
        <div class="row g-4">
            <?php foreach ($featuredVehicles as $v): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card vehicle-card h-100">
                    <div class="card-img-wrapper">
                        <img src="<?= getVehicleImageUrl($v['main_img'] ?? $v['main_image']) ?>" class="card-img-top" alt="<?= sanitize($v['vehicle_name']) ?>">
                        <span class="badge-category"><?= sanitize($v['category']) ?></span>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><?= sanitize($v['vehicle_name']) ?></h5>
                        <p class="text-muted small"><?= sanitize($v['brand']) ?> <?= sanitize($v['model']) ?></p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="price-tag"><?= formatCurrency((float)$v['rental_price_per_day']) ?><small>/day</small></span>
                            <a href="<?= APP_URL ?>/vehicle-details.php?id=<?= $v['id'] ?>" class="btn btn-sm btn-primary">Book Now</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-4">
            <a href="<?= APP_URL ?>/vehicles.php" class="btn btn-outline-primary btn-lg">View All Vehicles <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Why Choose Us?</h2>
            <p class="section-subtitle">We make vehicle rental simple, affordable, and reliable</p>
        </div>
        <div class="row g-4">
            <?php
            $features = [
                ['icon' => 'bi-shield-check', 'title' => 'Fully Insured', 'desc' => 'All vehicles come with comprehensive insurance coverage.'],
                ['icon' => 'bi-clock-history', 'title' => '24/7 Support', 'desc' => 'Round-the-clock customer support for all your needs.'],
                ['icon' => 'bi-currency-rupee', 'title' => 'Best Prices', 'desc' => 'Competitive pricing with no hidden charges.'],
                ['icon' => 'bi-geo-alt', 'title' => 'Multiple Locations', 'desc' => 'Convenient pickup and drop-off locations across the city.'],
            ];
            foreach ($features as $f): ?>
            <div class="col-md-6 col-lg-3">
                <div class="stat-card h-100">
                    <div class="stat-icon" style="background:#ede9fe;color:#7c3aed;"><i class="bi <?= $f['icon'] ?>"></i></div>
                    <h5><?= $f['title'] ?></h5>
                    <p class="text-muted small"><?= $f['desc'] ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
