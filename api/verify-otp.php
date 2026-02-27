<?php

declare(strict_types=1);

require __DIR__ . '/../lib/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['ok' => false, 'message' => 'Method not allowed'], 405);
}

$input = json_decode(file_get_contents('php://input') ?: '{}', true);
$email = cleanEmail($input['email'] ?? '');
$otp = trim((string) ($input['otp'] ?? ''));


if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match('/^\d{6}$/', $otp)) {
    jsonResponse(['ok' => false, 'message' => 'Invalid email or OTP format.'], 422);
}

$now = time();
$stmt = $pdo->prepare('SELECT id, otp_hash, expires_at, used_at FROM otp_codes WHERE email = :email ORDER BY id DESC LIMIT 1');
$stmt->execute([':email' => $email]);
$record = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$record) {
    jsonResponse(['ok' => false, 'message' => 'No OTP found. Request a new one.'], 404);
}

if ($record['used_at'] !== null) {
    jsonResponse(['ok' => false, 'message' => 'OTP already used. Request a new one.'], 409);
}

if ((int) $record['expires_at'] < $now) {
    jsonResponse(['ok' => false, 'message' => 'OTP expired. Request a new one.'], 410);
}

if (!password_verify($otp, $record['otp_hash'])) {
    jsonResponse(['ok' => false, 'message' => 'Incorrect OTP.'], 401);
}

$pdo->prepare('UPDATE otp_codes SET used_at = :used_at WHERE id = :id')->execute([
    ':used_at' => $now,
    ':id' => $record['id'],
]);

$_SESSION['user_email'] = $email;

jsonResponse(['ok' => true, 'message' => 'Login successful.', 'email' => $email]);
