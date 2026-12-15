@extends('layout.main')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
@endpush

@section('container')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>Detail Data PO</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('tpo.index') }}">List PO</a></li>
                <li class="breadcrumb-item active">Detail PO</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-md-6 mt-3">
                <label class="form-label">Tipe PO</label>
                <input type="text" class="form-control" value="{{ $tpohdr->potype }}" disabled>
            </div>

            <div class="col-md-6 mt-3">
                <label class="form-label">Nomor PO</label>
                <input type="text" class="form-control" value="{{ $tpohdr->pono }}" disabled>
            </div>

            <div class="col-md-6 mt-3">
                <label class="form-label">Tanggal PO</label>
                <input type="text" class="form-control" value="{{ date('d-m-Y', strtotime($tpohdr->podat)) }}" disabled>
            </div>

            <div class="col-md-6 mt-3">
                <label class="form-label">Supplier</label>
                <input type="text" class="form-control" value="{{ $tpohdr->vendor->supna ?? '' }}" disabled>
            </div>

            <div class="col-md-3 mt-3">
                <label class="form-label">TOP</label>
                <input type="text" class="form-control" value="{{ $tpohdr->topay }}" disabled>
            </div>

            <div class="col-md-6 mt-3">
                <label class="form-label">Deskripsi TOP</label>
                <input type="text" class="form-control" value="{{ $tpohdr->tdesc }}" disabled>
            </div>

            <div class="col-md-3 mt-3">
                <label class="form-label">Freight Cost</label>
                <input type="text" class="form-control" value="{{ formatCurrencyDetail($tpohdr->freight_cost ?? 0, $tpohdr->curco) }}" disabled>
            </div>

            <div class="col-md-6 mt-3">
                <label class="form-label">Currency Code</label>
                <input type="text" class="form-control" value="{{ $tpohdr->curco }}" disabled>
            </div>

            <div class="col-md-6 mt-3">
                <label class="form-label">Kurs</label>
                <input type="text" class="form-control" value="Rp {{ number_format($tpohdr->currency_rate, 2, ',', '.') }}" disabled>
            </div>

            <div class="col-md-6 mt-3">
                <label class="form-label">Dikirim ke</label>
                <input type="text" class="form-control" value="{{ $tpohdr->delco}}" disabled>
            </div>

            <div class="col-md-6 mt-3">
                <label class="form-label">Contact Person</label>
                <input type="text" class="form-control" value="{{ $tpohdr->dconp ?? '' }}" disabled style="background-color: #e9ecef;">
            </div>

            <div class="col-md-6 mt-3">
                <label class="form-label">Delivery Name</label>
                <input type="text" class="form-control" value="{{ $tpohdr->delnm ?? '' }}" disabled style="background-color: #e9ecef;">
            </div>

            <div class="col-md-12 mt-3">
                <label class="form-label">Delivery Address</label>
                <textarea class="form-control" rows="2" disabled style="background-color: #e9ecef;">{{ $tpohdr->dtoa ?? '' }}</textarea>
            </div>

            <div class="col-md-6 mt-3">
                <label class="form-label">Phone</label>
                <input type="text" class="form-control" value="{{ $tpohdr->dphone ?? '' }}" disabled style="background-color: #e9ecef;">
            </div>

            <div class="col-md-6 mt-3">
                <label class="form-label">Fax</label>
                <input type="text" class="form-control" value="{{ $tpohdr->dfax ?? '' }}" disabled style="background-color: #e9ecef;">
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mt-3">
                <label class="form-label">Diskon Global (%)</label>
                <input type="text" class="form-control" value="{{ rtrim(rtrim(number_format($tpohdr->diper ?? 0, 4, '.', ''), '0'), '.') ?: '0' }}%" disabled>
            </div>

            <div class="col-md-4 mt-3">
                <label class="form-label">Diskon Global ({{ $tpohdr->curco }})</label>
                <input type="text" class="form-control" value="{{ formatCurrencyDetail($tpohdr->diamt ?? 0, $tpohdr->curco) }}" disabled>
            </div>

            <div class="col-md-4 mt-3">
                <label class="form-label">Total Net Amount</label>
                <input type="text" class="form-control fw-bold" value="{{ formatCurrencyDetail($tpohdr->gramt ?? 0, $tpohdr->curco) }}" disabled>
            </div>

            <div class="col-md-3 mt-3">
                <label class="form-label">PPN (%)</label>
                <input type="text" class="form-control" value="{{ rtrim(rtrim(number_format($tpohdr->vatax ?? 0, 4, '.', ''), '0'), '.') ?: '0' }}%" disabled>
            </div>

            <div class="col-md-3 mt-3">
                <label class="form-label">PPN ({{ $tpohdr->curco }})</label>
                <input type="text" class="form-control" value="{{ formatCurrencyDetail($tpohdr->txamt ?? 0, $tpohdr->curco) }}" disabled>
            </div>

            <div class="col-md-3 mt-3">
                <label class="form-label">PPH (%)</label>
                <input type="text" class="form-control" value="{{ rtrim(rtrim(number_format($tpohdr->pph ?? 0, 4, '.', ''), '0'), '.') ?: '0' }}%" disabled>
            </div>

            <div class="col-md-3 mt-3">
                <label class="form-label">PPH ({{ $tpohdr->curco }})</label>
                <input type="text" class="form-control" value="{{ formatCurrencyDetail($tpohdr->pphv ?? 0, $tpohdr->curco) }}" disabled>
            </div>

            <div class="col-md-4 mt-3">
                <label class="form-label">Meterai</label>
                <input type="text" class="form-control" value="{{ formatCurrencyDetail($tpohdr->stamp ?? 0, 'IDR') }}" disabled>
            </div>

            <div class="col-md-12 mt-3">
                <label class="form-label">Catatan</label>
                <textarea class="form-control" disabled>{{ $tpohdr->noteh }}</textarea>
            </div>
        </div>

        <hr class="my-4">

        <div class="row">
            <h3 class="my-2">Detail Barang PO</h3>
            <div class="accordion" id="accordionPoBarang">
                @foreach($tpohdr->tpodtl as $i => $d)
                    @php
                        $linePphVal = round(($d->netpr ?? 0) * (($d->pphd ?? 0) / 100), 2);
                    @endphp
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading-{{ $i }}">
                            <button class="accordion-button" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#barang-{{ $i }}"
                                    aria-expanded="{{ $i == 0 ? 'true' : 'false' }}" aria-controls="barang-{{ $i }}">
                                {{ $i+1 }}. {{ $d->opron }} - {{ $d->mpromas->prona ?? '-' }}
                            </button>
                        </h2>
                        <div id="barang-{{ $i }}" class="accordion-collapse collapse show">
                            <div class="accordion-body">
                                <div class="row">
                                    <div class="col-md-6 mt-3">
                                        <label class="form-label">Barang</label>
                                        <input type="text" class="form-control" value="{{ $d->opron }} - {{ $d->mpromas->prona ?? '-' }}" disabled>
                                    </div>
                                    <div class="col-md-6 mt-3">
                                        <label class="form-label">Harga Satuan</label>
                                        <input type="text" class="form-control" value="{{ formatCurrencyDetail($d->price, $tpohdr->curco) }}" disabled>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4 mt-3">
                                        <label class="form-label">Qty</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" value="{{ $d->poqty }}" disabled>
                                            <span class="input-group-text">{{ $d->stdqu ?? ($d->mpromas->stdqu ?? '') }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mt-3">
                                        <label class="form-label">Berat (Kg)</label>
                                        <input type="text" class="form-control" value="{{ $d->berat }}" disabled>
                                    </div>
                                    <div class="col-md-4 mt-3">
                                        <label class="form-label">Net Price (Setelah Diskon)</label>
                                        <input type="text" class="form-control fw-bold" value="{{ formatCurrencyDetail($d->netpr ?? 0, $tpohdr->curco) }}" disabled>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-3 mt-3">
                                        <label class="form-label">Diskon Total Item (%)</label>
                                        <input type="text" class="form-control" value="{{ rtrim(rtrim(number_format($d->odisp ?? 0, 4, '.', ''), '0'), '.') ?: '0' }}%" disabled>
                                    </div>
                                    <div class="col-md-3 mt-3">
                                        <label class="form-label">Diskon Total Item ({{ $tpohdr->curco }})</label>
                                        <input type="text" class="form-control" value="{{ formatCurrencyDetail($d->odisa ?? 0, $tpohdr->curco) }}" disabled>
                                    </div>
                                    <div class="col-md-3 mt-3">
                                        <label class="form-label">PPH (%)</label>
                                        <input type="text" class="form-control" value="{{ rtrim(rtrim(number_format($d->pphd ?? 0, 4, '.', ''), '0'), '.') ?: '0' }}%" disabled>
                                    </div>
                                    <div class="col-md-3 mt-3">
                                        <label class="form-label">PPH ({{ $tpohdr->curco }})</label>
                                        <input type="text" class="form-control" value="{{ formatCurrencyDetail($linePphVal, $tpohdr->curco) }}" disabled>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mt-3">
                                        <label class="form-label">ETD</label>
                                        <input type="text" class="form-control" value="{{ $d->edeld ? date('d-m-Y', strtotime($d->edeld)) : '' }}" disabled>
                                    </div>
                                    <div class="col-md-6 mt-3">
                                        <label class="form-label">ETA</label>
                                        <input type="text" class="form-control" value="{{ $d->earrd ? date('d-m-Y', strtotime($d->earrd)) : '' }}" disabled>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12 mt-3">
                                        <label class="form-label">Catatan</label>
                                        <textarea class="form-control" disabled>{{ $d->noted }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mt-3 d-flex justify-content-between">
            <a href="{{ route('tpo.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </section>
</main>
@endsection
