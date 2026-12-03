<div class="form-section-heading"><span class="section-number">01</span><div><h2>Informasi Perusahaan</h2><p>Detail dasar vendor dan kategori pemasok.</p></div></div>
<div class="form-grid">
    <div class="form-field"><label for="company_name">Nama Perusahaan <span>*</span></label><input id="company_name" name="company_name" type="text" maxlength="150" value="{{ old('company_name', $vendor->company_name ?? '') }}" placeholder="Contoh: PT Pasti Jaya" required>@error('company_name')<small class="field-error">{{ $message }}</small>@enderror</div>
    <div class="form-field"><label for="supplier_type">Jenis Pemasok <span>*</span></label><input id="supplier_type" name="supplier_type" type="text" maxlength="100" value="{{ old('supplier_type', $vendor->supplier_type ?? '') }}" placeholder="Contoh: Supplier Logistik" required>@error('supplier_type')<small class="field-error">{{ $message }}</small>@enderror</div>
    <div class="form-field"><label for="status">Status Vendor <span>*</span></label><select id="status" name="status" required><option value="Aktif" @selected(old('status', $vendor->status ?? 'Aktif') === 'Aktif')>Aktif</option><option value="Tidak Aktif" @selected(old('status', $vendor->status ?? '') === 'Tidak Aktif')>Tidak Aktif</option></select>@error('status')<small class="field-error">{{ $message }}</small>@enderror</div>
    <div class="form-field"><label for="city">Kota <span>*</span></label><input id="city" name="city" type="text" maxlength="100" value="{{ old('city', $vendor->city ?? '') }}" placeholder="Contoh: Bandung" required>@error('city')<small class="field-error">{{ $message }}</small>@enderror</div>
    <div class="form-field form-field-full"><label for="address">Alamat Lengkap <span>*</span></label><textarea id="address" name="address" rows="3" maxlength="255" placeholder="Masukkan alamat lengkap perusahaan" required>{{ old('address', $vendor->address ?? '') }}</textarea>@error('address')<small class="field-error">{{ $message }}</small>@enderror</div>
</div>

<div class="form-section-heading section-spaced"><span class="section-number">02</span><div><h2>Legalitas dan Dokumen</h2><p>Status administrasi vendor.</p></div></div>
<div class="form-grid">
    <div class="form-field"><label for="legal_status">Status Legalitas <span>*</span></label><input id="legal_status" name="legal_status" type="text" maxlength="100" value="{{ old('legal_status', $vendor->legal_status ?? 'Terdaftar') }}" placeholder="Contoh: Terdaftar" required>@error('legal_status')<small class="field-error">{{ $message }}</small>@enderror</div>
    <div class="form-field"><label for="documents_status">Status Dokumen <span>*</span></label><input id="documents_status" name="documents_status" type="text" maxlength="100" value="{{ old('documents_status', $vendor->documents_status ?? 'Sudah Lengkap') }}" placeholder="Contoh: Sudah Lengkap" required>@error('documents_status')<small class="field-error">{{ $message }}</small>@enderror</div>
</div>

<div class="form-section-heading section-spaced"><span class="section-number">03</span><div><h2>Kontak Penanggung Jawab</h2><p>Informasi PIC yang dapat dihubungi.</p></div></div>
<div class="form-grid">
    <div class="form-field"><label for="pic_name">Nama PIC <span>*</span></label><input id="pic_name" name="pic_name" type="text" maxlength="120" value="{{ old('pic_name', $vendor->pic_name ?? '') }}" placeholder="Nama penanggung jawab" required>@error('pic_name')<small class="field-error">{{ $message }}</small>@enderror</div>
    <div class="form-field"><label for="pic_position">Jabatan PIC <span>*</span></label><input id="pic_position" name="pic_position" type="text" maxlength="120" value="{{ old('pic_position', $vendor->pic_position ?? '') }}" placeholder="Contoh: Procurement Staff" required>@error('pic_position')<small class="field-error">{{ $message }}</small>@enderror</div>
    <div class="form-field form-field-full"><label for="email">Email <span>*</span></label><input id="email" name="email" type="email" maxlength="150" value="{{ old('email', $vendor->email ?? '') }}" placeholder="nama@perusahaan.com" required>@error('email')<small class="field-error">{{ $message }}</small>@enderror</div>
</div>
