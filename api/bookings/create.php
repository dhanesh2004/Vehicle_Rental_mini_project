<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/mailer.php';

requireLogin();
requireCSRF();

$userId     = $_SESSION['user_id'];
$vehicleId  = (int)($_POST['vehicle_id'] ?? 0);
$pickupDate = trim($_POST['pickup_date'] ?? '');
$returnDate = trim($_POST['return_date'] ?? '');
$notes      = trim($_POST['notes'] ?? '');

if (!$vehicleId || !$pickupDate || !$returnDate) {
    jsonResponse(['success' => false, 'message' => 'Vehicle and dates are required.']);
}

if (strtotime($pickupDate) < strtotime('today')) {
    jsonResponse(['success' => false, 'message' => 'Pickup date cannot be in the past.']);
}

if (strtotime($returnDate) <= strtotime($pickupDate)) {
    jsonResponse(['success' => false, 'message' => 'Return date must be after pickup date.']);
}

$stmt = db()->prepare('SELECT * FROM vehicles WHERE id = ? AND availability_status = ?');
$stmt->execute([$vehicleId, 'available']);
$vehicle = $stmt->fetch();

if (!$vehicle) {
    jsonResponse(['success' => false, 'message' => 'Vehicle not available for booking.']);
}

if (!isVehicleAvailable($vehicleId, $pickupDate, $returnDate)) {
    jsonResponse(['success' => false, 'message' => 'Vehicle is already booked for selected dates.']);
}

$days = calculateDays($pickupDate, $returnDate);
$costs = calculateBookingCost((float)$vehicle['rental_price_per_day'], $days);
$bookingNumber = generateBookingNumber();

$db = db();
$db->beginTransaction();

try {
    $stmt = $db->prepare(
        'INSERT INTO bookings (booking_number, user_id, vehicle_id, pickup_date, return_date, total_days, rental_cost, tax_amount, total_cost, status, notes)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        $bookingNumber, $userId, $vehicleId, $pickupDate, $returnDate,
        $costs['total_days'], $costs['rental_cost'], $costs['tax_amount'], $costs['total_cost'],
        'pending', $notes
    ]);
    $bookingId = (int)$db->lastInsertId();

    $stmt = $db->prepare(
        'INSERT INTO payments (booking_id, amount, payment_status) VALUES (?, ?, ?)'
    );
    $stmt->execute([$bookingId, $costs['total_cost'], 'pending']);

    createNotification($userId, 'booking', 'Booking Created', "Your booking $bookingNumber has been submitted and is pending approval.");

    $db->commit();

    $booking = [
        'id' => $bookingId,
        'booking_number' => $bookingNumber,
        'pickup_date' => $pickupDate,
        'return_date' => $returnDate,
        'total_days' => $costs['total_days'],
        'total_cost' => $costs['total_cost'],
        'status' => 'pending',
    ];
    $user = getCurrentUser();
    sendBookingConfirmationEmail($booking, $user, $vehicle);

    jsonResponse([
        'success' => true,
        'message' => 'Booking created successfully!',
        'booking' => $booking,
    ]);
} catch (Exception $e) {
    $db->rollBack();
    jsonResponse(['success' => false, 'message' => 'Booking failed. Please try again.']);
}
