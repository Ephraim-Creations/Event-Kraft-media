/**
 * Event Kraft Media — Interactive Cinema Engine (Vanilla ES6)
 * - 60fps Lerp Custom Viewfinder Cursor Icon Follower
 * - Magnetic CTA Buttons
 * - Live 24fps Cinema Timecode + Hero 4-Frame Switcher
 * - Interactive Hover-Preview Services
 * - Smart Auto-Hiding Header, Scroll Progress & Mobile Drawer
 * - Scroll Reveal Observer (with guaranteed failsafe)
 * - Filterable Portfolio Grid + Load-More Pagination
 * - Full-Resolution Cinema Lightbox (Keyboard + Touch Swipe)
 * - WhatsApp Booking Builder & Quick Date Launcher
 */

document.addEventListener('DOMContentLoaded', () => {
  'use strict';

  const WHATSAPP_NUMBER = '254742508863';
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const hasFinePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

  /* ========================================================================
     1. SUBTLE TRAILING CAMERA ICON FOLLOWER (Native Cursor Stays Intact)
     ======================================================================== */
  const follower = document.getElementById('ekmCursor');

  if (follower && hasFinePointer && !prefersReducedMotion) {
    const OFFSET_X = 16;
    const OFFSET_Y = 18;
    let targetX = -100;
    let targetY = -100;
    let currentX = -100;
    let currentY = -100;
    let visible = false;

    const setFollowerState = (mode) => {
      follower.classList.remove('state-link', 'state-view', 'state-book');
      if (mode === 'view' || mode === 'play') {
        follower.classList.add('state-view');
      } else if (mode === 'book') {
        follower.classList.add('state-book');
      } else if (mode === 'link') {
        follower.classList.add('state-link');
      }
    };

    window.addEventListener('mousemove', (e) => {
      targetX = e.clientX + OFFSET_X;
      targetY = e.clientY + OFFSET_Y;
      if (!visible) {
        visible = true;
        currentX = targetX;
        currentY = targetY;
        follower.classList.add('is-visible');
      }
    }, { passive: true });

    document.addEventListener('mouseleave', () => {
      visible = false;
      follower.classList.remove('is-visible');
    });

    document.addEventListener('mouseenter', () => {
      visible = true;
      follower.classList.add('is-visible');
    });

    window.addEventListener('mousedown', () => follower.classList.add('is-pressed'));
    window.addEventListener('mouseup', () => follower.classList.remove('is-pressed'));

    document.addEventListener('mouseover', (e) => {
      // Hide gently over text/form inputs so typing is unobstructed
      if (e.target.closest('input, textarea, select')) {
        follower.classList.add('is-hidden-field');
        setFollowerState('');
        return;
      }
      follower.classList.remove('is-hidden-field');

      const target = e.target.closest('[data-cursor], a, button, summary');
      if (!target) {
        setFollowerState('');
        return;
      }
      const explicit = target.getAttribute('data-cursor');
      if (explicit) {
        setFollowerState(explicit);
      } else if (target.matches('a, button, summary')) {
        setFollowerState('link');
      } else {
        setFollowerState('');
      }
    });

    const animateFollower = () => {
      currentX += (targetX - currentX) * 0.14;
      currentY += (targetY - currentY) * 0.14;
      follower.style.transform = `translate3d(${currentX}px, ${currentY}px, 0)`;
      requestAnimationFrame(animateFollower);
    };
    requestAnimationFrame(animateFollower);
  }

  /* ========================================================================
     2. MAGNETIC BUTTON MICRO-INTERACTION
     ======================================================================== */
  if (hasFinePointer && !prefersReducedMotion) {
    document.querySelectorAll('.magnetic-btn').forEach((btn) => {
      btn.addEventListener('mousemove', (e) => {
        const rect = btn.getBoundingClientRect();
        const x = e.clientX - rect.left - rect.width / 2;
        const y = e.clientY - rect.top - rect.height / 2;
        btn.style.transform = `translate3d(${x * 0.16}px, ${y * 0.2}px, 0)`;
      });
      btn.addEventListener('mouseleave', () => {
        btn.style.transform = '';
      });
    });
  }

  /* ========================================================================
     3. SMART AUTO-HIDING HEADER, SCROLL PROGRESS & BACK-TO-TOP
     ======================================================================== */
  const siteHeader = document.getElementById('siteHeader');
  const mobileDrawer = document.getElementById('mobileDrawer');
  const scrollProgress = document.getElementById('scrollProgress');
  const backToTopBtn = document.getElementById('backToTopBtn');
  let lastScrollY = window.scrollY;

  const onScroll = () => {
    const y = window.scrollY;
    const docHeight = document.documentElement.scrollHeight - window.innerHeight;
    if (scrollProgress && docHeight > 0) {
      scrollProgress.style.width = `${Math.min(100, (y / docHeight) * 100)}%`;
    }

    if (backToTopBtn) {
      backToTopBtn.classList.toggle('is-visible', y > 480);
    }

    if (siteHeader) {
      if (mobileDrawer && mobileDrawer.classList.contains('open')) return;
      siteHeader.classList.toggle('scrolled', y > 40);
      if (y > 160 && y > lastScrollY) {
        siteHeader.classList.add('nav-hidden');
      } else if (y < lastScrollY) {
        siteHeader.classList.remove('nav-hidden');
      }
      lastScrollY = y <= 0 ? 0 : y;
    }
  };

  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  if (backToTopBtn) {
    backToTopBtn.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  /* ========================================================================
     4. MOBILE DRAWER
     ======================================================================== */
  const hamburgerBtn = document.getElementById('hamburgerBtn');
  const mobileOverlay = document.getElementById('mobileOverlay');
  const mobileCloseBtn = document.getElementById('mobileCloseBtn');

  const toggleMobileNav = (open) => {
    if (!mobileDrawer || !hamburgerBtn || !mobileOverlay) return;
    mobileDrawer.classList.toggle('open', open);
    mobileOverlay.classList.toggle('open', open);
    hamburgerBtn.classList.toggle('active', open);
    hamburgerBtn.setAttribute('aria-expanded', String(open));
    document.body.style.overflow = open ? 'hidden' : '';
  };

  if (hamburgerBtn) {
    hamburgerBtn.addEventListener('click', () => {
      toggleMobileNav(!mobileDrawer.classList.contains('open'));
    });
  }
  if (mobileOverlay) {
    mobileOverlay.addEventListener('click', () => toggleMobileNav(false));
  }
  if (mobileCloseBtn) {
    mobileCloseBtn.addEventListener('click', () => toggleMobileNav(false));
  }
  document.querySelectorAll('.mobile-nav-link').forEach((link) => {
    link.addEventListener('click', () => toggleMobileNav(false));
  });

  /* ========================================================================
     5. LIVE 24FPS CINEMA TIMECODE + HERO 4-FRAME SWITCHER
     ======================================================================== */
  const timecodeEl = document.getElementById('heroTimecode');
  if (timecodeEl && !prefersReducedMotion) {
    let frames = 0;
    setInterval(() => {
      frames++;
      const ff = String(frames % 24).padStart(2, '0');
      const totalSec = Math.floor(frames / 24);
      const ss = String(totalSec % 60).padStart(2, '0');
      const mm = String(Math.floor(totalSec / 60) % 60).padStart(2, '0');
      const hh = String(Math.floor(totalSec / 3600) % 24).padStart(2, '0');
      timecodeEl.textContent = `${hh}:${mm}:${ss}:${ff}`;
    }, 1000 / 12); // smooth lightweight 12Hz tick
  }

  const heroTabs = Array.from(document.querySelectorAll('.hero-tab'));
  const heroSlides = Array.from(document.querySelectorAll('.hero-slide'));
  const heroExif = document.getElementById('heroExif');
  const heroFrameNum = document.getElementById('heroFrameNum');
  const heroSlideCat = document.getElementById('heroSlideCat');
  const heroSlideTitle = document.getElementById('heroSlideTitle');
  const heroStage = document.getElementById('heroStage');

  if (heroTabs.length > 0 && heroSlides.length > 0) {
    const slideData = [
      { cat: 'Weddings & Cinema', title: 'Garden Wedding Editorial', exif: '85mm · f/1.8 · 1/1250s · ISO 100' },
      { cat: 'Graduations & Milestones', title: 'Crimson Regalia Portrait', exif: '50mm · f/2.0 · 1/800s · ISO 160' },
      { cat: 'Editorial Lifestyle', title: 'Cobalt & Crimson Reflections', exif: '70-200mm · f/2.8 · 1/1600s · ISO 100' },
      { cat: 'Studio Lookbook', title: 'Charcoal Studio Monochrome', exif: '85mm · f/2.8 · 1/200s · ISO 100' },
    ];

    let activeSlide = 0;
    let heroTimer = null;

    const activateHeroSlide = (index) => {
      activeSlide = index % heroSlides.length;
      heroSlides.forEach((s, i) => s.classList.toggle('is-active', i === activeSlide));
      heroTabs.forEach((t, i) => {
        t.classList.remove('is-active');
        t.setAttribute('aria-selected', String(i === activeSlide));
        // Restart progress animation cleanly
        const bar = t.querySelector('.hero-tab-bar span');
        if (bar) {
          bar.style.animation = 'none';
          void bar.offsetWidth;
          bar.style.animation = '';
        }
        if (i === activeSlide) t.classList.add('is-active');
      });

      const meta = slideData[activeSlide];
      if (meta) {
        if (heroExif) heroExif.textContent = meta.exif;
        if (heroSlideCat) heroSlideCat.textContent = meta.cat;
        if (heroSlideTitle) heroSlideTitle.textContent = meta.title;
        if (heroFrameNum) heroFrameNum.textContent = `FRAME 0${activeSlide + 1} / 0${heroSlides.length}`;
      }
    };

    const startHeroAuto = () => {
      clearInterval(heroTimer);
      heroTimer = setInterval(() => activateHeroSlide(activeSlide + 1), 5500);
    };

    heroTabs.forEach((tab, idx) => {
      tab.addEventListener('click', () => {
        activateHeroSlide(idx);
        startHeroAuto();
      });
    });

    if (heroStage) {
      heroStage.addEventListener('mouseenter', () => clearInterval(heroTimer));
      heroStage.addEventListener('mouseleave', startHeroAuto);
      heroStage.addEventListener('click', (e) => {
        if (e.target.closest('a')) return;
        const activeImg = heroSlides[activeSlide]?.querySelector('img');
        if (activeImg && window.ekmOpenSingleLightbox) {
          const meta = slideData[activeSlide] || {};
          window.ekmOpenSingleLightbox({
            full: activeImg.src,
            title: meta.title || 'Event Kraft Media',
            cat: meta.cat || 'Featured',
            loc: meta.exif || '',
          });
        }
      });
    }

    startHeroAuto();
  }

  /* ========================================================================
     6. INTERACTIVE HOVER-PREVIEW SERVICES ROWS
     ======================================================================== */
  const serviceRows = Array.from(document.querySelectorAll('.service-row'));
  const servicePreviewImg = document.getElementById('servicePreviewImg');
  const servicePreviewLabel = document.getElementById('servicePreviewLabel');

  if (serviceRows.length && servicePreviewImg) {
    const setActiveService = (row) => {
      const nextImg = row.getAttribute('data-service-img');
      const nextTitle = row.getAttribute('data-service-title');
      serviceRows.forEach((r) => r.classList.toggle('is-active', r === row));

      if (servicePreviewLabel && nextTitle) {
        servicePreviewLabel.textContent = nextTitle;
      }
      if (nextImg && servicePreviewImg.getAttribute('src') !== nextImg) {
        servicePreviewImg.classList.add('is-swapping');
        setTimeout(() => {
          servicePreviewImg.setAttribute('src', nextImg);
          servicePreviewImg.setAttribute('alt', nextTitle || 'Event Kraft Media Service');
          servicePreviewImg.classList.remove('is-swapping');
        }, 160);
      }
    };

    serviceRows.forEach((row) => {
      row.addEventListener('mouseenter', () => setActiveService(row));
      row.addEventListener('focus', () => setActiveService(row));
      row.addEventListener('click', (e) => {
        if (!e.target.closest('a')) setActiveService(row);
      });
    });
  }

  /* ========================================================================
     7. SCROLL REVEAL OBSERVER (With Failsafe)
     ======================================================================== */
  const revealEls = Array.from(document.querySelectorAll('.reveal-up, .reveal-scale'));
  if (revealEls.length) {
    if ('IntersectionObserver' in window && !prefersReducedMotion) {
      const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            const delay = Number(entry.target.getAttribute('data-delay') || 0);
            setTimeout(() => entry.target.classList.add('is-revealed'), delay);
            obs.unobserve(entry.target);
          }
        });
      }, { threshold: 0.08, rootMargin: '0px 0px -30px 0px' });

      revealEls.forEach((el) => observer.observe(el));

      // Failsafe: ensure above-the-fold items never stay hidden
      setTimeout(() => {
        revealEls.forEach((el) => {
          const rect = el.getBoundingClientRect();
          if (rect.top < window.innerHeight + 60) {
            el.classList.add('is-revealed');
          }
        });
      }, 450);
    } else {
      revealEls.forEach((el) => el.classList.add('is-revealed'));
    }
  }

  /* ========================================================================
     8. FILTERABLE PORTFOLIO + LOAD MORE + CINEMA LIGHTBOX
     ======================================================================== */
  const lightbox = document.getElementById('ekmLightbox');
  const lightboxImg = document.getElementById('lightboxImg');
  const lightboxTitle = document.getElementById('lightboxTitle');
  const lightboxLoc = document.getElementById('lightboxLoc');
  const lightboxCat = document.getElementById('lightboxCat');
  const lightboxCounter = document.getElementById('lightboxCounter');
  const lightboxClose = document.getElementById('lightboxClose');
  const lightboxBackdrop = document.getElementById('lightboxBackdrop');
  const lightboxPrev = document.getElementById('lightboxPrev');
  const lightboxNext = document.getElementById('lightboxNext');

  let lightboxItems = [];
  let currentLightboxIndex = 0;

  const refreshLightboxTriggers = () => {
    lightboxItems = Array.from(document.querySelectorAll('.js-lightbox-trigger')).filter(
      (el) => !el.classList.contains('is-hidden')
    );
  };

  const renderLightboxFrame = (itemData, idx, total) => {
    if (!lightbox || !lightboxImg) return;
    lightboxImg.src = itemData.full;
    lightboxImg.alt = itemData.title || 'Event Kraft Media Photography';
    if (lightboxTitle) lightboxTitle.textContent = itemData.title || '';
    if (lightboxLoc) lightboxLoc.textContent = itemData.loc || '';
    if (lightboxCat) lightboxCat.textContent = itemData.cat || 'PORTFOLIO';
    if (lightboxCounter) {
      lightboxCounter.textContent = `${String(idx + 1).padStart(2, '0')} / ${String(total).padStart(2, '0')}`;
    }
  };

  const openLightboxAt = (index) => {
    refreshLightboxTriggers();
    if (!lightbox || !lightboxItems.length) return;
    currentLightboxIndex = (index + lightboxItems.length) % lightboxItems.length;
    const el = lightboxItems[currentLightboxIndex];
    renderLightboxFrame({
      full: el.getAttribute('data-full') || '',
      title: el.getAttribute('data-title') || '',
      cat: el.getAttribute('data-cat-label') || el.getAttribute('data-cat') || '',
      loc: el.getAttribute('data-loc') || '',
    }, currentLightboxIndex, lightboxItems.length);

    lightbox.hidden = false;
    document.body.style.overflow = 'hidden';
  };

  window.ekmOpenSingleLightbox = (data) => {
    if (!lightbox) return;
    renderLightboxFrame(data, 0, 1);
    lightbox.hidden = false;
    document.body.style.overflow = 'hidden';
  };

  const closeLightbox = () => {
    if (!lightbox) return;
    lightbox.hidden = true;
    document.body.style.overflow = '';
  };

  document.addEventListener('click', (e) => {
    const trigger = e.target.closest('.js-lightbox-trigger');
    if (!trigger) return;
    refreshLightboxTriggers();
    const idx = lightboxItems.indexOf(trigger);
    if (idx !== -1) openLightboxAt(idx);
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Enter' && document.activeElement?.classList.contains('js-lightbox-trigger')) {
      refreshLightboxTriggers();
      const idx = lightboxItems.indexOf(document.activeElement);
      if (idx !== -1) openLightboxAt(idx);
      return;
    }
    if (!lightbox || lightbox.hidden) return;
    if (e.key === 'Escape') closeLightbox();
    if (e.key === 'ArrowRight') openLightboxAt(currentLightboxIndex + 1);
    if (e.key === 'ArrowLeft') openLightboxAt(currentLightboxIndex - 1);
  });

  if (lightboxClose) lightboxClose.addEventListener('click', closeLightbox);
  if (lightboxBackdrop) lightboxBackdrop.addEventListener('click', closeLightbox);
  if (lightboxPrev) lightboxPrev.addEventListener('click', () => openLightboxAt(currentLightboxIndex - 1));
  if (lightboxNext) lightboxNext.addEventListener('click', () => openLightboxAt(currentLightboxIndex + 1));

  // Touch swipe inside lightbox
  if (lightbox) {
    let touchStartX = 0;
    lightbox.addEventListener('touchstart', (e) => {
      touchStartX = e.changedTouches[0].screenX;
    }, { passive: true });
    lightbox.addEventListener('touchend', (e) => {
      const diff = e.changedTouches[0].screenX - touchStartX;
      if (Math.abs(diff) > 48) {
        openLightboxAt(currentLightboxIndex + (diff < 0 ? 1 : -1));
      }
    }, { passive: true });
  }

  // Portfolio Filter + Load More (Desktop) / Full Swipe Deck (Mobile <= 768px)
  const filterBar = document.querySelector('.filter-bar');
  const portfolioItems = Array.from(document.querySelectorAll('.portfolio-item'));
  const portfolioGrid = document.getElementById('portfolioGrid');
  const loadMoreBtn = document.getElementById('portfolioLoadMore');
  const remainingSpan = document.getElementById('portfolioRemaining');

  const isMobileCarousel = () => window.innerWidth <= 768;

  if (filterBar && portfolioItems.length) {
    const PAGE_SIZE = 18;
    let activeCat = filterBar.getAttribute('data-initial-cat') || 'all';
    let visibleLimit = PAGE_SIZE;

    const applyPortfolioFilter = () => {
      const matching = portfolioItems.filter((item) => {
        return activeCat === 'all' || item.getAttribute('data-cat') === activeCat;
      });

      const limit = isMobileCarousel() ? matching.length : visibleLimit;

      portfolioItems.forEach((item) => item.classList.add('is-hidden'));
      matching.slice(0, limit).forEach((item) => item.classList.remove('is-hidden'));

      const remaining = Math.max(0, matching.length - limit);
      if (loadMoreBtn) {
        loadMoreBtn.hidden = remaining === 0;
        if (remainingSpan) remainingSpan.textContent = `+${remaining}`;
      }
      if (portfolioGrid) {
        portfolioGrid.scrollLeft = 0;
        portfolioGrid.dispatchEvent(new Event('ekm:refresh-counter'));
      }
      refreshLightboxTriggers();
    };

    filterBar.querySelectorAll('.filter-btn').forEach((btn) => {
      btn.addEventListener('click', () => {
        activeCat = btn.getAttribute('data-filter') || 'all';
        visibleLimit = PAGE_SIZE;
        filterBar.querySelectorAll('.filter-btn').forEach((b) => {
          b.classList.toggle('is-active', b === btn);
          b.setAttribute('aria-selected', String(b === btn));
        });
        applyPortfolioFilter();
      });
    });

    if (loadMoreBtn) {
      loadMoreBtn.addEventListener('click', () => {
        visibleLimit += PAGE_SIZE;
        applyPortfolioFilter();
      });
    }

    window.addEventListener('resize', applyPortfolioFilter, { passive: true });
    applyPortfolioFilter();
  }

  /* ========================================================================
     8B. MOBILE HORIZONTAL SWIPE CAROUSEL CONTROLS & LIVE COUNTERS
     ======================================================================== */
  document.querySelectorAll('.mobile-swipe-bar[data-swipe-for]').forEach((bar) => {
    const trackId = bar.getAttribute('data-swipe-for');
    const track = trackId ? document.getElementById(trackId) : null;
    if (!track) return;

    const counterEl = bar.querySelector('[data-swipe-counter]');
    const prevBtn = bar.querySelector('[data-swipe-prev]');
    const nextBtn = bar.querySelector('[data-swipe-next]');

    const getVisibleSlides = () => Array.from(track.children).filter(
      (el) => !el.classList.contains('is-hidden')
    );

    const updateCounter = () => {
      const slides = getVisibleSlides();
      const total = slides.length;
      if (!counterEl || total === 0) return;
      const firstWidth = slides[0].getBoundingClientRect().width || 1;
      const step = firstWidth + 14;
      const idx = Math.min(total, Math.max(1, Math.round(track.scrollLeft / step) + 1));
      counterEl.textContent = `${String(idx).padStart(2, '0')} / ${String(total).padStart(2, '0')}`;
    };

    const scrollBySlide = (dir) => {
      const slides = getVisibleSlides();
      if (!slides.length) return;
      const step = (slides[0].getBoundingClientRect().width || 300) + 14;
      track.scrollBy({ left: dir * step, behavior: 'smooth' });
    };

    if (prevBtn) prevBtn.addEventListener('click', () => scrollBySlide(-1));
    if (nextBtn) nextBtn.addEventListener('click', () => scrollBySlide(1));

    let rafLock = false;
    track.addEventListener('scroll', () => {
      if (rafLock) return;
      rafLock = true;
      requestAnimationFrame(() => {
        updateCounter();
        rafLock = false;
      });
    }, { passive: true });

    track.addEventListener('ekm:refresh-counter', updateCounter);
    updateCounter();
  });

  /* ========================================================================
     9. WHATSAPP BOOKING BUILDERS & COPY PHONE
     ======================================================================== */
  const quickBookForm = document.getElementById('quickBookForm');
  if (quickBookForm) {
    quickBookForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const type = document.getElementById('qbType')?.value || 'Event Coverage';
      const coverage = document.getElementById('qbCoverage')?.value || 'Photography + 4K Videography';
      const date = document.getElementById('qbDate')?.value || 'Flexible / To be confirmed';

      const msg = [
        'Hello Event Kraft Media,',
        '',
        'I would like to check availability & get a quote:',
        `• Event Type: ${type}`,
        `• Coverage: ${coverage}`,
        `• Preferred Date: ${date}`,
        '',
        'Please share your available packages. Thank you!'
      ].join('\n');

      window.open(`https://wa.me/${WHATSAPP_NUMBER}?text=${encodeURIComponent(msg)}`, '_blank', 'noopener');
    });
  }

  const bookingBuilderForm = document.getElementById('bookingBuilderForm');
  if (bookingBuilderForm) {
    bookingBuilderForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const name = document.getElementById('bkName')?.value.trim() || 'Client';
      const phone = document.getElementById('bkPhone')?.value.trim() || 'Not provided';
      const eventType = document.getElementById('bkEventType')?.value || 'Event Coverage';
      const date = document.getElementById('bkDate')?.value || 'To be confirmed';
      const venue = document.getElementById('bkVenue')?.value.trim() || 'To be confirmed';
      const notes = document.getElementById('bkNotes')?.value.trim() || 'None';
      const selectedServices = Array.from(
        bookingBuilderForm.querySelectorAll('input[name="services"]:checked')
      ).map((cb) => cb.value);

      const msg = [
        '*NEW BOOKING INQUIRY — EVENT KRAFT MEDIA*',
        '',
        `• Name: ${name}`,
        `• Phone: ${phone}`,
        `• Event Type: ${eventType}`,
        `• Services: ${selectedServices.length ? selectedServices.join(', ') : 'Photography & Videography'}`,
        `• Date: ${date}`,
        `• Venue / Location: ${venue}`,
        `• Notes: ${notes}`
      ].join('\n');

      window.open(`https://wa.me/${WHATSAPP_NUMBER}?text=${encodeURIComponent(msg)}`, '_blank', 'noopener');
    });
  }

  const copyPhoneBtn = document.getElementById('copyPhoneBtn');
  if (copyPhoneBtn) {
    copyPhoneBtn.addEventListener('click', async () => {
      const phone = copyPhoneBtn.getAttribute('data-phone') || '0742508863';
      try {
        await navigator.clipboard.writeText(phone);
        const orig = copyPhoneBtn.textContent;
        copyPhoneBtn.textContent = 'Copied ✓';
        setTimeout(() => { copyPhoneBtn.textContent = orig; }, 2200);
      } catch {
        copyPhoneBtn.textContent = phone;
      }
    });
  }
});
