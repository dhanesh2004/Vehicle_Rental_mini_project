<?php
/**
 * Authentication Helper Functions
 */

require_once __DIR__ . '/security.php';

function isLoggedIn(): bool {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function isAdminLoggedIn(): bool {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

function getCurrentUser(): ?array {
    if (!isLoggedIn()) return null;
    static $user = null;
    if ($user === null) {
        $stmt = db()->prepare('SELECT id, full_name, email, phone, profile_image, role, status FROM users WHERE id = ?');
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch() ?: null;
    }
    return $user;
}

function getCurrentAdmin(): ?array {
    if (!isAdminLoggedIn()) return null;
    static $admin = null;
    if ($admin === null) {
        $stmt = db()->prepare('SELECT id, username, email, full_name FROM admins WHERE id = ?');
        $stmt->execute([$_SESSION['admin_id']]);
        $admin = $stmt->fetch() ?: null;
    }
    return $admin;
}

function isApiRequest(): bool {
    return isAjax() || str_contains($_SERVER['REQUEST_URI'] ?? '', '/api/');
}

function requireLogin(): void {
    checkSessionTimeout();
    if (!isLoggedIn()) {
        if (isApiRequest()) {
            jsonResponse(['success' => false, 'message' => 'Please login to continue.', 'redirect' => APP_URL . '/login.php'], 401);
        }
        redirect(APP_URL . '/login.php');
    }
}

function requireAdmin(): void {
    checkSessionTimeout();
    if (!isAdminLoggedIn()) {
        if (isAjax()) {
            jsonResponse(['success' => false, 'message' => 'Admin access required.', 'redirect' => APP_URL . '/admin/login.php'], 401);
        }
        redirect(APP_URL . '/admin/login.php');
    }
}

function loginUser(array $user): void {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['full_name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_role'] = $user['role'] ?? 'user';
    $_SESSION['last_activity'] = time();
    session_regenerate_id(true);
}

function loginAdmin(array $admin): void {
    $_SESSION['admin_id'] = $admin['id'];
    $_SESSION['admin_name'] = $admin['full_name'];
    $_SESSION['admin_username'] = $admin['username'];
    $_SESSION['last_activity'] = time();
    session_regenerate_id(true);

    $stmt = db()->prepare('UPDATE admins SET last_login = NOW() WHERE id = ?');
    $stmt->execute([$admin['id']]);
}

function logoutUser(): void {
    unset($_SESSION['user_id'], $_SESSION['user_name'], $_SESSION['user_email'], $_SESSION['user_role']);
}

function logoutAdmin(): void {
    unset($_SESSION['admin_id'], $_SESSION['admin_name'], $_SESSION['admin_username']);
}

function registerUser(string $name, string $email, string $phone, string $password): array {
    if (!validateEmail($email)) {
        return ['success' => false, 'message' => 'Invalid email address.'];
    }
    if (!validatePhone($phone)) {
        return ['success' => false, 'message' => 'Invalid phone number. Must be 10 digits starting with 6-9.'];
    }
    $passErrors = validatePassword($password);
    if (!empty($passErrors)) {
        return ['success' => false, 'message' => implode(' ', $passErrors)];
    }

    $stmt = db()->prepare('SELECT id FROM users WHERE email = ?');
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        return ['success' => false, 'message' => 'Email already registered.'];
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $stmt = db()->prepare(
        'INSERT INTO users (full_name, email, phone, password) VALUES (?, ?, ?, ?)'
    );
    $stmt->execute([$name, $email, $phone, $hashedPassword]);

    return ['success' => true, 'message' => 'Registration successful!', 'user_id' => (int)db()->lastInsertId()];
}

function authenticateUser(string $email, string $password): array {
    $stmt = db()->prepare('SELECT * FROM users WHERE email = ? AND status = ?');
    $stmt->execute([$email, 'active']);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        return ['success' => false, 'message' => 'Invalid email or password.'];
    }

    loginUser($user);
    return ['success' => true, 'message' => 'Login successful!', 'user' => [
        'id' => $user['id'],
        'full_name' => $user['full_name'],
        'email' => $user['email'],
    ]];
}

function authenticateAdmin(string $username, string $password): array {
    $stmt = db()->prepare('SELECT * FROM admins WHERE username = ? OR email = ?');
    $stmt->execute([$username, $username]);
    $admin = $stmt->fetch();

    if (!$admin || !password_verify($password, $admin['password'])) {
        return ['success' => false, 'message' => 'Invalid credentials.'];
    }

    loginAdmin($admin);
    return ['success' => true, 'message' => 'Welcome back, ' . $admin['full_name'] . '!'];
}

function handleGoogleLogin(array $googleUser): array {
    $googleId = $googleUser['id'];
    $email = $googleUser['email'];
    $name = $googleUser['name'] ?? 'Google User';

    $stmt = db()->prepare(
        'SELECT u.* FROM users u JOIN google_users g ON u.id = g.user_id WHERE g.google_id = ?'
    );
    $stmt->execute([$googleId]);
    $user = $stmt->fetch();

    if ($user) {
        loginUser($user);
        return ['success' => true, 'message' => 'Login successful!', 'is_new' => false];
    }

    $stmt = db()->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $existingUser = $stmt->fetch();

    if ($existingUser) {
        $stmt = db()->prepare('INSERT INTO google_users (user_id, google_id, email) VALUES (?, ?, ?)');
        $stmt->execute([$existingUser['id'], $googleId, $email]);
        loginUser($existingUser);
        return ['success' => true, 'message' => 'Google account linked successfully!', 'is_new' => false];
    }

    $randomPassword = password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT);
    $stmt = db()->prepare(
        'INSERT INTO users (full_name, email, phone, password) VALUES (?, ?, ?, ?)'
    );
    $stmt->execute([$name, $email, '0000000000', $randomPassword]);
    $userId = (int)db()->lastInsertId();

    $stmt = db()->prepare('INSERT INTO google_users (user_id, google_id, email) VALUES (?, ?, ?)');
    $stmt->execute([$userId, $googleId, $email]);

    $stmt = db()->prepare('SELECT * FROM users WHERE id = ?');
    $stmt->execute([$userId]);
    $newUser = $stmt->fetch();
    loginUser($newUser);

    return ['success' => true, 'message' => 'Account created successfully!', 'is_new' => true];
}
