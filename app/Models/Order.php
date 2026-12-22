<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    protected $fillable = [
        'nama_pemesan',
        'no_hp',
        'tanggal_acara',
        'menu_id',
        'jumlah_porsi',
        'harga_satuan',
        'total_harga',
        'alamat_antar',
        'catatan',
        'status',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_acara' => 'date:Y-m-d',
            'jumlah_porsi' => 'integer',
            'harga_satuan' => 'integer',
            'total_harga' => 'integer',
        ];
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
