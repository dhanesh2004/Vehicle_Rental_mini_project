<?php
require_once __DIR__ . '/../../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Invalid request method.'], 405);
}

requireCSRF();

$type = $_POST['type'] ?? 'user';

if ($type === 'admin') {
    logoutAdmin();
} else {
    logoutUser();
}

jsonResponse(['success' => true, 'message' => 'Logged out successfully.']);
