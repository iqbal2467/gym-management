<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — GYM FIT</title>

  <!-- Favicon -->
  <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --primary: #e8312b;
      --primary-dark: #b71c1c;
      --primary-light: #ff6b6b;
      --gold: #f5a623;
      --dark: #0d0d0d;
      --dark-surface: #1a1a1a;
      --dark-card: #222222;
      --text-light: #f0f0f0;
      --text-muted: #888;
      --border: rgba(255,255,255,0.08);
    }

    html, body {
      height: 100%;
      font-family: 'Outfit', sans-serif;
      background-color: var(--dark);
      color: var(--text-light);
      overflow: hidden;
    }

    /* ── Background ── */
    .login-bg {
      position: fixed; inset: 0;
      background:
        linear-gradient(135deg, rgba(13,13,13,0.97) 0%, rgba(26,5,5,0.93) 100%),
        url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23e8312b' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
      z-index: 0;
    }

    /* Animated gradient orbs */
    .orb {
      position: fixed;
      border-radius: 50%;
      filter: blur(80px);
      opacity: 0.15;
      animation: float 8s ease-in-out infinite;
      pointer-events: none;
    }
    .orb-1 { width: 400px; height: 400px; background: var(--primary); top: -100px; left: -100px; animation-delay: 0s; }
    .orb-2 { width: 300px; height: 300px; background: var(--gold); bottom: -50px; right: -50px; animation-delay: 3s; }
    .orb-3 { width: 200px; height: 200px; background: var(--primary-light); top: 50%; left: 30%; animation-delay: 6s; }

    @keyframes float {
      0%, 100% { transform: translateY(0) scale(1); }
      50%       { transform: translateY(-30px) scale(1.05); }
    }

    /* ── Layout ── */
    .login-wrapper {
      position: relative; z-index: 1;
      display: flex; min-height: 100vh;
    }

    /* Left Branding Panel */
    .brand-panel {
      flex: 1;
      display: flex; flex-direction: column;
      justify-content: center; align-items: flex-start;
      padding: 60px;
      border-right: 1px solid var(--border);
    }

    .gym-logo {
      display: flex; align-items: center; gap: 14px;
      margin-bottom: 60px;
    }
    .gym-logo-icon {
      width: 52px; height: 52px;
      background: var(--primary);
      border-radius: 12px;
      display: flex; align-items: center; justify-content: center;
      font-size: 1.6rem; color: white;
      box-shadow: 0 0 30px rgba(232,49,43,0.4);
    }
    .gym-logo-text { font-size: 1.5rem; font-weight: 800; letter-spacing: 1px; }
    .gym-logo-text span { color: var(--primary); }

    .brand-headline {
      font-size: 3.2rem;
      font-weight: 800;
      line-height: 1.15;
      margin-bottom: 20px;
    }
    .brand-headline em { color: var(--primary); font-style: normal; }

    .brand-sub {
      font-size: 1.05rem;
      color: var(--text-muted);
      line-height: 1.7;
      max-width: 380px;
      margin-bottom: 50px;
    }

    .brand-stats {
      display: flex; gap: 40px;
    }
    .stat-item { text-align: center; }
    .stat-value { font-size: 2rem; font-weight: 700; color: var(--primary); line-height: 1; }
    .stat-label { font-size: 0.75rem; color: var(--text-muted); margin-top: 4px; letter-spacing: 1px; text-transform: uppercase; }

    /* ── Right Form Panel ── */
    .form-panel {
      width: 460px;
      display: flex; align-items: center; justify-content: center;
      padding: 50px 50px;
      background: rgba(26,26,26,0.6);
      backdrop-filter: blur(20px);
    }

    .login-card {
      width: 100%;
    }

    .login-title {
      font-size: 1.8rem; font-weight: 700;
      margin-bottom: 6px;
    }
    .login-subtitle {
      color: var(--text-muted);
      font-size: 0.9rem;
      margin-bottom: 36px;
    }

    /* Alert error */
    .alert-error {
      background: rgba(232, 49, 43, 0.12);
      border: 1px solid rgba(232, 49, 43, 0.3);
      border-radius: 10px;
      padding: 12px 16px;
      font-size: 0.875rem;
      color: #ff8a80;
      margin-bottom: 20px;
      display: flex; align-items: center; gap: 8px;
    }

    /* Form Groups */
    .form-group { margin-bottom: 22px; }

    .form-label {
      display: block;
      font-size: 0.8rem;
      font-weight: 600;
      letter-spacing: 0.5px;
      color: var(--text-muted);
      text-transform: uppercase;
      margin-bottom: 8px;
    }

    .input-wrapper {
      position: relative;
    }
    .input-icon {
      position: absolute; left: 16px; top: 50%; transform: translateY(-50%);
      color: var(--text-muted); font-size: 1rem;
      pointer-events: none; z-index: 1;
    }
    .form-control {
      width: 100%;
      background: rgba(255,255,255,0.05);
      border: 1px solid var(--border);
      border-radius: 12px;
      color: var(--text-light);
      font-family: 'Outfit', sans-serif;
      font-size: 0.95rem;
      padding: 14px 16px 14px 46px;
      transition: all 0.3s;
      outline: none;
    }
    .form-control:focus {
      border-color: var(--primary);
      background: rgba(232,49,43,0.06);
      box-shadow: 0 0 0 3px rgba(232,49,43,0.12);
    }
    .form-control.is-invalid {
      border-color: #ff5252;
    }
    .form-control::placeholder { color: #555; }

    .toggle-password {
      position: absolute; right: 14px; top: 50%; transform: translateY(-50%);
      cursor: pointer; color: var(--text-muted); font-size: 1rem;
      transition: color 0.2s; border: none; background: none;
    }
    .toggle-password:hover { color: var(--text-light); }

    .invalid-feedback {
      color: #ff5252; font-size: 0.8rem; margin-top: 6px;
    }

    /* Remember me */
    .form-check {
      display: flex; align-items: center; gap: 10px;
      margin-bottom: 28px;
    }
    .form-check-input {
      width: 18px; height: 18px;
      accent-color: var(--primary);
      cursor: pointer;
    }
    .form-check-label { font-size: 0.875rem; color: var(--text-muted); cursor: pointer; }

    /* Submit Button */
    .btn-login {
      width: 100%;
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
      color: white;
      border: none;
      border-radius: 12px;
      font-family: 'Outfit', sans-serif;
      font-size: 1rem;
      font-weight: 600;
      padding: 15px;
      cursor: pointer;
      transition: all 0.3s;
      position: relative; overflow: hidden;
      letter-spacing: 0.5px;
    }
    .btn-login::before {
      content: '';
      position: absolute; inset: 0;
      background: linear-gradient(135deg, rgba(255,255,255,0.15) 0%, transparent 100%);
      opacity: 0;
      transition: opacity 0.3s;
    }
    .btn-login:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(232,49,43,0.4); }
    .btn-login:hover::before { opacity: 1; }
    .btn-login:active { transform: translateY(0); }

    .btn-login .btn-icon { margin-right: 8px; }

    /* Divider */
    .divider { text-align: center; color: var(--text-muted); font-size: 0.8rem; margin: 24px 0; position: relative; }
    .divider::before, .divider::after {
      content: ''; position: absolute;
      top: 50%; width: calc(50% - 30px);
      height: 1px; background: var(--border);
    }
    .divider::before { left: 0; }
    .divider::after { right: 0; }

    .footer-text {
      text-align: center;
      font-size: 0.8rem;
      color: var(--text-muted);
      margin-top: 30px;
    }

    /* Responsive */
    @media (max-width: 900px) {
      .brand-panel { display: none; }
      .form-panel { width: 100%; padding: 40px 30px; }
    }
  </style>
