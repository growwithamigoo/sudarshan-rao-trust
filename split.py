import os
import re

html_content = open("C:/Users/welcome/sudarshanraotrust/index.html", "r", encoding="utf-8").read()

# Update Navbar links
navbar = """  <!-- ═══════════════ NAVIGATION ═══════════════ -->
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
  </nav>"""

# Replace navigation in html_content
html_content = re.sub(r'<!-- ═══════════════ NAVIGATION ═══════════════ -->.*?</nav>', navbar, html_content, flags=re.DOTALL)

# Update Footer links
footer = """  <!-- ═══════════════ FOOTER ═══════════════ -->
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
  </footer>"""

html_content = re.sub(r'<!-- ═══════════════ FOOTER ═══════════════ -->.*?</footer>', footer, html_content, flags=re.DOTALL)

def extract_section(section_id, content):
    match = re.search(f'<!-- ═══════════════ {section_id.upper()} SECTION ═══════════════ -->.*?</section>', content, flags=re.DOTALL)
    if match:
        return match.group(0)
    return ""

sections_to_extract = {
    'about': extract_section('about', html_content),
    'founder': extract_section('founder', html_content),
    'initiatives': extract_section('initiatives', html_content),
    'gallery': extract_section('gallery', html_content),
    'events': extract_section('events', html_content),
    'contact': extract_section('contact', html_content),
    'donate': extract_section('donation', html_content) # Section id is donation but we'll map to donate.html
}

# The header/footer split
head_end = html_content.find('</nav>') + len('</nav>')
head_part = html_content[:head_end]

footer_start = html_content.find('<!-- ═══════════════ FOOTER ═══════════════ -->')
footer_part = html_content[footer_start:]

subpage_spacer = '\n  <div class="subpage-spacer" style="height: 120px; background: var(--bg-primary);"></div>\n'

# Update founder image in founder section
founder_section = sections_to_extract['founder']
founder_section = founder_section.replace('assets/founder.jpg', 'assets/gallery-community.png')
sections_to_extract['founder'] = founder_section

for page, section_content in sections_to_extract.items():
    page_content = head_part + subpage_spacer + section_content + '\n' + footer_part
    with open(f"C:/Users/welcome/sudarshanraotrust/{page}.html", "w", encoding="utf-8") as f:
        f.write(page_content)

# Process index.html
index_content = html_content
for section_id, section_content in sections_to_extract.items():
    if section_content:
        index_content = index_content.replace(section_content, '')

# Update hero slider images in index.html
index_content = index_content.replace("assets/banner1.jpg", "assets/gallery-education.png")
index_content = index_content.replace("assets/banner2.jpg", "assets/gallery-healthcare.png")
index_content = index_content.replace("assets/banner3.jpg", "assets/gallery-food.png")

with open("C:/Users/welcome/sudarshanraotrust/index.html", "w", encoding="utf-8") as f:
    f.write(index_content)

print("Done")
