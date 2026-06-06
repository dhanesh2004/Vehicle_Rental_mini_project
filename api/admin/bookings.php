<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/mailer.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $status = trim($_GET['status'] ?? '');
    $sql = "SELECT b.*, u.full_name, u.email, u.phone, v.vehicle_name, v.brand, v.registration_number
            FROM bookings b
            JOIN users u ON b.user_id = u.id
            JOIN vehicles v ON b.vehicle_id = v.id";
    $params = [];
    if ($status) {
        $sql .= " WHERE b.status = ?";
        $params[] = $status;
    }
    $sql .= " ORDER BY b.created_at DESC";
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    $bookings = $stmt->fetchAll();
    foreach ($bookings as &$b) {
        $b['total_cost_formatted'] = formatCurrency((float)$b['total_cost']);
    }
    jsonResponse(['success' => true, 'bookings' => $bookings]);
}

requireCSRF();
$action = $_POST['action'] ?? '';
$bookingId = (int)($_POST['booking_id'] ?? 0);

$stmt = db()->prepare(
    'SELECT b.*, u.full_name, u.email FROM bookings b JOIN users u ON b.user_id = u.id WHERE b.id = ?'
);
$stmt->execute([$bookingId]);
$booking = $stmt->fetch();

if (!$booking) {
    jsonResponse(['success' => false, 'message' => 'Booking not found.']);
}

if ($action === 'update_status') {
    $newStatus = trim($_POST['status'] ?? '');
    $validStatuses = ['pending', 'approved', 'active', 'completed', 'cancelled'];
    if (!in_array($newStatus, $validStatuses)) {
        jsonResponse(['success' => false, 'message' => 'Invalid status.']);
    }

    $stmt = db()->prepare('UPDATE bookings SET status = ? WHERE id = ?');
    $stmt->execute([$newStatus, $bookingId]);

    if ($newStatus === 'approved') {
        $stmt = db()->prepare("UPDATE payments SET payment_status = 'completed', paid_at = NOW() WHERE booking_id = ?");
        $stmt->execute([$bookingId]);
    }

    if ($newStatus === 'completed' || $newStatus === 'cancelled') {
        $stmt = db()->prepare("UPDATE vehicles SET availability_status = 'available' WHERE id = ?");
        $stmt->execute([$booking['vehicle_id']]);
    }
    if ($newStatus === 'active') {
        $stmt = db()->prepare("UPDATE vehicles SET availability_status = 'rented' WHERE id = ?");
        $stmt->execute([$booking['vehicle_id']]);
    }

    createNotification($booking['user_id'], 'booking', 'Booking ' . ucfirst($newStatus),
        "Your booking {$booking['booking_number']} has been {$newStatus}.");

    $user = ['full_name' => $booking['full_name'], 'email' => $booking['email']];
    sendBookingStatusEmail($booking, $user, $newStatus);

    jsonResponse(['success' => true, 'message' => 'Booking status updated to ' . $newStatus . '.']);
}

jsonResponse(['success' => false, 'message' => 'Invalid action.']);
