<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/data/media.php';

$pageTitle       = 'Portfolio — ' . SITE_NAME . ' Photography & Event Archive';
$pageDescription = 'Browse curated high-resolution photography by Event Kraft Media: weddings, graduations, studio editorial portraits, live events, and lifestyle sessions.';
$currentPage     = 'portfolio';
$headerTheme     = 'light';

$initialCat = isset($_GET['cat']) && array_key_exists($_GET['cat'], $EKM_CATEGORIES)
    ? (string)$_GET['cat']
    : 'all';

// Compute category counts
$catCounts = ['all' => count($EKM_GALLERY)];
foreach ($EKM_GALLERY as $item) {
    $c = $item['cat'];
    $catCounts[$c] = ($catCounts[$c] ?? 0) + 1;
}

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero page-hero-light">
  <div class="container">
    <span class="eyebrow reveal-up">VISUAL ARCHIVE // <?= count($EKM_GALLERY) ?> CURATED WORKS</span>
    <h1 class="page-hero-title reveal-up" data-delay="60">Every Frame Tells Its <em>Own Story.</em></h1>
    <p class="page-hero-lead reveal-up" data-delay="120">
      Optimized in crisp WebP format for instant viewing. Click any photograph to inspect full-resolution detail in our cinema lightbox.
    </p>

    <!-- Category Filter Bar -->
    <div class="filter-bar reveal-up" data-delay="180" role="tablist" aria-label="Filter portfolio by category" data-initial-cat="<?= e($initialCat) ?>">
      <?php foreach ($EKM_CATEGORIES as $slug => $label): ?>
      <button
        type="button"
        class="filter-btn <?= $slug === $initialCat ? 'is-active' : '' ?>"
        data-filter="<?= e($slug) ?>"
        role="tab"
        aria-selected="<?= $slug === $initialCat ? 'true' : 'false' ?>"
        data-cursor="link"
      >
        <span><?= e($label) ?></span>
        <span class="filter-count mono-tag"><?= (int)($catCounts[$slug] ?? 0) ?></span>
      </button>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-light portfolio-section">
  <div class="container">
    <div class="mobile-swipe-bar" data-swipe-for="portfolioGrid">
      <span class="swipe-hint mono-tag">SWIPE LEFT / RIGHT · TAP TO ZOOM</span>
      <div class="swipe-controls">
        <span class="swipe-counter mono-tag" data-swipe-counter id="portfolioSwipeCounter">01 / <?= str_pad((string)count($EKM_GALLERY), 2, '0', STR_PAD_LEFT) ?></span>
        <button type="button" class="swipe-arrow" data-swipe-prev aria-label="Previous frame">‹</button>
        <button type="button" class="swipe-arrow" data-swipe-next aria-label="Next frame">›</button>
      </div>
    </div>

    <div class="portfolio-grid mobile-h-track mobile-h-single" id="portfolioGrid">
      <?php foreach ($EKM_GALLERY as $idx => $photo):
        $isLandscape = $photo['w'] > $photo['h'];
      ?>
      <article
        class="portfolio-item <?= $isLandscape ? 'item-landscape' : 'item-portrait' ?> js-lightbox-trigger"
        data-cat="<?= e($photo['cat']) ?>"
        data-full="<?= e(asset('assets/images/gallery/' . $photo['file'])) ?>"
        data-title="<?= e($photo['title']) ?>"
        data-cat-label="<?= e($EKM_CATEGORIES[$photo['cat']] ?? ucfirst($photo['cat'])) ?>"
        data-loc="<?= e($photo['loc']) ?>"
        data-cursor="view"
        tabindex="0"
        role="button"
        aria-label="Open <?= e($photo['title']) ?>"
      >
        <div class="portfolio-thumb">
          <img
            src="<?= e(asset('assets/images/thumbs/' . $photo['file'])) ?>"
            alt="<?= e($photo['title'] . ' — ' . SITE_NAME) ?>"
            width="<?= (int)$photo['w'] ?>"
            height="<?= (int)$photo['h'] ?>"
            style="object-position: <?= e($photo['focal']) ?>;"
            loading="<?= $idx < 6 ? 'eager' : 'lazy' ?>"
            decoding="async"
          >
        </div>
        <div class="portfolio-meta">
          <div>
            <h3><?= e($photo['title']) ?></h3>
            <span class="mono-tag"><?= e($photo['loc']) ?></span>
          </div>
          <span class="portfolio-cat-chip mono-tag"><?= e($EKM_CATEGORIES[$photo['cat']] ?? $photo['cat']) ?></span>
        </div>
      </article>
      <?php endforeach; ?>
    </div>

    <div class="portfolio-actions-bar" id="portfolioLoadWrap">
      <button type="button" class="btn btn-outline-dark btn-lg" id="portfolioLoadMore" data-cursor="link" hidden>
        <span>Load More Frames</span>
        <span class="mono-tag" id="portfolioRemaining"></span>
      </button>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
