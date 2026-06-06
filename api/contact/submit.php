<?php
require_once __DIR__ . '/../../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Invalid request method.'], 405);
}

requireCSRF();

$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

if (empty($name) || empty($email) || empty($subject) || empty($message)) {
    jsonResponse(['success' => false, 'message' => 'All fields are required.']);
}

if (!validateEmail($email)) {
    jsonResponse(['success' => false, 'message' => 'Invalid email address.']);
}

$userId = isLoggedIn() ? $_SESSION['user_id'] : null;

$stmt = db()->prepare(
    'INSERT INTO contact_messages (user_id, name, email, subject, message) VALUES (?, ?, ?, ?, ?)'
);
$stmt->execute([$userId, $name, $email, $subject, $message]);

jsonResponse(['success' => true, 'message' => 'Message sent successfully! We will get back to you soon.']);
