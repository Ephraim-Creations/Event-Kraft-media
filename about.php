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
    <span class="eyebrow eyebrow-light reveal-up">THE STUDIO // EVENT KRAFT MEDIA</span>
    <h1 class="page-hero-title title-light reveal-up" data-delay="60">Built on Craft, Calm Direction &amp; <em>True Colour.</em></h1>
    <p class="page-hero-lead desc-light reveal-up" data-delay="120">
      We believe great event photography and filmmaking shouldn’t feel stiff or over-processed. It should feel alive—the exact energy, pride, and warmth of the day preserved forever.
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
        <span class="eyebrow">OUR PHILOSOPHY</span>
        <h2 class="section-title">Your Event. Our Lens. <em>Your Memories.</em></h2>
        <p>
          Event Kraft Media was founded with a straightforward commitment: give every couple, graduate, family, and brand the same cinema-grade visual care—whether we’re documenting an intimate outdoor portrait session or directing a multi-camera live broadcast.
        </p>
        <p>
          We invest in fast prime lenses, colour-accurate studio lighting, stabilized 4K cinema rigs, aerial drones, and clean wireless audio—backed by a team that shows up early, blends gracefully into your celebration, and delivers on the exact date promised.
        </p>

        <div class="pillars-grid">
          <div class="pillar-item">
            <span class="mono-tag">01</span>
            <h4>High-Quality Equipment</h4>
            <p>Full-frame optics, 4K cinema cameras, gimbals, and dedicated wireless audio for crisp detail in any light.</p>
          </div>
          <div class="pillar-item">
            <span class="mono-tag">02</span>
            <h4>Refined Colour Grading</h4>
            <p>Natural skin tones, rich contrast, and consistent editorial grading across both still galleries and films.</p>
          </div>
          <div class="pillar-item">
            <span class="mono-tag">03</span>
            <h4>On Time, Every Time</h4>
            <p>Punctual arrival on event day and reliable turnaround from 48-hour previews to final master delivery.</p>
          </div>
          <div class="pillar-item">
            <span class="mono-tag">04</span>
            <h4>Passionate &amp; Creative Crew</h4>
            <p>Calm pose guidance for camera-shy guests paired with sharp documentary instincts for candid moments.</p>
          </div>
        </div>

        <div class="about-cta-row">
          <a href="/portfolio" class="btn btn-primary" data-cursor="link">Explore Our Work</a>
          <a href="/contact#booking" class="btn btn-outline-dark" data-cursor="book">Book a Consultation</a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
