<?php
require_once __DIR__ . '/../../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Invalid request method.'], 405);
}

requireCSRF();

$token    = trim($_POST['token'] ?? '');
$password = $_POST['password'] ?? '';
$confirm  = $_POST['confirm_password'] ?? '';

if (empty($token) || empty($password)) {
    jsonResponse(['success' => false, 'message' => 'All fields are required.']);
}

if ($password !== $confirm) {
    jsonResponse(['success' => false, 'message' => 'Passwords do not match.']);
}

$passErrors = validatePassword($password);
if (!empty($passErrors)) {
    jsonResponse(['success' => false, 'message' => implode(' ', $passErrors)]);
}

$stmt = db()->prepare('SELECT * FROM password_resets WHERE token = ? AND expires_at > NOW()');
$stmt->execute([$token]);
$reset = $stmt->fetch();

if (!$reset) {
    jsonResponse(['success' => false, 'message' => 'Invalid or expired reset link.']);
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
$stmt = db()->prepare('UPDATE users SET password = ? WHERE email = ?');
$stmt->execute([$hashedPassword, $reset['email']]);

$stmt = db()->prepare('DELETE FROM password_resets WHERE email = ?');
$stmt->execute([$reset['email']]);

jsonResponse(['success' => true, 'message' => 'Password reset successful! You can now login.']);
