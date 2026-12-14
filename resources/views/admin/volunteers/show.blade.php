@extends('admin.layouts.admin')

@section('title', 'Volunteer Application')
@section('page_title', 'Volunteer: ' . $volunteer->name)

@section('content')
  <div style="margin-bottom: 20px;">
    <a href="{{ route('admin.volunteers.index') }}" class="btn btn-outline btn-sm">&larr; Back to Volunteers</a>
  </div>

  <div class="card" style="max-width: 800px;">
    <div class="card__header">
      <div>
        <h3 class="card__title">{{ $volunteer->name }}</h3>
        <p style="font-size: 0.85rem; color: var(--admin-text-muted); margin-top: 4px;">
          Applied: {{ $volunteer->created_at->format('F d, Y \a\t h:i A') }} ({{ $volunteer->created_at->diffForHumans() }})
        </p>
      </div>
      <form action="{{ route('admin.volunteers.destroy', $volunteer->id) }}" method="POST" onsubmit="return confirm('Delete this application?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
      </form>
    </div>

    <div style="background: rgba(0,0,0,0.2); border-radius: 8px; padding: 20px; margin-bottom: 24px;">
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 16px; padding-bottom: 16px; border-bottom: 1px solid var(--admin-card-border);">
        <div>
          <span style="font-size: 0.75rem; color: #64748b; text-transform: uppercase;">Email</span>
          <div><a href="mailto:{{ $volunteer->email }}" style="color: var(--admin-primary); text-decoration: none;">{{ $volunteer->email }}</a></div>
        </div>
        <div>
          <span style="font-size: 0.75rem; color: #64748b; text-transform: uppercase;">Phone Number</span>
          <div><a href="tel:{{ $volunteer->phone }}" style="color: #cbd5e1; text-decoration: none;">{{ $volunteer->phone }}</a></div>
        </div>
        <div>
          <span style="font-size: 0.75rem; color: #64748b; text-transform: uppercase;">Area of Interest</span>
          <div style="font-weight: 600; color: #fff; text-transform: capitalize;">{{ $volunteer->interests ?: 'General' }}</div>
        </div>
      </div>

      <div>
        <span style="font-size: 0.75rem; color: #64748b; text-transform: uppercase; display: block; margin-bottom: 8px;">Applicant Message / Notes</span>
        <div style="font-size: 0.95rem; line-height: 1.7; color: #e2e8f0; white-space: pre-wrap;">{{ $volunteer->message ?: 'No message provided.' }}</div>
      </div>
    </div>

    <!-- Status & Admin Notes Form -->
    <form action="{{ route('admin.volunteers.update', $volunteer->id) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="status">Application Status</label>
          <select name="status" id="status" class="form-control">
            <option value="pending" {{ $volunteer->status === 'pending' ? 'selected' : '' }}>Pending Review</option>
            <option value="contacted" {{ $volunteer->status === 'contacted' ? 'selected' : '' }}>Contacted</option>
            <option value="approved" {{ $volunteer->status === 'approved' ? 'selected' : '' }}>Approved / Active Volunteer</option>
            <option value="declined" {{ $volunteer->status === 'declined' ? 'selected' : '' }}>Declined</option>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="admin_notes">Internal Coordinator Notes</label>
        <textarea name="admin_notes" id="admin_notes" rows="3" class="form-control" placeholder="e.g. Spoke on phone, assigned to education camp starting next Sunday...">{{ old('admin_notes', $volunteer->admin_notes) }}</textarea>
      </div>

      <div style="display: flex; gap: 12px; margin-top: 20px;">
        <button type="submit" class="btn btn-primary">Update Status</button>
        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $volunteer->phone) }}" target="_blank" class="btn btn-outline">
          💬 WhatsApp
        </a>
        <a href="tel:{{ $volunteer->phone }}" class="btn btn-outline">
          📞 Call
        </a>
      </div>
    </form>
  </div>
@endsection
