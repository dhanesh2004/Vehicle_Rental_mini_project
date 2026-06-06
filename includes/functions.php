<?php
/**
 * Common Helper Functions
 */

require_once __DIR__ . '/../config/config.php';

function sanitize(string $input): string {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): void {
    header('Location: ' . $url);
    exit;
}

function jsonResponse(array $data, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function isAjax(): bool {
    return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

function generateToken(int $length = 32): string {
    return bin2hex(random_bytes($length));
}

function generateBookingNumber(): string {
    return BOOKING_PREFIX . date('Ymd') . strtoupper(substr(uniqid(), -6));
}

function formatCurrency(float $amount): string {
    return '₹' . number_format($amount, 2);
}

function formatDate(string $date, string $format = 'd M Y'): string {
    return date($format, strtotime($date));
}

function calculateDays(string $start, string $end): int {
    $startDate = new DateTime($start);
    $endDate = new DateTime($end);
    $diff = $startDate->diff($endDate);
    return max(1, $diff->days);
}

function calculateBookingCost(float $pricePerDay, int $days): array {
    $rentalCost = $pricePerDay * $days;
    $taxAmount = round($rentalCost * TAX_RATE, 2);
    $totalCost = $rentalCost + $taxAmount;
    return [
        'rental_cost' => $rentalCost,
        'tax_amount'  => $taxAmount,
        'total_cost'  => $totalCost,
        'total_days'  => $days,
    ];
}

function validateEmail(string $email): bool {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function validatePhone(string $phone): bool {
    return preg_match('/^[6-9]\d{9}$/', $phone) === 1;
}

function validatePassword(string $password): array {
    $errors = [];
    if (strlen($password) < PASSWORD_MIN_LENGTH) {
        $errors[] = 'Password must be at least ' . PASSWORD_MIN_LENGTH . ' characters.';
    }
    if (!preg_match('/[A-Z]/', $password)) {
        $errors[] = 'Password must contain at least one uppercase letter.';
    }
    if (!preg_match('/[a-z]/', $password)) {
        $errors[] = 'Password must contain at least one lowercase letter.';
    }
    if (!preg_match('/[0-9]/', $password)) {
        $errors[] = 'Password must contain at least one number.';
    }
    if (!preg_match('/[@$!%*?&]/', $password)) {
        $errors[] = 'Password must contain at least one special character (@$!%*?&).';
    }
    return $errors;
}

function uploadImage(array $file, string $destination, string $prefix = 'img'): array {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Upload failed. Please try again.'];
    }
    if ($file['size'] > MAX_IMAGE_SIZE) {
        return ['success' => false, 'message' => 'File size exceeds 5MB limit.'];
    }
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mimeType, ALLOWED_IMAGE_TYPES)) {
        return ['success' => false, 'message' => 'Invalid file type. Allowed: JPG, PNG, WEBP.'];
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ALLOWED_IMAGE_EXTENSIONS)) {
        return ['success' => false, 'message' => 'Invalid file extension.'];
    }

    if (!is_dir($destination)) {
        mkdir($destination, 0755, true);
    }

    $filename = $prefix . '_' . uniqid() . '_' . time() . '.' . $ext;
    $filepath = $destination . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $filepath)) {
        return ['success' => false, 'message' => 'Failed to save file.'];
    }

    return ['success' => true, 'filename' => $filename, 'path' => $filepath];
}

function deleteFile(string $filepath): bool {
    if (file_exists($filepath)) {
        return unlink($filepath);
    }
    return false;
}

/**
 * SQL subquery for a vehicle's display image (main image, or first upload as fallback).
 */
function sqlVehicleMainImage(string $vehicleIdColumn = 'v.id'): string {
    return "(SELECT image_path FROM vehicle_images WHERE vehicle_id = {$vehicleIdColumn} ORDER BY is_main DESC, id ASC LIMIT 1)";
}

function getVehicleImageUrl(?string $imagePath): string {
    if ($imagePath && file_exists(UPLOAD_DIR . '/vehicles/' . $imagePath)) {
        return APP_URL . '/uploads/vehicles/' . $imagePath;
    }
    return DEFAULT_VEHICLE_IMAGE;
}

