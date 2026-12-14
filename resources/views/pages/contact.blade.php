@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
  @php
    $banner = $sections['banner'] ?? null;
    $intro = $sections['intro'] ?? null;
  @endphp

  <!-- PAGE BANNER -->
  <section class="page-banner" style="background-image: url('{{ asset($banner->image_path ?? 'assets/contact-ban.png') }}');">
    <div class="page-banner__overlay"></div>
    <div class="container container--wide">
      <h1 class="page-banner__title" data-animate="fade-up">{{ $banner->title ?? 'Contact Us' }}</h1>
    </div>
  </section>

  <!-- CONTACT SECTION -->
  <section class="contact" id="contact" aria-label="Contact Us">
    <div class="container container--wide">
      <div class="contact__header">
        <span class="section-tag" data-animate="fade-up">{{ $intro->badge ?? 'Get in Touch' }}</span>
        <h2 class="section-title" data-animate="fade-up" data-delay="100">{{ $intro->title ?? "Let's Connect" }}</h2>
        <p class="section-subtitle" data-animate="fade-up" data-delay="200">{{ $intro->subtitle ?? "We'd love to hear from you. Whether it's a question, partnership, or a word of support — reach out." }}</p>
      </div>

      <div class="contact__grid">
        <div class="contact__info">
          <!-- Visit Us -->
          <div class="contact__info-card" data-animate="fade-right">
            <div class="contact__info-icon" aria-hidden="true">📍</div>
            <div class="contact__info-content">
              <h4>Visit Us</h4>
              <p>
                {{ \App\Models\SiteSetting::get('address_line1', 'G5 Eden Amsri Square (Adjacent to Apollo Hospital)') }}<br>
                {{ \App\Models\SiteSetting::get('address_line2', "Sangeeth Circle, St. John's Road, Secunderabad - 500003, Telangana, India") }}
              </p>
            </div>
          </div>

          <!-- Call Us -->
          <div class="contact__info-card" data-animate="fade-right" data-delay="100">
            <div class="contact__info-icon" aria-hidden="true">📞</div>
            <div class="contact__info-content">
              <h4>Call Us</h4>
              <p>
                {{ \App\Models\SiteSetting::get('primary_phone', '+91 9390945695') }}<br>
                {{ \App\Models\SiteSetting::get('secondary_phone', '+91 7674827259') }}<br>
                {{ \App\Models\SiteSetting::get('office_hours', 'Mon – Sat, 9:00 AM – 6:00 PM') }}
              </p>
            </div>
          </div>

          <!-- Email Us -->
          <div class="contact__info-card" data-animate="fade-right" data-delay="200">
            <div class="contact__info-icon" aria-hidden="true">✉️</div>
            <div class="contact__info-content">
              <h4>Email Us</h4>
              <p>
                {{ \App\Models\SiteSetting::get('primary_email', 'info@sudarshanraotrust.org') }}<br>
                {{ \App\Models\SiteSetting::get('volunteer_email', 'volunteer@sudarshanraotrust.org') }}
              </p>
            </div>
          </div>

          <!-- Map -->
          <div class="contact__map" data-animate="fade-right" data-delay="300">
            <iframe src="{{ \App\Models\SiteSetting::get('google_map_embed', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3806.0!2d78.5!3d17.44!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTfCsDI2JzI0LjAiTiA3OMKwMzAnMDAuMCJF!5e0!3m2!1sen!2sin!4v1') }}" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="{{ \App\Models\SiteSetting::get('trust_name') }} location"></iframe>
          </div>
        </div>

        <div class="contact__form-wrapper" data-animate="fade-left" data-delay="200">
          <h3 class="contact__form-title">Send Us a Message</h3>
          <form class="contact__form" id="contact-form" action="{{ route('contact.submit') }}" method="POST">
            @csrf
            <div class="form__row">
              <div class="form__group">
                <label class="form__label" for="contact-name">Full Name</label>
                <input type="text" name="name" class="form__input" id="contact-name" placeholder="Your full name" required>
              </div>
              <div class="form__group">
                <label class="form__label" for="contact-email">Email</label>
                <input type="email" name="email" class="form__input" id="contact-email" placeholder="your@email.com" required>
              </div>
            </div>
            <div class="form__group">
              <label class="form__label" for="contact-phone">Phone (Optional)</label>
              <input type="tel" name="phone" class="form__input" id="contact-phone" placeholder="Enter mobile number">
            </div>
            <div class="form__group">
              <label class="form__label" for="contact-subject">Subject</label>
              <input type="text" name="subject" class="form__input" id="contact-subject" placeholder="How can we help?" required>
            </div>
            <div class="form__group">
              <label class="form__label" for="contact-message">Message</label>
              <textarea class="form__textarea" name="message" id="contact-message" placeholder="Write your message here..." rows="5" required></textarea>
            </div>
            <button type="submit" class="form__btn magnetic-btn">Send Message</button>
          </form>
        </div>
      </div>
    </div>
  </section>
@endsection
