<?php
declare(strict_types=1);

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function base_path(): string
{
    $script = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
    $directory = rtrim(str_replace('\\', '/', dirname($script)), '/.');
    return $directory === '' ? '' : $directory;
}

function url(string $path = ''): string
{
    $path = ltrim($path, '/');
    return base_path() . ($path === '' ? '/' : '/' . $path);
}

function asset(string $path): string
{
    return url($path);
}

function image_asset(?string $path, string $fallback = 'assets/images/photos/jars-lineup.jpg'): string
{
    $candidate = ltrim((string) $path, '/');
    if ($candidate === '' || str_contains($candidate, '..') || !preg_match('/^assets\/images\/[A-Za-z0-9_\/.\-]+\.(?:jpg|jpeg|png|webp)$/i', $candidate)) {
        $candidate = $fallback;
    }
    $root = dirname(__DIR__);
    $resolved = realpath($root . '/' . $candidate);
    $assetsRoot = realpath($root . '/assets/images');
    if ($resolved === false || $assetsRoot === false || !str_starts_with($resolved, $assetsRoot . DIRECTORY_SEPARATOR)) {
        $candidate = $fallback;
    }
    return asset($candidate);
}

function safe_external_url(?string $value): string
{
    $url = trim((string) $value);
    return filter_var($url, FILTER_VALIDATE_URL) && in_array(strtolower((string) parse_url($url, PHP_URL_SCHEME)), ['https', 'http'], true)
        ? $url
        : '#';
}

function tel_href(string $phone): string
{
    return 'tel:' . normalize_phone($phone);
}

function redirect(string $path, int $status = 302): never
{
    header('Location: ' . url($path), true, $status);
    exit;
}

function current_path(): string
{
    $requestPath = parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?: '/';
    $base = base_path();
    if ($base !== '' && str_starts_with($requestPath, $base)) {
        $requestPath = substr($requestPath, strlen($base));
    }
    $path = '/' . trim($requestPath, '/');
    return $path === '//' ? '/' : $path;
}

function csrf_token(): string
{
    if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function verify_csrf(?string $token): bool
{
    return is_string($token) && isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['_flash'][$key] = $message;
        return null;
    }
    $value = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);
    return is_string($value) ? $value : null;
}

function money(int|string $kobo): string
{
    return '₦' . number_format(((int) $kobo) / 100, 2);
}

function request_is_post(): bool
{
    return strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET')) === 'POST';
}

function json_setting(?string $value, array $fallback = []): array
{
    if ($value === null || $value === '') {
        return $fallback;
    }
    $decoded = json_decode($value, true);
    return is_array($decoded) ? $decoded : $fallback;
}

function normalize_phone(string $phone): string
{
    return preg_replace('/[^0-9+]/', '', $phone) ?? '';
}