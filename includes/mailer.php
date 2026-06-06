<?php
/**
 * Email Helper - PHPMailer Integration
 */

require_once __DIR__ . '/../config/mail.php';

function sendEmail(string $to, string $subject, string $body, bool $isHtml = true): bool {
    if (!MAIL_ENABLED) {
        $logFile = APP_ROOT . '/logs/emails.log';
        $logDir = dirname($logFile);
        if (!is_dir($logDir)) mkdir($logDir, 0755, true);
        $log = date('Y-m-d H:i:s') . " | To: $to | Subject: $subject\n$body\n---\n";
        file_put_contents($logFile, $log, FILE_APPEND);
        return true;
    }

    $autoload = APP_ROOT . '/vendor/autoload.php';
    if (!file_exists($autoload)) {
        return false;
    }
    require_once $autoload;

    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = MAIL_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = MAIL_USERNAME;
        $mail->Password   = MAIL_PASSWORD;
        $mail->SMTPSecure = MAIL_ENCRYPTION;
        $mail->Port       = MAIL_PORT;

        $mail->setFrom(MAIL_FROM_EMAIL, MAIL_FROM_NAME);
        $mail->addAddress($to);
        $mail->isHTML($isHtml);
        $mail->Subject = $subject;
        $mail->Body    = $body;

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log('Mail Error: ' . $e->getMessage());
        return false;
    }
}

function sendBookingConfirmationEmail(array $booking, array $user, array $vehicle): bool {
    $subject = 'Booking Confirmation - ' . $booking['booking_number'];
    $body = emailTemplate('Booking Confirmation', "
        <h2>Your booking has been confirmed!</h2>
        <p>Dear <strong>{$user['full_name']}</strong>,</p>
        <p>Thank you for choosing " . APP_NAME . ". Your booking details are below:</p>
        <table style='width:100%;border-collapse:collapse;margin:20px 0;'>
            <tr><td style='padding:8px;border:1px solid #ddd;'><strong>Booking Number</strong></td><td style='padding:8px;border:1px solid #ddd;'>{$booking['booking_number']}</td></tr>
            <tr><td style='padding:8px;border:1px solid #ddd;'><strong>Vehicle</strong></td><td style='padding:8px;border:1px solid #ddd;'>{$vehicle['vehicle_name']}</td></tr>
            <tr><td style='padding:8px;border:1px solid #ddd;'><strong>Pickup Date</strong></td><td style='padding:8px;border:1px solid #ddd;'>" . formatDate($booking['pickup_date']) . "</td></tr>
            <tr><td style='padding:8px;border:1px solid #ddd;'><strong>Return Date</strong></td><td style='padding:8px;border:1px solid #ddd;'>" . formatDate($booking['return_date']) . "</td></tr>
            <tr><td style='padding:8px;border:1px solid #ddd;'><strong>Total Days</strong></td><td style='padding:8px;border:1px solid #ddd;'>{$booking['total_days']}</td></tr>
            <tr><td style='padding:8px;border:1px solid #ddd;'><strong>Total Cost</strong></td><td style='padding:8px;border:1px solid #ddd;'>" . formatCurrency($booking['total_cost']) . "</td></tr>
            <tr><td style='padding:8px;border:1px solid #ddd;'><strong>Status</strong></td><td style='padding:8px;border:1px solid #ddd;'>" . ucfirst($booking['status']) . "</td></tr>
        </table>
        <p>We will notify you once your booking is approved.</p>
    ");
    return sendEmail($user['email'], $subject, $body);
}

function sendBookingStatusEmail(array $booking, array $user, string $status): bool {
    $statusMessages = [
        'approved'  => 'Your booking has been approved! You can pick up your vehicle on the scheduled date.',
        'active'    => 'Your rental is now active. Enjoy your ride!',
        'completed' => 'Your rental has been completed. Thank you for choosing us!',
        'cancelled' => 'Your booking has been cancelled. If you have questions, please contact support.',
    ];
    $message = $statusMessages[$status] ?? 'Your booking status has been updated.';
    $subject = 'Booking ' . ucfirst($status) . ' - ' . $booking['booking_number'];
    $body = emailTemplate('Booking Update', "
        <h2>Booking Status Update</h2>
        <p>Dear <strong>{$user['full_name']}</strong>,</p>
        <p>{$message}</p>
        <p><strong>Booking Number:</strong> {$booking['booking_number']}</p>
        <p><strong>Status:</strong> " . ucfirst($status) . "</p>
    ");
    return sendEmail($user['email'], $subject, $body);
}

function sendPasswordResetEmail(string $email, string $token): bool {
    $resetUrl = APP_URL . '/reset-password.php?token=' . urlencode($token);
    $subject = 'Password Reset Request - ' . APP_NAME;
    $body = emailTemplate('Password Reset', "
        <h2>Reset Your Password</h2>
        <p>You requested a password reset. Click the button below to set a new password:</p>
        <p style='text-align:center;margin:30px 0;'>
            <a href='{$resetUrl}' style='background:#2563eb;color:#fff;padding:12px 30px;text-decoration:none;border-radius:6px;display:inline-block;'>Reset Password</a>
        </p>
        <p>This link expires in 1 hour. If you didn't request this, please ignore this email.</p>
        <p style='color:#666;font-size:12px;'>Or copy this link: {$resetUrl}</p>
    ");
    return sendEmail($email, $subject, $body);
}

function emailTemplate(string $title, string $content): string {
    return "
    <!DOCTYPE html>
    <html>
    <head><meta charset='UTF-8'></head>
    <body style='font-family:Arial,sans-serif;line-height:1.6;color:#333;max-width:600px;margin:0 auto;padding:20px;'>
        <div style='background:linear-gradient(135deg,#1e3a5f,#2563eb);padding:20px;text-align:center;border-radius:8px 8px 0 0;'>
            <h1 style='color:#fff;margin:0;font-size:24px;'>" . APP_NAME . "</h1>
        </div>
        <div style='background:#fff;padding:30px;border:1px solid #e5e7eb;border-top:none;border-radius:0 0 8px 8px;'>
            {$content}
        </div>
        <p style='text-align:center;color:#999;font-size:12px;margin-top:20px;'>&copy; " . date('Y') . " " . APP_NAME . ". All rights reserved.</p>
    </body>
    </html>";
}
