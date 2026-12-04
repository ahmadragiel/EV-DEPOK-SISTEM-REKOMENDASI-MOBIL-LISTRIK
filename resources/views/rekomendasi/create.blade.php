@extends('layouts.public')

@section('title', 'Formulir rekomendasi')
@section('meta_description', 'Isi batas anggaran, jarak tempuh minimum, preferensi baterai, standar uji, dan wilayah penggunaan untuk menghitung rekomendasi mobil listrik dengan SAW.')

@section('content')
    <div class="page-header">
        <div class="container-ev">
            <nav aria-label="Breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Rekomendasi</li>
                </ol>
            </nav>
            <span class="eyebrow">Formulir kebutuhan</span>
            <h1>Mulai dari kebutuhan Anda.</h1>
            <p>Sistem menyaring kendaraan terverifikasi yang memenuhi anggaran dan jarak tempuh, lalu menghitung peringkat dengan bobot kriteria yang berlaku. Kendaraan yang datanya belum lengkap dilewati dengan alasan yang terlihat.</p>
        </div>
    </div>

    <div class="container-ev py-4 pb-5">
        @if (! $konfigurasiSiap)
            <div class="alert alert-warning d-flex align-items-start gap-2" role="alert">
                <i class="bi bi-exclamation-triangle-fill mt-1" aria-hidden="true"></i>
                <div>
                    <strong>Perhitungan belum dapat dijalankan.</strong>
                    @if ($kriteria->isEmpty())
                        Belum ada kriteria aktif.
                    @else
                        Total bobot kriteria aktif {{ number_format($totalBobot, 4, ',', '.') }}, seharusnya 1,0000.
                    @endif
                    Administrator perlu memperbaiki konfigurasi terlebih dahulu.
                </div>
            </div>
        @endif

        <div class="detail-grid">
            <div>
                <form class="admin-card" method="POST" action="{{ route('rekomendasi.store') }}" data-loading-form>
                    @csrf

                    <div class="form-section">
                        <h2>Kebutuhan utama</h2>
                        <p class="form-section-lead">Isian ini menentukan kendaraan mana yang masuk perhitungan.</p>

                        <div class="form-grid">
                            <div>
                                <label class="form-label" for="batas_anggaran_juta">Batas anggaran</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input class="form-control @error('batas_anggaran') is-invalid @enderror @error('batas_anggaran_juta') is-invalid @enderror" type="number" id="batas_anggaran_juta" name="batas_anggaran_juta" value="{{ old('batas_anggaran_juta', $defaults['batas_anggaran_juta']) }}" min="1" step="1" inputmode="numeric" required aria-describedby="bantuan-anggaran">
                                    <span class="input-group-text">juta</span>
                                </div>
                                <p class="form-text" id="bantuan-anggaran">Harga kendaraan harus kurang dari atau sama dengan batas ini.</p>
                                @error('batas_anggaran')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                @error('batas_anggaran_juta')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div>
                                <label class="form-label" for="jarak_minimum">Jarak tempuh minimum</label>
                                <div class="input-group">
                                    <input class="form-control @error('jarak_minimum') is-invalid @enderror" type="number" id="jarak_minimum" name="jarak_minimum" value="{{ old('jarak_minimum', $defaults['jarak_minimum']) }}" min="0" max="2000" step="1" inputmode="numeric" required aria-describedby="bantuan-jarak">
                                    <span class="input-group-text">km</span>
                                </div>
                                <p class="form-text" id="bantuan-jarak">Isi 0 bila jarak tempuh bukan batasan utama.</p>
                                @error('jarak_minimum')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div>
                                <label class="form-label" for="wilayah">Wilayah penggunaan</label>
                                <input class="form-control @error('wilayah') is-invalid @enderror" type="text" id="wilayah" name="wilayah" value="{{ old('wilayah', $defaults['wilayah']) }}" maxlength="100" required>
                                @error('wilayah')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            @if ($tipeBaterai->isNotEmpty())
                                <div>
                                    <label class="form-label" for="preferensi_baterai">Preferensi baterai <span class="text-muted fw-normal">(opsional)</span></label>
                                    <select class="form-select @error('preferensi_baterai') is-invalid @enderror" id="preferensi_baterai" name="preferensi_baterai">
                                        <option value="">Semua tipe baterai</option>
                                        @foreach ($tipeBaterai as $tipe)
                                            <option value="{{ $tipe }}" @selected(old('preferensi_baterai', $defaults['preferensi_baterai']) === $tipe)>{{ $tipe }}</option>
                                        @endforeach
                                    </select>
                                    @error('preferensi_baterai')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            @endif

                            @if ($standarJarak->isNotEmpty())
                                <div>
                                    <label class="form-label" for="standar_jarak">Standar jarak tempuh <span class="text-muted fw-normal">(opsional)</span></label>
                                    <select class="form-select @error('standar_jarak') is-invalid @enderror" id="standar_jarak" name="standar_jarak">
                                        <option value="">Semua standar</option>
                                        @foreach ($standarJarak as $standar)
                                            <option value="{{ $standar }}" @selected(old('standar_jarak', $defaults['standar_jarak']) === $standar)>{{ $standar }}</option>
                                        @endforeach
                                    </select>
                                    <p class="form-text">Pilih satu standar agar klaim jarak tempuh setara. WLTP, CLTC, dan NEDC tidak dikonversi.</p>
                                    @error('standar_jarak')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="form-section">
                        <h2>Data yang dihitung</h2>
                        <p class="form-section-lead">Hanya kendaraan aktif, terverifikasi, dengan harga final, lima nilai kriteria, dan sumber utama yang lengkap yang masuk matriks SAW.</p>
                        <div class="summary-strip mb-0">
                            <div class="summary-item">
                                <span class="summary-label">Kendaraan publik</span>
                                <span class="summary-value">{{ $totalTerverifikasi }}</span>
                            </div>
                            <div class="summary-item">
                                <span class="summary-label">Siap dihitung</span>
                                <span class="summary-value">{{ $totalSiapRekomendasi }}</span>
                            </div>
                            <div class="summary-item">
                                <span class="summary-label">Harga perlu verifikasi</span>
                                <span class="summary-value">{{ $totalHargaPerluVerifikasi }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info mb-0" role="note">
                        <div class="d-flex align-items-start gap-2">
                            <i class="bi bi-shield-check mt-1" aria-hidden="true"></i>
                            <div>
                                <strong>Tidak ada akun dan tidak ada data pribadi.</strong>
                                Formulir ini tidak meminta nama, nomor telepon, atau alamat. Permintaan disimpan dengan kode acak agar hasil dan perhitungannya dapat dibuka kembali.
                            </div>
                        </div>
                    </div>

                    <div class="form-actions mt-3">
                        <button class="btn btn-primary" type="submit" data-loading-label="Menghitung..." @disabled(! $konfigurasiSiap)>
                            <i class="bi bi-calculator" aria-hidden="true"></i>
                            Hitung rekomendasi
                        </button>
                        <a class="btn btn-outline-secondary" href="{{ route('katalog.index') }}">Lihat katalog dulu</a>
                    </div>
                    @if (! $konfigurasiSiap)
                        <p class="form-text mb-0 mt-2">Tombol dinonaktifkan karena konfigurasi bobot belum valid.</p>
                    @endif
                </form>
            </div>

            <aside>
                <div class="admin-card mb-3">
                    <div class="admin-card-head">
                        <div>
                            <h2>Bobot yang dipakai</h2>
                            <p>Total harus 1,0000.</p>
                        </div>
                        <span class="badge {{ $konfigurasiSiap ? 'badge-verified' : 'badge-warning' }}">{{ number_format($totalBobot, 4, ',', '.') }}</span>
                    </div>

                    @foreach ($kriteria as $item)
                        <div class="d-flex justify-content-between align-items-baseline gap-2 py-2 border-bottom">
                            <div>
                                <span class="fw-semibold small">{{ $item->kode }} {{ $item->nama_kriteria }}</span>
                                <span class="d-block text-muted" style="font-size: 0.72rem;">{{ $item->jenis_label }}</span>
                            </div>
                            <span class="fw-bold small num">{{ number_format((float) $item->bobot, 2, ',', '.') }}</span>
                        </div>
                    @endforeach

                    <a class="btn btn-outline-primary w-100 mt-3" href="{{ route('metode') }}">Pelajari metode SAW</a>
                </div>

                <div class="admin-card">
                    <h2 class="h6">Apa yang terjadi setelah menekan tombol?</h2>
                    <ol class="step-list mt-3">
                        <li>
                            <h3>Filter</h3>
                            <p>Kendaraan di luar anggaran atau di bawah jarak minimum tidak masuk perhitungan.</p>
                        </li>
                        <li>
                            <h3>Validasi</h3>
                            <p>Nilai kosong, harga belum final, atau penilaian belum terverifikasi dilewati dengan alasan.</p>
                        </li>
                        <li>
                            <h3>Normalisasi dan bobot</h3>
                            <p>Setiap nilai dinormalisasi sesuai jenis kriteria, dikalikan bobot, lalu dijumlahkan.</p>
                        </li>
                        <li>
                            <h3>Hasil</h3>
                            <p>Peringkat dan rincian angka disimpan dengan snapshot agar tidak berubah saat data diperbarui.</p>
                        </li>
                    </ol>
                </div>
            </aside>
        </div>
    </div>
@endsection
