@extends('admin.layouts.admin')

@section('title', 'Manage Events')
@section('page_title', 'Events Manager')

@section('content')
  <div class="card">
    <div class="card__header">
      <div>
        <h3 class="card__title">All Community Events</h3>
        <p style="font-size: 0.85rem; color: var(--admin-text-muted); margin-top: 4px;">
          Manage past and upcoming trust activities and community camps.
        </p>
      </div>
      <a href="{{ route('admin.events.create') }}" class="btn btn-primary btn-sm">
        ➕ Add New Event
      </a>
    </div>

    <div class="table-container">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Event Title</th>
            <th>Date &amp; Time</th>
            <th>Location</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($events as $event)
            <tr>
              <td>
                <div style="font-weight: 700; color: #fff;">{{ $event->title }}</div>
                <div style="font-size: 0.75rem; color: var(--admin-text-muted); margin-top: 2px;">
                  {{ \Illuminate\Support\Str::limit($event->description, 80) }}
                </div>
              </td>
              <td>
                {{ $event->event_date ? $event->event_date->format('M d, Y') : 'TBD' }}<br>
                <span style="font-size: 0.75rem; color: var(--admin-text-muted);">{{ $event->event_time }}</span>
              </td>
              <td>{{ $event->location ?: 'Secunderabad' }}</td>
              <td>
                @if($event->status === 'upcoming')
                  <span style="color: #3b82f6; font-weight: 600; font-size: 0.8rem;">● Upcoming</span>
                @elseif($event->status === 'ongoing')
                  <span style="color: #10b981; font-weight: 600; font-size: 0.8rem;">● Ongoing</span>
                @else
                  <span style="color: #64748b; font-size: 0.8rem;">Completed</span>
                @endif
              </td>
              <td>
                <div style="display: flex; gap: 8px;">
                  <a href="{{ route('admin.events.edit', $event->id) }}" class="btn btn-outline btn-sm">Edit</a>
                  <form action="{{ route('admin.events.destroy', $event->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this event?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" style="text-align: center; color: #64748b; padding: 32px;">No events recorded.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
