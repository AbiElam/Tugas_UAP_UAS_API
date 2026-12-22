<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('Katering2026!');

        $users = [
            ['username' => 'nyak', 'name' => 'Nyak (Pemilik & Admin)', 'peran' => 'Pemilik', 'email' => 'nyak@katering.local'],
            ['username' => 'wong', 'name' => 'Bang Wong (Penerima Order)', 'peran' => 'Admin Order', 'email' => 'wong@katering.local'],
            ['username' => 'koki', 'name' => 'Mbak Sari (Kepala Dapur)', 'peran' => 'Dapur', 'email' => 'koki@katering.local'],
            ['username' => 'kurir', 'name' => 'Uda Rizal (Pengantaran)', 'peran' => 'Pengantar', 'email' => 'kurir@katering.local'],
        ];

        foreach ($users as $u) {
            User::updateOrCreate(
                ['username' => $u['username']],
                array_merge($u, ['password' => $password])
            );
        }

        $menus = [
            ['nama' => 'Nasi Kotak Ayam Bakar Madu', 'kategori' => 'Nasi Kotak', 'harga_per_porsi' => 28000, 'alergen' => '', 'deskripsi' => 'Nasi putih, ayam bakar madu, lalapan, sambal, kerupuk', 'is_active' => true],
            ['nama' => 'Nasi Kotak Rendang Daging', 'kategori' => 'Nasi Kotak', 'harga_per_porsi' => 35000, 'alergen' => '', 'deskripsi' => 'Nasi putih, rendang daging sapi, sayur nangka, sambal ijo', 'is_active' => true],
            ['nama' => 'Nasi Kotak Udang Balado', 'kategori' => 'Nasi Kotak', 'harga_per_porsi' => 38000, 'alergen' => 'udang', 'deskripsi' => 'Nasi putih, udang balado petai, tumis buncis', 'is_active' => true],
            ['nama' => 'Nasi Kotak Gado-Gado Spesial', 'kategori' => 'Nasi Kotak', 'harga_per_porsi' => 25000, 'alergen' => 'kacang, telur', 'deskripsi' => 'Lontong, sayuran rebus, bumbu kacang, telur rebus', 'is_active' => true],
            ['nama' => 'Paket Prasmanan Nusantara', 'kategori' => 'Prasmanan', 'harga_per_porsi' => 55000, 'alergen' => 'udang, telur', 'deskripsi' => 'Nasi, sup kimlo, ayam goreng mentega, balado udang telur puyuh, buah', 'is_active' => true],
            ['nama' => 'Paket Prasmanan Sehat Non-Seafood', 'kategori' => 'Prasmanan', 'harga_per_porsi' => 50000, 'alergen' => '', 'deskripsi' => 'Nasi, sup ayam bening, semur daging, capcay sayur, buah potong', 'is_active' => true],
            ['nama' => 'Snack Box Risoles Mayo & Kue Sus', 'kategori' => 'Kue', 'harga_per_porsi' => 18000, 'alergen' => 'telur, susu', 'deskripsi' => 'Risoles smoked beef mayo, kue sus vla susu, air mineral', 'is_active' => true],
            ['nama' => 'Snack Box Klepon & Lemper Ayam', 'kategori' => 'Kue', 'harga_per_porsi' => 15000, 'alergen' => '', 'deskripsi' => 'Klepon gula merah, lemper ayam, teh kotak', 'is_active' => true],
            ['nama' => 'Nasi Kotak Cumi Saus Tiram (Lama)', 'kategori' => 'Nasi Kotak', 'harga_per_porsi' => 36000, 'alergen' => 'cumi, udang', 'deskripsi' => 'Menu edisi lama yang sudah tidak dijual', 'is_active' => false],
        ];

        $menuMap = [];
        foreach ($menus as $m) {
            $menu = Menu::updateOrCreate(['nama' => $m['nama']], $m);
            $menuMap[$m['nama']] = $menu;
        }

        if (Order::count() === 0) {
            $wong = User::where('username', 'wong')->first();
            $nyak = User::where('username', 'nyak')->first();

            Order::create([
                'nama_pemesan'  => 'Ibu Ratna',
                'no_hp'         => '081234567890',
                'tanggal_acara' => Carbon::today()->addDays(1)->toDateString(),
                'menu_id'       => $menuMap['Nasi Kotak Ayam Bakar Madu']->id,
                'jumlah_porsi'  => 40,
                'harga_satuan'  => 28000,
                'total_harga'   => 1120000,
                'alamat_antar'  => 'Jl. Melati No. 12, Bandar Lampung',
                'catatan'       => 'Kirim jam 10.00 WIB',
                'status'        => 'Dimasak',
                'created_by'    => $wong?->id,
            ]);

            Order::create([
                'nama_pemesan'  => 'Pak Budi',
                'no_hp'         => '081298765432',
                'tanggal_acara' => Carbon::today()->addDays(2)->toDateString(),
                'menu_id'       => $menuMap['Paket Prasmanan Sehat Non-Seafood']->id,
                'jumlah_porsi'  => 60,
                'harga_satuan'  => 50000,
                'total_harga'   => 3000000,
                'alamat_antar'  => 'Gedung Serbaguna Kemiling',
                'catatan'       => 'Acara rapat kantor',
                'status'        => 'Baru',
                'created_by'    => $wong?->id,
            ]);

            Order::create([
                'nama_pemesan'  => 'Mbak Dina',
                'no_hp'         => '081234567890',
                'tanggal_acara' => Carbon::today()->subDays(7)->toDateString(),
                'menu_id'       => $menuMap['Nasi Kotak Cumi Saus Tiram (Lama)']->id,
                'jumlah_porsi'  => 25,
                'harga_satuan'  => 36000,
                'total_harga'   => 900000,
                'alamat_antar'  => 'Jl. Melati No. 12, Bandar Lampung',
                'catatan'       => 'Pesanan bulan lalu (menu lama)',
                'status'        => 'Dikirim',
                'created_by'    => $nyak?->id,
            ]);

            Order::create([
                'nama_pemesan'  => 'Mas Andi',
                'no_hp'         => '085611223344',
                'tanggal_acara' => Carbon::today()->addDays(5)->toDateString(),
                'menu_id'       => $menuMap['Nasi Kotak Udang Balado']->id,
                'jumlah_porsi'  => 30,
                'harga_satuan'  => 38000,
                'total_harga'   => 1140000,
                'alamat_antar'  => 'Perum Sukarame Blok B3',
                'catatan'       => 'Batal karena acara diundur',
                'status'        => 'Batal',
                'created_by'    => $wong?->id,
            ]);
        }
    }
}
