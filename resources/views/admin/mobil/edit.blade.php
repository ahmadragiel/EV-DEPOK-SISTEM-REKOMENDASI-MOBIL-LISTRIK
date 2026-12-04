@extends('layouts.admin')

@section('title', 'Edit '.$mobil->nama_lengkap)
@section('page-title', 'Data mobil / Edit')

@section('content')
    <div class="admin-page-head">
        <div>
            <h1>Edit {{ $mobil->kode_label }}</h1>
            <p>Perubahan pada data induk tidak mengubah snapshot perhitungan yang sudah tersimpan.</p>
        </div>
        <div class="page-actions">
            <a class="btn btn-outline-primary" href="{{ route('admin.mobil.show', $mobil) }}">Lihat detail</a>
            <a class="btn btn-outline-secondary" href="{{ route('admin.mobil.index') }}">Kembali</a>
        </div>
    </div>

    <form class="admin-card" method="POST" action="{{ route('admin.mobil.update', $mobil) }}" data-loading-form>
        @csrf
        @method('PUT')
        @include('admin.mobil._form', [
            'mobil' => $mobil,
            'tombol' => 'Simpan perubahan',
            'batal' => route('admin.mobil.show', $mobil),
        ])
    </form>
@endsection
