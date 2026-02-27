<?php

declare(strict_types=1);

session_start();
session_unset();
session_destroy();

$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
$basePath = $basePath === '.' ? '' : $basePath;

header('Location: ' . ($basePath === '' ? '/' : $basePath . '/'));
exit;
