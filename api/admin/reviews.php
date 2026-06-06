<?php
require_once __DIR__ . '/../../includes/auth.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $status = trim($_GET['status'] ?? '');
    $sql = "SELECT r.*, u.full_name, v.vehicle_name
            FROM reviews r
            JOIN users u ON r.user_id = u.id
            JOIN vehicles v ON r.vehicle_id = v.id";
    $params = [];
    if ($status) {
        $sql .= " WHERE r.status = ?";
        $params[] = $status;
    }
    $sql .= " ORDER BY r.created_at DESC";
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    jsonResponse(['success' => true, 'reviews' => $stmt->fetchAll()]);
}

requireCSRF();
$action = $_POST['action'] ?? '';
$reviewId = (int)($_POST['review_id'] ?? 0);

if ($action === 'approve') {
    $stmt = db()->prepare("UPDATE reviews SET status = 'approved' WHERE id = ?");
    $stmt->execute([$reviewId]);
    jsonResponse(['success' => true, 'message' => 'Review approved.']);
}

if ($action === 'reject') {
    $stmt = db()->prepare("UPDATE reviews SET status = 'rejected' WHERE id = ?");
    $stmt->execute([$reviewId]);
    jsonResponse(['success' => true, 'message' => 'Review rejected.']);
}

if ($action === 'delete') {
    $stmt = db()->prepare('DELETE FROM reviews WHERE id = ?');
    $stmt->execute([$reviewId]);
    jsonResponse(['success' => true, 'message' => 'Review deleted.']);
}

jsonResponse(['success' => false, 'message' => 'Invalid action.']);
