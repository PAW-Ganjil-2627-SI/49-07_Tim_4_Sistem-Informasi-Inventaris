@extends('app')

@section('title', 'Edit Data Barang')

@section('content')
    <div class="page-heading compact-heading">
        <div>
            <p class="eyebrow">MASTER DATA BARANG <span>/</span> EDIT</p>
            <h1>Edit Master Data Barang</h1>
            <p class="page-description">Perbarui informasi detail untuk barang <strong>{{ $katalog->nama }}</strong>.</p>
        </div>
        <a href="{{ route('katalog.index') }}" class="btn-custom btn-custom-secondary">← Kembali ke Katalog</a>
    </div>

    @if ($errors->any())
        <div class="alert-custom alert-custom-error">
            <strong>Perubahan belum dapat disimpan.</strong>
            <span>Periksa kembali kolom yang ditandai. {{ $errors->count() }} kesalahan ditemukan.</span>
        </div>
    @endif

    <!-- Menggunakan Route update Laravel dengan metode PUT -->
    <form action="{{ route('katalog.update', $katalog->kode) }}" method="POST" class="form-panel">
        @csrf
        @method('PUT')

        <div class="form-section-heading">
            <span class="section-number">01</span>
            <div>
                <h2>Informasi Detail Barang</h2>
                <p>Data identitas, kategori, satuan, dan stok barang di gudang.</p>
            </div>
        </div>

        <div class="form-grid">
            <div class="form-field">
                <label for="kode">Kode Barang <span>*</span></label>
                <input type="text" id="kode" name="kode" value="{{ old('kode', $katalog->kode) }}" required>
                @error('kode')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-field">
                <label for="nama">Nama Barang <span>*</span></label>
                <input type="text" id="nama" name="nama" value="{{ old('nama', $katalog->nama) }}" required>
                @error('nama')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-field">
                <label for="kategori">Kategori <span>*</span></label>
                <select name="kategori" id="kategori" required>
                    <option value="Elektronik" {{ old('kategori', $katalog->kategori) == 'Elektronik' ? 'selected' : '' }}>Elektronik</option>
                    <option value="Alat Tulis" {{ old('kategori', $katalog->kategori) == 'Alat Tulis' ? 'selected' : '' }}>Alat Tulis</option>
                    <option value="Bahan Baku" {{ old('kategori', $katalog->kategori) == 'Bahan Baku' ? 'selected' : '' }}>Bahan Baku</option>
                    <option value="Peralatan Gudang" {{ old('kategori', $katalog->kategori) == 'Peralatan Gudang' ? 'selected' : '' }}>Peralatan Gudang</option>
                </select>
                @error('kategori')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-field">
                <label for="satuan">Satuan <span>*</span></label>
                <select name="satuan" id="satuan" required>
                    <option value="Pcs" {{ old('satuan', $katalog->satuan) == 'Pcs' ? 'selected' : '' }}>Pcs</option>
                    <option value="Unit" {{ old('satuan', $katalog->satuan) == 'Unit' ? 'selected' : '' }}>Unit</option>
                    <option value="Kg" {{ old('satuan', $katalog->satuan) == 'Kg' ? 'selected' : '' }}>Kg</option>
                    <option value="Liter" {{ old('satuan', $katalog->satuan) == 'Liter' ? 'selected' : '' }}>Liter</option>
                    <option value="Box" {{ old('satuan', $katalog->satuan) == 'Box' ? 'selected' : '' }}>Box</option>
                </select>
                @error('satuan')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-field form-field-full">
                <label for="stok">Stok <span>*</span></label>
                <input type="number" id="stok" name="stok" value="{{ old('stok', $katalog->stok) }}" required>
                @error('stok')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('katalog.index') }}" class="btn-custom btn-custom-secondary">Batal</a>
            <button type="submit" class="btn-custom btn-custom-primary">Simpan Perubahan <span>→</span></button>
        </div>
    </form>
@endsection