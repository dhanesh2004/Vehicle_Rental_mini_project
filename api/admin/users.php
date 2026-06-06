<?php
require_once __DIR__ . '/../../includes/auth.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = db()->query(
        "SELECT u.id, u.full_name, u.email, u.phone, u.profile_image, u.status, u.created_at,
                (SELECT COUNT(*) FROM bookings WHERE user_id = u.id) as total_bookings
         FROM users u WHERE u.role = 'user' ORDER BY u.created_at DESC"
    );
    $users = $stmt->fetchAll();
    foreach ($users as &$u) {
        $u['profile_image_url'] = getProfileImageUrl($u['profile_image']);
    }
    jsonResponse(['success' => true, 'users' => $users]);
}

requireCSRF();
$action = $_POST['action'] ?? '';
$userId = (int)($_POST['user_id'] ?? 0);

if ($action === 'update_status') {
    $status = trim($_POST['status'] ?? '');
    if (!in_array($status, ['active', 'inactive', 'blocked'])) {
        jsonResponse(['success' => false, 'message' => 'Invalid status.']);
    }
    $stmt = db()->prepare('UPDATE users SET status = ? WHERE id = ? AND role = ?');
    $stmt->execute([$status, $userId, 'user']);
    jsonResponse(['success' => true, 'message' => 'User status updated.']);
}

if ($action === 'delete') {
    $stmt = db()->prepare('DELETE FROM users WHERE id = ? AND role = ?');
    $stmt->execute([$userId, 'user']);
    jsonResponse(['success' => true, 'message' => 'User deleted.']);
}

jsonResponse(['success' => false, 'message' => 'Invalid action.']);
