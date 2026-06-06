<?php
require_once __DIR__ . '/../../includes/auth.php';

requireLogin();

$userId = $_SESSION['user_id'];
$status = trim($_GET['status'] ?? '');

$sql = "SELECT b.*, v.vehicle_name, v.brand, v.model, v.category, v.main_image,
        " . sqlVehicleMainImage() . " as main_img
        FROM bookings b
        JOIN vehicles v ON b.vehicle_id = v.id
        WHERE b.user_id = ?";
$params = [$userId];

if ($status) {
    $sql .= " AND b.status = ?";
    $params[] = $status;
}

$sql .= " ORDER BY b.created_at DESC";

$stmt = db()->prepare($sql);
$stmt->execute($params);
$bookings = $stmt->fetchAll();

foreach ($bookings as &$b) {
    $b['image_url'] = getVehicleImageUrl($b['main_img'] ?? $b['main_image']);
    $b['total_cost_formatted'] = formatCurrency((float)$b['total_cost']);
    $b['pickup_formatted'] = formatDate($b['pickup_date']);
    $b['return_formatted'] = formatDate($b['return_date']);
    unset($b['main_img']);
}

jsonResponse(['success' => true, 'bookings' => $bookings]);
