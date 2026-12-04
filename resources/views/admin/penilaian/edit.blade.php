@extends('layouts.admin')

@section('title', 'Edit penilaian')
@section('page-title', 'Penilaian / Edit')

@section('content')
    <div class="admin-page-head">
        <div>
            <h1>Edit penilaian</h1>
            <p>Perubahan nilai berlaku untuk perhitungan berikutnya. Snapshot riwayat tetap tersimpan.</p>
        </div>
        <div class="page-actions">
            <a class="btn btn-outline-secondary" href="{{ route('admin.penilaian.index') }}">Kembali</a>
        </div>
    </div>

    <form class="admin-card" method="POST" action="{{ route('admin.penilaian.update', $penilaian) }}" data-loading-form>
        @csrf
        @method('PUT')
        @include('admin.penilaian._form', [
            'penilaian' => $penilaian,
            'tombol' => 'Simpan perubahan',
            'batal' => route('admin.penilaian.index'),
        ])
    </form>
@endsection
