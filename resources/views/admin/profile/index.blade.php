@extends('admin.layouts.admin')

@section('title', 'Admin Profile')
@section('page_title', 'Admin Profile & Security')

@section('content')
  <div class="card" style="max-width: 600px;">
    <div class="card__header">
      <h3 class="card__title">Profile Information</h3>
    </div>

    <form action="{{ route('admin.profile.update') }}" method="POST">
      @csrf
      @method('PUT')

      <div class="form-group">
        <label class="form-label" for="name">Your Name</label>
        <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $user->name) }}" required>
      </div>

      <div class="form-group">
        <label class="form-label" for="email">Email Address</label>
        <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $user->email) }}" required>
      </div>

      <div style="margin: 28px 0 20px; padding-top: 20px; border-top: 1px solid var(--admin-card-border);">
        <h4 style="font-size: 1rem; color: #fff; margin-bottom: 4px;">Change Password</h4>
        <p style="font-size: 0.8rem; color: var(--admin-text-muted); margin-bottom: 16px;">
          Leave these blank if you do not wish to change your password.
        </p>
      </div>

      <div class="form-group">
        <label class="form-label" for="current_password">Current Password</label>
        <input type="password" name="current_password" id="current_password" class="form-control">
      </div>

      <div class="form-group">
        <label class="form-label" for="new_password">New Password</label>
        <input type="password" name="new_password" id="new_password" class="form-control" minlength="6">
      </div>

      <div class="form-group">
        <label class="form-label" for="new_password_confirmation">Confirm New Password</label>
        <input type="password" name="new_password_confirmation" id="new_password_confirmation" class="form-control" minlength="6">
      </div>

      <div style="margin-top: 24px;">
        <button type="submit" class="btn btn-primary">Save Profile</button>
      </div>
    </form>
  </div>
@endsection