function vehicleHasMainImage(int $vehicleId): bool {
    $stmt = db()->prepare('SELECT COUNT(*) FROM vehicle_images WHERE vehicle_id = ? AND is_main = 1');
    $stmt->execute([$vehicleId]);
    if ((int)$stmt->fetchColumn() > 0) {
        return true;
    }
    $stmt = db()->prepare('SELECT main_image FROM vehicles WHERE id = ?');
    $stmt->execute([$vehicleId]);
    return !empty($stmt->fetchColumn());
}

function setVehicleMainImage(int $vehicleId, string $filename): void {
    db()->prepare('UPDATE vehicle_images SET is_main = 0 WHERE vehicle_id = ?')->execute([$vehicleId]);
    $stmt = db()->prepare('UPDATE vehicle_images SET is_main = 1 WHERE vehicle_id = ? AND image_path = ?');
    $stmt->execute([$vehicleId, $filename]);
    if ($stmt->rowCount() === 0) {
        $stmt = db()->prepare('INSERT INTO vehicle_images (vehicle_id, image_path, is_main) VALUES (?, ?, 1)');
        $stmt->execute([$vehicleId, $filename]);
    }
    db()->prepare('UPDATE vehicles SET main_image = ? WHERE id = ?')->execute([$filename, $vehicleId]);
}

function getProfileImageUrl(?string $imagePath): string {
    if ($imagePath && file_exists(UPLOAD_DIR . '/profiles/' . $imagePath)) {
        return APP_URL . '/uploads/profiles/' . $imagePath;
    }
    return DEFAULT_PROFILE_IMAGE;
}

function createNotification(int $userId, string $type, string $title, string $message): void {
    $stmt = db()->prepare(
        'INSERT INTO notifications (user_id, type, title, message) VALUES (?, ?, ?, ?)'
    );
    $stmt->execute([$userId, $type, $title, $message]);
}

function getAverageRating(int $vehicleId): array {
    $stmt = db()->prepare(
        "SELECT COALESCE(AVG(rating), 0) as avg_rating, COUNT(*) as total_reviews
         FROM reviews WHERE vehicle_id = ? AND status = 'approved'"
    );
    $stmt->execute([$vehicleId]);
    $result = $stmt->fetch();
    return [
        'avg_rating'    => round((float)$result['avg_rating'], 1),
        'total_reviews' => (int)$result['total_reviews'],
    ];
}

function isVehicleAvailable(int $vehicleId, string $pickup, string $return, ?int $excludeBookingId = null): bool {
    $sql = "SELECT COUNT(*) FROM bookings
            WHERE vehicle_id = ? AND status NOT IN ('cancelled', 'completed')
            AND pickup_date <= ? AND return_date >= ?";
    $params = [$vehicleId, $return, $pickup];

    if ($excludeBookingId) {
        $sql .= " AND id != ?";
        $params[] = $excludeBookingId;
    }

    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return (int)$stmt->fetchColumn() === 0;
}

/**
 * Build SQL WHERE fragment for case-insensitive vehicle text search.
 * Each word must appear somewhere in name, brand, model, registration, or description.
 */
function buildVehicleSearchClause(string $search, array &$params): string {
    $search = trim($search);
    if ($search === '') {
        return '';
    }

    $terms = preg_split('/\s+/', $search, -1, PREG_SPLIT_NO_EMPTY);
    if (empty($terms)) {
        return '';
    }

    $searchableExpr = "LOWER(CONCAT_WS(' ', v.vehicle_name, v.brand, v.model, v.registration_number, COALESCE(v.description, '')))";
    $termConditions = [];

    foreach ($terms as $term) {
        $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], strtolower($term));
        $termConditions[] = "$searchableExpr LIKE ? ESCAPE '\\\\'";
        $params[] = '%' . $escaped . '%';
    }

    return ' AND (' . implode(' AND ', $termConditions) . ')';
}

function getBrands(): array {
    $stmt = db()->query("SELECT DISTINCT brand FROM vehicles ORDER BY brand");
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

function getCategories(): array {
    return ['Bike', 'Scooter', 'Hatchback', 'Sedan', 'SUV', 'Luxury Car'];
}

function getFuelTypes(): array {
    return ['Petrol', 'Diesel', 'Electric', 'Hybrid', 'CNG'];
}

function getTransmissionTypes(): array {
    return ['Manual', 'Automatic'];
}
