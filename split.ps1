$html = Get-Content -Path "C:\Users\welcome\sudarshanraotrust\index.html" -Raw

$navbar = @"
  <!-- ═══════════════ NAVIGATION ═══════════════ -->
  <nav class="nav" id="navbar" role="navigation" aria-label="Main navigation">
    <div class="nav__container">
      <a href="index.html" class="nav__logo" aria-label="Sudarshan Rao Charitable Trust - Home">
        <span class="nav__logo-icon" aria-hidden="true">SR</span>
        <span class="nav__logo-text">
          <span class="nav__logo-name">Sudarshan Rao</span>
          <span class="nav__logo-sub">Charitable Trust</span>
        </span>
      </a>

      <div class="nav__menu" id="nav-menu" role="menubar">
        <a href="index.html" class="nav__link" role="menuitem">Home</a>
        <a href="about.html" class="nav__link" role="menuitem">About</a>
        <a href="founder.html" class="nav__link" role="menuitem">Founder</a>
        <a href="initiatives.html" class="nav__link" role="menuitem">Initiatives</a>
        <a href="gallery.html" class="nav__link" role="menuitem">Gallery</a>
        <a href="events.html" class="nav__link" role="menuitem">Events</a>
        <a href="contact.html" class="nav__link" role="menuitem">Contact</a>
        <a href="donate.html" class="nav__cta magnetic-btn" role="menuitem">Donate</a>
      </div>

      <button class="nav__toggle" id="nav-toggle" aria-label="Toggle navigation menu" aria-expanded="false">
        <span class="nav__toggle-bar"></span>
        <span class="nav__toggle-bar"></span>
        <span class="nav__toggle-bar"></span>
      </button>
    </div>
    <div class="nav__overlay" id="nav-overlay"></div>
  </nav>
"@

$html = $html -replace '(?s)<!-- ═══════════════ NAVIGATION ═══════════════ -->.*?</nav>', $navbar

$footer = @"
  <!-- ═══════════════ FOOTER ═══════════════ -->
  <footer class="footer" role="contentinfo">
    <div class="container container--wide">
      <div class="footer__grid">
        <div class="footer__col">
          <h3 class="footer__brand-name">Sudarshan Rao Charitable Trust</h3>
          <p class="footer__brand-text">Empowering communities, transforming lives, and building a future rooted in compassion, dignity, and equal opportunity for all.</p>
          <div class="footer__social">
            <a href="#" class="footer__social-icon" aria-label="Facebook" title="Facebook">𝕏</a>
            <a href="#" class="footer__social-icon" aria-label="Instagram" title="Instagram">📷</a>
            <a href="#" class="footer__social-icon" aria-label="Twitter" title="Twitter">🐦</a>
            <a href="#" class="footer__social-icon" aria-label="LinkedIn" title="LinkedIn">in</a>
            <a href="#" class="footer__social-icon" aria-label="YouTube" title="YouTube">▶</a>
          </div>
        </div>

        <div class="footer__col">
          <h4 class="footer__title">Quick Links</h4>
          <nav class="footer__links" aria-label="Footer navigation">
            <a href="about.html" class="footer__link">About Us</a>
            <a href="founder.html" class="footer__link">Our Founder</a>
            <a href="initiatives.html" class="footer__link">Initiatives</a>
            <a href="gallery.html" class="footer__link">Gallery</a>
            <a href="events.html" class="footer__link">Events</a>
          </nav>
        </div>

        <div class="footer__col">
          <h4 class="footer__title">Get Involved</h4>
          <nav class="footer__links" aria-label="Get involved links">
            <a href="donate.html" class="footer__link">Make a Donation</a>
            <a href="index.html#volunteer" class="footer__link">Volunteer</a>
            <a href="contact.html" class="footer__link">Contact Us</a>
            <a href="#" class="footer__link">Partnerships</a>
            <a href="#" class="footer__link">Annual Report</a>
          </nav>
        </div>

        <div class="footer__col">
          <h4 class="footer__title">Stay Updated</h4>
          <p class="footer__newsletter-text">Subscribe to our newsletter for updates on our initiatives and impact stories.</p>
          <form class="footer__newsletter-form" aria-label="Newsletter subscription">
            <input type="email" class="footer__newsletter-input" placeholder="Your email address" aria-label="Email for newsletter">
            <button type="submit" class="footer__newsletter-btn">Subscribe</button>
          </form>
        </div>
      </div>

      <div class="footer__bottom">
        <p class="footer__copyright">© 2026 Sudarshan Rao Charitable Trust. All rights reserved.</p>
        <p class="footer__registration">Registration No.: <span>28/2026</span></p>
      </div>
    </div>
  </footer>
"@

$html = $html -replace '(?s)<!-- ═══════════════ FOOTER ═══════════════ -->.*?</footer>', $footer

function Get-Section {
    param([string]$name)
    if ($html -match "(?s)(<!-- ═══════════════ $name SECTION ═══════════════ -->.*?</section>)") {
        return $matches[1]
    }
    return ""
}

$about = Get-Section "ABOUT"
$founder = Get-Section "FOUNDER"
$founder = $founder.Replace('assets/founder.jpg', 'assets/gallery-community.png')
$initiatives = Get-Section "INITIATIVES"
$gallery = Get-Section "GALLERY"
$events = Get-Section "EVENTS"
$contact = Get-Section "CONTACT"
$donate = Get-Section "DONATION"

$head_end_index = $html.IndexOf('</nav>') + 6
$head_part = $html.Substring(0, $head_end_index)

$footer_start_index = $html.IndexOf('<!-- ═══════════════ FOOTER ═══════════════ -->')
$footer_part = $html.Substring($footer_start_index)

$subpage_spacer = "`n  <div class=`"subpage-spacer`" style=`"height: 120px; background: var(--bg-primary);`"></div>`n"

$pages = @{
    "about" = $about;
    "founder" = $founder;
    "initiatives" = $initiatives;
    "gallery" = $gallery;
    "events" = $events;
    "contact" = $contact;
    "donate" = $donate
}

foreach ($page in $pages.GetEnumerator()) {
    $content = $head_part + $subpage_spacer + $page.Value + "`n" + $footer_part
    Set-Content -Path "C:\Users\welcome\sudarshanraotrust\$($page.Key).html" -Value $content -Encoding UTF8
}

$index = $html
foreach ($page in $pages.GetEnumerator()) {
    $orig_section = Get-Section $page.Key.ToUpper()
    if ($page.Key -eq "donate") {
        $orig_section = Get-Section "DONATION"
    }
    if ($orig_section -ne "") {
        $index = $index.Replace($orig_section, "")
    }
}

$index = $index.Replace("assets/banner1.jpg", "assets/gallery-education.png")
$index = $index.Replace("assets/banner2.jpg", "assets/gallery-healthcare.png")
$index = $index.Replace("assets/banner3.jpg", "assets/gallery-food.png")

Set-Content -Path "C:\Users\welcome\sudarshanraotrust\index.html" -Value $index -Encoding UTF8

Write-Host "Done"
