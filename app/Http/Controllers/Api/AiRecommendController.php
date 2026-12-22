<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AiRecommendController extends Controller
{
    public function recommend(Request $request): JsonResponse
    {
        $data = $request->validate([
            'cerita_acara' => ['required', 'string', 'min:5'],
        ]);

        $cerita = trim($data['cerita_acara']);
        $activeMenus = Menu::where('is_active', true)->orderBy('id')->get();

        if ($activeMenus->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada menu aktif yang tersedia saat ini.',
            ], 422);
        }

        $activeById = [];
        $knownAllergens = ['kacang', 'udang', 'telur', 'susu', 'cumi', 'seafood', 'ikan', 'kedelai', 'gluten'];
        foreach ($activeMenus as $menu) {
            $activeById[$menu->id] = $menu;
            foreach ($menu->alergen_list as $al) {
                if (!in_array($al, $knownAllergens, true)) {
                    $knownAllergens[] = $al;
                }
            }
        }

        $storyAllergens = $this->detectAllergensFromText($cerita, $knownAllergens);

        $apiKey = trim((string) config('services.omniroute.api_key'));
        $endpoint = (string) config('services.omniroute.endpoint');
        $model = (string) config('services.omniroute.model');
        $timeout = (int) config('services.omniroute.timeout', 12);

        if ($apiKey === '') {
            return response()->json([
                'success'  => false,
                'fallback' => true,
                'message'  => 'Layanan AI belum dikonfigurasi (OMNIROUTE_API_KEY belum diisi di .env server). Silakan pilih menu secara manual.',
            ], 503);
        }

        $menuSummary = $activeMenus->map(fn (Menu $m) => [
            'id'              => $m->id,
            'nama'            => $m->nama,
            'kategori'        => $m->kategori,
            'harga_per_porsi' => $m->harga_per_porsi,
            'alergen'         => $m->alergen !== '' ? $m->alergen : 'tidak ada',
            'deskripsi'       => $m->deskripsi,
        ])->values()->all();

        $systemPrompt = "Anda adalah asisten katering internal. Tugas Anda membaca cerita acara pelanggan dan menyarankan 1 sampai 3 menu dari daftar MENU AKTIF.\n"
            . "ATURAN WAJIB:\n"
            . "1. Hanya boleh memilih id menu yang ada di daftar MENU AKTIF.\n"
            . "2. DILARANG KERAS menyarankan menu yang mengandung bahan alergen yang disebut pelanggan (termasuk padanannya seperti telor=telur).\n"
            . "3. Balas HANYA dalam format JSON valid tanpa teks lain dengan struktur:\n"
            . '{"alergen_terdeteksi":["..."],"rekomendasi":[{"menu_id":1,"alasan":"..."}],"catatan_keamanan":"..."}';

        $userPrompt = "Cerita acara pelanggan:\n" . $cerita . "\n\nDaftar MENU AKTIF:\n" . json_encode($menuSummary, JSON_UNESCAPED_UNICODE);

        try {
            $response = Http::timeout($timeout)
                ->connectTimeout(5)
                ->withToken($apiKey)
                ->acceptJson()
                ->post($endpoint, [
                    'model'       => $model,
                    'temperature' => 0.2,
                    'messages'    => [
                        ['role' => 'system', 'content' => $systemPrompt],
                        ['role' => 'user', 'content' => $userPrompt],
                    ],
                ]);
        } catch (ConnectionException $e) {
            return response()->json([
                'success'  => false,
                'fallback' => true,
                'message'  => 'AI OmniRoute tidak dapat dihubungi atau terlalu lambat. Silakan pilih menu secara manual.',
            ], 503);
        }

        if (!$response->successful()) {
            return response()->json([
                'success'  => false,
                'fallback' => true,
                'message'  => 'Layanan AI OmniRoute mengembalikan status galat (HTTP ' . $response->status() . '). Silakan pilih menu secara manual.',
            ], 502);
        }

        $content = (string) ($response->json('choices.0.message.content') ?? '');
        $cleanJson = preg_replace('/^```(?:json)?\s*|\s*```$/m', '', trim($content)) ?? trim($content);
        $aiResult = json_decode($cleanJson, true);

        if (!is_array($aiResult) || !isset($aiResult['rekomendasi']) || !is_array($aiResult['rekomendasi'])) {
            return response()->json([
                'success'  => false,
                'fallback' => true,
                'message'  => 'Keluaran AI tidak sesuai format yang diharapkan. Silakan pilih menu secara manual.',
            ], 502);
        }

        $blockedMap = [];
        if (!empty($aiResult['alergen_terdeteksi']) && is_array($aiResult['alergen_terdeteksi'])) {
            foreach ($aiResult['alergen_terdeteksi'] as $a) {
                $norm = str_replace('telor', 'telur', mb_strtolower(trim((string) $a)));
                if ($norm !== '') {
                    $blockedMap[$norm] = true;
                }
            }
        }
        foreach ($storyAllergens as $sa) {
            $blockedMap[$sa] = true;
        }
        $blockedAllergens = array_keys($blockedMap);

        // Validasi ulang keluaran AI di sisi server sebelum dikirim ke browser
        $verified = [];
        $filteredOut = [];

        foreach ($aiResult['rekomendasi'] as $rec) {
            $mid = (int) ($rec['menu_id'] ?? 0);
            if (!isset($activeById[$mid])) {
                continue;
            }
            $menu = $activeById[$mid];
            $overlap = array_values(array_intersect($menu->alergen_list, $blockedAllergens));
            if (count($overlap) > 0) {
                $filteredOut[] = $menu->nama . ' (mengandung ' . implode(', ', $overlap) . ')';
                continue;
            }

            $verified[] = [
                'menu_id'         => $menu->id,
                'nama'            => $menu->nama,
                'kategori'        => $menu->kategori,
                'harga_per_porsi' => $menu->harga_per_porsi,
                'alergen'         => $menu->alergen,
                'alasan'          => trim((string) ($rec['alasan'] ?? '')),
            ];
        }

        return response()->json([
            'success' => true,
            'data'    => [
                'alergen_terdeteksi' => $blockedAllergens,
                'rekomendasi'        => $verified,
                'difilter_server'    => $filteredOut,
                'catatan_keamanan'   => trim((string) ($aiResult['catatan_keamanan'] ?? 'Petugas wajib memeriksa ulang alergen sebelum menyimpan pesanan.')),
            ],
        ]);
    }

    private function detectAllergensFromText(string $text, array $knownAllergens): array
    {
        $lower = mb_strtolower($text);
        $lower = str_replace(['telor', 'kacang-kacangan', 'olahan susu'], ['telur', 'kacang', 'susu'], $lower);

        $found = [];
        foreach ($knownAllergens as $allergen) {
            if (preg_match('/\b' . preg_quote($allergen, '/') . '\b/u', $lower)) {
                $found[$allergen] = true;
            }
        }
        return array_keys($found);
    }
}
