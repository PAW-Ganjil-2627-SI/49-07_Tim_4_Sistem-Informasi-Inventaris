@extends('layouts.app')

@section('title', 'Detail Vendor')
@section('page_title', 'Detail Vendor')

@section('content')
    <div class="page-heading compact-heading">
        <div><p class="eyebrow">DIREKTORI VENDOR <span>/</span> DETAIL</p><h1>Detail Vendor</h1><p class="page-description">Informasi lengkap profil pemasok yang dipilih.</p></div>
        <div class="heading-actions">
            <a href="{{ route('vendors.index') }}" class="btn btn-secondary">← Daftar Vendor</a>
            @can('update', $vendor)
                <a href="{{ route('vendors.edit', $vendor) }}" class="btn btn-primary">Edit Vendor</a>
            @endcan
        </div>
    </div>

    <section class="detail-hero panel">
        <span class="detail-avatar">{{ mb_strtoupper(mb_substr($vendor->company_name, 0, 1)) }}</span>
        <div class="detail-company"><p class="eyebrow">PROFIL PERUSAHAAN</p><h2>{{ $vendor->company_name }}</h2><div class="detail-subtitle">{{ $vendor->supplier_type }} <span>•</span> {{ $vendor->city }}</div></div>
        <span class="status-pill {{ $vendor->status === 'Aktif' ? 'status-active' : 'status-inactive' }}"><span></span>{{ $vendor->status }}</span>
    </section>

    <section class="panel detail-panel">
        <div class="panel-header"><div><h2>Informasi Perusahaan</h2><p>Data identitas dan lokasi vendor.</p></div></div>
        <div class="detail-grid">
            <div class="detail-item"><span>Nama Perusahaan</span><strong>{{ $vendor->company_name }}</strong></div>
            <div class="detail-item"><span>Jenis Pemasok</span><strong>{{ $vendor->supplier_type }}</strong></div>
            <div class="detail-item"><span>Kota</span><strong>{{ $vendor->city }}</strong></div>
            <div class="detail-item detail-wide"><span>Alamat Lengkap</span><strong>{{ $vendor->address }}</strong></div>
        </div>
    </section>

    <section class="panel detail-panel">
        <div class="panel-header"><div><h2>Legalitas dan Dokumen</h2><p>Status administrasi vendor.</p></div></div>
        <div class="detail-grid">
            <div class="detail-item"><span>Status Legalitas</span><strong>{{ $vendor->legal_status }}</strong></div>
            <div class="detail-item"><span>Status Dokumen</span><strong>{{ $vendor->documents_status }}</strong></div>
        </div>
    </section>

    <section class="panel detail-panel">
        <div class="panel-header"><div><h2>Kontak Penanggung Jawab</h2><p>Informasi PIC yang dapat dihubungi.</p></div></div>
        <div class="detail-grid">
            <div class="detail-item"><span>Nama PIC</span><strong>{{ $vendor->pic_name }}</strong></div>
            <div class="detail-item"><span>Jabatan PIC</span><strong>{{ $vendor->pic_position }}</strong></div>
            <div class="detail-item"><span>Email</span><strong><a class="email-link" href="mailto:{{ $vendor->email }}">{{ $vendor->email }}</a></strong></div>
            <div class="detail-item"><span>Terdaftar Pada</span><strong>@if ($vendor->created_at){{ \Illuminate\Support\Carbon::parse($vendor->created_at)->format('d M Y, H:i') }}@else—@endif</strong></div>
        </div>
    </section>

    <div class="detail-bottom-actions">
        @can('update', $vendor)
            <a href="{{ route('vendors.edit', $vendor) }}" class="btn btn-primary">Edit Data Vendor</a>
        @endcan
        @can('delete', $vendor)
            <form action="{{ route('vendors.destroy', $vendor) }}" method="POST" onsubmit="return confirm('Hapus vendor ini? Data yang dihapus tidak dapat dikembalikan.');">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger" type="submit">Hapus Vendor</button>
            </form>
        @endcan
    </div>
@endsection
