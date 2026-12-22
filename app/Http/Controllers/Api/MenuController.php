<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MenuController extends Controller
{
    private function formatMenu(Menu $menu): array
    {
        return [
            'id'              => $menu->id,
            'nama'            => $menu->nama,
            'kategori'        => $menu->kategori,
            'harga_per_porsi' => $menu->harga_per_porsi,
            'alergen'         => $menu->alergen,
            'alergen_list'    => $menu->alergen_list,
            'deskripsi'       => $menu->deskripsi,
            'is_active'       => $menu->is_active,
        ];
    }

    public function index(Request $request): JsonResponse
    {
        $query = Menu::query();
        if ($request->query('active_only') === '1') {
            $query->where('is_active', true);
        }

        $menus = $query
            ->orderByDesc('is_active')
            ->orderBy('kategori')
            ->orderBy('nama')
            ->get()
            ->map(fn (Menu $m) => $this->formatMenu($m));

        return response()->json([
            'success' => true,
            'data'    => $menus,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'nama'            => ['required', 'string', 'max:120'],
            'kategori'        => ['required', Rule::in(['Nasi Kotak', 'Prasmanan', 'Kue'])],
            'harga_per_porsi' => ['required', 'integer', 'min:1'],
            'alergen'         => ['nullable', 'string', 'max:255'],
            'deskripsi'       => ['nullable', 'string', 'max:255'],
            'is_active'       => ['sometimes', 'boolean'],
        ]);

        $menu = Menu::create([
            'nama'            => trim($data['nama']),
            'kategori'        => $data['kategori'],
            'harga_per_porsi' => (int) $data['harga_per_porsi'],
            'alergen'         => implode(', ', Menu::normalizeAllergens((string) ($data['alergen'] ?? ''))),
            'deskripsi'       => trim((string) ($data['deskripsi'] ?? '')),
            'is_active'       => $data['is_active'] ?? true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Menu berhasil ditambahkan.',
            'data'    => $this->formatMenu($menu),
        ], 201);
    }

    public function update(Request $request, Menu $menu): JsonResponse
    {
        $data = $request->validate([
            'nama'            => ['required', 'string', 'max:120'],
            'kategori'        => ['required', Rule::in(['Nasi Kotak', 'Prasmanan', 'Kue'])],
            'harga_per_porsi' => ['required', 'integer', 'min:1'],
            'alergen'         => ['nullable', 'string', 'max:255'],
            'deskripsi'       => ['nullable', 'string', 'max:255'],
            'is_active'       => ['sometimes', 'boolean'],
        ]);

        $menu->update([
            'nama'            => trim($data['nama']),
            'kategori'        => $data['kategori'],
            'harga_per_porsi' => (int) $data['harga_per_porsi'],
            'alergen'         => implode(', ', Menu::normalizeAllergens((string) ($data['alergen'] ?? ''))),
            'deskripsi'       => trim((string) ($data['deskripsi'] ?? '')),
            'is_active'       => $data['is_active'] ?? $menu->is_active,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Menu berhasil diperbarui.',
            'data'    => $this->formatMenu($menu->fresh()),
        ]);
    }

    public function toggleStatus(Request $request, Menu $menu): JsonResponse
    {
        $data = $request->validate([
            'is_active' => ['required', 'boolean'],
        ]);

        $menu->update(['is_active' => (bool) $data['is_active']]);

        return response()->json([
            'success' => true,
            'message' => $menu->is_active
                ? 'Menu diaktifkan kembali.'
                : 'Menu dinonaktifkan (riwayat pesanan lama tetap aman).',
            'data' => $this->formatMenu($menu->fresh()),
        ]);
    }
}
