<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/data/media.php';

$pageTitle       = SITE_NAME . ' — Photography, 4K Videography, Drone & Live Streaming';
$pageDescription = 'Event Kraft Media crafts editorial photography, cinematic 4K videography, aerial drone films, and multi-camera live streaming for weddings, ruracios, graduations, portraits, and corporate events. Book: 0742 508 863.';
$currentPage     = 'home';
$headerTheme     = 'dark';
$preloadHero     = 'assets/images/gallery/' . $EKM_HERO_SLIDES[0]['file'];

// Hand-curated 8-frame home bento sequence (perfect 12-col symmetric fill, landscape photos in wide slots 1 & 7)
$homeOrder = ['ekm-41.webp', 'ekm-42.webp', 'ekm-25.webp', 'ekm-30.webp', 'ekm-23.webp', 'ekm-32.webp', 'ekm-01.webp', 'ekm-08.webp'];
$byFile = [];
foreach ($EKM_GALLERY as $item) {
    $byFile[$item['file']] = $item;
}
$homeShowcase = [];
foreach ($homeOrder as $f) {
    if (isset($byFile[$f])) {
        $homeShowcase[] = $byFile[$f];
    }
}

require __DIR__ . '/includes/header.php';
?>

<!-- ======================================================================
     1. EDITORIAL SPLIT-FRAME HERO (MIDNIGHT COBALT + CINEMA REC ACCENTS)
     ====================================================================== -->
<section class="hero-section" id="hero">
  <div class="hero-ambient" aria-hidden="true"></div>
  <div class="container hero-grid">

    <!-- Left Narrative Column -->
    <div class="hero-copy">
      <div class="hero-hud">
        <span class="rec-badge"><span class="rec-pulse"></span> REC 4K</span>
        <span class="hud-divider">/</span>
        <span class="mono-tag">PHOTOGRAPHY &amp; VIDEOGRAPHY</span>
        <span class="hud-divider hide-xs">/</span>
        <span class="mono-tag hud-timecode hide-xs" id="heroTimecode">00:00:00:00</span>
      </div>

      <h1 class="hero-title">
        <span class="line-mask"><span class="line-inner">You Celebrate.</span></span>
        <span class="line-mask"><span class="line-inner">We Capture <em>Every</em></span></span>
        <span class="line-mask"><span class="line-inner"><em>Living Frame.</em></span></span>
      </h1>

      <p class="hero-lead">
        Event Kraft Media pairs editorial still photography with cinematic 4K filmmaking, aerial drone optics, and multi-camera live streaming—preserving weddings, graduations, studio portraits, and milestone events with honest colour and timeless polish.
      </p>

      <div class="hero-actions">
        <a href="/contact#booking" class="btn btn-crimson btn-lg magnetic-btn" data-cursor="book">
          <span>Book Your Event</span>
          <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
        </a>
        <a href="/portfolio" class="btn btn-outline-light btn-lg" data-cursor="link">
          <span>Explore Portfolio</span>
          <span class="btn-count mono-tag"><?= count($EKM_GALLERY) ?></span>
        </a>
      </div>

      <!-- Interactive Frame Selector + Camera EXIF Bar -->
      <div class="hero-controls">
        <div class="hero-slide-tabs" role="tablist" aria-label="Hero showcase frames">
          <?php foreach ($EKM_HERO_SLIDES as $idx => $slide): ?>
          <button
            type="button"
            class="hero-tab <?= $idx === 0 ? 'is-active' : '' ?>"
            data-slide-index="<?= $idx ?>"
            role="tab"
            aria-selected="<?= $idx === 0 ? 'true' : 'false' ?>"
            data-cursor="link"
          >
            <span class="mono-tag"><?= e($slide['id']) ?></span>
            <span class="hero-tab-label"><?= e($slide['category']) ?></span>
            <span class="hero-tab-bar"><span></span></span>
          </button>
          <?php endforeach; ?>
        </div>
        <div class="hero-exif mono-tag" id="heroExif"><?= e($EKM_HERO_SLIDES[0]['exif']) ?></div>
      </div>
    </div>

    <!-- Right Viewfinder Cinema Stage -->
    <div class="hero-stage-wrap">
      <div class="viewfinder-stage" id="heroStage" data-cursor="view">
        <!-- Viewfinder Corner Brackets -->
        <span class="vf-bracket vf-tl" aria-hidden="true"></span>
        <span class="vf-bracket vf-tr" aria-hidden="true"></span>
        <span class="vf-bracket vf-bl" aria-hidden="true"></span>
        <span class="vf-bracket vf-br" aria-hidden="true"></span>

        <div class="vf-top-overlay mono-tag">
          <span>AF-C · EYE TRACK</span>
          <span id="heroFrameNum">FRAME 01 / 04</span>
        </div>

        <div class="hero-slides" id="heroSlides">
          <?php foreach ($EKM_HERO_SLIDES as $idx => $slide): ?>
          <figure class="hero-slide <?= $idx === 0 ? 'is-active' : '' ?>" data-index="<?= $idx ?>">
            <img
              src="<?= e(asset('assets/images/gallery/' . $slide['file'])) ?>"
              alt="<?= e($slide['title'] . ' — ' . SITE_NAME) ?>"
              style="object-position: <?= e($slide['position']) ?>;"
              loading="<?= $idx === 0 ? 'eager' : 'lazy' ?>"
              decoding="async"
              <?= $idx === 0 ? 'fetchpriority="high"' : '' ?>
            >
          </figure>
          <?php endforeach; ?>
        </div>

        <div class="vf-caption-card">
          <div>
            <span class="vf-cat mono-tag" id="heroSlideCat"><?= e($EKM_HERO_SLIDES[0]['category']) ?></span>
            <strong class="vf-title" id="heroSlideTitle"><?= e($EKM_HERO_SLIDES[0]['title']) ?></strong>
          </div>
          <a href="/portfolio" class="vf-open-link" aria-label="View Portfolio" data-cursor="link">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
          </a>
        </div>
      </div>

      <!-- Subtle Secondary Trust Strip under Stage -->
      <div class="hero-stage-meta">
        <div class="meta-stat">
          <strong>4K</strong>
          <span>Cinema &amp; Drone</span>
        </div>
        <div class="meta-stat">
          <strong>24–48h</strong>
          <span>Preview Delivery</span>
        </div>
        <div class="meta-stat">
          <strong><?= e(SITE_PHONE_LOCAL) ?></strong>
          <span>Direct Bookings</span>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- ======================================================================
     2. KINETIC SERVICE MARQUEE RIBBON (ROYAL BLUE + CRIMSON ACCENTS)
     ====================================================================== -->
