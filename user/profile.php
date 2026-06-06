<?php
$pageTitle = 'My Profile';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();
$user = getCurrentUser();
require_once __DIR__ . '/../includes/header.php';
?>

<section class="py-4">
    <div class="container">
        <h2 class="section-title">My Profile</h2>
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card text-center p-4">
                    <img src="<?= getProfileImageUrl($user['profile_image']) ?>" id="profilePreview" class="rounded-circle mx-auto mb-3" width="120" height="120" style="object-fit:cover;" alt="Profile">
                    <h5><?= sanitize($user['full_name']) ?></h5>
                    <p class="text-muted"><?= sanitize($user['email']) ?></p>
                    <form id="uploadForm" enctype="multipart/form-data">
                        <?= csrfField() ?>
                        <input type="hidden" name="action" value="upload_image">
                        <label class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-camera me-1"></i> Change Photo
                            <input type="file" name="profile_image" id="profileImageInput" accept="image/jpeg,image/png,image/webp" hidden>
                        </label>
                    </form>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title mb-3">Personal Information</h5>
                        <form id="profileForm">
                            <?= csrfField() ?>
                            <input type="hidden" name="action" value="update">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Full Name</label>
                                    <input type="text" name="full_name" class="form-control" value="<?= sanitize($user['full_name']) ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" value="<?= sanitize($user['email']) ?>" disabled>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Phone</label>
                                    <input type="tel" name="phone" class="form-control" value="<?= sanitize($user['phone']) ?>" required>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary">Save Changes</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title mb-3">Change Password</h5>
                        <form id="passwordForm">
                            <?= csrfField() ?>
                            <input type="hidden" name="action" value="change_password">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Current Password</label>
                                    <input type="password" name="current_password" class="form-control" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">New Password</label>
                                    <input type="password" name="new_password" class="form-control" data-password-strength required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Confirm Password</label>
                                    <input type="password" name="confirm_password" class="form-control" required>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-warning">Update Password</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
$('#profileForm, #passwordForm').on('submit', function(e) {
    e.preventDefault();
    VRS.ajax(APP_URL + '/api/user/profile.php', {
        data: $(this).serialize(),
        success: function(res) { VRS.showToast(res.message, res.success ? 'success' : 'error'); },
    });
});

$('#profileImageInput').on('change', function() {
    const formData = new FormData($('#uploadForm')[0]);
    $.ajax({
        url: APP_URL + '/api/user/profile.php', type: 'POST',
        data: formData, processData: false, contentType: false, dataType: 'json',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        success: function(res) {
            VRS.showToast(res.message, res.success ? 'success' : 'error');
            if (res.success && res.image_url) $('#profilePreview').attr('src', res.image_url);
        },
    });
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
