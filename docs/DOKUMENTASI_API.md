# Dokumentasi Endpoint API — Aplikasi Katering Laravel (NIM 25781084)

Semua endpoint mengembalikan format JSON (`Content-Type: application/json`).
Selain `POST /api/login`, seluruh endpoint dilindungi middleware `auth` (memerlukan sesi login aktif). Jika belum login, server mengembalikan HTTP `401 Unauthorized`.

---

## 1. Login Internal
- **Metode:** `POST`
- **Alamat:** `/api/login`
- **Fungsi:** Mengautentikasi staf internal katering menggunakan `username` dan `password`, lalu membuat sesi login.

**Contoh Permintaan:**
```json
{
  "username": "nyak",
  "password": "Katering2026!"
}
```

**Contoh Jawaban (`200 OK`):**
```json
{
  "success": true,
  "message": "Login berhasil.",
  "data": {
    "id": 1,
    "username": "nyak",
    "nama_lengkap": "Nyak (Pemilik & Admin)",
    "peran": "Pemilik"
  }
}
```

---

## 2. Cek Sesi Pengguna
- **Metode:** `GET`
- **Alamat:** `/api/me`
- **Fungsi:** Memeriksa sesi login aktif dan mengembalikan data staf yang sedang login.

**Contoh Jawaban (`200 OK`):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "username": "nyak",
    "nama_lengkap": "Nyak (Pemilik & Admin)",
    "peran": "Pemilik"
  }
}
```

---

## 3. Logout
- **Metode:** `POST`
- **Alamat:** `/api/logout`
- **Fungsi:** Mengakhiri sesi login pengguna.

**Contoh Jawaban (`200 OK`):**
```json
{
  "success": true,
  "message": "Logout berhasil."
}
```

---

## 4. Daftar Menu
- **Metode:** `GET`
- **Alamat:** `/api/menus` (opsional `?active_only=1` untuk hanya menu aktif)
- **Fungsi:** Mengambil seluruh daftar menu beserta kategori, harga per porsi, alergen, dan status aktif/nonaktif.

**Contoh Jawaban (`200 OK`):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "nama": "Nasi Kotak Ayam Bakar Madu",
      "kategori": "Nasi Kotak",
      "harga_per_porsi": 28000,
      "alergen": "",
      "alergen_list": [],
      "deskripsi": "Nasi putih, ayam bakar madu, lalapan, sambal, kerupuk",
      "is_active": true
    }
  ]
}
```

---

## 5. Tambah Menu Baru
- **Metode:** `POST`
- **Alamat:** `/api/menus`
- **Fungsi:** Menambahkan menu baru ke daftar menu katering.

**Contoh Permintaan:**
```json
{
  "nama": "Nasi Kotak Ikan Bakar",
  "kategori": "Nasi Kotak",
  "harga_per_porsi": 32000,
  "alergen": "ikan",
  "deskripsi": "Nasi, ikan bakar kecap, sambal terasi"
}
```

**Contoh Jawaban (`201 Created`):**
```json
{
  "success": true,
  "message": "Menu berhasil ditambahkan.",
  "data": {
    "id": 10,
    "nama": "Nasi Kotak Ikan Bakar",
    "kategori": "Nasi Kotak",
    "harga_per_porsi": 32000,
    "alergen": "ikan",
    "alergen_list": ["ikan"],
    "deskripsi": "Nasi, ikan bakar kecap, sambal terasi",
    "is_active": true
  }
}
```

---

## 6. Ubah Menu & Nonaktifkan Menu
- **Metode:** `PUT` (`/api/menus/{id}`) dan `PATCH` (`/api/menus/{id}/status`)
- **Fungsi:** Memperbarui data menu atau menonaktifkan/mengaktifkan menu tanpa menghapus permanen agar pesanan lama tetap terbaca.

**Contoh Permintaan (`PATCH /api/menus/10/status`):**
```json
{
  "is_active": false
}
```

**Contoh Jawaban (`200 OK`):**
```json
{
  "success": true,
  "message": "Menu dinonaktifkan (riwayat pesanan lama tetap aman).",
  "data": {
    "id": 10,
    "nama": "Nasi Kotak Ikan Bakar",
    "is_active": false
  }
}
```

---