<div class="marquee-band" aria-hidden="true">
  <div class="marquee-track">
    <?php
      $marqueeItems = ['WEDDINGS', 'RURACIO & DOWRY', '4K VIDEOGRAPHY', 'GRADUATIONS', 'AERIAL DRONE', 'STUDIO PORTRAITS', 'LIVE STREAMING', 'CORPORATE EVENTS', 'BIRTHDAYS & PARTIES', 'MUSIC VIDEOS'];
      for ($loop = 0; $loop < 2; $loop++):
        foreach ($marqueeItems as $word):
    ?>
      <span class="marquee-item"><?= e($word) ?></span>
      <span class="marquee-dot"></span>
    <?php endforeach; endfor; ?>
  </div>
</div>

<!-- ======================================================================
     3. SELECTED STORIES — ASYMMETRIC EDITORIAL PORTFOLIO (GALLERY WHITE)
     ====================================================================== -->
<section class="section section-light" id="selectedStories">
  <div class="container">
    <div class="section-head reveal-up">
      <div>
        <span class="eyebrow">SELECTED ARCHIVE // 01</span>
        <h2 class="section-title">Frames Built to Outlive the <em>Occasion.</em></h2>
      </div>
      <div class="section-head-right">
        <p class="section-desc">Real weddings, academic milestones, studio lookbooks, and sunlit lifestyle sessions captured across Kenya by the Event Kraft Media team.</p>
        <a href="/portfolio" class="text-link" data-cursor="link">
          <span>Open Full <?= count($EKM_GALLERY) ?>-Frame Gallery</span>
          <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
        </a>
      </div>
    </div>

    <div class="mobile-swipe-bar" data-swipe-for="homeBentoTrack">
      <span class="swipe-hint mono-tag">SWIPE LEFT / RIGHT</span>
      <div class="swipe-controls">
        <span class="swipe-counter mono-tag" data-swipe-counter>01 / <?= str_pad((string)count($homeShowcase), 2, '0', STR_PAD_LEFT) ?></span>
        <button type="button" class="swipe-arrow" data-swipe-prev aria-label="Previous photo">‹</button>
        <button type="button" class="swipe-arrow" data-swipe-next aria-label="Next photo">›</button>
      </div>
    </div>

    <div class="editorial-bento mobile-h-track" id="homeBentoTrack">
      <?php foreach ($homeShowcase as $i => $photo):
        $spanClass = match($i) {
          0, 6 => 'bento-tall',
          1, 7 => 'bento-wide',
          default => 'bento-std',
        };
      ?>
      <article
        class="photo-card <?= $spanClass ?> reveal-up js-lightbox-trigger"
        data-delay="<?= ($i % 4) * 70 ?>"
        data-full="<?= e(asset('assets/images/gallery/' . $photo['file'])) ?>"
        data-title="<?= e($photo['title']) ?>"
        data-cat="<?= e($EKM_CATEGORIES[$photo['cat']] ?? ucfirst($photo['cat'])) ?>"
        data-loc="<?= e($photo['loc']) ?>"
        data-cursor="view"
        tabindex="0"
        role="button"
        aria-label="Inspect <?= e($photo['title']) ?>"
      >
        <div class="photo-card-media">
          <img
            src="<?= e(asset('assets/images/thumbs/' . $photo['file'])) ?>"
            alt="<?= e($photo['title'] . ' — ' . SITE_NAME) ?>"
            width="<?= (int)$photo['w'] ?>"
            height="<?= (int)$photo['h'] ?>"
            style="object-position: <?= e($photo['focal']) ?>;"
            loading="lazy"
            decoding="async"
          >
        </div>
        <div class="photo-card-overlay">
          <span class="photo-cat-badge mono-tag"><?= e($EKM_CATEGORIES[$photo['cat']] ?? $photo['cat']) ?></span>
          <div class="photo-card-info">
            <h3><?= e($photo['title']) ?></h3>
            <span class="mono-tag"><?= e($photo['loc']) ?></span>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ======================================================================
     4. FOUR PILLARS OF CRAFT — INTERACTIVE HOVER-PREVIEW SERVICES BAND
     ====================================================================== -->
