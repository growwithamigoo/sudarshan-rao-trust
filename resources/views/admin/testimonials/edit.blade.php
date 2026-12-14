@extends('admin.layouts.admin')

@section('title', 'Edit Testimonial')
@section('page_title', 'Edit Testimonial: ' . $testimonial->name)

@section('content')
  <div style="margin-bottom: 20px;">
    <a href="{{ route('admin.testimonials.index') }}" class="btn btn-outline btn-sm">&larr; Back to Testimonials</a>
  </div>

  <div class="card" style="max-width: 700px;">
    <div class="card__header">
      <h3 class="card__title">Update Testimonial</h3>
    </div>

    <form action="{{ route('admin.testimonials.update', $testimonial->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="name">Person's Name *</label>
          <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $testimonial->name) }}" required>
        </div>
        <div class="form-group">
          <label class="form-label" for="role">Role / Designation</label>
          <input type="text" name="role" id="role" class="form-control" value="{{ old('role', $testimonial->role) }}">
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="quote">Quote / Feedback *</label>
        <textarea name="quote" id="quote" rows="4" class="form-control" required>{{ old('quote', $testimonial->quote) }}</textarea>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="rating">Star Rating</label>
          <select name="rating" id="rating" class="form-control">
            <option value="5" {{ $testimonial->rating == 5 ? 'selected' : '' }}>5 Stars (⭐⭐⭐⭐⭐)</option>
            <option value="4" {{ $testimonial->rating == 4 ? 'selected' : '' }}>4 Stars (⭐⭐⭐⭐)</option>
            <option value="3" {{ $testimonial->rating == 3 ? 'selected' : '' }}>3 Stars (⭐⭐⭐)</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label" for="order">Display Order</label>
          <input type="number" name="order" id="order" class="form-control" value="{{ old('order', $testimonial->order) }}">
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="avatar">Replace Avatar / Photo</label>
        @if($testimonial->avatar_path)
          <div style="margin-bottom: 8px;">
            <img src="{{ asset($testimonial->avatar_path) }}" alt="Avatar" style="width: 44px; height: 44px; border-radius: 50%;">
          </div>
        @endif
        <input type="file" name="avatar" id="avatar" class="form-control" accept="image/*">
      </div>

      <div class="form-group">
        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; color: #fff;">
          <input type="checkbox" name="is_active" value="1" {{ old('is_active', $testimonial->is_active) ? 'checked' : '' }}>
          <span>Active (Visible on homepage)</span>
        </label>
      </div>

      <div style="margin-top: 24px; display: flex; gap: 12px;">
        <button type="submit" class="btn btn-primary">Save Changes</button>
        <a href="{{ route('admin.testimonials.index') }}" class="btn btn-outline">Cancel</a>
      </div>
    </form>
  </div>
@endsection
