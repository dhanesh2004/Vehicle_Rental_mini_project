<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/mailer.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Invalid request method.'], 405);
}

requireCSRF();

$email = trim($_POST['email'] ?? '');

if (empty($email) || !validateEmail($email)) {
    jsonResponse(['success' => false, 'message' => 'Please enter a valid email address.']);
}

$stmt = db()->prepare('SELECT id FROM users WHERE email = ?');
$stmt->execute([$email]);

if (!$stmt->fetch()) {
    jsonResponse(['success' => true, 'message' => 'If the email exists, a reset link has been sent.']);
}

$token = generateToken();
$expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

$stmt = db()->prepare('DELETE FROM password_resets WHERE email = ?');
$stmt->execute([$email]);

$stmt = db()->prepare('INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?)');
$stmt->execute([$email, $token, $expires]);

sendPasswordResetEmail($email, $token);

jsonResponse(['success' => true, 'message' => 'If the email exists, a reset link has been sent.']);
