@extends('admin.layouts.admin')

@section('title', 'Upload Photo')
@section('page_title', 'Upload Photo to Gallery')

@section('content')
  <div style="margin-bottom: 20px;">
    <a href="{{ route('admin.gallery.index') }}" class="btn btn-outline btn-sm">&larr; Back to Gallery</a>
  </div>

  <div class="card" style="max-width: 600px;">
    <div class="card__header">
      <h3 class="card__title">Upload New Photo</h3>
    </div>

    <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data">
      @csrf

      <div class="form-group">
        <label class="form-label" for="image">Choose Image File *</label>
        <input type="file" name="image" id="image" class="form-control" accept="image/*" required>
        <div class="form-hint">Supports JPG, PNG, WebP up to 5MB.</div>
      </div>

      <div class="form-group">
        <label class="form-label" for="title">Title / Name *</label>
        <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" required placeholder="e.g. Health Camp Consultation">
      </div>

      <div class="form-group">
        <label class="form-label" for="category">Category *</label>
        <select name="category" id="category" class="form-control" required>
          <option value="education">Education</option>
          <option value="healthcare">Healthcare</option>
          <option value="food">Food Distribution</option>
          <option value="empowerment">Women Empowerment</option>
          <option value="community">Community Welfare</option>
          <option value="youth">Youth Development</option>
        </select>
      </div>

      <div class="form-group">
        <label class="form-label" for="caption">Caption (Optional)</label>
        <input type="text" name="caption" id="caption" class="form-control" value="{{ old('caption') }}" placeholder="Brief photo description...">
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="order">Display Order</label>
          <input type="number" name="order" id="order" class="form-control" value="{{ old('order', 0) }}">
        </div>
        <div class="form-group" style="padding-top: 28px;">
          <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; color: #fff;">
            <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', true) ? 'checked' : '' }}>
            <span>Featured in Highlights</span>
          </label>
        </div>
      </div>

      <div style="margin-top: 24px; display: flex; gap: 12px;">
        <button type="submit" class="btn btn-primary">Upload Photo</button>
        <a href="{{ route('admin.gallery.index') }}" class="btn btn-outline">Cancel</a>
      </div>
    </form>
  </div>
@endsection
