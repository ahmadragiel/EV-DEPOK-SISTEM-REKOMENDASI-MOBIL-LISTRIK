@extends('layouts.admin')

@section('title', 'Tambah mobil')
@section('page-title', 'Data mobil / Tambah')

@section('content')
    <div class="admin-page-head">
        <div>
            <h1>Tambah mobil</h1>
            <p>Isi data kendaraan, sumber, dan status verifikasi. Data baru dapat disimpan sebagai draft.</p>
        </div>
        <div class="page-actions">
            <a class="btn btn-outline-secondary" href="{{ route('admin.mobil.index') }}">Kembali</a>
        </div>
    </div>

    <form class="admin-card" method="POST" action="{{ route('admin.mobil.store') }}" data-loading-form>
        @csrf
        @include('admin.mobil._form', [
            'mobil' => $mobil,
            'tombol' => 'Simpan mobil baru',
            'batal' => route('admin.mobil.index'),
        ])
    </form>
@endsection
