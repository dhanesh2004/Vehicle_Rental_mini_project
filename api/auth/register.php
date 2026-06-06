<?php
require_once __DIR__ . '/../../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Invalid request method.'], 405);
}

requireCSRF();

$name     = trim($_POST['full_name'] ?? '');
$email    = trim($_POST['email'] ?? '');
$phone    = trim($_POST['phone'] ?? '');
$password = $_POST['password'] ?? '';
$confirm  = $_POST['confirm_password'] ?? '';

if (empty($name) || empty($email) || empty($phone) || empty($password)) {
    jsonResponse(['success' => false, 'message' => 'All fields are required.']);
}

if ($password !== $confirm) {
    jsonResponse(['success' => false, 'message' => 'Passwords do not match.']);
}

$result = registerUser($name, $email, $phone, $password);

if ($result['success']) {
    $stmt = db()->prepare('SELECT * FROM users WHERE id = ?');
    $stmt->execute([$result['user_id']]);
    $user = $stmt->fetch();
    loginUser($user);
}

jsonResponse($result);
