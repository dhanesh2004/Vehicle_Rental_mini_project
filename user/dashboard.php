<?php
$pageTitle = 'Dashboard';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();
$user = getCurrentUser();
require_once __DIR__ . '/../includes/header.php';

$userId = $user['id'];
$stmt = db()->prepare('SELECT COUNT(*) FROM bookings WHERE user_id = ?');
$stmt->execute([$userId]);
$stats = ['total_bookings' => (int)$stmt->fetchColumn()];

foreach (['active' => "status IN ('approved','active')", 'completed' => "status = 'completed'", 'pending' => "status = 'pending'"] as $key => $cond) {
    $stmt = db()->prepare("SELECT COUNT(*) FROM bookings WHERE user_id = ? AND $cond");
    $stmt->execute([$userId]);
    $stats[$key] = (int)$stmt->fetchColumn();
}

$stmt = db()->prepare(
    "SELECT b.*, v.vehicle_name FROM bookings b JOIN vehicles v ON b.vehicle_id = v.id
     WHERE b.user_id = ? ORDER BY b.created_at DESC LIMIT 5"
);
$stmt->execute([$userId]);
$recentBookings = $stmt->fetchAll();
?>

<section class="py-4 bg-white">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h2 class="section-title mb-0">Welcome, <?= sanitize($user['full_name']) ?>!</h2>
                <p class="text-muted">Manage your bookings and profile</p>
            </div>
            <a href="<?= APP_URL ?>/vehicles.php" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i> New Booking</a>
        </div>
    </div>
</section>

<section class="py-4">
    <div class="container">
        <div class="row g-4 mb-4">
            <div class="col-md-3"><div class="stat-card"><div class="stat-value"><?= $stats['total_bookings'] ?></div><div class="stat-label">Total Bookings</div></div></div>
            <div class="col-md-3"><div class="stat-card"><div class="stat-value"><?= $stats['active'] ?></div><div class="stat-label">Active</div></div></div>
            <div class="col-md-3"><div class="stat-card"><div class="stat-value"><?= $stats['completed'] ?></div><div class="stat-label">Completed</div></div></div>
            <div class="col-md-3"><div class="stat-card"><div class="stat-value"><?= $stats['pending'] ?></div><div class="stat-label">Pending</div></div></div>
        </div>

        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Recent Bookings</h5>
                <a href="<?= APP_URL ?>/user/bookings.php" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Booking #</th><th>Vehicle</th><th>Dates</th><th>Amount</th><th>Status</th></tr></thead>
                        <tbody>
                            <?php if (empty($recentBookings)): ?>
                                <tr><td colspan="5" class="text-center py-4 text-muted">No bookings yet. <a href="<?= APP_URL ?>/vehicles.php">Browse vehicles</a></td></tr>
                            <?php else: foreach ($recentBookings as $b): ?>
                                <tr>
                                    <td><?= sanitize($b['booking_number']) ?></td>
                                    <td><?= sanitize($b['vehicle_name']) ?></td>
                                    <td><?= formatDate($b['pickup_date']) ?> - <?= formatDate($b['return_date']) ?></td>
                                    <td><?= formatCurrency((float)$b['total_cost']) ?></td>
                                    <td><span class="status-badge status-<?= $b['status'] ?>"><?= $b['status'] ?></span></td>
                                </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
