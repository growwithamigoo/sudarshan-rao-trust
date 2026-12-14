@extends('admin.layouts.admin')

@section('title', 'Contact Messages')
@section('page_title', 'Contact Messages')

@section('content')
  <div class="card">
    <div class="card__header">
      <div>
        <h3 class="card__title">User Messages &amp; Inquiries</h3>
        <p style="font-size: 0.85rem; color: var(--admin-text-muted); margin-top: 4px;">
          Submissions received through the Contact Us form.
        </p>
      </div>
    </div>

    <div class="table-container">
      <table class="admin-table">
        <thead>
          <tr>
            <th>From</th>
            <th>Phone</th>
            <th>Subject</th>
            <th>Received</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($messages as $msg)
            <tr style="{{ !$msg->is_read ? 'background: rgba(16, 185, 129, 0.04);' : '' }}">
              <td>
                <div style="font-weight: 700; color: #fff;">{{ $msg->name }}</div>
                <div style="font-size: 0.75rem; color: var(--admin-text-muted);">{{ $msg->email }}</div>
              </td>
              <td>{{ $msg->phone ?: '—' }}</td>
              <td>
                <div style="font-weight: 600; color: #cbd5e1;">{{ $msg->subject }}</div>
                <div style="font-size: 0.75rem; color: #94a3b8;">{{ \Illuminate\Support\Str::limit($msg->message, 60) }}</div>
              </td>
              <td>{{ $msg->created_at->format('M d, Y h:i A') }}</td>
              <td>
                @if(!$msg->is_read)
                  <span style="color: #ef4444; font-weight: 700; font-size: 0.8rem;">● New</span>
                @else
                  <span style="color: #64748b; font-size: 0.8rem;">Read</span>
                @endif
              </td>
              <td>
                <div style="display: flex; gap: 8px;">
                  <a href="{{ route('admin.contacts.show', $msg->id) }}" class="btn btn-primary btn-sm">Read</a>
                  <form action="{{ route('admin.contacts.destroy', $msg->id) }}" method="POST" onsubmit="return confirm('Delete this message?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" style="text-align: center; color: #64748b; padding: 32px;">No messages found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if($messages->hasPages())
      <div style="margin-top: 20px;">
        {{ $messages->links() }}
      </div>
    @endif
  </div>
@endsection
