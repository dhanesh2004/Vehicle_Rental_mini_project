<?php
require_once __DIR__ . '/../../includes/functions.php';

$vehicleId  = (int)($_GET['vehicle_id'] ?? 0);
$pickupDate = trim($_GET['pickup_date'] ?? '');
$returnDate = trim($_GET['return_date'] ?? '');

if (!$vehicleId || !$pickupDate || !$returnDate) {
    jsonResponse(['success' => false, 'message' => 'Missing parameters.']);
}

$stmt = db()->prepare('SELECT rental_price_per_day FROM vehicles WHERE id = ?');
$stmt->execute([$vehicleId]);
$vehicle = $stmt->fetch();

if (!$vehicle) {
    jsonResponse(['success' => false, 'message' => 'Vehicle not found.']);
}

$days = calculateDays($pickupDate, $returnDate);
$costs = calculateBookingCost((float)$vehicle['rental_price_per_day'], $days);
$available = isVehicleAvailable($vehicleId, $pickupDate, $returnDate);

jsonResponse([
    'success' => true,
    'total_days' => $costs['total_days'],
    'rental_cost' => $costs['rental_cost'],
    'tax_amount' => $costs['tax_amount'],
    'total_cost' => $costs['total_cost'],
    'rental_cost_formatted' => formatCurrency($costs['rental_cost']),
    'tax_amount_formatted' => formatCurrency($costs['tax_amount']),
    'total_cost_formatted' => formatCurrency($costs['total_cost']),
    'available' => $available,
]);
