<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';

http_response_code(404);
$pageTitle       = 'Frame Not Found (404) — ' . SITE_NAME;
$pageDescription = 'The page you are looking for could not be found.';
$currentPage     = '404';
$headerTheme     = 'dark';

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero page-hero-dark not-found-hero">
  <div class="hero-ambient" aria-hidden="true"></div>
  <div class="container not-found-inner">
    <span class="rec-badge"><span class="rec-pulse"></span> ERROR 404 // NO SIGNAL</span>
    <h1 class="page-hero-title title-light">This Frame Is <em>Out of Focus.</em></h1>
    <p class="page-hero-lead desc-light">The page you requested may have moved, or the URL might be mistyped. Head back to our portfolio or book your shoot directly.</p>
    <div class="hero-actions" style="justify-content:center;">
      <a href="/" class="btn btn-crimson btn-lg" data-cursor="link">Return Home</a>
      <a href="/portfolio" class="btn btn-outline-light btn-lg" data-cursor="link">Browse Portfolio</a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
