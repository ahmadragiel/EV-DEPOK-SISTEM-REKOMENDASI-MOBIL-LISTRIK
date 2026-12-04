@extends('layouts.public')

@section('title', 'Katalog mobil listrik')
@section('meta_description', 'Cari dan saring katalog mobil listrik terverifikasi berdasarkan harga, jarak tempuh, tipe baterai, standar uji, dan urutan.')

@section('content')
    <div class="page-header">
        <div class="container-ev">
            <nav aria-label="Breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Katalog</li>
                </ol>
            </nav>
            <span class="eyebrow">Katalog kendaraan</span>
            <h1>Bandingkan sebelum memilih.</h1>
            <p>Cari berdasarkan nama atau kode alternatif, saring berdasarkan anggaran, jarak tempuh, dan standar uji, lalu buka detail untuk melihat nilai tiap kriteria beserta sumbernya.</p>
        </div>
    </div>

    <div class="container-ev pb-5">
        <form class="filter-panel" method="GET" action="{{ route('katalog.index') }}" role="search" aria-label="Filter katalog">
            <div class="filter-grid">
                <div class="filter-search">
                    <label class="form-label" for="q">Cari kendaraan</label>
                    <input class="form-control" type="search" id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Merek, model, varian, atau kode" maxlength="100">
                </div>
                <div>
                    <label class="form-label" for="harga_max">Harga maksimum</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input class="form-control" type="number" id="harga_max" name="harga_max" value="{{ $filters['harga_max'] ?? '' }}" min="0" max="100000" step="1" placeholder="500">
                        <span class="input-group-text">juta</span>
                    </div>
                </div>
                <div>
                    <label class="form-label" for="jarak_min">Jarak minimum</label>
                    <div class="input-group">
                        <input class="form-control" type="number" id="jarak_min" name="jarak_min" value="{{ $filters['jarak_min'] ?? '' }}" min="0" max="2000" step="1" placeholder="350">
                        <span class="input-group-text">km</span>
                    </div>
                </div>
                @if ($tipeBaterai->isNotEmpty())
                    <div>
                        <label class="form-label" for="tipe_baterai">Tipe baterai</label>
                        <select class="form-select" id="tipe_baterai" name="tipe_baterai">
                            <option value="">Semua tipe</option>
                            @foreach ($tipeBaterai as $tipe)
                                <option value="{{ $tipe }}" @selected(($filters['tipe_baterai'] ?? '') === $tipe)>{{ $tipe }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
                @if ($standarJarak->isNotEmpty())
                    <div>
                        <label class="form-label" for="standar_jarak">Standar jarak</label>
                        <select class="form-select" id="standar_jarak" name="standar_jarak">
                            <option value="">Semua standar</option>
                            @foreach ($standarJarak as $standar)
                                <option value="{{ $standar }}" @selected(($filters['standar_jarak'] ?? '') === $standar)>{{ $standar }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
                <div>
                    <label class="form-label" for="sort">Urutkan</label>
                    <select class="form-select" id="sort" name="sort">
                        <option value="terbaru" @selected(($filters['sort'] ?? 'terbaru') === 'terbaru')>Terbaru</option>
                        <option value="harga_asc" @selected(($filters['sort'] ?? '') === 'harga_asc')>Harga terendah</option>
                        <option value="harga_desc" @selected(($filters['sort'] ?? '') === 'harga_desc')>Harga tertinggi</option>
                        <option value="jarak_desc" @selected(($filters['sort'] ?? '') === 'jarak_desc')>Jarak terjauh</option>
                        <option value="jarak_asc" @selected(($filters['sort'] ?? '') === 'jarak_asc')>Jarak terpendek</option>
                    </select>
                </div>
            </div>

            <div class="filter-actions">
                <button class="btn btn-primary" type="submit">
                    <i class="bi bi-funnel" aria-hidden="true"></i>
                    Terapkan
                </button>
                @if ($adaFilter)
                    <a class="btn btn-outline-secondary" href="{{ route('katalog.index') }}">Reset</a>
                    <span class="filter-summary ms-auto">Filter aktif diterapkan pada daftar.</span>
                @endif
            </div>
        </form>

        @if ($adaFilter)
            <div class="active-filters" aria-label="Filter aktif">
                @if (! empty($filters['q']))
                    <span class="filter-chip">Kata kunci: {{ $filters['q'] }}</span>
                @endif
                @if (! empty($filters['harga_max']))
                    <span class="filter-chip">Maksimal Rp{{ number_format((float) $filters['harga_max'], 0, ',', '.') }} juta</span>
                @endif
                @if (! empty($filters['jarak_min']))
                    <span class="filter-chip">Minimal {{ number_format((int) $filters['jarak_min'], 0, ',', '.') }} km</span>
                @endif
                @if (! empty($filters['tipe_baterai']))
                    <span class="filter-chip">Baterai {{ $filters['tipe_baterai'] }}</span>
                @endif
                @if (! empty($filters['standar_jarak']))
                    <span class="filter-chip">Standar {{ $filters['standar_jarak'] }}</span>
                @endif
            </div>
        @endif

        <div class="catalog-toolbar">
            <p class="text-muted mb-0 small">
                Menampilkan <strong>{{ $mobils->count() }}</strong> dari <strong>{{ $mobils->total() }}</strong> kendaraan terverifikasi.
            </p>
            <p class="text-muted mb-0 small">Harga dan spesifikasi mengikuti sumber resmi yang tercatat.</p>
        </div>

        <div class="alert alert-info d-flex align-items-start gap-2" role="note">
            <i class="bi bi-info-circle mt-1" aria-hidden="true"></i>
            <div>
                <strong>Jarak tempuh tidak selalu sebanding.</strong>
                Sebagian produsen memakai WLTP, sebagian CLTC. Angka ditampilkan sesuai standar aslinya dan tidak dikonversi. Gunakan filter standar jarak untuk membandingkan klaim yang setara.
            </div>
        </div>

        @if ($mobils->isNotEmpty())
            <div class="vehicle-grid">
                @foreach ($mobils as $mobil)
                    @include('partials.mobil-card', ['mobil' => $mobil])
                @endforeach
            </div>

            <div class="mt-4">
                {{ $mobils->links() }}
            </div>
        @else
            <div class="empty-state">
                <div class="empty-icon"><i class="bi bi-search" aria-hidden="true"></i></div>
                <h2>Tidak ada kendaraan yang cocok</h2>
                <p>
                    @if ($adaFilter)
                        Coba longgarkan harga maksimum, turunkan jarak minimum, atau pilih standar uji yang berbeda.
                    @else
                        Katalog publik masih kosong. Administrator perlu menambahkan data kendaraan terverifikasi beserta sumbernya.
                    @endif
                </p>
                @if ($adaFilter)
                    <a class="btn btn-primary" href="{{ route('katalog.index') }}">Hapus semua filter</a>
                @else
                    <a class="btn btn-outline-primary" href="{{ route('admin.login') }}">Masuk sebagai administrator</a>
                @endif
            </div>
        @endif
    </div>
@endsection
