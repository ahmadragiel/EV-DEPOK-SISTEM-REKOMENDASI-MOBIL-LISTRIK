<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HasilRekomendasi extends Model
{
    use HasFactory;

    protected $table = 'hasil_rekomendasis';

    protected $fillable = [
        'permintaan_rekomendasi_id',
        'mobil_id',
        'nilai_preferensi',
        'peringkat',
        'snapshot',
    ];

    protected function casts(): array
    {
        return [
            'nilai_preferensi' => 'decimal:10',
            'peringkat' => 'integer',
            'snapshot' => 'array',
        ];
    }

    public function permintaan(): BelongsTo
    {
        return $this->belongsTo(PermintaanRekomendasi::class, 'permintaan_rekomendasi_id');
    }

    public function mobil(): BelongsTo
    {
        return $this->belongsTo(Mobil::class);
    }
}
