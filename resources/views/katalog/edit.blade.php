@extends('layouts.app')
@section('title', 'Edit Barang')
@section('page_title', 'Edit Barang')
@section('content')
    <div class="page-heading compact-heading"><div><p class="eyebrow">KATALOG BARANG <span>/</span> EDIT</p><h1>Edit Data Barang</h1><p class="page-description">Perbarui informasi untuk <strong>{{ $katalog->nama }}</strong>.</p></div><a href="{{ route('katalog.show', $katalog->kode) }}" class="btn btn-secondary">← Detail Barang</a></div>
    @if ($errors->any())<div class="alert alert-error validation-summary"><strong>Perubahan belum dapat disimpan.</strong><span>Periksa kembali kolom yang ditandai.</span></div>@endif
    <form action="{{ route('katalog.update', $katalog->kode) }}" method="POST" class="form-panel">@csrf @method('PUT') @php($isEdit = true) @include('katalog._form')<div class="form-actions"><a href="{{ route('katalog.show', $katalog->kode) }}" class="btn btn-secondary">Batal</a><button type="submit" class="btn btn-primary">Simpan Perubahan <span>→</span></button></div></form>
@endsection
