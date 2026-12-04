<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MobilGambar extends Model
{
    protected $fillable = [
        'mobil_id',
        'path',
        'alt_text',
        'urutan',
        'sumber',
        'url_sumber',
        'lisensi',
        'is_utama',
    ];

    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
            'is_utama' => 'boolean',
        ];
    }

    public function mobil(): BelongsTo
    {
        return $this->belongsTo(Mobil::class);
    }

    public function scopeUtama(Builder $query): Builder
    {
        return $query->where('is_utama', true);
    }

    public function getUrlAttribute(): string
    {
        return str_starts_with($this->path, 'images/')
            ? asset($this->path)
            : asset('storage/'.$this->path);
    }
}
