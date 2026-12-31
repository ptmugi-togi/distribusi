@extends('layout.main')

@section('container')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>Create LCP Calculation</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('lcp_calculation.index') }}">LCP Calculation</a></li>
                <li class="breadcrumb-item active">Create</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        <div class="card">
            <div class="card-body pt-3">
                <form action="{{ route('lcp_calculation.create') }}" method="GET" class="row g-3 align-items-end mb-4">
                    <div class="col-md-6">
                        <label for="ri" class="form-label">Pilih No. RI <span class="text-danger">*</span></label>
                        <select name="ri" id="ri" class="form-select select2" required>
                            <option value="" disabled selected>Pilih RI</option>
                            @foreach($availableRis as $ri)
                                <option value="{{ $ri->ri_key }}" @selected($selectedKey === $ri->ri_key)>
                                    {{ $ri->formc }}{{ $ri->rinum }} — {{ $ri->blnum ?: 'BL/AWB belum diisi' }} — {{ $ri->supna ?: $ri->supno }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-search me-1"></i> Tampilkan RI</button>
                    </div>
                </form>

                @if($selected)
                    <hr>
                    <form id="lcpForm" action="{{ route('lcp_calculation.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="braco" value="{{ $selected->braco }}">
                        <input type="hidden" name="formc" value="{{ $selected->formc }}">
                        <input type="hidden" name="rinum" value="{{ $selected->rinum }}">

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Curco</label>
                                <input type="text" class="form-control" value="{{ $invoices->first()->curco ?? '' }}" disabled>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">BL/AWB No.</label>
                                <input type="text" class="form-control" value="{{ $selected->blnum }}" disabled>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Shipping Line</label>
                                <input type="text" class="form-control" value="{{ $selected->shpln }}" disabled>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Vessel</label>
                                <input type="text" class="form-control" value="{{ $selected->vesel }}" disabled>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Supplier</label>
                                <input type="text" class="form-control" value="{{ $selected->supna }}" disabled>
                            </div>
                            <div class="col-md-6">
                                <label for="fkdate" class="form-label">LCP Date (mm/dd/yyyy) <span class="text-danger">*</span></label>
                                <input type="date" name="fkdate" id="fkdate" class="form-control" value="{{ old('fkdate', $selected->fkdate) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="frate" class="form-label">LCP Rate <span class="text-danger">*</span></label>
                            <input type="text" id="frate_display" class="form-control" inputmode="decimal" autocomplete="off" placeholder="Rp 0,00" required>
                            <input type="hidden" name="frate" id="frate" value="{{ old('frate', ($invoices->first()->frate ?? null) !== null ? number_format((float) $invoices->first()->frate, 2, ',', '') : '') }}">
                                @error('frate')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                        </div>

                        <div class="mt-4">
                            <h5>Invoice untuk {{ $selected->formc }}{{ $selected->rinum }}</h5>
                            @if($invoices->isNotEmpty())
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead><tr><th class="text-center" style="width:70px">No.</th><th>Invoice No.</th></tr></thead>
                                        <tbody>
                                            @foreach($invoices as $index => $invoice)
                                                <tr><td class="text-center">{{ $index + 1 }}</td><td>{{ $invoice->invno }}</td></tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="alert alert-warning mb-0">Tidak ada invoice untuk RI ini.</div>
                            @endif
                        </div>

                        <div class="mt-4 d-flex justify-content-between">
                            <a href="{{ route('lcp_calculation.index') }}" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-primary" @disabled($invoices->isEmpty())>Simpan LCP</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </section>
</main>
@endsection

@push('scripts')
<script>
$(function () {
    const display = document.getElementById('frate_display');
    const hidden = document.getElementById('frate');
    if (!display || !hidden) return;

    function parseRate(value) {
        let clean = String(value ?? '').replace(/[^\d.,-]/g, '').replace(/-/g, '');
        if (!clean) return null;

        if (clean.includes(',') && clean.includes('.')) {
            clean = clean.replace(/\./g, '').replace(',', '.');
        } else if (clean.includes(',')) {
            const lastComma = clean.lastIndexOf(',');
            clean = clean.slice(0, lastComma).replace(/,/g, '') + '.' + clean.slice(lastComma + 1);
        } else if ((clean.match(/\./g) || []).length > 1) {
            const lastDot = clean.lastIndexOf('.');
            clean = clean.slice(0, lastDot).replace(/\./g, '') + '.' + clean.slice(lastDot + 1);
        } else if (clean.includes('.')) {
            const [whole, fraction = ''] = clean.split('.');
            if (fraction.length === 3 && whole.length <= 3) clean = whole + fraction;
        }

        const number = Number(clean);
        return Number.isFinite(number) ? number : null;
    }

    function saveRawValue(value) {
        const number = parseRate(value);
        hidden.value = number === null ? '' : number.toFixed(2).replace('.', ',');
        return number;
    }

    function showRupiah(value) {
        const number = parseRate(value);
        display.value = number === null ? '' : new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }).format(number);
    }

    display.addEventListener('focus', function () {
        const number = parseRate(hidden.value);
        display.value = number === null ? '' : number.toFixed(2).replace('.', ',');
    });

    display.addEventListener('input', function () {
        saveRawValue(display.value);
    });

    display.addEventListener('blur', function () {
        const number = saveRawValue(display.value);
        showRupiah(number === null ? '' : number);
    });

    showRupiah(hidden.value);
});
</script>
<script>
$(function () {
    $('#lcpForm').on('submit', function (event) {
        event.preventDefault();
        const form = this;
        Swal.fire({
            title: 'Simpan LCP?',
            text: 'Tanggal dan kurs LCP akan disimpan untuk seluruh invoice RI ini.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Simpan',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) form.submit();
        });
    });
});
</script>
@endpush
