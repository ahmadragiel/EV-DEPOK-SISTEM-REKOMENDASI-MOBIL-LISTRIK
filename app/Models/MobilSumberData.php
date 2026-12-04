<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MobilSumberData extends Model
{
    protected $table = 'mobil_sumber_data';

    protected $fillable = [
        'mobil_id',
        'atribut',
        'nilai',
        'nama_sumber',
        'url',
        'tanggal_akses',
        'tanggal_publikasi',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_akses' => 'date',
            'tanggal_publikasi' => 'date',
        ];
    }

    public function mobil(): BelongsTo
    {
        return $this->belongsTo(Mobil::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->status === 'terverifikasi' ? 'Terverifikasi' : 'Perlu verifikasi';
    }
}
