<?php
require_once __DIR__ . '/../../includes/auth.php';

requireAdmin();

$type = trim($_GET['type'] ?? 'monthly');
$format = trim($_GET['format'] ?? 'json');

$dateFilter = match($type) {
    'daily'   => "DATE(created_at) = CURDATE()",
    'monthly' => "MONTH(created_at) = MONTH(NOW()) AND YEAR(created_at) = YEAR(NOW())",
    'yearly'  => "YEAR(created_at) = YEAR(NOW())",
    default   => "MONTH(created_at) = MONTH(NOW()) AND YEAR(created_at) = YEAR(NOW())",
};

$bookings = db()->query(
    "SELECT b.*, u.full_name, u.email, v.vehicle_name, v.brand
     FROM bookings b
     JOIN users u ON b.user_id = u.id
     JOIN vehicles v ON b.vehicle_id = v.id
     WHERE $dateFilter ORDER BY b.created_at DESC"
)->fetchAll();

$summary = db()->query(
    "SELECT COUNT(*) as total_bookings,
            COALESCE(SUM(total_cost), 0) as total_revenue,
            COALESCE(SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END), 0) as completed,
            COALESCE(SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END), 0) as cancelled
     FROM bookings WHERE $dateFilter"
)->fetch();

if ($format === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="report_' . $type . '_' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Booking #', 'Customer', 'Vehicle', 'Pickup', 'Return', 'Days', 'Amount', 'Status']);
    foreach ($bookings as $b) {
        fputcsv($out, [$b['booking_number'], $b['full_name'], $b['vehicle_name'], $b['pickup_date'], $b['return_date'], $b['total_days'], $b['total_cost'], $b['status']]);
    }
    fclose($out);
    exit;
}

jsonResponse([
    'success' => true,
    'type' => $type,
    'summary' => $summary,
    'bookings' => $bookings,
]);
