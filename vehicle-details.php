<?php
require_once __DIR__ . '/includes/auth.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) redirect(APP_URL . '/vehicles.php');

$stmt = db()->prepare('SELECT * FROM vehicles WHERE id = ?');
$stmt->execute([$id]);
$vehicle = $stmt->fetch();
if (!$vehicle) redirect(APP_URL . '/vehicles.php');

$pageTitle = $vehicle['vehicle_name'];
$extraScripts = ['vehicles.js'];

$stmt = db()->prepare('SELECT * FROM vehicle_images WHERE vehicle_id = ? ORDER BY is_main DESC');
$stmt->execute([$id]);
$images = $stmt->fetchAll();
if (empty($images)) {
    $images = [['image_path' => null, 'is_main' => 1]];
}

$rating = getAverageRating($id);

$stmt = db()->prepare(
    "SELECT r.*, u.full_name FROM reviews r JOIN users u ON r.user_id = u.id
     WHERE r.vehicle_id = ? AND r.status = 'approved' ORDER BY r.created_at DESC LIMIT 10"
);
$stmt->execute([$id]);
$reviews = $stmt->fetchAll();

$currentUser = getCurrentUser();
require_once __DIR__ . '/includes/header.php';
?>

<section class="py-4">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= APP_URL ?>">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= APP_URL ?>/vehicles.php">Vehicles</a></li>
                <li class="breadcrumb-item active"><?= sanitize($vehicle['vehicle_name']) ?></li>
            </ol>
        </nav>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="vehicle-gallery">
                    <img src="<?= getVehicleImageUrl($images[0]['image_path'] ?? $vehicle['main_image']) ?>"
                         class="main-image mb-3" id="mainImage" alt="<?= sanitize($vehicle['vehicle_name']) ?>">
                    <?php if (count($images) > 1): ?>
                    <div class="d-flex gap-2 flex-wrap">
                        <?php foreach ($images as $i => $img): ?>
                            <img src="<?= getVehicleImageUrl($img['image_path']) ?>" class="thumb-image <?= $i === 0 ? 'active' : '' ?>"
                                 onclick="$('#mainImage').attr('src', this.src); $('.thumb-image').removeClass('active'); $(this).addClass('active');">
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="card mt-4">
                    <div class="card-body">
                        <h4>Description</h4>
                        <p class="text-muted"><?= nl2br(sanitize($vehicle['description'] ?? 'No description available.')) ?></p>
                    </div>
                </div>

                <div class="card mt-4">
                    <div class="card-body">
                        <h4>Reviews (<?= $rating['total_reviews'] ?>)</h4>
                        <?php if (empty($reviews)): ?>
                            <p class="text-muted">No reviews yet. Be the first to review!</p>
                        <?php else: ?>
                            <?php foreach ($reviews as $r): ?>
                            <div class="border-bottom py-3">
                                <div class="d-flex justify-content-between">
                                    <strong><?= sanitize($r['full_name']) ?></strong>
                                    <span class="rating-stars">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <i class="bi bi-star<?= $i <= $r['rating'] ? '-fill' : '' ?>"></i>
                                        <?php endfor; ?>
                                    </span>
                                </div>
                                <p class="text-muted small mb-1"><?= formatDate($r['created_at']) ?></p>
                                <p class="mb-0"><?= sanitize($r['review_text']) ?></p>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>

                        <?php if ($currentUser): ?>
                        <form id="reviewForm" class="mt-4">
                            <?= csrfField() ?>
                            <input type="hidden" name="vehicle_id" value="<?= $id ?>">
                            <h5>Write a Review</h5>
                            <div class="star-rating mb-3">
                                <?php for ($i = 5; $i >= 1; $i--): ?>
                                    <input type="radio" name="rating" id="star<?= $i ?>" value="<?= $i ?>">
                                    <label for="star<?= $i ?>"><i class="bi bi-star-fill"></i></label>
                                <?php endfor; ?>
                            </div>
                            <textarea name="review_text" class="form-control mb-3" rows="3" placeholder="Share your experience..."></textarea>
                            <button type="submit" class="btn btn-primary btn-sm">Submit Review</button>
                        </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card mb-4">
                    <div class="card-body">
                        <span class="badge bg-primary mb-2"><?= sanitize($vehicle['category']) ?></span>
                        <h2><?= sanitize($vehicle['vehicle_name']) ?></h2>
                        <p class="text-muted"><?= sanitize($vehicle['brand']) ?> <?= sanitize($vehicle['model']) ?></p>
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="rating-stars">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="bi bi-star<?= $i <= round($rating['avg_rating']) ? '-fill' : '' ?>"></i>
                                <?php endfor; ?>
                            </span>
                            <span><?= $rating['avg_rating'] ?> (<?= $rating['total_reviews'] ?> reviews)</span>
                        </div>
                        <h3 class="price-tag mb-3"><?= formatCurrency((float)$vehicle['rental_price_per_day']) ?> <small>/day</small></h3>

                        <div class="row g-2 mb-4">
                            <div class="col-6"><div class="spec-item"><i class="bi bi-fuel-pump"></i><div><small class="text-muted">Fuel</small><br><strong><?= $vehicle['fuel_type'] ?></strong></div></div></div>
                            <div class="col-6"><div class="spec-item"><i class="bi bi-gear"></i><div><small class="text-muted">Transmission</small><br><strong><?= $vehicle['transmission'] ?></strong></div></div></div>
                            <div class="col-6"><div class="spec-item"><i class="bi bi-people"></i><div><small class="text-muted">Seats</small><br><strong><?= $vehicle['seating_capacity'] ?></strong></div></div></div>
                            <div class="col-6"><div class="spec-item"><i class="bi bi-card-text"></i><div><small class="text-muted">Reg. No.</small><br><strong><?= sanitize($vehicle['registration_number']) ?></strong></div></div></div>
                        </div>

                        <span class="status-badge status-<?= $vehicle['availability_status'] === 'available' ? 'active' : 'pending' ?>">
                            <?= ucfirst($vehicle['availability_status']) ?>
                        </span>
                    </div>
                </div>

                <?php if ($vehicle['availability_status'] === 'available'): ?>
                <div class="booking-summary">
                    <h4 class="mb-3"><i class="bi bi-calendar-check me-2"></i>Book This Vehicle</h4>
                    <?php if ($currentUser): ?>
                    <form id="bookingForm" data-vehicle-id="<?= $id ?>" data-price="<?= $vehicle['rental_price_per_day'] ?>">
                        <?= csrfField() ?>
                        <input type="hidden" name="vehicle_id" value="<?= $id ?>">
                        <div class="mb-3">
                            <label class="form-label">Pickup Date</label>
                            <input type="date" name="pickup_date" id="pickupDate" class="form-control" min="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Return Date</label>
                            <input type="date" name="return_date" id="returnDate" class="form-control" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" required>
                        </div>
                        <div class="alert alert-warning d-none" id="availabilityWarning">
                            <i class="bi bi-exclamation-triangle me-1"></i> Vehicle not available for selected dates.
                        </div>
                        <div class="summary-row"><span>Total Days</span><span id="totalDays">-</span></div>
                        <div class="summary-row"><span>Rental Cost</span><span id="rentalCost">-</span></div>
                        <div class="summary-row"><span>GST (18%)</span><span id="taxAmount">-</span></div>
                        <div class="summary-row summary-total"><span>Grand Total</span><span id="totalCost">-</span></div>
                        <button type="submit" class="btn btn-primary w-100 mt-3" id="confirmBooking" disabled>
                            <i class="bi bi-check-circle me-1"></i> Confirm Booking
                        </button>
                    </form>
                    <?php else: ?>
                        <p class="text-muted">Please <a href="<?= APP_URL ?>/login.php?redirect=<?= urlencode($_SERVER['REQUEST_URI']) ?>">login</a> to book this vehicle.</p>
                    <?php endif; ?>
                </div>
                <?php else: ?>
                    <div class="alert alert-info">This vehicle is currently not available for booking.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
