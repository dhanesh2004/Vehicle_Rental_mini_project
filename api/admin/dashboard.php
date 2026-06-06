<?php
require_once __DIR__ . '/../../includes/auth.php';

requireAdmin();

$stats = [];

$queries = [
    'total_users'      => "SELECT COUNT(*) FROM users WHERE role = 'user'",
    'total_vehicles'   => "SELECT COUNT(*) FROM vehicles",
    'active_bookings'  => "SELECT COUNT(*) FROM bookings WHERE status IN ('approved','active')",
    'pending_bookings' => "SELECT COUNT(*) FROM bookings WHERE status = 'pending'",
    'total_revenue'    => "SELECT COALESCE(SUM(total_cost), 0) FROM bookings WHERE status IN ('approved','active','completed')",
    'available_vehicles' => "SELECT COUNT(*) FROM vehicles WHERE availability_status = 'available'",
    'pending_reviews'  => "SELECT COUNT(*) FROM reviews WHERE status = 'pending'",
    'new_messages'     => "SELECT COUNT(*) FROM contact_messages WHERE status = 'new'",
];

foreach ($queries as $key => $sql) {
    $stats[$key] = db()->query($sql)->fetchColumn();
}

$stats['total_revenue_formatted'] = formatCurrency((float)$stats['total_revenue']);

// Monthly revenue (last 6 months)
$monthlyRevenue = db()->query(
    "SELECT DATE_FORMAT(created_at, '%b %Y') as month, 
            DATE_FORMAT(created_at, '%Y-%m') as sort_month,
            COALESCE(SUM(total_cost), 0) as revenue
     FROM bookings WHERE status IN ('approved','active','completed')
     AND created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
     GROUP BY sort_month, month ORDER BY sort_month"
)->fetchAll();

// Booking trends (last 6 months)
$bookingTrends = db()->query(
    "SELECT DATE_FORMAT(created_at, '%b %Y') as month,
            DATE_FORMAT(created_at, '%Y-%m') as sort_month,
            COUNT(*) as count
     FROM bookings WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
     GROUP BY sort_month, month ORDER BY sort_month"
)->fetchAll();

// Vehicle utilization
$vehicleUtil = db()->query(
    "SELECT v.vehicle_name, v.category,
            COUNT(b.id) as booking_count,
            COALESCE(SUM(b.total_cost), 0) as revenue
     FROM vehicles v
     LEFT JOIN bookings b ON v.id = b.vehicle_id AND b.status IN ('approved','active','completed')
     GROUP BY v.id ORDER BY booking_count DESC LIMIT 8"
)->fetchAll();

// Recent bookings
$recentBookings = db()->query(
    "SELECT b.*, u.full_name, v.vehicle_name
     FROM bookings b
     JOIN users u ON b.user_id = u.id
     JOIN vehicles v ON b.vehicle_id = v.id
     ORDER BY b.created_at DESC LIMIT 5"
)->fetchAll();

jsonResponse([
    'success' => true,
    'stats' => $stats,
    'monthly_revenue' => $monthlyRevenue,
    'booking_trends' => $bookingTrends,
    'vehicle_utilization' => $vehicleUtil,
    'recent_bookings' => $recentBookings,
]);
