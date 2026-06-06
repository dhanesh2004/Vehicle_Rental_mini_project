<?php
require_once __DIR__ . '/../includes/auth.php';
if (isAdminLoggedIn()) redirect(APP_URL . '/admin/index.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= generateCSRFToken() ?>">
    <title>Admin Login - <?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= APP_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="auth-card fade-in" style="margin-top:5vh;">
            <div class="auth-header">
                <h2><i class="bi bi-shield-lock text-primary"></i> Admin Login</h2>
                <p>Secure access to admin dashboard</p>
            </div>
            <form id="adminLoginForm">
                <?= csrfField() ?>
                <div class="mb-3">
                    <label class="form-label">Username / Email</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Login to Dashboard</button>
            </form>
            <p class="text-center mt-3"><a href="<?= APP_URL ?>">Back to Website</a></p>
        </div>
    </div>
    <div id="toastContainer" class="toast-container position-fixed top-0 end-0 p-3"></div>
    <script>const APP_URL = '<?= APP_URL ?>';</script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= APP_URL ?>/assets/js/main.js"></script>
    <script src="<?= APP_URL ?>/assets/js/auth.js"></script>
</body>
</html>
