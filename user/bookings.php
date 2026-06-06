<?php
$pageTitle = 'My Bookings';
$extraScripts = ['bookings.js'];
require_once __DIR__ . '/../includes/auth.php';
requireLogin();
require_once __DIR__ . '/../includes/header.php';
?>

<section class="py-4 bg-white">
    <div class="container">
        <h2 class="section-title">My Bookings</h2>
        <div class="btn-group mb-3" role="group">
            <button class="btn btn-outline-primary btn-sm filter-status active" data-status="">All</button>
            <button class="btn btn-outline-primary btn-sm filter-status" data-status="pending">Pending</button>
            <button class="btn btn-outline-primary btn-sm filter-status" data-status="approved">Approved</button>
            <button class="btn btn-outline-primary btn-sm filter-status" data-status="active">Active</button>
            <button class="btn btn-outline-primary btn-sm filter-status" data-status="completed">Completed</button>
            <button class="btn btn-outline-primary btn-sm filter-status" data-status="cancelled">Cancelled</button>
        </div>
    </div>
</section>

<section class="py-4">
    <div class="container">
        <div id="bookingsList"></div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