<section class="section section-paper" id="craft">
  <div class="container">
    <div class="section-head reveal-up">
      <div>
        <span class="eyebrow">DISCIPLINES // 02</span>
        <h2 class="section-title">Photography, Cinema, Drone &amp; <em>Live Broadcast.</em></h2>
      </div>
      <div class="section-head-right">
        <p class="section-desc">One cohesive creative crew handling stills, motion, aerials, and multi-camera live streaming—so every deliverable shares the same visual signature.</p>
        <a href="/services" class="text-link" data-cursor="link">
          <span>Compare Packages &amp; Deliverables</span>
          <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
        </a>
      </div>
    </div>

    <div class="mobile-swipe-bar" data-swipe-for="serviceRows">
      <span class="swipe-hint mono-tag">SWIPE DISCIPLINES</span>
      <div class="swipe-controls">
        <span class="swipe-counter mono-tag" data-swipe-counter>01 / <?= str_pad((string)count($EKM_SERVICES), 2, '0', STR_PAD_LEFT) ?></span>
        <button type="button" class="swipe-arrow" data-swipe-prev aria-label="Previous service">‹</button>
        <button type="button" class="swipe-arrow" data-swipe-next aria-label="Next service">›</button>
      </div>
    </div>

    <div class="services-interactive">
      <div class="service-rows mobile-h-track" id="serviceRows">
        <?php foreach ($EKM_SERVICES as $idx => $svc): ?>
        <div
          class="service-row <?= $idx === 0 ? 'is-active' : '' ?> reveal-up"
          data-service-index="<?= $idx ?>"
          data-service-img="<?= e(asset('assets/images/gallery/' . $svc['image'])) ?>"
          data-service-title="<?= e($svc['title']) ?>"
          data-delay="<?= $idx * 65 ?>"
          tabindex="0"
          data-cursor="link"
        >
          <div class="service-row-num mono-tag"><?= e($svc['num']) ?></div>
          <div class="service-row-body">
            <h3><?= e($svc['title']) ?></h3>
            <p><?= e($svc['short']) ?></p>
          </div>
          <a href="/services#<?= e($svc['slug']) ?>" class="service-row-arrow" aria-label="Learn more about <?= e($svc['title']) ?>">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
          </a>
        </div>
        <?php endforeach; ?>
      </div>

      <div class="service-preview-col reveal-up" data-delay="120">
        <div class="service-preview-frame" data-cursor="play">
          <div class="service-preview-tag mono-tag">
            <span class="rec-pulse"></span>
            <span id="servicePreviewLabel"><?= e($EKM_SERVICES[0]['title']) ?></span>
          </div>
          <img
            src="<?= e(asset('assets/images/gallery/' . $EKM_SERVICES[0]['image'])) ?>"
            alt="<?= e($EKM_SERVICES[0]['title']) ?>"
            id="servicePreviewImg"
            loading="lazy"
            decoding="async"
          >
          <div class="service-preview-foot">
            <span>Ready to reserve your production crew?</span>
            <a href="/contact#booking" class="btn btn-crimson btn-sm" data-cursor="book">Get Quote</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ======================================================================
     5. MOTION, AERIAL & LIVE COVERAGE MATRIX (MIDNIGHT COBALT)
     ====================================================================== -->
