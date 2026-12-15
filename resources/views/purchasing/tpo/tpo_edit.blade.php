@extends('layout.main')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
@endpush

@section('container')
    <main id="main" class="main">
        <div class="pagetitle">
            <h1>Edit Data PO "{{ $tpohdr->pono }}"</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('tpo.index') }}">List PO</a></li>
                    <li class="breadcrumb-item active">Edit PO</li>
                </ol>
            </nav>
        </div>

        <section class="section">
            <form id="form-edit-po" action="{{ route('tpo.update', $tpohdr->pono) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 mt-3">
                        <label class="form-label">Tipe PO</label><span class="text-danger"> *</span>
                        <select id="potype" class="select2 form-control" name="potype" required>
                            <option value="Lokal" {{ old('potype',$tpohdr->potype)=='Lokal'?'selected':'' }}>Lokal</option>
                            <option value="Import" {{ old('potype',$tpohdr->potype)=='Import'?'selected':'' }}>Import</option>
                            <option value="Inventaris" {{ old('potype',$tpohdr->potype)=='Inventaris'?'selected':'' }}>Inventaris</option>
                        </select>
                    </div>

                    <input type="hidden" name="formc" id="formc" value="{{ old('formc', $tpohdr->formc) }}">

                    <div class="col-md-6 mt-3">
                        <label class="form-label">Nomor PO</label><span class="text-danger"> *</span>
                        <input type="text" class="form-control" name="pono" value="{{ old('pono',$tpohdr->pono) }}" readonly>
                    </div>

                    <div class="col-md-6 mt-3">
                        <label class="form-label">Tanggal PO</label><span class="text-danger"> *</span>
                        <input type="date" class="form-control" name="podat" value="{{ old('podat',$tpohdr->podat) }}" required>
                    </div>

                    <div class="col-md-6 mt-3">
                        <label class="form-label">Supplier</label><span class="text-danger"> *</span>
                        <select class="select2 form-control" name="supno" id="supno" style="width: 100%;" required>
                            <option value="" disabled>Pilih Supplier</option>
                            @foreach($vendors as $v)
                                <option value="{{ $v->supno }}" data-topay="{{ $v->topay ?? 0 }}" {{ old('supno',$tpohdr->supno)==$v->supno?'selected':'' }}>
                                    {{ $v->supna }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3 mt-3">
                        <label class="form-label">TOP</label><span class="text-danger"> *</span>
                        <input type="number" class="form-control" name="topay" id="topay" value="{{ old('topay',$tpohdr->topay) }}" required min="0">
                    </div>

                    <div class="col-md-6 mt-3">
                        <label class="form-label">Deskripsi TOP</label>
                        <input type="text" class="form-control" name="tdesc" value="{{ old('tdesc',$tpohdr->tdesc) }}">
                    </div>

                    <div class="col-md-3 mt-3">
                        <label for="freight_cost" class="form-label">Freight Cost</label>
                        <input type="text" class="form-control" id="freight_cost_display" 
                            value="{{ old('freight_cost', $tpohdr->freight_cost ?? '0') }}"
                            placeholder="Cth : 1000000">
                        <input type="hidden" name="freight_cost" id="freight_cost" 
                            value="{{ old('freight_cost', $tpohdr->freight_cost ?? '0') }}">
                    </div>

                    <div class="col-md-6 mt-3">
                        <label class="form-label">Currency Code</label><span class="text-danger"> *</span>
                        <select id="currency" class="select2 form-control" name="curco" required>
                            <option value="" {{ old('curco', $tpohdr->curco) == '' ? 'selected' : '' }} disabled>Silahkan pilih Currency Code</option>
                            <option value="CHF" {{ old('curco', $tpohdr->curco) == 'CHF' ? 'selected' : '' }}>CHF (Franc Swiss)</option>
                            <option value="EUR" {{ old('curco', $tpohdr->curco) == 'EUR' ? 'selected' : '' }}>EUR (Euro)</option>
                            <option value="GBP" {{ old('curco', $tpohdr->curco) == 'GBP' ? 'selected' : '' }}>GBP (Pound Sterling)</option>
                            <option value="IDR" {{ old('curco', $tpohdr->curco) == 'IDR' ? 'selected' : '' }}>IDR (Rupiah Indonesia)</option>
                            <option value="MYR" {{ old('curco', $tpohdr->curco) == 'MYR' ? 'selected' : '' }}>MYR (Ringgit Malaysia)</option>
                            <option value="SGD" {{ old('curco', $tpohdr->curco) == 'SGD' ? 'selected' : '' }}>SGD (Dollar Singapura)</option>
                            <option value="USD" {{ old('curco', $tpohdr->curco) == 'USD' ? 'selected' : '' }}>USD (Dollar Amerika Serikat)</option>
                        </select>
                    </div>

                    <div class="col-md-6 mt-3">
                        <label for="currency_rate" class="form-label" id="currency_rate_label">Kurs (IDR)</label>
                        <input type="text" class="form-control" id="currency_rate_display" value="{{ old('currency_rate', $tpohdr->currency_rate) }}" required>
                        <input type="hidden" class="form-control" name="currency_rate" id="currency_rate" value="{{ old('currency_rate', $tpohdr->currency_rate) }}" required>
                    </div>

                    <div class="col-md-6 mt-3">
                        <label for="delco" class="form-label">Dikirim ke</label>
                        <select class="select2 form-control" name="delco" id="delco" style="width: 100%;" required>
                            <option value="" {{ old('delco', $tpohdr->delco) ? '' : 'selected' }} disabled>Silahkan pilih Kode Penerima</option>
                            @foreach($deliveryBranches as $branch)
                                <option value="{{ $branch->braco }}" data-contact="{{ $branch->contactp }}" data-name="{{ $branch->conam }}" data-address="{{ $branch->address }}" data-phone="{{ $branch->phone }}" data-fax="{{ $branch->faxno }}" {{ old('delco', $tpohdr->delco) == $branch->braco ? 'selected' : '' }}>
                                    {{ $branch->braco }} - {{ $branch->brana }}
                                </option>
                            @endforeach
                        </select>
                        @error('delco')<small class="text-danger">{{ $message }}</small>@enderror
                    </div>
                    <div class="col-md-6 mt-3">
                        <label for="dconp" class="form-label">Contact Person</label>
                        <input type="text" class="form-control" id="dconp" name="dconp" value="{{ old('dconp', $selectedDeliveryBranch->contactp ?? $tpohdr->dconp ?? '') }}" readonly style="background-color: #e9ecef;">
                    </div>
                    <div class="col-md-6 mt-3">
                        <label for="delnm" class="form-label">Delivery Name</label>
                        <input type="text" class="form-control" id="delnm" name="delnm" value="{{ old('delnm', $selectedDeliveryBranch->conam ?? $tpohdr->delnm ?? '') }}" readonly style="background-color: #e9ecef;">
                    </div>
                    <div class="col-md-12 mt-3">
                        <label for="dtoa" class="form-label">Delivery Address</label>
                        <textarea class="form-control" id="dtoa" name="dtoa" rows="2" readonly style="background-color: #e9ecef;">{{ old('dtoa', $selectedDeliveryBranch->address ?? $tpohdr->dtoa ?? '') }}</textarea>
                    </div>
                    <div class="col-md-6 mt-3">
                        <label for="dphone" class="form-label">Phone</label>
                        <input type="text" class="form-control" id="dphone" name="dphone" value="{{ old('dphone', $selectedDeliveryBranch->phone ?? $tpohdr->dphone ?? '') }}" readonly style="background-color: #e9ecef;">
                    </div>
                    <div class="col-md-6 mt-3">
                        <label for="dfax" class="form-label">Fax</label>
                        <input type="text" class="form-control" id="dfax" name="dfax" value="{{ old('dfax', $selectedDeliveryBranch->faxno ?? $tpohdr->dfax ?? '') }}" readonly style="background-color: #e9ecef;">
                    </div>
                    <input type="hidden" name="braco" id="braco" value="{{ old('braco', $tpohdr->braco) }}">
                </div>

                @php
                    $defaultHdiscType = old('hdisc_type', ($tpohdr->diper == 0 && ($tpohdr->diamt ?? 0) > 0) ? 'amount' : 'percent');
                @endphp
                <div class="row">
                    <div class="col-md-3 mt-3">
                        <label for="hdisc_display" class="form-label">Diskon Global</label>
                        <div class="input-group">
                            <select class="form-select" name="hdisc_type" id="hdisc_type" style="max-width: 85px;">
                                <option value="percent" {{ $defaultHdiscType == 'percent' ? 'selected' : '' }}>%</option>
                                <option value="amount" {{ $defaultHdiscType == 'amount' ? 'selected' : '' }} class="curco-label">{{ old('curco', $tpohdr->curco ?? 'IDR') }}</option>
                            </select>
                            <input type="text" class="form-control" id="hdisc_display"
                                value="{{ $defaultHdiscType == 'amount' ? old('diamt', $tpohdr->diamt ?? 0) : old('diper', $tpohdr->diper ?? 0) }}">
                        </div>
                        <input type="hidden" name="diper" id="diper" value="{{ old('diper', $tpohdr->diper ?? 0) }}">
                        <input type="hidden" name="diamt" id="diamt" value="{{ old('diamt', $tpohdr->diamt ?? 0) }}">
                    </div>

                    <div class="col-md-3 mt-3">
                        <label class="form-label">Total Net Amount</label>
                        <input type="text" class="form-control" id="gramt_display" value="{{ old('gramt', $tpohdr->gramt ?? 0) }}" readonly style="background-color: #e9ecef;">
                        <input type="hidden" name="gramt" id="gramt" value="{{ old('gramt', $tpohdr->gramt ?? 0) }}">
                    </div>

                    <div class="col-md-3 mt-3">
                        <label for="vatax" class="form-label">PPN (%)</label>
                        <input type="text" class="form-control" name="vatax" id="vatax" value="{{ old('vatax', $tpohdr->vatax ?? 0) }}" oninput="this.value = this.value.replace(/[^0-9.]/g, '')">
                    </div>

                    <div class="col-md-3 mt-3">
                        <label class="form-label">PPN (Nilai)</label>
                        <input type="text" class="form-control" id="txamt_display" value="{{ old('txamt', $tpohdr->txamt ?? 0) }}" readonly style="background-color: #e9ecef;">
                        <input type="hidden" name="txamt" id="txamt" value="{{ old('txamt', $tpohdr->txamt ?? 0) }}">
                    </div>

                    <div class="col-md-3 mt-3">
                        <label for="pph" class="form-label">PPH (%)</label>
                        <input type="text" class="form-control pph-header" name="pph" id="pph" value="{{ old('pph', $tpohdr->pph ?? 0) }}"
                            oninput="this.value = this.value.replace(/[^0-9.-]/g, '').replace(/(?!^)-/g, '')">
                    </div>

                    <div class="col-md-3 mt-3">
                        <label class="form-label">PPH (Nilai)</label>
                        <input type="text" class="form-control pph-header" id="pphv_display" value="{{ old('pphv', $tpohdr->pphv ?? 0) }}" readonly style="background-color: #e9ecef;">
                        <input type="hidden" name="pphv" id="pphv" value="{{ old('pphv', $tpohdr->pphv ?? 0) }}">
                    </div>

                    <div class="col-md-3 mt-3">
                        <label for="stamp" class="form-label">Meterai</label>
                        <input type="number" class="form-control meterai" name="stamp" id="stamp" value="{{ old('stamp', $tpohdr->stamp ?? 0) }}" min="0">
                    </div>

                    <div class="col-md-12 mt-3">
                        <label class="form-label">Catatan</label>
                        <textarea class="form-control" name="noteh" maxlength="200">{{ old('noteh',$tpohdr->noteh) }}</textarea>
                        <div class="form-text text-danger text-end" style="font-size: 0.7rem;">
                            Maksimal 200 karakter
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <div class="row">
                    <h3 class="my-2">Detail Barang PO</h3>
                    
                    <div id="barang_po">
                        <div class="accordion" id="accordionPoBarang">
                            @foreach($tpohdr->tpodtl as $i => $d)
                            @php
                                $defaultOdiscType = old('odisc_type.'.$i, ($d->odisp == 0 && ($d->odisa ?? 0) > 0) ? 'amount' : 'percent');
                            @endphp
                            <div class="accordion-item" id="accordion-item-{{ $i }}">
                                <input type="hidden" name="idpo[]" value="{{ $d->idpo }}">
                                <h2 class="accordion-header d-flex justify-content-between align-items-center" id="heading-{{ $i }}">
                                    <button class="accordion-button {{ $i>0?'collapsed':'' }}" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#barang-{{ $i }}"
                                            aria-expanded="{{ $i==0?'true':'false' }}" aria-controls="barang-{{ $i }}">
                                        <span id="barang-label-{{ $i }}">
                                            ({{ $d->opron }} - {{ $d->mpromas->prona ?? '' }})
                                        </span>
                                    </button>
                                    @if($i > 0)
                                    <button type="button" class="btn btn-sm btn-danger mx-2" onclick="removeBarang({{ $i }})">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                    @endif
                                </h2>

                                <div id="barang-{{ $i }}" class="accordion-collapse collapse {{ $i==0?'show':'' }}">
                                    <div class="accordion-body">
                                        <div class="row">
                                            <div class="col-md-6 mt-3">
                                                <label class="form-label">Barang</label><span class="text-danger"> *</span>
                                                <select
                                                    class="select2 form-control"
                                                    name="opron[]"
                                                    id="opron-{{ $i }}"
                                                    data-old="{{ $d->opron }}"
                                                    data-old-text="{{ $d->opron }} - {{ $d->mpromas->prona ?? '' }}"
                                                    data-old-stdqu="{{ $d->stdqu }}"
                                                    onchange="updateBarangLabel({{ $i }})"
                                                    required>
                                                </select>
                                                <input type="hidden" name="stdqu[]" id="stdqu-{{ $i }}" value="{{ $d->stdqu }}">
                                            </div>
                                            <div class="col-md-6 mt-3">
                                                <label class="form-label">Harga</label><span class="text-danger"> *</span>
                                                <input type="text" class="form-control" id="price-{{ $i }}" value="{{ old('price.'.$i, $d->price) }}" required>
                                                <input type="hidden" name="price[]" id="priceraw-{{ $i }}" value="{{ old('price.'.$i, $d->price) }}">
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-3 mt-3">
                                                <label class="form-label">Qty</label><span class="text-danger"> *</span>
                                                <div class="input-group">
                                                    <input type="number" class="form-control" name="poqty[]" id="poqty-{{ $i }}"
                                                        value="{{ old('poqty.'.$i, $d->poqty) }}" min="0" required>
                                                    <span class="input-group-text" id="qty-label-{{ $i }}">
                                                        {{ $d->stdqu ?? (optional($products->firstWhere('opron', $d->opron))->stdqu ?? '') }}
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-md-3 mt-3">
                                                <label class="form-label">Berat (Kg)</label>
                                                <input type="text" class="form-control weigh" name="weigh[]" id="weigh-{{ $i }}" value="{{ old('weigh.'.$i, $d->berat) }}" oninput="this.value = this.value.replace(/[^0-9.]/g, '')">
                                            </div>
                                            <div class="col-md-3 mt-3">
                                                <label for="odisc_display-{{ $i }}" class="form-label">Diskon Total Item</label>
                                                <div class="input-group">
                                                    <select class="form-select" name="odisc_type[]" id="odisc_type-{{ $i }}" style="max-width: 85px;">
                                                        <option value="percent" {{ $defaultOdiscType == 'percent' ? 'selected' : '' }}>%</option>
                                                        <option value="amount" {{ $defaultOdiscType == 'amount' ? 'selected' : '' }} class="curco-label">{{ old('curco', $tpohdr->curco ?? 'IDR') }}</option>
                                                    </select>
                                                    <input type="text" class="form-control" id="odisc_display-{{ $i }}"
                                                        value="{{ $defaultOdiscType == 'amount' ? old('odisa.'.$i, $d->odisa ?? 0) : old('odisp.'.$i, $d->odisp ?? 0) }}">
                                                </div>
                                                <input type="hidden" name="odisp[]" id="odisp-{{ $i }}" value="{{ old('odisp.'.$i, $d->odisp ?? 0) }}">
                                                <input type="hidden" name="odisa[]" id="odisa-{{ $i }}" value="{{ old('odisa.'.$i, $d->odisa ?? 0) }}">
                                            </div>
                                            <div class="col-md-3 mt-3">
                                                <label for="pphd-{{ $i }}" class="form-label">PPH (%)</label>
                                                <input type="text" class="form-control pphd" name="pphd[]" id="pphd-{{ $i }}"
                                                    value="{{ old('pphd.'.$i, $d->pphd ?? 0) }}"
                                                    oninput="this.value = this.value.replace(/[^0-9.-]/g, '').replace(/(?!^)-/g, '')">
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mt-3">
                                                <label class="form-label">Tanggal Pengiriman <span class="text-danger">*</span></label>
                                                <input type="date" class="form-control" name="edeld[]" value="{{ old('edeld.'.$i, $d->edeld) }}" required>
                                            </div>
                                            <div class="col-md-6 mt-3">
                                                <label class="form-label">Tanggal Kedatangan</label>
                                                <input type="date" class="form-control" name="earrd[]" value="{{ old('earrd.'.$i, $d->earrd) }}">
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-12 mt-3">
                                                <label class="form-label">Catatan</label>
                                                <textarea class="form-control" name="noted[]" maxlength="200">{{ old('noted.'.$i, $d->noted) }}</textarea>
                                                <div class="form-text text-danger text-end" style="font-size: 0.7rem;">
                                                    Maksimal 200 karakter
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="text-end">
                    <button type="button" class="btn mt-3" style="background-color:#4456f1;color:#fff" onclick="addBarang()">Tambah Barang</button>
                </div>

                <div class="mt-3 d-flex justify-content-between">
                    <a href="{{ route('tpo.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary">Perbaharui Data</button>
                </div>
            </form>
        </section>
    </main>

    @push('scripts')
        {{-- get formc & braco --}}
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const formc = document.getElementById('formc');
                const map = { Lokal: 'PO', Import: 'PI', Inventaris: 'PN' };

                $('#potype').on('change', function () {
                    formc.value = map[this.value] || '';
                });

                function fillDeliveryDetails() {
                    const option = $('#delco option:selected');
                    $('#dconp').val(option.data('contact') || '');
                    $('#delnm').val(option.data('name') || '');
                    $('#dtoa').val(option.data('address') || '');
                    $('#dphone').val(option.data('phone') || '');
                    $('#dfax').val(option.data('fax') || '');
                }

                $('#delco').on('change', fillDeliveryDetails);
                fillDeliveryDetails();
            });
        </script>

        {{-- toggle pphd dari potype --}}
        <script>
            $(document).ready(function () {
                function togglePphd() {
                    const potype = $('#potype').val();
                    if (potype === "Import") {
                        $('.pphd, .pph-header, .weigh, .meterai').prop('disabled', true).val('');
                    } else {
                        $('.pphd, .pph-header, .weigh, .meterai').prop('disabled', false);
                    }
                    if (typeof recalculateAllTotals === 'function') recalculateAllTotals();
                }

                togglePphd();
                $('#potype').on('change', togglePphd);
                window.togglePphd = togglePphd;
            });
        </script>

        {{-- filter supplier + auto fill TOP --}}
        <script>
            $(document).ready(function () {
                const $supno = $('#supno');
                let isInitialLoad = true;

                function loadSuppliers(potype, selectedValue = null) {
                    if (!potype) return;

                    $.ajax({
                        url: `/get-vendors-by-potype/${potype}`,
                        type: 'GET',
                        dataType: 'json',
                        beforeSend: function() {
                            $supno.html('<option value="" disabled selected>Memuat data supplier...</option>');
                        },
                        success: function (response) {
                            if (response.success) {
                                let options = '<option value="" disabled>Silahkan pilih Supplier</option>';
                                $.each(response.data, function (key, vendor) {
                                    let isSelected = (selectedValue && selectedValue == vendor.supno) ? 'selected' : '';
                                    options += `<option value="${vendor.supno}" data-topay="${vendor.topay ?? 0}" ${isSelected}>${vendor.supna}</option>`;
                                });
                                $supno.html(options).trigger('change.select2');
                            }
                        },
                        error: function (xhr) {
                            console.error(xhr.responseText);
                        }
                    });
                }

                $('#potype').on('change', function () {
                    isInitialLoad = false;
                    loadSuppliers($(this).val());
                });

                $supno.on('change', function () {
                    if (isInitialLoad) return;
                    const selectedOption = $(this).find('option:selected');
                    const topay = selectedOption.attr('data-topay');
                    if (topay !== undefined && topay !== '') {
                        $('#topay').val(topay);
                    }
                });

                const currentPotype = $('#potype').val();
                const currentSupno = "{{ old('supno', $tpohdr->supno) }}";
                if (currentPotype) {
                    loadSuppliers(currentPotype, currentSupno);
                }
            });
        </script>

        {{-- get currency rate from curco --}}
        <script>
            $(document).ready(function () {
                $('#currency').on('change', function () {
                    const cur = $(this).val();
                    if (!cur) return;

                    if (cur !== "IDR") {
                        $('#currency_rate_label').html(`Kurs (${cur} to IDR)<span class="text-danger"> *</span>`);
                    } else {
                        $('#currency_rate_label').html(`Kurs (IDR)<span class="text-danger"> *</span>`);
                    }

                    $.ajax({
                        url: `/get-currency-rate/${cur}`,
                        method: 'GET',
                        success: function (response) {
                            if (response.success) {
                                const rate = parseFloat(response.crate);
                                if (!isNaN(rate)) {
                                    $('#currency_rate').val(rate);
                                    $('#currency_rate_display').val(formatCurrency(rate, 'IDR'));
                                }
                            }
                        },
                        error: function (xhr) {
                            console.error(xhr.responseText);
                        }
                    });
                });
            });
        </script>

        {{-- Unified Currency Formatting, Discount, PPN & PPH Calculation --}}
        <script>
            function getLocale(currency) {
                switch(currency) {
                    case "CHF": return "fr-CH";
                    case "EUR": return "de-DE";
                    case "GBP": return "en-GB";
                    case "IDR": return "id-ID";
                    case "MYR": return "ms-MY";
                    case "SGD": return "en-SG";
                    case "USD": return "en-US";
                    case "JPY": return "ja-JP";
                    default: return "id-ID";
                }
            }

            function formatCurrency(value, currency) {
                if (value === "" || value === null || isNaN(value)) return "";
                const cur = currency || "IDR";
                return new Intl.NumberFormat(getLocale(cur), {
                    style: "currency",
                    currency: cur,
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }).format(value);
            }

            function parseRawNumber(str) {
                if (!str) return 0;
                let raw = str.toString().replace(/,/g, ".").replace(/[^\d.]/g, "");
                let parts = raw.split(".");
                let intPart = parts[0] || "0";
                let decPart = parts[1] ? "." + parts[1].slice(0, 4) : "";
                let val = parseFloat(intPart + decPart);
                return isNaN(val) ? 0 : val;
            }

            function attachCurrencyFormatter(displayId, hiddenId, currencySelect, forceCurrency = null) {
                const display = document.getElementById(displayId);
                const hidden = document.getElementById(hiddenId);
                if (!display || !hidden) return;

                display.addEventListener("input", (e) => {
                    let value = parseRawNumber(e.target.value);
                    hidden.value = e.target.value.trim() !== "" ? value : "";
                });

                display.addEventListener("blur", (e) => {
                    if (hidden.value !== "") {
                        e.target.value = formatCurrency(hidden.value, forceCurrency || currencySelect.value);
                    }
                });

                display.addEventListener("focus", (e) => {
                    if (hidden.value !== "") {
                        e.target.value = hidden.value;
                    }
                });

                if (hidden.value !== "") {
                    display.value = formatCurrency(hidden.value, forceCurrency || currencySelect.value);
                }
            }

            function recalculateAllTotals() {
                const isImport = document.getElementById("potype")?.value === "Import";
                let rawSubtotal = 0;

                document.querySelectorAll("[id^=accordion-item-]").forEach((item) => {
                    const index  = item.id.split("-")[2];
                    const price  = parseFloat(document.getElementById(`priceraw-${index}`)?.value) || 0;
                    const qty    = parseFloat(document.getElementById(`poqty-${index}`)?.value) || 0;
                    const weight = parseFloat(document.getElementById(`weigh-${index}`)?.value) || 0;
                    const type   = document.getElementById(`odisc_type-${index}`)?.value || "percent";
                    const odispEl = document.getElementById(`odisp-${index}`);
                    const odisaEl = document.getElementById(`odisa-${index}`);
                    const weightFactor = !isImport && weight > 0 ? weight : 1;
                    const lineGross = price * weightFactor * qty;

                    let odisp = parseFloat(odispEl?.value) || 0;
                    let odisa = parseFloat(odisaEl?.value) || 0;

                    if (type === "percent") {
                        odisp = Math.min(100, Math.max(0, odisp));
                        odisa = parseFloat((lineGross * (odisp / 100)).toFixed(2));
                        if (odispEl) odispEl.value = odisp;
                        if (odisaEl) odisaEl.value = odisa;
                    } else {
                        odisa = Math.max(0, odisa);
                        odisp = lineGross > 0 ? parseFloat(((odisa / lineGross) * 100).toFixed(4)) : 0;
                        if (odisaEl) odisaEl.value = odisa;
                        if (odispEl) odispEl.value = odisp;
                    }

                    const lineNet = Math.max(0, lineGross - odisa);
                    rawSubtotal += lineNet;
                });

                rawSubtotal = parseFloat(rawSubtotal.toFixed(2));

                // Hitung diskon global dari rawSubtotal -> update gramt (Total Net Amount) -> update PPN & PPH
                recalculateHeaderDiscount(rawSubtotal);
            }

            function recalculateHeaderDiscount(passedSubtotal = null) {
                const currency = document.getElementById("currency")?.value || "IDR";
                const isImport = document.getElementById("potype")?.value === "Import";

                let rawSubtotal = passedSubtotal;
                if (rawSubtotal === null) {
                    rawSubtotal = 0;
                    document.querySelectorAll("[id^=accordion-item-]").forEach((item) => {
                        const index  = item.id.split("-")[2];
                        const price  = parseFloat(document.getElementById(`priceraw-${index}`)?.value) || 0;
                        const qty    = parseFloat(document.getElementById(`poqty-${index}`)?.value) || 0;
                        const weight = parseFloat(document.getElementById(`weigh-${index}`)?.value) || 0;
                        const odisa  = parseFloat(document.getElementById(`odisa-${index}`)?.value) || 0;
                        const weightFactor = !isImport && weight > 0 ? weight : 1;
                        const lineNet = Math.max(0, (price * weightFactor * qty) - odisa);
                        rawSubtotal += lineNet;
                    });
                    rawSubtotal = parseFloat(rawSubtotal.toFixed(2));
                }

                const hType   = document.getElementById("hdisc_type")?.value || "percent";
                const diperEl = document.getElementById("diper");
                const diamtEl = document.getElementById("diamt");

                let diper = parseFloat(diperEl?.value) || 0;
                let diamt = parseFloat(diamtEl?.value) || 0;

                if (hType === "percent") {
                    diper = Math.min(100, Math.max(0, diper));
                    diamt = parseFloat((rawSubtotal * (diper / 100)).toFixed(2));
                    if (diperEl) diperEl.value = diper;
                    if (diamtEl) diamtEl.value = diamt;
                } else {
                    diamt = Math.min(rawSubtotal, Math.max(0, diamt));
                    diper = rawSubtotal > 0 ? parseFloat(((diamt / rawSubtotal) * 100).toFixed(4)) : 0;
                    if (diamtEl) diamtEl.value = diamt;
                    if (diperEl) diperEl.value = diper;
                }

                // Total Net Amount (gramt) = Subtotal Item - Diskon Global
                const gramt = parseFloat(Math.max(0, rawSubtotal - diamt).toFixed(2));
                const gramtHidden  = document.getElementById("gramt");
                const gramtDisplay = document.getElementById("gramt_display");
                if (gramtHidden) gramtHidden.value = gramt;
                if (gramtDisplay) gramtDisplay.value = formatCurrency(gramt, currency);

                // Hitung ulang PPN & PPH Header dari Total Net Amount (gramt) yang baru
                recalculateTaxAndPph();
            }

            function recalculateTaxAndPph() {
                const currency = document.getElementById("currency")?.value || "IDR";
                const isImport = document.getElementById("potype")?.value === "Import";
                const gramt    = parseFloat(document.getElementById("gramt")?.value) || 0;

                // PPN Header dari Total Net Amount (gramt)
                const vatax        = parseFloat(document.getElementById("vatax")?.value) || 0;
                const txamt        = parseFloat((gramt * (vatax / 100)).toFixed(2));
                const txamtHidden  = document.getElementById("txamt");
                const txamtDisplay = document.getElementById("txamt_display");
                if (txamtHidden) txamtHidden.value = txamt;
                if (txamtDisplay) txamtDisplay.value = formatCurrency(txamt, currency);

                // PPH Header (pphv) dari Total Net Amount (gramt)
                const pphEl       = document.getElementById("pph");
                const pphRate     = (!isImport && pphEl && !pphEl.disabled) ? (parseFloat(pphEl.value) || 0) : 0;
                let detailPph = 0;
                if (!isImport) {
                    document.querySelectorAll("[id^=accordion-item-]").forEach((item) => {
                        const index = item.id.split("-")[2];
                        const price = parseFloat(document.getElementById(`priceraw-${index}`)?.value) || 0;
                        const qty = parseFloat(document.getElementById(`poqty-${index}`)?.value) || 0;
                        const weight = parseFloat(document.getElementById(`weigh-${index}`)?.value) || 0;
                        const discount = parseFloat(document.getElementById(`odisa-${index}`)?.value) || 0;
                        const pphdInput = document.getElementById(`pphd-${index}`);
                        const pphd = pphdInput && !pphdInput.disabled ? (parseFloat(pphdInput.value) || 0) : 0;
                        const weightFactor = weight > 0 ? weight : 1;
                        const lineNet = Math.max(0, (price * weightFactor * qty) - discount);
                        detailPph += parseFloat((lineNet * (pphd / 100)).toFixed(2));
                    });
                }
                const pphv = isImport ? 0 : parseFloat((detailPph + (gramt * (pphRate / 100))).toFixed(2));
                const pphvHidden  = document.getElementById("pphv");
                const pphvDisplay = document.getElementById("pphv_display");
                if (pphvHidden) pphvHidden.value = pphv;
                if (pphvDisplay) pphvDisplay.value = formatCurrency(pphv, currency);
            }

            function bindDetailEvents(index) {
                const currencySelect = document.getElementById("currency");
                const priceInput = document.getElementById(`price-${index}`);
                const priceHidden = document.getElementById(`priceraw-${index}`);
                const qtyInput = document.getElementById(`poqty-${index}`);
                const weightInput = document.getElementById(`weigh-${index}`);
                const pphdInput = document.getElementById(`pphd-${index}`);
                const discType = document.getElementById(`odisc_type-${index}`);
                const discDisplay = document.getElementById(`odisc_display-${index}`);
                const odispEl = document.getElementById(`odisp-${index}`);
                const odisaEl = document.getElementById(`odisa-${index}`);

                if (priceInput && priceHidden) {
                    priceInput.addEventListener("input", (e) => {
                        priceHidden.value = parseRawNumber(e.target.value);
                        recalculateAllTotals();
                    });
                    priceInput.addEventListener("blur", (e) => {
                        if (priceHidden.value !== "") e.target.value = formatCurrency(priceHidden.value, currencySelect.value);
                    });
                    priceInput.addEventListener("focus", (e) => {
                        if (priceHidden.value !== "") e.target.value = priceHidden.value;
                    });
                    if (priceHidden.value !== "") {
                        priceInput.value = formatCurrency(priceHidden.value, currencySelect.value);
                    }
                }

                if (qtyInput) {
                    qtyInput.addEventListener("input", recalculateAllTotals);
                }

                if (weightInput) {
                    weightInput.addEventListener("input", recalculateAllTotals);
                }

                if (pphdInput) {
                    pphdInput.addEventListener("input", recalculateAllTotals);
                }

                if (discDisplay && discType) {
                    discDisplay.addEventListener("input", (e) => {
                        const val = parseRawNumber(e.target.value);
                        if (discType.value === "percent") {
                            odispEl.value = val;
                        } else {
                            odisaEl.value = val;
                        }
                        recalculateAllTotals();
                    });

                    discDisplay.addEventListener("blur", (e) => {
                        if (discType.value === "amount") {
                            const val = parseFloat(odisaEl.value) || 0;
                            e.target.value = val > 0 ? formatCurrency(val, currencySelect.value) : "0";
                        } else {
                            e.target.value = parseFloat(odispEl.value) || 0;
                        }
                    });

                    discDisplay.addEventListener("focus", (e) => {
                        if (discType.value === "amount") {
                            const val = parseFloat(odisaEl.value) || 0;
                            e.target.value = val > 0 ? val : "";
                        } else {
                            const val = parseFloat(odispEl.value) || 0;
                            e.target.value = val > 0 ? val : "";
                        }
                    });

                    discType.addEventListener("change", () => {
                        if (discType.value === "percent") {
                            discDisplay.value = parseFloat(odispEl.value) || 0;
                        } else {
                            const val = parseFloat(odisaEl.value) || 0;
                            discDisplay.value = val > 0 ? formatCurrency(val, currencySelect.value) : "0";
                        }
                        recalculateAllTotals();
                    });

                    if (discType.value === "amount" && parseFloat(odisaEl.value) > 0) {
                        discDisplay.value = formatCurrency(odisaEl.value, currencySelect.value);
                    }
                }
            }

            document.addEventListener("DOMContentLoaded", () => {
                const currencySelect = document.getElementById("currency");

                attachCurrencyFormatter("freight_cost_display", "freight_cost", currencySelect);
                attachCurrencyFormatter("currency_rate_display", "currency_rate", currencySelect, "IDR");

                document.querySelectorAll("[id^=accordion-item-]").forEach((item) => {
                    const index = item.id.split("-")[2];
                    bindDetailEvents(index);
                });

                const vataxInput = document.getElementById("vatax");
                if (vataxInput) {
                    vataxInput.addEventListener("input", recalculateTaxAndPph);
                }

                const pphInput = document.getElementById("pph");
                if (pphInput) {
                    pphInput.addEventListener("input", recalculateTaxAndPph);
                }

                $('#potype').on('change', function () {
                    recalculateAllTotals();
                });

                const hDiscType = document.getElementById("hdisc_type");
                const hDiscDisplay = document.getElementById("hdisc_display");
                const diperEl = document.getElementById("diper");
                const diamtEl = document.getElementById("diamt");

                if (hDiscDisplay && hDiscType) {
                    hDiscDisplay.addEventListener("input", (e) => {
                        const val = parseRawNumber(e.target.value);
                        if (hDiscType.value === "percent") {
                            diperEl.value = val;
                        } else {
                            diamtEl.value = val;
                        }
                        recalculateHeaderDiscount();
                    });

                    hDiscDisplay.addEventListener("blur", (e) => {
                        if (hDiscType.value === "amount") {
                            const val = parseFloat(diamtEl.value) || 0;
                            e.target.value = val > 0 ? formatCurrency(val, currencySelect.value) : "0";
                        } else {
                            e.target.value = parseFloat(diperEl.value) || 0;
                        }
                    });

                    hDiscDisplay.addEventListener("focus", (e) => {
                        if (hDiscType.value === "amount") {
                            const val = parseFloat(diamtEl.value) || 0;
                            e.target.value = val > 0 ? val : "";
                        } else {
                            const val = parseFloat(diperEl.value) || 0;
                            e.target.value = val > 0 ? val : "";
                        }
                    });

                    hDiscType.addEventListener("change", () => {
                        if (hDiscType.value === "percent") {
                            hDiscDisplay.value = parseFloat(diperEl.value) || 0;
                        } else {
                            const val = parseFloat(diamtEl.value) || 0;
                            hDiscDisplay.value = val > 0 ? formatCurrency(val, currencySelect.value) : "0";
                        }
                        recalculateHeaderDiscount();
                    });

                    if (hDiscType.value === "amount" && parseFloat(diamtEl.value) > 0) {
                        hDiscDisplay.value = formatCurrency(diamtEl.value, currencySelect.value);
                    }
                }

                $('#currency').on('change', function () {
                    const newCur = $(this).val() || "IDR";
                    document.querySelectorAll('.curco-label').forEach(opt => opt.textContent = newCur);

                    const freightHidden = document.getElementById("freight_cost");
                    const freightDisplay = document.getElementById("freight_cost_display");
                    if (freightHidden && freightHidden.value !== "") {
                        freightDisplay.value = formatCurrency(freightHidden.value, newCur);
                    }

                    document.querySelectorAll("[id^=accordion-item-]").forEach((item) => {
                        const index = item.id.split("-")[2];
                        const priceHidden = document.getElementById(`priceraw-${index}`);
                        const priceInput = document.getElementById(`price-${index}`);
                        if (priceHidden && priceHidden.value !== "") {
                            priceInput.value = formatCurrency(priceHidden.value, newCur);
                        }

                        const dType = document.getElementById(`odisc_type-${index}`);
                        const dDisp = document.getElementById(`odisc_display-${index}`);
                        const odisa = document.getElementById(`odisa-${index}`);
                        if (dType?.value === "amount" && parseFloat(odisa?.value) > 0) {
                            dDisp.value = formatCurrency(odisa.value, newCur);
                        }
                    });

                    if (hDiscType?.value === "amount" && parseFloat(diamtEl?.value) > 0) {
                        hDiscDisplay.value = formatCurrency(diamtEl.value, newCur);
                    }

                    recalculateAllTotals();
                });

                recalculateAllTotals();
            });
        </script>

        {{-- get product saat load halaman awal --}}
        <script>
            $(window).on('load', function () {
                $('[id^=opron-]').each(function () {
                    const id = $(this).attr('id').split('-')[1];
                    initSelect2Barang(id);
                });
            });
        </script>

        {{-- List Barang API --}}
        <script>
            function initSelect2Barang(index) {
                const selector = `#opron-${index}`;
                const $select = $(selector);
                if (!$select.length) return;

                const oldVal = $select.attr('data-old');
                const oldText = $select.attr('data-old-text');
                const oldStdqu = $select.attr('data-old-stdqu');

                $select.select2({
                    placeholder: 'Silahkan pilih Barang',
                    theme: 'bootstrap-5',
                    width: '100%',
                    ajax: {
                        url: '/api/products',
                        dataType: 'json',
                        delay: 250,
                        data: function (params) {
                            return {
                                q: params.term || '',
                                page: params.page || 1
                            };
                        },
                        processResults: function (data) {
                            return {
                                results: data.results.map(item => ({
                                    id: item.id,
                                    text: item.text,
                                    data_prona: item.data_prona,
                                    data_stdqu: item.data_stdqu
                                })),
                                pagination: { more: data.pagination.more }
                            };
                        },
                        error: function (xhr, status, error) {
                            if (status !== 'abort') console.error('Select2 AJAX error:', status, error);
                        }
                    },
                    minimumInputLength: 0,
                    allowClear: true
                });

                if (oldVal && oldText) {
                    const option = new Option(oldText, oldVal, true, true);
                    $select.append(option).trigger('change');

                    setTimeout(() => {
                        $(`#stdqu-${index}`).val(oldStdqu);
                        $(`#qty-label-${index}`).text(oldStdqu);
                        const label = $(`#barang-label-${index}`);
                        if (label.length) {
                            label.text(`(${oldText})`);
                        }
                    }, 100);
                }

                $select.on('select2:select', function (e) {
                    const data = e.params.data;
                    $(`#stdqu-${index}`).val(data.data_stdqu);
                    $(`#qty-label-${index}`).text(data.data_stdqu);
                    $(`#barang-label-${index}`).text(`(${data.text})`);
                });
            }
        </script>

        {{-- add barang, remove barang, update label --}}
        <script>
            let barangIndex = {{ count($tpohdr->tpodtl) }};

            function addBarang() {
                const accordion = document.getElementById('accordionPoBarang');
                const activeCur = document.getElementById('currency')?.value || 'IDR';

                const newItem = document.createElement('div');
                newItem.classList.add('accordion-item');
                newItem.id = `accordion-item-${barangIndex}`;

                newItem.innerHTML = `
                    <input type="hidden" name="idpo[]" value="">
                    <h2 class="accordion-header d-flex justify-content-between align-items-center" id="heading-${barangIndex}">
                        <button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#barang-${barangIndex}"
                                aria-expanded="false" aria-controls="barang-${barangIndex}">
                            <span id="barang-label-${barangIndex}">Barang Baru</span>
                        </button>
                        <button type="button" class="btn btn-sm btn-danger mx-2" onclick="removeBarang(${barangIndex})">
                            <i class="bi bi-trash-fill"></i>
                        </button>
                    </h2>
                    <div id="barang-${barangIndex}" class="accordion-collapse collapse" data-bs-parent="#accordionPoBarang">
                        <div class="accordion-body">
                            <div class="row">
                                <div class="col-md-6 mt-3">
                                    <label class="form-label">Barang <span class="text-danger">*</span></label>
                                    <select class="select2 form-control" name="opron[]" id="opron-${barangIndex}" required></select>
                                    <input type="hidden" name="stdqu[]" id="stdqu-${barangIndex}">
                                </div>
                                <div class="col-md-6 mt-3">
                                    <label class="form-label">Harga <span class="text-danger">*</span></label>
                                    <input type="text" id="price-${barangIndex}" class="form-control" placeholder="Cth : 1000000" required>
                                    <input type="hidden" name="price[]" id="priceraw-${barangIndex}">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3 mt-3">
                                    <label class="form-label">Qty <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="number" class="form-control" name="poqty[]" id="poqty-${barangIndex}" min="0" placeholder="Cth : 10" required>
                                        <span class="input-group-text" id="qty-label-${barangIndex}"></span>
                                    </div>
                                </div>
                                <div class="col-md-3 mt-3">
                                    <label class="form-label">Berat (Kg)</label>
                                    <input type="text" class="form-control weigh" name="weigh[]" id="weigh-${barangIndex}" placeholder="Cth : 10" oninput="this.value = this.value.replace(/[^0-9.]/g, '')">
                                </div>
                                <div class="col-md-3 mt-3">
                                    <label for="odisc_display-${barangIndex}" class="form-label">Diskon Total Item</label>
                                    <div class="input-group">
                                        <select class="form-select" name="odisc_type[]" id="odisc_type-${barangIndex}" style="max-width: 85px;">
                                            <option value="percent" selected>%</option>
                                            <option value="amount" class="curco-label">${activeCur}</option>
                                        </select>
                                        <input type="text" class="form-control" id="odisc_display-${barangIndex}" value="0">
                                    </div>
                                    <input type="hidden" name="odisp[]" id="odisp-${barangIndex}" value="0">
                                    <input type="hidden" name="odisa[]" id="odisa-${barangIndex}" value="0">
                                </div>
                                <div class="col-md-3 mt-3">
                                    <label for="pphd-${barangIndex}" class="form-label">PPH (%)</label>
                                    <input type="text" class="form-control pphd" name="pphd[]" id="pphd-${barangIndex}" value="0"
                                        oninput="this.value = this.value.replace(/[^0-9.-]/g, '').replace(/(?!^)-/g, '')">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mt-3">
                                    <label class="form-label">Tanggal Pengiriman <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" name="edeld[]" required>
                                </div>
                                <div class="col-md-6 mt-3">
                                    <label class="form-label">Tanggal Kedatangan</label>
                                    <input type="date" class="form-control" name="earrd[]">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 mt-3">
                                    <label class="form-label">Catatan</label>
                                    <textarea class="form-control" name="noted[]" maxlength="200"></textarea>
                                    <div class="form-text text-danger text-end" style="font-size: 0.7rem;">
                                        Maksimal 200 karakter
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;

                accordion.appendChild(newItem);

                new bootstrap.Collapse(document.getElementById(`barang-${barangIndex}`), { show: true });

                if (typeof togglePphd === 'function') {
                    togglePphd();
                }

                if (typeof initSelect2Barang === 'function') {
                    initSelect2Barang(barangIndex);
                }

                bindDetailEvents(barangIndex);

                barangIndex++;
            }

            function removeBarang(index) {
                const item = document.getElementById(`accordion-item-${index}`);
                if (item) {
                    item.remove();
                    recalculateAllTotals();
                }
            }

            function updateBarangLabel(index) {
                const select = document.getElementById(`opron-${index}`);
                if (!select) return;
                const selectedOption = select.options[select.selectedIndex];
                const opron = selectedOption ? selectedOption.value : "";
                const prona = selectedOption ? selectedOption.getAttribute("data-prona") : "";
                const stdqu = selectedOption ? selectedOption.getAttribute("data-stdqu") : "";

                const labelSpan = document.getElementById(`barang-label-${index}`);
                if (labelSpan) {
                    labelSpan.textContent = opron
                        ? `(${opron}${prona ? ' - ' + prona : ''})`
                        : "";
                }

                const qtyLabel = document.getElementById(`qty-label-${index}`);
                if (qtyLabel) {
                    qtyLabel.textContent = stdqu || '';
                }

                const stdquInput = document.getElementById(`stdqu-${index}`);
                if (stdquInput) {
                    stdquInput.value = stdqu || '';
                }
            }
        </script>

        {{-- Modal Konfirmasi edit data --}}
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const form = document.getElementById('form-edit-po');

                if (!form) return;

                form.addEventListener('submit', function (e) {
                    e.preventDefault();

                    if (!form.checkValidity()) {
                        form.classList.add('was-validated');
                        return;
                    }

                    Swal.fire({
                        title: 'Konfirmasi Perubahan',
                        text: 'Apakah Anda yakin ingin menyimpan perubahan Purchase Order ini?',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Ya, Simpan!',
                        cancelButtonText: 'Batal',
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            Swal.fire({
                                title: 'Menyimpan...',
                                text: 'Mohon tunggu sebentar.',
                                icon: 'info',
                                allowOutsideClick: false,
                                allowEscapeKey: false,
                                showConfirmButton: false,
                                didOpen: () => {
                                    Swal.showLoading();
                                    form.submit();
                                }
                            });
                        }
                    });
                });
            });
        </script>
    @endpush
@endsection
