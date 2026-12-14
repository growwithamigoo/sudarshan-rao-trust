@extends('layouts.app')

@section('title', 'About Us')

@section('content')
  @php
    $banner = $sections['banner'] ?? null;
    $story = $sections['story'] ?? null;
    $values = $story && !empty($story->metadata['values']) ? $story->metadata['values'] : [
      ['title' => 'Compassion', 'desc' => 'Leading with empathy in every initiative'],
      ['title' => 'Integrity', 'desc' => 'Transparent and accountable stewardship'],
      ['title' => 'Excellence', 'desc' => 'Delivering meaningful, measurable impact'],
      ['title' => 'Sustainability', 'desc' => 'Building programs that endure and grow'],
    ];
  @endphp

  <!-- PAGE BANNER -->
  <section class="page-banner" style="background-image: url('{{ asset($banner->image_path ?? 'assets/about-ban.png') }}');">
    <div class="page-banner__overlay"></div>
    <div class="container container--wide">
      <h1 class="page-banner__title" data-animate="fade-up">{{ $banner->title ?? 'About Us' }}</h1>
    </div>
  </section>

  <!-- ABOUT SECTION -->
  <section class="about" id="about" aria-label="About the Trust">
    <div class="container container--wide">
      <div class="about__grid">
        <div class="about__image-wrapper" data-animate="fade-left">
          <img src="{{ asset($story->image_path ?? 'assets/gallery-education.png') }}" alt="{{ \App\Models\SiteSetting::get('trust_name') }} education program" class="about__image" loading="lazy">
          <div class="about__image-accent" aria-hidden="true"></div>
        </div>

        <div class="about__content">
          <span class="section-tag" data-animate="fade-up">{{ $story->badge ?? 'About the Trust' }}</span>
          <h2 class="section-title" data-animate="fade-up" data-delay="100">
            {!! $story->title ?? 'A Legacy of<br>Compassion &amp; Service' !!}
          </h2>

          @if($story && $story->content)
            @foreach(explode("\n\n", $story->content) as $idx => $para)
              <p class="about__text" data-animate="fade-up" data-delay="{{ 200 + ($idx * 100) }}">
                {{ $para }}
              </p>
            @endforeach
          @else
            <p class="about__text" data-animate="fade-up" data-delay="200">
              The Sudarshan Rao Charitable Trust was established with a profound commitment to uplifting the most vulnerable communities across Telangana and beyond. What began as a single act of kindness has grown into a comprehensive movement touching thousands of lives through education, healthcare, food security, and skills training.
            </p>
            <p class="about__text" data-animate="fade-up" data-delay="300">
              Guided by the vision of our Founder, Rev. Sudarshan Rao Bonala, the trust operates on the principle that sustainable change comes from empowering individuals with the tools, knowledge, and dignity they deserve.
            </p>
          @endif

          <div class="about__values" data-animate="fade-up" data-delay="400">
            @foreach($values as $idx => $val)
              <div class="about__value-card">
                <div class="about__value-icon" aria-hidden="true">
                  @if($idx === 0)
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                  @elseif($idx === 1)
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                  @elseif($idx === 2)
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                  @else
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                  @endif
                </div>
                <h3 class="about__value-title">{{ $val['title'] }}</h3>
                <p class="about__value-text">{{ $val['desc'] }}</p>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
