<?php
require_once __DIR__ . '/../../includes/auth.php';

requireLogin();
requireCSRF();

$userId    = $_SESSION['user_id'];
$vehicleId = (int)($_POST['vehicle_id'] ?? 0);
$rating    = (int)($_POST['rating'] ?? 0);
$reviewText = trim($_POST['review_text'] ?? '');
$bookingId = (int)($_POST['booking_id'] ?? 0) ?: null;

if (!$vehicleId || $rating < 1 || $rating > 5) {
    jsonResponse(['success' => false, 'message' => 'Valid vehicle and rating (1-5) required.']);
}

$stmt = db()->prepare('SELECT id FROM reviews WHERE user_id = ? AND vehicle_id = ?');
$stmt->execute([$userId, $vehicleId]);
if ($stmt->fetch()) {
    jsonResponse(['success' => false, 'message' => 'You have already reviewed this vehicle.']);
}

$stmt = db()->prepare(
    'INSERT INTO reviews (user_id, vehicle_id, booking_id, rating, review_text, status) VALUES (?, ?, ?, ?, ?, ?)'
);
$stmt->execute([$userId, $vehicleId, $bookingId, $rating, $reviewText, 'pending']);

jsonResponse(['success' => true, 'message' => 'Review submitted! It will appear after admin approval.']);
