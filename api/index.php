<?php
declare(strict_types=1);

/**
 * Vercel Serverless Entrypoint — delegates clean routes to root PHP pages
 * while keeping the root directory 100% ready for Truehost cPanel public_html.
 */
$rootDir = dirname(__DIR__);
$uriPath = urldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
$clean   = trim($uriPath, '/');

// Strip optional .php extension
if (str_ends_with($clean, '.php')) {
    $clean = substr($clean, 0, -4);
}

$allowedRoutes = [
    ''          => 'index.php',
    'index'     => 'index.php',
    'portfolio' => 'portfolio.php',
    'services'  => 'services.php',
    'about'     => 'about.php',
    'contact'   => 'contact.php',
];

if (isset($allowedRoutes[$clean])) {
    require $rootDir . '/' . $allowedRoutes[$clean];
    return;
}

http_response_code(404);
require $rootDir . '/404.php';
