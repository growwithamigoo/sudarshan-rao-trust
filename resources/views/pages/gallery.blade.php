@extends('layouts.app')

@section('title', 'Gallery')

@section('content')
  @php
    $banner = $sections['banner'] ?? null;
    $intro = $sections['intro'] ?? null;
  @endphp

  <!-- PAGE BANNER -->
  <section class="page-banner" style="background-image: url('{{ asset($banner->image_path ?? 'assets/gallery-ban.png') }}');">
    <div class="page-banner__overlay"></div>
    <div class="container container--wide">
      <h1 class="page-banner__title" data-animate="fade-up">{{ $banner->title ?? 'Gallery' }}</h1>
    </div>
  </section>

  <!-- GALLERY SECTION -->
  <section class="gallery" id="gallery" aria-label="Photo Gallery">
    <div class="container container--wide">
      <div class="gallery__header">
        <span class="section-tag" data-animate="fade-up">{{ $intro->badge ?? 'Gallery' }}</span>
        <h2 class="section-title" data-animate="fade-up" data-delay="100">{{ $intro->title ?? 'Moments of Impact' }}</h2>
        <p class="section-subtitle" data-animate="fade-up" data-delay="200">{{ $intro->subtitle ?? "A glimpse into the lives we've touched and the communities we've strengthened." }}</p>
      </div>

      <div class="gallery__grid" data-animate="fade-up" data-delay="300">
        @foreach($galleryItems as $idx => $item)
          @php
            $itemClass = '';
            if ($idx === 0) {
                $itemClass = 'gallery__item--tall';
            } elseif ($idx === 3) {
                $itemClass = 'gallery__item--wide';
            }
          @endphp
          <div class="gallery__item {{ $itemClass }}">
            <img src="{{ asset($item->image_path) }}" alt="{{ $item->title }}" class="gallery__image" loading="lazy">
            <div class="gallery__overlay">
              <span class="gallery__caption">{{ $item->title }}</span>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>
@endsection
