<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/data/media.php';

$pageTitle       = 'Book & Contact — ' . SITE_NAME;
$pageDescription = 'Book Event Kraft Media for weddings, ruracios, graduations, portraits, corporate events, aerial drone, or live streaming. Call or WhatsApp 0742 508 863.';
$currentPage     = 'contact';
$headerTheme     = 'light';

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero page-hero-light">
  <div class="container">
    <span class="eyebrow">BOOKING DESK // <?= e(SITE_PHONE_LOCAL) ?></span>
    <h1 class="page-hero-title">Book Your Event <em>Today.</em></h1>
    <p class="page-hero-lead">
      Fill in your details below to send us a quick WhatsApp message, or call us directly. Based in Sultan Hamud, Makueni — we travel anywhere in Kenya.
    </p>
  </div>
</section>

<section class="section section-light" id="booking">
  <div class="container">
    <div class="contact-layout">

      <!-- Interactive WhatsApp Booking Builder -->
      <div class="booking-panel reveal-up">
        <div class="booking-panel-head">
          <span class="rec-badge rec-badge-light"><span class="rec-pulse"></span> FAST RESPONSE ON WHATSAPP</span>
          <h2>Event Booking Builder</h2>
          <p>Fill in your shoot details—we’ll confirm availability and send a tailored package quote right away.</p>
        </div>

        <form class="booking-form" id="bookingBuilderForm">
          <div class="form-row-2">
            <div class="form-field">
              <label for="bkName">Your Full Name *</label>
              <input type="text" id="bkName" name="name" placeholder="e.g. Grace Wanjiku" required>
            </div>
            <div class="form-field">
              <label for="bkPhone">Your Phone Number</label>
              <input type="tel" id="bkPhone" name="phone" placeholder="e.g. 07XX XXX XXX">
            </div>
          </div>

          <div class="form-row-2">
            <div class="form-field">
              <label for="bkEventType">Event / Shoot Type *</label>
              <select id="bkEventType" name="eventType" required>
                <option value="Wedding">Wedding / Reception</option>
                <option value="Ruracio / Traditional Dowry">Ruracio / Traditional Dowry</option>
                <option value="Graduation Shoot / Party">Graduation Shoot / Party</option>
                <option value="Studio / Outdoor Portrait Shoot">Studio / Outdoor Portrait Shoot</option>
                <option value="Birthday / Private Party">Birthday / Private Party</option>
                <option value="Baby Bump / Baby Shower">Baby Bump / Baby Shower</option>
                <option value="Corporate Event / Conference">Corporate Event / Conference</option>
                <option value="Church / Thanksgiving Service">Church / Thanksgiving Service</option>
                <option value="Concert / Music Video / Advert">Concert / Music Video / Advert</option>
              </select>
            </div>
            <div class="form-field">
              <label for="bkDate">Event Date</label>
              <input type="date" id="bkDate" name="date">
            </div>
          </div>

          <div class="form-field">
            <label>Services Needed (Select all that apply)</label>
            <div class="service-checkboxes">
              <label class="check-pill" data-cursor="link">
                <input type="checkbox" name="services" value="Photography" checked>
                <span>Photography</span>
              </label>
              <label class="check-pill" data-cursor="link">
                <input type="checkbox" name="services" value="4K Videography" checked>
                <span>4K Videography</span>
              </label>
              <label class="check-pill" data-cursor="link">
                <input type="checkbox" name="services" value="Aerial Drone">
                <span>Aerial Drone</span>
              </label>
              <label class="check-pill" data-cursor="link">
                <input type="checkbox" name="services" value="Live Streaming">
                <span>Live Streaming</span>
              </label>
              <label class="check-pill" data-cursor="link">
                <input type="checkbox" name="services" value="Photobook / Prints">
                <span>Photobook / Prints</span>
              </label>
            </div>
          </div>

          <div class="form-field">
            <label for="bkVenue">Venue / Location</label>
            <input type="text" id="bkVenue" name="venue" placeholder="e.g. Karen, Nairobi / Nakuru / Thika">
          </div>

          <div class="form-field">
            <label for="bkNotes">Additional Details (Schedule, Guest Count, Ideas)</label>
            <textarea id="bkNotes" name="notes" rows="4" placeholder="Tell us a little about your event timeline or anything special you want captured..."></textarea>
          </div>

          <div class="booking-submit-row">
            <button type="submit" class="btn btn-crimson btn-lg magnetic-btn" data-cursor="book">
              <span>Send Booking via WhatsApp</span>
              <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
            </button>
            <span class="form-hint mono-tag">Opens WhatsApp to <?= e(SITE_PHONE_LOCAL) ?></span>
          </div>
        </form>
      </div>

      <!-- Direct Contact Sidebar -->
      <aside class="contact-sidebar reveal-up" data-delay="120">
        <div class="contact-card-dark">
          <span class="eyebrow eyebrow-light">DIRECT LINE</span>
          <h3>Talk to Our Team Directly</h3>
          <p>Prefer a quick phone call to check date availability or discuss your budget? Reach our bookings desk right now.</p>

          <div class="direct-number-box">
            <span class="mono-tag">CALL OR WHATSAPP</span>
            <a href="tel:<?= e(SITE_PHONE_E164) ?>" class="direct-number-val" data-cursor="link"><?= e(SITE_PHONE_LOCAL) ?></a>
            <div class="direct-number-actions">
              <a href="tel:<?= e(SITE_PHONE_E164) ?>" class="btn btn-crimson btn-sm" data-cursor="link">Call Now</a>
              <button type="button" class="btn btn-outline-light btn-sm" id="copyPhoneBtn" data-phone="<?= e(SITE_PHONE_RAW) ?>" data-cursor="link">Copy Number</button>
            </div>
          </div>

          <ul class="contact-details-list">
            <li>
              <span class="mono-tag">BASE LOCATION</span>
              <strong><?= e(SITE_LOCATION) ?></strong>
            </li>
            <li>
              <span class="mono-tag">TIKTOK</span>
              <a href="<?= e(SITE_TIKTOK_URL) ?>" target="_blank" rel="noopener noreferrer" class="footer-credit-link" data-cursor="link"><?= e(SITE_TIKTOK_HANDLE) ?> ↗</a>
            </li>
            <li>
              <span class="mono-tag">WORKING HOURS</span>
              <strong><?= e(SITE_HOURS) ?></strong>
            </li>
            <li>
              <span class="mono-tag">DELIVERY</span>
              <strong>24–48h Previews · Fast Full Delivery</strong>
            </li>
          </ul>
        </div>

        <div class="contact-preview-photo">
          <div class="contact-preview-img-wrap">
            <img src="<?= e(asset('assets/images/thumbs/ekm-42.webp')) ?>" alt="Event Kraft Media outdoor wedding photography" loading="lazy" decoding="async">
          </div>
          <div class="contact-photo-bar mono-tag">YOU CELEBRATE · WE CAPTURE</div>
        </div>
      </aside>

    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
