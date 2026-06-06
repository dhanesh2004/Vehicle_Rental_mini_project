<?php
/**
 * Security Functions - CSRF, Session, XSS Protection
 */

require_once __DIR__ . '/functions.php';

function generateCSRFToken(): string {
    if (empty($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

function validateCSRFToken(?string $token): bool {
    if (empty($token) || empty($_SESSION[CSRF_TOKEN_NAME])) {
        return false;
    }
    return hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
}

function csrfField(): string {
    $token = generateCSRFToken();
    return '<input type="hidden" name="csrf_token" value="' . $token . '">';
}

function checkSessionTimeout(): void {
    if (isset($_SESSION['last_activity'])) {
        if (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT) {
            session_unset();
            session_destroy();
            if (isApiRequest()) {
                jsonResponse(['success' => false, 'message' => 'Session expired. Please login again.', 'redirect' => APP_URL . '/login.php'], 401);
            }
            redirect(APP_URL . '/login.php?timeout=1');
        }
    }
    $_SESSION['last_activity'] = time();
}

function requireCSRF(): void {
    $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!validateCSRFToken($token)) {
        jsonResponse(['success' => false, 'message' => 'Invalid security token. Please refresh and try again.'], 403);
    }
}

function setSecurityHeaders(): void {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('X-XSS-Protection: 1; mode=block');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}

setSecurityHeaders();
