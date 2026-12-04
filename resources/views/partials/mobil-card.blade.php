@php
    use App\Support\Format;
    $jumlahPenilaian = $mobil->penilaians_count ?? $mobil->penilaians->count();
    $altGambar = $mobil->gambar_utama?->alt_text ?? 'Gambar '.$mobil->nama_lengkap;
@endphp
<article class="vehicle-card">
    <div class="vehicle-media">
        @if ($mobil->gambar_url)
            <img src="{{ $mobil->gambar_url }}" alt="{{ $altGambar }}" loading="lazy" width="640" height="400">
        @else
            <div class="data-plate">
                <span class="data-plate-code">{{ $mobil->kode_label }}</span>
                <span class="data-plate-line" aria-hidden="true"></span>
                <span class="data-plate-label">Foto belum tersedia</span>
            </div>
        @endif
    </div>
    <div class="vehicle-body">
        <div class="vehicle-badges">
            @include('partials.badge-mobil', ['mobil' => $mobil])
        </div>
        <h2 class="vehicle-name h5 mb-1">
            <a href="{{ route('mobil.show', $mobil) }}" class="text-reset">{{ $mobil->nama_lengkap }}</a>
        </h2>
        <p class="vehicle-variant">{{ $mobil->merek }} &middot; {{ $mobil->model }}</p>
        @if ($mobil->status_harga === 'terverifikasi')
            <p class="vehicle-price">{{ Format::rupiahJuta($mobil->harga) }}</p>
        @else
            <p class="vehicle-price is-unverified">Harga masih diverifikasi</p>
        @endif
        <div class="spec-grid">
            <div class="spec-item">
                <span class="spec-label">Jarak tempuh</span>
                <span class="spec-value">{{ $mobil->jarak_label }}</span>
            </div>
            <div class="spec-item">
                <span class="spec-label">Garansi kendaraan</span>
                <span class="spec-value">{{ $mobil->garansi_kendaraan_label }}</span>
            </div>
            <div class="spec-item">
                <span class="spec-label">Isi DC</span>
                <span class="spec-value">{{ $mobil->pengisian_dc_label }}</span>
            </div>
            <div class="spec-item">
                <span class="spec-label">Baterai</span>
                <span class="spec-value">
                    {{ $mobil->kapasitas_baterai !== null ? Format::angka($mobil->kapasitas_baterai).' kWh' : 'Informasi belum tersedia' }}
                    @if ($mobil->tipe_baterai)
                        &middot; {{ $mobil->tipe_baterai }}
                    @endif
                </span>
            </div>
        </div>
        <div class="vehicle-actions">
            <span class="text-muted small">{{ $jumlahPenilaian }} kriteria dinilai</span>
            <a class="btn btn-sm btn-outline-primary" href="{{ route('mobil.show', $mobil) }}">Lihat detail</a>
        </div>
    </div>
</article>
