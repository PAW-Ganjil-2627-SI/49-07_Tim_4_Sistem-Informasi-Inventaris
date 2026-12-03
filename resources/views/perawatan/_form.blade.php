@php
    $armadaGroups = [
        'Forklift Operasional' => ['fk_1', 'fk_2', 'fk_3', 'fk_4', 'fk_5'],
        'Troli Gudang Hidrolik' => ['tr_1', 'tr_2', 'tr_3', 'tr_4', 'tr_5'],
        'Mobil Pick-up Logistik' => ['pu_1', 'pu_2', 'pu_3', 'pu_4', 'pu_5'],
    ];
@endphp
<div class="form-section-heading"><span class="section-number">01</span><div><h2>Informasi Perawatan</h2><p>Tentukan unit armada dan tanggal jadwal perawatan.</p></div></div>
<div class="form-grid">
    <div class="form-field"><label for="nomor_seri">Nomor Seri Armada <span>*</span></label><select id="nomor_seri" name="nomor_seri" required><option value="">Pilih unit armada...</option>@foreach ($armadaGroups as $group => $units)<optgroup label="{{ $group }}">@foreach ($units as $unit)<option value="{{ $unit }}" @selected(old('nomor_seri', $perawatan->nomor_seri ?? '') === $unit)>{{ $unit }}</option>@endforeach</optgroup>@endforeach</select>@error('nomor_seri')<small class="field-error">{{ $message }}</small>@enderror</div>
    <div class="form-field"><label for="tanggal_perawatan">Tanggal Perawatan <span>*</span></label><input type="date" id="tanggal_perawatan" name="tanggal_perawatan" value="{{ old('tanggal_perawatan', isset($perawatan->tanggal_perawatan) ? $perawatan->tanggal_perawatan->format('Y-m-d') : '') }}" required>@error('tanggal_perawatan')<small class="field-error">{{ $message }}</small>@enderror</div>
</div>
