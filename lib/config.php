<?php

declare(strict_types=1);

return [
    'app_name' => 'ShubhSugandh',
    'base_url' => getenv('APP_BASE_URL') ?: 'http://localhost:8000',
    'otp_expiry_minutes' => 10,
    'otp_cooldown_seconds' => 60,
    'from_email' => getenv('FROM_EMAIL') ?: 'no-reply@example.com',
    'from_name' => getenv('FROM_NAME') ?: 'ShubhSugandh',
    'mail_log' => __DIR__ . '/../data/mail.log',
];