## 7. Kelola Pesanan
- **Metode:** `GET` (`/api/orders`, opsional `?status=Baru`), `POST` (`/api/orders`), `PATCH` (`/api/orders/{id}/status`)
- **Fungsi:** Melihat daftar pesanan, mencatat pesanan baru (hanya dari menu aktif, menghitung total harga otomatis), dan mengubah status pesanan (`Baru`, `Dimasak`, `Dikirim`, `Batal`).

**Contoh Permintaan (`POST /api/orders`):**
```json
{
  "nama_pemesan": "Ibu Sinta",
  "no_hp": "081344556677",
  "tanggal_acara": "2026-12-25",
  "menu_id": 1,
  "jumlah_porsi": 30,
  "alamat_antar": "Jl. Kartini No. 8",
  "catatan": "Kirim pukul 11.00"
}
```

**Contoh Jawaban (`201 Created`):**
```json
{
  "success": true,
  "message": "Pesanan berhasil disimpan.",
  "data": {
    "id": 5,
    "nama_pemesan": "Ibu Sinta",
    "no_hp": "081344556677",
    "tanggal_acara": "2026-12-25",
    "menu_id": 1,
    "menu_nama": "Nasi Kotak Ayam Bakar Madu",
    "jumlah_porsi": 30,
    "harga_satuan": 28000,
    "total_harga": 840000,
    "alamat_antar": "Jl. Kartini No. 8",
    "status": "Baru"
  }
}
```

---

## 8. Daftar Kerja Dapur
- **Metode:** `GET`
- **Alamat:** `/api/kitchen`
- **Fungsi:** Mengambil antrean kerja dapur (hanya status `Baru` dan `Dimasak`, tidak menampilkan `Dikirim` atau `Batal`) yang diurutkan berdasarkan `tanggal_acara` terdekat.

**Contoh Jawaban (`200 OK`):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "nama_pemesan": "Ibu Ratna",
      "tanggal_acara": "2026-12-21",
      "menu_nama": "Nasi Kotak Ayam Bakar Madu",
      "jumlah_porsi": 40,
      "status": "Dimasak"
    }
  ]
}
```

---

## 9. Riwayat Pemesan Berdasarkan Nomor HP
- **Metode:** `GET`
- **Alamat:** `/api/history?no_hp=081234567890`
- **Fungsi:** Mencari riwayat pesanan pelanggan berdasarkan nomor HP, termasuk pesanan yang memakai menu nonaktif.

**Contoh Jawaban (`200 OK`):**
```json
{
  "success": true,
  "query": "081234567890",
  "total": 2,
  "data": [
    {
      "id": 1,
      "nama_pemesan": "Ibu Ratna",
      "menu_nama": "Nasi Kotak Ayam Bakar Madu",
      "menu_aktif": true,
      "jumlah_porsi": 40,
      "total_harga": 1120000,
      "status": "Dimasak"
    }
  ]
}
```

---

## 10. Rekomendasi Menu AI (OmniRoute)
- **Metode:** `POST`
- **Alamat:** `/api/ai/recommend`
- **Fungsi:** Mengirim cerita acara ke OmniRoute (`/v1/chat/completions`) di sisi server, menyaring keluaran AI agar hanya menu aktif dan bebas alergen yang disebut, serta mengembalikan fallback jika AI gagal/belum dikonfigurasi.

**Contoh Permintaan:**
```json
{
  "cerita_acara": "Acara arisan ibu-ibu 20 orang, ada yang alergi udang, enaknya menu apa ya?"
}
```

**Contoh Jawaban Sukses (`200 OK`):**
```json
{
  "success": true,
  "data": {
    "alergen_terdeteksi": ["udang"],
    "rekomendasi": [
      {
        "menu_id": 1,
        "nama": "Nasi Kotak Ayam Bakar Madu",
        "kategori": "Nasi Kotak",
        "harga_per_porsi": 28000,
        "alergen": "",
        "alasan": "Aman tanpa udang dan cocok untuk arisan 20 orang."
      }
    ],
    "difilter_server": [],
    "catatan_keamanan": "Petugas wajib memeriksa ulang alergen sebelum menyimpan pesanan."
  }
}
```

**Contoh Jawaban Fallback (`503 Service Unavailable`):**
```json
{
  "success": false,
  "fallback": true,
  "message": "Layanan AI belum dikonfigurasi (OMNIROUTE_API_KEY belum diisi di .env server). Silakan pilih menu secara manual."
}
```