<section class="section section-dark" id="coverage">
  <div class="container">
    <div class="coverage-split">
      <div class="coverage-left reveal-up">
        <span class="eyebrow eyebrow-light">ALL OCCASIONS // 03</span>
        <h2 class="section-title title-light">Bring Your Events. <em>We Cover Them All.</em></h2>
        <p class="section-desc desc-light">
          Whether it’s a full-scale wedding, an intimate ruracio, a university graduation, a church thanksgiving, or a high-energy concert—our crew arrives prepared with redundant cameras, cinema lighting, and calm direction.
        </p>

        <ul class="event-index-grid">
          <?php foreach ($EKM_EVENT_TYPES as $idx => $evt): ?>
          <li class="event-index-item">
            <span class="mono-tag"><?= str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT) ?></span>
            <span><?= e($evt) ?></span>
          </li>
          <?php endforeach; ?>
        </ul>

        <div class="coverage-actions">
          <a href="<?= e(whatsapp_url('Hello Event Kraft Media, I would like to inquire about event coverage availability.')) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-crimson btn-lg magnetic-btn" data-cursor="book">
            <span>Check Date Availability</span>
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
          </a>
          <a href="/services" class="btn btn-outline-light btn-lg" data-cursor="link">View All Services</a>
        </div>
      </div>

      <div class="coverage-mosaic mobile-h-track" id="coverageMosaicTrack">
        <div class="mosaic-card mosaic-a js-lightbox-trigger"
             data-full="<?= e(asset('assets/images/gallery/ekm-33.webp')) ?>"
             data-title="Ever After in the Gardens"
             data-cat="Weddings"
             data-loc="Wedding Ceremony"
             data-cursor="view" tabindex="0" role="button">
          <img src="<?= e(asset('assets/images/thumbs/ekm-33.webp')) ?>" alt="Wedding photography by Event Kraft Media" loading="lazy" decoding="async">
        </div>
        <div class="mosaic-card mosaic-b js-lightbox-trigger"
             data-full="<?= e(asset('assets/images/gallery/ekm-55.webp')) ?>"
             data-title="Joyful Family Embrace"
             data-cat="Graduations"
             data-loc="Graduation Reception"
             data-cursor="view" tabindex="0" role="button">
          <img src="<?= e(asset('assets/images/thumbs/ekm-55.webp')) ?>" alt="Graduation family celebration coverage" loading="lazy" decoding="async">
        </div>
        <div class="mosaic-card mosaic-c js-lightbox-trigger"
             data-full="<?= e(asset('assets/images/gallery/ekm-32.webp')) ?>"
             data-title="Cobalt Stripes & Open Sky"
             data-cat="Studio & Portraits"
             data-loc="Outdoor Fashion"
             data-cursor="view" tabindex="0" role="button">
          <img src="<?= e(asset('assets/images/thumbs/ekm-32.webp')) ?>" alt="Outdoor portrait editorial shoot" loading="lazy" decoding="async">
        </div>
        <div class="mosaic-badge-card">
          <span class="rec-badge"><span class="rec-pulse"></span> ON TIME · EVERY TIME</span>
          <strong>Your Event, Our Passion</strong>
          <p>Passionate · Reliable · Creative production team dedicated to every detail from arrival to final delivery.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ======================================================================
     6. HOW WE WORK + QUICK WHATSAPP DATE CHECKER (LIGHT GALLERY)
     ====================================================================== -->
