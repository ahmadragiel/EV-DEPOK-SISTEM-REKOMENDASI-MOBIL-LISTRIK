@extends('layouts.public')

@section('title', 'Rekomendasi mobil listrik untuk Depok')
@section('meta_description', 'Hitung peringkat mobil listrik terverifikasi berdasarkan anggaran, jarak tempuh, garansi kendaraan, layanan purna jual, dan waktu pengisian DC dengan metode SAW.')

@section('content')
    @php use App\Support\Format; @endphp

    <section class="hero">
        <div class="container-ev">
            <div class="hero-grid">
                <div class="hero-copy">
                    <span class="eyebrow on-dark">Sistem pendukung keputusan</span>
                    <h1>Mobil listrik yang tepat, dihitung terbuka.</h1>
                    <p class="hero-lead">EV Depok membandingkan mobil listrik terverifikasi untuk kebutuhan warga Depok. Setiap peringkat dihitung dengan Simple Additive Weighting (SAW), memakai bobot yang dapat Anda periksa dan data yang bersumber dari produsen atau distributor resmi.</p>
                    <div class="hero-actions">
                        <a class="btn btn-accent" href="{{ route('rekomendasi.create') }}">
                            <i class="bi bi-stars" aria-hidden="true"></i>
                            Mulai rekomendasi
                        </a>
                        <a class="btn btn-ghost-light" href="{{ route('katalog.index') }}">
                            <i class="bi bi-car-front" aria-hidden="true"></i>
                            Jelajahi katalog
                        </a>
                    </div>
                    <div class="hero-note">
                        <span><i class="bi bi-patch-check" aria-hidden="true"></i>Hanya data terverifikasi</span>
                        <span><i class="bi bi-shield-lock" aria-hidden="true"></i>Tanpa akun pembeli</span>
                        <span><i class="bi bi-table" aria-hidden="true"></i>Perhitungan dapat diperiksa</span>
                    </div>
                </div>

                <div class="hero-panel">
                    <div class="panel-media">
                        <img src="{{ asset('images/mobil/wuling-new-cloud-ev-lite-utama.webp') }}" alt="Wuling New Cloud EV Lite, foto produsen dari rilis pers Wuling" width="1008" height="630" loading="eager" fetchpriority="high">
                    </div>
                    <span class="panel-kicker">Katalog terverifikasi</span>
                    <p class="panel-title">Perbandingan yang jujur, tanpa angka karangan.</p>
                    <div class="panel-meta">
                        <div class="panel-stat">
                            <span class="panel-stat-value">{{ $totalMobilPublik }}</span>
                            <span class="panel-stat-label">kendaraan tampil publik</span>
                        </div>
                        <div class="panel-stat">
                            <span class="panel-stat-value">{{ $totalSiapRekomendasi }}</span>
                            <span class="panel-stat-label">siap dihitung dengan SAW</span>
                        </div>
                    </div>
                    <p class="panel-footnote">Foto: Wuling Indonesia. Hak penggunaan ulang belum dikonfirmasi; ditampilkan dengan atribusi untuk keperluan akademik.</p>
                </div>
            </div>
        </div>
    </section>

    <div class="container-ev">
        <div class="stat-strip" aria-label="Ringkasan data katalog">
            <div class="stat-cell">
                <span class="stat-value">{{ $totalMobilPublik }}</span>
                <span class="stat-label">Kendaraan terverifikasi</span>
            </div>
            <div class="stat-cell">
                <span class="stat-value">{{ $totalSiapRekomendasi }}</span>
                <span class="stat-label">Layak masuk perhitungan</span>
            </div>
            <div class="stat-cell">
                <span class="stat-value">{{ $kriteria->count() }}</span>
                <span class="stat-label">Kriteria aktif</span>
            </div>
            <div class="stat-cell">
                <span class="stat-value">{{ number_format($totalBobot, 4, ',', '.') }}</span>
                <span class="stat-label">Total bobot SAW</span>
            </div>
        </div>
    </div>

    <section class="section section-soft" aria-labelledby="judul-katalog">
        <div class="container-ev">
            <div class="section-head section-head-wide">
                <div>
                    <span class="eyebrow">Katalog</span>
                    <h2 id="judul-katalog">Pilihan yang sudah diperiksa.</h2>
                    <p>{{ $totalMobilPublik }} kendaraan tampil publik. {{ $totalHargaPerluVerifikasi }} di antaranya masih memiliki catatan verifikasi harga dan tidak dihitung sampai statusnya selesai.</p>
                </div>
                <a class="btn btn-outline-primary" href="{{ route('katalog.index') }}">Lihat semua mobil</a>
            </div>

            @if ($mobils->isNotEmpty())
                <div class="vehicle-grid">
                    @foreach ($mobils as $mobil)
                        @include('partials.mobil-card', ['mobil' => $mobil])
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-icon"><i class="bi bi-car-front" aria-hidden="true"></i></div>
                    <h3>Belum ada kendaraan yang tampil</h3>
                    <p>Administrator belum menambahkan kendaraan terverifikasi. Katalog akan terisi setelah data dan sumbernya lengkap.</p>
                    <a class="btn btn-outline-primary" href="{{ route('admin.login') }}">Masuk sebagai administrator</a>
                </div>
            @endif
        </div>
    </section>

    <section class="section" aria-labelledby="judul-kriteria">
        <div class="container-ev">
            <div class="criteria-editorial">
                <div class="criteria-editorial-copy">
                    <span class="eyebrow">Transparansi bobot</span>
                    <h2 id="judul-kriteria">Bobot yang bisa Anda periksa sendiri.</h2>
                    <p>Lima kriteria menentukan peringkat: harga, jarak tempuh, garansi kendaraan, dukungan layanan purna jual, dan waktu pengisian DC. Total bobot wajib 1,0000 dan setiap perubahan tercatat di halaman perhitungan.</p>
                    <p>Standar jarak tempuh yang berbeda tidak dikonversi. Sistem menampilkan label WLTP atau CLTC secara terbuka agar perbandingan tidak menyesatkan.</p>
                    <a class="btn btn-outline-primary mt-2" href="{{ route('metode') }}">Baca metode SAW</a>
                </div>

                <div>
                    <table class="criteria-table">
                        <caption class="visually-hidden">Kriteria aktif dan bobotnya</caption>
                        <thead>
                            <tr>
                                <th scope="col">Kriteria</th>
                                <th scope="col">Jenis</th>
                                <th scope="col" class="criteria-weight-cell">Bobot</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($kriteria as $item)
                                <tr>
                                    <td>
                                        <div class="criteria-title">{{ $item->nama_kriteria }}</div>
                                        <div class="criteria-code-label">{{ $item->kode }}@if ($item->satuan) &middot; {{ $item->satuan }}@endif</div>
                                    </td>
                                    <td>
                                        <span class="badge {{ $item->jenis === 'cost' ? 'badge-cost' : 'badge-benefit' }}">{{ $item->jenis_label }}</span>
                                    </td>
                                    <td class="criteria-weight-cell">
                                        <div class="criteria-weight-number">{{ number_format((float) $item->bobot, 4, ',', '.') }}</div>
                                        <div class="weight-track mt-1">
                                            <div class="weight-fill" style="width: {{ min(100, (float) $item->bobot * 100) }}%"></div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-muted py-4">Belum ada kriteria aktif. Perhitungan tidak dapat dijalankan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <th scope="row" colspan="2" class="pt-3">Total bobot aktif</th>
                                <td class="pt-3">
                                    <span class="criteria-weight-number">{{ number_format($totalBobot, 4, ',', '.') }}</span>
                                    @if ($konfigurasiSiap)
                                        <span class="badge badge-verified ms-2">Siap</span>
                                    @else
                                        <span class="badge badge-warning ms-2">Perlu diperbaiki</span>
                                    @endif
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <section class="limit-strip" id="batasan" aria-labelledby="judul-batasan">
        <div class="container-ev">
            <h2 id="judul-batasan" class="visually-hidden">Batasan data dan penggunaan</h2>
            <div class="limit-grid">
                <div class="limit-item">
                    <i class="bi bi-patch-check" aria-hidden="true"></i>
                    <div>
                        <h3>Sumber resmi, tanggal jelas</h3>
                        <p>Spesifikasi dan harga dicatat dari produsen atau distributor resmi. Setiap atribut utama memiliki tautan sumber dan tanggal akses.</p>
                    </div>
                </div>
                <div class="limit-item">
                    <i class="bi bi-sliders" aria-hidden="true"></i>
                    <div>
                        <h3>Standar uji tidak dicampur diam-diam</h3>
                        <p>WLTP, CLTC, dan NEDC ditampilkan sebagai klaim terpisah. Waktu pengisian DC juga disertai rentang SOC dan daya charger bila tersedia.</p>
                    </div>
                </div>
                <div class="limit-item">
                    <i class="bi bi-shield-check" aria-hidden="true"></i>
                    <div>
                        <h3>Bukan pengganti riset</h3>
                        <p>Tetap periksa harga, garansi, dan ketersediaan resmi sebelum membeli. Sistem ini membantu menyaring pilihan, bukan menjamin kualitas kendaraan.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container-ev">
            <div class="cta-band">
                <div>
                    <h2>Siap menyaring pilihan Anda?</h2>
                    <p>Isi kebutuhan dalam satu formulir. Hasil dan rincian perhitungan langsung tersedia tanpa akun.</p>
                </div>
                <a class="btn btn-accent" href="{{ route('rekomendasi.create') }}">
                    <i class="bi bi-arrow-right-circle" aria-hidden="true"></i>
                    Mulai sekarang
                </a>
            </div>
        </div>
    </section>

    <section class="section section-soft">
        <div class="container-ev">
            <div class="section-head">
                <span class="eyebrow">Cara kerja</span>
                <h2>Tiga langkah, tanpa kotak hitam.</h2>
            </div>
            <div class="steps-grid">
                <div class="limit-item">
                    <i class="bi bi-funnel" aria-hidden="true"></i>
                    <div>
                        <h3>1. Saring kebutuhan</h3>
                        <p>Anggaran, jarak minimum, preferensi baterai, dan standar jarak tempuh menyaring kendaraan yang relevan.</p>
                    </div>
                </div>
                <div class="limit-item">
                    <i class="bi bi-clipboard-check" aria-hidden="true"></i>
                    <div>
                        <h3>2. Periksa kelayakan</h3>
                        <p>Kendaraan tanpa sumber, nilai belum terverifikasi, atau harga bermasalah dilewati dengan alasan yang terlihat.</p>
                    </div>
                </div>
                <div class="limit-item">
                    <i class="bi bi-bar-chart" aria-hidden="true"></i>
                    <div>
                        <h3>3. Hitung dan tinjau</h3>
                        <p>Normalisasi, kontribusi bobot, dan nilai preferensi disimpan sebagai snapshot agar hasil tidak berubah saat data diperbarui.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
