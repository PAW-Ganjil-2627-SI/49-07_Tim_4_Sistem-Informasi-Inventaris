@extends('app')

@section('title', 'Master Data Barang - GudangKu')

@section('content')
    <!-- Page Heading (Sesuai Header Gambar Referensi) -->
    <div class="page-heading">
        <div>
            <p class="eyebrow">PENGELOLAAN INVENTARIS</p>
            <h1>Master Data Barang</h1>
            <p class="page-description">Kelola pencatatan kode, kategori, satuan, dan stok barang operasional gudang.</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn-custom btn-custom-primary" type="button" data-bs-toggle="collapse" data-bs-target="#formTambahBarang" aria-expanded="false" aria-controls="formTambahBarang">
                <span>+</span> Tambah Barang
            </button>
        </div>
    </div>

    <!-- Form Tambah Barang (Collapsible Form Panel) -->
    <div class="collapse mb-4" id="formTambahBarang">
        <form action="{{ route('katalog.store') }}" method="POST" class="form-panel">
            @csrf
            <div class="form-section-heading">
                <span class="section-number">01</span>
                <div>
                    <h2>Tambah Barang Baru</h2>
                    <p>Lengkapi informasi kode, nama barang, kategori, satuan, dan stok awal.</p>
                </div>
            </div>

            <div class="form-grid">
                <div class="form-field">
                    <label for="kode">Kode Barang <span>*</span></label>
                    <input type="text" id="kode" name="kode" value="{{ old('kode') }}" placeholder="Contoh: BRG-001" required>
                    @error('kode')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="nama">Nama Barang <span>*</span></label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama') }}" placeholder="Contoh: Laptop Operasional" required>
                    @error('nama')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="kategori">Kategori <span>*</span></label>
                    <select id="kategori" name="kategori" required>
                        <option value="" disabled selected>Pilih Kategori...</option>
                        <option value="Elektronik">Elektronik</option>
                        <option value="Alat Tulis">Alat Tulis</option>
                        <option value="Bahan Baku">Bahan Baku</option>
                        <option value="Peralatan Gudang">Peralatan Gudang</option>
                    </select>
                    @error('kategori')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="satuan">Satuan <span>*</span></label>
                    <select id="satuan" name="satuan" required>
                        <option value="" disabled selected>Pilih Satuan...</option>
                        <option value="Pcs">Pcs</option>
                        <option value="Unit">Unit</option>
                        <option value="Kg">Kg</option>
                        <option value="Liter">Liter</option>
                        <option value="Box">Box</option>
                    </select>
                    @error('satuan')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-field form-field-full">
                    <label for="stok">Stok Awal <span>*</span></label>
                    <input type="number" id="stok" name="stok" value="{{ old('stok', 0) }}" min="0" placeholder="0" required>
                    @error('stok')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="form-actions">
                <button type="button" class="btn-custom btn-custom-secondary" data-bs-toggle="collapse" data-bs-target="#formTambahBarang">Batal</button>
                <button type="submit" class="btn-custom btn-custom-primary">Simpan Barang <span>→</span></button>
            </div>
        </form>
    </div>

    <!-- Alert Notifikasi Sukses -->
    @if(session('success'))
        <div class="alert-custom alert-custom-success" role="alert">
            <span><strong>Berhasil:</strong> {{ session('success') }}</span>
            <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- 3 Kartu Statistik (Sesuai Baris Tengah Gambar Referensi) -->
    <section class="stats-grid" aria-label="Ringkasan data inventaris">
        <article class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Total Jenis Barang</span>
                <span class="stat-icon icon-blue"><i class="bi bi-grid-fill"></i></span>
            </div>
            <div class="stat-value">{{ $katalogs->count() }}</div>
            <div class="stat-foot">Seluruh item katalog tercatat</div>
        </article>

        <article class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Total Unit Stok</span>
                <span class="stat-icon icon-green"><i class="bi bi-check-lg"></i></span>
            </div>
            <div class="stat-value">{{ number_format($katalogs->sum('stok'), 0, ',', '.') }}</div>
            <div class="stat-foot">Akumulasi stok tersedia di gudang</div>
        </article>

        <article class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Kategori Terdaftar</span>
                <span class="stat-icon icon-orange"><i class="bi bi-tags"></i></span>
            </div>
            <div class="stat-value">{{ $katalogs->pluck('kategori')->unique()->count() }}</div>
            <div class="stat-foot">Klasifikasi kelompok barang aktif</div>
        </article>
    </section>

    <!-- Panel Daftar Inventaris (Sesuai Tabel Bawah Gambar Referensi) -->
    <section class="panel">
        <div class="panel-header">
            <div>
                <h2>Data Inventaris Barang</h2>
                <p>Daftar katalog barang yang tersimpan di database.</p>
            </div>
            <span class="record-count">{{ $katalogs->count() }} data ditemukan</span>
        </div>

        <!-- Filter Bar -->
        <form class="filter-bar" action="{{ route('katalog.index') }}" method="GET">
            <label class="search-box">
                <span aria-hidden="true"><i class="bi bi-search"></i></span>
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari kode atau nama barang (contoh: BRG-001, Laptop)...">
            </label>

            <select class="filter-select" name="kategori" onchange="this.form.submit()" aria-label="Filter kategori">
                <option value="">Semua Kategori</option>
                <option value="Elektronik" {{ request('kategori') == 'Elektronik' ? 'selected' : '' }}>Elektronik</option>
                <option value="Alat Tulis" {{ request('kategori') == 'Alat Tulis' ? 'selected' : '' }}>Alat Tulis</option>
                <option value="Bahan Baku" {{ request('kategori') == 'Bahan Baku' ? 'selected' : '' }}>Bahan Baku</option>
                <option value="Peralatan Gudang" {{ request('kategori') == 'Peralatan Gudang' ? 'selected' : '' }}>Peralatan Gudang</option>
            </select>

            <button type="submit" class="btn-custom btn-custom-secondary">Terapkan</button>

            @if(request('search') || request('kategori'))
                <a href="{{ route('katalog.index') }}" class="clear-filter">Reset</a>
            @endif
        </form>

        <!-- Data Table -->
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 60px;">NO</th>
                        <th>KODE / NAMA BARANG</th>
                        <th>KATEGORI BARANG</th>
                        <th>STOK & SATUAN</th>
                        <th>STATUS STOK</th>
                        <th class="actions-heading">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($katalogs as $index => $row)
                        <tr>
                            <td class="text-muted">{{ $index + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-light border text-secondary" style="width: 36px; height: 36px;">
                                        <i class="bi bi-box-seam"></i>
                                    </span>
                                    <div>
                                        <div class="fw-bold text-dark">{{ $row->nama }}</div>
                                        <div class="text-muted" style="font-size: 0.75rem;">{{ $row->kode }}</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="type-pill">{{ $row->kategori }}</span></td>
                            <td>
                                <div class="fw-semibold text-dark">{{ number_format($row->stok, 0, ',', '.') }} {{ $row->satuan }}</div>
                                <div class="text-muted" style="font-size: 0.75rem;">Satuan: {{ $row->satuan }}</div>
                            </td>
                            <td>
                                @if($row->stok > 0)
                                    <span class="status-pill status-active">
                                        <span class="status-dot"></span> Tersedia
                                    </span>
                                @else
                                    <span class="status-pill status-warning">
                                        <span class="status-dot"></span> Stok Habis
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="table-actions">
                                    <!-- Tombol Edit (Tersedia untuk Admin & Staff) -->
                                    <a class="action-link" href="{{ route('katalog.edit', $row->kode) }}" title="Edit barang">Edit</a>

                                    <!-- Tombol Hapus & Modal (Hanya muncul untuk Admin) -->
                                    @if(auth()->user()->role === 'admin')
                                        <button type="button" class="action-link action-delete" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $row->kode }}">
                                            Hapus
                                        </button>
                                    @endif
                                </div>

                                @if(auth()->user()->role === 'admin')
                                    <!-- Modal Konfirmasi Hapus -->
                                    <div class="modal fade text-start" id="deleteModal{{ $row->kode }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content border-0 shadow rounded-4">
                                                <div class="modal-header border-0 pb-0">
                                                    <h5 class="modal-title fw-bold text-danger">
                                                        <i class="bi bi-exclamation-triangle-fill me-1"></i> Konfirmasi Hapus
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body py-3">
                                                    <p class="mb-0 text-muted">
                                                        Apakah Anda yakin ingin menghapus barang <b>{{ $row->nama }}</b> (Kode: {{ $row->kode }})? Tindakan ini tidak dapat dibatalkan.
                                                    </p>
                                                </div>
                                                <div class="modal-footer border-0 pt-0">
                                                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                                                    <form action="{{ route('katalog.destroy', $row->kode) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger rounded-pill px-4 shadow-sm">Ya, Hapus</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <span class="empty-icon">⌕</span>
                                    <strong>Belum ada data barang yang ditemukan</strong>
                                    <p>Coba ubah kata kunci pencarian atau tambahkan barang baru.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection