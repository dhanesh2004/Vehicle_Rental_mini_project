<?php
$pageTitle = 'Forgot Password';
$extraScripts = ['auth.js'];
require_once __DIR__ . '/includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <div class="auth-card fade-in">
            <div class="auth-header">
                <h2>Forgot Password</h2>
                <p>Enter your email and we'll send you a reset link</p>
            </div>
            <form id="forgotForm">
                <?= csrfField() ?>
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" class="form-control" placeholder="Enter your registered email" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100 mb-3">Send Reset Link</button>
                <p class="text-center"><a href="<?= APP_URL ?>/login.php">Back to Login</a></p>
            </form>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
