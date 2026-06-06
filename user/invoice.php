<?php
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

$bookingId = (int)($_GET['id'] ?? 0);
$userId = $_SESSION['user_id'];

$stmt = db()->prepare(
    "SELECT b.*, u.full_name, u.email, u.phone, v.vehicle_name, v.brand, v.model, v.registration_number, v.category
     FROM bookings b
     JOIN users u ON b.user_id = u.id
     JOIN vehicles v ON b.vehicle_id = v.id
     WHERE b.id = ? AND b.user_id = ?"
);
$stmt->execute([$bookingId, $userId]);
$booking = $stmt->fetch();

if (!$booking) {
    redirect(APP_URL . '/user/bookings.php');
}

$pageTitle = 'Invoice - ' . $booking['booking_number'];
require_once __DIR__ . '/../includes/header.php';
?>

<section class="py-4">
    <div class="container">
        <div class="d-flex justify-content-end mb-3 no-print gap-2">
            <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer me-1"></i> Print / Save PDF</button>
            <a href="<?= APP_URL ?>/user/bookings.php" class="btn btn-outline-secondary">Back to Bookings</a>
        </div>

        <div class="invoice-container" id="invoice">
            <div class="d-flex justify-content-between align-items-start mb-4">
                <div>
                    <h2 style="color:#2563eb;"><i class="bi bi-car-front-fill"></i> <?= APP_NAME ?></h2>
                    <p class="text-muted mb-0">123 Rental Street, Mumbai, India<br>support@driveease.com | +91 98765 43210</p>
                </div>
                <div class="text-end">
                    <h3 class="text-primary">INVOICE</h3>
                    <p class="mb-0"><strong><?= sanitize($booking['booking_number']) ?></strong></p>
                    <p class="text-muted small">Date: <?= formatDate($booking['created_at']) ?></p>
                </div>
            </div>

            <hr>

            <div class="row mb-4">
                <div class="col-6">
                    <h6 class="text-muted">BILL TO</h6>
                    <p class="mb-0"><strong><?= sanitize($booking['full_name']) ?></strong></p>
                    <p class="mb-0"><?= sanitize($booking['email']) ?></p>
                    <p class="mb-0"><?= sanitize($booking['phone']) ?></p>
                </div>
                <div class="col-6 text-end">
                    <h6 class="text-muted">BOOKING STATUS</h6>
                    <span class="status-badge status-<?= $booking['status'] ?>"><?= ucfirst($booking['status']) ?></span>
                </div>
            </div>

            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Description</th>
                        <th class="text-center">Days</th>
                        <th class="text-end">Rate/Day</th>
                        <th class="text-end">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <strong><?= sanitize($booking['vehicle_name']) ?></strong><br>
                            <small class="text-muted"><?= sanitize($booking['brand']) ?> <?= sanitize($booking['model']) ?> | <?= $booking['category'] ?><br>
                            Reg: <?= sanitize($booking['registration_number']) ?></small>
                        </td>
                        <td class="text-center"><?= $booking['total_days'] ?></td>
                        <td class="text-end"><?= formatCurrency($booking['rental_cost'] / $booking['total_days']) ?></td>
                        <td class="text-end"><?= formatCurrency((float)$booking['rental_cost']) ?></td>
                    </tr>
                </tbody>
            </table>

            <div class="row">
                <div class="col-6">
                    <h6 class="text-muted">RENTAL PERIOD</h6>
                    <p>Pickup: <strong><?= formatDate($booking['pickup_date']) ?></strong></p>
                    <p>Return: <strong><?= formatDate($booking['return_date']) ?></strong></p>
                </div>
                <div class="col-6">
                    <table class="table table-sm">
                        <tr><td>Subtotal</td><td class="text-end"><?= formatCurrency((float)$booking['rental_cost']) ?></td></tr>
                        <tr><td>GST (18%)</td><td class="text-end"><?= formatCurrency((float)$booking['tax_amount']) ?></td></tr>
                        <tr class="table-primary"><td><strong>Grand Total</strong></td><td class="text-end"><strong><?= formatCurrency((float)$booking['total_cost']) ?></strong></td></tr>
                    </table>
                </div>
            </div>

            <hr>
            <p class="text-center text-muted small mb-0">Thank you for choosing <?= APP_NAME ?>! This is a computer-generated invoice.</p>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
