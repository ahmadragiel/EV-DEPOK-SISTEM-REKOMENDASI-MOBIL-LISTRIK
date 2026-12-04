@extends('layouts.admin')

@section('title', 'Edit subkriteria')
@section('page-title', 'Subkriteria / Edit')

@section('content')
    <div class="admin-page-head">
        <div>
            <h1>Edit subkriteria</h1>
            <p>Perubahan rubrik tidak mengubah nilai penilaian yang sudah tersimpan.</p>
        </div>
        <div class="page-actions">
            <a class="btn btn-outline-secondary" href="{{ route('admin.subkriteria.index') }}">Kembali</a>
        </div>
    </div>

    <form class="admin-card" method="POST" action="{{ route('admin.subkriteria.update', $subkriteria) }}" data-loading-form>
        @csrf
        @method('PUT')
        @include('admin.subkriteria._form', [
            'subkriteria' => $subkriteria,
            'tombol' => 'Simpan perubahan',
            'batal' => route('admin.subkriteria.index'),
        ])
    </form>
@endsection
