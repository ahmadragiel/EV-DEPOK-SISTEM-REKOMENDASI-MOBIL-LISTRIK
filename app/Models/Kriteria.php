<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kriteria extends Model
{
    use HasFactory;

    protected $fillable = [
        'admin_id',
        'kode',
        'nama_kriteria',
        'jenis',
        'bobot',
        'satuan',
        'deskripsi',
        'is_aktif',
    ];

    protected function casts(): array
    {
        return [
            'bobot' => 'decimal:4',
            'is_aktif' => 'boolean',
        ];
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class);
    }

    public function subkriterias(): HasMany
    {
        return $this->hasMany(Subkriteria::class);
    }

    public function penilaians(): HasMany
    {
        return $this->hasMany(Penilaian::class);
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('is_aktif', true);
    }

    public function getJenisLabelAttribute(): string
    {
        return $this->jenis === 'cost' ? 'Cost' : 'Benefit';
    }

    public function getBobotPersenAttribute(): float
    {
        return round((float) $this->bobot * 100, 2);
    }
}