<section class="section section-light" id="process">
  <div class="container">
    <div class="section-head reveal-up">
      <div>
        <span class="eyebrow">THE WORKFLOW // 04</span>
        <h2 class="section-title">Effortless From First Call to <em>Final Gallery.</em></h2>
      </div>
      <div class="section-head-right">
        <p class="section-desc">Clear communication, punctual crew arrival, and carefully graded photography and films delivered right on schedule.</p>
      </div>
    </div>

    <div class="process-grid mobile-h-track" id="processTrack">
      <div class="process-card reveal-up" data-delay="0">
        <span class="process-num mono-tag">STEP 01</span>
        <h3>Share Your Date &amp; Vision</h3>
        <p>Send us your event date, venue, and desired coverage (photography, 4K film, drone, or live stream) via WhatsApp or call <?= e(SITE_PHONE_LOCAL) ?>.</p>
      </div>
      <div class="process-card reveal-up" data-delay="90">
        <span class="process-num mono-tag">STEP 02</span>
        <h3>Directed Shoot &amp; Coverage</h3>
        <p>We arrive early with dual camera rigs, studio lighting, and clean audio gear—guiding portraits naturally while capturing every unscripted emotion.</p>
      </div>
      <div class="process-card reveal-up" data-delay="180">
        <span class="process-num mono-tag">STEP 03</span>
        <h3>Rapid Grading &amp; Delivery</h3>
        <p>Receive crisp preview selects in 24–48 hours, followed by your complete high-resolution retouched gallery and cinema-graded 4K video.</p>
      </div>
    </div>

    <!-- Fast Inline WhatsApp Date Launcher -->
    <div class="quick-book-strip reveal-up" data-delay="120">
      <div class="quick-book-head">
        <span class="eyebrow">INSTANT BOOKING BRIEF</span>
        <h3>Start Your Booking on WhatsApp in 20 Seconds</h3>
      </div>
      <form class="quick-book-form" id="quickBookForm">
        <div class="q-field">
          <label for="qbType">Event / Shoot Type</label>
          <select id="qbType" name="type">
            <option value="Wedding Coverage">Wedding Coverage</option>
            <option value="Ruracio / Traditional Ceremony">Ruracio / Dowry Ceremony</option>
            <option value="Graduation Shoot & Party">Graduation Shoot / Party</option>
            <option value="Studio or Outdoor Portrait Shoot">Studio / Outdoor Portraits</option>
            <option value="Birthday / Baby Shower">Birthday / Private Party</option>
            <option value="Corporate Event / Conference">Corporate / Church Event</option>
            <option value="Aerial Drone & Live Streaming">Aerial Drone / Live Stream</option>
          </select>
        </div>
        <div class="q-field">
          <label for="qbCoverage">Coverage Needed</label>
          <select id="qbCoverage" name="coverage">
            <option value="Photography + 4K Videography">Photo + 4K Video</option>
            <option value="Photography Only">Photography Only</option>
            <option value="4K Videography Only">Videography Only</option>
            <option value="Photo + Video + Aerial Drone">Photo + Video + Drone</option>
            <option value="Full Production + Live Streaming">Full Crew + Live Stream</option>
          </select>
        </div>
        <div class="q-field">
          <label for="qbDate">Preferred Date</label>
          <input type="date" id="qbDate" name="date">
        </div>
        <button type="submit" class="btn btn-crimson btn-lg magnetic-btn" data-cursor="book">
          <span>WhatsApp Quote</span>
          <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
        </button>
      </form>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
