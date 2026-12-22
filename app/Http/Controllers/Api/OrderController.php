<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    private function formatOrder(Order $order): array
    {
        $order->loadMissing('menu');

        return [
            'id'            => $order->id,
            'nama_pemesan'  => $order->nama_pemesan,
            'no_hp'         => $order->no_hp,
            'tanggal_acara' => $order->tanggal_acara?->format('Y-m-d'),
            'menu_id'       => $order->menu_id,
            'menu_nama'     => $order->menu?->nama,
            'menu_kategori' => $order->menu?->kategori,
            'menu_alergen'  => $order->menu?->alergen ?? '',
            'menu_aktif'    => (bool) ($order->menu?->is_active ?? false),
            'jumlah_porsi'  => $order->jumlah_porsi,
            'harga_satuan'  => $order->harga_satuan,
            'total_harga'   => $order->total_harga,
            'alamat_antar'  => $order->alamat_antar,
            'catatan'       => $order->catatan ?? '',
            'status'        => $order->status,
            'created_at'    => $order->created_at?->format('Y-m-d H:i:s'),
        ];
    }

    public function index(Request $request): JsonResponse
    {
        $status = trim((string) $request->query('status', ''));
        if ($status !== '' && !in_array($status, ['Baru', 'Dimasak', 'Dikirim', 'Batal'], true)) {
            return response()->json([
                'success' => false,
                'message' => 'Filter status tidak valid.',
            ], 422);
        }

        $query = Order::with('menu');
        if ($status !== '') {
            $query->where('status', $status);
        }

        $orders = $query
            ->orderBy('tanggal_acara')
            ->orderByDesc('id')
            ->get()
            ->map(fn (Order $o) => $this->formatOrder($o));

        return response()->json([
            'success' => true,
            'data'    => $orders,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'nama_pemesan'  => ['required', 'string', 'max:120'],
            'no_hp'         => ['required', 'string', 'regex:/^[0-9+]{8,18}$/'],
            'tanggal_acara' => ['required', 'date_format:Y-m-d'],
            'menu_id'       => ['required', 'integer', 'exists:menus,id'],
            'jumlah_porsi'  => ['required', 'integer', 'min:1'],
            'alamat_antar'  => ['required', 'string'],
            'catatan'       => ['nullable', 'string'],
        ]);

        $menu = Menu::findOrFail($data['menu_id']);
        if (!$menu->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Menu tersebut sudah dinonaktifkan dan tidak dapat dipesan lagi.',
            ], 422);
        }

        $hargaSatuan = $menu->harga_per_porsi;
        $totalHarga = $hargaSatuan * (int) $data['jumlah_porsi'];

        $order = Order::create([
            'nama_pemesan'  => trim($data['nama_pemesan']),
            'no_hp'         => preg_replace('/\s+/', '', trim($data['no_hp'])),
            'tanggal_acara' => $data['tanggal_acara'],
            'menu_id'       => $menu->id,
            'jumlah_porsi'  => (int) $data['jumlah_porsi'],
            'harga_satuan'  => $hargaSatuan,
            'total_harga'   => $totalHarga,
            'alamat_antar'  => trim($data['alamat_antar']),
            'catatan'       => trim((string) ($data['catatan'] ?? '')),
            'status'        => 'Baru',
            'created_by'    => $request->user()?->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pesanan berhasil disimpan.',
            'data'    => $this->formatOrder($order),
        ], 201);
    }

    public function updateStatus(Request $request, Order $order): JsonResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['Baru', 'Dimasak', 'Dikirim', 'Batal'])],
        ]);

        $order->update(['status' => $data['status']]);

        return response()->json([
            'success' => true,
            'message' => 'Status pesanan diperbarui menjadi ' . $order->status . '.',
            'data'    => $this->formatOrder($order->fresh('menu')),
        ]);
    }

    public function kitchen(): JsonResponse
    {
        // Daftar kerja dapur: hanya Baru & Dimasak, urut tanggal_acara terdekat
        $orders = Order::with('menu')
            ->whereIn('status', ['Baru', 'Dimasak'])
            ->orderBy('tanggal_acara')
            ->orderBy('id')
            ->get()
            ->map(fn (Order $o) => $this->formatOrder($o));

        return response()->json([
            'success' => true,
            'data'    => $orders,
        ]);
    }

    public function history(Request $request): JsonResponse
    {
        $noHp = preg_replace('/\s+/', '', trim((string) $request->query('no_hp', '')));
        if ($noHp === '') {
            return response()->json([
                'success' => false,
                'message' => 'Parameter no_hp wajib diisi untuk mencari riwayat pemesan.',
            ], 422);
        }

        $orders = Order::with('menu')
            ->where('no_hp', 'like', '%' . $noHp . '%')
            ->orderByDesc('tanggal_acara')
            ->orderByDesc('id')
            ->get()
            ->map(fn (Order $o) => $this->formatOrder($o));

        return response()->json([
            'success' => true,
            'query'   => $noHp,
            'total'   => $orders->count(),
            'data'    => $orders,
        ]);
    }
}
