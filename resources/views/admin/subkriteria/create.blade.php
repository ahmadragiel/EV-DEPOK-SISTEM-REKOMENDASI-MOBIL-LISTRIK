@extends('layouts.admin')

@section('title', 'Tambah subkriteria')
@section('page-title', 'Subkriteria / Tambah')

@section('content')
    <div class="admin-page-head">
        <div>
            <h1>Tambah subkriteria</h1>
            <p>Rubrik dipakai sebagai acuan pemberian skor, bukan perhitungan otomatis.</p>
        </div>
        <div class="page-actions">
            <a class="btn btn-outline-secondary" href="{{ route('admin.subkriteria.index') }}">Kembali</a>
        </div>
    </div>

    <form class="admin-card" method="POST" action="{{ route('admin.subkriteria.store') }}" data-loading-form>
        @csrf
        @include('admin.subkriteria._form', [
            'subkriteria' => $subkriteria,
            'tombol' => 'Simpan subkriteria',
            'batal' => route('admin.subkriteria.index'),
        ])
    </form>
@endsection
