<?php
$pageTitle = 'Manage Users';
require_once __DIR__ . '/includes/header.php';

$users = db()->query(
    "SELECT u.*, (SELECT COUNT(*) FROM bookings WHERE user_id = u.id) as total_bookings
     FROM users u WHERE u.role = 'user' ORDER BY u.created_at DESC"
)->fetchAll();
?>

<div class="table-card">
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>User</th><th>Email</th><th>Phone</th><th>Bookings</th><th>Status</th><th>Joined</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <img src="<?= getProfileImageUrl($u['profile_image']) ?>" width="36" height="36" class="rounded-circle" style="object-fit:cover;">
                            <?= sanitize($u['full_name']) ?>
                        </div>
                    </td>
                    <td><?= sanitize($u['email']) ?></td>
                    <td><?= sanitize($u['phone']) ?></td>
                    <td><?= $u['total_bookings'] ?></td>
                    <td><span class="status-badge status-<?= $u['status'] === 'active' ? 'active' : 'cancelled' ?>"><?= $u['status'] ?></span></td>
                    <td><?= formatDate($u['created_at']) ?></td>
                    <td>
                        <select class="form-select form-select-sm" style="width:auto;" onchange="updateUserStatus(<?= $u['id'] ?>, this.value)">
                            <option value="active" <?= $u['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                            <option value="inactive" <?= $u['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                            <option value="blocked" <?= $u['status'] === 'blocked' ? 'selected' : '' ?>>Blocked</option>
                        </select>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
