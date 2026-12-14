@extends('admin.layouts.admin')

@section('title', 'Add Initiative')
@section('page_title', 'Create New Initiative')

@section('content')
  <div style="margin-bottom: 20px;">
    <a href="{{ route('admin.initiatives.index') }}" class="btn btn-outline btn-sm">&larr; Back to Initiatives</a>
  </div>

  <div class="card" style="max-width: 800px;">
    <div class="card__header">
      <h3 class="card__title">Initiative Details</h3>
    </div>

    <form action="{{ route('admin.initiatives.store') }}" method="POST" enctype="multipart/form-data">
      @csrf

      <div class="form-group">
        <label class="form-label" for="title">Title *</label>
        <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" required placeholder="e.g. Healthcare Access">
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="category">Category</label>
          <input type="text" name="category" id="category" class="form-control" value="{{ old('category') }}" placeholder="e.g. Healthcare, Education">
        </div>
        <div class="form-group">
          <label class="form-label" for="target_beneficiaries">Target Beneficiaries</label>
          <input type="text" name="target_beneficiaries" id="target_beneficiaries" class="form-control" value="{{ old('target_beneficiaries') }}" placeholder="e.g. 10,000+ Patients">
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="short_description">Short Description *</label>
        <textarea name="short_description" id="short_description" rows="3" class="form-control" required placeholder="Summary shown on the cards...">{{ old('short_description') }}</textarea>
      </div>

      <div class="form-group">
        <label class="form-label" for="full_description">Full Description</label>
        <textarea name="full_description" id="full_description" rows="5" class="form-control" placeholder="Detailed program description...">{{ old('full_description') }}</textarea>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="image">Cover Image</label>
          <input type="file" name="image" id="image" class="form-control" accept="image/*">
        </div>
        <div class="form-group">
          <label class="form-label" for="order">Display Order</label>
          <input type="number" name="order" id="order" class="form-control" value="{{ old('order', 0) }}">
        </div>
      </div>

      <div class="form-group">
        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; color: #fff;">
          <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
          <span>Active (Visible on frontend)</span>
        </label>
      </div>

      <div style="margin-top: 24px; display: flex; gap: 12px;">
        <button type="submit" class="btn btn-primary">Create Initiative</button>
        <a href="{{ route('admin.initiatives.index') }}" class="btn btn-outline">Cancel</a>
      </div>
    </form>
  </div>
@endsection
