<?php
declare(strict_types=1);

/**
 * Event Kraft Media — Core Site Configuration & AEO/SEO/GEO Schema Helpers
 * Based in Sultan Hamud, Makueni County, Kenya — Serving All of Kenya
 */

define('SITE_NAME', 'Event Kraft Media');
define('SITE_TAGLINE', 'Capturing Moments. Creating Memories.');
define('SITE_MOTTO', 'You Celebrate, We Capture.');
define('SITE_PHONE_LOCAL', '0742 508 863');
define('SITE_PHONE_RAW', '0742508863');
define('SITE_PHONE_E164', '+254742508863');
define('SITE_WHATSAPP_NUM', '254742508863');
define('SITE_TIKTOK_URL', 'https://www.tiktok.com/@eventkraftmedia');
define('SITE_TIKTOK_HANDLE', '@eventkraftmedia');
define('SITE_EMAIL', 'bookings@eventkraftmedia.com');
define('SITE_LOCATION_SHORT', 'Sultan Hamud, Makueni, Kenya');
define('SITE_LOCATION', 'Sultan Hamud, Makueni — Available Across Kenya');
define('SITE_HOURS', 'Mon – Sun: 7:00 AM – 9:00 PM (Events 24/7 by Booking)');

/**
 * Dynamically build base URL so the site works cleanly on localhost,
 * Vercel preview/production, or Truehost cPanel custom domain.
 */
function site_base_url(): string {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['SERVER_PORT'] ?? null) == 443)
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    $scheme = $isHttps ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'event-kraft-media.vercel.app';
    return $scheme . '://' . $host;
}

/**
 * HTML-safe escaping helper.
 */
function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

define('ASSET_VERSION', '20261217a');

/**
 * Auto cache-busted asset URL using filemtime() on cPanel/local
 * and ASSET_VERSION on Vercel serverless so CSS/JS updates immediately.
 */
function asset(string $relativePath): string {
    $cleanPath = '/' . ltrim($relativePath, '/');
    $diskPath = dirname(__DIR__) . $cleanPath;
    if (is_file($diskPath)) {
        return $cleanPath . '?v=' . filemtime($diskPath);
    }
    return $cleanPath . '?v=' . ASSET_VERSION;
}

/**
 * Build a WhatsApp booking URL with a pre-filled message.
 */
function whatsapp_url(string $message = 'Hello Event Kraft Media, I would like to book photography or videography for my event.'): string {
    return 'https://wa.me/' . SITE_WHATSAPP_NUM . '?text=' . rawurlencode($message);
}

/**
 * Check active route for navigation highlighting.
 */
function is_active_page(string $slug, string $currentPage): bool {
    return $slug === $currentPage;
}

/**
 * Generate rich JSON-LD Schema (LocalBusiness + Services + FAQPage for AEO/SEO/GEO).
 */
function render_json_ld(string $pageTitle, string $pageDescription, string $canonicalUrl, array $faqs = []): string {
    $base = site_base_url();

    $graph = [
        [
            '@type' => ['PhotographyBusiness', 'VideoProductionService', 'LocalBusiness'],
            '@id' => $base . '/#organization',
            'name' => SITE_NAME,
            'alternateName' => 'Event-Kraft-media',
            'slogan' => SITE_TAGLINE,
            'url' => $base . '/',
            'logo' => $base . '/assets/images/brand/logo-main.webp',
            'image' => $base . '/assets/images/brand/og-cover.jpg',
            'description' => 'Event Kraft Media is a photography and videography team based in Sultan Hamud, Makueni, Kenya. We cover weddings, ruracios, graduations, birthdays, studio portraits, church events, and corporate events with photography, 4K video, aerial drone, and live streaming across Kenya.',
            'telephone' => SITE_PHONE_E164,
            'currenciesAccepted' => 'KES',
            'paymentAccepted' => 'M-Pesa, Cash, Bank Transfer',
            'sameAs' => [
                SITE_TIKTOK_URL,
                'https://wa.me/' . SITE_WHATSAPP_NUM,
            ],
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => 'Sultan Hamud',
                'addressRegion' => 'Makueni County',
                'addressCountry' => 'KE',
            ],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => -2.0167,
                'longitude' => 37.3667,
            ],
            'areaServed' => [
                ['@type' => 'City', 'name' => 'Sultan Hamud'],
                ['@type' => 'AdministrativeArea', 'name' => 'Makueni County'],
                ['@type' => 'City', 'name' => 'Wote'],
                ['@type' => 'City', 'name' => 'Emali'],
                ['@type' => 'AdministrativeArea', 'name' => 'Machakos County'],
                ['@type' => 'AdministrativeArea', 'name' => 'Kajiado County'],
                ['@type' => 'City', 'name' => 'Nairobi'],
                ['@type' => 'Country', 'name' => 'Kenya'],
            ],
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name' => 'Photography & Videography Services',
                'itemListElement' => [
                    ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Event & Wedding Photography']],
                    ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => '4K Event Videography']],
                    ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Aerial Drone Photography & Video']],
                    ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Multi-Camera Event Live Streaming']],
                    ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Studio & Outdoor Portraits']],
                ],
            ],
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'telephone' => SITE_PHONE_E164,
                'contactType' => 'bookings',
                'availableLanguage' => ['English', 'Swahili'],
            ],
        ],
        [
            '@type' => 'WebSite',
            '@id' => $base . '/#website',
            'url' => $base . '/',
            'name' => SITE_NAME,
            'publisher' => ['@id' => $base . '/#organization'],
        ],
        [
            '@type' => 'WebPage',
            '@id' => $canonicalUrl . '#webpage',
            'url' => $canonicalUrl,
            'name' => $pageTitle,
            'description' => $pageDescription,
            'isPartOf' => ['@id' => $base . '/#website'],
            'about' => ['@id' => $base . '/#organization'],
        ],
    ];

    if (!empty($faqs)) {
        $faqEntities = [];
        foreach ($faqs as $f) {
            if (!empty($f['q']) && !empty($f['a'])) {
                $faqEntities[] = [
                    '@type' => 'Question',
                    'name' => $f['q'],
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => $f['a'],
                    ],
                ];
            }
        }
        if (!empty($faqEntities)) {
            $graph[] = [
                '@type' => 'FAQPage',
                '@id' => $canonicalUrl . '#faq',
                'mainEntity' => $faqEntities,
            ];
        }
    }

    return json_encode([
        '@context' => 'https://schema.org',
        '@graph' => $graph,
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}
