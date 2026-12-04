@extends('layouts.admin')

@section('title', 'Riwayat '.$permintaan->kode_permintaan)
@section('page-title', 'Riwayat / Detail')

@section('content')
    @php
        use App\Support\Format;
        $meta = $permintaan->meta ?? [];
        $filter = $meta['filters'] ?? [];
        $skipped = $meta['skipped'] ?? [];
        $catatan = $meta['catatan_komparabilitas'] ?? [];
        $kriteria = $perhitungan['criteria'];
        $alternatif = $perhitungan['alternatives'];
        $ranking = $perhitungan['ranking'];
    @endphp

    <div class="admin-page-head">
        <div>
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <span class="badge badge-verified">Snapshot terverifikasi</span>
                <span class="badge badge-draft">Tidak berubah</span>
            </div>
            <h1>{{ $permintaan->kode_permintaan }}</h1>
            <p>Dihitung {{ Format::tanggalWaktu($permintaan->tanggal_permintaan) }}. Snapshot tidak berubah saat data diperbarui.</p>
        </div>
        <div class="page-actions">
            <a class="btn btn-outline-primary" href="{{ route('rekomendasi.hasil', $permintaan) }}" target="_blank" rel="noopener">Lihat halaman publik</a>
            <a class="btn btn-outline-secondary" href="{{ route('admin.riwayat.index') }}">Kembali</a>
        </div>
    </div>

    <div class="stat-strip">
        <div class="stat-cell">
            <span class="stat-value">{{ Format::rupiahJuta($filter['batas_anggaran'] ?? $permintaan->batas_anggaran) }}</span>
            <span class="stat-label">Batas anggaran</span>
        </div>
        <div class="stat-cell">
            <span class="stat-value">{{ Format::angka($filter['jarak_minimum'] ?? $permintaan->jarak_minimum) }} km</span>
            <span class="stat-label">Jarak minimum</span>
        </div>
        <div class="stat-cell">
            <span class="stat-value">{{ $filter['standar_jarak'] ?? 'Campuran' }}</span>
            <span class="stat-label">Standar jarak</span>
        </div>
        <div class="stat-cell">
            <span class="stat-value">{{ $filter['wilayah'] ?? $permintaan->wilayah }}</span>
            <span class="stat-label">Wilayah</span>
        </div>
    </div>

    @if ($catatan !== [])
        <div class="alert alert-warning" role="note">
            <div class="d-flex align-items-start gap-2">
                <i class="bi bi-exclamation-triangle-fill mt-1" aria-hidden="true"></i>
                <div>
                    <strong>Catatan komparabilitas tersimpan.</strong>
                    <ul class="mb-0 mt-1 ps-3">
                        @foreach ($catatan as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    @if ($ranking === [])
        <div class="empty-state">
            <div class="empty-icon"><i class="bi bi-slash-circle" aria-hidden="true"></i></div>
            <h2>Tidak ada alternatif yang dihitung</h2>
            <p>{{ $meta['empty_reason'] ?? 'Permintaan tersimpan tanpa hasil.' }}</p>
        </div>
    @else
        <div class="admin-card mb-3">
            <div class="admin-card-head">
                <div>
                    <h2>Peringkat tersimpan</h2>
                    <p>Nilai dari snapshot hasil, bukan perhitungan ulang data saat ini.</p>
                </div>
                <span class="badge badge-verified">{{ count($ranking) }} alternatif</span>
            </div>
            <div class="table-responsive-ev">
                <table class="table admin-table mb-0">
                    <caption class="visually-hidden">Peringkat tersimpan</caption>
                    <thead>
                        <tr>
                            <th scope="col" class="rank-cell">Peringkat</th>
                            <th scope="col">Alternatif</th>
                            <th scope="col">Harga</th>
                            <th scope="col">Jarak</th>
                            <th scope="col">Isi DC</th>
                            <th scope="col">Nilai preferensi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($ranking as $row)
                            @php
                                $detail = $alternatif[(string) $row['id']] ?? null;
                                $mobilSnapshot = $detail['meta'] ?? [];
                                $dc = $mobilSnapshot['pengisian_dc_label'] ?? null;
                            @endphp
                            <tr>
                                <td class="rank-cell"><span class="rank-badge {{ $row['peringkat'] === 1 ? 'is-top' : '' }}">{{ $row['peringkat'] }}</span></td>
                                <td>
                                    <span class="fw-semibold d-block">{{ $mobilSnapshot['nama_lengkap'] ?? $row['label'] }}</span>
                                    <span class="text-muted small">{{ $row['label'] }}</span>
                                </td>
                                <td class="num">{{ Format::rupiahJuta($mobilSnapshot['harga'] ?? 0) }}</td>
                                <td class="num">
                                    {{ Format::angka($mobilSnapshot['jarak_tempuh'] ?? 0) }} km
                                    <span class="badge badge-benefit ms-1">{{ $mobilSnapshot['standar_jarak'] ?? '-' }}</span>
                                </td>
                                <td class="num">{{ $dc ?? '-' }}</td>
                                <td class="num fw-bold">{{ Format::desimal($row['nilai_preferensi'], 6) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="admin-card mb-3">
            <div class="admin-card-head">
                <div>
                    <h2>Kriteria snapshot</h2>
                    <p>Total bobot {{ number_format($perhitungan['total_bobot'], 4, ',', '.') }}.</p>
                </div>
            </div>
            <div class="table-responsive-ev">
                <table class="table admin-table mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Kode</th>
                            <th scope="col">Kriteria</th>
                            <th scope="col">Jenis</th>
                            <th scope="col">Bobot</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($kriteria as $item)
                            <tr>
                                <td class="fw-semibold">{{ $item['kode'] }}</td>
                                <td>{{ $item['nama'] ?? $item['nama_kriteria'] ?? $item['kode'] }}</td>
                                <td><span class="badge {{ $item['jenis'] === 'cost' ? 'badge-cost' : 'badge-benefit' }}">{{ ucfirst($item['jenis']) }}</span></td>
                                <td class="num">{{ number_format((float) $item['bobot'], 4, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="admin-card mb-3">
            <div class="admin-card-head">
                <div>
                    <h2>Normalisasi dan kontribusi</h2>
                    <p>Nilai r<sub>ij</sub> dan w<sub>j</sub> r<sub>ij</sub> dari snapshot.</p>
                </div>
            </div>
            <div class="table-responsive-ev">
                <table class="table admin-table saw-table mb-0">
                    <caption class="visually-hidden">Normalisasi dan kontribusi tersimpan</caption>
                    <thead>
                        <tr>
                            <th scope="col">Alternatif</th>
                            @foreach ($kriteria as $item)
                                <th scope="col">{{ $item['kode'] }} r</th>
                                <th scope="col">{{ $item['kode'] }} w x r</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($alternatif as $row)
                            <tr>
                                <th scope="row">{{ $row['label'] }}</th>
                                @foreach ($kriteria as $item)
                                    <td>{{ Format::desimal($row['normalized'][$item['kode']] ?? 0, 6) }}</td>
                                    <td>{{ Format::desimal($row['weighted'][$item['kode']] ?? 0, 6) }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @if ($skipped !== [])
        <div class="admin-card">
            <div class="admin-card-head">
                <div>
                    <h2>Data yang dilewati</h2>
                    <p>Tersimpan pada metadata permintaan.</p>
                </div>
                <span class="badge badge-warning">{{ count($skipped) }}</span>
            </div>
            <div class="table-responsive-ev">
                <table class="table admin-table mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Kode</th>
                            <th scope="col">Kendaraan</th>
                            <th scope="col">Alasan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($skipped as $item)
                            <tr>
                                <td class="fw-semibold">{{ $item['kode'] ?? '-' }}</td>
                                <td>{{ $item['nama'] ?? '-' }}</td>
                                <td class="text-muted">{{ $item['alasan'] ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
