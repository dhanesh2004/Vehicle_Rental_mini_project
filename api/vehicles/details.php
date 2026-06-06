<?php
require_once __DIR__ . '/../../includes/functions.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    jsonResponse(['success' => false, 'message' => 'Vehicle ID required.'], 400);
}

$stmt = db()->prepare('SELECT * FROM vehicles WHERE id = ?');
$stmt->execute([$id]);
$vehicle = $stmt->fetch();

if (!$vehicle) {
    jsonResponse(['success' => false, 'message' => 'Vehicle not found.'], 404);
}

$stmt = db()->prepare('SELECT * FROM vehicle_images WHERE vehicle_id = ? ORDER BY is_main DESC, id ASC');
$stmt->execute([$id]);
$images = $stmt->fetchAll();

$imageUrls = [];
foreach ($images as $img) {
    $imageUrls[] = [
        'id' => $img['id'],
        'url' => getVehicleImageUrl($img['image_path']),
        'is_main' => (bool)$img['is_main'],
    ];
}

if (empty($imageUrls)) {
    $imageUrls[] = ['id' => 0, 'url' => DEFAULT_VEHICLE_IMAGE, 'is_main' => true];
}

$rating = getAverageRating($id);

$stmt = db()->prepare(
    "SELECT r.*, u.full_name FROM reviews r 
     JOIN users u ON r.user_id = u.id 
     WHERE r.vehicle_id = ? AND r.status = 'approved' 
     ORDER BY r.created_at DESC LIMIT 10"
);
$stmt->execute([$id]);
$reviews = $stmt->fetchAll();

$vehicle['images'] = $imageUrls;
$vehicle['avg_rating'] = $rating['avg_rating'];
$vehicle['total_reviews'] = $rating['total_reviews'];
$vehicle['price_formatted'] = formatCurrency((float)$vehicle['rental_price_per_day']);
$vehicle['reviews'] = $reviews;

jsonResponse(['success' => true, 'vehicle' => $vehicle]);
