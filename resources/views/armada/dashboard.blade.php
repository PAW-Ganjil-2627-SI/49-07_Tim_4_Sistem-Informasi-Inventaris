@extends('layouts.app')

@section('title', 'Dashboard Armada')
@section('page_title', 'Dashboard Armada')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">PENGELOLAAN ARMADA</p>
            <h1>Armada Operasional Gudang</h1>
            <p class="page-description">Daftar kategori kendaraan operasional gudang beserta nomor seri unit yang terdaftar.</p>
        </div>
        <a href="{{ route('perawatan.index') }}" class="btn btn-primary">Jadwal Perawatan <span>→</span></a>
    </div>

    <section class="fleet-grid" aria-label="Kategori Armada Operasional">
        <article class="fleet-card">
            <div class="fleet-media"><img src="{{ asset('image/Forklift.png') }}" alt="Forklift operasional"></div>
            <div class="fleet-body">
                <div class="fleet-top">
                    <div class="fleet-title-group">
                        <h2 class="fleet-title">Forklift Operasional</h2>
                        <p class="fleet-subtitle">Kendaraan angkut dan pemindah barang</p>
                    </div>
                    <span class="fleet-count">05 <small>unit</small></span>
                </div>
                <div class="fleet-unit-label">Nomor seri terdaftar</div>
                <div class="fleet-serials">@foreach (range(1, 5) as $unit)<span class="type-pill">fk_{{ $unit }}</span>@endforeach</div>
                <div class="fleet-actions"><a href="{{ route('perawatan.index', ['keyword' => 'fk_']) }}" class="btn btn-primary">Lihat Perawatan <span>→</span></a></div>
            </div>
        </article>
        <article class="fleet-card">
            <div class="fleet-media"><img src="{{ asset('image/Troli.png') }}" alt="Troli gudang hidrolik"></div>
            <div class="fleet-body">
                <div class="fleet-top">
                    <div class="fleet-title-group">
                        <h2 class="fleet-title">Troli Gudang Hidrolik</h2>
                        <p class="fleet-subtitle">Peralatan pemindah barang dalam gudang</p>
                    </div>
                    <span class="fleet-count">05 <small>unit</small></span>
                </div>
                <div class="fleet-unit-label">Nomor seri terdaftar</div>
                <div class="fleet-serials">@foreach (range(1, 5) as $unit)<span class="type-pill">tr_{{ $unit }}</span>@endforeach</div>
                <div class="fleet-actions"><a href="{{ route('perawatan.index', ['keyword' => 'tr_']) }}" class="btn btn-primary">Lihat Perawatan <span>→</span></a></div>
            </div>
        </article>
        <article class="fleet-card">
            <div class="fleet-media"><img src="{{ asset('image/Pickup.png') }}" alt="Mobil pick-up logistik"></div>
            <div class="fleet-body">
                <div class="fleet-top">
                    <div class="fleet-title-group">
                        <h2 class="fleet-title">Mobil Pick-up Logistik</h2>
                        <p class="fleet-subtitle">Kendaraan distribusi dan pengiriman barang</p>
                    </div>
                    <span class="fleet-count">05 <small>unit</small></span>
                </div>
                <div class="fleet-unit-label">Nomor seri terdaftar</div>
                <div class="fleet-serials">@foreach (range(1, 5) as $unit)<span class="type-pill">pu_{{ $unit }}</span>@endforeach</div>
                <div class="fleet-actions"><a href="{{ route('perawatan.index', ['keyword' => 'pu_']) }}" class="btn btn-primary">Lihat Perawatan <span>→</span></a></div>
            </div>
        </article>
    </section>
@endsection
