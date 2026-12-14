@extends('admin.layouts.admin')

@section('title', 'Manage Initiatives')
@section('page_title', 'Initiatives Manager')

@section('content')
  <div class="card">
    <div class="card__header">
      <div>
        <h3 class="card__title">All Charitable Initiatives</h3>
        <p style="font-size: 0.85rem; color: var(--admin-text-muted); margin-top: 4px;">
          Add, update, or remove initiatives shown on the Initiatives page.
        </p>
      </div>
      <a href="{{ route('admin.initiatives.create') }}" class="btn btn-primary btn-sm">
        ➕ Add New Initiative
      </a>
    </div>

    <div class="table-container">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Initiative</th>
            <th>Category</th>
            <th>Target Beneficiaries</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($initiatives as $init)
            <tr>
              <td>
                <div style="font-weight: 700; color: #fff;">{{ $init->title }}</div>
                <div style="font-size: 0.75rem; color: var(--admin-text-muted); margin-top: 2px;">
                  {{ \Illuminate\Support\Str::limit($init->short_description, 80) }}
                </div>
              </td>
              <td>
                <span style="background: rgba(255,255,255,0.06); padding: 3px 8px; border-radius: 4px; font-size: 0.8rem;">
                  {{ $init->category ?: 'General' }}
                </span>
              </td>
              <td>{{ $init->target_beneficiaries ?: '—' }}</td>
              <td>
                @if($init->is_active)
                  <span style="color: #10b981; font-weight: 600; font-size: 0.8rem;">● Active</span>
                @else
                  <span style="color: #64748b; font-size: 0.8rem;">Inactive</span>
                @endif
              </td>
              <td>
                <div style="display: flex; gap: 8px;">
                  <a href="{{ route('admin.initiatives.edit', $init->id) }}" class="btn btn-outline btn-sm">Edit</a>
                  <form action="{{ route('admin.initiatives.destroy', $init->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this initiative?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" style="text-align: center; color: #64748b; padding: 32px;">No initiatives found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
