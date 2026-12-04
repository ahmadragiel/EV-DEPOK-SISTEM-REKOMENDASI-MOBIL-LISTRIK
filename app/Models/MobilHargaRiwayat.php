<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MobilHargaRiwayat extends Model
{
    protected $fillable = [
        'mobil_id',
        'harga',
        'tanggal',
        'kota',
        'sumber',
        'url_sumber',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'tanggal' => 'date',
        ];
    }

    public function mobil(): BelongsTo
    {
        return $this->belongsTo(Mobil::class);
    }
}
