/**
 * Main JavaScript - Vehicle Rental Management System
 */

const VRS = {
    csrfToken: () => $('meta[name="csrf-token"]').attr('content'),

    ajax: function(url, options = {}) {
        const defaults = {
            type: 'POST',
            dataType: 'json',
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-Token': this.csrfToken() },
        };
        return $.ajax(url, { ...defaults, ...options });
    },

    showToast: function(message, type = 'success') {
        const bgClass = { success: 'bg-success', error: 'bg-danger', warning: 'bg-warning', info: 'bg-info' };
        const id = 'toast-' + Date.now();
        const html = `
            <div id="${id}" class="toast align-items-center text-white ${bgClass[type] || bgClass.success} border-0" role="alert">
                <div class="d-flex">
                    <div class="toast-body">${message}</div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>`;
        $('#toastContainer').append(html);
        const toast = new bootstrap.Toast(document.getElementById(id), { delay: 4000 });
        toast.show();
        document.getElementById(id).addEventListener('hidden.bs.toast', () => document.getElementById(id).remove());
    },

    showLoading: function() {
        if (!$('#loadingOverlay').length) {
            $('body').append('<div id="loadingOverlay" class="loading-overlay"><div class="spinner-custom"></div></div>');
        }
    },

    hideLoading: function() {
        $('#loadingOverlay').remove();
    },

    formatCurrency: function(amount) {
        return '₹' + parseFloat(amount).toLocaleString('en-IN', { minimumFractionDigits: 2 });
    },

    statusBadge: function(status) {
        return `<span class="status-badge status-${status}">${status}</span>`;
    },

    renderStars: function(rating) {
        let stars = '';
        for (let i = 1; i <= 5; i++) {
            stars += i <= Math.round(rating)
                ? '<i class="bi bi-star-fill"></i>'
                : '<i class="bi bi-star"></i>';
        }
        return `<span class="rating-stars">${stars}</span>`;
    },
};

// Logout handler
$(document).on('click', '#logoutBtn', function(e) {
    e.preventDefault();
    VRS.ajax(APP_URL + '/api/auth/logout.php', {
        data: { csrf_token: VRS.csrfToken(), type: 'user' },
        success: function(res) {
            VRS.showToast(res.message);
            setTimeout(() => window.location.href = APP_URL, 1000);
        },
    });
});

// Navbar scroll effect
$(window).on('scroll', function() {
    if ($(window).scrollTop() > 50) {
        $('#mainNav').css('box-shadow', '0 2px 20px rgba(0,0,0,.15)');
    } else {
        $('#mainNav').css('box-shadow', '');
    }
});

// Password strength indicator
$(document).on('input', '[data-password-strength]', function() {
    const val = $(this).val();
    const $bar = $(this).siblings('.password-strength');
    if (!$bar.length) {
        $(this).after('<div class="password-strength"></div>');
    }
    const $strength = $(this).siblings('.password-strength');
    let score = 0;
    if (val.length >= 8) score++;
    if (/[A-Z]/.test(val)) score++;
    if (/[0-9]/.test(val)) score++;
    if (/[@$!%*?&]/.test(val)) score++;
    $strength.removeClass('strength-weak strength-medium strength-strong');
    if (score <= 1) $strength.addClass('strength-weak');
    else if (score <= 3) $strength.addClass('strength-medium');
    else $strength.addClass('strength-strong');
});

// Form validation helper
function validateForm($form) {
    let valid = true;
    $form.find('[required]').each(function() {
        if (!$(this).val().trim()) {
            $(this).addClass('is-invalid');
            valid = false;
        } else {
            $(this).removeClass('is-invalid');
        }
    });
    return valid;
}
