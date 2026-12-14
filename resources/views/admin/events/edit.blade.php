@extends('admin.layouts.admin')

@section('title', 'Edit Event')
@section('page_title', 'Edit Event: ' . $event->title)

@section('content')
  <div style="margin-bottom: 20px;">
    <a href="{{ route('admin.events.index') }}" class="btn btn-outline btn-sm">&larr; Back to Events</a>
  </div>

  <div class="card" style="max-width: 800px;">
    <div class="card__header">
      <h3 class="card__title">Update Event</h3>
    </div>

    <form action="{{ route('admin.events.update', $event->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="form-group">
        <label class="form-label" for="title">Event Title *</label>
        <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $event->title) }}" required>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="event_date">Event Date</label>
          <input type="date" name="event_date" id="event_date" class="form-control" value="{{ old('event_date', $event->event_date ? $event->event_date->format('Y-m-d') : '') }}">
        </div>
        <div class="form-group">
          <label class="form-label" for="event_time">Event Time</label>
          <input type="text" name="event_time" id="event_time" class="form-control" value="{{ old('event_time', $event->event_time) }}">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="location">Location / Venue</label>
          <input type="text" name="location" id="location" class="form-control" value="{{ old('location', $event->location) }}">
        </div>
        <div class="form-group">
          <label class="form-label" for="status">Status *</label>
          <select name="status" id="status" class="form-control">
            <option value="upcoming" {{ old('status', $event->status) === 'upcoming' ? 'selected' : '' }}>Upcoming</option>
            <option value="ongoing" {{ old('status', $event->status) === 'ongoing' ? 'selected' : '' }}>Ongoing</option>
            <option value="completed" {{ old('status', $event->status) === 'completed' ? 'selected' : '' }}>Completed</option>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="description">Event Description *</label>
        <textarea name="description" id="description" rows="4" class="form-control" required>{{ old('description', $event->description) }}</textarea>
      </div>

      <div class="form-group">
        <label class="form-label" for="image">Replace Event Photo</label>
        @if($event->image_path)
          <div style="margin-bottom: 8px;">
            <img src="{{ asset($event->image_path) }}" alt="Preview" style="height: 60px; border-radius: 6px;">
          </div>
        @endif
        <input type="file" name="image" id="image" class="form-control" accept="image/*">
      </div>

      <div style="margin-top: 24px; display: flex; gap: 12px;">
        <button type="submit" class="btn btn-primary">Save Changes</button>
        <a href="{{ route('admin.events.index') }}" class="btn btn-outline">Cancel</a>
      </div>
    </form>
  </div>
@endsection
