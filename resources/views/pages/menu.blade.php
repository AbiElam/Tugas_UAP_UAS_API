@extends('layouts.app')

@section('title', 'Kelola Menu — Katering Nusantara')

@section('content')
<section>
  <div class="two-col">
    <div class="card">
      <h2 id="menu-form-title">Tambah Menu Baru</h2>
      <p class="muted">Menu yang tidak dijual lagi cukup <strong>dinonaktifkan</strong> (tidak dihapus permanen agar pesanan lama tetap terbaca).</p>
      <form id="menu-form" class="stack">
        <input type="hidden" id="menu-id">
        <div class="field">
          <label for="menu-nama">Nama Menu</label>
          <input id="menu-nama" type="text" required placeholder="Contoh: Nasi Kotak Ayam Bakar">
        </div>
        <div class="row-2">
          <div class="field">
            <label for="menu-kategori">Kategori</label>
            <select id="menu-kategori" required>
              <option value="Nasi Kotak">Nasi Kotak</option>
              <option value="Prasmanan">Prasmanan</option>
              <option value="Kue">Kue</option>
            </select>
          </div>
          <div class="field">
            <label for="menu-harga">Harga per Porsi (Rp)</label>
            <input id="menu-harga" type="number" min="1000" step="500" required placeholder="25000">
          </div>
        </div>
        <div class="field">
          <label for="menu-alergen">Bahan Pemicu Alergi (pisahkan koma)</label>
          <input id="menu-alergen" type="text" placeholder="Contoh: kacang, udang, telur, susu">
        </div>
        <div class="field">
          <label for="menu-deskripsi">Deskripsi Singkat</label>
          <input id="menu-deskripsi" type="text" placeholder="Isi paket atau keterangan menu">
        </div>
        <div class="inline-controls">
          <button type="submit" class="btn btn-primary" id="btn-menu-save">Simpan Menu</button>
          <button type="button" class="btn btn-outline" id="btn-menu-cancel" hidden>Batal Edit</button>
        </div>
      </form>
    </div>

    <div class="card">
      <div class="section-head">
        <div>
          <h2>Daftar Menu Katering</h2>
          <p class="muted" style="margin:0">Kelola harga, alergen, dan status aktif menu.</p>
        </div>
      </div>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Menu</th>
              <th>Kategori</th>
              <th>Harga</th>
              <th>Alergen</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody id="menus-tbody"></tbody>
        </table>
      </div>
    </div>
  </div>
</section>
@endsection
