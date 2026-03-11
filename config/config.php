<?php
// config/config.php

date_default_timezone_set('Asia/Colombo');

define('APP_NAME', 'Campus Track');

define('BASE_PATH', dirname(__DIR__));

// Base URL for running from a subdirectory (e.g., /attendance) or web root.
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$baseUrl = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
if ($baseUrl === '.' || $baseUrl === '/') {
    $baseUrl = '';
}
define('BASE_URL', $baseUrl);

function url(string $path = ''): string
{
    $prefix = BASE_URL;
    if ($path === '' || $path === '/') {
        return $prefix === '' ? '/' : $prefix . '/';
    }

    if ($path[0] !== '/') {
        $path = '/' . $path;
    }

    return $prefix . $path;
}

function asset(string $path): string
{
    $relative = 'assets/' . ltrim($path, '/');
    $filePath = BASE_PATH . '/public/' . $relative;
    $url = url($relative);

    if (is_file($filePath)) {
        $version = filemtime($filePath);
        $separator = str_contains($url, '?') ? '&' : '?';
        return $url . $separator . 'v=' . $version;
    }

    return $url;
}
