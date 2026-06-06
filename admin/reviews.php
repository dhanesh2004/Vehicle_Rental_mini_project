<?php
$pageTitle = 'Manage Reviews';
require_once __DIR__ . '/includes/header.php';

$status = $_GET['status'] ?? 'pending';
$sql = "SELECT r.*, u.full_name, v.vehicle_name FROM reviews r
        JOIN users u ON r.user_id = u.id JOIN vehicles v ON r.vehicle_id = v.id";
$params = [];
if ($status) { $sql .= " WHERE r.status = ?"; $params[] = $status; }
$sql .= " ORDER BY r.created_at DESC";
$stmt = db()->prepare($sql);
$stmt->execute($params);
$reviews = $stmt->fetchAll();
?>

<div class="btn-group mb-4">
    <?php foreach (['pending','approved','rejected',''] as $s): ?>
    <a href="?status=<?= $s ?>" class="btn btn-sm <?= $status === $s ? 'btn-primary' : 'btn-outline-primary' ?>"><?= $s ? ucfirst($s) : 'All' ?></a>
    <?php endforeach; ?>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>User</th><th>Vehicle</th><th>Rating</th><th>Review</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
            <tbody>
                <?php if (empty($reviews)): ?>
                    <tr><td colspan="7" class="text-center py-4 text-muted">No reviews found</td></tr>
                <?php else: foreach ($reviews as $r): ?>
                <tr>
                    <td><?= sanitize($r['full_name']) ?></td>
                    <td><?= sanitize($r['vehicle_name']) ?></td>
                    <td>
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="bi bi-star<?= $i <= $r['rating'] ? '-fill text-warning' : '' ?>"></i>
                        <?php endfor; ?>
                    </td>
                    <td><?= sanitize(substr($r['review_text'] ?? '', 0, 80)) ?>...</td>
                    <td><span class="status-badge status-<?= $r['status'] === 'approved' ? 'active' : ($r['status'] === 'pending' ? 'pending' : 'cancelled') ?>"><?= $r['status'] ?></span></td>
                    <td><?= formatDate($r['created_at']) ?></td>
                    <td>
                        <?php if ($r['status'] === 'pending'): ?>
                            <button class="btn btn-sm btn-success" onclick="updateReviewStatus(<?= $r['id'] ?>, 'approve')">Approve</button>
                            <button class="btn btn-sm btn-warning" onclick="updateReviewStatus(<?= $r['id'] ?>, 'reject')">Reject</button>
                        <?php endif; ?>
                        <button class="btn btn-sm btn-outline-danger" onclick="updateReviewStatus(<?= $r['id'] ?>, 'delete')"><i class="bi bi-trash"></i></button>
                    </td>
                </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
