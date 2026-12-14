@extends('layouts.app')

@section('title', 'Our Initiatives')

@section('content')
  @php
    $banner = $sections['banner'] ?? null;
    $intro = $sections['intro'] ?? null;
  @endphp

  <!-- PAGE BANNER -->
  <section class="page-banner" style="background-image: url('{{ asset($banner->image_path ?? 'assets/init-ban.png') }}');">
    <div class="page-banner__overlay"></div>
    <div class="container container--wide">
      <h1 class="page-banner__title" data-animate="fade-up">{{ $banner->title ?? 'Our Initiatives' }}</h1>
    </div>
  </section>

  <!-- INITIATIVES SECTION -->
  <section class="initiatives" id="initiatives" aria-label="Our Initiatives">
    <div class="container container--wide">
      <div class="initiatives__header">
        <span class="section-tag" data-animate="fade-up">{{ $intro->badge ?? 'What We Do' }}</span>
        <h2 class="section-title" data-animate="fade-up" data-delay="100">
          {!! $intro->title ?? 'Initiatives That<br>Create Lasting Change' !!}
        </h2>
        <p class="section-subtitle" data-animate="fade-up" data-delay="200">
          {{ $intro->subtitle ?? 'Our programs address the most pressing needs of underserved communities through holistic, sustainable solutions.' }}
        </p>
      </div>

      <div class="bento-grid">
        @foreach($initiatives as $idx => $init)
          @php
            $isLarge = ($idx === 0 || $idx === 5);
            $iconColors = ['emerald', 'gold', 'navy', 'bronze'];
            $color = $iconColors[$idx % 4];
          @endphp
          <div class="bento-card {{ $isLarge ? 'bento-card--large' : '' }}" data-animate="scale-up" data-delay="{{ (($idx % 4) + 1) * 100 }}">
            <div class="bento-card__icon bento-card__icon--{{ $color }}" aria-hidden="true">
              @if(str_contains(strtolower($init->title), 'education'))
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
              @elseif(str_contains(strtolower($init->title), 'health') || str_contains(strtolower($init->title), 'senior'))
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
              @elseif(str_contains(strtolower($init->title), 'food'))
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8h1a4 4 0 0 1 0 8h-1"/><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/><line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/></svg>
              @elseif(str_contains(strtolower($init->title), 'relief') || str_contains(strtolower($init->title), 'emergency'))
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
              @else
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a2 2 0 0 1-2-2v-4a2 2 0 0 1 2-2h8a4 4 0 0 0 4-4V3"/><path d="M21 21v-2a4 4 0 0 0-4-4"/></svg>
              @endif
            </div>
            <h3 class="bento-card__title">{{ $init->title }}</h3>
            <p class="bento-card__text">{{ $init->short_description }}</p>
            @if($init->target_beneficiaries)
              <div style="margin-top: 14px; font-size: 0.85rem; font-weight: 600; color: var(--primary, #52b788);">
                Target: {{ $init->target_beneficiaries }}
              </div>
            @endif
          </div>
        @endforeach
      </div>
    </div>
  </section>
@endsection
