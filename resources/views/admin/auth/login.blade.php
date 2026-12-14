<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login | {{ \App\Models\SiteSetting::get('trust_name', 'Sudarshan Rao Trust') }}</title>
  <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🛡️</text></svg>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background: radial-gradient(circle at top, #14221b 0%, #0a0e13 100%);
      color: #e2e8f0;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }
    .login-card {
      width: 100%;
      max-width: 420px;
      background: #131c26;
      border: 1px solid #22303e;
      border-radius: 16px;
      padding: 36px 32px;
      box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
    }
    .login-header {
      text-align: center;
      margin-bottom: 28px;
    }
    .login-logo {
      width: 52px;
      height: 52px;
      background: linear-gradient(135deg, #10b981, #047857);
      border-radius: 14px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-weight: 800;
      font-size: 1.4rem;
      color: #fff;
      margin-bottom: 16px;
      box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
    }
    .login-title {
      font-size: 1.4rem;
      font-weight: 700;
      color: #fff;
    }
    .login-subtitle {
      font-size: 0.85rem;
      color: #94a3b8;
      margin-top: 6px;
    }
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
      background: #0b1118;
      border: 1px solid #22303e;
      border-radius: 10px;
      padding: 12px 16px;
      color: #fff;
      font-size: 0.95rem;
      outline: none;
      transition: all 0.2s;
    }
    .form-control:focus {
      border-color: #10b981;
      box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
    }
    .form-check {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 0.85rem;
      color: #94a3b8;
    }
    .login-btn {
      width: 100%;
      background: #10b981;
      color: #0b1511;
      border: none;
      border-radius: 10px;
      padding: 12px;
      font-size: 1rem;
      font-weight: 700;
      cursor: pointer;
      margin-top: 10px;
      transition: background 0.2s, transform 0.1s;
    }
    .login-btn:hover {
      background: #059669;
      color: #fff;
    }
    .login-btn:active {
      transform: scale(0.99);
    }
    .login-footer {
      text-align: center;
      margin-top: 24px;
      font-size: 0.8rem;
      color: #64748b;
    }
    .login-footer a {
      color: #10b981;
      text-decoration: none;
    }
    .alert {
      padding: 12px;
      border-radius: 8px;
      font-size: 0.85rem;
      margin-bottom: 20px;
      background: rgba(239, 68, 68, 0.15);
      border: 1px solid rgba(239, 68, 68, 0.3);
      color: #f87171;
    }
    .demo-credentials {
      background: rgba(16, 185, 129, 0.08);
      border: 1px solid rgba(16, 185, 129, 0.2);
      border-radius: 8px;
      padding: 10px 14px;
      margin-bottom: 20px;
      font-size: 0.8rem;
      color: #a7f3d0;
    }
  </style>
</head>
<body>

  <div class="login-card">
    <div class="login-header">
      <div class="login-logo">SR</div>
      <h1 class="login-title">Trust Administration</h1>
      <p class="login-subtitle">Sign in to manage pages, sections, and inquiries</p>
    </div>

    <div class="demo-credentials">
      <strong>Default Admin Credentials:</strong><br>
      Email: <code>admin@sudarshanraotrust.org</code><br>
      Password: <code>admin123</code>
    </div>

    @if($errors->any())
      <div class="alert">
        {{ $errors->first() }}
      </div>
    @endif

    <form action="{{ route('admin.login.submit') }}" method="POST">
      @csrf
      <div class="form-group">
        <label class="form-label" for="email">Email Address</label>
        <input type="email" name="email" id="email" class="form-control" value="{{ old('email', 'admin@sudarshanraotrust.org') }}" required autofocus>
      </div>

      <div class="form-group">
        <label class="form-label" for="password">Password</label>
        <input type="password" name="password" id="password" class="form-control" value="admin123" required>
      </div>

      <div class="form-group form-check">
        <input type="checkbox" name="remember" id="remember" checked>
        <label for="remember">Keep me logged in</label>
      </div>

      <button type="submit" class="login-btn">Sign In to Dashboard</button>
    </form>

    <div class="login-footer">
      <a href="{{ route('home') }}">&larr; Back to Public Website</a>
    </div>
  </div>

</body>
</html>
