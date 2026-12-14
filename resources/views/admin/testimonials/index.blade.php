@extends('admin.layouts.admin')

@section('title', 'Manage Testimonials')
@section('page_title', 'Testimonials')

@section('content')
  <div class="card">
    <div class="card__header">
      <div>
        <h3 class="card__title">Donor &amp; Beneficiary Testimonials</h3>
        <p style="font-size: 0.85rem; color: var(--admin-text-muted); margin-top: 4px;">
          Reviews and gratitude quotes featured on the homepage.
        </p>
      </div>
      <a href="{{ route('admin.testimonials.create') }}" class="btn btn-primary btn-sm">
        ➕ Add New Testimonial
      </a>
    </div>

    <div class="table-container">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Author</th>
            <th>Role / Affiliation</th>
            <th>Quote</th>
            <th>Rating</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($testimonials as $testi)
            <tr>
              <td>
                <div style="display: flex; align-items: center; gap: 10px;">
                  @if($testi->avatar_path)
                    <img src="{{ asset($testi->avatar_path) }}" alt="{{ $testi->name }}" style="width: 36px; height: 36px; border-radius: 50%; object-fit: cover;">
                  @else
                    <div style="width: 36px; height: 36px; border-radius: 50%; background: #334155; display: flex; align-items: center; justify-content: center; font-weight: 700; color: #fff; font-size: 0.8rem;">
                      {{ strtoupper(substr($testi->name, 0, 2)) }}
                    </div>
                  @endif
                  <strong>{{ $testi->name }}</strong>
                </div>
              </td>
              <td>{{ $testi->role ?: 'Community Member' }}</td>
              <td style="max-width: 360px;">
                <div style="font-style: italic; color: #cbd5e1; font-size: 0.85rem;">
                  "{{ \Illuminate\Support\Str::limit($testi->quote, 90) }}"
                </div>
              </td>
              <td>{{ str_repeat('⭐', $testi->rating) }}</td>
              <td>
                @if($testi->is_active)
                  <span style="color: #10b981; font-weight: 600; font-size: 0.8rem;">● Active</span>
                @else
                  <span style="color: #64748b; font-size: 0.8rem;">Inactive</span>
                @endif
              </td>
              <td>
                <div style="display: flex; gap: 8px;">
                  <a href="{{ route('admin.testimonials.edit', $testi->id) }}" class="btn btn-outline btn-sm">Edit</a>
                  <form action="{{ route('admin.testimonials.destroy', $testi->id) }}" method="POST" onsubmit="return confirm('Delete this testimonial?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" style="text-align: center; color: #64748b; padding: 32px;">No testimonials found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
