<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Katering Nusantara — Panel Internal')</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
</head>
<body data-page="{{ $activePage ?? '' }}">
  <header class="topbar">
    <div class="container topbar-inner">
      <div class="brand-group">
        <div class="logo-mark sm">KN</div>
        <div>
          <strong class="brand">Katering Nusantara</strong>
          <div class="brand-sub">Panel Operasional Dapur &amp; Pesanan</div>
        </div>
      </div>
      <div class="topbar-actions">
        <span id="user-badge" class="user-pill">{{ auth()->user()->name }} · {{ auth()->user()->peran }}</span>
        <button id="btn-logout" class="btn btn-ghost-light btn-sm" type="button">Keluar</button>
      </div>
    </div>
  </header>

  <main class="container main-content">
    <section class="stats-grid" aria-label="Ringkasan operasional">
      <div class="stat-card stat-amber">
        <div class="stat-label">Antrean Dapur Aktif</div>
        <div class="stat-value" id="stat-kitchen">-</div>
        <div class="stat-note">Status Baru &amp; Dimasak</div>
      </div>
      <div class="stat-card stat-blue">
        <div class="stat-label">Perlu Segera Dimasak</div>
        <div class="stat-value" id="stat-baru">-</div>
        <div class="stat-note">Pesanan status Baru</div>
      </div>
      <div class="stat-card stat-emerald">
        <div class="stat-label">Menu Aktif Dijual</div>
        <div class="stat-value" id="stat-menus">-</div>
        <div class="stat-note">Siap dipesan &amp; disarankan AI</div>
      </div>
      <div class="stat-card stat-slate">
        <div class="stat-label">Pesanan Terkirim</div>
        <div class="stat-value" id="stat-dikirim">-</div>
        <div class="stat-note">Selesai diantar</div>
      </div>
    </section>

    <nav class="tabs" aria-label="Navigasi halaman">
      <a class="tab-btn {{ ($activePage ?? '') === 'dapur' ? 'active' : '' }}" href="{{ url('/dapur') }}">
        <span>🔥 Kerja Dapur</span>
        <span class="tab-count" id="tab-kitchen-count">0</span>
      </a>
      <a class="tab-btn {{ ($activePage ?? '') === 'pesanan' ? 'active' : '' }}" href="{{ url('/pesanan') }}">📝 Pesanan &amp; AI</a>
      <a class="tab-btn {{ ($activePage ?? '') === 'menu' ? 'active' : '' }}" href="{{ url('/menu') }}">🍱 Kelola Menu</a>
      <a class="tab-btn {{ ($activePage ?? '') === 'riwayat' ? 'active' : '' }}" href="{{ url('/riwayat') }}">🔎 Riwayat No. HP</a>
    </nav>

    <div id="global-toast" class="alert toast-floating" hidden></div>

    @yield('content')
  </main>

  <script src="{{ asset('assets/app.js') }}"></script>
</body>
</html>
