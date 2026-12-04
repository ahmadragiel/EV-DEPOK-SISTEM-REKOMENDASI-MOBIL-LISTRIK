@extends('layouts.admin')

@section('title', 'Riwayat rekomendasi')
@section('page-title', 'Riwayat rekomendasi')

@section('content')
    @php use App\Support\Format; @endphp

    <div class="admin-page-head">
        <div>
            <h1>Riwayat rekomendasi</h1>
            <p>Permintaan publik tersimpan dengan snapshot kriteria dan hasil. Riwayat tidak berubah saat data induk diperbarui.</p>
        </div>
        <div class="page-actions">
            <a class="btn btn-outline-primary" href="{{ route('admin.perhitungan.index') }}">
                <i class="bi bi-calculator" aria-hidden="true"></i>
                Pratinjau SAW
            </a>
        </div>
    </div>

    <div class="stat-strip">
        <div class="stat-cell">
            <span class="stat-value">{{ $totalPermintaan }}</span>
            <span class="stat-label">Total permintaan</span>
        </div>
        <div class="stat-cell">
            <span class="stat-value">{{ $totalHariIni }}</span>
            <span class="stat-label">Permintaan hari ini</span>
        </div>
        <div class="stat-cell">
            <span class="stat-value">{{ $totalKosong }}</span>
            <span class="stat-label">Tanpa alternatif</span>
        </div>
        <div class="stat-cell">
            <span class="stat-value">{{ $permintaan->total() }}</span>
            <span class="stat-label">Cocok dengan filter</span>
        </div>
    </div>

    <form class="filter-panel" method="GET" action="{{ route('admin.riwayat.index') }}" role="search" aria-label="Cari riwayat">
        <div class="filter-grid">
            <div class="filter-search">
                <label class="form-label" for="q">Cari kode permintaan</label>
                <input class="form-control" type="search" id="q" name="q" value="{{ request('q') }}" maxlength="50" placeholder="REQ-...">
            </div>
            <div class="d-flex align-items-end gap-2">
                <button class="btn btn-primary" type="submit"><i class="bi bi-search" aria-hidden="true"></i>Cari</button>
                <a class="btn btn-outline-secondary" href="{{ route('admin.riwayat.index') }}">Reset</a>
            </div>
        </div>
    </form>

    @if ($permintaan->isNotEmpty())
        <div class="admin-card p-0">
            <div class="table-responsive-ev">
                <table class="table admin-table align-middle mb-0">
                    <caption class="visually-hidden">Daftar permintaan rekomendasi</caption>
                    <thead>
                        <tr>
                            <th scope="col">Kode</th>
                            <th scope="col">Waktu</th>
                            <th scope="col">Filter</th>
                            <th scope="col">Alternatif</th>
                            <th scope="col">Teratas</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($permintaan as $item)
                            @php
                                $meta = $item->meta ?? [];
                                $filter = $meta['filters'] ?? [];
                                $top = $item->hasilRekomendasis->first();
                                $topSnapshot = $top?->snapshot['mobil'] ?? [];
                            @endphp
                            <tr>
                                <td><a class="fw-semibold" href="{{ route('admin.riwayat.show', $item) }}">{{ $item->kode_permintaan }}</a></td>
                                <td class="text-muted small">{{ Format::tanggalWaktu($item->tanggal_permintaan) }}</td>
                                <td class="small">
                                    <span class="d-block">Anggaran {{ Format::rupiahJuta($filter['batas_anggaran'] ?? $item->batas_anggaran) }}</span>
                                    <span class="d-block text-muted">Jarak min {{ Format::angka($filter['jarak_minimum'] ?? $item->jarak_minimum) }} km &middot; {{ $filter['wilayah'] ?? $item->wilayah }}</span>
                                    <span class="d-block text-muted">Standar {{ $filter['standar_jarak'] ?? 'campuran' }}</span>
                                </td>
                                <td class="num">{{ $item->total_alternatif }}</td>
                                <td>
                                    @if ($top)
                                        <span class="d-block fw-semibold">{{ $topSnapshot['kode'] ?? $top->mobil?->kode_label ?? '-' }}</span>
                                        <span class="text-muted small">Peringkat {{ $top->peringkat }} &middot; {{ Format::desimal($top->nilai_preferensi, 6) }}</span>
                                    @else
                                        <span class="text-muted">Tidak ada hasil</span>
                                    @endif
                                </td>
                                <td><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.riwayat.show', $item) }}">Buka</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">{{ $permintaan->links() }}</div>
    @else
        <div class="empty-state">
            <div class="empty-icon"><i class="bi bi-clock-history" aria-hidden="true"></i></div>
            <h2>Belum ada riwayat</h2>
            <p>Riwayat muncul setelah pengguna menjalankan rekomendasi dari situs publik. Pratinjau administrator tidak disimpan.</p>
            <a class="btn btn-primary" href="{{ route('admin.perhitungan.index') }}">Buka perhitungan SAW</a>
        </div>
    @endif
@endsection
