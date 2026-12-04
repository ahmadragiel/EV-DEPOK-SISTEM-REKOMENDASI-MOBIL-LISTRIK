@extends('layouts.admin')

@section('title', 'Tambah penilaian')
@section('page-title', 'Penilaian / Tambah')

@section('content')
    <div class="admin-page-head">
        <div>
            <h1>Tambah penilaian</h1>
            <p>Nilai harus sesuai satuan kriteria. Status terverifikasi wajib disertai sumber dan tanggal yang dapat diperiksa.</p>
        </div>
        <div class="page-actions">
            <a class="btn btn-outline-secondary" href="{{ route('admin.penilaian.index') }}">Kembali</a>
        </div>
    </div>

    <form class="admin-card" method="POST" action="{{ route('admin.penilaian.store') }}" data-loading-form>
        @csrf
        @include('admin.penilaian._form', [
            'penilaian' => $penilaian,
            'tombol' => 'Simpan penilaian',
            'batal' => route('admin.penilaian.index'),
        ])
    </form>
@endsection
