/**
 * ============================================================================
 * SUDARSHAN RAO CHARITABLE TRUST — Premium Interactive Script
 * ============================================================================
 *
 * Features:
 *   1.  Hero Canvas Particle System
 *   2.  Scroll-triggered Reveal Animations (IntersectionObserver)
 *   3.  Impact Counter Animation
 *   4.  Testimonial Carousel (auto-rotate, swipe, dots, arrows)
 *   5.  Gallery Lightbox (keyboard, navigation, outside-click)
 *   6.  Magnetic Buttons
 *   7.  Smooth Scroll with nav offset
 *   8.  Custom Cursor (dot + outline ring)
 *   9.  Mobile Menu (hamburger toggle, body-lock)
 *  10.  Parallax Elements
 *  11.  Navbar Scroll Behaviour
 *  12.  Contact / Volunteer Form Handling
 *  13.  Hero Gradient Orb Animation
 *
 * Pure vanilla JS · No dependencies · GPU-accelerated transforms only
 * ============================================================================
 */

document.addEventListener('DOMContentLoaded', () => {
  'use strict';

  /* -----------------------------------------------------------------------
   * 0. UTILITY HELPERS
   * --------------------------------------------------------------------- */

  /** Linear interpolation */
  const lerp = (start, end, factor) => start + (end - start) * factor;

  /** Clamp a value between min and max */
  const clamp = (val, min, max) => Math.min(Math.max(val, min), max);

  /** Format a number with comma separators (e.g. 12345 → "12,345") */
  const formatNumber = (n) => {
    return Math.floor(n).toLocaleString('en-IN');
  };

  /** Ease-out cubic t³ deceleration */
  const easeOutCubic = (t) => 1 - Math.pow(1 - t, 3);

  /** Check if we are on a "desktop" viewport */
  const isDesktop = () => window.innerWidth >= 1024;

  /** Debounce helper */
  const debounce = (fn, ms = 100) => {
    let timer;
    return (...args) => {
      clearTimeout(timer);
      timer = setTimeout(() => fn.apply(null, args), ms);
    };
  };

  /* -----------------------------------------------------------------------
   * 1. HERO CANVAS — FLOATING PARTICLE SYSTEM
   * --------------------------------------------------------------------- */

  const initParticleSystem = () => {
    const canvas = document.getElementById('hero-canvas');
    if (!canvas) return null;

    const ctx = canvas.getContext('2d');
    let particles = [];
    let animationId = null;
    let width, height;

    /** Resize canvas to fill its parent container */
    const resize = () => {
      const parent = canvas.parentElement || document.body;
      width = canvas.width = parent.offsetWidth || window.innerWidth;
      height = canvas.height = parent.offsetHeight || window.innerHeight;
    };

    /** Colour palette for the particles */
    const COLORS = [
      'rgba(212, 175, 55, 0.3)',   // gold
      'rgba(27, 67, 50, 0.2)',     // emerald
      'rgba(255, 255, 255, 0.5)',  // white
    ];

    const PARTICLE_COUNT = 60;

    /** Create a single particle with randomised properties */
    const createParticle = (randomY = true) => ({
      x: Math.random() * width,
      y: randomY ? Math.random() * height : height + Math.random() * 40,
      radius: 1 + Math.random() * 2,
      color: COLORS[Math.floor(Math.random() * COLORS.length)],
      speedY: -(0.15 + Math.random() * 0.35),           // drift upward
      speedX: (Math.random() - 0.5) * 0.3,              // gentle horizontal sway
      opacity: 0.3 + Math.random() * 0.7,
      sineOffset: Math.random() * Math.PI * 2,
      sineAmplitude: 0.2 + Math.random() * 0.4,
      sineFrequency: 0.005 + Math.random() * 0.01,
    });

    /** Seed the initial particle pool */
    const seed = () => {
      particles = [];
      for (let i = 0; i < PARTICLE_COUNT; i++) {
        particles.push(createParticle(true));
      }
    };

    /** Animation loop */
    let tick = 0;
    const animate = () => {
      ctx.clearRect(0, 0, width, height);
      tick++;

      for (let i = 0; i < particles.length; i++) {
        const p = particles[i];

        /* Sine-wave horizontal wobble for ethereal motion */
        p.x += p.speedX + Math.sin(tick * p.sineFrequency + p.sineOffset) * p.sineAmplitude;
        p.y += p.speedY;

        /* Recycle particles that drift off-screen */
        if (p.y < -10 || p.x < -10 || p.x > width + 10) {
          particles[i] = createParticle(false);
          particles[i].y = height + 10;
          continue;
        }

        /* Draw the particle */
        ctx.beginPath();
        ctx.arc(p.x, p.y, p.radius, 0, Math.PI * 2);
        ctx.fillStyle = p.color;
        ctx.globalAlpha = p.opacity;
        ctx.fill();
      }

      ctx.globalAlpha = 1;
      animationId = requestAnimationFrame(animate);
    };

    /* Boot the particle system */
    resize();
    seed();
    animate();

    /* Handle window resize — re-seed on dimension change */
    const onResize = debounce(() => {
      resize();
      seed();
    }, 200);
    window.addEventListener('resize', onResize);

    /* Return a cleanup handle */
    return {
      destroy: () => {
        cancelAnimationFrame(animationId);
        window.removeEventListener('resize', onResize);
      },
    };
  };

  /* -----------------------------------------------------------------------
   * 2. SCROLL-TRIGGERED REVEAL ANIMATIONS  ([data-animate])
   *
   * Supported values:  fade-up, fade-left, fade-right, scale-up, fade-in
   * Optional delay:    data-delay="200"  (in ms)
   * --------------------------------------------------------------------- */

  const initScrollAnimations = () => {
    const elements = document.querySelectorAll('[data-animate]');
    if (!elements.length) return null;

    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            const el = entry.target;
            const delay = parseInt(el.getAttribute('data-delay'), 10) || 0;

            /* Apply transition-delay from the data attribute */
            if (delay > 0) {
              el.style.transitionDelay = `${delay}ms`;
            }

            /* Add the visibility class — CSS handles the actual transition */
            el.classList.add('is-visible');

            /* Only animate once — unobserve after triggering */
            observer.unobserve(el);
          }
        });
      },
      { threshold: 0.15 }
    );

    elements.forEach((el) => observer.observe(el));

    return {
      destroy: () => observer.disconnect(),
    };
  };

  /* -----------------------------------------------------------------------
   * 3. IMPACT COUNTER ANIMATION
   *
   * Elements:  .impact__card-number[data-count="NUMBER"]
   * Trigger:   when #impact enters viewport
   * Duration:  2500 ms with ease-out
   * Format:    comma-separated with "+" suffix
   * --------------------------------------------------------------------- */

  const initCounterAnimation = () => {
    const counters = document.querySelectorAll('.impact__card-number[data-count]');
    if (!counters.length) return null;

    let animated = false;
    const DURATION = 2500; // ms

    /** Animate all counters from 0 to their target */
    const animateCounters = () => {
      if (animated) return;
      animated = true;

      counters.forEach((el) => {
        const target = parseInt(el.getAttribute('data-count'), 10) || 0;
        const start = performance.now();

        const step = (now) => {
          const elapsed = now - start;
          const progress = Math.min(elapsed / DURATION, 1);
          const value = Math.floor(easeOutCubic(progress) * target);

          el.textContent = formatNumber(value) + '+';

          if (progress < 1) {
            requestAnimationFrame(step);
          } else {
            /* Ensure the final value is exact */
            el.textContent = formatNumber(target) + '+';
          }
        };

        requestAnimationFrame(step);
      });
    };

    /* Observe the #impact section */
    const section = document.getElementById('impact');
    if (!section) return null;

    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            animateCounters();
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.2 }
    );

    observer.observe(section);

    return {
      destroy: () => observer.disconnect(),
    };
  };

  /* -----------------------------------------------------------------------
   * 4. TESTIMONIAL CAROUSEL
   *
   * Structure:
   *   .testimonials__carousel  (container)
   *     .testimonial__card     (each slide)
   *   .testimonials__dot       (dot indicators)
   *   .testimonials__prev/next (arrow buttons)
   *
   * Auto-rotates every 6 s, pauses on hover, supports touch swipe.
   * --------------------------------------------------------------------- */

  const initTestimonialCarousel = () => {
    const carousel = document.querySelector('.testimonials__carousel');
    if (!carousel) return null;

    const cards = Array.from(carousel.querySelectorAll('.testimonial__card'));
    const dots = Array.from(document.querySelectorAll('.testimonials__dot'));
    const prevBtn = document.querySelector('.testimonials__prev');
    const nextBtn = document.querySelector('.testimonials__next');

    if (!cards.length) return null;

    let current = 0;
    let autoplayTimer = null;
    const AUTO_INTERVAL = 6000; // 6 seconds

    /**
     * Transition to the slide at the given index.
     * Cards are positioned via translateX; only the active card has opacity 1.
     */
    const goTo = (index) => {
      /* Wrap-around logic */
      if (index < 0) index = cards.length - 1;
      if (index >= cards.length) index = 0;

      cards.forEach((card, i) => {
        /* Slide every card by the offset from the active index */
        card.style.transform = `translateX(${(i - index) * 100}%)`;
        card.style.opacity = i === index ? '1' : '0';
        card.style.pointerEvents = i === index ? 'auto' : 'none';
        card.style.position = i === index ? 'relative' : 'absolute';
      });

      /* Update dot indicators */
      dots.forEach((dot, i) => {
        dot.classList.toggle('testimonials__dot--active', i === index);
      });

      current = index;
    };

    /** Start auto-rotation timer */
    const startAutoplay = () => {
      stopAutoplay();
      autoplayTimer = setInterval(() => goTo(current + 1), AUTO_INTERVAL);
    };

    /** Stop auto-rotation timer */
    const stopAutoplay = () => {
      if (autoplayTimer) {
        clearInterval(autoplayTimer);
        autoplayTimer = null;
      }
    };

    /* Arrow button events */
    if (prevBtn) {
      prevBtn.addEventListener('click', () => {
        goTo(current - 1);
        startAutoplay();
      });
    }
    if (nextBtn) {
      nextBtn.addEventListener('click', () => {
        goTo(current + 1);
        startAutoplay();
      });
    }

    /* Dot click events */
    dots.forEach((dot, i) => {
      dot.addEventListener('click', () => {
        goTo(i);
        startAutoplay();
      });
    });

    /* Pause autoplay on hover, resume on leave */
    carousel.addEventListener('mouseenter', stopAutoplay);
    carousel.addEventListener('mouseleave', startAutoplay);

    /* Touch / swipe support for mobile */
    let touchStartX = 0;
    let touchEndX = 0;

    carousel.addEventListener(
      'touchstart',
      (e) => {
        touchStartX = e.changedTouches[0].screenX;
        stopAutoplay();
      },
      { passive: true }
    );

    carousel.addEventListener(
      'touchend',
      (e) => {
        touchEndX = e.changedTouches[0].screenX;
        const diff = touchStartX - touchEndX;
        if (Math.abs(diff) > 50) {
          diff > 0 ? goTo(current + 1) : goTo(current - 1);
        }
        startAutoplay();
      },
      { passive: true }
    );

    /* Initialise to the first slide and start auto-rotation */
    goTo(0);
    startAutoplay();

    return {
      destroy: () => {
        stopAutoplay();
      },
    };
  };

  /* -----------------------------------------------------------------------
   * 5. GALLERY LIGHTBOX
   *
   * Click .gallery__item → open .lightbox overlay
   * Navigate with .lightbox__prev / .lightbox__next or keyboard arrows
   * Close with .lightbox__close, Escape key, or clicking backdrop
   * Body scroll locked while lightbox is open
   * --------------------------------------------------------------------- */

  const initGalleryLightbox = () => {
    const items = Array.from(document.querySelectorAll('.gallery__item'));
    const lightbox = document.querySelector('.lightbox');
    if (!items.length || !lightbox) return null;

    const lightboxImage = lightbox.querySelector('.lightbox__image');
    const closeBtn = lightbox.querySelector('.lightbox__close');
    const prevBtn = lightbox.querySelector('.lightbox__prev');
    const nextBtn = lightbox.querySelector('.lightbox__next');

    let currentIndex = 0;

    /**
     * Extract the image source from a gallery item.
     * Checks for an <img> child first, then falls back to background-image.
     */
    const getSrc = (item) => {
      const img = item.querySelector('img');
      if (img) return img.getAttribute('src') || '';
      const bg = getComputedStyle(item).backgroundImage;
      if (bg && bg !== 'none') {
        return bg.replace(/url\(["']?/, '').replace(/["']?\)/, '');
      }
      return '';
    };

    /** Pre-compute all image sources */
    const sources = items.map(getSrc);

    /** Display the image at the given index in the lightbox */
    const showImage = (index) => {
      currentIndex = (index + sources.length) % sources.length;
      if (lightboxImage) {
        lightboxImage.setAttribute('src', sources[currentIndex]);
        lightboxImage.setAttribute('alt', `Gallery image ${currentIndex + 1}`);
      }
    };

    /** Open the lightbox at a specific gallery item index */
    const open = (index) => {
      showImage(index);
      lightbox.classList.add('lightbox--active');
      document.body.style.overflow = 'hidden';
    };

    /** Close the lightbox */
    const close = () => {
      lightbox.classList.remove('lightbox--active');
      document.body.style.overflow = '';
    };

    /** Navigate forward or backward */
    const navigate = (direction) => {
      showImage(currentIndex + direction);
    };

    /* Bind click handlers to each gallery item */
    items.forEach((item, i) => {
      item.style.cursor = 'pointer';
      item.addEventListener('click', () => open(i));
    });

    /* Close button */
    if (closeBtn) closeBtn.addEventListener('click', close);

    /* Navigation buttons */
    if (prevBtn) prevBtn.addEventListener('click', () => navigate(-1));
    if (nextBtn) nextBtn.addEventListener('click', () => navigate(1));

    /* Click outside the image (on the backdrop) to close */
    lightbox.addEventListener('click', (e) => {
      if (e.target === lightbox) close();
    });

    /* Keyboard navigation */
    const onKey = (e) => {
      if (!lightbox.classList.contains('lightbox--active')) return;
      switch (e.key) {
        case 'Escape':
          close();
          break;
        case 'ArrowLeft':
          navigate(-1);
          break;
        case 'ArrowRight':
          navigate(1);
          break;
      }
    };
    document.addEventListener('keydown', onKey);

    return {
      destroy: () => {
        document.removeEventListener('keydown', onKey);
      },
    };
  };

  /* -----------------------------------------------------------------------
   * 6. MAGNETIC BUTTONS
   *
   * Elements with .magnetic-btn translate slightly toward the cursor
   * when it is within a 100 px radius (max 8 px displacement).
   * Transition smoothly back on mouse leave.
   * --------------------------------------------------------------------- */

  const initMagneticButtons = () => {
    const buttons = document.querySelectorAll('.magnetic-btn');
    if (!buttons.length) return null;

    const MAX_PULL = 8;    // max translation in px
    const RADIUS = 100;    // activation radius in px

    const handlers = [];

    buttons.forEach((btn) => {
      const onMove = (e) => {
        const rect = btn.getBoundingClientRect();
        const cx = rect.left + rect.width / 2;
        const cy = rect.top + rect.height / 2;
        const dx = e.clientX - cx;
        const dy = e.clientY - cy;
        const dist = Math.sqrt(dx * dx + dy * dy);

        if (dist < RADIUS) {
          /* Strength falls off linearly: 1 at centre → 0 at RADIUS edge */
          const pull = 1 - dist / RADIUS;
          const tx = clamp(dx * pull * 0.25, -MAX_PULL, MAX_PULL);
          const ty = clamp(dy * pull * 0.25, -MAX_PULL, MAX_PULL);
          btn.style.transform = `translate(${tx}px, ${ty}px)`;
          btn.style.transition = 'transform 0.15s ease-out';
        }
      };

      const onLeave = () => {
        btn.style.transform = 'translate(0, 0)';
        btn.style.transition = 'transform 0.3s ease-out';
      };

      btn.addEventListener('mousemove', onMove);
      btn.addEventListener('mouseleave', onLeave);
      handlers.push({ btn, onMove, onLeave });
    });

    return {
      destroy: () => {
        handlers.forEach(({ btn, onMove, onLeave }) => {
          btn.removeEventListener('mousemove', onMove);
          btn.removeEventListener('mouseleave', onLeave);
        });
      },
    };
  };

  /* -----------------------------------------------------------------------
   * 7. SMOOTH SCROLL (anchor links with fixed-nav offset)
   *
   * All a[href^="#"] links scroll smoothly to their target.
   * An 80 px offset accounts for the fixed navigation bar.
   * --------------------------------------------------------------------- */

  const initSmoothScroll = () => {
    const NAV_HEIGHT = 80;
    const links = document.querySelectorAll('a[href^="#"]');
    if (!links.length) return null;

    const onClick = (e) => {
      const href = e.currentTarget.getAttribute('href');
      if (!href || href === '#') return;

      const target = document.querySelector(href);
      if (!target) return;

      e.preventDefault();

      const top = target.getBoundingClientRect().top + window.pageYOffset - NAV_HEIGHT;

      window.scrollTo({
        top,
        behavior: 'smooth',
      });
    };

    links.forEach((link) => link.addEventListener('click', onClick));

    return {
      destroy: () => {
        links.forEach((link) => link.removeEventListener('click', onClick));
      },
    };
  };

  /* -----------------------------------------------------------------------
   * 8. CUSTOM CURSOR (dot + outline ring)
   *
   * .cursor-dot      — 8 px dot, follows cursor precisely
   * .cursor-outline  — 36 px ring, follows with slight delay (lerp 0.15)
   * Scales up on hover over interactive elements.
   * Hidden on mobile (< 1024 px).
   * --------------------------------------------------------------------- */

  const initCustomCursor = () => {
    /* Skip on non-desktop viewports */
    if (!isDesktop()) return null;

    const dot = document.querySelector('.cursor-dot');
    const outline = document.querySelector('.cursor-outline');
    if (!dot || !outline) return null;

    let mouseX = -100;
    let mouseY = -100;
    let outlineX = -100;
    let outlineY = -100;
    let rafId = null;

    const LERP_FACTOR = 0.15;

    /** Selectors for elements that trigger the "hover scale" effect */
    const INTERACTABLES =
      'a, button, .gallery__item, .magnetic-btn, input, textarea, select, ' +
      '.nav__toggle, .testimonials__prev, .testimonials__next, .testimonials__dot, ' +
      '.lightbox__close, .lightbox__prev, .lightbox__next';

    /* Track raw mouse position */
    const onMouseMove = (e) => {
      mouseX = e.clientX;
      mouseY = e.clientY;
    };

    /* Scale up outline on interactive hover */
    const onMouseEnterInteractive = () => {
      outline.style.transform = 'translate(-50%, -50%) scale(1.6)';
      outline.style.borderColor = 'rgba(212, 175, 55, 0.6)';
      dot.style.transform = 'translate(-50%, -50%) scale(0.5)';
    };

    const onMouseLeaveInteractive = () => {
      outline.style.transform = 'translate(-50%, -50%) scale(1)';
      outline.style.borderColor = '';
      dot.style.transform = 'translate(-50%, -50%) scale(1)';
    };

    /* Bind hover events to all interactive elements */
    const interactables = document.querySelectorAll(INTERACTABLES);
    interactables.forEach((el) => {
      el.addEventListener('mouseenter', onMouseEnterInteractive);
      el.addEventListener('mouseleave', onMouseLeaveInteractive);
    });

    /**
     * Render loop:
     *   – dot follows the cursor instantly
     *   – outline follows with a lerp delay for a smooth trailing effect
     */
    const animate = () => {
      outlineX = lerp(outlineX, mouseX, LERP_FACTOR);
      outlineY = lerp(outlineY, mouseY, LERP_FACTOR);

      dot.style.left = `${mouseX}px`;
      dot.style.top = `${mouseY}px`;
      outline.style.left = `${outlineX}px`;
      outline.style.top = `${outlineY}px`;

      rafId = requestAnimationFrame(animate);
    };

    /* Show / hide when mouse enters / leaves the page */
    const showCursor = () => {
      dot.style.opacity = '1';
      outline.style.opacity = '1';
    };
    const hideCursor = () => {
      dot.style.opacity = '0';
      outline.style.opacity = '0';
    };

    document.addEventListener('mousemove', onMouseMove);
    document.addEventListener('mouseenter', showCursor);
    document.addEventListener('mouseleave', hideCursor);

    animate();

    /* Handle resize — disable cursor if viewport shrinks below desktop */
    const onResize = debounce(() => {
      if (!isDesktop()) {
        cancelAnimationFrame(rafId);
        hideCursor();
      }
    }, 200);
    window.addEventListener('resize', onResize);

    return {
      destroy: () => {
        cancelAnimationFrame(rafId);
        document.removeEventListener('mousemove', onMouseMove);
        document.removeEventListener('mouseenter', showCursor);
        document.removeEventListener('mouseleave', hideCursor);
        window.removeEventListener('resize', onResize);
        interactables.forEach((el) => {
          el.removeEventListener('mouseenter', onMouseEnterInteractive);
          el.removeEventListener('mouseleave', onMouseLeaveInteractive);
        });
      },
    };
  };

  /* -----------------------------------------------------------------------
   * 9. MOBILE MENU (hamburger toggle + body-lock)
   *
   * .nav__toggle toggles .nav__menu--active on .nav__menu
   * .nav__toggle receives .active for hamburger → X animation
   * Clicking any .nav__link closes the menu
   * Body scroll is locked while menu is open
   * --------------------------------------------------------------------- */

  const initMobileMenu = () => {
    const toggle = document.querySelector('.nav__toggle');
    const menu = document.querySelector('.nav__menu');
    if (!toggle || !menu) return null;

    const navLinks = menu.querySelectorAll('.nav__link');

    /** Open the mobile menu */
    const openMenu = () => {
      menu.classList.add('nav__menu--active');
      toggle.classList.add('active');
      document.body.style.overflow = 'hidden';
    };

    /** Close the mobile menu */
    const closeMenu = () => {
      menu.classList.remove('nav__menu--active');
      toggle.classList.remove('active');
      document.body.style.overflow = '';
    };

    /** Toggle between open / closed */
    const toggleMenu = () => {
      menu.classList.contains('nav__menu--active') ? closeMenu() : openMenu();
    };

    toggle.addEventListener('click', toggleMenu);

    /* Close menu when any nav link is clicked (after scroll starts) */
    navLinks.forEach((link) => {
      link.addEventListener('click', closeMenu);
    });

    /* Close menu on Escape key */
    const onKey = (e) => {
      if (e.key === 'Escape' && menu.classList.contains('nav__menu--active')) {
        closeMenu();
      }
    };
    document.addEventListener('keydown', onKey);

    return {
      destroy: () => {
        toggle.removeEventListener('click', toggleMenu);
        navLinks.forEach((link) => link.removeEventListener('click', closeMenu));
        document.removeEventListener('keydown', onKey);
      },
    };
  };

  /* -----------------------------------------------------------------------
   * 10. PARALLAX ELEMENTS  ([data-parallax])
   *
   * On scroll, translates Y by  scrollPosition × data-parallax value.
   *   data-parallax="0.1"  → slow
   *   data-parallax="0.3"  → medium
   * Desktop only (≥ 1024 px).  Uses requestAnimationFrame for 60 fps.
   * --------------------------------------------------------------------- */

  const initParallax = () => {
    const elements = document.querySelectorAll('[data-parallax]');
    if (!elements.length) return null;

    let rafId = null;
    let ticking = false;

    /** Calculate and apply parallax offsets */
    const update = () => {
      if (!isDesktop()) {
        /* Reset transforms on mobile so layout is not disrupted */
        elements.forEach((el) => {
          el.style.transform = '';
        });
        ticking = false;
        return;
      }

      const scrollY = window.pageYOffset;

      elements.forEach((el) => {
        const speed = parseFloat(el.getAttribute('data-parallax')) || 0.1;
        const rect = el.getBoundingClientRect();
        const offsetTop = rect.top + scrollY;

        /* Only compute for elements that are near the viewport */
        if (
          scrollY + window.innerHeight > offsetTop - 200 &&
          scrollY < offsetTop + rect.height + 200
        ) {
          const yOffset = (scrollY - offsetTop) * speed;
          el.style.transform = `translate3d(0, ${yOffset}px, 0)`;
        }
      });

      ticking = false;
    };

    /** Throttle scroll events to one rAF per frame */
    const onScroll = () => {
      if (!ticking) {
        rafId = requestAnimationFrame(update);
        ticking = true;
      }
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    update(); // set initial positions

    return {
      destroy: () => {
        cancelAnimationFrame(rafId);
        window.removeEventListener('scroll', onScroll);
      },
    };
  };

  /* -----------------------------------------------------------------------
   * 11. NAVBAR SCROLL BEHAVIOUR (.nav--scrolled)
   *
   * > 80 px scroll  →  add .nav--scrolled  (white bg + shadow via CSS)
   * ≤ 80 px scroll  →  remove .nav--scrolled (transparent bg)
   * --------------------------------------------------------------------- */

  const initNavbarScroll = () => {
    const nav = document.querySelector('.nav');
    if (!nav) return null;

    const SCROLL_THRESHOLD = 80;
    const hasDarkHeader = document.querySelector('.page-banner') || document.querySelector('.hero__bg');

    const update = () => {
      if (!hasDarkHeader || window.pageYOffset > SCROLL_THRESHOLD) {
        nav.classList.add('nav--scrolled');
      } else {
        nav.classList.remove('nav--scrolled');
      }
    };

    window.addEventListener('scroll', update, { passive: true });
    update(); // set initial state on load

    return {
      destroy: () => window.removeEventListener('scroll', update),
    };
  };

  /* -----------------------------------------------------------------------
   * 12. FORM HANDLING (.contact__form, .volunteer__form)
   *
   * On submit:
   *   1. Prevent default
   *   2. Validate with HTML5 constraint API
   *   3. Temporarily hide form fields
   *   4. Show "Thank you" success message
   *   5. Restore form after 5 seconds
   * --------------------------------------------------------------------- */

  const initFormHandling = () => {
    const forms = document.querySelectorAll('.contact__form, .volunteer__form');
    if (!forms.length) return null;

    const handlers = [];

    forms.forEach((form) => {
      const onSubmit = (e) => {
        e.preventDefault();

        /* Run built-in HTML5 validation */
        if (!form.checkValidity()) {
          form.reportValidity();
          return;
        }

        /* Mark form as succeeded */
        form.classList.add('form--success');

        /* Create the success message element (re-use if it already exists) */
        let msg = form.querySelector('.form__success-message');
        if (!msg) {
          msg = document.createElement('div');
          msg.className = 'form__success-message';
          msg.setAttribute('role', 'alert');
          msg.innerHTML = `
            <div style="text-align:center;padding:2rem 1rem;">
              <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48"
                   viewBox="0 0 24 24" fill="none" stroke="#1b4332" stroke-width="2"
                   stroke-linecap="round" stroke-linejoin="round"
                   style="margin-bottom:0.75rem;">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                <polyline points="22 4 12 14.01 9 11.01"/>
              </svg>
              <h3 style="color:#1b4332;margin:0 0 0.5rem;">Thank You!</h3>
              <p style="color:#555;margin:0;">Your message has been received.<br>We will get back to you soon.</p>
            </div>
          `;
          form.appendChild(msg);
        }

        msg.style.display = 'block';
        msg.style.opacity = '0';
        msg.style.transition = 'opacity 0.5s ease';

        /* Temporarily hide all form field groups */
        const fieldGroups = form.querySelectorAll(
          'fieldset, .form__group, .form__row, .contact__form-group, .volunteer__form-group'
        );
        fieldGroups.forEach((fg) => {
          fg.style.display = 'none';
        });

        /* Hide individual form elements (inputs, buttons, labels) */
        Array.from(form.elements).forEach((el) => {
          if (el.tagName !== 'FIELDSET') {
            el.style.display = 'none';
          }
        });

        /* Fade in the success message */
        requestAnimationFrame(() => {
          msg.style.opacity = '1';
        });

        /* Restore form after 5 seconds */
        setTimeout(() => {
          form.classList.remove('form--success');
          msg.style.display = 'none';

          fieldGroups.forEach((fg) => {
            fg.style.display = '';
          });

          Array.from(form.elements).forEach((el) => {
            el.style.display = '';
          });

          form.reset();
        }, 5000);
      };

      form.addEventListener('submit', onSubmit);
      handlers.push({ form, onSubmit });
    });

    return {
      destroy: () => {
        handlers.forEach(({ form, onSubmit }) => {
          form.removeEventListener('submit', onSubmit);
        });
      },
    };
  };

  /* -----------------------------------------------------------------------
   * 13. HERO GRADIENT ORB ANIMATION (.hero__gradient-orb)
   *
   * Each orb slowly floats in a unique sine-wave pattern using
   * requestAnimationFrame. Creates a subtle, organic breathing motion.
   * --------------------------------------------------------------------- */

  const initGradientOrbs = () => {
    const orbs = document.querySelectorAll('.hero__gradient-orb');
    if (!orbs.length) return null;

    let rafId = null;
    const startTime = performance.now();

    /* Pre-compute unique motion parameters for each orb */
    const orbData = Array.from(orbs).map((orb, i) => ({
      el: orb,
      phaseX: (i * Math.PI) / orbs.length,
      phaseY: (i * Math.PI * 0.7) / orbs.length + 1,
      amplitudeX: 15 + i * 8,       // horizontal range in px
      amplitudeY: 10 + i * 6,       // vertical range in px
      speedX: 0.0004 + i * 0.00015, // horizontal frequency
      speedY: 0.0005 + i * 0.0001,  // vertical frequency
    }));

    /** Render loop — update each orb's transform */
    const animate = (now) => {
      const elapsed = now - startTime;

      orbData.forEach((data) => {
        const tx = Math.sin(elapsed * data.speedX + data.phaseX) * data.amplitudeX;
        const ty = Math.cos(elapsed * data.speedY + data.phaseY) * data.amplitudeY;
        data.el.style.transform = `translate3d(${tx}px, ${ty}px, 0)`;
      });

      rafId = requestAnimationFrame(animate);
    };

    rafId = requestAnimationFrame(animate);

    return {
      destroy: () => cancelAnimationFrame(rafId),
    };
  };

  /* -----------------------------------------------------------------------
   * 14. HERO BACKGROUND SLIDER
   * --------------------------------------------------------------------- */
  const initHeroSlider = () => {
    const slides = document.querySelectorAll('.hero__slide');
    if (!slides.length) return null;

    let currentIndex = 0;
    let timer;

    const showNextSlide = () => {
      slides[currentIndex].classList.remove('hero__slide--active');
      currentIndex = (currentIndex + 1) % slides.length;
      slides[currentIndex].classList.add('hero__slide--active');
    };

    timer = setInterval(showNextSlide, 5000);

    return {
      destroy: () => clearInterval(timer),
    };
  };

  /* =====================================================================
   * BOOT — Initialise every module and collect cleanup handles
   * =================================================================== */

  const cleanupHandles = [
    initParticleSystem(),
    initScrollAnimations(),
    initCounterAnimation(),
    initTestimonialCarousel(),
    initGalleryLightbox(),
    initMagneticButtons(),
    initSmoothScroll(),
    initCustomCursor(),
    initMobileMenu(),
    initParallax(),
    initNavbarScroll(),
    initFormHandling(),
    initGradientOrbs(),
    initHeroSlider(),
  ].filter(Boolean);

  /* =====================================================================
   * CLEANUP — Tear down all modules when the page unloads
   * =================================================================== */

  window.addEventListener('beforeunload', () => {
    cleanupHandles.forEach((handle) => {
      if (handle && typeof handle.destroy === 'function') {
        handle.destroy();
      }
    });
  });
});
