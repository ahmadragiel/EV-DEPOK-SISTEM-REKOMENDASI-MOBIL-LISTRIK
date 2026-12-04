@extends('layouts.admin')

@section('title', $mobil->nama_lengkap)
@section('page-title', 'Data mobil / Detail')

@section('content')
    @php
        use App\Support\Format;
        $altGambar = $mobil->gambar_utama?->alt_text ?? 'Gambar '.$mobil->nama_lengkap;
    @endphp

    <div class="admin-page-head">
        <div>
            <div class="d-flex flex-wrap gap-1 mb-2">
                @include('partials.badge-mobil', ['mobil' => $mobil])
            </div>
            <h1>{{ $mobil->nama_lengkap }}</h1>
            <p>Kode {{ $mobil->kode_label }} &middot; {{ $mobil->varian }} &middot; Terakhir diperiksa {{ Format::tanggal($mobil->terakhir_diperiksa) }}</p>
        </div>
        <div class="page-actions">
            @if ($mobil->is_aktif && $mobil->status_verifikasi === 'terverifikasi')
                <a class="btn btn-outline-primary" href="{{ route('mobil.show', $mobil) }}" target="_blank" rel="noopener">
                    <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                    Lihat publik
                </a>
            @endif
            <a class="btn btn-primary" href="{{ route('admin.mobil.edit', $mobil) }}">
                <i class="bi bi-pencil" aria-hidden="true"></i>
                Edit data
            </a>
            @if ($mobil->is_aktif)
                <form method="POST" action="{{ route('admin.mobil.nonaktif', $mobil) }}" data-confirm="Nonaktifkan {{ $mobil->nama_lengkap }}? Data dan riwayat tetap tersimpan.">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-outline-danger" type="submit">Nonaktifkan</button>
                </form>
            @else
                <form method="POST" action="{{ route('admin.mobil.aktifkan', $mobil) }}">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-outline-primary" type="submit">Aktifkan</button>
                </form>
            @endif
        </div>
    </div>

    @if ($mobil->status_harga !== 'terverifikasi')
        <div class="alert alert-warning" role="note">
            <div class="d-flex align-items-start gap-2">
                <i class="bi bi-exclamation-diamond-fill mt-1" aria-hidden="true"></i>
                <div>
                    <strong>Harga belum final.</strong>
                    Kendaraan tampil publik sebagai terverifikasi, tetapi tidak masuk perhitungan SAW sampai status harga dan C1 selesai diverifikasi.
                    @if ($mobil->catatan_verifikasi)
                        <span class="d-block mt-1">{{ $mobil->catatan_verifikasi }}</span>
                    @endif
                </div>
            </div>
        </div>
    @endif

    @if ($missing->isNotEmpty())
        <div class="alert alert-warning" role="alert">
            <div class="d-flex align-items-start gap-2">
                <i class="bi bi-clipboard-x-fill mt-1" aria-hidden="true"></i>
                <div>
                    <strong>Penilaian belum lengkap.</strong> Kriteria berikut belum memiliki nilai: {{ $missing->implode(', ') }}.
                    <a class="alert-link" href="{{ route('admin.penilaian.create', ['mobil_id' => $mobil->id]) }}">Tambahkan penilaian</a>.
                </div>
            </div>
        </div>
    @endif

    <div class="stat-strip">
        <div class="stat-cell">
            <span class="stat-value">{{ Format::rupiahJuta($mobil->harga) }}</span>
            <span class="stat-label">{{ $mobil->status_harga_label }}</span>
        </div>
        <div class="stat-cell">
            <span class="stat-value">{{ $mobil->jarak_label }}</span>
            <span class="stat-label">Jarak tempuh {{ $mobil->standar_jarak ?: '' }}</span>
        </div>
        <div class="stat-cell">
            <span class="stat-value">{{ $mobil->garansi_kendaraan_label }}</span>
            <span class="stat-label">Garansi kendaraan (C3)</span>
        </div>
        <div class="stat-cell">
            <span class="stat-value">{{ $mobil->pengisian_dc_label }}</span>
            <span class="stat-label">Pengisian DC (C5)</span>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-xl-8">
            <div class="admin-card mb-3">
                <div class="admin-card-head">
                    <div>
                        <h2>Kesiapan perhitungan</h2>
                        <p>Kendaraan hanya masuk matriks SAW bila tidak ada alasan di bawah ini.</p>
                    </div>
                    @if ($alasanTidakSiap === [])
                        <span class="badge badge-verified"><i class="bi bi-check2-circle me-1" aria-hidden="true"></i>Siap SAW</span>
                    @else
                        <span class="badge badge-warning">{{ count($alasanTidakSiap) }} alasan</span>
                    @endif
                </div>

                @if ($alasanTidakSiap === [])
                    <p class="text-muted mb-0">Aktif, terverifikasi, harga final, lima nilai kriteria, dan sumber utama lengkap. Kendaraan dapat dihitung.</p>
                @else
                    <ul class="reason-list">
                        @foreach ($alasanTidakSiap as $alasan)
                            <li><i class="bi bi-dot" aria-hidden="true"></i>{{ $alasan }}</li>
                        @endforeach
                    </ul>
                    <p class="form-text mb-0">Perbaiki melalui edit data, penilaian, atau formulir pemeriksaan di samping.</p>
                @endif
            </div>

            <div class="admin-card mb-3">
                <div class="admin-card-head">
                    <div>
                        <h2>Nilai kriteria</h2>
                        <p>{{ $penilaians->count() }} dari {{ $kriteria->count() }} kriteria aktif sudah dinilai. C3 memakai garansi kendaraan, bukan garansi baterai.</p>
                    </div>
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.penilaian.create', ['mobil_id' => $mobil->id]) }}">Tambah penilaian</a>
                </div>

                <div class="table-responsive-ev">
                    <table class="table admin-table mb-0">
                        <caption class="visually-hidden">Nilai kriteria {{ $mobil->nama_lengkap }}</caption>
                        <thead>
                            <tr>
                                <th scope="col">Kriteria</th>
                                <th scope="col">Nilai</th>
                                <th scope="col">Status</th>
                                <th scope="col">Sumber</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($kriteria as $item)
                                @php $nilai = $penilaians->get($item->id); @endphp
                                <tr>
                                    <td>
                                        <span class="fw-semibold">{{ $item->kode }} {{ $item->nama_kriteria }}</span>
                                        <span class="d-block text-muted small">{{ $item->jenis_label }} &middot; bobot {{ number_format((float) $item->bobot, 2, ',', '.') }}</span>
                                    </td>
                                    <td class="num">
                                        @if ($nilai)
                                            {{ Format::nilaiKriteria($item->kode, $nilai->nilai, $item->satuan) }}
                                        @else
                                            <span class="text-muted">Belum ada</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($nilai)
                                            @if ($nilai->status_verifikasi === 'terverifikasi')
                                                <span class="badge badge-verified">Terverifikasi</span>
                                            @else
                                                <span class="badge badge-warning">Belum verifikasi</span>
                                            @endif
                                        @else
                                            <span class="badge badge-draft">Kosong</span>
                                        @endif
                                    </td>
                                    <td class="small">
                                        @if ($nilai?->url_sumber)
                                            <a href="{{ $nilai->url_sumber }}" target="_blank" rel="noopener noreferrer">{{ $nilai->sumber_data }}</a>
                                        @else
                                            {{ $nilai?->sumber_data ?: 'Belum dicatat' }}
                                        @endif
                                    </td>
                                    <td>
                                        @if ($nilai)
                                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.penilaian.edit', $nilai) }}">Edit</a>
                                        @else
                                            <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.penilaian.create', ['mobil_id' => $mobil->id, 'kriteria_id' => $item->id]) }}">Isi</a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="admin-card mb-3" id="galeri">
                <div class="admin-card-head">
                    <div>
                        <h2>Galeri gambar</h2>
                        <p>{{ $mobil->gambars->count() }} gambar tersimpan. Satu gambar ditandai utama dan dipakai kartu katalog.</p>
                    </div>
                    <span class="badge {{ $mobil->gambars->isEmpty() ? 'badge-warning' : 'badge-verified' }}">
                        {{ $mobil->gambars->isEmpty() ? 'Belum ada galeri' : 'Galeri tersedia' }}
                    </span>
                </div>

                @if ($mobil->gambars->isNotEmpty())
                    <div class="admin-gallery">
                        @foreach ($mobil->gambars as $gambar)
                            <article class="admin-gallery-item">
                                <img src="{{ $gambar->url }}" alt="{{ $gambar->alt_text }}" loading="lazy" width="320" height="200">
                                <div class="admin-gallery-body">
                                    <div class="d-flex flex-wrap align-items-center gap-1 mb-1">
                                        @if ($gambar->is_utama)
                                            <span class="badge badge-verified">Utama</span>
                                        @endif
                                        <span class="badge badge-draft">Urutan {{ $gambar->urutan ?? '-' }}</span>
                                    </div>
                                    <p class="small mb-1">{{ $gambar->alt_text }}</p>
                                    <p class="text-muted small mb-2">
                                        {{ $gambar->sumber ?: 'Sumber belum dicatat' }}
                                        @if ($gambar->lisensi)
                                            &middot; {{ $gambar->lisensi }}
                                        @endif
                                    </p>

                                    <div class="admin-actions mb-2">
                                        @if (! $gambar->is_utama)
                                            <form method="POST" action="{{ route('admin.mobil.gambar.utama', [$mobil, $gambar]) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button class="btn btn-sm btn-outline-primary" type="submit">Jadikan utama</button>
                                            </form>
                                        @endif
                                        <form method="POST" action="{{ route('admin.mobil.gambar.destroy', [$mobil, $gambar]) }}" data-confirm="Hapus gambar ini dari galeri?">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                        </form>
                                    </div>

                                    <details class="admin-details">
                                        <summary>Edit metadata gambar</summary>
                                        <form class="mt-2" method="POST" action="{{ route('admin.mobil.gambar.update', [$mobil, $gambar]) }}" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <div class="mb-2">
                                                <label class="form-label" for="alt-{{ $gambar->id }}">Teks alternatif</label>
                                                <input class="form-control form-control-sm" type="text" id="alt-{{ $gambar->id }}" name="alt_text" value="{{ $gambar->alt_text }}" maxlength="255" required>
                                            </div>
                                            <div class="mb-2">
                                                <label class="form-label" for="gambar-{{ $gambar->id }}">Ganti berkas <span class="text-muted fw-normal">(opsional)</span></label>
                                                <input class="form-control form-control-sm" type="file" id="gambar-{{ $gambar->id }}" name="gambar" accept=".jpg,.jpeg,.png,.webp">
                                            </div>
                                            <div class="row g-2">
                                                <div class="col-6">
                                                    <label class="form-label" for="urutan-{{ $gambar->id }}">Urutan</label>
                                                    <input class="form-control form-control-sm" type="number" id="urutan-{{ $gambar->id }}" name="urutan" value="{{ $gambar->urutan }}" min="1" max="99">
                                                </div>
                                                <div class="col-6">
                                                    <label class="form-label" for="lisensi-{{ $gambar->id }}">Lisensi</label>
                                                    <input class="form-control form-control-sm" type="text" id="lisensi-{{ $gambar->id }}" name="lisensi" value="{{ $gambar->lisensi }}" maxlength="255" required>
                                                </div>
                                            </div>
                                            <div class="mb-2 mt-2">
                                                <label class="form-label" for="sumber-gambar-{{ $gambar->id }}">Sumber</label>
                                                <input class="form-control form-control-sm" type="text" id="sumber-gambar-{{ $gambar->id }}" name="sumber" value="{{ $gambar->sumber }}" maxlength="255" required>
                                            </div>
                                            <div class="mb-2">
                                                <label class="form-label" for="url-gambar-{{ $gambar->id }}">Tautan sumber</label>
                                                <input class="form-control form-control-sm" type="url" id="url-gambar-{{ $gambar->id }}" name="url_sumber" value="{{ $gambar->url_sumber }}" maxlength="2048">
                                            </div>
                                            <div class="form-check mb-2">
                                                <input class="form-check-input" type="checkbox" id="utama-{{ $gambar->id }}" name="is_utama" value="1" {{ $gambar->is_utama ? 'checked' : '' }}>
                                                <label class="form-check-label" for="utama-{{ $gambar->id }}">Jadikan gambar utama</label>
                                            </div>
                                            <button class="btn btn-sm btn-primary" type="submit">Simpan metadata</button>
                                        </form>
                                    </details>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif

                <details class="admin-details mt-3" {{ $mobil->gambars->isEmpty() ? 'open' : '' }}>
                    <summary>Tambah gambar galeri</summary>
                    <form class="mt-2" method="POST" action="{{ route('admin.mobil.gambar.store', $mobil) }}" enctype="multipart/form-data">
                        @csrf
                        <div class="form-grid">
                            <div>
                                <label class="form-label" for="gambar_baru">Berkas gambar</label>
                                <input class="form-control" type="file" id="gambar_baru" name="gambar" accept=".jpg,.jpeg,.png,.webp" required>
                                <p class="form-text">JPG, PNG, atau WEBP. Maksimal 4 MB.</p>
                            </div>
                            <div>
                                <label class="form-label" for="alt_baru">Teks alternatif</label>
                                <input class="form-control" type="text" id="alt_baru" name="alt_text" maxlength="255" required placeholder="Deskripsi singkat untuk pembaca layar">
                            </div>
                            <div>
                                <label class="form-label" for="sumber_baru">Sumber</label>
                                <input class="form-control" type="text" id="sumber_baru" name="sumber" maxlength="255" placeholder="Sumber/pemilik gambar" required>
                            </div>
                            <div>
                                <label class="form-label" for="lisensi_baru">Lisensi</label>
                                <input class="form-control" type="text" id="lisensi_baru" name="lisensi" maxlength="255" placeholder="Contoh: lisensi/hak penggunaan yang berlaku" required>
                            </div>
                            <div>
                                <label class="form-label" for="url_gambar_baru">Tautan sumber</label>
                                <input class="form-control" type="url" id="url_gambar_baru" name="url_sumber" maxlength="2048">
                            </div>
                            <div>
                                <label class="form-label" for="urutan_baru">Urutan</label>
                                <input class="form-control" type="number" id="urutan_baru" name="urutan" min="1" max="99" value="{{ ((int) $mobil->gambars->max('urutan')) + 1 }}">
                            </div>
                        </div>
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" id="utama_baru" name="is_utama" value="1">
                            <label class="form-check-label" for="utama_baru">Jadikan gambar utama</label>
                        </div>
                        <button class="btn btn-primary mt-3" type="submit" data-loading-label="Mengunggah...">
                            <i class="bi bi-upload" aria-hidden="true"></i>
                            Unggah gambar
                        </button>
                    </form>
                </details>
            </div>

            <div class="admin-card mb-3" id="sumber">
                <div class="admin-card-head">
                    <div>
                        <h2>Sumber data per atribut</h2>
                        <p>{{ $mobil->sumberData->count() }} atribut memiliki sumber tercatat. Setiap nilai penting sebaiknya dapat ditelusuri.</p>
                    </div>
                    <span class="badge {{ $mobil->sumberData->isEmpty() ? 'badge-warning' : 'badge-verified' }}">
                        {{ $mobil->sumberData->isEmpty() ? 'Belum ada' : $mobil->sumberData->count().' sumber' }}
                    </span>
                </div>

                @if ($mobil->sumberData->isNotEmpty())
                    <div class="table-responsive-ev mb-3">
                        <table class="table admin-table mb-0">
                            <caption class="visually-hidden">Sumber data atribut {{ $mobil->nama_lengkap }}</caption>
                            <thead>
                                <tr>
                                    <th scope="col">Atribut</th>
                                    <th scope="col">Nilai</th>
                                    <th scope="col">Sumber</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Aksi</th>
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
                                        <td>
                                            <div class="admin-actions">
                                                <form method="POST" action="{{ route('admin.mobil.sumber.destroy', [$mobil, $sumber]) }}" data-confirm="Hapus sumber atribut ini?">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                                </form>
                                            </div>
                                            <details class="admin-details mt-2">
                                                <summary>Edit</summary>
                                                <form class="mt-2" method="POST" action="{{ route('admin.mobil.sumber.update', [$mobil, $sumber]) }}">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="mb-2">
                                                        <label class="form-label" for="atribut-{{ $sumber->id }}">Atribut</label>
                                                        <input class="form-control form-control-sm" type="text" id="atribut-{{ $sumber->id }}" name="atribut" value="{{ $sumber->atribut }}" maxlength="80" required>
                                                    </div>
                                                    <div class="mb-2">
                                                        <label class="form-label" for="nilai-{{ $sumber->id }}">Nilai</label>
                                                        <input class="form-control form-control-sm" type="text" id="nilai-{{ $sumber->id }}" name="nilai" value="{{ $sumber->nilai }}" maxlength="2000" required>
                                                    </div>
                                                    <div class="mb-2">
                                                        <label class="form-label" for="nama-{{ $sumber->id }}">Nama sumber</label>
                                                        <input class="form-control form-control-sm" type="text" id="nama-{{ $sumber->id }}" name="nama_sumber" value="{{ $sumber->nama_sumber }}" maxlength="255" required>
                                                    </div>
                                                    <div class="mb-2">
                                                        <label class="form-label" for="url-{{ $sumber->id }}">Tautan</label>
                                                        <input class="form-control form-control-sm" type="url" id="url-{{ $sumber->id }}" name="url" value="{{ $sumber->url }}" maxlength="2048" required>
                                                    </div>
                                                    <div class="row g-2">
                                                        <div class="col-6">
                                                            <label class="form-label" for="akses-{{ $sumber->id }}">Tanggal akses</label>
                                                            <input class="form-control form-control-sm" type="date" id="akses-{{ $sumber->id }}" name="tanggal_akses" value="{{ $sumber->tanggal_akses?->format('Y-m-d') }}" required>
                                                        </div>
                                                        <div class="col-6">
                                                            <label class="form-label" for="publikasi-{{ $sumber->id }}">Tanggal publikasi</label>
                                                            <input class="form-control form-control-sm" type="date" id="publikasi-{{ $sumber->id }}" name="tanggal_publikasi" value="{{ $sumber->tanggal_publikasi?->format('Y-m-d') }}">
                                                        </div>
                                                    </div>
                                                    <div class="mt-2">
                                                        <label class="form-label" for="status-{{ $sumber->id }}">Status</label>
                                                        <select class="form-select form-select-sm" id="status-{{ $sumber->id }}" name="status">
                                                            <option value="terverifikasi" @selected($sumber->status === 'terverifikasi')>Terverifikasi</option>
                                                            <option value="perlu_verifikasi" @selected($sumber->status === 'perlu_verifikasi')>Perlu verifikasi</option>
                                                        </select>
                                                    </div>
                                                    <div class="mt-2">
                                                        <label class="form-label" for="catatan-{{ $sumber->id }}">Catatan</label>
                                                        <textarea class="form-control form-control-sm" id="catatan-{{ $sumber->id }}" name="catatan" rows="2">{{ $sumber->catatan }}</textarea>
                                                    </div>
                                                    <button class="btn btn-sm btn-primary mt-2" type="submit">Simpan sumber</button>
                                                </form>
                                            </details>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                <details class="admin-details" {{ $mobil->sumberData->isEmpty() ? 'open' : '' }}>
                    <summary>Tambah sumber atribut</summary>
                    <form class="mt-2" method="POST" action="{{ route('admin.mobil.sumber.store', $mobil) }}">
                        @csrf
                        <div class="form-grid">
                            <div>
                                <label class="form-label" for="atribut_baru">Atribut</label>
                                <input class="form-control" type="text" id="atribut_baru" name="atribut" list="atribut-list" maxlength="80" required placeholder="Contoh: harga">
                                <datalist id="atribut-list">
                                    @foreach (['harga', 'jarak_tempuh', 'kapasitas_baterai', 'waktu_pengisian', 'garansi_kendaraan', 'garansi_baterai', 'layanan', 'dimensi'] as $atribut)
                                        <option value="{{ $atribut }}"></option>
                                    @endforeach
                                </datalist>
                            </div>
                            <div>
                                <label class="form-label" for="nilai_baru">Nilai</label>
                                <input class="form-control" type="text" id="nilai_baru" name="nilai" maxlength="2000" required>
                            </div>
                            <div>
                                <label class="form-label" for="nama_baru">Nama sumber</label>
                                <input class="form-control" type="text" id="nama_baru" name="nama_sumber" maxlength="255" required>
                            </div>
                            <div>
                                <label class="form-label" for="url_baru">Tautan sumber</label>
                                <input class="form-control" type="url" id="url_baru" name="url" maxlength="2048" required>
                            </div>
                            <div>
                                <label class="form-label" for="akses_baru">Tanggal akses</label>
                                <input class="form-control" type="date" id="akses_baru" name="tanggal_akses" value="{{ old('tanggal_akses', today()->format('Y-m-d')) }}" required>
                            </div>
                            <div>
                                <label class="form-label" for="publikasi_baru">Tanggal publikasi</label>
                                <input class="form-control" type="date" id="publikasi_baru" name="tanggal_publikasi">
                            </div>
                            <div>
                                <label class="form-label" for="status_baru">Status</label>
                                <select class="form-select" id="status_baru" name="status" required>
                                    <option value="terverifikasi">Terverifikasi</option>
                                    <option value="perlu_verifikasi">Perlu verifikasi</option>
                                </select>
                            </div>
                            <div class="form-span-2">
                                <label class="form-label" for="catatan_baru">Catatan</label>
                                <textarea class="form-control" id="catatan_baru" name="catatan" rows="2" maxlength="2000" placeholder="Perbedaan antar sumber, tanggal publikasi, atau batasan klaim"></textarea>
                            </div>
                        </div>
                        <button class="btn btn-primary mt-3" type="submit">
                            <i class="bi bi-plus-lg" aria-hidden="true"></i>
                            Tambah sumber
                        </button>
                    </form>
                </details>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="admin-card mb-3">
                <div class="admin-card-head">
                    <div>
                        <h2>Ringkasan</h2>
                        <p>Data yang tampil di katalog.</p>
                    </div>
                </div>

                @if ($mobil->gambar_url)
                    <img class="admin-detail-media" src="{{ $mobil->gambar_url }}" alt="{{ $altGambar }}">
                @else
                    <div class="admin-detail-placeholder">
                        <i class="bi bi-image" aria-hidden="true"></i>
                        <span>Belum ada foto. Desain placeholder dipakai di publik.</span>
                    </div>
                @endif

                <table class="spec-table mt-3">
                    <tbody>
                        <tr>
                            <th scope="row">Harga</th>
                            <td>{{ Format::rupiah($mobil->harga) }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Kota & tanggal</th>
                            <td>{{ $mobil->kota_harga ?: 'Belum tersedia' }} &middot; {{ Format::tanggal($mobil->tanggal_harga) }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Jarak</th>
                            <td>
                                {{ $mobil->jarak_label }}
                                @if ($mobil->jarak_alternatif_label)
                                    <span class="d-block text-muted small">{{ $mobil->jarak_alternatif_label }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Baterai</th>
                            <td>{{ $mobil->kapasitas_baterai !== null ? Format::angka($mobil->kapasitas_baterai, 2).' kWh' : 'Belum tersedia' }} &middot; {{ $mobil->tipe_baterai_label }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Motor</th>
                            <td>
                                {{ $mobil->daya_motor_kw !== null ? Format::angka($mobil->daya_motor_kw, 0).' kW' : 'Daya belum tersedia' }}
                                @if ($mobil->tenaga_hp)
                                    &middot; {{ Format::angka($mobil->tenaga_hp) }} HP
                                @endif
                                @if ($mobil->torsi_nm)
                                    &middot; {{ Format::angka($mobil->torsi_nm) }} Nm
                                @endif
                                @if ($mobil->penggerak)
                                    <span class="d-block text-muted small">{{ $mobil->penggerak }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Pengisian DC</th>
                            <td>
                                {{ $mobil->pengisian_dc_label }}
                                @if ($mobil->catatan_pengisian)
                                    <span class="d-block text-muted small">{{ $mobil->catatan_pengisian }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Garansi baterai</th>
                            <td>{{ $mobil->garansi_baterai_label }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Skor layanan</th>
                            <td>{{ $mobil->skor_layanan !== null ? 'Skor '.$mobil->skor_layanan.' dari 5' : 'Belum dinilai' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="admin-card mb-3" id="pemeriksaan">
                <div class="admin-card-head">
                    <div>
                        <h2>Pemeriksaan data</h2>
                        <p>Perbarui freshness, status harga, dan status verifikasi.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.mobil.review', $mobil) }}">
                    @csrf
                    @method('PATCH')

                    <div class="mb-2">
                        <label class="form-label" for="terakhir_diperiksa">Terakhir diperiksa</label>
                        <input class="form-control @error('terakhir_diperiksa') is-invalid @enderror" type="date" id="terakhir_diperiksa" name="terakhir_diperiksa" value="{{ old('terakhir_diperiksa', $mobil->terakhir_diperiksa?->format('Y-m-d') ?? today()->format('Y-m-d')) }}" max="{{ now()->format('Y-m-d') }}" required>
                        @error('terakhir_diperiksa')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-2">
                        <label class="form-label" for="kedaluwarsa_data">Pemeriksaan berikutnya</label>
                        <input class="form-control @error('kedaluwarsa_data') is-invalid @enderror" type="date" id="kedaluwarsa_data" name="kedaluwarsa_data" value="{{ old('kedaluwarsa_data', $mobil->kedaluwarsa_data?->format('Y-m-d')) }}">
                        @error('kedaluwarsa_data')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-2">
                        <label class="form-label" for="review_status">Status verifikasi</label>
                        <select class="form-select @error('status_verifikasi') is-invalid @enderror" id="review_status" name="status_verifikasi" required>
                            <option value="draft" @selected(old('status_verifikasi', $mobil->status_verifikasi) === 'draft')>Draft</option>
                            <option value="terverifikasi" @selected(old('status_verifikasi', $mobil->status_verifikasi) === 'terverifikasi')>Terverifikasi</option>
                        </select>
                        @error('status_verifikasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-2">
                        <label class="form-label" for="review_status_harga">Status harga</label>
                        <select class="form-select @error('status_harga') is-invalid @enderror" id="review_status_harga" name="status_harga" required>
                            <option value="perlu_verifikasi" @selected(old('status_harga', $mobil->status_harga) === 'perlu_verifikasi')>Perlu verifikasi</option>
                            <option value="terverifikasi" @selected(old('status_harga', $mobil->status_harga) === 'terverifikasi')>Terverifikasi</option>
                        </select>
                        @error('status_harga')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label" for="review_tanggal_harga">Tanggal harga</label>
                            <input class="form-control @error('tanggal_harga') is-invalid @enderror" type="date" id="review_tanggal_harga" name="tanggal_harga" value="{{ old('tanggal_harga', $mobil->tanggal_harga?->format('Y-m-d')) }}" max="{{ now()->format('Y-m-d') }}">
                            @error('tanggal_harga')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-6">
                            <label class="form-label" for="review_kota_harga">Kota harga</label>
                            <input class="form-control @error('kota_harga') is-invalid @enderror" type="text" id="review_kota_harga" name="kota_harga" value="{{ old('kota_harga', $mobil->kota_harga) }}" maxlength="80" placeholder="Depok">
                            @error('kota_harga')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mt-2">
                        <label class="form-label" for="review_catatan">Catatan verifikasi</label>
                        <textarea class="form-control @error('catatan_verifikasi') is-invalid @enderror" id="review_catatan" name="catatan_verifikasi" rows="3" maxlength="2000">{{ old('catatan_verifikasi', $mobil->catatan_verifikasi) }}</textarea>
                        @error('catatan_verifikasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <button class="btn btn-primary w-100 mt-3" type="submit" data-loading-label="Menyimpan...">
                        <i class="bi bi-clipboard-check" aria-hidden="true"></i>
                        Simpan pemeriksaan
                    </button>
                    <p class="form-text mb-0 mt-2">Tanggal harga dan kota wajib diisi bila harga dinyatakan terverifikasi.</p>
                </form>
            </div>

            <div class="admin-card mb-3">
                <div class="admin-card-head">
                    <div>
                        <h2>Riwayat harga</h2>
                        <p>{{ $mobil->hargaRiwayats->count() }} catatan.</p>
                    </div>
                </div>

                @if ($mobil->hargaRiwayats->isNotEmpty())
                    <ul class="history-list">
                        @foreach ($mobil->hargaRiwayats as $riwayat)
                            <li>
                                <div class="d-flex justify-content-between gap-2">
                                    <span class="fw-semibold">{{ Format::rupiahJuta($riwayat->harga) }}</span>
                                    <span class="badge {{ $riwayat->status === 'terverifikasi' ? 'badge-verified' : 'badge-warning' }}">{{ $riwayat->status === 'terverifikasi' ? 'Terverifikasi' : 'Perlu verifikasi' }}</span>
                                </div>
                                <span class="d-block text-muted small">
                                    {{ Format::tanggal($riwayat->tanggal) }} &middot; {{ $riwayat->kota ?: 'Kota tidak dicatat' }} &middot;
                                    @if ($riwayat->url_sumber)
                                        <a href="{{ $riwayat->url_sumber }}" target="_blank" rel="noopener noreferrer">{{ $riwayat->sumber }}</a>
                                    @else
                                        {{ $riwayat->sumber }}
                                    @endif
                                </span>
                                @if ($riwayat->catatan)
                                    <span class="d-block text-muted small">{{ $riwayat->catatan }}</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted mb-0 small">Belum ada riwayat harga. Riwayat dicatat saat data harga diperbarui melalui proses verifikasi.</p>
                @endif
            </div>

            <div class="admin-card mb-3">
                <div class="admin-card-head">
                    <div>
                        <h2>Spesifikasi lengkap</h2>
                    </div>
                </div>
                <table class="spec-table">
                    <tbody>
                        <tr>
                            <th scope="row">Dimensi</th>
                            <td>{{ $mobil->dimensi_label ?: 'Informasi belum tersedia' }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Sumbu roda</th>
                            <td>{{ $mobil->jarak_sumbu_mm ? Format::angka($mobil->jarak_sumbu_mm).' mm' : 'Belum tersedia' }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Kursi / bagasi</th>
                            <td>{{ $mobil->kapasitas_kursi ?: '-' }} kursi &middot; {{ $mobil->kapasitas_bagasi_liter ? Format::angka($mobil->kapasitas_bagasi_liter).' L' : 'bagasi belum tersedia' }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Pengisian AC</th>
                            <td>{{ $mobil->waktu_pengisian_ac_jam ? Format::angka($mobil->waktu_pengisian_ac_jam, 1).' jam' : 'Belum tersedia' }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Konektor</th>
                            <td>{{ $mobil->konektor ?: 'Belum tersedia' }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Layanan gratis</th>
                            <td>{{ $mobil->layanan_gratis ?: 'Belum tersedia' }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Bantuan darurat</th>
                            <td>{{ $mobil->bantuan_darurat ?: 'Belum tersedia' }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Fitur utama</th>
                            <td>
                                @if (! empty($mobil->fitur_utama))
                                    <ul class="mb-0 ps-3">
                                        @foreach ($mobil->fitur_utama as $fitur)
                                            <li>{{ $fitur }}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    Belum tersedia
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="admin-card">
                <div class="admin-card-head">
                    <div>
                        <h2>Sumber dan catatan</h2>
                    </div>
                </div>
                <table class="spec-table">
                    <tbody>
                        <tr>
                            <th scope="row">Sumber utama</th>
                            <td>
                                @if ($mobil->sumber_utama_url)
                                    <a href="{{ $mobil->sumber_utama_url }}" target="_blank" rel="noopener noreferrer">{{ $mobil->sumber_utama_nama }}</a>
                                @else
                                    {{ $mobil->sumber_utama_nama }}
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
                            <th scope="row">Berikutnya</th>
                            <td>{{ Format::tanggal($mobil->kedaluwarsa_data) }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Catatan data</th>
                            <td>{{ $mobil->catatan_data ?: 'Tidak ada' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
