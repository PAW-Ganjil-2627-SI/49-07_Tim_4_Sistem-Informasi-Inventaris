@extends('layouts.app')
@section('title', 'Tambah Jadwal Perawatan')
@section('page_title', 'Tambah Jadwal Perawatan')
@section('content')
    <div class="page-heading compact-heading"><div><p class="eyebrow">PENGELOLAAN ARMADA <span>/</span> TAMBAH</p><h1>Input Perawatan Armada</h1><p class="page-description">Lengkapi unit dan tanggal perawatan.</p></div><a href="{{ route('perawatan.index') }}" class="btn btn-secondary">← Kembali</a></div>
    @if ($errors->any())<div class="alert alert-error validation-summary"><strong>Data belum dapat disimpan.</strong><span>Periksa kembali kolom yang ditandai.</span></div>@endif
    <form action="{{ route('perawatan.store') }}" method="POST" class="form-panel">@csrf @include('perawatan._form')<div class="form-actions"><a href="{{ route('perawatan.index') }}" class="btn btn-secondary">Batal</a><button type="submit" class="btn btn-primary">Simpan Perawatan <span>→</span></button></div></form>
@endsection
