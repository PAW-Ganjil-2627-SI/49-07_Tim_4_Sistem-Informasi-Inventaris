@extends('layouts.app')

@section('title', 'Direktori Vendor')
@section('page_title', 'Direktori Vendor')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">PENGELOLAAN PEMASOK</p>
            <h1>Direktori Vendor</h1>
            <p class="page-description">Kelola informasi perusahaan pemasok, status legalitas, dan kontak penanggung jawab.</p>
        </div>
        @can('create', \App\Models\Vendor::class)
            <a href="{{ route('vendors.create') }}" class="btn btn-primary"><span class="plus">+</span> Tambah Vendor</a>
        @endcan
    </div>

    <section class="stats-grid" aria-label="Ringkasan data vendor">
        <article class="stat-card"><div class="stat-top"><span class="stat-label">Total Vendor</span><span class="stat-icon icon-blue">▦</span></div><div class="stat-value">{{ number_format($totalVendors, 0, ',', '.') }}</div><div class="stat-foot">Seluruh data pemasok</div></article>
        <article class="stat-card"><div class="stat-top"><span class="stat-label">Vendor Aktif</span><span class="stat-icon icon-green">✓</span></div><div class="stat-value">{{ number_format($activeVendors, 0, ',', '.') }}</div><div class="stat-foot">Siap menjadi pemasok</div></article>
        <article class="stat-card"><div class="stat-top"><span class="stat-label">Tidak Aktif</span><span class="stat-icon icon-orange">–</span></div><div class="stat-value">{{ number_format($inactiveVendors, 0, ',', '.') }}</div><div class="stat-foot">Tidak aktif saat ini</div></article>
    </section>

    <section class="panel">
        <div class="panel-header">
            <div><h2>Data Vendor</h2><p>Daftar vendor yang tersimpan di database.</p></div>
            <span class="record-count">{{ $vendors->total() }} data ditemukan</span>
        </div>
        <form class="filter-bar" action="{{ route('vendors.index') }}" method="GET">
            <label class="search-box"><span aria-hidden="true">⌕</span><input type="search" name="q" value="{{ $search }}" placeholder="Cari nama vendor, PIC, kota, email..."></label>
            <select class="filter-select" name="status" aria-label="Filter status">
                <option value="">Semua status</option>
                <option value="Aktif" @selected($statusFilter === 'Aktif')>Aktif</option>
                <option value="Tidak Aktif" @selected($statusFilter === 'Tidak Aktif')>Tidak Aktif</option>
            </select>
            <button type="submit" class="btn btn-secondary">Terapkan</button>
            @if ($search !== '' || $statusFilter !== '')
                <a href="{{ route('vendors.index') }}" class="clear-filter">Reset</a>
            @endif
        </form>

        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>PERUSAHAAN</th><th>JENIS PEMASOK</th><th>PENANGGUNG JAWAB</th><th>LOKASI</th><th>STATUS</th><th class="actions-heading">AKSI</th></tr></thead>
                <tbody>
                    @forelse ($vendors as $vendor)
                        <tr>
                            <td><div class="company-cell"><span class="company-avatar">{{ mb_strtoupper(mb_substr($vendor->company_name, 0, 1)) }}</span><div><a class="company-name" href="{{ route('vendors.show', $vendor) }}">{{ $vendor->company_name }}</a><span class="company-email">{{ $vendor->email }}</span></div></div></td>
                            <td><span class="type-pill">{{ $vendor->supplier_type }}</span></td>
                            <td><div class="primary-text">{{ $vendor->pic_name }}</div><div class="muted-text">{{ $vendor->pic_position }}</div></td>
                            <td><div class="primary-text">{{ $vendor->city }}</div><div class="muted-text ellipsis" title="{{ $vendor->address }}">{{ $vendor->address }}</div></td>
                            <td><span class="status-pill {{ $vendor->status === 'Aktif' ? 'status-active' : 'status-inactive' }}"><span></span>{{ $vendor->status }}</span></td>
                            <td>
                                <div class="table-actions">
                                    <a class="action-link" href="{{ route('vendors.show', $vendor) }}" title="Detail vendor">Detail</a>
                                    @can('update', $vendor)
                                        <a class="action-link" href="{{ route('vendors.edit', $vendor) }}" title="Edit vendor">Edit</a>
                                    @endcan
                                    @can('delete', $vendor)
                                        <form action="{{ route('vendors.destroy', $vendor) }}" method="POST" onsubmit="return confirm('Hapus vendor ini? Data yang dihapus tidak dapat dikembalikan.');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="action-link action-delete" type="submit">Hapus</button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><div class="empty-state"><span class="empty-icon">⌕</span><strong>Data vendor tidak ditemukan</strong><p>Coba ubah kata kunci pencarian atau tambahkan vendor baru.</p>@can('create', \App\Models\Vendor::class)
                        <a class="btn btn-primary btn-small" href="{{ route('vendors.create') }}">Tambah Vendor</a>
                        @endcan</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($vendors->hasPages())
            <div class="pagination-bar"><span>Menampilkan {{ $vendors->firstItem() }}–{{ $vendors->lastItem() }} dari {{ $vendors->total() }} data</span><div class="pagination-controls">
                @if ($vendors->onFirstPage()) <span class="page-button disabled">Sebelumnya</span> @else <a class="page-button" href="{{ $vendors->previousPageUrl() }}">Sebelumnya</a> @endif
                <span class="page-number">{{ $vendors->currentPage() }} / {{ $vendors->lastPage() }}</span>
                @if ($vendors->hasMorePages()) <a class="page-button" href="{{ $vendors->nextPageUrl() }}">Berikutnya</a> @else <span class="page-button disabled">Berikutnya</span> @endif
            </div></div>
        @endif
    </section>
@endsection
