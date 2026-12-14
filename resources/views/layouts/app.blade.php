<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="@yield('meta_description', \App\Models\SiteSetting::get('trust_name') . ' — Transforming lives through education, healthcare, and community empowerment across India. Registration No. ' . \App\Models\SiteSetting::get('reg_no'))">
  <meta name="keywords" content="Sudarshan Rao Charitable Trust, NGO, charity, education, healthcare, community development, Secunderabad, Telangana, India">
  <meta name="author" content="{{ \App\Models\SiteSetting::get('trust_name', 'Sudarshan Rao Charitable Trust') }}">
  <meta name="robots" content="index, follow">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <!-- Open Graph -->
  <meta property="og:title" content="@yield('title', 'Home') | {{ \App\Models\SiteSetting::get('trust_name', 'Sudarshan Rao Charitable Trust') }}">
  <meta property="og:description" content="Creating lasting impact through education, healthcare, and empowerment programs across India.">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="en_IN">

  <!-- Theme Color -->
  <meta name="theme-color" content="#1B4332">
  <meta name="msapplication-TileColor" content="#1B4332">

  <title>@yield('title', 'Home') | {{ \App\Models\SiteSetting::get('trust_name', 'Sudarshan Rao Charitable Trust') }}</title>
  <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🕊️</text></svg>">

  <link rel="stylesheet" href="{{ asset('styles.css') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">

  <style>
    /* Flash Toast Notifications */
    .flash-toast {
      position: fixed;
      top: 90px;
      right: 24px;
      z-index: 99999;
      background: rgba(27, 67, 50, 0.95);
      color: #fff;
      padding: 16px 24px;
      border-radius: 12px;
      backdrop-filter: blur(10px);
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
      border: 1px solid rgba(255, 255, 255, 0.2);
      display: flex;
      align-items: center;
      gap: 12px;
      animation: slideInToast 0.4s ease forwards;
    }
    .flash-toast--error {
      background: rgba(185, 28, 28, 0.95);
    }
    @keyframes slideInToast {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
  @stack('styles')
</head>
<body>

  <!-- Custom Cursor -->
  <div class="cursor-dot" aria-hidden="true"></div>
  <div class="cursor-outline" aria-hidden="true"></div>

  <!-- Toast Notification -->
  @if(session('success'))
    <div class="flash-toast" id="flash-toast">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#52b788" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
      <span>{{ session('success') }}</span>
    </div>
  @elseif(session('error'))
    <div class="flash-toast flash-toast--error" id="flash-toast">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
      <span>{{ session('error') }}</span>
    </div>
  @endif

  <!-- = = = = = = = = = = = = = = =  NAVIGATION = = = = = = = = = = = = = = =  -->
  <nav class="nav" id="navbar" role="navigation" aria-label="Main navigation">
    <div class="nav__container">
      <a href="{{ route('home') }}" class="nav__logo" aria-label="{{ \App\Models\SiteSetting::get('trust_name') }} - Home">
        <span class="nav__logo-icon" aria-hidden="true">SR</span>
        <span class="nav__logo-text">
          <span class="nav__logo-name">Sudarshan Rao</span>
          <span class="nav__logo-sub">Charitable Trust</span>
        </span>
      </a>

      <div class="nav__menu" id="nav-menu" role="menubar">
        <a href="{{ route('home') }}" class="nav__link {{ request()->routeIs('home') ? 'nav__link--active' : '' }}" role="menuitem">Home</a>
        <a href="{{ route('about') }}" class="nav__link {{ request()->routeIs('about') ? 'nav__link--active' : '' }}" role="menuitem">About</a>
        <a href="{{ route('founder') }}" class="nav__link {{ request()->routeIs('founder') ? 'nav__link--active' : '' }}" role="menuitem">Founder</a>
        <a href="{{ route('initiatives') }}" class="nav__link {{ request()->routeIs('initiatives') ? 'nav__link--active' : '' }}" role="menuitem">Initiatives</a>
        <a href="{{ route('gallery') }}" class="nav__link {{ request()->routeIs('gallery') ? 'nav__link--active' : '' }}" role="menuitem">Gallery</a>
        <a href="{{ route('events') }}" class="nav__link {{ request()->routeIs('events') ? 'nav__link--active' : '' }}" role="menuitem">Events</a>
        <a href="{{ route('contact') }}" class="nav__link {{ request()->routeIs('contact') ? 'nav__link--active' : '' }}" role="menuitem">Contact</a>
        <a href="{{ route('donate') }}" class="nav__cta magnetic-btn" role="menuitem">Donate</a>
      </div>

      <button class="nav__toggle" id="nav-toggle" aria-label="Toggle navigation menu" aria-expanded="false">
        <span class="nav__toggle-bar"></span>
        <span class="nav__toggle-bar"></span>
        <span class="nav__toggle-bar"></span>
      </button>
    </div>
    <div class="nav__overlay" id="nav-overlay"></div>
  </nav>

  <!-- MAIN CONTENT -->
  <main>
    @yield('content')
  </main>

  <!-- = = = = = = = = = = = = = = =  FOOTER = = = = = = = = = = = = = = =  -->
  <footer class="footer" role="contentinfo">
    <div class="container container--wide">
      <div class="footer__grid">
        <div class="footer__col">
          <h3 class="footer__brand-name">{{ \App\Models\SiteSetting::get('trust_name', 'Sudarshan Rao Charitable Trust') }}</h3>
          <p class="footer__brand-text">{{ \App\Models\SiteSetting::get('footer_about', 'Empowering communities, transforming lives, and building a future rooted in compassion, dignity, and equal opportunity for all.') }}</p>

          <div class="footer__credentials" style="margin-top: 15px; margin-bottom: 20px; font-size: 0.9em; opacity: 0.9; line-height: 1.5;">
            <strong style="color: var(--primary, #52b788);">Registered Public Charitable Trust</strong><br>
            CSR No: {{ \App\Models\SiteSetting::get('csr_no', 'CSR00112699') }} | PAN: {{ \App\Models\SiteSetting::get('pan_no', 'ABOTS4126L') }}<br>
            {{ \App\Models\SiteSetting::get('it_exemption', 'u/s 332(8) & 354(4) of Income Tax Act') }}
          </div>

          <div class="footer__social">
            @if(\App\Models\SiteSetting::get('facebook_url'))
              <a href="{{ \App\Models\SiteSetting::get('facebook_url') }}" class="footer__social-icon" target="_blank" aria-label="Facebook" title="Facebook"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg></a>
            @endif
            @if(\App\Models\SiteSetting::get('instagram_url'))
              <a href="{{ \App\Models\SiteSetting::get('instagram_url') }}" class="footer__social-icon" target="_blank" aria-label="Instagram" title="Instagram"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg></a>
            @endif
            @if(\App\Models\SiteSetting::get('twitter_url'))
              <a href="{{ \App\Models\SiteSetting::get('twitter_url') }}" class="footer__social-icon" target="_blank" aria-label="Twitter" title="Twitter"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"></path></svg></a>
            @endif
            @if(\App\Models\SiteSetting::get('linkedin_url'))
              <a href="{{ \App\Models\SiteSetting::get('linkedin_url') }}" class="footer__social-icon" target="_blank" aria-label="LinkedIn" title="LinkedIn"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path><rect x="2" y="9" width="4" height="12"></rect><circle cx="4" cy="4" r="2"></circle></svg></a>
            @endif
            @if(\App\Models\SiteSetting::get('youtube_url'))
              <a href="{{ \App\Models\SiteSetting::get('youtube_url') }}" class="footer__social-icon" target="_blank" aria-label="YouTube" title="YouTube"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"></path><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"></polygon></svg></a>
            @endif
          </div>
        </div>

        <div class="footer__col">
          <h4 class="footer__title">Quick Links</h4>
          <nav class="footer__links" aria-label="Footer navigation">
            <a href="{{ route('about') }}" class="footer__link">About Us</a>
            <a href="{{ route('founder') }}" class="footer__link">Our Founder</a>
            <a href="{{ route('initiatives') }}" class="footer__link">Initiatives</a>
            <a href="{{ route('gallery') }}" class="footer__link">Gallery</a>
            <a href="{{ route('events') }}" class="footer__link">Events</a>
          </nav>
        </div>

        <div class="footer__col">
          <h4 class="footer__title">Get Involved</h4>
          <nav class="footer__links" aria-label="Get involved links">
            <a href="{{ route('donate') }}" class="footer__link">Make a Donation</a>
            <a href="{{ route('home') }}#volunteer" class="footer__link">Volunteer</a>
            <a href="{{ route('contact') }}" class="footer__link">Contact Us</a>
            <a href="{{ route('admin.login') }}" class="footer__link" style="opacity: 0.6;">Admin Portal</a>
          </nav>
        </div>

        <div class="footer__col">
          <h4 class="footer__title">Contact Information</h4>
          <div style="font-size: 0.95rem; line-height: 1.7; opacity: 0.9;">
            <strong style="color: var(--primary, #52b788);">Helpline:</strong><br>
            {{ \App\Models\SiteSetting::get('primary_phone', '+91 9390945695') }}<br>
            {{ \App\Models\SiteSetting::get('secondary_phone', '+91 7674827259') }}<br><br>
            <strong style="color: var(--primary, #52b788);">Email:</strong><br>
            {{ \App\Models\SiteSetting::get('primary_email', 'info@sudarshanraotrust.org') }}
          </div>
        </div>
      </div>

      <div class="footer__bottom">
        <p class="footer__copyright">&copy; {{ date('Y') }} {{ \App\Models\SiteSetting::get('trust_name', 'Sudarshan Rao Charitable Trust') }}. All rights reserved.</p>
        <p class="footer__registration">Registration No.: <span>{{ \App\Models\SiteSetting::get('reg_no', '28/2026') }}</span></p>
      </div>
    </div>
  </footer>

  <!-- Lightbox -->
  <div class="lightbox" id="lightbox" aria-hidden="true" role="dialog" aria-label="Image viewer">
    <button class="lightbox__close" aria-label="Close lightbox"></button>
    <button class="lightbox__nav lightbox__prev" aria-label="Previous image">&larr; </button>
    <button class="lightbox__nav lightbox__next" aria-label="Next image">&rarr;</button>
    <img class="lightbox__image" src="" alt="Gallery image full view">
  </div>

  <!-- WhatsApp Floating Icon -->
  @php
    $waNumber = preg_replace('/[^0-9]/', '', \App\Models\SiteSetting::get('whatsapp_number', '919390945695'));
  @endphp
  <a href="https://wa.me/{{ $waNumber }}" class="whatsapp-float" target="_blank" aria-label="Chat with us on WhatsApp">
    <svg width="32" height="32" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
      <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/>
    </svg>
  </a>

  <script src="{{ asset('script.js') }}"></script>
  <script>
    // Auto dismiss flash toast
    const toast = document.getElementById('flash-toast');
    if (toast) {
      setTimeout(() => {
        toast.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(-20px)';
        setTimeout(() => toast.remove(), 500);
      }, 5000);
    }
  </script>
  @stack('scripts')
</body>
</html>
