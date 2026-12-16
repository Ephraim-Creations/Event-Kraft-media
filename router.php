<?php
/**
 * Local development router for PHP built-in server:
 *   php -S 127.0.0.1:8085 router.php
 * Mirrors Truehost cPanel .htaccess clean-URL routing and disables keep-alive
 * on static assets so single-threaded Windows php -S serves images instantaneously.
 */
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$fullPath = __DIR__ . $uri;

// Block direct access to internal directories
if (preg_match('#^/(includes|data)/#', $uri)) {
    http_response_code(403);
    header('Connection: close');
    echo '403 Forbidden';
    return true;
}

// Serve static files cleanly with explicit MIME types and Connection: close
if ($uri !== '/' && is_file($fullPath) && pathinfo($fullPath, PATHINFO_EXTENSION) !== 'php') {
    $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
    $mimeMap = [
        'webp' => 'image/webp',
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png'  => 'image/png',
        'svg'  => 'image/svg+xml',
        'css'  => 'text/css; charset=utf-8',
        'js'   => 'application/javascript; charset=utf-8',
        'txt'  => 'text/plain; charset=utf-8',
        'xml'  => 'application/xml; charset=utf-8',
        'ico'  => 'image/x-icon',
    ];
    header('Content-Type: ' . ($mimeMap[$ext] ?? 'application/octet-stream'));
    header('Content-Length: ' . filesize($fullPath));
    header('Cache-Control: public, max-age=3600');
    header('Connection: close');
    readfile($fullPath);
    return true;
}

header('Connection: close');

// Home
if ($uri === '/' || $uri === '/index.php') {
    require __DIR__ . '/index.php';
    return true;
}

// Clean extensionless PHP routes
$clean = trim($uri, '/');
$phpTarget = __DIR__ . '/' . $clean . '.php';
if (is_file($phpTarget)) {
    require $phpTarget;
    return true;
}

// Fallback 404
http_response_code(404);
require __DIR__ . '/404.php';
return true;
