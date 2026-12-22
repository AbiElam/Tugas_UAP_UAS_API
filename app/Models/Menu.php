<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    protected $fillable = [
        'nama',
        'kategori',
        'harga_per_porsi',
        'alergen',
        'deskripsi',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'harga_per_porsi' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public static function normalizeAllergens(string $text): array
    {
        $parts = preg_split('/[,;|]+/', mb_strtolower($text)) ?: [];
        $clean = [];
        foreach ($parts as $part) {
            $item = trim($part);
            if ($item !== '') {
                $clean[$item] = true;
            }
        }
        return array_keys($clean);
    }

    public function getAlergenListAttribute(): array
    {
        return self::normalizeAllergens((string) $this->alergen);
    }
}
