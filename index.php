<?php
// index.php (project root)

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
if (strpos($requestPath, '/assets/') === 0) {
    $relativePath = substr($requestPath, strlen('/assets/'));
    $assetPath = __DIR__ . '/public/assets/' . str_replace(['..', '\\'], ['', '/'], $relativePath);
    if (is_file($assetPath)) {
        $mime = function_exists('mime_content_type') ? mime_content_type($assetPath) : 'application/octet-stream';
        header('Content-Type: ' . $mime);
        header('Content-Length: ' . filesize($assetPath));
        readfile($assetPath);
        exit;
    }
}

require_once __DIR__ . '/public/index.php';
