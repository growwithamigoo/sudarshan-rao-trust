@extends('admin.layouts.admin')

@section('title', 'Add Event')
@section('page_title', 'Create New Event')

@section('content')
  <div style="margin-bottom: 20px;">
    <a href="{{ route('admin.events.index') }}" class="btn btn-outline btn-sm">&larr; Back to Events</a>
  </div>

  <div class="card" style="max-width: 800px;">
    <div class="card__header">
      <h3 class="card__title">Event Details</h3>
    </div>

    <form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data">
      @csrf

      <div class="form-group">
        <label class="form-label" for="title">Event Title *</label>
        <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" required placeholder="e.g. Free Health Camp 2026">
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="event_date">Event Date</label>
          <input type="date" name="event_date" id="event_date" class="form-control" value="{{ old('event_date') }}">
        </div>
        <div class="form-group">
          <label class="form-label" for="event_time">Event Time</label>
          <input type="text" name="event_time" id="event_time" class="form-control" value="{{ old('event_time') }}" placeholder="e.g. 9:00 AM - 4:00 PM">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="location">Location / Venue</label>
          <input type="text" name="location" id="location" class="form-control" value="{{ old('location') }}" placeholder="e.g. Secunderabad Grounds">
        </div>
        <div class="form-group">
          <label class="form-label" for="status">Status *</label>
          <select name="status" id="status" class="form-control">
            <option value="upcoming" {{ old('status') === 'upcoming' ? 'selected' : '' }}>Upcoming</option>
            <option value="ongoing" {{ old('status') === 'ongoing' ? 'selected' : '' }}>Ongoing</option>
            <option value="completed" {{ old('status', 'completed') === 'completed' ? 'selected' : '' }}>Completed</option>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="description">Event Description *</label>
        <textarea name="description" id="description" rows="4" class="form-control" required placeholder="Event highlights, attendees, and impact...">{{ old('description') }}</textarea>
      </div>

      <div class="form-group">
        <label class="form-label" for="image">Event Photo</label>
        <input type="file" name="image" id="image" class="form-control" accept="image/*">
      </div>

      <div style="margin-top: 24px; display: flex; gap: 12px;">
        <button type="submit" class="btn btn-primary">Create Event</button>
        <a href="{{ route('admin.events.index') }}" class="btn btn-outline">Cancel</a>
      </div>
    </form>
  </div>
@endsection
