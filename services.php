<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/data/media.php';

$pageTitle       = 'Services & Packages — ' . SITE_NAME;
$pageDescription = 'Explore Event Kraft Media services: editorial photography, cinematic 4K videography, aerial drone cinematography, and multi-camera live streaming across Kenya.';
$currentPage     = 'services';
$headerTheme     = 'dark';

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero page-hero-dark">
  <div class="hero-ambient" aria-hidden="true"></div>
  <div class="container">
    <span class="eyebrow eyebrow-light reveal-up"><span class="rec-pulse"></span> FULL-SPECTRUM PRODUCTION</span>
    <h1 class="page-hero-title title-light reveal-up" data-delay="60">Crafted Coverage for Every <em>Scale of Event.</em></h1>
    <p class="page-hero-lead desc-light reveal-up" data-delay="120">
      From solo portrait lookbooks to full wedding days with cinema cameras, aerial drone pilots, and live broadcast switching.
    </p>
  </div>
</section>

<!-- Detailed 4 Disciplines -->
<section class="section section-light">
  <div class="container">
    <div class="service-detail-stack">
      <?php foreach ($EKM_SERVICES as $idx => $svc): ?>
      <article class="service-detail-card <?= $idx % 2 === 1 ? 'is-reversed' : '' ?> reveal-up" id="<?= e($svc['slug']) ?>">
        <div class="service-detail-media" data-cursor="view">
          <img
            src="<?= e(asset('assets/images/gallery/' . $svc['image'])) ?>"
            alt="<?= e($svc['title'] . ' — ' . SITE_NAME) ?>"
            loading="lazy"
            decoding="async"
          >
          <span class="service-detail-num mono-tag"><?= e($svc['num']) ?> / 04</span>
        </div>
        <div class="service-detail-body">
          <span class="eyebrow">DISCIPLINE <?= e($svc['num']) ?></span>
          <h2><?= e($svc['title']) ?></h2>
          <p class="service-detail-desc"><?= e($svc['desc']) ?></p>
          <ul class="deliverables-list">
            <?php foreach ($svc['deliverables'] as $deliv): ?>
            <li>
              <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
              <span><?= e($deliv) ?></span>
            </li>
            <?php endforeach; ?>
          </ul>
          <div class="service-detail-cta">
            <a href="<?= e(whatsapp_url('Hello Event Kraft Media, I would like a quote for ' . $svc['title'] . '.')) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-crimson magnetic-btn" data-cursor="book">
              <span>Request <?= e(explode(' ', $svc['title'])[0]) ?> Quote</span>
              <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
            </a>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Coverage Packages -->
<section class="section section-paper" id="packages">
  <div class="container">
    <div class="section-head reveal-up">
      <div>
        <span class="eyebrow">TAILORED PACKAGES</span>
        <h2 class="section-title">Flexible Tiers Built Around <em>Your Schedule.</em></h2>
      </div>
      <div class="section-head-right">
        <p class="section-desc">Every event is unique. Start with one of our three core production tiers and customize hours, crew size, drone, or photobooks.</p>
      </div>
    </div>

    <div class="mobile-swipe-bar" data-swipe-for="packagesTrack">
      <span class="swipe-hint mono-tag">SWIPE PACKAGES</span>
      <div class="swipe-controls">
        <span class="swipe-counter mono-tag" data-swipe-counter>01 / <?= str_pad((string)count($EKM_PACKAGES), 2, '0', STR_PAD_LEFT) ?></span>
        <button type="button" class="swipe-arrow" data-swipe-prev aria-label="Previous package">‹</button>
        <button type="button" class="swipe-arrow" data-swipe-next aria-label="Next package">›</button>
      </div>
    </div>

    <div class="packages-grid mobile-h-track" id="packagesTrack">
      <?php foreach ($EKM_PACKAGES as $idx => $pkg): ?>
      <article class="package-card <?= !empty($pkg['featured']) ? 'is-featured' : '' ?> reveal-up" data-delay="<?= $idx * 90 ?>">
        <div class="package-head">
          <span class="package-badge mono-tag"><?= e($pkg['badge']) ?></span>
          <h3><?= e($pkg['tier']) ?></h3>
          <p class="package-tagline"><?= e($pkg['tagline']) ?></p>
        </div>
        <ul class="package-features">
          <?php foreach ($pkg['features'] as $feat): ?>
          <li>
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4"><polyline points="20 6 9 17 4 12"></polyline></svg>
            <span><?= e($feat) ?></span>
          </li>
          <?php endforeach; ?>
        </ul>
        <a href="<?= e(whatsapp_url($pkg['waMsg'])) ?>" target="_blank" rel="noopener noreferrer" class="btn <?= !empty($pkg['featured']) ? 'btn-crimson' : 'btn-outline-dark' ?> btn-block magnetic-btn" data-cursor="book">
          <span><?= e($pkg['ctaText']) ?></span>
        </a>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Events Covered + FAQs -->
<section class="section section-light" id="faq">
  <div class="container">
    <div class="faq-layout">
      <div class="faq-intro reveal-up">
        <span class="eyebrow">FREQUENT QUESTIONS</span>
        <h2 class="section-title">Everything You Need Before <em>Booking.</em></h2>
        <p class="section-desc">Have a specific venue, multi-day ruracio schedule, or custom commercial brief? Call or WhatsApp us directly on <strong><?= e(SITE_PHONE_LOCAL) ?></strong>.</p>
        <a href="/contact#booking" class="btn btn-primary" data-cursor="book">Open Booking Builder</a>
      </div>

      <div class="faq-list">
        <?php foreach ($EKM_FAQS as $idx => $faq): ?>
        <details class="faq-item reveal-up" data-delay="<?= $idx * 50 ?>" <?= $idx === 0 ? 'open' : '' ?>>
          <summary data-cursor="link">
            <span><?= e($faq['q']) ?></span>
            <span class="faq-plus" aria-hidden="true"></span>
          </summary>
          <div class="faq-answer">
            <p><?= e($faq['a']) ?></p>
          </div>
        </details>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
