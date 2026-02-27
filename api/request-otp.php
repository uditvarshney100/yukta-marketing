<?php

declare(strict_types=1);

require __DIR__ . '/../lib/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['ok' => false, 'message' => 'Method not allowed'], 405);
}

$input = json_decode(file_get_contents('php://input') ?: '{}', true);
$email = cleanEmail($input['email'] ?? '');

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonResponse(['ok' => false, 'message' => 'Enter a valid email address.'], 422);
}

$now = time();
$cooldown = (int) $config['otp_cooldown_seconds'];
$expiry = (int) $config['otp_expiry_minutes'] * 60;

$stmt = $pdo->prepare('SELECT created_at FROM otp_codes WHERE email = :email ORDER BY id DESC LIMIT 1');
$stmt->execute([':email' => $email]);
$last = $stmt->fetchColumn();

if ($last && ($now - (int) $last) < $cooldown) {
    $wait = $cooldown - ($now - (int) $last);
    jsonResponse(['ok' => false, 'message' => "Please wait {$wait}s before requesting a new OTP."], 429);
}

$otp = (string) random_int(100000, 999999);
$otpHash = password_hash($otp, PASSWORD_DEFAULT);

$insert = $pdo->prepare('INSERT INTO otp_codes (email, otp_hash, expires_at, created_at) VALUES (:email, :otp_hash, :expires_at, :created_at)');
$insert->execute([
    ':email' => $email,
    ':otp_hash' => $otpHash,
    ':expires_at' => $now + $expiry,
    ':created_at' => $now,
]);

$pdo->prepare('INSERT OR IGNORE INTO users (email) VALUES (:email)')->execute([':email' => $email]);
sendOtpEmail($email, $otp, $config);

jsonResponse(['ok' => true, 'message' => 'OTP sent to your email.']);
