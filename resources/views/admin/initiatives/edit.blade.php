@extends('admin.layouts.admin')

@section('title', 'Edit Initiative')
@section('page_title', 'Edit Initiative: ' . $initiative->title)

@section('content')
  <div style="margin-bottom: 20px;">
    <a href="{{ route('admin.initiatives.index') }}" class="btn btn-outline btn-sm">&larr; Back to Initiatives</a>
  </div>

  <div class="card" style="max-width: 800px;">
    <div class="card__header">
      <h3 class="card__title">Update Initiative</h3>
    </div>

    <form action="{{ route('admin.initiatives.update', $initiative->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="form-group">
        <label class="form-label" for="title">Title *</label>
        <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $initiative->title) }}" required>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="category">Category</label>
          <input type="text" name="category" id="category" class="form-control" value="{{ old('category', $initiative->category) }}">
        </div>
        <div class="form-group">
          <label class="form-label" for="target_beneficiaries">Target Beneficiaries</label>
          <input type="text" name="target_beneficiaries" id="target_beneficiaries" class="form-control" value="{{ old('target_beneficiaries', $initiative->target_beneficiaries) }}">
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="short_description">Short Description *</label>
        <textarea name="short_description" id="short_description" rows="3" class="form-control" required>{{ old('short_description', $initiative->short_description) }}</textarea>
      </div>

      <div class="form-group">
        <label class="form-label" for="full_description">Full Description</label>
        <textarea name="full_description" id="full_description" rows="5" class="form-control">{{ old('full_description', $initiative->full_description) }}</textarea>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="image">Replace Image</label>
          @if($initiative->image_path)
            <div style="margin-bottom: 8px;">
              <img src="{{ asset($initiative->image_path) }}" alt="Preview" style="height: 60px; border-radius: 6px;">
            </div>
          @endif
          <input type="file" name="image" id="image" class="form-control" accept="image/*">
        </div>
        <div class="form-group">
          <label class="form-label" for="order">Display Order</label>
          <input type="number" name="order" id="order" class="form-control" value="{{ old('order', $initiative->order) }}">
        </div>
      </div>

      <div class="form-group">
        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; color: #fff;">
          <input type="checkbox" name="is_active" value="1" {{ old('is_active', $initiative->is_active) ? 'checked' : '' }}>
          <span>Active (Visible on frontend)</span>
        </label>
      </div>

      <div style="margin-top: 24px; display: flex; gap: 12px;">
        <button type="submit" class="btn btn-primary">Save Changes</button>
        <a href="{{ route('admin.initiatives.index') }}" class="btn btn-outline">Cancel</a>
      </div>
    </form>
  </div>
@endsection
