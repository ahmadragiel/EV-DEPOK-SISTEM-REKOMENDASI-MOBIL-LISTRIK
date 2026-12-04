@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    @php use App\Support\Format; @endphp

    <div class="admin-page-head">
        <div>
            <span class="eyebrow">Ringkasan kerja</span>
            <h1>Kesiapan data hari ini</h1>
            <p>Pantau kelayakan katalog, antrean verifikasi, dan permintaan rekomendasi terbaru.</p>
        </div>
        <div class="page-actions">
            <a class="btn btn-outline-primary" href="{{ route('admin.perhitungan.index') }}">
                <i class="bi bi-calculator" aria-hidden="true"></i>
                Hitung SAW
            </a>
            <a class="btn btn-primary" href="{{ route('admin.mobil.create') }}">
                <i class="bi bi-plus-lg" aria-hidden="true"></i>
                Tambah mobil
            </a>
        </div>
    </div>

    <div class="stat-strip">
        <div class="stat-cell">
            <span class="stat-value">{{ $mobilAktif }}</span>
            <span class="stat-label">Mobil aktif dari {{ $totalMobil }} total</span>
        </div>
        <div class="stat-cell">
            <span class="stat-value">{{ $mobilTerverifikasi }}</span>
            <span class="stat-label">Mobil terverifikasi</span>
        </div>
        <div class="stat-cell">
            <span class="stat-value">{{ $siapProduksi }}</span>
            <span class="stat-label">Siap dihitung SAW</span>
        </div>
        <div class="stat-cell">
            <span class="stat-value">{{ $totalHargaPerluVerifikasi }}</span>
            <span class="stat-label">Harga perlu verifikasi</span>
        </div>
    </div>

    @if (! $konfigurasiValid)
        <div class="alert alert-warning" role="alert">
            <div class="d-flex align-items-start gap-2">
                <i class="bi bi-exclamation-triangle-fill mt-1" aria-hidden="true"></i>
                <div>
                    <strong>Perhitungan diblokir.</strong>
                    Total bobot kriteria aktif {{ number_format($totalBobot, 4, ',', '.') }}, seharusnya 1,0000.
                    <a class="alert-link" href="{{ route('admin.kriteria.index') }}">Perbaiki bobot kriteria</a>.
                </div>
            </div>
        </div>
    @endif

    <div class="row g-3 mb-3">
        <div class="col-xl-7">
            <div class="admin-card h-100">
                <div class="admin-card-head">
                    <div>
                        <h2>Kesiapan perhitungan</h2>
                        <p>Empat pemeriksaan sebelum katalog boleh dihitung.</p>
                    </div>
                    <span class="badge {{ $konfigurasiValid ? 'badge-verified' : 'badge-warning' }}">
                        {{ $konfigurasiValid ? 'Bobot valid' : 'Bobot belum valid' }}
                    </span>
                </div>

                <div class="readiness-grid">
                    <div class="readiness-item">
                        <span class="readiness-icon"><i class="bi bi-sliders" aria-hidden="true"></i></span>
                        <span>
                            <span class="readiness-title">Total bobot {{ number_format($totalBobot, 4, ',', '.') }}</span>
                            <span class="readiness-text">
                                @if ($konfigurasiValid)
                                    {{ $kriteriaAktif }} kriteria aktif dengan total tepat 1,0000.
                                @else
                                    Perhitungan ditolak sampai total bobot aktif 1,0000.
                                @endif
                            </span>
                        </span>
                    </div>

                    <div class="readiness-item">
                        <span class="readiness-icon"><i class="bi bi-patch-check" aria-hidden="true"></i></span>
                        <span>
                            <span class="readiness-title">{{ $siapProduksi }} mobil siap dihitung</span>
                            <span class="readiness-text">Aktif, terverifikasi, harga final, lima nilai kriteria, dan sumber utama lengkap.</span>
                        </span>
                    </div>

                    <div class="readiness-item">
                        <span class="readiness-icon"><i class="bi bi-funnel" aria-hidden="true"></i></span>
                        <span>
                            <span class="readiness-title">{{ $belumSiap }} mobil belum siap</span>
                            <span class="readiness-text">Dilewati saat perhitungan dengan alasan yang tampil di hasil.</span>
                        </span>
                    </div>

                    <div class="readiness-item">
                        <span class="readiness-icon"><i class="bi bi-clipboard-check" aria-hidden="true"></i></span>
                        <span>
                            <span class="readiness-title">{{ $perluVerifikasi }} item perlu verifikasi</span>
                            <span class="readiness-text">Mobil draft dan penilaian yang belum dinyatakan terverifikasi.</span>
                        </span>
                    </div>
                </div>

                <div class="readiness-notes">
                    <a class="readiness-note" href="{{ route('admin.mobil.index', ['status_harga' => 'perlu_verifikasi']) }}">
                        <i class="bi bi-cash-coin" aria-hidden="true"></i>
                        <span><strong>{{ $totalHargaPerluVerifikasi }}</strong> harga menunggu verifikasi</span>
                    </a>
                    <a class="readiness-note" href="{{ route('admin.mobil.index', ['freshness' => 'kedaluwarsa']) }}">
                        <i class="bi bi-calendar-x" aria-hidden="true"></i>
                        <span><strong>{{ $dataKedaluwarsa }}</strong> data perlu diperiksa ulang</span>
                    </a>
                    <a class="readiness-note" href="{{ route('admin.mobil.index') }}">
                        <i class="bi bi-images" aria-hidden="true"></i>
                        <span><strong>{{ $galeriBelumAda }}</strong> mobil tanpa galeri</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-xl-5">
            <div class="admin-card h-100">
                <div class="admin-card-head">
                    <div>
                        <h2>Permintaan terbaru</h2>
                        <p>Lima permintaan terakhir dari halaman publik.</p>
                    </div>
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.riwayat.index') }}">Semua</a>
                </div>

                @if ($permintaanTerbaru->isNotEmpty())
                    <div class="table-responsive-ev">
                        <table class="table table-sm admin-table mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">Kode</th>
                                    <th scope="col">Alternatif</th>
                                    <th scope="col">Waktu</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($permintaanTerbaru as $item)
                                    <tr>
                                        <td><a href="{{ route('admin.riwayat.show', $item) }}" class="fw-semibold">{{ $item->kode_permintaan }}</a></td>
                                        <td class="num">{{ $item->total_alternatif }}</td>
                                        <td class="text-muted small">{{ Format::tanggalWaktu($item->tanggal_permintaan) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty-state py-4">
                        <div class="empty-icon"><i class="bi bi-clock-history" aria-hidden="true"></i></div>
                        <h3>Belum ada permintaan</h3>
                        <p class="mb-0">Permintaan muncul setelah pengguna menjalankan rekomendasi dari situs publik.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-xl-7">
            <div class="admin-card h-100">
                <div class="admin-card-head">
                    <div>
                        <h2>Perlu ditindaklanjuti</h2>
                        <p>Draft kendaraan dan nilai kriteria yang belum terverifikasi.</p>
                    </div>
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.penilaian.index', ['status' => 'belum_verifikasi']) }}">Buka penilaian</a>
                </div>

                @if ($pendingMobils->isEmpty() && $pendingPenilaians->isEmpty())
                    <div class="empty-state py-4">
                        <div class="empty-icon"><i class="bi bi-check2-circle" aria-hidden="true"></i></div>
                        <h3>Tidak ada antrean verifikasi</h3>
                        <p class="mb-0">Semua kendaraan dan penilaian sudah dinyatakan terverifikasi.</p>
                    </div>
                @else
                    @if ($pendingMobils->isNotEmpty())
                        <h3 class="admin-subhead">Mobil draft</h3>
                        <ul class="list-unstyled mb-3">
                            @foreach ($pendingMobils as $mobil)
                                <li class="d-flex justify-content-between align-items-center gap-2 py-2 border-bottom">
                                    <span>
                                        <a class="fw-semibold" href="{{ route('admin.mobil.show', $mobil) }}">{{ $mobil->nama_lengkap }}</a>
                                        <span class="d-block text-muted small">{{ $mobil->kode_label }} &middot; {{ $mobil->penilaians_count ?? $mobil->penilaians()->count() }} penilaian</span>
                                    </span>
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.mobil.edit', $mobil) }}">Lengkapi</a>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    @if ($pendingPenilaians->isNotEmpty())
                        <h3 class="admin-subhead">Penilaian belum terverifikasi</h3>
                        <div class="table-responsive-ev">
                            <table class="table table-sm admin-table mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col">Mobil</th>
                                        <th scope="col">Kriteria</th>
                                        <th scope="col">Nilai</th>
                                        <th scope="col">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($pendingPenilaians as $penilaian)
                                        <tr>
                                            <td>{{ $penilaian->mobil?->nama_lengkap ?? '-' }}</td>
                                            <td>{{ $penilaian->kriteria?->kode ?? '-' }}</td>
                                            <td class="num">{{ Format::nilaiKriteria($penilaian->kriteria?->kode ?? '', $penilaian->nilai, $penilaian->kriteria?->satuan) }}</td>
                                            <td><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.penilaian.edit', $penilaian) }}">Periksa</a></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                @endif
            </div>
        </div>

        <div class="col-xl-5">
            <div class="admin-card h-100">
                <div class="admin-card-head">
                    <div>
                        <h2>Hasil teratas terakhir</h2>
                        <p>Pemenang dari permintaan terbaru, bila ada.</p>
                    </div>
                </div>

                @if ($topHasil)
                    @php $topSnapshot = $topHasil->snapshot['mobil'] ?? []; @endphp
                    <div class="d-flex align-items-center gap-3">
                        <span class="rank-badge is-top rank-badge-lg">{{ $topHasil->peringkat }}</span>
                        <div class="min-w-0">
                            <span class="fw-bold d-block">{{ $topHasil->mobil?->nama_lengkap ?? ($topSnapshot['nama_lengkap'] ?? 'Alternatif') }}</span>
                            <span class="text-muted small">{{ $topSnapshot['kode'] ?? $topHasil->mobil?->kode_label }}</span>
                        </div>
                    </div>
                    <p class="mb-0 mt-3"><span class="h4 fw-bold">{{ Format::desimal($topHasil->nilai_preferensi, 6) }}</span> <span class="text-muted small">nilai preferensi</span></p>
                    <a class="btn btn-outline-primary w-100 mt-3" href="{{ route('admin.riwayat.show', $topHasil->permintaan) }}">Buka riwayat</a>
                @else
                    <div class="empty-state py-4">
                        <div class="empty-icon"><i class="bi bi-bar-chart" aria-hidden="true"></i></div>
                        <h3>Belum ada hasil</h3>
                        <p class="mb-0">Jalankan pratinjau perhitungan atau tunggu permintaan pertama dari publik.</p>
                    </div>
                @endif

                <div class="admin-note mt-3">
                    <i class="bi bi-shield-check" aria-hidden="true"></i>
                    <div>
                        <strong>Hanya data terverifikasi.</strong>
                        Pratinjau dan rekomendasi memakai kendaraan aktif yang lolos seluruh syarat. Data yang dilewati selalu disertai alasan.
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
