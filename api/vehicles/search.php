<?php
require_once __DIR__ . '/../../includes/functions.php';

$search     = trim($_GET['search'] ?? '');
$category   = trim($_GET['category'] ?? '');
$brand      = trim($_GET['brand'] ?? '');
$fuel       = trim($_GET['fuel_type'] ?? '');
$transmission = trim($_GET['transmission'] ?? '');
$minPrice   = $_GET['min_price'] ?? '';
$maxPrice   = $_GET['max_price'] ?? '';
$availability = trim($_GET['availability'] ?? '');
$page       = max(1, (int)($_GET['page'] ?? 1));
$perPage    = 9;
$offset     = ($page - 1) * $perPage;

$sql = "SELECT v.*, 
        " . sqlVehicleMainImage() . " as main_img,
        (SELECT COALESCE(AVG(r.rating), 0) FROM reviews r WHERE r.vehicle_id = v.id AND r.status = 'approved') as avg_rating,
        (SELECT COUNT(*) FROM reviews r WHERE r.vehicle_id = v.id AND r.status = 'approved') as review_count
        FROM vehicles v WHERE 1=1";
$countSql = "SELECT COUNT(*) FROM vehicles v WHERE 1=1";
$params = [];

$searchClause = buildVehicleSearchClause($search, $params);
if ($searchClause) {
    $sql .= $searchClause;
    $countSql .= $searchClause;
}
if ($category) {
    $sql .= " AND v.category = ?";
    $countSql .= " AND v.category = ?";
    $params[] = $category;
}
if ($brand) {
    $sql .= " AND v.brand = ?";
    $countSql .= " AND v.brand = ?";
    $params[] = $brand;
}
if ($fuel) {
    $sql .= " AND v.fuel_type = ?";
    $countSql .= " AND v.fuel_type = ?";
    $params[] = $fuel;
}
if ($transmission) {
    $sql .= " AND v.transmission = ?";
    $countSql .= " AND v.transmission = ?";
    $params[] = $transmission;
}
if ($availability) {
    $sql .= " AND v.availability_status = ?";
    $countSql .= " AND v.availability_status = ?";
    $params[] = $availability;
}
if ($minPrice !== '') {
    $sql .= " AND v.rental_price_per_day >= ?";
    $countSql .= " AND v.rental_price_per_day >= ?";
    $params[] = (float)$minPrice;
}
if ($maxPrice !== '') {
    $sql .= " AND v.rental_price_per_day <= ?";
    $countSql .= " AND v.rental_price_per_day <= ?";
    $params[] = (float)$maxPrice;
}

$countStmt = db()->prepare($countSql);
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();

$sql .= " ORDER BY v.created_at DESC LIMIT ? OFFSET ?";
$params[] = $perPage;
$params[] = $offset;

$stmt = db()->prepare($sql);
$stmt->execute($params);
$vehicles = $stmt->fetchAll();

foreach ($vehicles as &$v) {
    $v['image_url'] = getVehicleImageUrl($v['main_img'] ?? $v['main_image']);
    $v['avg_rating'] = round((float)$v['avg_rating'], 1);
    $v['price_formatted'] = formatCurrency((float)$v['rental_price_per_day']);
    unset($v['main_img']);
}

jsonResponse([
    'success' => true,
    'vehicles' => $vehicles,
    'pagination' => [
        'total' => $total,
        'page' => $page,
        'per_page' => $perPage,
        'total_pages' => ceil($total / $perPage),
    ],
]);
