@extends('layouts.app')

@section('title', 'Jadwal Perawatan')
@section('page_title', 'Jadwal Perawatan')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">PENGELOLAAN ARMADA</p>
            <h1>Jadwal Perawatan</h1>
            <p class="page-description">Kelola pencatatan nomor seri dan jadwal servis berkala kendaraan operasional gudang.</p>
        </div>
        <div class="heading-actions">
            <a href="{{ route('armada.index') }}" class="btn btn-secondary">← Dashboard Armada</a>
            <a href="{{ route('perawatan.create') }}" class="btn btn-primary"><span class="plus">+</span> Input Perawatan</a>
        </div>
    </div>

    <section class="stats-grid" aria-label="Ringkasan data perawatan">
        <article class="stat-card"><div class="stat-top"><span class="stat-label">Total Jadwal</span><span class="stat-icon icon-blue">▦</span></div><div class="stat-value">{{ number_format($totalData, 0, ',', '.') }}</div><div class="stat-foot">Seluruh data perawatan tercatat</div></article>
        <article class="stat-card"><div class="stat-top"><span class="stat-label">Jadwal Forklift</span><span class="stat-icon icon-green">✓</span></div><div class="stat-value">{{ number_format($jmlFk, 0, ',', '.') }}</div><div class="stat-foot">Nomor seri berawalan fk_</div></article>
        <article class="stat-card"><div class="stat-top"><span class="stat-label">Jadwal Troli & Pick-up</span><span class="stat-icon icon-orange">⚙</span></div><div class="stat-value">{{ number_format($jmlTrPu, 0, ',', '.') }}</div><div class="stat-foot">Nomor seri tr_ dan pu_</div></article>
    </section>

    <section class="panel">
        <div class="panel-header"><div><h2>Data Perawatan Armada</h2><p>Daftar jadwal perawatan yang tersimpan di database.</p></div><span class="record-count">{{ $perawatan->total() }} data ditemukan</span></div>
        <form class="filter-bar" action="{{ route('perawatan.index') }}" method="GET">
            <label class="search-box"><span aria-hidden="true">⌕</span><input type="search" name="keyword" value="{{ $keyword }}" placeholder="Cari nomor seri armada (fk_1, tr_2, pu_1)..."></label>
            <button type="submit" class="btn btn-secondary">Terapkan</button>
            @if ($keyword !== '')<a href="{{ route('perawatan.index') }}" class="clear-filter">Reset</a>@endif
        </form>
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>NO</th><th>NOMOR SERI / ARMADA</th><th>KATEGORI UNIT</th><th>TANGGAL PERAWATAN</th><th>STATUS</th><th class="actions-heading">AKSI</th></tr></thead>
                <tbody>
                    @forelse ($perawatan as $item)
                        @php
                            $prefix = strtolower(substr($item->nomor_seri, 0, 2));
                            $unitName = match ($prefix) { 'tr' => 'Troli Gudang Hidrolik', 'pu' => 'Mobil Pick-up Logistik', default => 'Forklift Operasional' };
                            $date = $item->tanggal_perawatan;
                            $isToday = $date->isToday();
                            $isDone = $date->isPast() && !$isToday;
                        @endphp
                        <tr>
                            <td><span class="muted-text">{{ $perawatan->firstItem() + $loop->index }}</span></td>
                            <td><div class="company-cell"><span class="company-avatar">{{ strtoupper($prefix) }}</span><div><span class="company-name">{{ strtolower($item->nomor_seri) }}</span><span class="company-email">{{ strtoupper(str_replace('_', '-', $item->nomor_seri)) }}</span></div></div></td>
                            <td><span class="type-pill">{{ $unitName }}</span></td>
                            <td><div class="primary-text">{{ $date->format('d M Y') }}</div><div class="muted-text">{{ $date->diffForHumans() }}</div></td>
                            <td>
                                @if ($isToday)<span class="status-pill status-inactive"><span></span>Servis Hari Ini</span>
                                @elseif ($isDone)<span class="status-pill status-active"><span></span>Selesai</span>
                                @else<span class="status-pill status-scheduled"><span></span>Terjadwal</span>@endif
                            </td>
                            <td><div class="table-actions"><a class="action-link" href="{{ route('perawatan.edit', $item->id) }}">Edit</a>@if (auth()->user()->isAdmin())<form action="{{ route('perawatan.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus jadwal perawatan ini?')">@csrf @method('DELETE')<button type="submit" class="action-link action-delete">Hapus</button></form>@endif</div></td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><div class="empty-state"><span class="empty-icon">⌕</span><strong>{{ $keyword !== '' ? 'Data perawatan tidak ditemukan' : 'Belum ada jadwal perawatan' }}</strong><p>{{ $keyword !== '' ? 'Coba ubah kata kunci pencarian atau reset filter.' : 'Tambahkan jadwal perawatan baru untuk armada operasional.' }}</p><a href="{{ route('perawatan.create') }}" class="btn btn-primary btn-small">Input Perawatan</a></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($perawatan->hasPages())
            <div class="pagination-bar"><span>Menampilkan {{ $perawatan->firstItem() }}–{{ $perawatan->lastItem() }} dari {{ $perawatan->total() }} data</span><div class="pagination-controls">
                @if ($perawatan->onFirstPage())<span class="page-button disabled">Sebelumnya</span>@else<a class="page-button" href="{{ $perawatan->previousPageUrl() }}">Sebelumnya</a>@endif
                <span class="page-number">Halaman {{ $perawatan->currentPage() }} / {{ $perawatan->lastPage() }}</span>
                @if ($perawatan->hasMorePages())<a class="page-button" href="{{ $perawatan->nextPageUrl() }}">Berikutnya</a>@else<span class="page-button disabled">Berikutnya</span>@endif
            </div></div>
        @endif
    </section>
@endsection
