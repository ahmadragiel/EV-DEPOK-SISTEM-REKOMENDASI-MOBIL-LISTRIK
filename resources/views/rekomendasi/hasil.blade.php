@extends('layouts.public')

@section('title', 'Hasil rekomendasi '.$permintaan->kode_permintaan)
@section('meta_description', 'Peringkat mobil listrik hasil perhitungan SAW beserta nilai preferensi, kondisi pengisian, dan rincian normalisasi.')

@section('content')
    @php
        use App\Support\Format;
        $meta = $permintaan->meta ?? [];
        $filter = $meta['filters'] ?? [];
        $skipped = $meta['skipped'] ?? [];
        $catatan = $meta['catatan_komparabilitas'] ?? [];
        $kriteriaSnapshot = $permintaan->snapshot_kriteria ?? [];
    @endphp

    <div class="page-header">
        <div class="container-ev">
            <nav aria-label="Breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('rekomendasi.create') }}">Rekomendasi</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Hasil</li>
                </ol>
            </nav>
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <span class="eyebrow mb-0">Hasil perhitungan</span>
                <span class="badge badge-verified">Data terverifikasi</span>
            </div>
            <h1>{{ $permintaan->kode_permintaan }}</h1>
            <p>Dihitung {{ Format::tanggalWaktu($permintaan->tanggal_permintaan) }} dari {{ $permintaan->total_alternatif }} alternatif yang lolos filter dan syarat kelayakan.</p>
        </div>
    </div>

    <div class="container-ev py-4 pb-5">
        <div class="summary-strip">
            <div class="summary-item">
                <span class="summary-label">Batas anggaran</span>
                <span class="summary-value">{{ Format::rupiahJuta($filter['batas_anggaran'] ?? $permintaan->batas_anggaran) }}</span>
            </div>
            <div class="summary-item">
                <span class="summary-label">Jarak minimum</span>
                <span class="summary-value">{{ Format::angka($filter['jarak_minimum'] ?? $permintaan->jarak_minimum) }} km</span>
            </div>
            <div class="summary-item">
                <span class="summary-label">Preferensi baterai</span>
                <span class="summary-value">{{ $filter['preferensi_baterai'] ?? 'Semua tipe' }}</span>
            </div>
            <div class="summary-item">
                <span class="summary-label">Standar jarak</span>
                <span class="summary-value">{{ $filter['standar_jarak'] ?? 'Semua standar' }}</span>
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
                        <strong>Perhatikan perbandingan.</strong>
                        <ul class="mb-0 mt-1 ps-3">
                            @foreach ($catatan as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        @if ($hasil->isEmpty())
            <div class="empty-state">
                <div class="empty-icon"><i class="bi bi-slash-circle" aria-hidden="true"></i></div>
                <h2>Belum ada alternatif yang dapat dihitung</h2>
                <p>{{ $meta['empty_reason'] ?? 'Tidak ada kendaraan yang memenuhi filter dan syarat perhitungan.' }}</p>
                <div class="d-flex flex-wrap gap-2 justify-content-center">
                    <a class="btn btn-primary" href="{{ route('rekomendasi.create') }}">Ubah kebutuhan</a>
                    <a class="btn btn-outline-primary" href="{{ route('katalog.index') }}">Buka katalog</a>
                </div>
            </div>

            @if ($skipped !== [])
                <div class="admin-card mt-3">
                    <div class="admin-card-head">
                        <div>
                            <h2>Data yang dilewati</h2>
                            <p>Kendaraan berikut lolos filter, tetapi tidak dihitung karena kelengkapan atau verifikasinya belum memenuhi syarat.</p>
                        </div>
                        <span class="badge badge-warning">{{ count($skipped) }} kendaraan</span>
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
        @else
            @php
                $topSnapshot = $top->snapshot['mobil'] ?? [];
                $topNama = $top->mobil?->nama_lengkap ?? ($topSnapshot['nama_lengkap'] ?? 'Alternatif');
                $topKode = $topSnapshot['kode'] ?? $top->mobil?->kode_label ?? '-';
            @endphp

            <div class="top-result">
                <div class="top-result-main">
                    <span class="rank-number" aria-label="Peringkat {{ $top->peringkat }}">{{ $top->peringkat }}</span>
                    <div>
                        <span class="eyebrow on-dark mb-1">Pilihan teratas</span>
                        <h2>{{ $topNama }}</h2>
                        <p class="top-result-meta">Kode {{ $topKode }} &middot; {{ $top->mobil?->varian ?? ($topSnapshot['varian'] ?? '') }}</p>
                    </div>
                </div>
                <div class="top-result-score">
                    <span class="score-value">{{ Format::desimal($top->nilai_preferensi, 6) }}</span>
                    <span class="score-label">Nilai preferensi</span>
                </div>
            </div>

            <div class="admin-card">
                <div class="admin-card-head">
                    <div>
                        <h2>Peringkat lengkap</h2>
                        <p>Nilai ditampilkan enam desimal. Perhitungan internal tidak dibulatkan.</p>
                    </div>
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('rekomendasi.perhitungan', $permintaan) }}">Lihat perhitungan</a>
                </div>

                <div class="table-responsive-ev">
                    <table class="table table-ev mb-0">
                        <caption class="visually-hidden">Peringkat hasil perhitungan SAW</caption>
                        <thead>
                            <tr>
                                <th scope="col" class="rank-cell">Peringkat</th>
                                <th scope="col">Kendaraan</th>
                                <th scope="col">Harga</th>
                                <th scope="col">Jarak</th>
                                <th scope="col">Garansi kendaraan</th>
                                <th scope="col">Isi DC</th>
                                <th scope="col">Nilai preferensi</th>
                                <th scope="col"><span class="visually-hidden">Aksi</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($hasil as $item)
                                @php
                                    $snapshot = $item->snapshot ?? [];
                                    $mobilSnapshot = $snapshot['mobil'] ?? [];
                                    $nilai = $snapshot['nilai'] ?? [];
                                    $normalisasi = $snapshot['normalisasi'] ?? [];
                                    $kontribusi = $snapshot['kontribusi'] ?? [];
                                    $barisKriteria = $snapshot['criteria'] ?? $kriteriaSnapshot;
                                    $nama = $item->mobil?->nama_lengkap ?? ($mobilSnapshot['nama_lengkap'] ?? 'Alternatif');
                                    $kode = $mobilSnapshot['kode'] ?? $item->mobil?->kode_label ?? '-';
                                    $dc = null;
                                    if (($mobilSnapshot['waktu_pengisian'] ?? null) !== null) {
                                        $dc = Format::angka($mobilSnapshot['waktu_pengisian']).' menit';
                                        if (($mobilSnapshot['dc_soc_mulai'] ?? null) !== null && ($mobilSnapshot['dc_soc_akhir'] ?? null) !== null) {
                                            $dc .= ' · '.$mobilSnapshot['dc_soc_mulai'].'–'.$mobilSnapshot['dc_soc_akhir'].'%';
                                        }
                                        if (($mobilSnapshot['dc_daya_kw'] ?? null) !== null) {
                                            $dc .= ' · '.Format::angka($mobilSnapshot['dc_daya_kw']).' kW';
                                        }
                                    }
                                @endphp
                                <tr>
                                    <td class="rank-cell">
                                        <span class="rank-badge {{ $item->peringkat === 1 ? 'is-top' : '' }}">{{ $item->peringkat }}</span>
                                    </td>
                                    <td>
                                        <span class="fw-semibold d-block">{{ $nama }}</span>
                                        <span class="text-muted small">{{ $kode }}</span>
                                    </td>
                                    <td class="num">{{ Format::rupiahJuta($mobilSnapshot['harga'] ?? $item->mobil?->harga) }}</td>
                                    <td class="num">
                                        {{ Format::angka($mobilSnapshot['jarak_tempuh'] ?? $item->mobil?->jarak_tempuh) }} km
                                        <span class="badge badge-benefit ms-1">{{ $mobilSnapshot['standar_jarak'] ?? $item->mobil?->standar_jarak ?? '-' }}</span>
                                    </td>
                                    <td class="num">
                                        {{ isset($mobilSnapshot['garansi_kendaraan_tahun']) && $mobilSnapshot['garansi_kendaraan_tahun'] !== null ? Format::angka($mobilSnapshot['garansi_kendaraan_tahun']).' tahun' : '-' }}
                                    </td>
                                    <td class="num">{{ $dc ?? '-' }}</td>
                                    <td class="num fw-bold">{{ Format::desimal($item->nilai_preferensi, 6) }}</td>
                                    <td>
                                        @if ($item->mobil)
                                            <a class="btn btn-sm btn-outline-primary" href="{{ route('mobil.show', $item->mobil) }}">Detail</a>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="8" class="pt-0">
                                        <details class="result-detail">
                                            <summary>Rincian nilai {{ $kode }}</summary>
                                            <div class="result-detail-body">
                                                <table class="table table-sm table-ev mb-0">
                                                    <caption class="visually-hidden">Rincian normalisasi dan kontribusi {{ $kode }}</caption>
                                                    <thead>
                                                        <tr>
                                                            <th scope="col">Komponen</th>
                                                            @foreach ($barisKriteria as $kriteria)
                                                                <th scope="col">{{ $kriteria['kode'] }}</th>
                                                            @endforeach
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <th scope="row">Nilai awal</th>
                                                            @foreach ($barisKriteria as $kriteria)
                                                                <td>{{ Format::nilaiKriteria($kriteria['kode'], $nilai[$kriteria['kode']] ?? 0, $kriteria['satuan'] ?? '') }}</td>
                                                            @endforeach
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Normalisasi</th>
                                                            @foreach ($barisKriteria as $kriteria)
                                                                <td>{{ Format::desimal($normalisasi[$kriteria['kode']] ?? 0, 6) }}</td>
                                                            @endforeach
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Kontribusi (normalisasi x bobot)</th>
                                                            @foreach ($barisKriteria as $kriteria)
                                                                <td>{{ Format::desimal($kontribusi[$kriteria['kode']] ?? 0, 6) }}</td>
                                                            @endforeach
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </details>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($skipped !== [])
                <div class="alert alert-info mt-3" role="note">
                    <div class="d-flex align-items-start gap-2">
                        <i class="bi bi-info-circle mt-1" aria-hidden="true"></i>
                        <div>
                            <strong>{{ count($skipped) }} kendaraan dilewati.</strong>
                            Kendaraan tersebut lolos filter, tetapi belum memiliki data lengkap atau belum memenuhi syarat verifikasi. Buka halaman perhitungan untuk melihat alasannya.
                        </div>
                    </div>
                </div>
            @endif

            <div class="d-flex flex-wrap gap-2 mt-4">
                <a class="btn btn-primary" href="{{ route('rekomendasi.perhitungan', $permintaan) }}">
                    <i class="bi bi-table" aria-hidden="true"></i>
                    Buka perhitungan lengkap
                </a>
                <a class="btn btn-outline-primary" href="{{ route('rekomendasi.create', [
                    'batas_anggaran_juta' => isset($filter['batas_anggaran']) ? (float) $filter['batas_anggaran'] / 1_000_000 : $permintaan->batas_anggaran_juta,
                    'jarak_minimum' => $filter['jarak_minimum'] ?? $permintaan->jarak_minimum,
                    'standar_jarak' => $filter['standar_jarak'] ?? null,
                ]) }}">Ulangi dengan kebutuhan lain</a>
                <a class="btn btn-outline-secondary" href="{{ route('katalog.index') }}">Kembali ke katalog</a>
            </div>
        @endif
    </div>
@endsection
