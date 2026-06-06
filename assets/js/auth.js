/**
 * Authentication JavaScript
 */

$(document).ready(function() {

    // Login Form
    $('#loginForm').on('submit', function(e) {
        e.preventDefault();
        if (!validateForm($(this))) return;

        VRS.showLoading();
        VRS.ajax(APP_URL + '/api/auth/login.php', {
            data: $(this).serialize(),
            success: function(res) {
                VRS.hideLoading();
                if (res.success) {
                    VRS.showToast(res.message);
                    setTimeout(() => {
                        const redirect = new URLSearchParams(window.location.search).get('redirect');
                        window.location.href = redirect || APP_URL + '/user/dashboard.php';
                    }, 1000);
                } else {
                    VRS.showToast(res.message, 'error');
                }
            },
            error: function() {
                VRS.hideLoading();
                VRS.showToast('An error occurred. Please try again.', 'error');
            },
        });
    });

    // Register Form
    $('#registerForm').on('submit', function(e) {
        e.preventDefault();
        if (!validateForm($(this))) return;

        const password = $('#password').val();
        const confirm = $('#confirm_password').val();
        if (password !== confirm) {
            VRS.showToast('Passwords do not match.', 'error');
            return;
        }

        VRS.showLoading();
        VRS.ajax(APP_URL + '/api/auth/register.php', {
            data: $(this).serialize(),
            success: function(res) {
                VRS.hideLoading();
                if (res.success) {
                    VRS.showToast(res.message);
                    setTimeout(() => window.location.href = APP_URL + '/user/dashboard.php', 1500);
                } else {
                    VRS.showToast(res.message, 'error');
                }
            },
            error: function() {
                VRS.hideLoading();
                VRS.showToast('Registration failed. Please try again.', 'error');
            },
        });
    });

    // Forgot Password
    $('#forgotForm').on('submit', function(e) {
        e.preventDefault();
        VRS.showLoading();
        VRS.ajax(APP_URL + '/api/auth/forgot-password.php', {
            data: $(this).serialize(),
            success: function(res) {
                VRS.hideLoading();
                VRS.showToast(res.message, res.success ? 'success' : 'error');
            },
        });
    });

    // Reset Password
    $('#resetForm').on('submit', function(e) {
        e.preventDefault();
        if ($('#new_password').val() !== $('#confirm_password').val()) {
            VRS.showToast('Passwords do not match.', 'error');
            return;
        }
        VRS.showLoading();
        VRS.ajax(APP_URL + '/api/auth/reset-password.php', {
            data: $(this).serialize(),
            success: function(res) {
                VRS.hideLoading();
                if (res.success) {
                    VRS.showToast(res.message);
                    setTimeout(() => window.location.href = APP_URL + '/login.php', 2000);
                } else {
                    VRS.showToast(res.message, 'error');
                }
            },
        });
    });

    // Admin Login
    $('#adminLoginForm').on('submit', function(e) {
        e.preventDefault();
        VRS.showLoading();
        VRS.ajax(APP_URL + '/api/admin/login.php', {
            data: $(this).serialize(),
            success: function(res) {
                VRS.hideLoading();
                if (res.success) {
                    VRS.showToast(res.message);
                    setTimeout(() => window.location.href = APP_URL + '/admin/index.php', 1000);
                } else {
                    VRS.showToast(res.message, 'error');
                }
            },
        });
    });
});
