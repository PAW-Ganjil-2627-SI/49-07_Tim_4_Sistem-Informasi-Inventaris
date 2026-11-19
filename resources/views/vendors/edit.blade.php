@extends('layouts.app')

@section('title', 'Edit Vendor')
@section('page_title', 'Edit Vendor')

@section('content')
    <div class="page-heading compact-heading">
        <div><p class="eyebrow">DIREKTORI VENDOR <span>/</span> EDIT</p><h1>Edit Vendor</h1><p class="page-description">Perbarui informasi untuk <strong>{{ $vendor->company_name }}</strong>.</p></div>
        <a href="{{ route('vendors.show', $vendor) }}" class="btn btn-secondary">← Kembali ke Detail</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-error validation-summary"><strong>Perubahan belum dapat disimpan.</strong><span>Periksa kembali kolom yang ditandai. {{ $errors->count() }} kesalahan ditemukan.</span></div>
    @endif

    <form action="{{ route('vendors.update', $vendor) }}" method="POST" class="form-panel">
        @csrf
        @method('PUT')
        @include('vendors._form')
        <div class="form-actions"><a href="{{ route('vendors.show', $vendor) }}" class="btn btn-secondary">Batal</a><button type="submit" class="btn btn-primary">Simpan Perubahan <span>→</span></button></div>
    </form>
@endsection
