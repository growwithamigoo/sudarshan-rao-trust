const fs = require('fs');
const path = require('path');

const cssPath = path.join('C:/Users/welcome/sudarshanraotrust', 'styles.css');

const finalMobileCSS = `
/* =====================================================================
   FINAL SITE-WIDE MOBILE PERFECTION OVERRIDES
   ===================================================================== */
@media (max-width: 768px) {
  /* ── 1. Bulletproof 1-Column Stacking ── */
  /* Force all multi-column layouts into a sleek vertical stack */
  .hero__content,
  .hero__stats,
  .impact__grid,
  .vision__pillars,
  .bento-grid,
  .about__grid,
  .about__values,
  .founder__grid,
  .gallery__grid,
  .volunteer__grid,
  .contact__grid,
  .footer__grid,
  .donation__cards {
    grid-template-columns: 1fr !important;
  }

  /* ── 2. Gallery & Image Fixes ── */
  /* Ensure gallery images have a fixed, beautiful height on mobile */
  .gallery__grid {
    grid-auto-rows: 250px !important;
  }

  /* ── 3. Footer Polish ── */
  /* Stack the footer cleanly */
  .footer__bottom {
    flex-direction: column !important;
    text-align: center !important;
    gap: 16px !important;
  }
  
  .footer__newsletter-form {
    flex-direction: column !important;
    width: 100% !important;
  }
  
  .footer__newsletter-btn {
    width: 100% !important;
  }
  
  .footer__social {
    justify-content: flex-start !important;
  }

  /* ── 4. Forms & Forms Elements ── */
  .form__row {
    grid-template-columns: 1fr !important;
  }
}

/* Ensure ultra-small screens (like iPhone SE) get even tighter padding */
@media (max-width: 480px) {
  .page-banner {
    height: 250px !important;
  }
  .section-title {
    font-size: 28px !important;
  }
}
`;

fs.appendFileSync(cssPath, finalMobileCSS, 'utf8');
console.log('Successfully applied final mobile perfection CSS to styles.css.');
