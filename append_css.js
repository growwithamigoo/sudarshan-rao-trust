const fs = require('fs');
const path = require('path');

const cssPath = path.join('C:/Users/welcome/sudarshanraotrust', 'styles.css');

const cssToAppend = `
/* =====================================================================
   PREMIUM MOBILE & ICON OVERRIDES (Appended for precision)
   ===================================================================== */

/* ── Icon Sizing & Centering ── */
.vision__pillar-icon, 
.bento-card__icon, 
.about__value-icon {
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
}

.vision__pillar-icon svg, 
.bento-card__icon svg, 
.about__value-icon svg {
  width: 28px !important;
  height: 28px !important;
  stroke-width: 1.5 !important;
  stroke: currentColor;
}

.vision__pillar-icon svg { color: var(--emerald); }
.about__value-icon svg { color: var(--charcoal); }
/* bento-card colors inherit beautifully based on their backgrounds already if currentColor is used */

/* ── Mobile Layout Tightening ── */
@media (max-width: 768px) {
  /* Tighten all major grids to prevent scattered look */
  .vision__pillars,
  .bento-grid,
  .founder__grid,
  .impact__grid,
  .gallery__grid,
  .volunteer__grid,
  .contact__grid,
  .footer__grid {
    gap: 24px !important;
  }
  
  /* Slightly more breathing room for timeline on mobile */
  .timeline__content {
    margin-bottom: 24px !important;
  }

  /* Shrink large titles that cause awkward wrapping */
  .section-title {
    font-size: clamp(28px, 6vw, 36px) !important;
    line-height: 1.15 !important;
    margin-bottom: 12px !important;
  }
  
  .section-subtitle {
    font-size: 15px !important;
    margin-bottom: 32px !important;
  }

  /* Ensure containers aren't overly squished */
  .container {
    padding: 0 20px !important;
  }
  
  /* Banners */
  .page-banner {
    height: clamp(300px, 40vh, 400px) !important;
  }
  
  .page-banner__title {
    font-size: clamp(28px, 6vw, 40px) !important;
  }
}
`;

fs.appendFileSync(cssPath, cssToAppend, 'utf8');
console.log('Appended mobile overrides to styles.css');
