<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/google_oauth.php';
require_once __DIR__ . '/../includes/auth.php';

if (!isset($_GET['code'])) {
    redirect(APP_URL . '/login.php?error=google_auth_failed');
}

$code = $_GET['code'];

$ch = curl_init(GOOGLE_TOKEN_URL);
curl_setopt_array($ch, [
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => http_build_query([
        'code'          => $code,
        'client_id'     => GOOGLE_CLIENT_ID,
        'client_secret' => GOOGLE_CLIENT_SECRET,
        'redirect_uri'  => GOOGLE_REDIRECT_URI,
        'grant_type'    => 'authorization_code',
    ]),
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER     => ['Content-Type: application/x-www-form-urlencoded'],
]);
$tokenResponse = curl_exec($ch);
curl_close($ch);

$tokenData = json_decode($tokenResponse, true);

if (!isset($tokenData['access_token'])) {
    redirect(APP_URL . '/login.php?error=google_token_failed');
}

$ch = curl_init(GOOGLE_USERINFO_URL);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER     => ['Authorization: Bearer ' . $tokenData['access_token']],
]);
$userResponse = curl_exec($ch);
curl_close($ch);

$googleUser = json_decode($userResponse, true);

if (!isset($googleUser['id']) || !isset($googleUser['email'])) {
    redirect(APP_URL . '/login.php?error=google_user_failed');
}

$result = handleGoogleLogin($googleUser);
redirect(APP_URL . '/user/dashboard.php');
