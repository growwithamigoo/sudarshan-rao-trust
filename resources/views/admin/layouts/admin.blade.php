<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Admin Dashboard') | {{ \App\Models\SiteSetting::get('trust_name', 'Sudarshan Rao Trust') }}</title>
  <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🛡️</text></svg>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;1,400&display=swap" rel="stylesheet">

  <style>
    :root {
      --admin-bg: #0d131a;
      --admin-card-bg: #141d26;
      --admin-card-border: #22303e;
      --admin-sidebar: #0f1721;
      --admin-text: #e2e8f0;
      --admin-text-muted: #94a3b8;
      --admin-primary: #10b981;
      --admin-primary-hover: #059669;
      --admin-primary-light: rgba(16, 185, 129, 0.12);
      --admin-accent: #f59e0b;
      --admin-danger: #ef4444;
      --admin-font: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: var(--admin-font);
      background-color: var(--admin-bg);
      color: var(--admin-text);
      display: flex;
      min-height: 100vh;
      overflow-x: hidden;
    }

    /* Sidebar */
    .sidebar {
      width: 280px;
      background-color: var(--admin-sidebar);
      border-right: 1px solid var(--admin-card-border);
      display: flex;
      flex-direction: column;
      position: fixed;
      top: 0;
      bottom: 0;
      left: 0;
      z-index: 100;
    }
    .sidebar__brand {
      padding: 24px 20px;
      display: flex;
      align-items: center;
      gap: 12px;
      border-bottom: 1px solid var(--admin-card-border);
    }
    .sidebar__logo-badge {
      width: 40px;
      height: 40px;
      border-radius: 10px;
      background: linear-gradient(135deg, #10b981, #047857);
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 800;
      color: #fff;
      font-size: 1.1rem;
      box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }
    .sidebar__brand-text h2 {
      font-size: 0.95rem;
      font-weight: 700;
      color: #fff;
      line-height: 1.2;
    }
    .sidebar__brand-text span {
      font-size: 0.75rem;
      color: var(--admin-primary);
      text-transform: uppercase;
      letter-spacing: 0.05em;
      font-weight: 600;
    }

    .sidebar__nav {
      flex: 1;
      padding: 20px 12px;
      overflow-y: auto;
      display: flex;
      flex-direction: column;
      gap: 4px;
    }
    .sidebar__section-title {
      font-size: 0.7rem;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      color: #64748b;
      padding: 12px 12px 6px;
      font-weight: 700;
    }
    .sidebar__link {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 10px 14px;
      border-radius: 8px;
      color: var(--admin-text-muted);
      text-decoration: none;
      font-size: 0.9rem;
      font-weight: 500;
      transition: all 0.2s ease;
    }
    .sidebar__link:hover {
      color: #fff;
      background: rgba(255, 255, 255, 0.05);
    }
    .sidebar__link.active {
      color: #fff;
      background: var(--admin-primary-light);
      border-left: 3px solid var(--admin-primary);
      font-weight: 600;
    }
    .sidebar__link-left {
      display: flex;
      align-items: center;
      gap: 12px;
    }
    .sidebar__badge {
      background: var(--admin-primary);
      color: #0d131a;
      font-size: 0.7rem;
      font-weight: 700;
      padding: 2px 7px;
      border-radius: 999px;
    }
    .sidebar__badge--danger {
      background: var(--admin-danger);
      color: #fff;
    }
    .sidebar__badge--amber {
      background: var(--admin-accent);
      color: #000;
    }

    .sidebar__footer {
      padding: 16px 20px;
      border-top: 1px solid var(--admin-card-border);
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .sidebar__user-info {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .sidebar__avatar {
      width: 34px;
      height: 34px;
      border-radius: 50%;
      background: #334155;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 700;
      font-size: 0.85rem;
      color: #cbd5e1;
    }

    /* Main Area */
    .main-wrapper {
      margin-left: 280px;
      flex: 1;
      display: flex;
      flex-direction: column;
      min-width: 0;
    }

    /* Topbar */
    .topbar {
      height: 64px;
      background: var(--admin-sidebar);
      border-bottom: 1px solid var(--admin-card-border);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 32px;
      position: sticky;
      top: 0;
      z-index: 90;
    }
    .topbar__title {
      font-size: 1.15rem;
      font-weight: 700;
      color: #fff;
    }
    .topbar__actions {
      display: flex;
      align-items: center;
      gap: 16px;
    }
    .btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 8px 16px;
      border-radius: 8px;
      font-size: 0.875rem;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
      border: 1px solid transparent;
      transition: all 0.2s;
    }
    .btn-primary {
      background: var(--admin-primary);
      color: #0b1511;
    }
    .btn-primary:hover {
      background: var(--admin-primary-hover);
      color: #fff;
    }
    .btn-outline {
      background: transparent;
      border-color: var(--admin-card-border);
      color: var(--admin-text);
    }
    .btn-outline:hover {
      background: rgba(255, 255, 255, 0.05);
      border-color: #475569;
    }
    .btn-danger {
      background: rgba(239, 68, 68, 0.15);
      color: var(--admin-danger);
      border-color: rgba(239, 68, 68, 0.3);
    }
    .btn-danger:hover {
      background: var(--admin-danger);
      color: #fff;
    }
    .btn-sm {
      padding: 4px 10px;
      font-size: 0.775rem;
    }

    /* Content */
    .content {
      padding: 32px;
      flex: 1;
    }

    /* Cards */
    .card {
      background: var(--admin-card-bg);
      border: 1px solid var(--admin-card-border);
      border-radius: 12px;
      padding: 24px;
      margin-bottom: 24px;
    }
    .card__header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 20px;
      padding-bottom: 14px;
      border-bottom: 1px solid var(--admin-card-border);
    }
    .card__title {
      font-size: 1.1rem;
      font-weight: 700;
      color: #fff;
    }

    /* Forms */
    .form-group {
      margin-bottom: 20px;
    }
    .form-label {
      display: block;
      font-size: 0.85rem;
      font-weight: 600;
      color: #cbd5e1;
      margin-bottom: 8px;
    }
    .form-control {
      width: 100%;
      background: #0d141d;
      border: 1px solid var(--admin-card-border);
      border-radius: 8px;
      padding: 10px 14px;
      color: #fff;
      font-family: inherit;
      font-size: 0.9rem;
      outline: none;
      transition: border-color 0.2s;
    }
    .form-control:focus {
      border-color: var(--admin-primary);
      box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.2);
    }
    .form-hint {
      font-size: 0.75rem;
      color: var(--admin-text-muted);
      margin-top: 5px;
    }
    .form-row {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 16px;
    }

    /* Tables */
    .table-container {
      overflow-x: auto;
    }
    table.admin-table {
      width: 100%;
      border-collapse: collapse;
      text-align: left;
    }
    table.admin-table th {
      padding: 12px 16px;
      font-size: 0.75rem;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: #64748b;
      border-bottom: 1px solid var(--admin-card-border);
    }
    table.admin-table td {
      padding: 16px;
      border-bottom: 1px solid var(--admin-card-border);
      font-size: 0.875rem;
      color: #cbd5e1;
    }
    table.admin-table tr:hover td {
      background: rgba(255, 255, 255, 0.02);
    }

    /* Alert Banners */
    .alert {
      padding: 14px 18px;
      border-radius: 8px;
      margin-bottom: 24px;
      display: flex;
      align-items: center;
      gap: 12px;
      font-size: 0.9rem;
    }
    .alert-success {
      background: rgba(16, 185, 129, 0.15);
      border: 1px solid rgba(16, 185, 129, 0.3);
      color: #34d399;
    }
    .alert-danger {
      background: rgba(239, 68, 68, 0.15);
      border: 1px solid rgba(239, 68, 68, 0.3);
      color: #f87171;
    }

    /* Page Tabs */
    .page-tabs {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      margin-bottom: 24px;
      padding-bottom: 16px;
      border-bottom: 1px solid var(--admin-card-border);
    }
    .page-tab {
      padding: 8px 18px;
      border-radius: 8px;
      background: var(--admin-card-bg);
      border: 1px solid var(--admin-card-border);
      color: var(--admin-text-muted);
      text-decoration: none;
      font-size: 0.875rem;
      font-weight: 600;
      transition: all 0.2s;
    }
    .page-tab:hover {
      color: #fff;
      background: #1e293b;
    }
    .page-tab.active {
      background: var(--admin-primary);
      color: #0b1511;
      border-color: var(--admin-primary);
    }
  </style>
  @stack('styles')
