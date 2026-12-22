@extends('layouts.app')

@section('title', 'Kerja Dapur — Katering Nusantara')

@section('content')
<section>
  <div class="section-head">
    <div>
      <h2>Daftar Kerja Dapur</h2>
      <p class="muted">Diurutkan otomatis dari <strong>tanggal acara terdekat</strong>. Pesanan <strong>Dikirim</strong> dan <strong>Batal</strong> tidak ditampilkan lagi.</p>
    </div>
    <button id="btn-refresh-kitchen" class="btn btn-outline btn-sm" type="button">↻ Muat Ulang</button>
  </div>
  <div id="kitchen-list" class="card-grid"></div>
</section>
@endsection
