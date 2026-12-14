@extends('admin.layouts.admin')

@section('title', 'Volunteer Applications')
@section('page_title', 'Volunteer Requests')

@section('content')
  <div class="card">
    <div class="card__header">
      <div>
        <h3 class="card__title">Volunteer Applications ({{ $volunteers->total() }})</h3>
        <p style="font-size: 0.85rem; color: var(--admin-text-muted); margin-top: 4px;">
          Submissions received from the volunteer registration form on the homepage.
        </p>
      </div>
    </div>

    <div class="table-container">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Applicant</th>
            <th>Phone</th>
            <th>Interest</th>
            <th>Submitted</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($volunteers as $vol)
            <tr>
              <td>
                <div style="font-weight: 700; color: #fff;">{{ $vol->name }}</div>
                <div style="font-size: 0.75rem; color: var(--admin-text-muted);">{{ $vol->email }}</div>
              </td>
              <td>{{ $vol->phone }}</td>
              <td>
                <span style="background: rgba(255,255,255,0.06); padding: 3px 8px; border-radius: 4px; font-size: 0.8rem; text-transform: capitalize;">
                  {{ $vol->interests ?: 'General' }}
                </span>
              </td>
              <td>{{ $vol->created_at->format('M d, Y') }}</td>
              <td>
                @if($vol->status === 'pending')
                  <span style="color: #f59e0b; font-weight: 700; font-size: 0.8rem;">● Pending</span>
                @elseif($vol->status === 'contacted')
                  <span style="color: #3b82f6; font-weight: 600; font-size: 0.8rem;">● Contacted</span>
                @elseif($vol->status === 'approved')
                  <span style="color: #10b981; font-weight: 700; font-size: 0.8rem;">● Approved</span>
                @else
                  <span style="color: #ef4444; font-size: 0.8rem;">● Declined</span>
                @endif
              </td>
              <td>
                <div style="display: flex; gap: 8px;">
                  <a href="{{ route('admin.volunteers.show', $vol->id) }}" class="btn btn-primary btn-sm">Review</a>
                  <form action="{{ route('admin.volunteers.destroy', $vol->id) }}" method="POST" onsubmit="return confirm('Delete this volunteer application?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" style="text-align: center; color: #64748b; padding: 32px;">No volunteer applications found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if($volunteers->hasPages())
      <div style="margin-top: 20px;">
        {{ $volunteers->links() }}
      </div>
    @endif
  </div>
@endsection