</head>
<body>

  <!-- Sidebar -->
  <aside class="sidebar">
    <div class="sidebar__brand">
      <div class="sidebar__logo-badge">SR</div>
      <div class="sidebar__brand-text">
        <h2>Sudarshan Rao</h2>
        <span>Admin Panel</span>
      </div>
    </div>

    <nav class="sidebar__nav">
      <div class="sidebar__section-title">Overview</div>
      <a href="{{ route('admin.dashboard') }}" class="sidebar__link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <div class="sidebar__link-left">
          <span>📊</span>
          <span>Dashboard</span>
        </div>
      </a>

      <div class="sidebar__section-title">Page &amp; Content Management</div>
      <a href="{{ route('admin.pages.index') }}" class="sidebar__link {{ request()->routeIs('admin.pages.*') ? 'active' : '' }}">
        <div class="sidebar__link-left">
          <span>📄</span>
          <span>Edit Page Sections</span>
        </div>
        <span class="sidebar__badge">8 Pages</span>
      </a>

      <a href="{{ route('admin.initiatives.index') }}" class="sidebar__link {{ request()->routeIs('admin.initiatives.*') ? 'active' : '' }}">
        <div class="sidebar__link-left">
          <span>🌟</span>
          <span>Initiatives</span>
        </div>
      </a>

      <a href="{{ route('admin.events.index') }}" class="sidebar__link {{ request()->routeIs('admin.events.*') ? 'active' : '' }}">
        <div class="sidebar__link-left">
          <span>📅</span>
          <span>Events</span>
        </div>
      </a>

      <a href="{{ route('admin.gallery.index') }}" class="sidebar__link {{ request()->routeIs('admin.gallery.*') ? 'active' : '' }}">
        <div class="sidebar__link-left">
          <span>🖼️</span>
          <span>Gallery</span>
        </div>
      </a>

      <a href="{{ route('admin.testimonials.index') }}" class="sidebar__link {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">
        <div class="sidebar__link-left">
          <span>💬</span>
          <span>Testimonials</span>
        </div>
      </a>

      <div class="sidebar__section-title">User Inquiries</div>
      @php
        $unreadMessagesCount = \App\Models\ContactMessage::where('is_read', false)->count();
        $pendingVolunteersCount = \App\Models\VolunteerSubmission::where('status', 'pending')->count();
      @endphp
      <a href="{{ route('admin.contacts.index') }}" class="sidebar__link {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}">
        <div class="sidebar__link-left">
          <span>✉️</span>
          <span>Contact Messages</span>
        </div>
        @if($unreadMessagesCount > 0)
          <span class="sidebar__badge sidebar__badge--danger">{{ $unreadMessagesCount }} new</span>
        @endif
      </a>

      <a href="{{ route('admin.volunteers.index') }}" class="sidebar__link {{ request()->routeIs('admin.volunteers.*') ? 'active' : '' }}">
        <div class="sidebar__link-left">
          <span>🤝</span>
          <span>Volunteer Requests</span>
        </div>
        @if($pendingVolunteersCount > 0)
          <span class="sidebar__badge sidebar__badge--amber">{{ $pendingVolunteersCount }} new</span>
        @endif
      </a>

      <div class="sidebar__section-title">Configuration</div>
      <a href="{{ route('admin.settings.index') }}" class="sidebar__link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
        <div class="sidebar__link-left">
          <span>⚙️</span>
          <span>Trust &amp; Donations</span>
        </div>
      </a>

      <a href="{{ route('admin.profile.index') }}" class="sidebar__link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
        <div class="sidebar__link-left">
          <span>👤</span>
          <span>Profile &amp; Password</span>
        </div>
      </a>
    </nav>

    <div class="sidebar__footer">
      <div class="sidebar__user-info">
        <div class="sidebar__avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</div>
        <div>
          <div style="font-size: 0.85rem; font-weight: 600; color: #fff;">{{ auth()->user()->name ?? 'Admin' }}</div>
          <div style="font-size: 0.75rem; color: var(--admin-text-muted);">Trust Manager</div>
        </div>
      </div>
      <form action="{{ route('admin.logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-outline btn-sm" title="Log Out" style="padding: 6px 10px;">🚪</button>
      </form>
    </div>
  </aside>

  <!-- Main Wrapper -->
  <div class="main-wrapper">
    <header class="topbar">
      <div class="topbar__title">@yield('page_title', 'Dashboard')</div>
      <div class="topbar__actions">
        <a href="{{ route('home') }}" target="_blank" class="btn btn-outline btn-sm">
          <span>🌐 View Live Website</span>
        </a>
      </div>
    </header>

    <div class="content">
      @if(session('success'))
        <div class="alert alert-success">
          <span>✓</span>
          <span>{{ session('success') }}</span>
        </div>
      @endif

      @if(session('error'))
        <div class="alert alert-danger">
          <span>✕</span>
          <span>{{ session('error') }}</span>
        </div>
      @endif

      @if($errors->any())
        <div class="alert alert-danger">
          <div>
            <strong>Please correct the following errors:</strong>
            <ul style="margin-left: 20px; margin-top: 6px;">
              @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
              @endforeach
            </ul>
          </div>
        </div>
      @endif

      @yield('content')
    </div>
  </div>

  @stack('scripts')
</body>
</html>
