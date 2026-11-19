@extends('layouts.app')

@section('title', 'Tambah Vendor')
@section('page_title', 'Tambah Vendor')

@section('content')
    <div class="page-heading compact-heading">
        <div><p class="eyebrow">DIREKTORI VENDOR <span>/</span> TAMBAH</p><h1>Tambah Vendor</h1><p class="page-description">Lengkapi formulir berikut untuk mendaftarkan vendor baru.</p></div>
        <a href="{{ route('vendors.index') }}" class="btn btn-secondary">← Kembali ke Daftar</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-error validation-summary"><strong>Data belum dapat disimpan.</strong><span>Periksa kembali kolom yang ditandai. {{ $errors->count() }} kesalahan ditemukan.</span></div>
    @endif

    <form action="{{ route('vendors.store') }}" method="POST" class="form-panel">
        @csrf
        @include('vendors._form')
        <div class="form-actions"><a href="{{ route('vendors.index') }}" class="btn btn-secondary">Batal</a><button type="submit" class="btn btn-primary">Simpan Vendor <span>→</span></button></div>
    </form>
@endsection
