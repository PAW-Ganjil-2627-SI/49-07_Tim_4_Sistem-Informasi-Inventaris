@extends('layouts.app')
@section('title', 'Tambah Barang')
@section('page_title', 'Tambah Barang')
@section('content')
    <div class="page-heading compact-heading"><div><p class="eyebrow">KATALOG BARANG <span>/</span> TAMBAH</p><h1>Tambah Barang</h1><p class="page-description">Masukkan identitas dan spesifikasi teknis barang gudang.</p></div><a href="{{ route('katalog.index') }}" class="btn btn-secondary">← Kembali ke Katalog</a></div>
    @if ($errors->any())<div class="alert alert-error validation-summary"><strong>Data belum dapat disimpan.</strong><span>Periksa kembali kolom yang ditandai. {{ $errors->count() }} kesalahan ditemukan.</span></div>@endif
    <form action="{{ route('katalog.store') }}" method="POST" class="form-panel">@csrf @include('katalog._form')<div class="form-actions"><a href="{{ route('katalog.index') }}" class="btn btn-secondary">Batal</a><button type="submit" class="btn btn-primary">Simpan Barang <span>→</span></button></div></form>
@endsection
