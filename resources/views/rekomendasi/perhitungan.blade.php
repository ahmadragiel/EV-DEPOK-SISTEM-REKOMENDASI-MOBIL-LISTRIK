@extends('layouts.public')

@section('title', 'Perhitungan '.$permintaan->kode_permintaan)
@section('meta_description', 'Rincian matriks, normalisasi, kontribusi bobot, dan nilai preferensi hasil perhitungan SAW.')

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
        $max = $perhitungan['max'];
        $min = $perhitungan['min'];
        $weights = $perhitungan['weights'];
    @endphp

    <div class="page-header">
        <div class="container-ev">
            <nav aria-label="Breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('rekomendasi.create') }}">Rekomendasi</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('rekomendasi.hasil', $permintaan) }}">Hasil</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Perhitungan</li>
                </ol>
            </nav>
            <span class="eyebrow">Rincian perhitungan</span>
            <h1>Matriks SAW {{ $permintaan->kode_permintaan }}</h1>
            <p>Semua angka berasal dari snapshot saat permintaan dihitung. Perubahan data setelah tanggal ini tidak mengubah riwayat.</p>
        </div>
    </div>

    <div class="container-ev py-4 pb-5">
        <div class="summary-strip">
            <div class="summary-item">
                <span class="summary-label">Dataset</span>
                <span class="summary-value">Terverifikasi</span>
            </div>
            <div class="summary-item">
                <span class="summary-label">Total bobot</span>
                <span class="summary-value">{{ number_format($perhitungan['total_bobot'], 4, ',', '.') }}</span>
            </div>
            <div class="summary-item">
                <span class="summary-label">Alternatif</span>
                <span class="summary-value">{{ count($alternatif) }}</span>
            </div>
            <div class="summary-item">
                <span class="summary-label">Dihitung</span>
                <span class="summary-value">{{ Format::tanggalWaktu($permintaan->tanggal_permintaan) }}</span>
            </div>
            <div class="summary-item">
                <span class="summary-label">Wilayah</span>
                <span class="summary-value">{{ $filter['wilayah'] ?? $permintaan->wilayah }}</span>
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
                    <h2>Kriteria dan bobot snapshot</h2>
                    <p>Bobot dibekukan saat permintaan dibuat. Total {{ number_format($perhitungan['total_bobot'], 4, ',', '.') }}.</p>
                </div>
            </div>
            <div class="table-responsive-ev">
                <table class="table table-ev mb-0">
                    <caption class="visually-hidden">Kriteria dan bobot yang dipakai</caption>
                    <thead>
                        <tr>
                            <th scope="col">Kode</th>
                            <th scope="col">Kriteria</th>
                            <th scope="col">Jenis</th>
                            <th scope="col">Bobot</th>
                            <th scope="col">Nilai maksimum</th>
                            <th scope="col">Nilai minimum</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($kriteria as $item)
                            <tr>
                                <td class="fw-semibold">{{ $item['kode'] }}</td>
                                <td>
                                    {{ $item['nama'] ?? $item['nama_kriteria'] ?? $item['kode'] }}
                                    @if ($item['kode'] === 'C2')
                                        <span class="d-block text-muted small">Standar: {{ $filter['standar_jarak'] ?? 'campuran' }}</span>
                                    @endif
                                    @if ($item['kode'] === 'C5')
                                        <span class="d-block text-muted small">Kondisi SOC dan daya charger mengikuti data tiap kendaraan.</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $item['jenis'] === 'cost' ? 'badge-cost' : 'badge-benefit' }}">{{ ucfirst($item['jenis']) }}</span>
                                </td>
                                <td class="num">{{ number_format((float) $item['bobot'], 4, ',', '.') }}</td>
                                <td class="num">{{ Format::nilaiKriteria($item['kode'], $max[$item['kode']] ?? 0, $item['satuan'] ?? '') }}</td>
                                <td class="num">{{ Format::nilaiKriteria($item['kode'], $min[$item['kode']] ?? 0, $item['satuan'] ?? '') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        @if ($ranking === [])
            <div class="empty-state">
                <div class="empty-icon"><i class="bi bi-slash-circle" aria-hidden="true"></i></div>
                <h2>Tidak ada alternatif pada permintaan ini</h2>
                <p>{{ $meta['empty_reason'] ?? 'Permintaan tersimpan tanpa hasil karena tidak ada data yang memenuhi syarat.' }}</p>
                <a class="btn btn-primary" href="{{ route('rekomendasi.create') }}">Buat permintaan baru</a>
            </div>
        @else
            <div class="formula-grid mb-3">
                <div class="formula-card">
                    <h3>Kriteria benefit</h3>
                    <div class="formula">r<sub>ij</sub> = x<sub>ij</sub> / max(x<sub>j</sub>)</div>
                    <p>Berlaku untuk C2 jarak tempuh, C3 garansi kendaraan, dan C4 layanan purna jual.</p>
                </div>
                <div class="formula-card">
                    <h3>Kriteria cost</h3>
                    <div class="formula">r<sub>ij</sub> = min(x<sub>j</sub>) / x<sub>ij</sub></div>
                    <p>Berlaku untuk C1 harga pembelian dan C5 waktu pengisian DC.</p>
                </div>
                <div class="formula-card">
                    <h3>Nilai preferensi</h3>
                    <div class="formula">V<sub>i</sub> = &Sigma; (w<sub>j</sub> &times; r<sub>ij</sub>)</div>
                    <p>Bobot dikalikan nilai normalisasi, lalu dijumlahkan. Tidak ada pembulatan di tengah perhitungan.</p>
                </div>
            </div>

            <div class="admin-card mb-3">
                <div class="admin-card-head">
                    <div>
                        <h2>1. Matriks nilai awal</h2>
                        <p>Nilai x<sub>ij</sub> untuk setiap alternatif dan kriteria.</p>
                    </div>
                </div>
                <div class="table-responsive-ev">
                    <table class="table table-ev saw-table mb-0">
                        <caption class="visually-hidden">Matriks nilai awal</caption>
                        <thead>
                            <tr>
                                <th scope="col">Alternatif</th>
                                @foreach ($kriteria as $item)
                                    <th scope="col">{{ $item['kode'] }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($alternatif as $row)
                                <tr>
                                    <th scope="row">{{ $row['label'] }}</th>
                                    @foreach ($kriteria as $item)
                                        <td>{{ Format::nilaiKriteria($item['kode'], $row['values'][$item['kode']] ?? 0, $item['satuan'] ?? '') }}</td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="admin-card mb-3">
                <div class="admin-card-head">
                    <div>
                        <h2>2. Matriks normalisasi</h2>
                        <p>Nilai r<sub>ij</sub> hasil pembagian sesuai jenis kriteria. Ditampilkan enam desimal.</p>
                    </div>
                </div>
                <div class="table-responsive-ev">
                    <table class="table table-ev saw-table mb-0">
                        <caption class="visually-hidden">Matriks normalisasi</caption>
                        <thead>
                            <tr>
                                <th scope="col">Alternatif</th>
                                @foreach ($kriteria as $item)
                                    <th scope="col">{{ $item['kode'] }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($alternatif as $row)
                                <tr>
                                    <th scope="row">{{ $row['label'] }}</th>
                                    @foreach ($kriteria as $item)
                                        <td>{{ Format::desimal($row['normalized'][$item['kode']] ?? 0, 6) }}</td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="admin-card mb-3">
                <div class="admin-card-head">
                    <div>
                        <h2>3. Kontribusi bobot</h2>
                        <p>Nilai w<sub>j</sub> &times; r<sub>ij</sub> untuk setiap sel.</p>
                    </div>
                </div>
                <div class="table-responsive-ev">
                    <table class="table table-ev saw-table mb-0">
                        <caption class="visually-hidden">Matriks kontribusi bobot</caption>
                        <thead>
                            <tr>
                                <th scope="col">Alternatif</th>
                                @foreach ($kriteria as $item)
                                    <th scope="col">{{ $item['kode'] }} ({{ number_format((float) $item['bobot'], 2, ',', '.') }})</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($alternatif as $row)
                                <tr>
                                    <th scope="row">{{ $row['label'] }}</th>
                                    @foreach ($kriteria as $item)
                                        <td>{{ Format::desimal($row['weighted'][$item['kode']] ?? 0, 6) }}</td>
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
                        <h2>4. Nilai preferensi dan peringkat</h2>
                        <p>Alternatif dengan nilai sama mendapat peringkat yang sama. Peringkat berikutnya melompat sesuai jumlah alternatif di atasnya.</p>
                    </div>
                </div>
                <div class="table-responsive-ev">
                    <table class="table table-ev mb-0">
                        <caption class="visually-hidden">Nilai preferensi dan peringkat</caption>
                        <thead>
                            <tr>
                                <th scope="col" class="rank-cell">Peringkat</th>
                                <th scope="col">Alternatif</th>
                                <th scope="col">Nilai preferensi</th>
                                <th scope="col">Rincian</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($ranking as $row)
                                @php $detail = $alternatif[(string) $row['id']] ?? null; @endphp
                                <tr>
                                    <td class="rank-cell">
                                        <span class="rank-badge {{ $row['peringkat'] === 1 ? 'is-top' : '' }}">{{ $row['peringkat'] }}</span>
                                    </td>
                                    <td class="fw-semibold">{{ $row['label'] }}</td>
                                    <td class="num fw-bold">{{ Format::desimal($row['nilai_preferensi'], 6) }}</td>
                                    <td class="num text-muted">
                                        @if ($detail)
                                            {{ implode(' + ', array_map(fn ($kode) => Format::desimal($detail['weighted'][$kode] ?? 0, 6), array_keys($weights))) }}
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        @if ($skipped !== [])
            <div class="admin-card mt-3">
                <div class="admin-card-head">
                    <div>
                        <h2>Data yang dilewati saat perhitungan</h2>
                        <p>Kendaraan ini lolos filter, tetapi tidak masuk matriks karena data belum lengkap atau belum memenuhi syarat verifikasi.</p>
                    </div>
                    <span class="badge badge-warning">{{ count($skipped) }}</span>
                </div>
                <div class="table-responsive-ev">
                    <table class="table table-ev mb-0">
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

        <div class="d-flex flex-wrap gap-2 mt-4">
            <a class="btn btn-primary" href="{{ route('rekomendasi.hasil', $permintaan) }}">
                <i class="bi bi-arrow-left" aria-hidden="true"></i>
                Kembali ke hasil
            </a>
            <a class="btn btn-outline-primary" href="{{ route('rekomendasi.create') }}">Buat permintaan baru</a>
        </div>
    </div>
@endsection
