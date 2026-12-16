  </main>

  <!-- Cinema Lightbox Modal (Shared across Home & Portfolio) -->
  <div class="lightbox" id="ekmLightbox" role="dialog" aria-modal="true" aria-label="Image Lightbox" hidden>
    <div class="lightbox-backdrop" id="lightboxBackdrop"></div>
    <div class="lightbox-frame">
      <div class="lightbox-topbar">
        <div class="lightbox-counter mono-tag" id="lightboxCounter">01 / 12</div>
        <div class="lightbox-meta-top">
          <span class="lightbox-cat-pill" id="lightboxCat">WEDDINGS</span>
          <a href="/contact#booking" class="lightbox-book-link" id="lightboxBookBtn" data-cursor="book">Book Similar Shoot ↗</a>
          <button type="button" class="lightbox-close" id="lightboxClose" aria-label="Close Lightbox" data-cursor="link">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
              <line x1="18" y1="6" x2="6" y2="18"></line>
              <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
          </button>
        </div>
      </div>

      <div class="lightbox-stage">
        <button type="button" class="lightbox-nav lightbox-prev" id="lightboxPrev" aria-label="Previous image" data-cursor="link">
          <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
        </button>
        <figure class="lightbox-figure">
          <img src="" alt="" id="lightboxImg" decoding="async">
          <figcaption class="lightbox-caption">
            <strong id="lightboxTitle"></strong>
            <span id="lightboxLoc" class="mono-tag"></span>
          </figcaption>
        </figure>
        <button type="button" class="lightbox-nav lightbox-next" id="lightboxNext" aria-label="Next image" data-cursor="link">
          <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
        </button>
      </div>
    </div>
  </div>

  <!-- Site Footer -->
  <footer class="site-footer">
    <div class="footer-grid-bg" aria-hidden="true"></div>
    <div class="container">
      <!-- Editorial Booking Banner inside Footer -->
      <div class="footer-cta-band reveal-up">
        <div class="footer-cta-copy">
          <span class="eyebrow eyebrow-light"><span class="rec-pulse"></span> NOW BOOKING EVENTS</span>
          <h2 class="footer-headline">You Celebrate. <em>We Capture.</em></h2>
          <p class="footer-subtext">Clear photos, 4K video, drone shots, and live streaming for weddings, ruracios, graduations, portraits, and parties across Kenya.</p>
        </div>
        <div class="footer-cta-actions">
          <a href="<?= e(whatsapp_url()) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-crimson btn-lg magnetic-btn" data-cursor="book">
            <span>WhatsApp <?= e(SITE_PHONE_LOCAL) ?></span>
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
          </a>
          <a href="tel:<?= e(SITE_PHONE_E164) ?>" class="btn btn-outline-light btn-lg" data-cursor="link">
            Call Direct
          </a>
        </div>
      </div>

      <div class="footer-columns">
        <div class="footer-col footer-brand-col">
          <a href="/" class="brand-lockup brand-lockup-footer" data-cursor="link">
            <span class="brand-emblem" aria-hidden="true">
              <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="2" y="2" width="36" height="36" rx="9" stroke="currentColor" stroke-width="1.6" stroke-opacity="0.35"/>
                <circle cx="20" cy="20" r="10.5" stroke="currentColor" stroke-width="1.8"/>
                <circle cx="20" cy="20" r="4.2" fill="#E11D48"/>
                <path d="M20 9.5L23.5 15.5M30.5 20L24.5 23.5M20 30.5L16.5 24.5M9.5 20L15.5 16.5" stroke="#3B82F6" stroke-width="1.5" stroke-linecap="round"/>
              </svg>
            </span>
            <span class="brand-wordmark">
              <span class="brand-title">Event Kraft</span>
              <span class="brand-sub">MEDIA <span class="brand-rec-dot"></span> PHOTO &amp; FILM</span>
            </span>
          </a>
          <p class="footer-about-text">
            <?= e(SITE_TAGLINE) ?> Based in Sultan Hamud, Makueni, we travel across Kenya to deliver clear photos, smooth 4K videos, and on-time service.
          </p>
          <div class="footer-socials" aria-label="Event Kraft Media Social Links">
            <a href="<?= e(SITE_TIKTOK_URL) ?>" target="_blank" rel="noopener noreferrer" class="social-pill" aria-label="Follow Event Kraft Media on TikTok">
              <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1V9.01a6.27 6.27 0 0 0-.79-.05 6.34 6.34 0 0 0-6.34 6.34 6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.33-6.34V8.69a8.18 8.18 0 0 0 4.78 1.52V6.76a4.85 4.85 0 0 1-1.01-.07Z"/></svg>
              <span>TikTok</span>
            </a>
            <a href="<?= e(whatsapp_url()) ?>" target="_blank" rel="noopener noreferrer" class="social-pill" aria-label="Chat with Event Kraft Media on WhatsApp">
              <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M20.52 3.48A11.86 11.86 0 0 0 12.06 0C5.46 0 .1 5.36.1 11.96c0 2.1.55 4.16 1.6 5.97L0 24l6.26-1.64a11.9 11.9 0 0 0 5.8 1.48h.01c6.6 0 11.96-5.36 11.96-11.96 0-3.2-1.24-6.2-3.51-8.4Zm-8.45 18.32h-.01a9.87 9.87 0 0 1-5.04-1.38l-.36-.21-3.71.97.99-3.62-.24-.37a9.84 9.84 0 0 1-1.52-5.24c0-5.44 4.43-9.87 9.88-9.87 2.64 0 5.12 1.03 6.98 2.9a9.8 9.8 0 0 1 2.89 6.98c0 5.45-4.43 9.84-9.86 9.84Z"/></svg>
              <span>WhatsApp</span>
            </a>
          </div>
        </div>

        <div class="footer-col">
          <h3 class="footer-col-title">Navigation</h3>
          <ul class="footer-links">
            <li><a href="/" data-cursor="link">Home</a></li>
            <li><a href="/portfolio" data-cursor="link">Portfolio Gallery</a></li>
            <li><a href="/services" data-cursor="link">Services &amp; Packages</a></li>
            <li><a href="/about" data-cursor="link">About the Studio</a></li>
            <li><a href="/contact" data-cursor="link">Book &amp; Contact</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h3 class="footer-col-title">Core Craft</h3>
          <ul class="footer-links">
            <li><a href="/portfolio?cat=weddings" data-cursor="link">Weddings &amp; Ruracio</a></li>
            <li><a href="/portfolio?cat=graduations" data-cursor="link">Graduations &amp; Milestones</a></li>
            <li><a href="/portfolio?cat=portraits" data-cursor="link">Studio &amp; Editorial Portraits</a></li>
            <li><a href="/services#videography" data-cursor="link">4K Event Videography</a></li>
            <li><a href="/services#drone" data-cursor="link">Aerial Drone &amp; Live Stream</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h3 class="footer-col-title">Bookings Desk</h3>
          <ul class="footer-contact-list">
            <li>
              <span class="mono-tag footer-meta-label">PHONE &amp; WHATSAPP</span>
              <a href="tel:<?= e(SITE_PHONE_E164) ?>" class="footer-phone-big" data-cursor="link"><?= e(SITE_PHONE_LOCAL) ?></a>
            </li>
            <li>
              <span class="mono-tag footer-meta-label">COVERAGE AREA</span>
              <span><?= e(SITE_LOCATION) ?></span>
            </li>
            <li>
              <span class="mono-tag footer-meta-label">HOURS</span>
              <span><?= e(SITE_HOURS) ?></span>
            </li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <p>&copy; <?= date('Y') ?> Event-Kraft-media, powered by <a href="https://wa.me/254112268873" target="_blank" rel="noopener noreferrer" class="footer-credit-link" data-cursor="link">Ephraim Creations</a>.</p>
        <p class="mono-tag">YOUR EVENT · OUR LENS · YOUR MEMORIES</p>
      </div>
    </div>
  </footer>

  <!-- Floating Quick WhatsApp & Back-to-Top Controls -->
  <div class="floating-dock">
    <a href="<?= e(whatsapp_url()) ?>" target="_blank" rel="noopener noreferrer" class="dock-wa-btn" aria-label="Chat on WhatsApp <?= e(SITE_PHONE_LOCAL) ?>" data-cursor="book">
      <svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor" aria-hidden="true">
        <path d="M20.52 3.48A11.86 11.86 0 0 0 12.06 0C5.46 0 .1 5.36.1 11.96c0 2.1.55 4.16 1.6 5.97L0 24l6.26-1.64a11.9 11.9 0 0 0 5.8 1.48h.01c6.6 0 11.96-5.36 11.96-11.96 0-3.2-1.24-6.2-3.51-8.4ZM12.07 21.8h-.01a9.87 9.87 0 0 1-5.04-1.38l-.36-.21-3.71.97.99-3.62-.24-.37a9.84 9.84 0 0 1-1.52-5.24c0-5.44 4.43-9.87 9.88-9.87 2.64 0 5.12 1.03 6.98 2.9a9.8 9.8 0 0 1 2.89 6.98c0 5.45-4.43 9.84-9.86 9.84Zm5.41-7.4c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.16-.17.2-.35.22-.64.07-.3-.15-1.25-.46-2.38-1.47-.88-.78-1.47-1.75-1.65-2.04-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.08-.8.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.21 3.08.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.08 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35Z"/>
      </svg>
      <span class="dock-wa-label">WhatsApp</span>
    </a>
    <button type="button" class="dock-top-btn" id="backToTopBtn" aria-label="Back to top" data-cursor="link">
      <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"></polyline></svg>
    </button>
  </div>

  <script src="<?= e(asset('assets/js/main.js')) ?>" defer></script>
</body>
</html>
