@extends('admin.layouts.admin')

@section('title', 'Manage Page Sections')
@section('page_title', 'Edit Page Sections')

@section('content')
  <!-- Page Selector Tabs -->
  <div class="page-tabs">
    @foreach($pages as $slug => $name)
      <a href="{{ route('admin.pages.index', ['pageSlug' => $slug]) }}" class="page-tab {{ $pageSlug === $slug ? 'active' : '' }}">
        {{ $name }}
      </a>
    @endforeach
  </div>

  <div class="card">
    <div class="card__header">
      <div>
        <h3 class="card__title">Sections for {{ $pages[$pageSlug] ?? ucfirst($pageSlug) }}</h3>
        <p style="font-size: 0.85rem; color: var(--admin-text-muted); margin-top: 4px;">
          Click on any section to customize its text, banner, photos, buttons, and structured content.
        </p>
      </div>
      <a href="{{ route($pageSlug === 'home' ? 'home' : $pageSlug) }}" target="_blank" class="btn btn-outline btn-sm">
        👁️ Preview Page
      </a>
    </div>

    <div class="table-container">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Section Key</th>
            <th>Badge / Label</th>
            <th>Section Heading / Title</th>
            <th>Image / Banner</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($sections as $section)
            <tr>
              <td>
                <span style="font-family: monospace; background: rgba(255,255,255,0.06); padding: 4px 8px; border-radius: 6px; font-weight: 600; color: var(--admin-primary);">
                  {{ $section->section_key }}
                </span>
              </td>
              <td>{{ $section->badge ?: '—' }}</td>
              <td style="max-width: 320px;">
                <div style="font-weight: 600; color: #fff;">
                  {{ strip_tags($section->title ?: '—') }}
                </div>
                @if($section->subtitle)
                  <div style="font-size: 0.75rem; color: #94a3b8; margin-top: 2px;">
                    {{ \Illuminate\Support\Str::limit($section->subtitle, 60) }}
                  </div>
                @endif
              </td>
              <td>
                @if($section->image_path)
                  <img src="{{ asset($section->image_path) }}" alt="Preview" style="width: 60px; height: 38px; object-fit: cover; border-radius: 6px; border: 1px solid var(--admin-card-border);">
                @else
                  <span style="color: #64748b; font-size: 0.8rem;">No Image</span>
                @endif
              </td>
              <td>
                @if($section->is_active)
                  <span style="color: #10b981; font-weight: 600; font-size: 0.8rem;">● Active</span>
                @else
                  <span style="color: #64748b; font-size: 0.8rem;">Inactive</span>
                @endif
              </td>
              <td>
                <a href="{{ route('admin.pages.edit', $section->id) }}" class="btn btn-primary btn-sm">
                  ✏️ Edit Section
                </a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" style="text-align: center; color: #64748b; padding: 32px;">
                No sections configured for this page yet.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
