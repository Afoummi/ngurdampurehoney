<?php
declare(strict_types=1);

$helpers = __DIR__ . '/helpers.php';
require_once $helpers;

$configFile = dirname(__DIR__) . '/config/config.local.php';
$config = is_file($configFile) ? require $configFile : null;

$isSecure = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== '' && $_SERVER['HTTPS'] !== 'off';
session_name('ngurdam_session');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => base_path() ?: '/',
    'secure' => $isSecure,
    'httponly' => true,
    'samesite' => 'Lax',
]);
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/Database.php';

if (is_array($config)) {
    date_default_timezone_set((string) ($config['app']['timezone'] ?? 'Africa/Lagos'));
}