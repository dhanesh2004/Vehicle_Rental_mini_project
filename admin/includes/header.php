<?php
require_once __DIR__ . '/../../includes/auth.php';
requireAdmin();
$admin = getCurrentAdmin();
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= generateCSRFToken() ?>">
    <title><?= $pageTitle ?? 'Admin' ?> - <?= APP_NAME ?> Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="<?= APP_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="admin-wrapper">
    <aside class="admin-sidebar">
        <div class="sidebar-brand"><i class="bi bi-speedometer2 me-2"></i><?= APP_NAME ?></div>
        <nav class="nav flex-column py-3">
            <a class="nav-link <?= $currentPage === 'index' ? 'active' : '' ?>" href="<?= APP_URL ?>/admin/index.php"><i class="bi bi-grid"></i> Dashboard</a>
            <a class="nav-link <?= $currentPage === 'vehicles' ? 'active' : '' ?>" href="<?= APP_URL ?>/admin/vehicles.php"><i class="bi bi-car-front"></i> Vehicles</a>
            <a class="nav-link <?= $currentPage === 'bookings' ? 'active' : '' ?>" href="<?= APP_URL ?>/admin/bookings.php"><i class="bi bi-calendar-check"></i> Bookings</a>
            <a class="nav-link <?= $currentPage === 'users' ? 'active' : '' ?>" href="<?= APP_URL ?>/admin/users.php"><i class="bi bi-people"></i> Users</a>
            <a class="nav-link <?= $currentPage === 'reviews' ? 'active' : '' ?>" href="<?= APP_URL ?>/admin/reviews.php"><i class="bi bi-star"></i> Reviews</a>
            <a class="nav-link <?= $currentPage === 'reports' ? 'active' : '' ?>" href="<?= APP_URL ?>/admin/reports.php"><i class="bi bi-file-earmark-bar-graph"></i> Reports</a>
            <hr class="mx-3 border-secondary">
            <a class="nav-link" href="<?= APP_URL ?>" target="_blank"><i class="bi bi-box-arrow-up-right"></i> View Site</a>
            <a class="nav-link text-danger" href="#" id="adminLogout"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </nav>
    </aside>
    <div class="admin-content">
        <header class="admin-header">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm btn-outline-secondary d-lg-none" id="sidebarToggle"><i class="bi bi-list"></i></button>
                <h5 class="mb-0"><?= $pageTitle ?? 'Dashboard' ?></h5>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="text-muted small">Welcome, <strong><?= sanitize($admin['full_name']) ?></strong></span>
            </div>
        </header>
        <div class="admin-body">
        <div id="toastContainer" class="toast-container position-fixed top-0 end-0 p-3" style="z-index:1100;"></div>
