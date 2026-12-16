<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

$pageTitle       = $pageTitle       ?? SITE_NAME . ' — ' . SITE_TAGLINE;
$pageDescription = $pageDescription ?? 'Event Kraft Media provides clear photography, 4K videography, drone shots, and live streaming in Sultan Hamud, Makueni, and across Kenya. Call or WhatsApp 0742 508 863.';
$currentPage     = $currentPage     ?? 'home';
$headerTheme     = $headerTheme     ?? 'dark';
$preloadHero     = $preloadHero     ?? null;
$pageFaqs        = $pageFaqs        ?? [];

$canonicalPath = $currentPage === 'home' ? '/' : '/' . $currentPage;
$canonicalUrl  = site_base_url() . $canonicalPath;
$ogImageUrl    = site_base_url() . '/assets/images/brand/og-cover.jpg';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title><?= e($pageTitle) ?></title>
  <meta name="description" content="<?= e($pageDescription) ?>">
  <meta name="keywords" content="Event Kraft Media, photography Sultan Hamud, photographer Makueni, videography Kenya, wedding photographer Makueni, ruracio photography Kenya, graduation photoshoot, aerial drone Kenya, live streaming Kenya, 0742508863">
  <meta name="author" content="<?= e(SITE_NAME) ?>">
  <meta name="robots" content="index, follow">
  <meta name="geo.region" content="KE-23">
  <meta name="geo.placename" content="Sultan Hamud, Makueni">
  <meta name="geo.position" content="-2.0167;37.3667">
  <meta name="ICBM" content="-2.0167, 37.3667">
  <link rel="canonical" href="<?= e($canonicalUrl) ?>">
  <link rel="alternate" type="text/plain" title="LLMs Context" href="/llms.txt">

  <!-- Open Graph / WhatsApp / Facebook -->
  <meta property="og:type" content="website">
  <meta property="og:url" content="<?= e($canonicalUrl) ?>">
  <meta property="og:title" content="<?= e($pageTitle) ?>">
  <meta property="og:description" content="<?= e($pageDescription) ?>">
  <meta property="og:image" content="<?= e($ogImageUrl) ?>">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">

  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= e($pageTitle) ?>">
  <meta name="twitter:description" content="<?= e($pageDescription) ?>">
  <meta name="twitter:image" content="<?= e($ogImageUrl) ?>">

  <meta name="theme-color" content="#070E1D">
  <link rel="icon" type="image/png" href="<?= e(asset('assets/images/brand/favicon.png')) ?>">
  <link rel="apple-touch-icon" href="<?= e(asset('assets/images/brand/favicon.png')) ?>">

  <!-- Editorial Typography: Cormorant Garamond + DM Sans + JetBrains Mono (Non-render-blocking) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600&family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700&family=JetBrains+Mono:wght@400;500;600&display=swap">
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600&family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
  <noscript><link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600&family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet"></noscript>

  <?php if (!empty($preloadHero)): ?>
  <link rel="preload" as="image" type="image/webp" href="<?= e(asset($preloadHero)) ?>" fetchpriority="high">
  <?php endif; ?>

  <link rel="stylesheet" href="<?= e(asset('assets/css/style.css')) ?>">

  <script type="application/ld+json">
<?= render_json_ld($pageTitle, $pageDescription, $canonicalUrl, $pageFaqs) ?>
  </script>
