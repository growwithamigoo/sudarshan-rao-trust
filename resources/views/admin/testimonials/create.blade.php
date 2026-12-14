@extends('admin.layouts.admin')

@section('title', 'Add Testimonial')
@section('page_title', 'Add Testimonial')

@section('content')
  <div style="margin-bottom: 20px;">
    <a href="{{ route('admin.testimonials.index') }}" class="btn btn-outline btn-sm">&larr; Back to Testimonials</a>
  </div>

  <div class="card" style="max-width: 700px;">
    <div class="card__header">
      <h3 class="card__title">Testimonial Details</h3>
    </div>

    <form action="{{ route('admin.testimonials.store') }}" method="POST" enctype="multipart/form-data">
      @csrf

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="name">Person's Name *</label>
          <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required placeholder="e.g. Rajesh Kumar">
        </div>
        <div class="form-group">
          <label class="form-label" for="role">Role / Designation</label>
          <input type="text" name="role" id="role" class="form-control" value="{{ old('role') }}" placeholder="e.g. Parent & Beneficiary">
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="quote">Quote / Feedback *</label>
        <textarea name="quote" id="quote" rows="4" class="form-control" required placeholder="What they said about the trust...">{{ old('quote') }}</textarea>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="rating">Star Rating</label>
          <select name="rating" id="rating" class="form-control">
            <option value="5" selected>5 Stars (⭐⭐⭐⭐⭐)</option>
            <option value="4">4 Stars (⭐⭐⭐⭐)</option>
            <option value="3">3 Stars (⭐⭐⭐)</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label" for="order">Display Order</label>
          <input type="number" name="order" id="order" class="form-control" value="{{ old('order', 0) }}">
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="avatar">Avatar / Profile Photo</label>
        <input type="file" name="avatar" id="avatar" class="form-control" accept="image/*">
      </div>

      <div class="form-group">
        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; color: #fff;">
          <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
          <span>Active (Visible on homepage)</span>
        </label>
      </div>

      <div style="margin-top: 24px; display: flex; gap: 12px;">
        <button type="submit" class="btn btn-primary">Save Testimonial</button>
        <a href="{{ route('admin.testimonials.index') }}" class="btn btn-outline">Cancel</a>
      </div>
    </form>
  </div>
@endsection
