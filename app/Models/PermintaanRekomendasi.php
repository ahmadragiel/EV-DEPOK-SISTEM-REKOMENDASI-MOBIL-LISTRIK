<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PermintaanRekomendasi extends Model
{
    use HasFactory;

    protected $table = 'permintaan_rekomendasis';

    protected $fillable = [
        'kode_permintaan',
        'tanggal_permintaan',
        'batas_anggaran',
        'jarak_minimum',
        'preferensi_baterai',
        'wilayah',
        'total_alternatif',
        'snapshot_kriteria',
        'meta',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_permintaan' => 'datetime',
            'batas_anggaran' => 'decimal:2',
            'jarak_minimum' => 'integer',
            'total_alternatif' => 'integer',
            'snapshot_kriteria' => 'array',
            'meta' => 'array',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'kode_permintaan';
    }

    public function hasilRekomendasis(): HasMany
    {
        return $this->hasMany(HasilRekomendasi::class)->orderBy('peringkat');
    }

    public function getBatasAnggaranJutaAttribute(): float
    {
        return round((float) $this->batas_anggaran / 1_000_000, 2);
    }
}
