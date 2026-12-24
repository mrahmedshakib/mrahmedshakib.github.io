<?php

declare(strict_types=1);

/**
 * Router for PHP built-in development server:
 *   php -S 127.0.0.1:8000 router.php
 */
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$file = __DIR__ . $uri;

if ($uri !== '/' && is_file($file)) {
    return false;
}

$trimmed = trim($uri, '/');

if ($trimmed === '') {
    require __DIR__ . '/index.php';
    return true;
}

if ($trimmed === 'work' || $trimmed === 'work.php') {
    require __DIR__ . '/work.php';
    return true;
}

if (preg_match('#^work/([a-z0-9\-]+)$#i', $trimmed, $m)) {
    $projectSlug = $m[1];
    require __DIR__ . '/project.php';
    return true;
}

if ($trimmed === 'about' || $trimmed === 'about.php') {
    require __DIR__ . '/about.php';
    return true;
}

if ($trimmed === 'contact' || $trimmed === 'contact.php') {
    require __DIR__ . '/contact.php';
    return true;
}

if ($trimmed === 'project.php') {
    require __DIR__ . '/project.php';
    return true;
}

require __DIR__ . '/404.php';
return true;
