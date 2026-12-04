@extends('layouts.admin')

@section('title', 'Subkriteria')
@section('page-title', 'Subkriteria')

@section('content')
    <div class="admin-page-head">
        <div>
            <h1>Subkriteria</h1>
            <p>Rubrik membantu pemberian skor, terutama C4 dukungan layanan purna jual. Subkriteria tidak mengubah nilai numerik secara otomatis.</p>
        </div>
        <div class="page-actions">
            <a class="btn btn-primary" href="{{ route('admin.subkriteria.create') }}">
                <i class="bi bi-plus-lg" aria-hidden="true"></i>
                Tambah subkriteria
            </a>
        </div>
    </div>

    <form class="filter-panel" method="GET" action="{{ route('admin.subkriteria.index') }}">
        <div class="form-grid">
            <div>
                <label class="form-label" for="kriteria_id">Filter kriteria</label>
                <select class="form-select" id="kriteria_id" name="kriteria_id">
                    <option value="">Semua kriteria</option>
                    @foreach ($kriteria as $item)
                        <option value="{{ $item->id }}" @selected((string) request('kriteria_id') === (string) $item->id)>{{ $item->kode }} {{ $item->nama_kriteria }}</option>
                    @endforeach
                </select>
            </div>
            <div class="d-flex align-items-end gap-2">
                <button class="btn btn-primary" type="submit">Terapkan</button>
                <a class="btn btn-outline-secondary" href="{{ route('admin.subkriteria.index') }}">Reset</a>
            </div>
        </div>
    </form>

    @if ($subkriteria->isNotEmpty())
        <div class="admin-card p-0">
            <div class="table-responsive-ev">
                <table class="table admin-table align-middle mb-0">
                    <caption class="visually-hidden">Daftar subkriteria</caption>
                    <thead>
                        <tr>
                            <th scope="col">Kriteria</th>
                            <th scope="col">Skor</th>
                            <th scope="col">Deskripsi</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($subkriteria as $item)
                            <tr>
                                <td>
                                    <span class="fw-semibold">{{ $item->kriteria?->kode ?? '-' }}</span>
                                    <span class="d-block text-muted small">{{ $item->kriteria?->nama_kriteria }}</span>
                                </td>
                                <td><span class="rank-badge">{{ $item->skor }}</span></td>
                                <td>{{ $item->deskripsi }}</td>
                                <td>
                                    <div class="admin-actions">
                                        <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.subkriteria.edit', $item) }}">Edit</a>
                                        <form method="POST" action="{{ route('admin.subkriteria.destroy', $item) }}" data-confirm="Hapus subkriteria skor {{ $item->skor }}? Nilai penilaian numerik tidak berubah.">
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

        <div class="mt-3">{{ $subkriteria->links() }}</div>
    @else
        <div class="empty-state">
            <div class="empty-icon"><i class="bi bi-list-check" aria-hidden="true"></i></div>
            <h2>Belum ada subkriteria</h2>
            <p>Tambahkan rubrik skor 1 sampai 5 untuk kriteria yang membutuhkan penilaian bertingkat, misalnya C4.</p>
            <a class="btn btn-primary" href="{{ route('admin.subkriteria.create') }}">Tambah subkriteria</a>
        </div>
    @endif
@endsection
