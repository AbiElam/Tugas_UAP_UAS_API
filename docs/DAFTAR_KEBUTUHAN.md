# Daftar Kebutuhan Aplikasi Katering (Laravel + MySQL)

**Identitas Mahasiswa:**
- **NIM:** 25781084
- **Studi Kasus:** Studi Kasus 5: Katering

---

## A. Ringkasan Permasalahan
Tim katering sering mengalami kekacauan pesanan mendadak karena pencatatan masih tersebar di papan tulis, buku catatan, dan chat. Aplikasi ini menyatukan pengelolaan menu, pencatatan pesanan, antrean kerja dapur, riwayat pelanggan, serta rekomendasi menu berbasis AI dalam satu sistem terpusat.

---

## B. Kebutuhan Fungsional (Berdasarkan Keputusan Akhir Percakapan)

### 1. Autentikasi & Hak Akses Internal
- Aplikasi **hanya digunakan oleh tim internal katering** (4 staf); **pelanggan tidak login** dan tidak mengakses aplikasi.
- Pengguna wajib **login** menggunakan `username` dan `password` (disimpan dengan hashing `Hash::make` / bcrypt) sebelum dapat mengakses data atau endpoint API.
- Tersedia fitur **logout** dan pengecekan sesi pengguna aktif.

### 2. Pengelolaan Daftar Menu
- Mencatat informasi menu:
  - **Nama menu**
  - **Kategori:** `Nasi Kotak`, `Prasmanan`, atau `Kue`
  - **Harga per porsi**
  - **Bahan pemicu alergi (alergen):** misalnya `kacang`, `udang`, `telur`, `susu`
  - **Status aktif** (`aktif` / `nonaktif`)
- **Aturan nonaktif (tidak dihapus permanen):**
  - Menu yang sudah tidak dijual **tidak boleh dihapus permanen**, melainkan **dinonaktifkan**.
  - Menu nonaktif tidak dapat dipilih untuk pesanan baru dan tidak disarankan oleh AI, tetapi tetap terbaca pada catatan pesanan lama.

### 3. Pencatatan & Pengelolaan Pesanan
- Mencatat detail pesanan:
  - **Nama pemesan**
  - **Nomor HP**
  - **Tanggal acara**
  - **Menu yang dipesan** (hanya dari menu aktif)
  - **Jumlah porsi** (otomatis menghitung total harga berdasarkan harga per porsi)
  - **Alamat antar** (wajib diisi lengkap untuk mencegah salah antar)
  - **Status pesanan:** `Baru`, `Dimasak`, `Dikirim`, `Batal`
- Petugas dapat mengubah status pesanan sesuai progres.

### 4. Daftar Kerja Dapur
- Menampilkan antrean pesanan yang perlu dikerjakan dapur.
- **Urutan tampilan:** Diurutkan berdasarkan **`tanggal_acara` yang paling dekat** (bukan berdasarkan urutan pesanan masuk).
- **Filter status:** Pesanan dengan status **`Dikirim`** atau **`Batal` tidak ditampilkan lagi** di daftar kerja dapur (hanya menampilkan `Baru` dan `Dimasak`).

### 5. Rekomendasi Menu Berbasis AI (OmniRoute)
- Petugas dapat memasukkan **cerita/kebutuhan acara** dari pelanggan (misalnya: *"acara arisan ibu-ibu 20 orang, ada yang alergi udang"*).
- Sistem mengirim cerita acara dan daftar **menu aktif** ke endpoint OmniRoute (`/v1/chat/completions`) di sisi server.
- **Validasi & Pemeriksaan Keluaran AI:**
  - Hanya **menu aktif** yang boleh disarankan.
  - Menu yang mengandung **alergen yang disebut** pada cerita acara **dilarang muncul** (difilter di prompt dan divalidasi ulang oleh server Laravel sebelum ditampilkan).
  - Petugas tetap dapat **mengganti pilihan menu secara manual** sebelum menyimpan pesanan dan diingatkan untuk memeriksa alergen.
  - **Fallback:** Jika layanan AI gagal, timeout, atau `OMNIROUTE_API_KEY` belum diisi, sistem menampilkan pesan peringatan yang jelas dan **pesanan tetap dapat dibuat secara manual**.

### 6. Riwayat Pemesan (Berdasarkan Nomor HP)
- Pencarian riwayat pesanan menggunakan **nomor HP pemesan**.
- Menampilkan daftar pesanan yang pernah dibuat oleh nomor HP tersebut beserta menu, tanggal acara, jumlah porsi, dan status akhir (jadi/dikirim atau batal).

---

## C. Fitur yang Tidak Dibuat (Ditolak dalam Percakapan)
1. **Auto-post foto masakan ke Instagram** — Ditolak oleh pengguna.
2. **Perhitungan gaji karyawan** — Ditolak (dihitung terpisah di luar aplikasi).
3. **Akses login untuk pelanggan** — Ditolak (khusus 4 staf internal).
4. **Hapus permanen data menu** — Ditolak (diganti dengan mekanisme nonaktifkan menu).

---

## D. Kebutuhan Non-Fungsional & Keamanan
- **Teknologi:** Laravel 13 (PHP 8.5+), MySQL (Eloquent ORM & Query Builder).
- **Keamanan API Key:** `OMNIROUTE_API_KEY` hanya dibaca di server lewat `.env` dan `config/services.php`, tidak pernah dikirim ke browser atau disertakan dalam berkas pengumpulan.
- **Validasi Input & Penanganan Galat:** Validasi request Laravel (`$request->validate(...)`) dengan respons JSON terstruktur dan kode status HTTP yang sesuai (`401`, `422`, `502`, `503`).