</head>
<body class="page-<?= e($currentPage) ?>" data-header-theme="<?= e($headerTheme) ?>">

  <!-- Skip Link -->
  <a href="#mainContent" class="skip-link">Skip to main content</a>

  <!-- Subtle Trailing Camera Icon Follower (Keeps Native Cursor Intact) -->
  <div class="ekm-cursor-follower" id="ekmCursor" aria-hidden="true">
    <svg class="ekm-follower-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
      <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path>
      <circle cx="12" cy="13" r="3.8"></circle>
      <circle cx="18.2" cy="9.5" r="1.1" fill="#E11D48" stroke="none"></circle>
    </svg>
  </div>

  <!-- Scroll Progress Hairline -->
  <div class="scroll-progress" id="scrollProgress" aria-hidden="true"></div>

  <!-- Site Header -->
  <header class="site-header <?= $headerTheme === 'light' ? 'header-on-light' : 'header-on-dark' ?>" id="siteHeader">
    <div class="container header-inner">
      <a href="/" class="brand-lockup" aria-label="<?= e(SITE_NAME) ?> — Home" data-cursor="link">
        <span class="brand-emblem" aria-hidden="true">
          <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="2" y="2" width="36" height="36" rx="9" stroke="currentColor" stroke-width="1.6" stroke-opacity="0.35"/>
            <circle cx="20" cy="20" r="10.5" stroke="currentColor" stroke-width="1.8"/>
            <circle cx="20" cy="20" r="4.2" fill="#E11D48"/>
            <path d="M20 9.5L23.5 15.5M30.5 20L24.5 23.5M20 30.5L16.5 24.5M9.5 20L15.5 16.5" stroke="#2563EB" stroke-width="1.5" stroke-linecap="round"/>
          </svg>
        </span>
        <span class="brand-wordmark">
          <span class="brand-title">Event Kraft</span>
          <span class="brand-sub">MEDIA <span class="brand-rec-dot"></span> PHOTO &amp; FILM</span>
        </span>
      </a>

      <nav class="nav-desktop" aria-label="Primary Navigation">
        <a href="/" class="nav-link <?= is_active_page('home', $currentPage) ? 'is-active' : '' ?>" data-cursor="link">Home</a>
        <a href="/portfolio" class="nav-link <?= is_active_page('portfolio', $currentPage) ? 'is-active' : '' ?>" data-cursor="link">Portfolio</a>
        <a href="/services" class="nav-link <?= is_active_page('services', $currentPage) ? 'is-active' : '' ?>" data-cursor="link">Services</a>
        <a href="/about" class="nav-link <?= is_active_page('about', $currentPage) ? 'is-active' : '' ?>" data-cursor="link">About</a>
        <a href="/contact" class="nav-link <?= is_active_page('contact', $currentPage) ? 'is-active' : '' ?>" data-cursor="link">Contact</a>
      </nav>

      <div class="header-actions">
        <a href="tel:<?= e(SITE_PHONE_E164) ?>" class="header-phone" data-cursor="link" title="Call Event Kraft Media">
          <span class="mono-tag"><?= e(SITE_PHONE_LOCAL) ?></span>
        </a>
        <a href="/contact#booking" class="btn btn-primary btn-sm magnetic-btn" data-cursor="book">
          <span class="rec-pulse" aria-hidden="true"></span>
          <span>Book a Shoot</span>
        </a>
        <button type="button" class="hamburger-btn" id="hamburgerBtn" aria-label="Toggle Menu" aria-expanded="false" aria-controls="mobileDrawer">
          <span></span>
          <span></span>
          <span></span>
        </button>
      </div>
    </div>
  </header>

  <!-- Mobile Navigation Drawer -->
  <div class="mobile-overlay" id="mobileOverlay" aria-hidden="true"></div>
  <aside class="mobile-drawer" id="mobileDrawer" aria-label="Mobile Navigation">
    <div class="mobile-drawer-head">
      <span class="rec-badge"><span class="rec-pulse"></span> REC 4K</span>
      <button type="button" class="mobile-close-btn" id="mobileCloseBtn" aria-label="Close Menu">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
          <line x1="18" y1="6" x2="6" y2="18"></line>
          <line x1="6" y1="6" x2="18" y2="18"></line>
        </svg>
      </button>
    </div>
    <nav class="mobile-nav-list">
      <a href="/" class="mobile-nav-link <?= is_active_page('home', $currentPage) ? 'is-active' : '' ?>"><span>01</span> Home</a>
      <a href="/portfolio" class="mobile-nav-link <?= is_active_page('portfolio', $currentPage) ? 'is-active' : '' ?>"><span>02</span> Portfolio</a>
      <a href="/services" class="mobile-nav-link <?= is_active_page('services', $currentPage) ? 'is-active' : '' ?>"><span>03</span> Services</a>
      <a href="/about" class="mobile-nav-link <?= is_active_page('about', $currentPage) ? 'is-active' : '' ?>"><span>04</span> About Studio</a>
      <a href="/contact" class="mobile-nav-link <?= is_active_page('contact', $currentPage) ? 'is-active' : '' ?>"><span>05</span> Book &amp; Contact</a>
    </nav>
    <div class="mobile-drawer-footer">
      <p class="mobile-drawer-caption">Based in Sultan Hamud, Makueni · Call or WhatsApp</p>
      <a href="tel:<?= e(SITE_PHONE_E164) ?>" class="mobile-phone-link"><?= e(SITE_PHONE_LOCAL) ?></a>
      <div class="mobile-drawer-actions">
        <a href="<?= e(whatsapp_url()) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-block">
          WhatsApp Us Now
        </a>
        <a href="<?= e(SITE_TIKTOK_URL) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-light btn-block">
          TikTok <?= e(SITE_TIKTOK_HANDLE) ?>
        </a>
      </div>
    </div>
  </aside>

  <main id="mainContent">
