@extends('layouts.app')
@section('title', 'Edit Jadwal Perawatan')
@section('page_title', 'Edit Jadwal Perawatan')
@section('content')
    <div class="page-heading compact-heading"><div><p class="eyebrow">PENGELOLAAN ARMADA <span>/</span> EDIT</p><h1>Edit Jadwal Perawatan</h1><p class="page-description">Perbarui jadwal untuk unit {{ $perawatan->nomor_seri }}.</p></div><a href="{{ route('perawatan.index') }}" class="btn btn-secondary">← Kembali</a></div>
    @if ($errors->any())<div class="alert alert-error validation-summary"><strong>Perubahan belum dapat disimpan.</strong><span>Periksa kembali kolom yang ditandai.</span></div>@endif
    <form action="{{ route('perawatan.update', $perawatan->id) }}" method="POST" class="form-panel">@csrf @method('PUT') @include('perawatan._form')<div class="form-actions"><a href="{{ route('perawatan.index') }}" class="btn btn-secondary">Batal</a><button type="submit" class="btn btn-primary">Simpan Perubahan <span>→</span></button></div></form>
@endsection
