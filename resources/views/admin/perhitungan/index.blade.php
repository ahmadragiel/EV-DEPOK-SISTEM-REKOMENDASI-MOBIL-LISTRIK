@extends('layouts.admin')

@section('title', 'Perhitungan SAW')
@section('page-title', 'Perhitungan SAW')

@section('content')
    <div class="admin-page-head">
        <div>
            <span class="eyebrow">Pratinjau administrator</span>
            <h1>Pratinjau perhitungan SAW</h1>
            <p>Hitung peringkat dari data yang ada tanpa menyimpan permintaan. Kendaraan yang belum layak tetap ditampilkan beserta alasannya.</p>
        </div>
        <div class="page-actions">
            <a class="btn btn-outline-primary" href="{{ route('rekomendasi.create') }}" target="_blank" rel="noopener">
                <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                Buka formulir publik
            </a>
        </div>
    </div>

    <div class="stat-strip">
        <div class="stat-cell">
            <span class="stat-value">{{ number_format($totalBobot, 4, ',', '.') }}</span>
            <span class="stat-label">Total bobot aktif</span>
        </div>
        <div class="stat-cell">
            <span class="stat-value">{{ $totalSiap }}</span>
            <span class="stat-label">Mobil siap dihitung</span>
        </div>
        <div class="stat-cell">
            <span class="stat-value">{{ $totalAktif }}</span>
            <span class="stat-label">Mobil aktif</span>
        </div>
        <div class="stat-cell">
            <span class="stat-value">{{ $totalPerluVerifikasi }}</span>
            <span class="stat-label">Harga perlu verifikasi</span>
        </div>
    </div>

    @if (! $konfigurasiValid)
        <div class="alert alert-warning" role="alert">
            <div class="d-flex align-items-start gap-2">
                <i class="bi bi-exclamation-triangle-fill mt-1" aria-hidden="true"></i>
                <div>
                    <strong>Perhitungan diblokir.</strong>
                    @if ($kriteria->isEmpty())
                        Belum ada kriteria aktif.
                    @else
                        Total bobot aktif {{ number_format($totalBobot, 4, ',', '.') }}, seharusnya 1,0000.
                    @endif
                    <a class="alert-link" href="{{ route('admin.kriteria.index') }}">Perbaiki konfigurasi kriteria</a>.
                </div>
            </div>
        </div>
    @endif

    <div class="row g-3">
        <div class="col-xl-7">
            <form class="admin-card" method="POST" action="{{ route('admin.perhitungan.preview') }}" data-loading-form>
                @csrf
                <div class="admin-card-head">
                    <div>
                        <h2>Jalankan pratinjau</h2>
                        <p>Seluruh mobil aktif diperiksa. Hanya yang lolos kelayakan masuk matriks; sisanya tercatat sebagai dilewati.</p>
                    </div>
                    <span class="badge {{ $totalSiap > 0 ? 'badge-verified' : 'badge-warning' }}">{{ $totalSiap }} siap</span>
                </div>

                <ul class="check-list">
                    <li><i class="bi bi-check2" aria-hidden="true"></i>Aktif dan terverifikasi.</li>
                    <li><i class="bi bi-check2" aria-hidden="true"></i>Harga final dengan tanggal dan kota.</li>
                    <li><i class="bi bi-check2" aria-hidden="true"></i>Lima nilai kriteria terverifikasi dan bersumber.</li>
                    <li><i class="bi bi-check2" aria-hidden="true"></i>Atribut wajib lengkap, termasuk rentang SOC pengisian DC.</li>
                </ul>

                @error('perhitungan')
                    <div class="alert alert-warning mt-3 mb-0" role="alert">{{ $message }}</div>
                @enderror

                <div class="form-actions">
                    <button class="btn btn-primary" type="submit" data-loading-label="Menghitung..." @disabled(! $konfigurasiValid || $totalSiap === 0)>
                        <i class="bi bi-calculator" aria-hidden="true"></i>
                        Hitung pratinjau
                    </button>
                    <a class="btn btn-outline-secondary" href="{{ route('admin.mobil.index') }}">Kelola data mobil</a>
                </div>
                <p class="form-text mb-0 mt-2">Pratinjau tidak menyimpan permintaan atau hasil. Data yang dilewati akan ditampilkan beserta alasannya.</p>
            </form>
        </div>

        <div class="col-xl-5">
            <div class="admin-card">
                <div class="admin-card-head">
                    <div>
                        <h2>Kriteria aktif</h2>
                        <p>Snapshot yang akan dipakai pada perhitungan baru.</p>
                    </div>
                    <span class="badge {{ $konfigurasiValid ? 'badge-verified' : 'badge-warning' }}">
                        {{ $konfigurasiValid ? 'Valid' : 'Perlu diperbaiki' }}
                    </span>
                </div>

                @forelse ($kriteria as $item)
                    <div class="d-flex justify-content-between align-items-baseline gap-2 py-2 border-bottom">
                        <div>
                            <span class="fw-semibold small">{{ $item->kode }} {{ $item->nama_kriteria }}</span>
                            <span class="d-block text-muted small">{{ $item->jenis_label }} &middot; {{ $item->satuan ?: 'tanpa satuan' }}</span>
                        </div>
                        <span class="fw-bold small num">{{ number_format((float) $item->bobot, 4, ',', '.') }}</span>
                    </div>
                @empty
                    <p class="text-muted mb-0">Belum ada kriteria aktif.</p>
                @endforelse

                @if (! $konfigurasiValid && $kriteria->isNotEmpty())
                    <div class="alert alert-warning mt-3 mb-0">
                        Total bobot {{ number_format($totalBobot, 4, ',', '.') }}. Perhitungan menolak dijalankan sampai total 1,0000.
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
