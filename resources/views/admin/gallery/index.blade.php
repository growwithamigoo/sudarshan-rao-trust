@extends('admin.layouts.admin')

@section('title', 'Manage Gallery')
@section('page_title', 'Photo Gallery')

@section('content')
  <style>
    .gallery-admin-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
      gap: 20px;
    }
    .gallery-admin-card {
      background: var(--admin-card-bg);
      border: 1px solid var(--admin-card-border);
      border-radius: 12px;
      overflow: hidden;
      display: flex;
      flex-direction: column;
    }
    .gallery-admin-card img {
      width: 100%;
      height: 160px;
      object-fit: cover;
      background: #000;
    }
    .gallery-admin-info {
      padding: 14px;
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
  </style>

  <div class="card">
    <div class="card__header">
      <div>
        <h3 class="card__title">Gallery Photos ({{ $galleryItems->count() }} items)</h3>
        <p style="font-size: 0.85rem; color: var(--admin-text-muted); margin-top: 4px;">
          Photos displayed in the public gallery and homepage highlights.
        </p>
      </div>
      <a href="{{ route('admin.gallery.create') }}" class="btn btn-primary btn-sm">
        📷 Upload New Photo
      </a>
    </div>

    <div class="gallery-admin-grid">
      @forelse($galleryItems as $item)
        <div class="gallery-admin-card">
          <img src="{{ asset($item->image_path) }}" alt="{{ $item->title }}" loading="lazy">
          <div class="gallery-admin-info">
            <div>
              <div style="font-weight: 700; color: #fff; font-size: 0.95rem;">{{ $item->title }}</div>
              <div style="font-size: 0.75rem; color: var(--admin-primary); text-transform: uppercase; margin-top: 2px;">
                {{ $item->category }}
              </div>
              @if($item->caption)
                <div style="font-size: 0.8rem; color: var(--admin-text-muted); margin-top: 6px;">
                  {{ \Illuminate\Support\Str::limit($item->caption, 50) }}
                </div>
              @endif
            </div>

            <div style="margin-top: 14px; display: flex; justify-content: flex-end;">
              <form action="{{ route('admin.gallery.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Delete this gallery photo?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
              </form>
            </div>
          </div>
        </div>
      @empty
        <div style="grid-column: 1/-1; text-align: center; color: #64748b; padding: 40px;">
          No photos uploaded yet.
        </div>
      @endforelse
    </div>
  </div>
@endsection
