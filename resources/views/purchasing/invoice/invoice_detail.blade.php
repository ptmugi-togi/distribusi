@extends('layout.main')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/global.css') }}">
@endpush

@section('container')
@php
    $potyp = $invoice->details->first()->potyp ?? '';
    $potypLabel = match($potyp) {
        'PO' => 'PO - Lokal',
        'PN' => 'PN - Inventaris',
        'PI' => 'PI - Import',
        default => $potyp,
    };

    $prcbaLabel = match($invoice->prcba) {
        'CIF' => 'CIF (COST, INSURANCE & FREIGHT)',
        'CNF' => 'CNF (COST AND FREIGHT)',
        'EXW' => 'EXW (EX WORK PRICE)',
        default => $invoice->prcba,
    };
@endphp

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Detail Invoice</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('invoice.index') }}">List Invoice</a></li>
                <li class="breadcrumb-item active">Detail</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="card p-4 shadow-sm">
            {{-- Header --}}
            <div class="row">
                <div class="col-md-12 mt-2">
                    <label class="form-label">PO Type</label>
                    <input type="text" class="form-control" value="{{ $potypLabel }}" disabled>
                </div>

                <div class="col-md-6 mt-3">
                    <label class="form-label">Supplier</label>
                    <input type="text" class="form-control"
                        value="{{ $invoice->vendor->supno ?? $invoice->supno }} - {{ $invoice->vendor->supna ?? '' }}"
                        disabled>
                </div>

                <div class="col-md-6 mt-3">
                    <label class="form-label">Invoice no.</label>
                    <input type="text" class="form-control" value="{{ $invoice->invno }}" disabled>
                </div>

                <div class="col-md-6 mt-3">
                    <label class="form-label">Invoice Date</label>
                    <input type="text" class="form-control"
                        value="{{ $invoice->invdt ? \Carbon\Carbon::parse($invoice->invdt)->format('d M Y') : '' }}" disabled>
                </div>

                <div class="col-md-6 mt-3">
                    <label class="form-label">Due Date</label>
                    <input type="text" class="form-control"
                        value="{{ $invoice->duedt ? \Carbon\Carbon::parse($invoice->duedt)->format('d M Y') : '' }}" disabled>
                </div>

                @if($potyp === 'PI')
                    <div class="col-md-6 mt-3">
                        <label class="form-label">Receipt Number</label>
                        <input type="text" class="form-control" value="{{ $invoice->rinum ? 'RI' . $invoice->rinum : '' }}" disabled>
                    </div>

                    <div class="col-md-6 mt-3">
                        <label class="form-label">BL / AWB no.</label>
                        <input type="text" class="form-control" value="{{ $invoice->blnum }}" disabled>
                    </div>
                @endif

                <div class="col-md-4 mt-3">
                    <label class="form-label">Price Basis</label>
                    <input type="text" class="form-control" value="{{ $prcbaLabel }}" disabled>
                </div>

                <div class="col-md-4 mt-3">
                    <label class="form-label">Currency Code</label>
                    <input type="text" class="form-control"
                        value="{{ $invoice->curco }}{{ isset($invoice->currency->curna) ? ' (' . $invoice->currency->curna . ')' : '' }}"
                        disabled>
                </div>

                <div class="col-md-4 mt-3">
                    <label class="form-label">Rate</label>
                    <input type="text" class="form-control"
                        value="{{ formatCurrencyDetail($invoice->crate, 'IDR') }}" disabled>
                </div>

                @if($potyp === 'PI')
                    <div class="col-md-6 mt-3">
                        <label class="form-label">Freight</label>
                        <input type="text" class="form-control"
                            value="{{ formatCurrencyDetail($invoice->tfreight, $invoice->curco) }}" disabled>
                    </div>

                    <div class="col-md-6 mt-3">
                        <label class="form-label">Amount</label>
                        <input type="text" class="form-control"
                            value="{{ formatCurrencyDetail($invoice->amount, $invoice->curco) }}" disabled>
                    </div>
                @else
                    <div class="col-md-6 mt-3">
                        <label class="form-label">Tax no.</label>
                        <input type="text" class="form-control" value="{{ $invoice->taxno }}" disabled>
                    </div>

                    <div class="col-md-6 mt-3">
                        <label class="form-label">Amount</label>
                        <input type="text" class="form-control"
                            value="{{ formatCurrencyDetail($invoice->amount, $invoice->curco) }}" disabled>
                    </div>
                @endif
            </div>

            <hr class="my-4">

            {{-- Detail --}}
            <h4 class="mb-3">Invoice Detail</h4>
            <div class="accordion" id="accordionInvoiceDetail">
                @foreach($invoice->details as $i => $detail)
                    <div class="accordion-item border mb-2" id="accordion-item-{{ $i }}">
                        <h2 class="accordion-header" id="heading-{{ $i }}">
                            <button class="accordion-button {{ $i > 0 ? 'collapsed' : '' }}" type="button"
                                data-bs-toggle="collapse" data-bs-target="#detail-{{ $i }}"
                                aria-expanded="{{ $i == 0 ? 'true' : 'false' }}" aria-controls="detail-{{ $i }}">
                                {{ $detail->opron }} - {{ $detail->prona }}
                            </button>
                        </h2>
                        <div id="detail-{{ $i }}" class="accordion-collapse collapse {{ $i == 0 ? 'show' : '' }}"
                            aria-labelledby="heading-{{ $i }}">
                            <div class="accordion-body">
                                <div class="row">
                                    <div class="col-md-6 mt-3">
                                        <label class="form-label">PO No.</label>
                                        <input type="text" class="form-control" value="{{ $detail->pono }}" disabled>
                                    </div>

                                    <div class="col-md-6 mt-3">
                                        <label class="form-label">Product</label>
                                        <input type="text" class="form-control"
                                            value="{{ $detail->opron }} - {{ $detail->prona }}" disabled>
                                    </div>

                                    <div class="col-md-6 mt-3">
                                        <label class="form-label">PO Quantity</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" value="{{ $detail->poqty }}" disabled>
                                            <span class="input-group-text">{{ $detail->stdqt ?: $detail->stdqu }}</span>
                                        </div>
                                    </div>

                                    <div class="col-md-6 mt-3">
                                        <label class="form-label">Invoice Quantity</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" value="{{ $detail->inqty }}" disabled>
                                            <span class="input-group-text">{{ $detail->stdqt ?: $detail->stdqu }}</span>
                                        </div>
                                    </div>

                                    <div class="col-md-4 mt-3">
                                        <label class="form-label">PO Price/unit</label>
                                        <input type="text" class="form-control"
                                            value="{{ formatCurrencyDetail($detail->price, $invoice->curco) }}" disabled>
                                    </div>

                                    <div class="col-md-4 mt-3">
                                        <label class="form-label">Invoice Price/unit</label>
                                        <input type="text" class="form-control"
                                            value="{{ formatCurrencyDetail($detail->inprc, $invoice->curco) }}" disabled>
                                    </div>

                                    <div class="col-md-4 mt-3">
                                        <label class="form-label">Invoice Amount</label>
                                        <input type="text" class="form-control"
                                            value="{{ formatCurrencyDetail($detail->inamt, $invoice->curco) }}" disabled>
                                    </div>

                                    @if($potyp === 'PI')
                                        <div class="col-md-4 mt-3">
                                            <label class="form-label">FOB Charges</label>
                                            <input type="text" class="form-control"
                                                value="{{ formatCurrencyDetail($detail->fobch, $invoice->curco) }}" disabled>
                                        </div>

                                        <div class="col-md-4 mt-3">
                                            <label class="form-label">Freight</label>
                                            <input type="text" class="form-control"
                                                value="{{ formatCurrencyDetail($detail->frcst, $invoice->curco) }}" disabled>
                                        </div>

                                        <div class="col-md-4 mt-3">
                                            <label class="form-label">Insurance</label>
                                            <input type="text" class="form-control"
                                                value="{{ formatCurrencyDetail($detail->incst, $invoice->curco) }}" disabled>
                                        </div>

                                        <div class="col-md-6 mt-3">
                                            <label class="form-label">HS no.</label>
                                            <input type="text" class="form-control" value="{{ $detail->hsn }}{{ !empty($detail->hsn_descr) ? ' - ' . $detail->hsn_descr : '' }}" disabled>
                                        </div>

                                        <div class="col-md-6 mt-3">
                                            <label class="form-label">BM (%)</label>
                                            <input type="text" class="form-control" value="{{ $detail->bm }}" disabled>
                                        </div>
                                    @endif

                                    <div class="col-md-4 mt-3">
                                        <label class="form-label">PPn (%)</label>
                                        <input type="text" class="form-control" value="{{ $detail->ppn }}" disabled>
                                    </div>

                                    <div class="col-md-4 mt-3">
                                        <label class="form-label">PPnBM (%)</label>
                                        <input type="text" class="form-control" value="{{ $detail->ppnbm }}" disabled>
                                    </div>

                                    <div class="col-md-4 mt-3">
                                        <label class="form-label">PPh (%)</label>
                                        <input type="text" class="form-control" value="{{ $detail->pph }}" disabled>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-3">
                <a href="{{ route('invoice.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </section>
</main>
@endsection