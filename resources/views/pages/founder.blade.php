@extends('layouts.app')

@section('title', 'Our Founder')

@section('content')
  @php
    $banner = $sections['banner'] ?? null;
    $profile = $sections['profile'] ?? null;
    $quote = $profile && !empty($profile->metadata['quote']) ? $profile->metadata['quote'] : 'True service is not a transaction — it is a transformation. When we lift others, we rise together.';
    $achievements = $profile && !empty($profile->metadata['achievements']) ? $profile->metadata['achievements'] : [
      ['number' => '15+', 'label' => 'Years of Service'],
      ['number' => '25K+', 'label' => 'Lives Impacted'],
      ['number' => '50+', 'label' => 'Communities'],
    ];
  @endphp

  <!-- PAGE BANNER -->
  <section class="page-banner" style="background-image: url('{{ asset($banner->image_path ?? 'assets/founder-banner.png') }}');">
    <div class="page-banner__overlay"></div>
    <div class="container container--wide">
      <h1 class="page-banner__title" data-animate="fade-up">{{ $banner->title ?? 'Our Founder' }}</h1>
    </div>
  </section>

  <!-- FOUNDER SECTION -->
  <section class="founder" id="founder" aria-label="About the Founder">
    <div class="founder__bg-accent" aria-hidden="true"></div>
    <div class="container container--wide">
      <div class="founder__grid">
        <div class="founder__portrait-wrapper" data-animate="fade-left">
          <img src="{{ asset($profile->image_path ?? 'assets/founder.jpg') }}" alt="{{ $profile->title ?? 'Rev. Sudarshan Rao Bonala' }}, {{ $profile->subtitle ?? 'Founder Chairman' }}" class="founder__portrait" loading="lazy">
          <div class="founder__portrait-frame" aria-hidden="true"></div>
        </div>

        <div class="founder__info">
          <span class="section-tag" data-animate="fade-up">{{ $profile->badge ?? 'The Visionary' }}</span>
          <h2 class="founder__name" data-animate="fade-up" data-delay="100">
            {!! $profile->title ?? 'Rev. Sudarshan<br>Rao Bonala' !!}
          </h2>
          <p class="founder__title-role" data-animate="fade-up" data-delay="200" style="color: var(--primary, #52b788);">
            {{ $profile->subtitle ?? 'Founder Chairman & Managing Trustee' }}
          </p>

          @if($profile && $profile->content)
            @foreach(explode("\n\n", $profile->content) as $idx => $para)
              <p class="founder__bio" data-animate="fade-up" data-delay="{{ 300 + ($idx * 100) }}">
                {!! nl2br(e($para)) !!}
              </p>
            @endforeach
          @else
            <p class="founder__bio" data-animate="fade-up" data-delay="300">
              Rev. Sudarshan Rao Bonala founded the Sudarshan Rao Charitable Trust with a singular vision — to create sustainable, meaningful change in the lives of India's most vulnerable communities.
            </p>
          @endif

          <div class="founder__quote" data-animate="fade-up" data-delay="500">
            <span class="founder__quote-icon" aria-hidden="true">"</span>
            <p class="founder__quote-text">
              {{ $quote }}
            </p>
          </div>

          <div class="founder__achievements" data-animate="fade-up" data-delay="600">
            @foreach($achievements as $achieve)
              <div class="founder__achievement">
                <div class="founder__achievement-number">{{ $achieve['number'] }}</div>
                <div class="founder__achievement-label">{{ $achieve['label'] }}</div>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
