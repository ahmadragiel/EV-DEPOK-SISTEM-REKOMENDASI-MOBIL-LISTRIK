<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penilaian extends Model
{
    use HasFactory;

    protected $fillable = [
        'mobil_id',
        'kriteria_id',
        'nilai',
        'sumber_data',
        'url_sumber',
        'tanggal_verifikasi',
        'catatan',
        'status_verifikasi',
    ];

    protected function casts(): array
    {
        return [
            'nilai' => 'decimal:4',
            'tanggal_verifikasi' => 'date',
        ];
    }

    public function mobil(): BelongsTo
    {
        return $this->belongsTo(Mobil::class);
    }

    public function kriteria(): BelongsTo
    {
        return $this->belongsTo(Kriteria::class);
    }

    public function scopeTerverifikasi(Builder $query): Builder
    {
        return $query->where('status_verifikasi', 'terverifikasi');
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->status_verifikasi === 'terverifikasi' ? 'Terverifikasi' : 'Belum diverifikasi';
    }

    public function getStatusBadgeAttribute(): string
    {
        return $this->status_verifikasi === 'terverifikasi' ? 'success' : 'warning';
    }
}
