<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/mailer.php';

requireLogin();
requireCSRF();

$bookingId = (int)($_POST['booking_id'] ?? 0);
$userId = $_SESSION['user_id'];

$stmt = db()->prepare('SELECT b.*, v.vehicle_name FROM bookings b JOIN vehicles v ON b.vehicle_id = v.id WHERE b.id = ? AND b.user_id = ?');
$stmt->execute([$bookingId, $userId]);
$booking = $stmt->fetch();

if (!$booking) {
    jsonResponse(['success' => false, 'message' => 'Booking not found.']);
}

if (!in_array($booking['status'], ['pending', 'approved'])) {
    jsonResponse(['success' => false, 'message' => 'This booking cannot be cancelled.']);
}

$stmt = db()->prepare("UPDATE bookings SET status = 'cancelled' WHERE id = ?");
$stmt->execute([$bookingId]);

$stmt = db()->prepare("UPDATE payments SET payment_status = 'refunded' WHERE booking_id = ?");
$stmt->execute([$bookingId]);

createNotification($userId, 'booking', 'Booking Cancelled', "Booking {$booking['booking_number']} has been cancelled.");

$user = getCurrentUser();
sendBookingStatusEmail($booking, $user, 'cancelled');

jsonResponse(['success' => true, 'message' => 'Booking cancelled successfully.']);
