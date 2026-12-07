<!DOCTYPE html>
<html lang="vi">
<head>
  <base href="{{ asset('') }}">
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, viewport-fit=cover">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Indochine MKT - Mobile App')</title>

  <link rel="shortcut icon" href="favicon.ico">
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="account/css/vendor.min.css">
  <link rel="stylesheet" href="account/vendor/icon-set/style.css">
  <link rel="stylesheet" href="account/css/theme.min.css?v=1.0">
  <link rel="stylesheet" href="admin_asset/fontawesome-free/css/all.min.css">

  <style>
    :root {
      --app-bg: #f3f6fb;
      --app-surface: #ffffff;
      --app-primary: #2563eb;
      --app-primary-soft: #eff6ff;
      --app-dark: #0f172a;
      --app-muted: #64748b;
      --app-border: #e2e8f0;
      --app-danger: #ef4444;
      --app-success: #10b981;
      --app-warning: #f59e0b;
      --app-radius: 16px;
      --app-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
    }

    * { box-sizing: border-box; -webkit-tap-highlight-color: transparent; }

    html, body {
      margin: 0;
      padding: 0;
      font-family: 'Open Sans', -apple-system, BlinkMacSystemFont, sans-serif;
      background: #e2e8f0;
      color: var(--app-dark);
      min-height: 100vh;
    }

    .preview-toolbar { display: none; }

    .app-shell {
      width: 100%;
      min-height: 100vh;
      background: var(--app-bg);
      position: relative;
      display: flex;
      flex-direction: column;
    }

    @media (min-width: 576px) {
      body {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 16px 16px 32px;
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
      }

      .preview-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        max-width: 412px;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        color: #f8fafc;
        padding: 8px 14px;
        border-radius: 12px;
        margin-bottom: 12px;
        font-size: 12px;
        border: 1px solid rgba(255, 255, 255, 0.15);
      }

      .preview-toolbar a { color: #93c5fd; font-weight: 600; text-decoration: none; }

      .app-shell {
        width: 100%;
        max-width: 412px;
        height: 844px;
        min-height: 844px;
        border-radius: 34px;
        overflow: hidden;
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.45), 0 0 0 8px #0f172a;
      }
    }

    .app-topbar {
      position: sticky;
      top: 0;
      z-index: 20;
      background: rgba(255, 255, 255, 0.94);
      backdrop-filter: blur(12px);
      border-bottom: 1px solid var(--app-border);
      padding: 10px 14px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      flex-shrink: 0;
    }

    .app-topbar-left {
      display: flex;
      align-items: center;
      gap: 10px;
      min-width: 0;
    }

    .app-back-btn {
      width: 34px;
      height: 34px;
      border-radius: 10px;
      background: #f1f5f9;
      color: var(--app-dark);
      display: flex;
      align-items: center;
      justify-content: center;
      text-decoration: none !important;
      font-size: 18px;
      flex-shrink: 0;
    }

    .app-logo-badge {
      width: 34px;
      height: 34px;
      border-radius: 10px;
      background: var(--app-primary-soft);
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      padding: 4px;
    }

    .app-logo-badge img { width: 100%; height: 100%; object-fit: contain; }

    .app-topbar-title {
      font-size: 15px;
      font-weight: 700;
      color: var(--app-dark);
      margin: 0;
      line-height: 1.2;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .app-topbar-subtitle { font-size: 11px; color: var(--app-muted); margin: 0; line-height: 1.2; }

    .app-topbar-right { display: flex; align-items: center; gap: 8px; flex-shrink: 0; }

    .balance-pill {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      background: var(--app-primary-soft);
      color: var(--app-primary);
      border: 1px solid #bfdbfe;
      border-radius: 999px;
      padding: 5px 10px;
      font-size: 12px;
      font-weight: 700;
      cursor: pointer;
      white-space: nowrap;
      text-decoration: none !important;
    }

    .avatar-btn {
      width: 34px;
      height: 34px;
      border-radius: 50%;
      overflow: hidden;
      border: 2px solid #e2e8f0;
      padding: 0;
      background: #fff;
      cursor: pointer;
      display: inline-block;
    }

    .avatar-btn img { width: 100%; height: 100%; object-fit: cover; }

    .app-body {
      flex: 1;
      overflow-y: auto;
      overflow-x: hidden;
      padding: 14px 14px 86px;
      -webkit-overflow-scrolling: touch;
    }

    .app-body::-webkit-scrollbar { width: 4px; }
    .app-body::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }

    .app-card {
      background: var(--app-surface);
      border-radius: var(--app-radius);
      padding: 14px;
      margin-bottom: 12px;
      box-shadow: var(--app-shadow);
      border: 1px solid rgba(226, 232, 240, 0.8);
    }

    .app-card-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      margin-bottom: 10px;
    }

    .app-card-title { font-size: 14px; font-weight: 700; margin: 0; color: var(--app-dark); }

    .section-title {
      font-size: 13px;
      font-weight: 700;
      color: var(--app-dark);
      margin: 12px 0 8px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .app-list-group {
      background: var(--app-surface);
      border-radius: var(--app-radius);
      overflow: hidden;
      box-shadow: var(--app-shadow);
      border: 1px solid rgba(226, 232, 240, 0.8);
      margin-bottom: 14px;
    }

    .app-list-item {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 13px 14px;
      text-decoration: none !important;
      color: var(--app-dark);
      border-bottom: 1px solid #f1f5f9;
      gap: 12px;
    }

    .app-list-item:last-child { border-bottom: 0; }
    .app-list-item:active { background: #f8fafc; }
    .app-list-left { display: flex; align-items: center; gap: 12px; min-width: 0; }

    .app-list-icon {
      width: 38px;
      height: 38px;
      border-radius: 11px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 18px;
      flex-shrink: 0;
    }

    .app-list-title { font-size: 13.5px; font-weight: 600; color: var(--app-dark); margin: 0; }
    .app-list-desc { font-size: 11.5px; color: var(--app-muted); margin: 2px 0 0; }

    /* Form Controls Mobile */
    .app-form-group { margin-bottom: 12px; }
    .app-label { font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 5px; display: block; }
    .app-input, .app-select, .app-textarea {
      width: 100%;
      border: 1px solid var(--app-border);
      border-radius: 12px;
      padding: 10px 12px;
      font-size: 13.5px;
      background: #fff;
      color: var(--app-dark);
      outline: none;
    }
    .app-input:focus, .app-select:focus, .app-textarea:focus {
      border-color: var(--app-primary);
      box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }

    .app-btn-primary {
      width: 100%;
      border: 0;
      border-radius: 14px;
      padding: 13px 16px;
      background: linear-gradient(135deg, #2563eb, #1d4ed8);
      color: #fff;
      font-size: 14px;
      font-weight: 700;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      text-decoration: none !important;
      box-shadow: 0 6px 16px rgba(37, 99, 235, 0.25);
    }

    .chip-row {
      display: flex;
      gap: 6px;
      overflow-x: auto;
      padding-bottom: 4px;
      margin-bottom: 12px;
      -webkit-overflow-scrolling: touch;
    }
    .chip-row::-webkit-scrollbar { display: none; }
    .app-chip {
      border: 1px solid var(--app-border);
      background: #fff;
      color: #475569;
      border-radius: 999px;
      padding: 6px 12px;
      font-size: 12px;
      font-weight: 600;
      white-space: nowrap;
      text-decoration: none !important;
      cursor: pointer;
    }
    .app-chip.active {
      background: var(--app-primary);
      color: #fff;
      border-color: var(--app-primary);
    }

    /* Bottom Nav */
    .app-bottom-nav {
      position: fixed;
      bottom: 0;
      left: 0;
      right: 0;
      z-index: 30;
      background: rgba(255, 255, 255, 0.96);
      backdrop-filter: blur(12px);
      border-top: 1px solid var(--app-border);
      display: grid;
      grid-template-columns: repeat(5, 1fr);
      padding: 6px 4px calc(6px + env(safe-area-inset-bottom));
    }

    @media (min-width: 576px) {
      .app-bottom-nav { position: absolute; padding: 6px 4px 10px; }
    }

    .nav-tab-btn {
      border: 0;
      background: transparent;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 3px;
      padding: 4px 2px;
      color: #64748b;
      cursor: pointer;
      font-size: 10.5px;
      font-weight: 600;
      text-decoration: none !important;
    }

    .nav-tab-btn i { font-size: 20px; line-height: 1; }
    .nav-tab-btn.active { color: var(--app-primary); }

    .bg-soft-blue { background: #eff6ff; color: #2563eb; }
    .bg-soft-green { background: #ecfdf5; color: #059669; }
    .bg-soft-amber { background: #fffbeb; color: #d97706; }
    .bg-soft-rose { background: #fff1f2; color: #e11d48; }
    .bg-soft-purple { background: #f5f3ff; color: #7c3aed; }
    .bg-soft-cyan { background: #ecfeff; color: #0891b2; }
    .bg-soft-slate { background: #f1f5f9; color: #475569; }
  </style>
  @yield('app_css')
</head>
<body>

  <div class="preview-toolbar">
    <span><i class="tio-devices mr-1"></i> Mobile App Preview</span>
    <a href="{{ route('account.dashboard.main') }}">Về bản Web <i class="tio-open-in-new"></i></a>
  </div>

  <div class="app-shell">
    <header class="app-topbar">
      <div class="app-topbar-left">
        @hasSection('back_url')
          <a href="@yield('back_url')" class="app-back-btn" aria-label="Quay lại">
            <i class="tio-chevron-left"></i>
          </a>
        @else
          <div class="app-logo-badge">
            <img src="account/img/logo/logomini.svg" alt="Indochine">
          </div>
        @endif
        <div class="min-w-0">
          <h1 class="app-topbar-title" id="appTopTitle">@yield('topbar_title', 'Tổng quan')</h1>
          <p class="app-topbar-subtitle">@yield('topbar_subtitle', 'Indochine Marketing')</p>
        </div>
      </div>

      <div class="app-topbar-right">
        <a href="{{ route('account.app.preview', ['tab' => 'wallet']) }}" class="balance-pill">
          <i class="tio-wallet-outlined"></i>
          <span>{{ number_format(Auth::user()->wallet?->balance ?? 0, 0, ',', '.') }}đ</span>
        </a>
        <a href="{{ route('account.app.profile') }}" class="avatar-btn" title="Tài khoản">
          <img src="{{ Auth::user()->avatar }}" alt="{{ Auth::user()->yourname }}">
        </a>
      </div>
    </header>

    <main class="app-body">
      @yield('app_content')
    </main>

    @php $navActive = $navActive ?? 'home'; @endphp
    <nav class="app-bottom-nav" aria-label="Điều hướng ứng dụng">
      @yield('bottom_nav')
    </nav>
  </div>

  <script src="account/js/vendor.min.js"></script>
  <script src="account/vendor/chart.js/dist/Chart.min.js"></script>
  @yield('app_js')
</body>
</html>
