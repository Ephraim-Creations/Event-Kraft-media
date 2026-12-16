<?php
declare(strict_types=1);

/**
 * Vercel Serverless Entrypoint — delegates clean routes to root PHP pages
 * while keeping the root directory 100% ready for Truehost cPanel public_html.
 */
$rootDir = dirname(__DIR__);

$route = isset($_GET['__route']) ? trim((string)$_GET['__route'], '/') : null;
if ($route === null || $route === '') {
    $uriPath = urldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
    $route   = trim($uriPath, '/');
    if (str_ends_with($route, '.php')) {
        $route = substr($route, 0, -4);
    }
    if ($route === 'api/index') {
        $route = 'index';
    }
}

$allowedRoutes = [
    ''          => 'index.php',
    'index'     => 'index.php',
    'portfolio' => 'portfolio.php',
    'services'  => 'services.php',
    'about'     => 'about.php',
    'contact'   => 'contact.php',
];

if (isset($allowedRoutes[$route])) {
    header('Cache-Control: public, max-age=60, s-maxage=3600, stale-while-revalidate=86400');
    header('CDN-Cache-Control: public, s-maxage=3600, stale-while-revalidate=86400');
    require $rootDir . '/' . $allowedRoutes[$route];
    return;
}

http_response_code(404);
require $rootDir . '/404.php';
