@extends('layouts.app')

@section('title', 'Home')

@section('content')
  @php
    $hero = $sections['hero'] ?? null;
    $impact = $sections['impact'] ?? null;
    $vision = $sections['vision'] ?? null;
    $volunteer = $sections['volunteer'] ?? null;

    $heroSlides = $hero && !empty($hero->metadata['slides']) ? $hero->metadata['slides'] : [
      'assets/gallery-education.png',
      'assets/gallery-healthcare.png',
      'assets/gallery-food.png'
    ];
    $heroStats = $hero && !empty($hero->metadata['stats']) ? $hero->metadata['stats'] : [
      ['number' => '25K+', 'label' => 'Lives Touched'],
      ['number' => '150+', 'label' => 'Projects'],
      ['number' => '15+', 'label' => 'Years of Service'],
    ];
  @endphp

  <!-- = = = = = = = = = = = = = = =  HERO SECTION = = = = = = = = = = = = = = =  -->
  <section class="hero" id="home" aria-label="Hero">
    <div class="hero__bg" aria-hidden="true">
      <div class="hero__slider" id="hero-slider">
        @foreach($heroSlides as $idx => $slide)
          <div class="hero__slide {{ $idx === 0 ? 'hero__slide--active' : '' }}" style="background-image: url('{{ asset($slide) }}')"></div>
        @endforeach
        <div class="hero__slider-overlay"></div>
      </div>
      <div class="hero__gradient-orb hero__gradient-orb--1"></div>
      <div class="hero__gradient-orb hero__gradient-orb--2"></div>
      <div class="hero__gradient-orb hero__gradient-orb--3"></div>
      <canvas id="hero-canvas"></canvas>
    </div>

    <div class="hero__content">
      <div class="hero__text">
        <div class="hero__badge">
          <span class="hero__badge-dot" aria-hidden="true"></span>
          {{ $hero->badge ?? 'Reg. No. ' . \App\Models\SiteSetting::get('reg_no', '28/2026') . ' Secunderabad' }}
        </div>

        <h1 class="hero__title">
          {!! $hero->title ?? 'Transforming <em>Lives,</em><br>Building Communities' !!}
        </h1>

        <p class="hero__subtitle">
          {{ $hero->subtitle ?? 'Empowering underprivileged communities across India through sustainable programs in education, healthcare, and holistic development — creating lasting change for generations.' }}
        </p>

        <div class="hero__cta-group">
          <a href="{{ $hero->button_url ?? route('donate') }}" class="hero__btn hero__btn--primary magnetic-btn">
            {{ $hero->button_text ?? 'Make a Difference' }}
            <span class="hero__btn-arrow" aria-hidden="true">&rarr;</span>
          </a>
          <a href="{{ route('about') }}" class="hero__btn hero__btn--secondary magnetic-btn">
            Our Story
          </a>
        </div>

        <div class="hero__stats">
          @foreach($heroStats as $stat)
            <div class="hero__stat">
              <div class="hero__stat-number">{{ $stat['number'] }}</div>
              <div class="hero__stat-label">{{ $stat['label'] }}</div>
            </div>
          @endforeach
        </div>
      </div>

      <div class="hero__visual">
        <div class="hero__visual-card">
          <img src="{{ asset($hero->image_path ?? 'assets/gallery-community.png') }}" alt="{{ \App\Models\SiteSetting::get('trust_name') }} event" class="hero__visual-image" loading="eager">
          <div class="hero__visual-overlay"></div>
          <div class="hero__visual-text">
            <h3>{{ $hero->metadata['card_title'] ?? 'Compassion in Action' }}</h3>
            <p>{{ $hero->metadata['card_subtitle'] ?? 'Building bridges of hope across communities' }}</p>
          </div>
        </div>
        <div class="hero__floating-card hero__floating-card--1" aria-hidden="true">
          <div class="hero__floating-card-icon hero__floating-card-icon--emerald"></div>
          <div class="hero__floating-card-number">{{ $hero->metadata['float_card_1_number'] ?? '5,000+' }}</div>
          <div class="hero__floating-card-label">{{ $hero->metadata['float_card_1_label'] ?? 'Students Educated' }}</div>
        </div>
        <div class="hero__floating-card hero__floating-card--2" aria-hidden="true">
          <div class="hero__floating-card-icon hero__floating-card-icon--gold"></div>
          <div class="hero__floating-card-number">{{ $hero->metadata['float_card_2_number'] ?? '50+' }}</div>
          <div class="hero__floating-card-label">{{ $hero->metadata['float_card_2_label'] ?? 'Communities Served' }}</div>
        </div>
      </div>
    </div>

    <div class="hero__scroll" aria-hidden="true">
      <div class="hero__scroll-line"></div>
      <span class="hero__scroll-text">Scroll</span>
    </div>
  </section>

  <!-- = = = = = = = = = = = = = = =  IMPACT SECTION = = = = = = = = = = = = = = =  -->
  <section class="impact" id="impact" aria-label="Our Impact">
    <div class="container container--wide">
      <div class="impact__header">
        <span class="section-tag" data-animate="fade-up">{{ $impact->badge ?? 'Our Impact' }}</span>
        <h2 class="section-title" data-animate="fade-up" data-delay="100">
          {!! $impact->title ?? 'Numbers That Tell<br>Our Story' !!}
        </h2>
        <p class="section-subtitle" data-animate="fade-up" data-delay="200">
          {{ $impact->subtitle ?? 'Every number represents a life changed, a community strengthened, and a future brightened.' }}
        </p>
      </div>

      @php
        $impactCards = $impact && !empty($impact->metadata['cards']) ? $impact->metadata['cards'] : [
          ['number' => '25K+', 'label' => 'Lives Touched', 'icon' => 'user-check'],
          ['number' => '150+', 'label' => 'Projects Completed', 'icon' => 'shield'],
          ['number' => '50+', 'label' => 'Communities Served', 'icon' => 'users'],
        ];
      @endphp

      <div class="impact__grid">
        @foreach($impactCards as $idx => $card)
          <div class="impact__card" data-animate="fade-up" data-delay="{{ ($idx + 1) * 100 }}">
            <div class="impact__card-icon" aria-hidden="true">
              @if(($card['icon'] ?? '') === 'shield')
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
              @elseif(($card['icon'] ?? '') === 'users')
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
              @else
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a2 2 0 0 1-2-2v-4a2 2 0 0 1 2-2h8a4 4 0 0 0 4-4V3"/><path d="M21 21v-2a4 4 0 0 0-4-4"/></svg>
              @endif
            </div>
            <div class="impact__card-number">{{ $card['number'] }}</div>
            <div class="impact__card-label">{{ $card['label'] }}</div>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- = = = = = = = = = = = = = = =  VISION SECTION = = = = = = = = = = = = = = =  -->
  <section class="vision" id="vision" aria-label="Our Vision">
    <div class="container container--wide">
      <div class="vision__header">
        <span class="section-tag" data-animate="fade-up">{{ $vision->badge ?? 'Our Vision' }}</span>
        <h2 class="section-title" data-animate="fade-up" data-delay="100">{{ $vision->title ?? 'Our Story' }}</h2>
        <p class="section-subtitle" data-animate="fade-up" data-delay="200">
          {{ $vision->subtitle ?? 'We envision a world where every individual has the opportunity to thrive.' }}
        </p>
      </div>

      @php
        $pillars = $vision && !empty($vision->metadata['pillars']) ? $vision->metadata['pillars'] : [
          ['title' => 'Empowerment', 'text' => 'Equipping individuals with skills, knowledge, and confidence to transform their own communities.'],
          ['title' => 'Sustainability', 'text' => 'Creating self-sustaining ecosystems of growth that continue to thrive independently.'],
          ['title' => 'Inclusivity', 'text' => 'Ensuring no one is left behind — serving all sections of society with equal dedication.'],
        ];
      @endphp

      <div class="vision__pillars">
        @foreach($pillars as $idx => $pillar)
          <div class="vision__pillar" data-animate="fade-up" data-delay="{{ ($idx + 1) * 100 }}">
            <div class="vision__pillar-icon" aria-hidden="true">
              @if($idx === 1)
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
              @elseif($idx === 2)
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
              @else
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a2 2 0 0 1-2-2v-4a2 2 0 0 1 2-2h8a4 4 0 0 0 4-4V3"/><path d="M21 21v-2a4 4 0 0 0-4-4"/></svg>
              @endif
            </div>
            <h3 class="vision__pillar-title">{{ $pillar['title'] }}</h3>
            <p class="vision__pillar-text">{{ $pillar['text'] }}</p>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- = = = = = = = = = = = = = = =  TESTIMONIALS SECTION = = = = = = = = = = = = = = =  -->
  <section class="testimonials" id="testimonials" aria-label="Testimonials">
    <div class="container">
      <div class="testimonials__header">
        <span class="section-tag" data-animate="fade-up">{{ $sections['testimonials_header']->badge ?? 'Testimonials' }}</span>
        <h2 class="section-title" data-animate="fade-up" data-delay="100">{{ $sections['testimonials_header']->title ?? 'Voices of Gratitude' }}</h2>
        <p class="section-subtitle" data-animate="fade-up" data-delay="200">{{ $sections['testimonials_header']->subtitle ?? 'Stories from the lives touched by the Sudarshan Rao Charitable Trust.' }}</p>
      </div>

      <div class="testimonials__carousel" data-animate="fade-up" data-delay="300">
        <div class="testimonials__track">
          @forelse($testimonials as $testi)
            <div class="testimonial__card">
              <div class="testimonial__quote-icon" aria-hidden="true">"</div>
              <p class="testimonial__text">{{ $testi->quote }}</p>
              <div class="testimonial__author">
                @if($testi->avatar_path)
                  <img src="{{ asset($testi->avatar_path) }}" alt="{{ $testi->name }}" style="width: 44px; height: 44px; border-radius: 50%; object-fit: cover;">
                @else
                  <div class="testimonial__author-avatar" aria-hidden="true">
                    {{ strtoupper(substr($testi->name, 0, 2)) }}
                  </div>
                @endif
                <span class="testimonial__author-name">{{ $testi->name }}</span>
                <span class="testimonial__author-role">{{ $testi->role }}</span>
              </div>
            </div>
          @empty
            <div class="testimonial__card">
              <p class="testimonial__text">Service with compassion and integrity.</p>
            </div>
          @endforelse
        </div>

        <div class="testimonials__controls">
          <button class="testimonials__prev" aria-label="Previous testimonial">&larr; </button>
          <div class="testimonials__dots">
            @foreach($testimonials as $idx => $t)
              <button class="testimonials__dot {{ $idx === 0 ? 'testimonials__dot--active' : '' }}" aria-label="Testimonial {{ $idx + 1 }}"></button>
            @endforeach
          </div>
          <button class="testimonials__next" aria-label="Next testimonial">&rarr;</button>
        </div>
      </div>
    </div>
  </section>

  <!-- = = = = = = = = = = = = = = =  VOLUNTEER SECTION = = = = = = = = = = = = = = =  -->
  <section class="volunteer" id="volunteer" aria-label="Volunteer With Us">
    <div class="volunteer__bg-gradient" aria-hidden="true"></div>
    <div class="container container--wide">
      <div class="volunteer__grid">
        <div class="volunteer__content">
          <span class="section-tag" data-animate="fade-up">{{ $volunteer->badge ?? 'Join Our Mission' }}</span>
          <h2 class="section-title" data-animate="fade-up" data-delay="100">
            {!! $volunteer->title ?? 'Be the Change<br>You Wish to See' !!}
          </h2>
          <p class="volunteer__text" data-animate="fade-up" data-delay="200">
            {{ $volunteer->subtitle ?? 'Whether you have an hour or a lifetime to give, your contribution makes a real difference. Join our growing family of volunteers and help us create lasting, meaningful change in communities that need it most.' }}
          </p>

          @php
            $benefits = $volunteer && !empty($volunteer->metadata['benefits']) ? $volunteer->metadata['benefits'] : [
              'Make a direct, visible impact on underserved communities',
              'Gain enriching experiences and build meaningful connections',
              'Flexible volunteer roles — in-person or remote',
              'Be part of an award-worthy legacy of compassion',
            ];
          @endphp

          <div class="volunteer__benefits" data-animate="fade-up" data-delay="300">
            @foreach($benefits as $benefit)
              <div class="volunteer__benefit">
                <span class="volunteer__benefit-icon" aria-hidden="true"></span>
                {{ $benefit }}
              </div>
            @endforeach
          </div>
        </div>

        <div class="volunteer__form-wrapper" data-animate="fade-left" data-delay="200">
          <h3 class="volunteer__form-title">Register as a Volunteer</h3>
          <form class="volunteer__form" id="volunteer-form" action="{{ route('volunteer.submit') }}" method="POST">
            @csrf
            <div class="form__row">
              <div class="form__group">
                <label class="form__label" for="vol-name">Full Name</label>
                <input type="text" name="name" class="form__input" id="vol-name" placeholder="Your full name" required>
              </div>
              <div class="form__group">
                <label class="form__label" for="vol-phone">Phone</label>
                <input type="tel" name="phone" class="form__input" id="vol-phone" placeholder="Enter mobile number" required>
              </div>
            </div>
            <div class="form__group">
              <label class="form__label" for="vol-email">Email Address</label>
              <input type="email" name="email" class="form__input" id="vol-email" placeholder="your@email.com" required>
            </div>
            <div class="form__group">
              <label class="form__label" for="vol-interest">Area of Interest</label>
              <select class="form__select" name="interests" id="vol-interest">
                <option value="" disabled selected>Select your interest</option>
                <option value="education">Education</option>
                <option value="healthcare">Healthcare</option>
                <option value="food">Food Distribution</option>
                <option value="women">Women Empowerment</option>
                <option value="youth">Youth Development</option>
                <option value="community">Community Welfare</option>
                <option value="other">Other</option>
              </select>
            </div>
            <div class="form__group">
              <label class="form__label" for="vol-message">Message (Optional)</label>
              <textarea class="form__textarea" name="message" id="vol-message" placeholder="Tell us why you'd like to volunteer..." rows="3"></textarea>
            </div>
            <button type="submit" class="form__btn magnetic-btn">{{ $volunteer->button_text ?? 'Submit Application' }}</button>
          </form>
        </div>
      </div>
    </div>
  </section>
@endsection
