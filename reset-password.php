<?php
$pageTitle = 'Reset Password';
$token = $_GET['token'] ?? '';
$extraScripts = ['auth.js'];
require_once __DIR__ . '/includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <div class="auth-card fade-in">
            <div class="auth-header">
                <h2>Reset Password</h2>
                <p>Enter your new password below</p>
            </div>
            <?php if (empty($token)): ?>
                <div class="alert alert-danger">Invalid reset link. <a href="<?= APP_URL ?>/forgot-password.php">Request a new one</a>.</div>
            <?php else: ?>
            <form id="resetForm">
                <?= csrfField() ?>
                <input type="hidden" name="token" value="<?= sanitize($token) ?>">
                <div class="mb-3">
                    <label class="form-label">New Password</label>
                    <input type="password" name="password" id="new_password" class="form-control" data-password-strength required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="confirm_password" id="confirm_password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Reset Password</button>
            </form>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
