@extends('layouts.admin')

@section('title', 'Penilaian')
@section('page-title', 'Penilaian')

@section('content')
    @php use App\Support\Format; @endphp

    <div class="admin-page-head">
        <div>
            <h1>Penilaian</h1>
            <p>Nilai per mobil dan kriteria. Setiap nilai harus memiliki sumber dan status verifikasi yang jelas.</p>
        </div>
        <div class="page-actions">
            <a class="btn btn-primary" href="{{ route('admin.penilaian.create') }}">
                <i class="bi bi-plus-lg" aria-hidden="true"></i>
                Tambah penilaian
            </a>
        </div>
    </div>

    <div class="stat-strip">
        <div class="stat-cell">
            <span class="stat-value">{{ $totalPenilaian }}</span>
            <span class="stat-label">Total penilaian</span>
        </div>
        <div class="stat-cell">
            <span class="stat-value">{{ $totalTerverifikasi }}</span>
            <span class="stat-label">Terverifikasi</span>
        </div>
        <div class="stat-cell">
            <span class="stat-value">{{ $totalBelum }}</span>
            <span class="stat-label">Belum terverifikasi</span>
        </div>
        <div class="stat-cell">
            <span class="stat-value">{{ $kriterias->count() }}</span>
            <span class="stat-label">Kriteria tersedia</span>
        </div>
    </div>

    <form class="filter-panel" method="GET" action="{{ route('admin.penilaian.index') }}">
        <div class="filter-grid">
            <div>
                <label class="form-label" for="mobil_id">Mobil</label>
                <select class="form-select" id="mobil_id" name="mobil_id">
                    <option value="">Semua mobil</option>
                    @foreach ($mobils as $mobil)
                        <option value="{{ $mobil->id }}" @selected((string) request('mobil_id') === (string) $mobil->id)>{{ $mobil->kode_label }} {{ $mobil->nama_lengkap }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label" for="kriteria_id">Kriteria</label>
                <select class="form-select" id="kriteria_id" name="kriteria_id">
                    <option value="">Semua kriteria</option>
                    @foreach ($kriterias as $kriteria)
                        <option value="{{ $kriteria->id }}" @selected((string) request('kriteria_id') === (string) $kriteria->id)>{{ $kriteria->kode }} {{ $kriteria->nama_kriteria }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label" for="status">Status verifikasi</label>
                <select class="form-select" id="status" name="status">
                    <option value="">Semua status</option>
                    <option value="belum_verifikasi" @selected(request('status') === 'belum_verifikasi')>Belum terverifikasi</option>
                    <option value="terverifikasi" @selected(request('status') === 'terverifikasi')>Terverifikasi</option>
                </select>
            </div>
        </div>
        <div class="filter-actions">
            <button class="btn btn-primary" type="submit"><i class="bi bi-funnel" aria-hidden="true"></i>Terapkan</button>
            <a class="btn btn-outline-secondary" href="{{ route('admin.penilaian.index') }}">Reset</a>
            <span class="filter-summary">{{ $penilaians->total() }} penilaian cocok.</span>
        </div>
    </form>

    @if ($penilaians->isNotEmpty())
        <div class="admin-card p-0">
            <div class="table-responsive-ev">
                <table class="table admin-table align-middle mb-0">
                    <caption class="visually-hidden">Daftar penilaian</caption>
                    <thead>
                        <tr>
                            <th scope="col">Mobil</th>
                            <th scope="col">Kriteria</th>
                            <th scope="col">Nilai</th>
                            <th scope="col">Status</th>
                            <th scope="col">Sumber</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($penilaians as $item)
                            <tr>
                                <td>
                                    <span class="fw-semibold d-block">{{ $item->mobil?->nama_lengkap ?? 'Mobil tidak ditemukan' }}</span>
                                    <span class="text-muted small">{{ $item->mobil?->kode_label }}</span>
                                </td>
                                <td>
                                    <span class="fw-semibold">{{ $item->kriteria?->kode }}</span>
                                    <span class="d-block text-muted small">{{ $item->kriteria?->nama_kriteria }}</span>
                                </td>
                                <td class="num">{{ Format::nilaiKriteria($item->kriteria?->kode ?? '', $item->nilai, $item->kriteria?->satuan) }}</td>
                                <td>
                                    @if ($item->status_verifikasi === 'terverifikasi')
                                        <span class="badge badge-verified">Terverifikasi</span>
                                    @else
                                        <span class="badge badge-warning">Belum verifikasi</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="d-block">{{ $item->sumber_data ?: 'Belum dicatat' }}</span>
                                    @if ($item->url_sumber)
                                        <a class="small" href="{{ $item->url_sumber }}" target="_blank" rel="noopener noreferrer">Tautan sumber</a>
                                    @endif
                                </td>
                                <td>
                                    <div class="admin-actions">
                                        <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.penilaian.edit', $item) }}">Edit</a>
                                        <form method="POST" action="{{ route('admin.penilaian.destroy', $item) }}" data-confirm="Hapus penilaian {{ $item->kriteria?->kode }} untuk {{ $item->mobil?->kode_label }}? Snapshot riwayat tidak berubah.">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">{{ $penilaians->links() }}</div>
    @else
        <div class="empty-state">
            <div class="empty-icon"><i class="bi bi-clipboard-data" aria-hidden="true"></i></div>
            <h2>Belum ada penilaian</h2>
            <p>Tambahkan nilai untuk setiap mobil dan kriteria. Tanpa nilai lengkap dan terverifikasi, mobil tidak masuk perhitungan SAW.</p>
            <a class="btn btn-primary" href="{{ route('admin.penilaian.create') }}">Tambah penilaian</a>
        </div>
    @endif
@endsection
