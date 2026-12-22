@extends('layouts.app')

@section('title', 'Pesanan & AI — Katering Nusantara')

@section('content')
<section>
  <div class="two-col">
    <div class="card ai-panel">
      <div class="ai-header">
        <span class="ai-badge">✨ Asisten AI OmniRoute</span>
        <h2>Rekomendasi Menu Cerdas</h2>
        <p class="muted" style="margin-bottom:0.5rem">Masukkan cerita acara pelanggan. AI hanya menyarankan <strong>menu aktif</strong> dan otomatis menghindari <strong>alergen</strong> yang disebut.</p>
      </div>

      <div class="prompt-examples">
        <span class="muted" style="font-size:0.8rem; margin:0">Contoh cepat:</span>
        <button type="button" class="chip-btn" onclick="fillAiPrompt('Acara arisan ibu-ibu 20 orang, ada yang alergi udang, enaknya menu apa ya?')">Arisan alergi udang</button>
        <button type="button" class="chip-btn" onclick="fillAiPrompt('Rapat kantor 50 orang butuh prasmanan yang bebas kacang dan telur')">Rapat bebas kacang &amp; telur</button>
      </div>

      <form id="ai-form" class="stack">
        <div class="field">
          <label for="ai-cerita">Cerita / Kebutuhan Acara</label>
          <textarea id="ai-cerita" rows="3" required placeholder="Ceritakan jumlah tamu, jenis acara, dan pantangan/alergi..."></textarea>
        </div>
        <button id="btn-ai-submit" type="submit" class="btn btn-ai">✨ Minta Saran AI</button>
      </form>
      <div id="ai-status" class="alert" hidden style="margin-top:0.75rem"></div>
      <div id="ai-results" class="stack" style="margin-top: 0.75rem;"></div>
    </div>

    <div class="card">
      <h2>Catat Pesanan Baru</h2>
      <p class="muted">Menu tetap dapat dipilih atau diganti manual. Pastikan alergen &amp; alamat antar sudah benar.</p>
      <form id="order-form" class="stack">
        <div class="row-2">
          <div class="field">
            <label for="order-nama">Nama Pemesan</label>
            <input id="order-nama" type="text" required placeholder="Contoh: Ibu Rina">
          </div>
          <div class="field">
            <label for="order-hp">Nomor HP</label>
            <input id="order-hp" type="tel" required placeholder="081234567890">
          </div>
        </div>
        <div class="row-2">
          <div class="field">
            <label for="order-tanggal">Tanggal Acara</label>
            <input id="order-tanggal" type="date" required>
          </div>
          <div class="field">
            <label for="order-porsi">Jumlah Porsi</label>
            <input id="order-porsi" type="number" min="1" value="20" required>
          </div>
        </div>
        <div class="field">
          <label for="order-menu">Pilih Menu (Hanya Menu Aktif)</label>
          <select id="order-menu" required></select>
          <small id="order-menu-info" class="muted" style="margin:0.15rem 0 0"></small>
        </div>
        <div class="field">
          <label for="order-alamat">Alamat Antar</label>
          <textarea id="order-alamat" rows="2" required placeholder="Alamat lengkap lokasi acara / pengantaran"></textarea>
        </div>
        <div class="field">
          <label for="order-catatan">Catatan Tambahan (Opsional)</label>
          <input id="order-catatan" type="text" placeholder="Contoh: Kirim jam 09.30, tanpa sambal">
        </div>
        <div class="total-bar">
          <span>Estimasi Total Bayar</span>
          <strong id="order-total-preview">Rp 0</strong>
        </div>
        <button type="submit" class="btn btn-primary btn-lg">Simpan Pesanan</button>
      </form>
    </div>
  </div>

  <div class="card" style="margin-top: 1.1rem;">
    <div class="section-head">
      <div>
        <h2>Daftar Semua Pesanan</h2>
        <p class="muted" style="margin:0">Ubah status pesanan langsung dari tabel di bawah ini.</p>
      </div>
      <div class="inline-controls">
        <label for="filter-order-status" class="sr-only">Filter Status</label>
        <select id="filter-order-status" style="width:auto; min-width:11rem">
          <option value="">Semua Status</option>
          <option value="Baru">Baru</option>
          <option value="Dimasak">Dimasak</option>
          <option value="Dikirim">Dikirim</option>
          <option value="Batal">Batal</option>
        </select>
      </div>
    </div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Tgl Acara</th>
            <th>Pemesan</th>
            <th>Menu &amp; Porsi</th>
            <th>Alamat Antar</th>
            <th>Total</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody id="orders-tbody"></tbody>
      </table>
    </div>
  </div>
</section>
@endsection
