@extends('layout.main')

@section('container')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>Edit LCP Calculation</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('lcp_calculation.index') }}">LCP Calculation</a></li>
                <li class="breadcrumb-item active">Edit</li>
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
                <form id="lcpEditForm" action="{{ route('lcp_calculation.update', ['braco' => $ri->braco, 'formc' => $ri->formc, 'rinum' => $ri->rinum]) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Cabang</label>
                            <input type="text" class="form-control" value="{{ $ri->braco }}" disabled style="background-color: #e9ecef;">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Form</label>
                            <input type="text" class="form-control" value="{{ $ri->formc }}" disabled style="background-color: #e9ecef;">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">No. RI</label>
                            <input type="text" class="form-control" value="{{ $ri->rinum }}" disabled style="background-color: #e9ecef;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">BL/AWB No.</label>
                            <input type="text" class="form-control" value="{{ $ri->blnum }}" disabled style="background-color: #e9ecef;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Shipping Line</label>
                            <input type="text" class="form-control" value="{{ $ri->shpln }}" disabled style="background-color: #e9ecef;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Vessel</label>
                            <input type="text" class="form-control" value="{{ $ri->vesel }}" disabled style="background-color: #e9ecef;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Supplier</label>
                            <input type="text" class="form-control" value="{{ $ri->supna }}" disabled style="background-color: #e9ecef;">
                        </div>
                        <div class="col-md-6">
                            <label for="fkdate" class="form-label">LCP Date (mm/dd/yyyy) <span class="text-danger">*</span></label>
                            <input type="date" name="fkdate" id="fkdate" class="form-control" value="{{ old('fkdate', $ri->fkdate) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="frate" class="form-label">LCP Rate <span class="text-danger">*</span></label>
                            <input type="text" name="frate" id="frate" class="form-control" value="{{ old('frate') ?? (($invoices->first()->frate ?? null) !== null ? number_format((float) $invoices->first()->frate, 2, ',', '.') : '') }}" placeholder="Contoh: 15.750,00" required>
                            @error('frate')<span class="text-danger">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="mt-4">
                        <h5>Invoice untuk {{ $ri->formc }}{{ $ri->rinum }}</h5>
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
                        <button type="submit" class="btn btn-primary">Update LCP</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</main>
@endsection

@push('scripts')
<script>
$(function () {
    $('#lcpEditForm').on('submit', function (event) {
        event.preventDefault();
        const form = this;
        Swal.fire({
            title: 'Update LCP?',
            text: 'Tanggal dan kurs akan diperbarui untuk seluruh invoice RI ini.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Update',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) form.submit();
        });
    });
});
</script>
@endpush
