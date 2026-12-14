@extends('admin.layouts.admin')

@section('title', 'Edit Section: ' . $section->section_key)
@section('page_title', 'Edit Section: ' . ucfirst($section->page_slug) . ' → ' . $section->section_key)

@section('content')
  <div style="margin-bottom: 20px;">
    <a href="{{ route('admin.pages.index', ['pageSlug' => $section->page_slug]) }}" class="btn btn-outline btn-sm">
      &larr; Back to {{ $pages[$section->page_slug] ?? ucfirst($section->page_slug) }} Sections
    </a>
  </div>

  <div class="card">
    <div class="card__header">
      <div>
        <h3 class="card__title">Editing Section: <span style="color: var(--admin-primary);">{{ $section->section_key }}</span></h3>
        <p style="font-size: 0.85rem; color: var(--admin-text-muted); margin-top: 4px;">
          Page: <strong>{{ $pages[$section->page_slug] ?? ucfirst($section->page_slug) }}</strong>
        </p>
      </div>
      <div>
        <span style="font-family: monospace; background: rgba(255,255,255,0.06); padding: 6px 12px; border-radius: 6px; font-size: 0.85rem;">
          {{ $section->page_slug }}.{{ $section->section_key }}
        </span>
      </div>
    </div>

    <form action="{{ route('admin.pages.update', $section->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="badge">Section Badge / Tagline Pill</label>
          <input type="text" name="badge" id="badge" class="form-control" value="{{ old('badge', $section->badge) }}" placeholder="e.g. Our Mission, Reg. No. 28/2026">
          <div class="form-hint">Small tag pill displayed above main heading.</div>
        </div>

        <div class="form-group">
          <label class="form-label" for="is_active">Section Status</label>
          <div style="padding-top: 10px;">
            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; color: #fff;">
              <input type="checkbox" name="is_active" value="1" {{ old('is_active', $section->is_active) ? 'checked' : '' }}>
              <span>Show this section on the live website</span>
            </label>
          </div>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="title">Section Heading / Title</label>
        <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $section->title) }}" placeholder="Section Main Title">
        <div class="form-hint">Supports inline tags like <code>&lt;em&gt;Lives,&lt;/em&gt;</code> and <code>&lt;br&gt;</code> for styling.</div>
      </div>

      <div class="form-group">
        <label class="form-label" for="subtitle">Subtitle / Lead Description</label>
        <textarea name="subtitle" id="subtitle" rows="3" class="form-control" placeholder="Brief introductory paragraph...">{{ old('subtitle', $section->subtitle) }}</textarea>
      </div>

      <div class="form-group">
        <label class="form-label" for="content">Body Content / Long Description</label>
        <textarea name="content" id="content" rows="6" class="form-control" placeholder="Full section story or text (separate paragraphs with blank lines)...">{{ old('content', $section->content) }}</textarea>
      </div>

      <!-- Image / Banner Upload -->
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Current Image / Banner</label>
          @if($section->image_path)
            <div style="margin-bottom: 12px;">
              <img src="{{ asset($section->image_path) }}" alt="Section Image" style="max-width: 240px; max-height: 140px; border-radius: 8px; border: 1px solid var(--admin-card-border); object-fit: cover;">
              <div style="font-size: 0.75rem; color: #94a3b8; margin-top: 4px;">Path: {{ $section->image_path }}</div>
            </div>
          @else
            <div style="padding: 20px; background: rgba(0,0,0,0.2); border-radius: 8px; color: #64748b; font-size: 0.85rem; margin-bottom: 12px;">
              No image currently assigned.
            </div>
          @endif
        </div>

        <div class="form-group">
          <label class="form-label" for="image">Replace / Upload New Image</label>
          <input type="file" name="image" id="image" class="form-control" accept="image/*">
          <div class="form-hint">Supported formats: JPG, PNG, WebP, SVG. Max 4MB.</div>
        </div>
      </div>

      <!-- Call to Action Buttons -->
      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="button_text">Button Text (CTA)</label>
          <input type="text" name="button_text" id="button_text" class="form-control" value="{{ old('button_text', $section->button_text) }}" placeholder="e.g. Make a Difference, Learn More">
        </div>
        <div class="form-group">
          <label class="form-label" for="button_url">Button Link (URL)</label>
          <input type="text" name="button_url" id="button_url" class="form-control" value="{{ old('button_url', $section->button_url) }}" placeholder="e.g. /donate, #volunteer-form">
        </div>
      </div>

      <!-- Structured Metadata JSON Editor (for counters, lists, cards) -->
      @if(!empty($section->metadata))
        <div class="form-group" style="margin-top: 24px; padding-top: 20px; border-top: 1px solid var(--admin-card-border);">
          <label class="form-label" for="metadata_json">
            Advanced Structured Metadata (JSON)
            <span style="font-size: 0.75rem; font-weight: normal; color: var(--admin-primary); margin-left: 8px;">
              Counters, slides, pillars &amp; structured cards
            </span>
          </label>
          <textarea name="metadata_json" id="metadata_json" rows="8" class="form-control" style="font-family: monospace; font-size: 0.85rem; background: #070c12;">{{ json_encode($section->metadata, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</textarea>
          <div class="form-hint">You can adjust structured numbers, pillar text, cards, or hero slides directly in JSON format.</div>
        </div>
      @endif

      <div style="margin-top: 32px; display: flex; gap: 12px;">
        <button type="submit" class="btn btn-primary">
          💾 Save Changes
        </button>
        <a href="{{ route('admin.pages.index', ['pageSlug' => $section->page_slug]) }}" class="btn btn-outline">
          Cancel
        </a>
      </div>
    </form>
  </div>
@endsection
