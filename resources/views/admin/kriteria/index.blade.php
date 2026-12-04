@extends('layouts.admin')

@section('title', 'Kriteria dan bobot')
@section('page-title', 'Kriteria dan bobot')

@section('content')
    @php use App\Support\Format; @endphp

    <div class="admin-page-head">
        <div>
            <h1>Kriteria dan bobot</h1>
            <p>Bobot aktif harus berjumlah 1,0000. Perubahan bobot langsung memengaruhi perhitungan berikutnya, bukan riwayat yang sudah tersimpan.</p>
        </div>
        <div class="page-actions">
            <a class="btn btn-primary" href="{{ route('admin.kriteria.create') }}">
                <i class="bi bi-plus-lg" aria-hidden="true"></i>
                Tambah kriteria
            </a>
        </div>
    </div>

    @if (! $konfigurasiValid)
        <div class="alert alert-warning" role="alert">
            <div class="d-flex align-items-start gap-2">
                <i class="bi bi-exclamation-triangle-fill mt-1" aria-hidden="true"></i>
                <div>
                    <strong>Total bobot aktif {{ number_format($totalBobot, 4, ',', '.') }}, seharusnya 1,0000.</strong>
                    Perhitungan SAW diblokir sampai total diperbaiki. Sesuaikan bobot di formulir bawah atau aktifkan/nonaktifkan kriteria dengan hati-hati.
                </div>
            </div>
        </div>
    @endif

    @error('kriteria')
        <div class="alert alert-danger" role="alert">{{ $message }}</div>
    @enderror

    <div class="admin-card mb-3">
        <div class="admin-card-head">
            <div>
                <h2>Atur bobot kriteria aktif</h2>
                <p>Gunakan desimal, misalnya 0,30. Total harus tepat 1,0000 dengan toleransi 0,0001.</p>
            </div>
            <span class="badge {{ $konfigurasiValid ? 'badge-verified' : 'badge-warning' }}">Total {{ number_format($totalBobot, 4, ',', '.') }}</span>
        </div>

        @if ($kriteria->where('is_aktif', true)->isNotEmpty())
            <form method="POST" action="{{ route('admin.kriteria.bobot') }}" data-loading-form>
                @csrf
                @method('PUT')

                <div class="table-responsive-ev">
                    <table class="table admin-table mb-0">
                        <caption class="visually-hidden">Formulir bobot kriteria aktif</caption>
                        <thead>
                            <tr>
                                <th scope="col">Kode</th>
                                <th scope="col">Kriteria</th>
                                <th scope="col">Jenis</th>
                                <th scope="col" style="width: 170px;">Bobot</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($kriteria->where('is_aktif', true) as $item)
                                <tr>
                                    <td class="fw-semibold">{{ $item->kode }}</td>
                                    <td>{{ $item->nama_kriteria }}</td>
                                    <td><span class="badge {{ $item->jenis === 'cost' ? 'badge-cost' : 'badge-benefit' }}">{{ $item->jenis_label }}</span></td>
                                    <td>
                                        <label class="visually-hidden" for="bobot-{{ $item->id }}">Bobot {{ $item->kode }}</label>
                                        <input class="form-control @error('bobot.'.$item->id) is-invalid @enderror" type="number" id="bobot-{{ $item->id }}" name="bobot[{{ $item->id }}]" value="{{ old('bobot.'.$item->id, (float) $item->bobot) }}" min="0" max="1" step="0.0001" required>
                                        @error('bobot.'.$item->id)<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th scope="row" colspan="3">Total bobot aktif saat ini</th>
                                <td class="num fw-bold">{{ number_format($totalBobot, 4, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                @error('bobot')
                    <div class="alert alert-danger mt-3 mb-0" role="alert">{{ $message }}</div>
                @enderror

                <div class="form-actions">
                    <button class="btn btn-primary" type="submit" data-loading-label="Menyimpan bobot...">
                        <i class="bi bi-save" aria-hidden="true"></i>
                        Simpan bobot
                    </button>
                </div>
            </form>
        @else
            <p class="text-muted mb-0">Belum ada kriteria aktif. Tambahkan atau aktifkan kriteria terlebih dahulu.</p>
        @endif
    </div>

    <div class="admin-card p-0">
        <div class="admin-card-head p-3 pb-0">
            <div>
                <h2>Semua kriteria</h2>
                <p>Kriteria nonaktif tetap tersimpan agar riwayat dan penilaian lama tidak hilang.</p>
            </div>
        </div>

        @if ($kriteria->isNotEmpty())
            <div class="table-responsive-ev">
                <table class="table admin-table align-middle mb-0">
                    <caption class="visually-hidden">Daftar semua kriteria</caption>
                    <thead>
                        <tr>
                            <th scope="col">Kode</th>
                            <th scope="col">Kriteria</th>
                            <th scope="col">Jenis</th>
                            <th scope="col">Bobot</th>
                            <th scope="col">Penilaian</th>
                            <th scope="col">Subkriteria</th>
                            <th scope="col">Status</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($kriteria as $item)
                            <tr>
                                <td class="fw-semibold">{{ $item->kode }}</td>
                                <td>
                                    <span class="fw-semibold d-block">{{ $item->nama_kriteria }}</span>
                                    <span class="text-muted small">{{ $item->satuan ?: 'tanpa satuan' }}</span>
                                </td>
                                <td><span class="badge {{ $item->jenis === 'cost' ? 'badge-cost' : 'badge-benefit' }}">{{ $item->jenis_label }}</span></td>
                                <td class="num">{{ number_format((float) $item->bobot, 4, ',', '.') }}</td>
                                <td class="num">{{ $item->penilaians_count }}</td>
                                <td class="num">{{ $item->subkriterias_count }}</td>
                                <td>
                                    @if ($item->is_aktif)
                                        <span class="badge badge-verified">Aktif</span>
                                    @else
                                        <span class="badge badge-draft">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="admin-actions">
                                        <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.kriteria.edit', $item) }}">Edit</a>
                                        <form method="POST" action="{{ route('admin.kriteria.toggle', $item) }}" data-confirm="{{ $item->is_aktif ? 'Nonaktifkan '.$item->kode.'? Total bobot aktif harus tetap 1,0000.' : 'Aktifkan '.$item->kode.'? Total bobot aktif harus tetap 1,0000.' }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="btn btn-sm {{ $item->is_aktif ? 'btn-outline-danger' : 'btn-outline-primary' }}" type="submit">{{ $item->is_aktif ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state m-3">
                <div class="empty-icon"><i class="bi bi-sliders" aria-hidden="true"></i></div>
                <h2>Belum ada kriteria</h2>
                <p>Tambahkan minimal satu kriteria agar perhitungan dapat dijalankan. Bobot total harus 1,0000.</p>
                <a class="btn btn-primary" href="{{ route('admin.kriteria.create') }}">Tambah kriteria</a>
            </div>
        @endif
    </div>
@endsection
