<?php
declare(strict_types=1);

/**
 * Event Kraft Media — Core Site Configuration & Helpers
 * Shared-hosting ready (Truehost cPanel public_html / PHP 8+)
 */

define('SITE_NAME', 'Event Kraft Media');
define('SITE_TAGLINE', 'Capturing Moments. Creating Memories.');
define('SITE_MOTTO', 'You Celebrate, We Capture.');
define('SITE_PHONE_LOCAL', '0742 508 863');
define('SITE_PHONE_RAW', '0742508863');
define('SITE_PHONE_E164', '+254742508863');
define('SITE_WHATSAPP_NUM', '254742508863');
define('SITE_EMAIL', 'bookings@eventkraftmedia.com');
define('SITE_LOCATION', 'Kenya — Nationwide Event Coverage');
define('SITE_HOURS', 'Mon – Sun: 7:00 AM – 9:00 PM (Events 24/7 by Booking)');

/**
 * Dynamically build base URL so the site works seamlessly on localhost,
 * staging subdomains, or the final production domain on Truehost cPanel.
 */
function site_base_url(): string {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['SERVER_PORT'] ?? null) == 443)
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    $scheme = $isHttps ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'eventkraftmedia.com';
    return $scheme . '://' . $host;
}

/**
 * HTML-safe escaping helper.
 */
function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Auto cache-busted asset URL using filemtime().
 */
function asset(string $relativePath): string {
    $cleanPath = '/' . ltrim($relativePath, '/');
    $diskPath = dirname(__DIR__) . $cleanPath;
    if (is_file($diskPath)) {
        return $cleanPath . '?v=' . filemtime($diskPath);
    }
    return $cleanPath;
}

/**
 * Build a WhatsApp booking URL with a pre-filled message.
 */
function whatsapp_url(string $message = 'Hello Event Kraft Media, I would like to inquire about booking photography & videography coverage.'): string {
    return 'https://wa.me/' . SITE_WHATSAPP_NUM . '?text=' . rawurlencode($message);
}

/**
 * Check active route for navigation highlighting.
 */
function is_active_page(string $slug, string $currentPage): bool {
    return $slug === $currentPage;
}

/**
 * Generate structured JSON-LD Schema for LocalBusiness / PhotographyBusiness.
 */
function render_json_ld(string $pageTitle, string $pageDescription, string $canonicalUrl): string {
    $base = site_base_url();
    $schema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => ['PhotographyBusiness', 'VideoProductionService', 'LocalBusiness'],
                '@id' => $base . '/#organization',
                'name' => SITE_NAME,
                'slogan' => SITE_TAGLINE,
                'url' => $base . '/',
                'logo' => $base . '/assets/images/brand/logo-main.webp',
                'image' => $base . '/assets/images/brand/og-cover.jpg',
                'description' => 'Event Kraft Media delivers editorial photography, cinematic 4K videography, aerial drone coverage, and multi-camera live streaming for weddings, ruracios, graduations, portraits, and corporate events across Kenya.',
                'telephone' => SITE_PHONE_E164,
                'currenciesAccepted' => 'KES',
                'paymentAccepted' => 'M-Pesa, Cash, Bank Transfer',
                'areaServed' => [
                    ['@type' => 'Country', 'name' => 'Kenya']
                ],
                'contactPoint' => [
                    '@type' => 'ContactPoint',
                    'telephone' => SITE_PHONE_E164,
                    'contactType' => 'bookings',
                    'availableLanguage' => ['English', 'Swahili']
                ]
            ],
            [
                '@type' => 'WebPage',
                '@id' => $canonicalUrl . '#webpage',
                'url' => $canonicalUrl,
                'name' => $pageTitle,
                'description' => $pageDescription,
                'isPartOf' => ['@id' => $base . '/#organization']
            ]
        ]
    ];

    return json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}
