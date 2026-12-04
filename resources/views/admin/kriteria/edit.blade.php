@extends('layouts.admin')

@section('title', 'Edit '.$kriteria->kode)
@section('page-title', 'Kriteria / Edit')

@section('content')
    <div class="admin-page-head">
        <div>
            <h1>Edit {{ $kriteria->kode }}</h1>
            <p>Perubahan bobot berlaku untuk perhitungan berikutnya. Riwayat tetap memakai snapshot.</p>
        </div>
        <div class="page-actions">
            <a class="btn btn-outline-secondary" href="{{ route('admin.kriteria.index') }}">Kembali</a>
        </div>
    </div>

    <form class="admin-card" method="POST" action="{{ route('admin.kriteria.update', $kriteria) }}" data-loading-form>
        @csrf
        @method('PUT')
        @include('admin.kriteria._form', [
            'kriteria' => $kriteria,
            'tombol' => 'Simpan perubahan',
            'batal' => route('admin.kriteria.index'),
        ])
    </form>
@endsection
