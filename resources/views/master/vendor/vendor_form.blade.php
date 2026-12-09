@php
    $isEdit = isset($vendor);
    $value = fn ($field, $default = '') => old($field, $vendor->{$field} ?? $default);
@endphp

<div class="row g-3">
    <div class="col-md-4">
        <label for="supno" class="form-label">Kode Vendor <span class="text-danger">*</span></label>
        <input type="text" class="form-control text-uppercase @error('supno') is-invalid @enderror" id="supno" name="supno" maxlength="8" value="{{ $value('supno') }}" {{ $isEdit ? 'readonly' : 'required' }}>
        @error('supno')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="formc" class="form-label">Form Code <span class="text-danger">*</span></label>
        <select class="form-select select2 @error('formc') is-invalid @enderror" id="formc" name="formc" required>
            <option value="" disabled selected>Pilih Form Code</option>
            @foreach(['PO' => 'PO', 'PI' => 'PI'] as $code => $label)
                <option value="{{ $code }}" @selected($value('formc') === $code)>{{ $label }}</option>
            @endforeach
        </select>
        @error('formc')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="title" class="form-label">Title</label>
        <input type="text" class="form-control text-uppercase @error('title') is-invalid @enderror" id="title" name="title" maxlength="10" value="{{ $value('title') }}">
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-8">
        <label for="supna" class="form-label">Nama Vendor <span class="text-danger">*</span></label>
        <input type="text" class="form-control text-uppercase @error('supna') is-invalid @enderror" id="supna" name="supna" maxlength="200" value="{{ $value('supna') }}" required>
        @error('supna')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="vgrp" class="form-label">Grup Vendor <span class="text-danger">*</span></label>
        <select class="form-select select2 @error('vgrp') is-invalid @enderror" id="vgrp" name="vgrp" required>
            <option value="" disabled selected>Pilih Grup</option>
            <option value="L" @selected($value('vgrp') === 'L')>Lokal</option>
            <option value="I" @selected($value('vgrp') === 'I')>Import</option>
        </select>
        @error('vgrp')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="address" class="form-label">Alamat <span class="text-danger">*</span></label>
        <textarea class="form-control text-uppercase @error('address') is-invalid @enderror" id="address" name="address" rows="2" maxlength="255" required>{{ $value('address') }}</textarea>
        @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label for="city" class="form-label">Kota <span class="text-danger">*</span></label>
        <input type="text" class="form-control text-uppercase @error('city') is-invalid @enderror" id="city" name="city" maxlength="50" value="{{ $value('city') }}" required>
        @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label for="post" class="form-label">Kode Pos</label>
        <input type="text" class="form-control @error('post') is-invalid @enderror" id="post" name="post" maxlength="15" value="{{ $value('post') }}">
        @error('post')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="phone" class="form-label">Telepon <span class="text-danger">*</span></label>
        <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" maxlength="50" value="{{ $value('phone') }}" required>
        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="fax" class="form-label">Fax</label>
        <input type="text" class="form-control @error('fax') is-invalid @enderror" id="fax" name="fax" maxlength="50" value="{{ $value('fax') }}">
        @error('fax')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="contact" class="form-label">Kontak <span class="text-danger">*</span></label>
        <input type="text" class="form-control text-uppercase @error('contact') is-invalid @enderror" id="contact" name="contact" maxlength="40" value="{{ $value('contact') }}" required>
        @error('contact')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" maxlength="50" value="{{ $value('email') }}">
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="taxrn" class="form-label">NPWP</label>
        <input type="text" class="form-control @error('taxrn') is-invalid @enderror" id="taxrn" name="taxrn" maxlength="50" value="{{ $value('taxrn') }}">
        @error('taxrn')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="taxas" class="form-label">Status Pajak</label>
        <select class="form-select select2 @error('taxas') is-invalid @enderror" id="taxas" name="taxas">
            <option value="" disabled selected>Tidak ditentukan</option>
            <option value="Y" @selected($value('taxas') === 'Y')>PKP</option>
            <option value="N" @selected($value('taxas') === 'N')>Non PKP</option>
        </select>
        @error('taxas')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="topay" class="form-label">TOP (Hari) <span class="text-danger">*</span></label>
        <input type="number" class="form-control @error('topay') is-invalid @enderror" id="topay" name="topay" min="0" value="{{ $value('topay', 0) }}" required>
        @error('topay')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="dopen" class="form-label">Tanggal Terdaftar (mm/dd/yyyy) <span class="text-danger">*</span></label>
        <input type="date" class="form-control @error('dopen') is-invalid @enderror" id="dopen" name="dopen" value="{{ $value('dopen', now()->toDateString()) }}" required>
        @error('dopen')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="alpse" class="form-label">Kode Alfabet</label>
        <input type="text" class="form-control text-uppercase @error('alpse') is-invalid @enderror" id="alpse" name="alpse" maxlength="20" value="{{ $value('alpse') }}">
        @error('alpse')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="curco" class="form-label">Mata Uang <span class="text-danger">*</span></label>
        <select class="form-select select2 @error('curco') is-invalid @enderror" id="curco" name="curco" required>
            <option value="" disabled selected>Pilih Mata Uang</option>
            @foreach($currencies as $currency)
                <option value="{{ $currency->curco }}" @selected((string) $value('curco') === (string) $currency->curco)>{{ $currency->curco }} - {{ $currency->desc_curco }}</option>
            @endforeach
        </select>
        @error('curco')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="braco" class="form-label">Cabang <span class="text-danger">*</span></label>
        <select class="form-select select2 @error('braco') is-invalid @enderror" id="braco" name="braco" required>
            <option value="" disabled selected>Pilih Cabang</option>
            @foreach($branches as $branch)
                <option value="{{ $branch->braco }}" @selected((string) $value('braco') === (string) $branch->braco)>{{ $branch->braco }} - {{ $branch->brana }}</option>
            @endforeach
        </select>
        @error('braco')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="prpos" class="form-label">Posisi <span class="text-danger">*</span></label>
        <input type="text" class="form-control text-uppercase @error('prpos') is-invalid @enderror" id="prpos" name="prpos" maxlength="1" value="{{ $value('prpos', 'L') }}" required>
        @error('prpos')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('vendor-form');
    if (!form) return;

    form.addEventListener('submit', function (event) {
        event.preventDefault();

        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        const isEdit = {{ Js::from($isEdit) }};
        const vendorCode = form.elements.supno.value;

        Swal.fire({
            title: isEdit ? 'Konfirmasi Update Vendor' : 'Konfirmasi Simpan Vendor',
            text: isEdit
                ? `Simpan perubahan data vendor "${vendorCode}"?`
                : `Simpan data vendor "${vendorCode}"?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#6c757d',
            confirmButtonText: isEdit ? 'Ya, Update' : 'Ya, Simpan',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (!result.isConfirmed) return;

            Swal.fire({
                title: isEdit ? 'Mengupdate...' : 'Menyimpan...',
                text: 'Mohon tunggu sebentar.',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                    HTMLFormElement.prototype.submit.call(form);
                }
            });
        });
    });
});
</script>
@endpush
