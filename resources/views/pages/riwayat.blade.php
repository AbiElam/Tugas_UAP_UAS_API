@extends('layouts.app')

@section('title', 'Riwayat No. HP — Katering Nusantara')

@section('content')
<section>
  <div class="card">
    <h2>Riwayat Pesanan Berdasarkan Nomor HP</h2>
    <p class="muted">Cari nomor HP untuk melihat riwayat pesanan pelanggan (termasuk menu lama yang sudah dinonaktifkan dan status jadi/batal).</p>
    <form id="history-form" class="inline-controls" style="margin-bottom: 0.75rem;">
      <input id="history-hp" type="tel" required placeholder="Masukkan nomor HP, misal 081234567890" style="max-width: 22rem; flex: 1;">
      <button type="submit" class="btn btn-primary">Cari Riwayat</button>
      <button type="button" class="chip-btn" onclick="searchSampleHistory('081234567890')">Coba: 081234567890</button>
    </form>
    <div id="history-summary" class="muted" style="margin-bottom: 0.6rem;"></div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Tanggal Acara</th>
            <th>Pemesan</th>
            <th>Menu</th>
            <th>Porsi</th>
            <th>Total</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody id="history-tbody"></tbody>
      </table>
    </div>
  </div>
</section>
@endsection
