@extends('admin.layouts.admin')

@section('title', 'View Message')
@section('page_title', 'Message from: ' . $message->name)

@section('content')
  <div style="margin-bottom: 20px;">
    <a href="{{ route('admin.contacts.index') }}" class="btn btn-outline btn-sm">&larr; Back to Messages</a>
  </div>

  <div class="card" style="max-width: 800px;">
    <div class="card__header">
      <div>
        <h3 class="card__title">{{ $message->subject }}</h3>
        <p style="font-size: 0.85rem; color: var(--admin-text-muted); margin-top: 4px;">
          Received: {{ $message->created_at->format('F d, Y \a\t h:i A') }} ({{ $message->created_at->diffForHumans() }})
        </p>
      </div>
      <form action="{{ route('admin.contacts.destroy', $message->id) }}" method="POST" onsubmit="return confirm('Delete this message?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
      </form>
    </div>

    <div style="background: rgba(0,0,0,0.2); border-radius: 8px; padding: 20px; margin-bottom: 24px;">
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 16px; padding-bottom: 16px; border-bottom: 1px solid var(--admin-card-border);">
        <div>
          <span style="font-size: 0.75rem; color: #64748b; text-transform: uppercase;">From Name</span>
          <div style="font-weight: 700; color: #fff; font-size: 1rem;">{{ $message->name }}</div>
        </div>
        <div>
          <span style="font-size: 0.75rem; color: #64748b; text-transform: uppercase;">Email Address</span>
          <div><a href="mailto:{{ $message->email }}" style="color: var(--admin-primary); text-decoration: none;">{{ $message->email }}</a></div>
        </div>
        <div>
          <span style="font-size: 0.75rem; color: #64748b; text-transform: uppercase;">Phone Number</span>
          <div><a href="tel:{{ $message->phone }}" style="color: #cbd5e1; text-decoration: none;">{{ $message->phone ?: 'Not provided' }}</a></div>
        </div>
      </div>

      <div>
        <span style="font-size: 0.75rem; color: #64748b; text-transform: uppercase; display: block; margin-bottom: 8px;">Message Content</span>
        <div style="font-size: 0.95rem; line-height: 1.7; color: #e2e8f0; white-space: pre-wrap;">{{ $message->message }}</div>
      </div>
    </div>

    <!-- Admin Notes Form -->
    <form action="{{ route('admin.contacts.update', $message->id) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="form-group">
        <label class="form-label" for="admin_notes">Internal Admin Notes / Action Taken</label>
        <textarea name="admin_notes" id="admin_notes" rows="3" class="form-control" placeholder="e.g. Replied via email on March 18, transferred to medical team...">{{ old('admin_notes', $message->admin_notes) }}</textarea>
      </div>

      <div class="form-group">
        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; color: #fff;">
          <input type="checkbox" name="is_read" value="1" {{ $message->is_read ? 'checked' : '' }}>
          <span>Mark as Read</span>
        </label>
      </div>

      <div style="display: flex; gap: 12px; margin-top: 20px;">
        <button type="submit" class="btn btn-primary">Save Notes</button>
        <a href="mailto:{{ $message->email }}?subject=Re: {{ rawurlencode($message->subject) }}" class="btn btn-outline">
          ✉️ Reply via Email
        </a>
      </div>
    </form>
  </div>
@endsection
