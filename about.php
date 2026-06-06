<?php
$pageTitle = 'About Us';
require_once __DIR__ . '/includes/header.php';
?>

<section class="py-5 bg-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <h1 class="section-title">About <?= APP_NAME ?></h1>
                <p class="lead text-muted">We are a leading vehicle rental platform committed to providing quality vehicles at affordable prices.</p>
                <p>Founded with a vision to make vehicle rental accessible to everyone, <?= APP_NAME ?> offers a wide range of vehicles from bikes and scooters to luxury cars. Our fleet is regularly maintained and fully insured for your peace of mind.</p>
                <p>Whether you need a vehicle for a day trip, a business meeting, or a family vacation, we have the perfect ride for you.</p>
            </div>
            <div class="col-lg-6">
                <div class="card p-4">
                    <h4 class="mb-4">Our Mission</h4>
                    <ul class="list-unstyled">
                        <li class="mb-3"><i class="bi bi-check-circle-fill text-success me-2"></i> Provide safe, reliable, and well-maintained vehicles</li>
                        <li class="mb-3"><i class="bi bi-check-circle-fill text-success me-2"></i> Offer transparent pricing with no hidden fees</li>
                        <li class="mb-3"><i class="bi bi-check-circle-fill text-success me-2"></i> Deliver exceptional customer service 24/7</li>
                        <li class="mb-3"><i class="bi bi-check-circle-fill text-success me-2"></i> Embrace technology for seamless booking experience</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container text-center">
        <h2 class="section-title">How It Works</h2>
        <div class="row g-4 mt-3">
            <?php
            $steps = [
                ['icon' => 'bi-search', 'title' => 'Browse & Select', 'desc' => 'Search and filter vehicles to find your perfect match.'],
                ['icon' => 'bi-calendar-plus', 'title' => 'Book Online', 'desc' => 'Choose dates and confirm your booking instantly.'],
                ['icon' => 'bi-key', 'title' => 'Pick Up & Drive', 'desc' => 'Collect your vehicle and enjoy your journey.'],
                ['icon' => 'bi-arrow-return-left', 'title' => 'Return', 'desc' => 'Return the vehicle and share your experience.'],
            ];
            foreach ($steps as $i => $s): ?>
            <div class="col-md-6 col-lg-3">
                <div class="stat-card h-100">
                    <div class="stat-icon" style="background:#dbeafe;color:#2563eb;">
                        <i class="bi <?= $s['icon'] ?>"></i>
                    </div>
                    <div class="badge bg-primary rounded-pill mb-2">Step <?= $i + 1 ?></div>
                    <h5><?= $s['title'] ?></h5>
                    <p class="text-muted small"><?= $s['desc'] ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
