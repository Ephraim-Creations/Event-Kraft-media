<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/data/media.php';

$pageTitle       = 'About Studio — ' . SITE_NAME;
$pageDescription = 'Discover the craft, team philosophy, and production standards behind Event Kraft Media — capturing moments and creating lasting memories across Kenya.';
$currentPage     = 'about';
$headerTheme     = 'dark';

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero page-hero-dark">
  <div class="hero-ambient" aria-hidden="true"></div>
  <div class="container">
    <span class="eyebrow eyebrow-light">ABOUT US // SULTAN HAMUD, MAKUENI</span>
    <h1 class="page-hero-title title-light">Friendly Team. Clear Photos. <em>On-Time Delivery.</em></h1>
    <p class="page-hero-lead desc-light">
      We make photography and video easy and stress-free—so you can enjoy your celebration while we capture every memory clearly.
    </p>
  </div>
</section>

<section class="section section-light">
  <div class="container">
    <div class="about-story-grid">
      <div class="about-visual-col reveal-up">
        <div class="about-brand-card">
          <img
            src="<?= e(asset('assets/images/brand/logo-main.webp')) ?>"
            alt="<?= e(SITE_NAME) ?> Official Brand Mark"
            class="about-brand-logo"
            loading="eager"
            decoding="async"
          >
          <span class="mono-tag about-brand-caption">OFFICIAL STUDIO MARK // EST. KENYA</span>
        </div>
        <div class="about-diptych">
          <img src="<?= e(asset('assets/images/thumbs/ekm-23.webp')) ?>" alt="Studio editorial lighting by Event Kraft Media" loading="lazy" decoding="async">
          <img src="<?= e(asset('assets/images/thumbs/ekm-41.webp')) ?>" alt="Bridal portrait detail by Event Kraft Media" loading="lazy" decoding="async">
        </div>
      </div>

      <div class="about-copy-col reveal-up" data-delay="120">
        <span class="eyebrow">WHO WE ARE</span>
        <h2 class="section-title">Your Event. Our Lens. <em>Your Memories.</em></h2>
        <p>
          Event Kraft Media is a photography and videography team based in <strong>Sultan Hamud, Makueni County</strong>, serving clients across Makueni, Machakos, Kajiado, Nairobi, and all of Kenya.
        </p>
        <p>
          We use sharp cameras, pro lighting, steady 4K video gear, drones, and wireless microphones. Our goal is simple: arrive on time, make you feel comfortable in front of the camera, and deliver clean photos and videos you will be proud to share.
        </p>

        <div class="pillars-grid">
          <div class="pillar-item">
            <span class="mono-tag">01</span>
            <h4>Sharp Cameras &amp; Clear Sound</h4>
            <p>Pro cameras, bright lighting, drones, and wireless mics so photos look crisp and speeches sound clear.</p>
          </div>
          <div class="pillar-item">
            <span class="mono-tag">02</span>
            <h4>Clean, Natural Editing</h4>
            <p>Natural skin tones and bright, true colours that look great on phones, social media, and printed albums.</p>
          </div>
          <div class="pillar-item">
            <span class="mono-tag">03</span>
            <h4>Always On Time</h4>
            <p>We arrive early on your event day and send your first preview photos within 24–48 hours.</p>
          </div>
          <div class="pillar-item">
            <span class="mono-tag">04</span>
            <h4>Friendly Pose Guidance</h4>
            <p>Camera-shy? No problem—we guide you gently so every portrait looks relaxed and natural.</p>
          </div>
        </div>

        <div class="about-cta-row">
          <a href="/portfolio" class="btn btn-primary" data-cursor="link">See Our Photos</a>
          <a href="<?= e(SITE_TIKTOK_URL) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-dark" data-cursor="link">Follow on TikTok</a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
