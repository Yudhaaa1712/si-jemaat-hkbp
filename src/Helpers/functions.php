<?php

declare(strict_types=1);

/**
 * Escape HTML entities untuk mencegah XSS
 */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Generate URL
 */
function url(string $path = ''): string
{
    $baseUrl = rtrim($_ENV['APP_URL'] ?? 'http://localhost:8000', '/');
    return $baseUrl . '/' . ltrim($path, '/');
}

/**
 * Generate asset URL
 */
function asset(string $path): string
{
    return url($path);
}

/**
 * Get old input value
 */
function old(string $key, mixed $default = ''): mixed
{
    return $_SESSION['old_input'][$key] ?? $default;
}

/**
 * Check if current path matches
 */
function isActive(string $path): bool
{
    $currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    return str_starts_with($currentPath, $path);
}

/**
 * Get active class
 */
function activeClass(string $path, string $activeClass = 'bg-blue-600 text-white'): string
{
    return isActive($path) ? $activeClass : 'text-gray-600 hover:bg-gray-100';
}

/**
 * Format date to Indonesian format
 */
function formatDate(?string $date, string $format = 'd M Y'): string
{
    if (!$date) return '-';
    
    $months = [
        'Jan' => 'Jan', 'Feb' => 'Feb', 'Mar' => 'Mar', 'Apr' => 'Apr',
        'May' => 'Mei', 'Jun' => 'Jun', 'Jul' => 'Jul', 'Aug' => 'Agu',
        'Sep' => 'Sep', 'Oct' => 'Okt', 'Nov' => 'Nov', 'Dec' => 'Des'
    ];
    
    $formatted = date($format, strtotime($date));
    return strtr($formatted, $months);
}

/**
 * Format datetime
 */
function formatDateTime(?string $datetime): string
{
    if (!$datetime) return '-';
    return date('d/m/Y H:i', strtotime($datetime));
}

/**
 * Format number
 */
function formatNumber(int|float $number): string
{
    return number_format($number, 0, ',', '.');
}

/**
 * Get flash message
 */
function flash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

/**
 * Get CSRF token input
 */
function csrf(): string
{
    $token = $_SESSION['csrf_token'] ?? bin2hex(random_bytes(32));
    $_SESSION['csrf_token'] = $token;
    return '<input type="hidden" name="_token" value="' . e($token) . '">';
}

/**
 * Generate method field for PUT/DELETE
 */
function method(string $method): string
{
    return '<input type="hidden" name="_method" value="' . e(strtoupper($method)) . '">';
}

/**
 * Get current user
 */
function auth(): ?array
{
    return $_SESSION['user'] ?? null;
}

/**
 * Check if user is authenticated
 */
function isAuth(): bool
{
    return isset($_SESSION['user']);
}

/**
 * Calculate age from birthdate
 */
function calculateAge(?string $birthdate): int
{
    if (!$birthdate) return 0;
    return (int) date_diff(date_create($birthdate), date_create('today'))->y;
}

/**
 * Get status badge class
 */
function statusBadge(string $status): string
{
    return match (strtolower($status)) {
        'aktif', 'active', 'selesai', 'completed' => 'bg-green-100 text-green-800',
        'tidak aktif', 'inactive', 'pending' => 'bg-yellow-100 text-yellow-800',
        'meninggal', 'deceased', 'batal', 'cancelled' => 'bg-red-100 text-red-800',
        'akan datang', 'upcoming' => 'bg-blue-100 text-blue-800',
        default => 'bg-gray-100 text-gray-800',
    };
}

/**
 * Truncate text
 */
function truncate(string $text, int $length = 100): string
{
    if (mb_strlen($text) <= $length) return $text;
    return mb_substr($text, 0, $length) . '...';
}

/**
 * Get initials from name
 */
function initials(string $name): string
{
    $words = explode(' ', trim($name));
    $initials = '';
    
    foreach (array_slice($words, 0, 2) as $word) {
        $initials .= mb_strtoupper(mb_substr($word, 0, 1));
    }
    
    return $initials;
}

/**
 * Generate avatar color based on name
 */
function avatarColor(string $name): string
{
    $colors = [
        'bg-blue-500', 'bg-green-500', 'bg-yellow-500', 'bg-red-500',
        'bg-purple-500', 'bg-pink-500', 'bg-indigo-500', 'bg-teal-500'
    ];

    $hash = crc32($name);
    return $colors[abs($hash) % count($colors)];
}

/**
 * PHP date function wrapper
 */
function formatDateIndo(?string $date, string $format = 'd M Y'): string
{
    if (!$date) return '-';

    $months = [
        'Jan' => 'Jan', 'Feb' => 'Feb', 'Mar' => 'Mar', 'Apr' => 'Apr',
        'May' => 'Mei', 'Jun' => 'Jun', 'Jul' => 'Jul', 'Aug' => 'Agu',
        'Sep' => 'Sep', 'Oct' => 'Okt', 'Nov' => 'Nov', 'Dec' => 'Des'
    ];

    $formatted = date($format, strtotime($date));
    return strtr($formatted, $months);
}
