@extends('layouts.public')

@section('title', 'Metode SAW')
@section('meta_description', 'Penjelasan Simple Additive Weighting, formula cost dan benefit, aturan bobot, penanganan nilai seri, dan contoh perhitungan dari katalog terverifikasi.')

@section('content')
    @php
        use App\Support\Format;
        $contohKriteria = $contoh['criteria'] ?? [];
        $contohAlternatif = $contoh['alternatives'] ?? [];
        $contohRanking = $contoh['ranking'] ?? [];
        $contohBobot = $contoh['weights'] ?? [];
    @endphp

    <div class="page-header">
        <div class="container-ev">
            <nav aria-label="Breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Metode SAW</li>
                </ol>
            </nav>
            <span class="eyebrow">Dokumentasi metode</span>
            <h1>Simple Additive Weighting, dijelaskan terbuka.</h1>
            <p>SAW menjumlahkan nilai ternormalisasi yang sudah dikalikan bobot. Tidak ada bobot rahasia, tidak ada pembulatan di tengah perhitungan, dan setiap hasil disimpan sebagai snapshot.</p>
        </div>
    </div>

    <div class="container-ev py-4 pb-5">
        <div class="detail-grid">
            <div>
                <section class="detail-section" aria-labelledby="judul-kriteria">
                    <h2 id="judul-kriteria">Kriteria dan bobot aktif</h2>
                    <p class="text-muted">Total bobot harus 1,0000. Bila totalnya berbeda, perhitungan ditolak.</p>
                    <div class="table-responsive-ev">
                        <table class="table table-ev mb-0">
                            <caption class="visually-hidden">Kriteria dan bobot aktif</caption>
                            <thead>
                                <tr>
                                    <th scope="col">Kode</th>
                                    <th scope="col">Kriteria</th>
                                    <th scope="col">Jenis</th>
                                    <th scope="col">Bobot</th>
                                    <th scope="col">Satuan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($kriteriaAktif as $item)
                                    <tr>
                                        <td class="fw-semibold">{{ $item->kode }}</td>
                                        <td>
                                            {{ $item->nama_kriteria }}
                                            <span class="d-block text-muted small">{{ $item->deskripsi }}</span>
                                        </td>
                                        <td>
                                            <span class="badge {{ $item->jenis === 'cost' ? 'badge-cost' : 'badge-benefit' }}">{{ $item->jenis_label }}</span>
                                        </td>
                                        <td class="num">{{ number_format((float) $item->bobot, 4, ',', '.') }}</td>
                                        <td>{{ $item->satuan ?: '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-muted">Belum ada kriteria aktif.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th scope="row" colspan="3">Total bobot</th>
                                    <td class="num fw-bold">{{ number_format($totalBobot, 4, ',', '.') }}</td>
                                    <td>
                                        <span class="badge {{ $konfigurasiSiap ? 'badge-verified' : 'badge-warning' }}">
                                            {{ $konfigurasiSiap ? 'Valid' : 'Perlu diperbaiki' }}
                                        </span>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </section>

                <section class="detail-section" aria-labelledby="judul-formula">
                    <h2 id="judul-formula">Formula normalisasi</h2>
                    <div class="formula-grid">
                        <div class="formula-card">
                            <h3>Benefit</h3>
                            <div class="formula">r<sub>ij</sub> = x<sub>ij</sub> / max(x<sub>j</sub>)</div>
                            <p>C2 jarak tempuh, C3 garansi kendaraan, dan C4 layanan purna jual. Semakin besar, semakin baik.</p>
                        </div>
                        <div class="formula-card">
                            <h3>Cost</h3>
                            <div class="formula">r<sub>ij</sub> = min(x<sub>j</sub>) / x<sub>ij</sub></div>
                            <p>C1 harga pembelian dan C5 waktu pengisian DC. Semakin kecil, semakin baik.</p>
                        </div>
                        <div class="formula-card">
                            <h3>Nilai preferensi</h3>
                            <div class="formula">V<sub>i</sub> = &Sigma; (w<sub>j</sub> &times; r<sub>ij</sub>)</div>
                            <p>Hasil akhir diurutkan menurun. Nilai yang sama mendapat peringkat yang sama.</p>
                        </div>
                    </div>
                </section>

                <section class="detail-section" aria-labelledby="judul-contoh" id="perhitungan">
                    <h2 id="judul-contoh">Contoh dari katalog terverifikasi</h2>
                    <p class="text-muted">Contoh memakai kendaraan yang saat ini layak dihitung. Angka berubah bila data katalog berubah; halaman ini tidak menyimpan contoh sebagai riwayat.</p>

                    @if ($pesanContoh)
                        <div class="alert alert-warning mb-0" role="note">
                            <div class="d-flex align-items-start gap-2">
                                <i class="bi bi-info-circle mt-1" aria-hidden="true"></i>
                                <div>{{ $pesanContoh }}</div>
                            </div>
                        </div>
                    @elseif ($contohRanking === [])
                        <div class="empty-state">
                            <div class="empty-icon"><i class="bi bi-calculator" aria-hidden="true"></i></div>
                            <h3>Contoh belum tersedia</h3>
                            <p>Belum ada kendaraan terverifikasi yang memenuhi seluruh syarat perhitungan.</p>
                        </div>
                    @else
                        @if ($catatanKomparabilitas !== [])
                            <div class="alert alert-warning" role="note">
                                <ul class="mb-0 ps-3">
                                    @foreach ($catatanKomparabilitas as $catatan)
                                        <li>{{ $catatan }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="table-responsive-ev mb-3">
                            <table class="table table-ev saw-table mb-0">
                                <caption class="visually-hidden">Matriks nilai awal contoh</caption>
                                <thead>
                                    <tr>
                                        <th scope="col">Alternatif</th>
                                        @foreach ($contohKriteria as $item)
                                            <th scope="col">{{ $item['kode'] }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($contohAlternatif as $row)
                                        <tr>
                                            <th scope="row">{{ $row['label'] }}</th>
                                            @foreach ($contohKriteria as $item)
                                                <td>{{ Format::nilaiKriteria($item['kode'], $row['values'][$item['kode']] ?? 0, $item['satuan'] ?? '') }}</td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="table-responsive-ev">
                            <table class="table table-ev mb-0">
                                <caption class="visually-hidden">Peringkat contoh</caption>
                                <thead>
                                    <tr>
                                        <th scope="col" class="rank-cell">Peringkat</th>
                                        <th scope="col">Alternatif</th>
                                        <th scope="col">Nilai preferensi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($contohRanking as $row)
                                        <tr>
                                            <td class="rank-cell">
                                                <span class="rank-badge {{ $row['peringkat'] === 1 ? 'is-top' : '' }}">{{ $row['peringkat'] }}</span>
                                            </td>
                                            <td class="fw-semibold">{{ $row['label'] }}</td>
                                            <td class="num fw-bold">{{ Format::desimal($row['nilai_preferensi'], 6) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </section>
            </div>

            <aside>
                <div class="detail-section">
                    <h2 class="h6">Aturan yang tidak berubah</h2>
                    <ol class="step-list mt-3">
                        <li>
                            <h3>Data lengkap dan terverifikasi</h3>
                            <p>Hanya kendaraan aktif, terverifikasi, dengan harga final, lima nilai kriteria, dan sumber utama yang masuk matriks.</p>
                        </li>
                        <li>
                            <h3>Standar tidak dikonversi</h3>
                            <p>WLTP, CLTC, dan NEDC tetap sebagai klaim aslinya. Perbandingan lintas standar diberi peringatan.</p>
                        </li>
                        <li>
                            <h3>Kondisi pengisian transparan</h3>
                            <p>Waktu DC disertai rentang SOC dan daya charger jika tersedia. Kondisi berbeda tidak disetarakan.</p>
                        </li>
                        <li>
                            <h3>Seri tetap seri</h3>
                            <p>Dua kendaraan dengan nilai preferensi sama mendapat peringkat yang sama, bukan dipisahkan secara arbitrer.</p>
                        </li>
                    </ol>
                    <a class="btn btn-primary w-100 mt-3" href="{{ route('rekomendasi.create') }}">Coba dengan kebutuhan Anda</a>
                </div>
            </aside>
        </div>
    </div>
@endsection
