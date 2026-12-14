@extends('admin.layouts.admin')

@section('title', 'Admin Dashboard')
@section('page_title', 'Dashboard Overview')

@section('content')
  <style>
    .metrics-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 20px;
      margin-bottom: 28px;
    }
    .metric-card {
      background: var(--admin-card-bg);
      border: 1px solid var(--admin-card-border);
      border-radius: 12px;
      padding: 20px;
      display: flex;
      align-items: center;
      gap: 16px;
      transition: transform 0.2s, border-color 0.2s;
    }
    .metric-card:hover {
      transform: translateY(-2px);
      border-color: #334155;
    }
    .metric-icon {
      width: 48px;
      height: 48px;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
    }
    .metric-icon--emerald { background: rgba(16, 185, 129, 0.15); color: #10b981; }
    .metric-icon--blue { background: rgba(59, 130, 246, 0.15); color: #3b82f6; }
    .metric-icon--amber { background: rgba(245, 158, 11, 0.15); color: #f59e0b; }
    .metric-icon--rose { background: rgba(244, 63, 94, 0.15); color: #f43f5e; }
    .metric-number {
      font-size: 1.5rem;
      font-weight: 800;
      color: #fff;
    }
    .metric-label {
      font-size: 0.8rem;
      color: var(--admin-text-muted);
      margin-top: 2px;
    }

    .quick-actions {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap: 12px;
      margin-bottom: 28px;
    }
    .quick-action-btn {
      background: #141f2b;
      border: 1px solid var(--admin-card-border);
      border-radius: 10px;
      padding: 14px;
      text-align: center;
      text-decoration: none;
      color: #cbd5e1;
      font-size: 0.85rem;
      font-weight: 600;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 8px;
      transition: all 0.2s;
    }
    .quick-action-btn:hover {
      background: #1e293b;
      color: #fff;
      border-color: var(--admin-primary);
    }
    .quick-action-btn span:first-child {
      font-size: 1.4rem;
    }
  </style>

  <!-- Metrics Grid -->
  <div class="metrics-grid">
    <div class="metric-card">
      <div class="metric-icon metric-icon--rose">✉️</div>
      <div>
        <div class="metric-number">{{ $counts['unread_messages'] }}</div>
        <div class="metric-label">Unread Messages ({{ $counts['total_messages'] }} total)</div>
      </div>
    </div>

    <div class="metric-card">
      <div class="metric-icon metric-icon--amber">🤝</div>
      <div>
        <div class="metric-number">{{ $counts['pending_volunteers'] }}</div>
        <div class="metric-label">Pending Volunteers ({{ $counts['total_volunteers'] }} total)</div>
      </div>
    </div>

    <div class="metric-card">
      <div class="metric-icon metric-icon--emerald">🌟</div>
      <div>
        <div class="metric-number">{{ $counts['initiatives'] }}</div>
        <div class="metric-label">Active Initiatives</div>
      </div>
    </div>

    <div class="metric-card">
      <div class="metric-icon metric-icon--blue">📅</div>
      <div>
        <div class="metric-number">{{ $counts['events'] }}</div>
        <div class="metric-label">Total Events</div>
      </div>
    </div>
  </div>

  <!-- Quick Page Content Shortcuts -->
  <div class="card">
    <div class="card__header">
      <h3 class="card__title">⚡ Quick Page Section Editors</h3>
      <a href="{{ route('admin.pages.index') }}" class="btn btn-outline btn-sm">All 8 Pages &rarr;</a>
    </div>
    <div class="quick-actions">
      <a href="{{ route('admin.pages.index', ['pageSlug' => 'home']) }}" class="quick-action-btn">
        <span>🏠</span>
        <span>Edit Home Page</span>
      </a>
      <a href="{{ route('admin.pages.index', ['pageSlug' => 'about']) }}" class="quick-action-btn">
        <span>📖</span>
        <span>Edit About Page</span>
      </a>
      <a href="{{ route('admin.pages.index', ['pageSlug' => 'founder']) }}" class="quick-action-btn">
        <span>👤</span>
        <span>Edit Founder Page</span>
      </a>
      <a href="{{ route('admin.pages.index', ['pageSlug' => 'donate']) }}" class="quick-action-btn">
        <span>🕊️</span>
        <span>Edit Donate Page</span>
      </a>
      <a href="{{ route('admin.initiatives.create') }}" class="quick-action-btn">
        <span>➕</span>
        <span>Add Initiative</span>
      </a>
      <a href="{{ route('admin.events.create') }}" class="quick-action-btn">
        <span>➕</span>
        <span>Add Event</span>
      </a>
      <a href="{{ route('admin.gallery.create') }}" class="quick-action-btn">
        <span>📷</span>
        <span>Upload Photo</span>
      </a>
    </div>
  </div>

  <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 24px;">
    <!-- Recent Messages -->
    <div class="card">
      <div class="card__header">
        <h3 class="card__title">Recent Contact Inquiries</h3>
        <a href="{{ route('admin.contacts.index') }}" class="btn btn-outline btn-sm">View All</a>
      </div>

      <div class="table-container">
        <table class="admin-table">
          <thead>
            <tr>
              <th>From</th>
              <th>Subject</th>
              <th>Date</th>
              <th>Status</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            @forelse($recentMessages as $msg)
              <tr>
                <td>
                  <strong>{{ $msg->name }}</strong><br>
                  <span style="font-size: 0.75rem; color: #94a3b8;">{{ $msg->email }}</span>
                </td>
                <td>{{ \Illuminate\Support\Str::limit($msg->subject, 24) }}</td>
                <td>{{ $msg->created_at->diffForHumans() }}</td>
                <td>
                  @if($msg->is_read)
                    <span style="color: #64748b; font-size: 0.75rem;">Read</span>
                  @else
                    <span style="color: #ef4444; font-weight: 700; font-size: 0.75rem;">New</span>
                  @endif
                </td>
                <td>
                  <a href="{{ route('admin.contacts.show', $msg->id) }}" class="btn btn-outline btn-sm">View</a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" style="text-align: center; color: #64748b; padding: 24px;">No contact inquiries received yet.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <!-- Recent Volunteers -->
    <div class="card">
      <div class="card__header">
        <h3 class="card__title">Recent Volunteer Applications</h3>
        <a href="{{ route('admin.volunteers.index') }}" class="btn btn-outline btn-sm">View All</a>
      </div>

      <div class="table-container">
        <table class="admin-table">
          <thead>
            <tr>
              <th>Applicant</th>
              <th>Interest</th>
              <th>Phone</th>
              <th>Status</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            @forelse($recentVolunteers as $vol)
              <tr>
                <td>
                  <strong>{{ $vol->name }}</strong><br>
                  <span style="font-size: 0.75rem; color: #94a3b8;">{{ $vol->email }}</span>
                </td>
                <td>{{ ucfirst($vol->interests ?? 'General') }}</td>
                <td>{{ $vol->phone }}</td>
                <td>
                  @if($vol->status === 'pending')
                    <span style="color: #f59e0b; font-weight: 700; font-size: 0.75rem;">Pending</span>
                  @elseif($vol->status === 'approved')
                    <span style="color: #10b981; font-weight: 700; font-size: 0.75rem;">Approved</span>
                  @else
                    <span style="color: #64748b; font-size: 0.75rem;">{{ ucfirst($vol->status) }}</span>
                  @endif
                </td>
                <td>
                  <a href="{{ route('admin.volunteers.show', $vol->id) }}" class="btn btn-outline btn-sm">Review</a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" style="text-align: center; color: #64748b; padding: 24px;">No volunteer applications submitted yet.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
@endsection
