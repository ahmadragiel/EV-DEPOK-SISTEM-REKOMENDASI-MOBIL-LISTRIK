@extends('layouts.admin')

@section('title', 'Pratinjau hasil SAW')
@section('page-title', 'Perhitungan SAW / Pratinjau')

@section('content')
    @php
        use App\Support\Format;
        $kriteria = $preview['criteria'];
        $hasil = $preview['result'];
        $skipped = $preview['skipped'];
        $alternatif = $hasil['alternatives'];
        $ranking = $hasil['ranking'];
        $catatan = $preview['catatan_komparabilitas'] ?? [];
    @endphp

    <div class="admin-page-head">
        <div>
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <span class="badge badge-verified">Dataset terverifikasi</span>
                <span class="badge badge-draft">Tidak disimpan</span>
            </div>
            <h1>Pratinjau peringkat</h1>
            <p>{{ $preview['filtered_count'] }} mobil aktif diperiksa, {{ count($alternatif) }} dihitung, {{ count($skipped) }} dilewati. Tidak ada data yang disimpan.</p>
        </div>
        <div class="page-actions">
            <a class="btn btn-outline-secondary" href="{{ route('admin.perhitungan.index') }}">Kembali</a>
            <a class="btn btn-primary" href="{{ route('admin.mobil.index') }}">Kelola data mobil</a>
        </div>
    </div>

    <div class="stat-strip">
        <div class="stat-cell">
            <span class="stat-value">{{ count($alternatif) }}</span>
            <span class="stat-label">Alternatif dihitung</span>
        </div>
        <div class="stat-cell">
            <span class="stat-value">{{ count($skipped) }}</span>
            <span class="stat-label">Dilewati</span>
        </div>
        <div class="stat-cell">
            <span class="stat-value">{{ number_format($hasil['total_bobot'], 4, ',', '.') }}</span>
            <span class="stat-label">Total bobot</span>
        </div>
        <div class="stat-cell">
            <span class="stat-value">{{ $kriteria->count() }}</span>
            <span class="stat-label">Kriteria</span>
        </div>
    </div>

    @if ($catatan !== [])
        <div class="alert alert-warning" role="note">
            <div class="d-flex align-items-start gap-2">
                <i class="bi bi-exclamation-triangle-fill mt-1" aria-hidden="true"></i>
                <div>
                    <strong>Catatan komparabilitas.</strong>
                    <ul class="mb-0 mt-1 ps-3">
                        @foreach ($catatan as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <div class="admin-card mb-3">
        <div class="admin-card-head">
            <div>
                <h2>Peringkat</h2>
                <p>Nilai preferensi tanpa pembulatan internal.</p>
            </div>
        </div>
        <div class="table-responsive-ev">
            <table class="table admin-table mb-0">
                <caption class="visually-hidden">Pratinjau peringkat SAW</caption>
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
                            $meta = $detail['meta'] ?? [];
                            $dc = $meta['pengisian_dc_label'] ?? null;
                        @endphp
                        <tr>
                            <td class="rank-cell"><span class="rank-badge {{ $row['peringkat'] === 1 ? 'is-top' : '' }}">{{ $row['peringkat'] }}</span></td>
                            <td>
                                <span class="fw-semibold d-block">{{ $meta['nama_lengkap'] ?? $row['label'] }}</span>
                                <span class="text-muted small">{{ $row['label'] }}</span>
                            </td>
                            <td class="num">{{ Format::rupiahJuta($meta['harga'] ?? 0) }}</td>
                            <td class="num">
                                {{ Format::angka($meta['jarak_tempuh'] ?? 0) }} km
                                <span class="badge badge-benefit ms-1">{{ $meta['standar_jarak'] ?? '-' }}</span>
                            </td>
                            <td class="num">{{ $dc ?? '-' }}</td>
                            <td class="num fw-bold">{{ Format::desimal($row['nilai_preferensi'], 6) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @if ($skipped !== [])
        <div class="admin-card mb-3">
            <div class="admin-card-head">
                <div>
                    <h2>Data yang dilewati</h2>
                    <p>Mobil ini aktif, tetapi belum memenuhi seluruh syarat perhitungan.</p>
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
                                <td class="fw-semibold">{{ $item['kode'] }}</td>
                                <td>{{ $item['nama'] }}</td>
                                <td class="text-muted">{{ $item['alasan'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <div class="admin-card mb-3">
        <div class="admin-card-head">
            <div>
                <h2>Matriks normalisasi</h2>
                <p>Nilai r<sub>ij</sub> untuk setiap alternatif dan kriteria.</p>
            </div>
        </div>
        <div class="table-responsive-ev">
            <table class="table admin-table saw-table mb-0">
                <caption class="visually-hidden">Matriks normalisasi pratinjau</caption>
                <thead>
                    <tr>
                        <th scope="col">Alternatif</th>
                        @foreach ($kriteria as $item)
                            <th scope="col">{{ $item->kode }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($alternatif as $row)
                        <tr>
                            <th scope="row">{{ $row['label'] }}</th>
                            @foreach ($kriteria as $item)
                                <td>{{ Format::desimal($row['normalized'][$item->kode] ?? 0, 6) }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="admin-card">
        <div class="admin-card-head">
            <div>
                <h2>Kontribusi dan nilai preferensi</h2>
                <p>Bobot dikali normalisasi, lalu dijumlahkan per alternatif.</p>
            </div>
        </div>
        <div class="table-responsive-ev">
            <table class="table admin-table saw-table mb-0">
                <caption class="visually-hidden">Kontribusi dan nilai preferensi pratinjau</caption>
                <thead>
                    <tr>
                        <th scope="col">Alternatif</th>
                        @foreach ($kriteria as $item)
                            <th scope="col">{{ $item->kode }}</th>
                        @endforeach
                        <th scope="col">Preferensi</th>
                        <th scope="col">Peringkat</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($alternatif as $row)
                        <tr>
                            <th scope="row">{{ $row['label'] }}</th>
                            @foreach ($kriteria as $item)
                                <td>{{ Format::desimal($row['weighted'][$item->kode] ?? 0, 6) }}</td>
                            @endforeach
                            <td class="fw-bold">{{ Format::desimal($row['preference'], 6) }}</td>
                            <td><span class="rank-badge {{ $row['peringkat'] === 1 ? 'is-top' : '' }}">{{ $row['peringkat'] }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
