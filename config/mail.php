<?php
/**
 * Email Configuration (PHPMailer)
 * 
 * For Gmail SMTP:
 * 1. Enable 2-Factor Authentication
 * 2. Generate App Password
 * 3. Use App Password as SMTP_PASS
 */

define('MAIL_HOST', 'smtp.gmail.com');
define('MAIL_PORT', 587);
define('MAIL_USERNAME', 'your-email@gmail.com');
define('MAIL_PASSWORD', 'your-app-password');
define('MAIL_FROM_EMAIL', 'your-email@gmail.com');
define('MAIL_FROM_NAME', APP_NAME);
define('MAIL_ENCRYPTION', 'tls');

// Set to false to log emails instead of sending (useful for development)
define('MAIL_ENABLED', false);
