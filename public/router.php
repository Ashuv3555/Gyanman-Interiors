<?php

/**
 * Router script for PHP's built-in development server.
 *
 * Usage:
 *   php -S localhost:8000 -t public public/router.php
 *
 * Serves existing static files (CSS/JS/images) directly from /public and
 * routes every other request through Laravel's front controller.
 *
 * NOTE: This is for LOCAL development only. On Hostinger (Apache/LiteSpeed),
 * .htaccess handles routing — this file is never used in production.
 */

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$file = __DIR__ . $path;

// Serve real static files directly (let the built-in server handle them).
if ($path !== '/' && file_exists($file) && !is_dir($file)) {
    return false;
}

// Everything else goes through Laravel.
require __DIR__ . '/index.php';