</head>
<body>
  <div class="login-bg"></div>
  <div class="orb orb-1"></div>
  <div class="orb orb-2"></div>
  <div class="orb orb-3"></div>

  <div class="login-wrapper">
    <!-- Left: Brand Panel -->
    <div class="brand-panel">
      <div class="gym-logo">
        <img src="{{ asset('images/logo.svg') }}" alt="GYM FIT Logo" style="width: 52px; height: 52px; border-radius: 12px; box-shadow: 0 0 30px rgba(232,49,43,0.4);">
        <div class="gym-logo-text">GYM <span>FIT</span></div>
      </div>

      <h1 class="brand-headline">
        Kelola Gym Anda<br>dengan <em>Cerdas</em><br>& Efisien.
      </h1>

      <p class="brand-sub">
        Platform manajemen gym terpadu — dari member, kelas, check-in QR Code, hingga laporan keuangan. Semua dalam satu sistem.
      </p>

      <div class="brand-stats">
        <div class="stat-item">
          <div class="stat-value">1.2K+</div>
          <div class="stat-label">Member Aktif</div>
        </div>
        <div class="stat-item">
          <div class="stat-value">98%</div>
          <div class="stat-label">Kepuasan</div>
        </div>
        <div class="stat-item">
          <div class="stat-value">24/7</div>
          <div class="stat-label">Monitoring</div>
        </div>
      </div>
    </div>

    <!-- Right: Login Form -->
    <div class="form-panel">
      <div class="login-card">
        <h2 class="login-title">Selamat Datang</h2>
        <p class="login-subtitle">Masuk ke panel manajemen GYM FIT</p>

        {{-- Alert Error --}}
        @if ($errors->any())
        <div class="alert-error">
          <i class="bi bi-exclamation-circle-fill"></i>
          {{ $errors->first() }}
        </div>
        @endif

        <form method="POST" action="{{ route('login') }}" id="loginForm">
          @csrf

          {{-- Email --}}
          <div class="form-group">
            <label class="form-label" for="email">Alamat Email</label>
            <div class="input-wrapper">
              <i class="bi bi-envelope-fill input-icon"></i>
              <input
                type="email"
                id="email"
                name="email"
                class="form-control @error('email') is-invalid @enderror"
                placeholder="nama@email.com"
                value="{{ old('email') }}"
                autocomplete="email"
                autofocus
                required
              >
            </div>
          </div>

          {{-- Password --}}
          <div class="form-group">
            <label class="form-label" for="password">Password</label>
            <div class="input-wrapper">
              <i class="bi bi-lock-fill input-icon"></i>
              <input
                type="password"
                id="password"
                name="password"
                class="form-control @error('password') is-invalid @enderror"
                placeholder="Masukkan password"
                autocomplete="current-password"
                required
              >
              <button type="button" class="toggle-password" id="togglePassword" title="Tampilkan/sembunyikan password">
                <i class="bi bi-eye-fill" id="toggleIcon"></i>
              </button>
            </div>
          </div>

          {{-- Remember me --}}
          <div class="form-check">
            <input type="checkbox" id="remember" name="remember" class="form-check-input" {{ old('remember') ? 'checked' : '' }}>
            <label for="remember" class="form-check-label">Ingat saya di perangkat ini</label>
          </div>

          {{-- Submit --}}
          <button type="submit" class="btn-login" id="submitBtn">
            <i class="bi bi-box-arrow-in-right btn-icon"></i>
            Masuk ke Dashboard
          </button>
        </form>

        <p class="footer-text">
          &copy; {{ date('Y') }} GYM FIT Management System. Hak cipta dilindungi.
        </p>
      </div>
    </div>
  </div>

  <script>
    // Toggle show/hide password
    const toggleBtn  = document.getElementById('togglePassword');
    const passInput  = document.getElementById('password');
    const toggleIcon = document.getElementById('toggleIcon');

    toggleBtn.addEventListener('click', () => {
      const isPassword = passInput.type === 'password';
      passInput.type   = isPassword ? 'text' : 'password';
      toggleIcon.className = isPassword ? 'bi bi-eye-slash-fill' : 'bi bi-eye-fill';
    });

    // Loading state on submit
    document.getElementById('loginForm').addEventListener('submit', function() {
      const btn = document.getElementById('submitBtn');
      btn.innerHTML = '<i class="bi bi-hourglass-split btn-icon"></i> Memproses...';
      btn.disabled = true;
    });
  </script>
</body>
</html>
