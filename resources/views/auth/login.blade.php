<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login — Katering Nusantara (25781084)</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
</head>
<body>
  <div class="login-shell">
    <div class="login-panel-left">
      <div class="login-brand-pill">
        <span class="dot-live"></span>
        Sistem Internal Katering · NIM 25781084
      </div>
      <h1>Semua Pesanan &amp; Jadwal Dapur dalam Satu Tempat.</h1>
      <p>Tidak perlu lagi mencari catatan di papan tulis, buku, atau chat. Kelola menu, antrean masak berdasarkan tanggal acara terdekat, hingga rekomendasi menu aman alergen dengan AI.</p>
      <div class="login-highlights">
        <div class="hl-item">
          <span class="hl-icon">🍳</span>
          <div>
            <strong>Antrean Dapur Cerdas</strong>
            <span>Urut otomatis dari tanggal acara paling dekat.</span>
          </div>
        </div>
        <div class="hl-item">
          <span class="hl-icon">✨</span>
          <div>
            <strong>Asisten AI OmniRoute</strong>
            <span>Saran menu aktif yang otomatis menghindari alergen.</span>
          </div>
        </div>
      </div>
    </div>

    <div class="login-panel-right">
      <div class="login-card">
        <div class="login-card-head">
          <div class="logo-mark">KN</div>
          <div>
            <h2>Masuk ke Panel Staf</h2>
            <p class="muted" style="margin:0">Khusus 4 staf internal. Pelanggan tidak login.</p>
          </div>
        </div>

        <form id="login-form" class="stack" style="margin-top: 1.25rem;">
          <div class="field">
            <label for="login-username">Username</label>
            <input id="login-username" name="username" type="text" required autocomplete="username" placeholder="Masukkan username (misal: nyak)">
          </div>
          <div class="field">
            <label for="login-password">Kata Sandi</label>
            <input id="login-password" name="password" type="password" required autocomplete="current-password" placeholder="Masukkan kata sandi">
          </div>
          <div id="login-error" class="alert alert-danger" hidden></div>
          <button type="submit" class="btn btn-primary btn-lg">Masuk ke Dashboard</button>
        </form>

        <div class="demo-box">
          <div class="demo-title">Klik cepat akun demo (Password: <code>Katering2026!</code>)</div>
          <div class="demo-chips">
            <button type="button" class="chip-btn" onclick="fillDemoLogin('nyak')">nyak · Pemilik</button>
            <button type="button" class="chip-btn" onclick="fillDemoLogin('wong')">wong · Order</button>
            <button type="button" class="chip-btn" onclick="fillDemoLogin('koki')">koki · Dapur</button>
            <button type="button" class="chip-btn" onclick="fillDemoLogin('kurir')">kurir · Antar</button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="{{ asset('assets/app.js') }}"></script>
</body>
</html>
