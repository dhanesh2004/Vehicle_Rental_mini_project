<?php
require_once __DIR__ . '/../../includes/auth.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $user = getCurrentUser();
    $user['profile_image_url'] = getProfileImageUrl($user['profile_image']);
    jsonResponse(['success' => true, 'user' => $user]);
}

requireCSRF();

$action = $_POST['action'] ?? 'update';
$userId = $_SESSION['user_id'];

if ($action === 'update') {
    $name  = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if (empty($name)) {
        jsonResponse(['success' => false, 'message' => 'Name is required.']);
    }
    if (!validatePhone($phone)) {
        jsonResponse(['success' => false, 'message' => 'Invalid phone number.']);
    }

    $stmt = db()->prepare('UPDATE users SET full_name = ?, phone = ? WHERE id = ?');
    $stmt->execute([$name, $phone, $userId]);

    $_SESSION['user_name'] = $name;
    jsonResponse(['success' => true, 'message' => 'Profile updated successfully.']);
}

if ($action === 'upload_image') {
    if (!isset($_FILES['profile_image'])) {
        jsonResponse(['success' => false, 'message' => 'No image uploaded.']);
    }

    $result = uploadImage($_FILES['profile_image'], PROFILE_UPLOAD_DIR, 'profile');
    if (!$result['success']) {
        jsonResponse($result);
    }

    $stmt = db()->prepare('SELECT profile_image FROM users WHERE id = ?');
    $stmt->execute([$userId]);
    $old = $stmt->fetch();
    if ($old && $old['profile_image']) {
        deleteFile(PROFILE_UPLOAD_DIR . '/' . $old['profile_image']);
    }

    $stmt = db()->prepare('UPDATE users SET profile_image = ? WHERE id = ?');
    $stmt->execute([$result['filename'], $userId]);

    jsonResponse([
        'success' => true,
        'message' => 'Profile picture updated.',
        'image_url' => getProfileImageUrl($result['filename']),
    ]);
}

if ($action === 'change_password') {
    $current = $_POST['current_password'] ?? '';
    $new     = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    $stmt = db()->prepare('SELECT password FROM users WHERE id = ?');
    $stmt->execute([$userId]);
    $user = $stmt->fetch();

    if (!password_verify($current, $user['password'])) {
        jsonResponse(['success' => false, 'message' => 'Current password is incorrect.']);
    }
    if ($new !== $confirm) {
        jsonResponse(['success' => false, 'message' => 'New passwords do not match.']);
    }
    $passErrors = validatePassword($new);
    if (!empty($passErrors)) {
        jsonResponse(['success' => false, 'message' => implode(' ', $passErrors)]);
    }

    $stmt = db()->prepare('UPDATE users SET password = ? WHERE id = ?');
    $stmt->execute([password_hash($new, PASSWORD_DEFAULT), $userId]);

    jsonResponse(['success' => true, 'message' => 'Password changed successfully.']);
}

jsonResponse(['success' => false, 'message' => 'Invalid action.']);
