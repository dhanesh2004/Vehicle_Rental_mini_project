<?php
/**
 * Application Configuration
 * Vehicle Rental Management System
 */

define('APP_NAME', 'DriveEase Rentals');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost/VehicleRental');
define('APP_ROOT', dirname(__DIR__));

// Session
define('SESSION_TIMEOUT', 3600); // 1 hour in seconds
define('SESSION_NAME', 'VRS_SESSION');

// Security
define('CSRF_TOKEN_NAME', 'csrf_token');
define('PASSWORD_MIN_LENGTH', 8);

// Upload paths
define('UPLOAD_DIR', APP_ROOT . '/uploads');
define('VEHICLE_UPLOAD_DIR', UPLOAD_DIR . '/vehicles');
define('PROFILE_UPLOAD_DIR', UPLOAD_DIR . '/profiles');
define('MAX_IMAGE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/webp']);
define('ALLOWED_IMAGE_EXTENSIONS', ['jpg', 'jpeg', 'png', 'webp']);

// Default images
define('DEFAULT_VEHICLE_IMAGE', APP_URL . '/assets/images/default-vehicle.svg');
define('DEFAULT_PROFILE_IMAGE', APP_URL . '/assets/images/default-avatar.svg');

// Tax rate (GST)
define('TAX_RATE', 0.18); // 18%

// Booking
define('BOOKING_PREFIX', 'BK');

// Timezone
date_default_timezone_set('Asia/Kolkata');

// Error reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_start();
}

// Autoload config files
require_once __DIR__ . '/database.php';
