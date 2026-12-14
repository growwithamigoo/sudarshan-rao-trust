@extends('layouts.app')

@section('title', 'Events')

@section('content')
  @php
    $banner = $sections['banner'] ?? null;
    $intro = $sections['intro'] ?? null;
  @endphp

  <!-- PAGE BANNER -->
  <section class="page-banner" style="background-image: url('{{ asset($banner->image_path ?? 'assets/events-ban.png') }}');">
    <div class="page-banner__overlay"></div>
    <div class="container container--wide">
      <h1 class="page-banner__title" data-animate="fade-up">{{ $banner->title ?? 'Events' }}</h1>
    </div>
  </section>

  <!-- EVENTS SECTION -->
  <section class="events" id="events" aria-label="Events">
    <div class="container container--wide">
      <div class="events__header">
        <span class="section-tag" data-animate="fade-up">{{ $intro->badge ?? 'Events' }}</span>
        <h2 class="section-title" data-animate="fade-up" data-delay="100">{{ $intro->title ?? 'Recent Activities' }}</h2>
        <p class="section-subtitle" data-animate="fade-up" data-delay="200">{{ $intro->subtitle ?? 'Highlights from our recent events and programs that continue to make a difference.' }}</p>
      </div>

      <div class="timeline">
        <div class="timeline__line" aria-hidden="true"></div>

        @forelse($events as $idx => $event)
          <div class="timeline__item" data-animate="fade-right" data-delay="{{ $idx * 150 }}">
            <div class="timeline__dot" aria-hidden="true"></div>
            <div class="timeline__date">
              @if($event->event_date)
                {{ $event->event_date->format('F Y') }}
              @else
                Upcoming
              @endif
            </div>
            <div class="timeline__card">
              @if($event->image_path)
                <img src="{{ asset($event->image_path) }}" alt="{{ $event->title }}" class="timeline__card-image" loading="lazy">
              @endif
              <div class="timeline__card-content">
                <h3 class="timeline__card-title">{{ $event->title }}</h3>
                <p class="timeline__card-text">{{ $event->description }}</p>
                @if($event->location)
                  <div style="margin-top: 10px; font-size: 0.85rem; color: #888;">
                    📍 {{ $event->location }} {{ $event->event_time ? ' | ' . $event->event_time : '' }}
                  </div>
                @endif
              </div>
            </div>
          </div>
        @empty
          <div style="text-align: center; padding: 40px; color: #888;">
            No events scheduled at the moment. Please check back soon!
          </div>
        @endforelse
      </div>
    </div>
  </section>
@endsection
