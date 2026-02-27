<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$config = require __DIR__ . '/config.php';

$dbFile = __DIR__ . '/../data/app.db';
if (!is_dir(dirname($dbFile))) {
    mkdir(dirname($dbFile), 0775, true);
}

$pdo = new PDO('sqlite:' . $dbFile);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('PRAGMA journal_mode = WAL;');

$pdo->exec(
    'CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        email TEXT UNIQUE NOT NULL,
        created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
    )'
);

$pdo->exec(
    'CREATE TABLE IF NOT EXISTS otp_codes (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        email TEXT NOT NULL,
        otp_hash TEXT NOT NULL,
        expires_at INTEGER NOT NULL,
        created_at INTEGER NOT NULL,
        used_at INTEGER DEFAULT NULL
    )'
);

function jsonResponse(array $payload, int $statusCode = 200): void
{
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode($payload, JSON_UNESCAPED_SLASHES);
    exit;
}

function cleanEmail(string $email): string
{
    return strtolower(trim($email));
}

function sendOtpEmail(string $email, string $otp, array $config): bool
{
    $subject = 'Your OTP for ' . $config['app_name'];
    $message = "Namaste!\n\nYour one-time login code is: {$otp}\nThis code expires in {$config['otp_expiry_minutes']} minutes.\n\nIf you did not request this, please ignore this email.";

    $headers = [
        'From: ' . $config['from_name'] . ' <' . $config['from_email'] . '>',
        'Reply-To: ' . $config['from_email'],
        'X-Mailer: PHP/' . phpversion(),
    ];

    $ok = @mail($email, $subject, $message, implode("\r\n", $headers));

    if (!$ok) {
        $logLine = sprintf("[%s] To:%s OTP:%s\n", date('c'), $email, $otp);
        file_put_contents($config['mail_log'], $logLine, FILE_APPEND);
    }

    return true;
}
