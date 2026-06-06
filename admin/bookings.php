<?php
$pageTitle = 'Manage Bookings';
require_once __DIR__ . '/includes/header.php';

$status = $_GET['status'] ?? '';
$sql = "SELECT b.*, u.full_name, u.email, v.vehicle_name FROM bookings b
        JOIN users u ON b.user_id = u.id JOIN vehicles v ON b.vehicle_id = v.id";
$params = [];
if ($status) { $sql .= " WHERE b.status = ?"; $params[] = $status; }
$sql .= " ORDER BY b.created_at DESC";
$stmt = db()->prepare($sql);
$stmt->execute($params);
$bookings = $stmt->fetchAll();
?>

<div class="btn-group mb-4">
    <a href="?status=" class="btn btn-sm <?= !$status ? 'btn-primary' : 'btn-outline-primary' ?>">All</a>
    <?php foreach (['pending','approved','active','completed','cancelled'] as $s): ?>
    <a href="?status=<?= $s ?>" class="btn btn-sm <?= $status === $s ? 'btn-primary' : 'btn-outline-primary' ?>"><?= ucfirst($s) ?></a>
    <?php endforeach; ?>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Booking #</th><th>Customer</th><th>Vehicle</th><th>Pickup</th><th>Return</th><th>Days</th><th>Amount</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                <?php if (empty($bookings)): ?>
                    <tr><td colspan="9" class="text-center py-4 text-muted">No bookings found</td></tr>
                <?php else: foreach ($bookings as $b): ?>
                <tr>
                    <td><strong><?= sanitize($b['booking_number']) ?></strong></td>
                    <td><?= sanitize($b['full_name']) ?><br><small class="text-muted"><?= sanitize($b['email']) ?></small></td>
                    <td><?= sanitize($b['vehicle_name']) ?></td>
                    <td><?= formatDate($b['pickup_date']) ?></td>
                    <td><?= formatDate($b['return_date']) ?></td>
                    <td><?= $b['total_days'] ?></td>
                    <td><?= formatCurrency((float)$b['total_cost']) ?></td>
                    <td><span class="status-badge status-<?= $b['status'] ?>"><?= $b['status'] ?></span></td>
                    <td>
                        <?php if ($b['status'] === 'pending'): ?>
                            <button class="btn btn-sm btn-success" onclick="updateBookingStatus(<?= $b['id'] ?>, 'approved')">Approve</button>
                            <button class="btn btn-sm btn-danger" onclick="updateBookingStatus(<?= $b['id'] ?>, 'cancelled')">Reject</button>
                        <?php elseif ($b['status'] === 'approved'): ?>
                            <button class="btn btn-sm btn-primary" onclick="updateBookingStatus(<?= $b['id'] ?>, 'active')">Activate</button>
                        <?php elseif ($b['status'] === 'active'): ?>
                            <button class="btn btn-sm btn-info" onclick="updateBookingStatus(<?= $b['id'] ?>, 'completed')">Complete</button>
                        <?php else: ?>
                            <span class="text-muted">-</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
