@extends('layouts.admin')

@section('title', 'Data mobil')
@section('page-title', 'Data mobil')

@section('content')
    @php use App\Support\Format; @endphp

    <div class="admin-page-head">
        <div>
            <h1>Data mobil</h1>
            <p>Kelola kendaraan, status verifikasi, harga, galeri, dan ketersediaan publik. Tidak ada penghapusan permanen, hanya penonaktifan.</p>
        </div>
        <div class="page-actions">
            <a class="btn btn-outline-primary" href="{{ route('admin.mobil.index', ['status_harga' => 'perlu_verifikasi']) }}">
                <i class="bi bi-exclamation-diamond" aria-hidden="true"></i>
                Harga perlu verifikasi
            </a>
            <a class="btn btn-primary" href="{{ route('admin.mobil.create') }}">
                <i class="bi bi-plus-lg" aria-hidden="true"></i>
                Tambah mobil
            </a>
        </div>
    </div>

    <div class="stat-strip">
        <div class="stat-cell">
            <span class="stat-value">{{ $totalMobil }}</span>
            <span class="stat-label">Total mobil</span>
        </div>
        <div class="stat-cell">
            <span class="stat-value">{{ $totalTerverifikasi }}</span>
            <span class="stat-label">Terverifikasi</span>
        </div>
        <div class="stat-cell">
            <span class="stat-value">{{ $totalDraft }}</span>
            <span class="stat-label">Draft</span>
        </div>
        <div class="stat-cell">
            <span class="stat-value">{{ $totalHargaPerluVerifikasi }}</span>
            <span class="stat-label">Harga perlu verifikasi</span>
        </div>
    </div>

    <form class="filter-panel" method="GET" action="{{ route('admin.mobil.index') }}" role="search" aria-label="Filter data mobil">
        <div class="filter-grid">
            <div class="filter-search">
                <label class="form-label" for="q">Cari</label>
                <input class="form-control" type="search" id="q" name="q" value="{{ request('q') }}" placeholder="Merek, model, varian, kode" maxlength="100">
            </div>
            <div>
                <label class="form-label" for="status">Status verifikasi</label>
                <select class="form-select" id="status" name="status">
                    <option value="">Semua status</option>
                    <option value="draft" @selected(request('status') === 'draft')>Draft</option>
                    <option value="terverifikasi" @selected(request('status') === 'terverifikasi')>Terverifikasi</option>
                </select>
            </div>
            <div>
                <label class="form-label" for="status_harga">Status harga</label>
                <select class="form-select" id="status_harga" name="status_harga">
                    <option value="">Semua harga</option>
                    <option value="terverifikasi" @selected(request('status_harga') === 'terverifikasi')>Terverifikasi</option>
                    <option value="perlu_verifikasi" @selected(request('status_harga') === 'perlu_verifikasi')>Perlu verifikasi</option>
                </select>
            </div>
            <div>
                <label class="form-label" for="aktif">Status aktif</label>
                <select class="form-select" id="aktif" name="aktif">
                    <option value="">Semua</option>
                    <option value="1" @selected(request('aktif') === '1')>Aktif</option>
                    <option value="0" @selected(request('aktif') === '0')>Nonaktif</option>
                </select>
            </div>
            <div>
                <label class="form-label" for="freshness">Kesegaran data</label>
                <select class="form-select" id="freshness" name="freshness">
                    <option value="">Semua data</option>
                    <option value="kedaluwarsa" @selected(request('freshness') === 'kedaluwarsa')>Perlu pemeriksaan ulang</option>
                </select>
            </div>
        </div>
        <div class="filter-actions">
            <button class="btn btn-primary" type="submit"><i class="bi bi-funnel" aria-hidden="true"></i>Terapkan</button>
            <a class="btn btn-outline-secondary" href="{{ route('admin.mobil.index') }}">Reset</a>
            <span class="filter-summary">{{ $mobils->total() }} kendaraan cocok dengan filter.</span>
        </div>
    </form>

    @if ($mobils->isNotEmpty())
        <div class="admin-card p-0">
            <div class="table-responsive-ev">
                <table class="table admin-table align-middle mb-0">
                    <caption class="visually-hidden">Daftar mobil</caption>
                    <thead>
                        <tr>
                            <th scope="col">Kode</th>
                            <th scope="col">Kendaraan</th>
                            <th scope="col">Harga</th>
                            <th scope="col">Status</th>
                            <th scope="col">Galeri</th>
                            <th scope="col">Penilaian</th>
                            <th scope="col">Aktif</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($mobils as $mobil)
                            <tr>
                                <td class="fw-semibold">{{ $mobil->kode_label }}</td>
                                <td>
                                    <a class="fw-semibold" href="{{ route('admin.mobil.show', $mobil) }}">{{ $mobil->nama_lengkap }}</a>
                                    <span class="d-block text-muted small">{{ $mobil->varian }} &middot; {{ $mobil->jarak_label }}</span>
                                </td>
                                <td class="num">
                                    {{ Format::rupiahJuta($mobil->harga) }}
                                    @if ($mobil->status_harga !== 'terverifikasi')
                                        <span class="d-block text-warning small">Belum final</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        @include('partials.badge-mobil', ['mobil' => $mobil])
                                    </div>
                                </td>
                                <td class="num">{{ $mobil->gambars_count }}</td>
                                <td class="num">{{ $mobil->penilaians_count }}</td>
                                <td>
                                    @if ($mobil->is_aktif)
                                        <span class="badge badge-verified">Aktif</span>
                                    @else
                                        <span class="badge badge-draft">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="admin-actions">
                                        <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.mobil.show', $mobil) }}">Detail</a>
                                        <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.mobil.edit', $mobil) }}">Edit</a>
                                        @if ($mobil->is_aktif)
                                            <form method="POST" action="{{ route('admin.mobil.nonaktif', $mobil) }}" data-confirm="Nonaktifkan {{ $mobil->nama_lengkap }}? Data dan riwayat tetap tersimpan.">
                                                @csrf
                                                @method('PATCH')
                                                <button class="btn btn-sm btn-outline-danger" type="submit">Nonaktifkan</button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('admin.mobil.aktifkan', $mobil) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button class="btn btn-sm btn-outline-primary" type="submit">Aktifkan</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">{{ $mobils->links() }}</div>
    @else
        <div class="empty-state">
            <div class="empty-icon"><i class="bi bi-car-front" aria-hidden="true"></i></div>
            <h2>Belum ada mobil yang cocok</h2>
            <p>Ubah filter atau tambahkan kendaraan baru. Gunakan <code>php artisan ev:data-status</code> untuk melihat kesiapan data.</p>
            <div class="d-flex flex-wrap gap-2 justify-content-center">
                <a class="btn btn-primary" href="{{ route('admin.mobil.create') }}">Tambah mobil</a>
                <a class="btn btn-outline-secondary" href="{{ route('admin.mobil.index') }}">Hapus filter</a>
            </div>
        </div>
    @endif
@endsection
