<?php
$pageTitle = 'Contact Us';
require_once __DIR__ . '/includes/auth.php';
$currentUser = getCurrentUser();
require_once __DIR__ . '/includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Contact Us</h2>
            <p class="section-subtitle">Have questions? We'd love to hear from you.</p>
        </div>
        <div class="row g-5">
            <div class="col-lg-5">
                <div class="card h-100">
                    <div class="card-body p-4">
                        <h4 class="mb-4">Get in Touch</h4>
                        <div class="d-flex mb-4">
                            <div class="stat-icon me-3" style="width:48px;height:48px;background:#dbeafe;color:#2563eb;"><i class="bi bi-geo-alt"></i></div>
                            <div><h6>Address</h6><p class="text-muted mb-0">123 Rental Street, Andheri West, Mumbai, Maharashtra 400053</p></div>
                        </div>
                        <div class="d-flex mb-4">
                            <div class="stat-icon me-3" style="width:48px;height:48px;background:#d1fae5;color:#10b981;"><i class="bi bi-telephone"></i></div>
                            <div><h6>Phone</h6><p class="text-muted mb-0">+91 98765 43210</p></div>
                        </div>
                        <div class="d-flex mb-4">
                            <div class="stat-icon me-3" style="width:48px;height:48px;background:#fef3c7;color:#f59e0b;"><i class="bi bi-envelope"></i></div>
                            <div><h6>Email</h6><p class="text-muted mb-0">support@driveease.com</p></div>
                        </div>
                        <div class="d-flex">
                            <div class="stat-icon me-3" style="width:48px;height:48px;background:#ede9fe;color:#7c3aed;"><i class="bi bi-clock"></i></div>
                            <div><h6>Working Hours</h6><p class="text-muted mb-0">Mon - Sat: 8:00 AM - 8:00 PM</p></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="card">
                    <div class="card-body p-4">
                        <form id="contactForm">
                            <?= csrfField() ?>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Your Name</label>
                                    <input type="text" name="name" class="form-control" value="<?= $currentUser ? sanitize($currentUser['full_name']) : '' ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" value="<?= $currentUser ? sanitize($currentUser['email']) : '' ?>" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Subject</label>
                                    <input type="text" name="subject" class="form-control" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Message</label>
                                    <textarea name="message" class="form-control" rows="5" required></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-send me-2"></i>Send Message</button>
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
$('#contactForm').on('submit', function(e) {
    e.preventDefault();
    VRS.showLoading();
    VRS.ajax(APP_URL + '/api/contact/submit.php', {
        data: $(this).serialize(),
        success: function(res) {
            VRS.hideLoading();
            VRS.showToast(res.message, res.success ? 'success' : 'error');
            if (res.success) $('#contactForm')[0].reset();
        },
    });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
