@extends('layouts.admin')

@section('title', 'Tambah kriteria')
@section('page-title', 'Kriteria / Tambah')

@section('content')
    <div class="admin-page-head">
        <div>
            <h1>Tambah kriteria</h1>
            <p>Kriteria baru dapat disimpan sebagai nonaktif bila bobot total belum siap.</p>
        </div>
        <div class="page-actions">
            <a class="btn btn-outline-secondary" href="{{ route('admin.kriteria.index') }}">Kembali</a>
        </div>
    </div>

    <form class="admin-card" method="POST" action="{{ route('admin.kriteria.store') }}" data-loading-form>
        @csrf
        @include('admin.kriteria._form', [
            'kriteria' => $kriteria,
            'tombol' => 'Simpan kriteria baru',
            'batal' => route('admin.kriteria.index'),
        ])
    </form>
@endsection
