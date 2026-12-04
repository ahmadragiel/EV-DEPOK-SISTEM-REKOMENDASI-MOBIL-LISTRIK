@extends('layouts.public')

@section('title', $mobil->nama_lengkap)
@section('meta_description', 'Detail '.$mobil->nama_lengkap.': harga, jarak tempuh, baterai, pengisian DC, dimensi, garansi kendaraan, layanan purna jual, dan sumber data resmi.')

@section('content')
    @php
        use App\Support\Format;
        $altGambar = $mobil->gambar_utama?->alt_text ?? 'Gambar '.$mobil->nama_lengkap;
        $nilaiAtau = fn ($value, string $suffix = '') => $value !== null && $value !== ''
            ? Format::angka($value).$suffix
            : 'Informasi belum tersedia';
    @endphp

    <div class="page-header">
        <div class="container-ev">
            <nav aria-label="Breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('katalog.index') }}">Katalog</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $mobil->kode_label }}</li>
                </ol>
            </nav>
            <div class="vehicle-badges mb-2">
                @include('partials.badge-mobil', ['mobil' => $mobil])
            </div>
            <h1>{{ $mobil->nama_lengkap }}</h1>
            <p>{{ $mobil->merek }} {{ $mobil->model }} &middot; {{ $mobil->varian }} &middot; Kode alternatif {{ $mobil->kode_label }}</p>
        </div>
    </div>

    <div class="container-ev py-4 pb-5">
        <div class="detail-grid">
            <div>
                <div class="detail-media">
                    @if ($mobil->gambar_url)
                        <img src="{{ $mobil->gambar_url }}" alt="{{ $altGambar }}" width="960" height="600">
                    @else
                        <div class="data-plate">
                            <span class="data-plate-code">{{ $mobil->kode_label }}</span>
                            <span class="data-plate-line" aria-hidden="true"></span>
                            <span class="data-plate-label">Foto belum tersedia</span>
                        </div>
                    @endif
                </div>

                @if ($mobil->gambars->count() > 1)
                    <section class="detail-section mt-3" aria-labelledby="judul-galeri">
                        <h2 id="judul-galeri">Galeri</h2>
                        <div class="gallery-grid">
                            @foreach ($mobil->gambars->reject(fn ($gambar) => $gambar->is($mobil->gambar_utama)) as $gambar)
                                <a class="gallery-item" href="{{ $gambar->url }}" target="_blank" rel="noopener noreferrer">
                                    <img src="{{ $gambar->url }}" alt="{{ $gambar->alt_text }}" loading="lazy" width="400" height="300">
                                </a>
                            @endforeach
                        </div>
                        <p class="gallery-credit">Sumber foto: {{ $mobil->merek }} Indonesia. Lisensi penggunaan ulang belum dikonfirmasi; rincian per gambar tersimpan di panel admin.</p>
                    </section>
                @endif

                @if ($mobil->status_harga !== 'terverifikasi')
                    <div class="alert alert-warning d-flex align-items-start gap-2" role="note">
                        <i class="bi bi-exclamation-triangle-fill mt-1" aria-hidden="true"></i>
                        <div>
                            <strong>Harga masih dalam verifikasi.</strong>
                            Angka harga pada halaman ini belum final dan kendaraan belum dihitung dalam rekomendasi sampai status harga selesai diverifikasi.
                            @if ($mobil->catatan_verifikasi)
                                <span class="d-block mt-1">{{ $mobil->catatan_verifikasi }}</span>
                            @endif
                        </div>
                    </div>
                @endif

                @if ($mobil->deskripsi)
                    <section class="detail-section" aria-labelledby="judul-deskripsi">
                        <h2 id="judul-deskripsi">Tentang kendaraan</h2>
                        <p class="text-muted mb-0">{{ $mobil->deskripsi }}</p>
                    </section>
                @endif

                <section class="detail-section" aria-labelledby="judul-spesifikasi">
                    <h2 id="judul-spesifikasi">Spesifikasi dan data utama</h2>
                    <table class="spec-table">
                        <caption class="visually-hidden">Spesifikasi {{ $mobil->nama_lengkap }}</caption>
                        <tbody>
                            <tr>
                                <th scope="row">Harga</th>
                                <td>
                                    @if ($mobil->status_harga === 'terverifikasi')
                                        {{ Format::rupiahJuta($mobil->harga) }}
                                    @else
                                        {{ Format::rupiahJuta($mobil->harga) }}
                                        <span class="badge badge-warning ms-1">Belum final</span>
                                    @endif
                                    <span class="d-block text-muted fw-normal small">
                                        {{ $mobil->kota_harga ?: 'Kota belum tersedia' }} &middot; {{ Format::tanggal($mobil->tanggal_harga) }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">Jarak tempuh</th>
                                <td>
                                    {{ $mobil->jarak_label }}
                                    @if ($mobil->jarak_tempuh_alternatif !== null)
                                        <span class="d-block text-muted fw-normal small">Klaim lain: {{ $mobil->jarak_alternatif_label }}</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">Baterai</th>
                                <td>
                                    {{ $mobil->kapasitas_baterai !== null ? Format::angka($mobil->kapasitas_baterai, 2).' kWh' : 'Informasi belum tersedia' }}
                                    @if ($mobil->tipe_baterai)
                                        <span class="d-block text-muted fw-normal small">{{ $mobil->tipe_baterai }}</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">Motor dan tenaga</th>
                                <td>
                                    @if ($mobil->daya_motor_kw !== null)
                                        {{ Format::angka($mobil->daya_motor_kw, 0) }} kW
                                    @else
                                        Daya motor belum tersedia
                                    @endif
                                    @if ($mobil->tenaga_hp !== null)
                                        &middot; {{ Format::angka($mobil->tenaga_hp) }} HP
                                    @endif
                                    @if ($mobil->torsi_nm !== null)
                                        &middot; {{ Format::angka($mobil->torsi_nm) }} Nm
                                    @endif
                                    @if ($mobil->penggerak)
                                        <span class="d-block text-muted fw-normal small">Penggerak {{ $mobil->penggerak }}</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">Pengisian DC</th>
                                <td>
                                    {{ $mobil->pengisian_dc_label }}
                                    <span class="d-block text-muted fw-normal small">{{ $mobil->dc_power_label }}</span>
                                    @if ($mobil->catatan_pengisian)
                                        <span class="d-block text-muted fw-normal small">{{ $mobil->catatan_pengisian }}</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">Pengisian AC</th>
                                <td>
                                    @if ($mobil->waktu_pengisian_ac_jam !== null)
                                        {{ Format::angka($mobil->waktu_pengisian_ac_jam, 1) }} jam
                                    @else
                                        Informasi belum tersedia
                                    @endif
                                    @if ($mobil->ac_daya_kw !== null)
                                        <span class="d-block text-muted fw-normal small">{{ Format::angka($mobil->ac_daya_kw, 1) }} kW</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">Konektor</th>
                                <td>{{ $mobil->konektor ?: 'Informasi belum tersedia' }}</td>
                            </tr>
                            <tr>
                                <th scope="row">Dimensi</th>
                                <td>
                                    @if ($mobil->dimensi_label)
                                        {{ $mobil->dimensi_label }}
                                    @else
                                        @if ($mobil->panjang_mm)
                                            Panjang {{ Format::angka($mobil->panjang_mm) }} mm
                                        @else
                                            Panjang belum tersedia
                                        @endif
                                        @if ($mobil->lebar_mm)
                                            &middot; Lebar {{ Format::angka($mobil->lebar_mm) }} mm
                                        @else
                                            &middot; Lebar belum tersedia
                                        @endif
                                        @if ($mobil->tinggi_mm)
                                            &middot; Tinggi {{ Format::angka($mobil->tinggi_mm) }} mm
                                        @else
                                            &middot; Tinggi belum tersedia
                                        @endif
                                    @endif
                                    @if ($mobil->jarak_sumbu_mm)
                                        <span class="d-block text-muted fw-normal small">Jarak sumbu roda {{ Format::angka($mobil->jarak_sumbu_mm) }} mm</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">Garansi kendaraan</th>
                                <td>{{ $mobil->garansi_kendaraan_label }}</td>
                            </tr>
                            <tr>
                                <th scope="row">Garansi baterai</th>
                                <td>{{ $mobil->garansi_baterai_label }}</td>
                            </tr>
                            <tr>
                                <th scope="row">Layanan purna jual</th>
                                <td>
                                    {{ $mobil->layanan_gratis ?: 'Informasi belum tersedia' }}
                                    @if ($mobil->bantuan_darurat)
                                        <span class="d-block text-muted fw-normal small">{{ $mobil->bantuan_darurat }}</span>
                                    @endif
                                    @if ($mobil->jumlah_dealer_depok !== null)
                                        <span class="d-block text-muted fw-normal small">{{ $mobil->jumlah_dealer_depok }} dealer resmi di area Depok dan sekitarnya.</span>
                                    @endif
                                </td>
                            </tr>
                            @if (! empty($mobil->fitur_utama))
                                <tr>
                                    <th scope="row">Fitur utama</th>
                                    <td>
                                        <ul class="mb-0 ps-3">
                                            @foreach ($mobil->fitur_utama as $fitur)
                                                <li>{{ $fitur }}</li>
                                            @endforeach
                                        </ul>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </section>

                <section class="detail-section" aria-labelledby="judul-penilaian">
                    <h2 id="judul-penilaian">Nilai kriteria SAW</h2>
                    <p class="text-muted">Nilai berikut dipakai mesin SAW bila kendaraan lolos filter dan seluruh syarat kelayakan terpenuhi.</p>
                    <div class="table-responsive-ev">
                        <table class="table table-ev align-middle mb-0">
                            <caption class="visually-hidden">Nilai kriteria {{ $mobil->nama_lengkap }}</caption>
                            <thead>
                                <tr>
                                    <th scope="col">Kriteria</th>
                                    <th scope="col">Nilai</th>
                                    <th scope="col">Jenis</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Sumber</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($kriteria as $item)
                                    @php $nilai = $penilaian->get($item->id); @endphp
                                    <tr>
                                        <td>
                                            <span class="fw-semibold">{{ $item->nama_kriteria }}</span>
                                            <span class="text-muted d-block small">{{ $item->kode }} &middot; bobot {{ number_format((float) $item->bobot, 2, ',', '.') }}</span>
                                        </td>
                                        <td class="num">
                                            @if ($nilai)
                                                {{ Format::nilaiKriteria($item->kode, $nilai->nilai, $item->satuan) }}
                                            @else
                                                <span class="text-muted">Belum dinilai</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge {{ $item->jenis === 'cost' ? 'badge-cost' : 'badge-benefit' }}">{{ $item->jenis_label }}</span>
                                        </td>
                                        <td>
                                            @if ($nilai)
                                                @if ($nilai->status_verifikasi === 'terverifikasi')
                                                    <span class="badge badge-verified">Terverifikasi</span>
                                                @else
                                                    <span class="badge badge-warning">Belum verifikasi</span>
                                                @endif
                                            @else
                                                <span class="badge badge-draft">Tidak ada</span>
                                            @endif
                                        </td>
                                        <td class="small">
                                            @if ($nilai?->url_sumber)
                                                <a href="{{ $nilai->url_sumber }}" target="_blank" rel="noopener noreferrer">{{ $nilai->sumber_data ?: 'Buka sumber' }}</a>
                                            @else
                                                {{ $nilai?->sumber_data ?: 'Belum dicatat' }}
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-muted">Belum ada kriteria aktif.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                @if ($c4)
                    <section class="detail-section" aria-labelledby="judul-rubrik">
                        <h2 id="judul-rubrik">Rubrik {{ $c4->nama_kriteria }}</h2>
                        <p class="text-muted">Skor C4 menjelaskan dukungan layanan purna jual berdasarkan rubrik yang sama untuk semua kendaraan.</p>
                        @if ($rubrikC4->isNotEmpty())
                            <ul class="rubric-list">
                                @foreach ($rubrikC4 as $rubrik)
                                    <li class="rubric-item {{ $c4Score !== null && (int) $c4Score === $rubrik->skor ? 'is-active' : '' }}">
                                        <span class="rubric-score">{{ $rubrik->skor }}</span>
                                        <span>
                                            {{ $rubrik->deskripsi }}
                                            @if ($c4Score !== null && (int) $c4Score === $rubrik->skor)
                                                <span class="badge badge-verified ms-1">Skor kendaraan ini</span>
                                            @endif
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-muted mb-0">Rubrik C4 belum diisi administrator.</p>
                        @endif
                    </section>
                @endif

                @if ($mobil->sumberData->isNotEmpty())
                    <section class="detail-section" aria-labelledby="judul-sumber">
                        <h2 id="judul-sumber">Sumber data per atribut</h2>
                        <div class="table-responsive-ev">
                            <table class="table table-ev mb-0">
                                <caption class="visually-hidden">Sumber data atribut {{ $mobil->nama_lengkap }}</caption>
                                <thead>
                                    <tr>
                                        <th scope="col">Atribut</th>
                                        <th scope="col">Nilai</th>
                                        <th scope="col">Sumber</th>
                                        <th scope="col">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($mobil->sumberData as $sumber)
                                        <tr>
                                            <td class="fw-semibold">{{ ucfirst(str_replace('_', ' ', $sumber->atribut)) }}</td>
                                            <td>{{ $sumber->nilai }}</td>
                                            <td>
                                                <a href="{{ $sumber->url }}" target="_blank" rel="noopener noreferrer">{{ $sumber->nama_sumber }}</a>
                                                <span class="d-block text-muted small">Diakses {{ Format::tanggal($sumber->tanggal_akses) }}</span>
                                                @if ($sumber->catatan)
                                                    <span class="d-block text-muted small">{{ $sumber->catatan }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge {{ $sumber->status === 'terverifikasi' ? 'badge-verified' : 'badge-warning' }}">{{ $sumber->status_label }}</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </section>
                @endif

                @if ($mobil->hargaRiwayats->isNotEmpty())
                    <section class="detail-section" aria-labelledby="judul-harga-riwayat">
                        <h2 id="judul-harga-riwayat">Riwayat harga</h2>
                        <div class="table-responsive-ev">
                            <table class="table table-ev mb-0">
                                <caption class="visually-hidden">Riwayat harga {{ $mobil->nama_lengkap }}</caption>
                                <thead>
                                    <tr>
                                        <th scope="col">Tanggal</th>
                                        <th scope="col">Harga</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Sumber</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($mobil->hargaRiwayats as $riwayat)
                                        <tr>
                                            <td>{{ Format::tanggal($riwayat->tanggal) }}</td>
                                            <td>{{ Format::rupiahJuta($riwayat->harga) }}</td>
                                            <td>
                                                <span class="badge {{ $riwayat->status === 'terverifikasi' ? 'badge-verified' : 'badge-warning' }}">
                                                    {{ $riwayat->status === 'terverifikasi' ? 'Terverifikasi' : 'Perlu verifikasi' }}
                                                </span>
                                            </td>
                                            <td>
                                                @if ($riwayat->url_sumber)
                                                    <a href="{{ $riwayat->url_sumber }}" target="_blank" rel="noopener noreferrer">{{ $riwayat->sumber }}</a>
                                                @else
                                                    {{ $riwayat->sumber }}
                                                @endif
                                                @if ($riwayat->catatan)
                                                    <span class="d-block text-muted small">{{ $riwayat->catatan }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </section>
                @endif

                <section class="detail-section" aria-labelledby="judul-catatan">
                    <h2 id="judul-catatan">Catatan verifikasi</h2>
                    <table class="spec-table">
                        <tbody>
                            <tr>
                                <th scope="row">Sumber utama</th>
                                <td>
                                    @if ($mobil->sumber_utama_url)
                                        <a href="{{ $mobil->sumber_utama_url }}" target="_blank" rel="noopener noreferrer">{{ $mobil->sumber_utama_nama }}</a>
                                    @else
                                        Informasi belum tersedia
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">Tanggal akses</th>
                                <td>{{ Format::tanggal($mobil->tanggal_akses) }}</td>
                            </tr>
                            <tr>
                                <th scope="row">Terakhir diperiksa</th>
                                <td>{{ Format::tanggal($mobil->terakhir_diperiksa) }}</td>
                            </tr>
                            <tr>
                                <th scope="row">Pemeriksaan berikutnya</th>
                                <td>{{ Format::tanggal($mobil->kedaluwarsa_data) }}</td>
                            </tr>
                            <tr>
                                <th scope="row">Status data</th>
                                <td>{{ $mobil->status_label }} &middot; {{ $mobil->status_harga_label }}</td>
                            </tr>
                        </tbody>
                    </table>
                    @if ($mobil->catatan_data)
                        <div class="alert alert-info mt-3 mb-0" role="note">
                            <strong>Catatan data.</strong> {{ $mobil->catatan_data }}
                        </div>
                    @endif
                    @if ($mobil->catatan_verifikasi)
                        <div class="alert alert-warning mt-3 mb-0" role="note">
                            <strong>Catatan verifikasi.</strong> {{ $mobil->catatan_verifikasi }}
                        </div>
                    @endif
                </section>
            </div>

            <aside class="detail-summary" aria-label="Ringkasan dan tindakan">
                <div class="detail-section mb-3">
                    <span class="badge {{ $mobil->status_harga === 'terverifikasi' ? 'badge-verified' : 'badge-warning' }}">{{ $mobil->status_harga_label }}</span>
                    <p class="detail-price mt-2">
                        @if ($mobil->status_harga === 'terverifikasi')
                            {{ Format::rupiahJuta($mobil->harga) }}
                        @else
                            {{ Format::rupiahJuta($mobil->harga) }}
                            <span class="fs-6 d-block text-muted fw-semibold">Belum final</span>
                        @endif
                    </p>
                    <p class="text-muted small">{{ $mobil->kota_harga ?: 'Kota belum tersedia' }} &middot; {{ Format::tanggal($mobil->tanggal_harga) }}</p>

                    <table class="spec-table mb-3">
                        <caption class="visually-hidden">Ringkasan spesifikasi</caption>
                        <tbody>
                            <tr>
                                <th scope="row">Jarak tempuh</th>
                                <td>{{ $mobil->jarak_label }}</td>
                            </tr>
                            <tr>
                                <th scope="row">Garansi kendaraan</th>
                                <td>{{ $mobil->garansi_kendaraan_label }}</td>
                            </tr>
                            <tr>
                                <th scope="row">Isi DC</th>
                                <td>{{ $mobil->pengisian_dc_label }}</td>
                            </tr>
                            <tr>
                                <th scope="row">Layanan</th>
                                <td>{{ $mobil->skor_layanan !== null ? 'Skor '.$mobil->skor_layanan.' dari 5' : 'Informasi belum tersedia' }}</td>
                            </tr>
                        </tbody>
                    </table>

                    <a class="btn btn-primary w-100" href="{{ route('rekomendasi.create', ['batas_anggaran_juta' => $mobil->harga_juta]) }}">
                        <i class="bi bi-stars" aria-hidden="true"></i>
                        Jadikan patokan anggaran
                    </a>
                    <a class="btn btn-outline-primary w-100 mt-2" href="{{ route('katalog.index') }}">
                        <i class="bi bi-arrow-left" aria-hidden="true"></i>
                        Kembali ke katalog
                    </a>

                    <p class="form-text mb-0 mt-3">Tombol anggaran hanya mengisi batas anggaran di formulir rekomendasi. Kendaraan tetap mengikuti hasil filter dan perhitungan SAW.</p>
                </div>
            </aside>
        </div>

        @if ($mobilSerupa->isNotEmpty())
            <section class="section pt-2" aria-labelledby="judul-serupa">
                <div class="section-head">
                    <span class="eyebrow">Perbandingan</span>
                    <h2 id="judul-serupa" class="h3">Kendaraan lain yang terverifikasi</h2>
                </div>
                <div class="vehicle-grid">
                    @foreach ($mobilSerupa as $lain)
                        @include('partials.mobil-card', ['mobil' => $lain])
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
