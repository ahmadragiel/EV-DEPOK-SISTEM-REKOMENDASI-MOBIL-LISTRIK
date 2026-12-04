<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Mobil extends Model
{
    use HasFactory;

    protected $fillable = [
        'admin_id',
        'kode_alternatif',
        'merek',
        'model',
        'varian',
        'slug',
        'harga',
        'status_harga',
        'tanggal_harga',
        'kota_harga',
        'jarak_tempuh',
        'standar_jarak',
        'jarak_tempuh_alternatif',
        'standar_jarak_alternatif',
        'kapasitas_baterai',
        'tipe_baterai',
        'daya_motor_kw',
        'tenaga_hp',
        'torsi_nm',
        'penggerak',
        'garansi_baterai',
        'garansi_baterai_km',
        'batas_km_garansi',
        'garansi_kendaraan_tahun',
        'garansi_kendaraan_km',
        'waktu_pengisian',
        'dc_soc_mulai',
        'dc_soc_akhir',
        'dc_daya_kw',
        'waktu_pengisian_ac_jam',
        'ac_daya_kw',
        'konektor',
        'catatan_pengisian',
        'standar_pengisian',
        'panjang_mm',
        'lebar_mm',
        'tinggi_mm',
        'jarak_sumbu_mm',
        'kapasitas_bagasi_liter',
        'kapasitas_kursi',
        'layanan_gratis',
        'bantuan_darurat',
        'fitur_utama',
        'skor_layanan',
        'catatan_layanan',
        'jumlah_dealer_depok',
        'deskripsi',
        'gambar',
        'sumber_data',
        'url_sumber',
        'sumber_utama',
        'url_sumber_utama',
        'tanggal_akses',
        'tanggal_verifikasi',
        'terakhir_diperiksa',
        'kedaluwarsa_data',
        'catatan_data',
        'catatan_verifikasi',
        'status_verifikasi',
        'is_aktif',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'tanggal_harga' => 'date',
            'jarak_tempuh' => 'integer',
            'jarak_tempuh_alternatif' => 'integer',
            'kapasitas_baterai' => 'decimal:2',
            'daya_motor_kw' => 'decimal:2',
            'tenaga_hp' => 'integer',
            'torsi_nm' => 'integer',
            'garansi_baterai' => 'integer',
            'garansi_baterai_km' => 'integer',
            'batas_km_garansi' => 'integer',
            'garansi_kendaraan_tahun' => 'integer',
            'garansi_kendaraan_km' => 'integer',
            'waktu_pengisian' => 'decimal:2',
            'dc_soc_mulai' => 'integer',
            'dc_soc_akhir' => 'integer',
            'dc_daya_kw' => 'decimal:2',
            'waktu_pengisian_ac_jam' => 'decimal:2',
            'ac_daya_kw' => 'decimal:2',
            'panjang_mm' => 'integer',
            'lebar_mm' => 'integer',
            'tinggi_mm' => 'integer',
            'jarak_sumbu_mm' => 'integer',
            'kapasitas_bagasi_liter' => 'integer',
            'kapasitas_kursi' => 'integer',
            'fitur_utama' => 'array',
            'skor_layanan' => 'integer',
            'jumlah_dealer_depok' => 'integer',
            'tanggal_akses' => 'date',
            'tanggal_verifikasi' => 'date',
            'terakhir_diperiksa' => 'date',
            'kedaluwarsa_data' => 'date',
            'is_aktif' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class);
    }

    public function penilaians(): HasMany
    {
        return $this->hasMany(Penilaian::class);
    }

    public function hasilRekomendasis(): HasMany
    {
        return $this->hasMany(HasilRekomendasi::class);
    }

    public function gambars(): HasMany
    {
        return $this->hasMany(MobilGambar::class)->orderBy('urutan')->orderBy('id');
    }

    public function sumberData(): HasMany
    {
        return $this->hasMany(MobilSumberData::class)->orderBy('atribut');
    }

    public function hargaRiwayats(): HasMany
    {
        return $this->hasMany(MobilHargaRiwayat::class)->latest('tanggal')->latest('id');
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('is_aktif', true);
    }

    public function scopeTerverifikasi(Builder $query): Builder
    {
        return $query->where('status_verifikasi', 'terverifikasi');
    }

    public function scopeTampilPublik(Builder $query): Builder
    {
        return $query->aktif()->terverifikasi();
    }

    public function scopeHargaTerverifikasi(Builder $query): Builder
    {
        return $query->where('status_harga', 'terverifikasi');
    }

    public function getNamaLengkapAttribute(): string
    {
        return trim("{$this->merek} {$this->model} {$this->varian}");
    }

    public function getKodeLabelAttribute(): string
    {
        return $this->kode_alternatif ?: 'MBL-'.$this->id;
    }

    public function getHargaJutaAttribute(): float
    {
        return round((float) $this->harga / 1_000_000, 2);
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->status_verifikasi === 'terverifikasi' ? 'Terverifikasi' : 'Draft';
    }

    public function getStatusBadgeAttribute(): string
    {
        return $this->status_verifikasi === 'terverifikasi' ? 'verified' : 'draft';
    }

    public function getStatusHargaLabelAttribute(): string
    {
        return $this->status_harga === 'terverifikasi' ? 'Harga terverifikasi' : 'Harga perlu verifikasi';
    }

    public function getStatusHargaBadgeAttribute(): string
    {
        return $this->status_harga === 'terverifikasi' ? 'verified' : 'warning';
    }

    public function getTipeBateraiLabelAttribute(): string
    {
        return $this->tipe_baterai ?: 'Informasi belum tersedia';
    }

    public function getJarakLabelAttribute(): string
    {
        $standard = $this->standar_jarak ? ' '.$this->standar_jarak : '';

        return number_format($this->jarak_tempuh, 0, ',', '.').' km'.$standard;
    }

    public function getJarakAlternatifLabelAttribute(): ?string
    {
        if ($this->jarak_tempuh_alternatif === null) {
            return null;
        }

        $standard = $this->standar_jarak_alternatif ? ' '.$this->standar_jarak_alternatif : '';

        return number_format($this->jarak_tempuh_alternatif, 0, ',', '.').' km'.$standard;
    }

    public function getPengisianDcLabelAttribute(): string
    {
        if ($this->waktu_pengisian === null) {
            return 'Informasi belum tersedia';
        }

        $parts = [];
        if ($this->dc_soc_mulai !== null && $this->dc_soc_akhir !== null) {
            $parts[] = $this->dc_soc_mulai.'–'.$this->dc_soc_akhir.'%';
        }
        $parts[] = number_format((float) $this->waktu_pengisian, 0, ',', '.').' menit';
        if ($this->dc_daya_kw !== null) {
            $parts[] = number_format((float) $this->dc_daya_kw, 0, ',', '.').' kW';
        }

        return implode(' · ', $parts);
    }

    public function getGaransiKendaraanLabelAttribute(): string
    {
        if ($this->garansi_kendaraan_tahun === null) {
            return 'Informasi belum tersedia';
        }

        $label = $this->garansi_kendaraan_tahun.' tahun';
        if ($this->garansi_kendaraan_km !== null) {
            $label .= ' / '.number_format($this->garansi_kendaraan_km, 0, ',', '.').' km';
        }

        return $label;
    }

    public function getGaransiBateraiLabelAttribute(): string
    {
        if ($this->garansi_baterai === null) {
            return 'Informasi belum tersedia';
        }

        $label = $this->garansi_baterai.' tahun';
        if ($this->garansi_baterai_km !== null) {
            $label .= ' / '.number_format($this->garansi_baterai_km, 0, ',', '.').' km';
        }

        return $label;
    }

    public function getDcPowerLabelAttribute(): string
    {
        return $this->dc_daya_kw !== null
            ? number_format((float) $this->dc_daya_kw, 0, ',', '.').' kW'
            : 'Daya charger belum tersedia';
    }

    public function getDimensiLabelAttribute(): ?string
    {
        if ($this->panjang_mm === null || $this->lebar_mm === null || $this->tinggi_mm === null) {
            return null;
        }

        return number_format($this->panjang_mm, 0, ',', '.').' × '
            .number_format($this->lebar_mm, 0, ',', '.').' × '
            .number_format($this->tinggi_mm, 0, ',', '.').' mm';
    }

    public function getGambarUtamaAttribute(): ?MobilGambar
    {
        if ($this->relationLoaded('gambars')) {
            return $this->gambars->firstWhere('is_utama', true) ?: $this->gambars->first();
        }

        return $this->gambars()->orderByDesc('is_utama')->first();
    }

    public function getGambarUrlAttribute(): ?string
    {
        $utama = $this->gambar_utama;

        if ($utama) {
            return $utama->url;
        }

        if (! $this->gambar) {
            return null;
        }

        return str_starts_with($this->gambar, 'images/')
            ? asset($this->gambar)
            : asset('storage/'.$this->gambar);
    }

    public function getSumberUtamaUrlAttribute(): ?string
    {
        return $this->url_sumber_utama ?: $this->url_sumber;
    }

    public function getSumberUtamaNamaAttribute(): string
    {
        return $this->sumber_utama ?: ($this->sumber_data ?: 'Informasi belum tersedia');
    }

    public static function buatSlug(string $merek, string $model, string $varian, ?string $kode = null, ?int $abaikanId = null): string
    {
        $dasar = $kode !== null && trim($kode) !== ''
            ? Str::slug($kode)
            : Str::slug(trim($merek.' '.$model.' '.$varian));
        $dasar = $dasar !== '' ? $dasar : 'mobil';
        $slug = $dasar;
        $urutan = 2;

        while (static::query()
            ->where('slug', $slug)
            ->when($abaikanId, fn (Builder $query) => $query->whereKeyNot($abaikanId))
            ->exists()) {
            $slug = $dasar.'-'.$urutan;
            $urutan++;
        }

        return $slug;
    }
}
