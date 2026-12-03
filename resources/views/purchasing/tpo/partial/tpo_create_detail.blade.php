<div class="accordion-item" id="accordion-item-{{ $i }}">
    <h2 class="accordion-header d-flex justify-content-between align-items-center" id="heading-{{ $i }}">
        <button class="accordion-button {{ $i > 0 ? 'collapsed' : '' }}" type="button"
                data-bs-toggle="collapse" data-bs-target="#barang-{{ $i }}"
                aria-expanded="{{ $i == 0 ? 'true' : 'false' }}" aria-controls="barang-{{ $i }}">
            <span id="barang-label-{{ $i }}">
                {{ optional($products->firstWhere('opron', $oldOpron))->opron }} {{ optional($products->firstWhere('opron', $oldOpron))->prona }}
            </span>
        </button>
        @if($i > 0)
            <button type="button" class="btn btn-sm btn-danger mx-2" onclick="removeBarang({{ $i }})">
                <i class="bi bi-trash-fill"></i>
            </button>
        @endif
    </h2>
    <div id="barang-{{ $i }}" class="accordion-collapse collapse {{ $i == 0 ? 'show' : '' }}"
        aria-labelledby="heading-{{ $i }}" data-bs-parent="#accordionPoBarang">
        <div class="accordion-body">
            <div class="row">
                <div class="col-md-6 mt-3">
                    <label for="opron-{{ $i }}" class="form-label">
                        Barang PO <span class="text-danger">*</span>
                    </label>
                    <select class="select2 form-control"
                        name="opron[]"
                        id="opron-{{ $i }}"
                        data-old="{{ old('opron.'.$i) }}"
                        data-old-text="{{ optional($products->firstWhere('opron', old('opron.'.$i)))->opron }} - {{ optional($products->firstWhere('opron', old('opron.'.$i)))->prona }}"
                        data-old-stdqu="{{ optional($products->firstWhere('opron', old('opron.'.$i)))->stdqu }}"
                        required>
                    </select>
                    <input type="text" name="stdqu[]" id="stdqu-{{ $i }}" value="{{ old('stdqu.'.$i) }}" hidden>
                </div>

                <div class="col-md-6 mt-3">
                    <label for="price-{{ $i }}" class="form-label">Harga Barang <span class="text-danger">*</span></label>
                    <input type="text" class="form-control price-input" id="price-{{ $i }}" value="{{ old('price.'.$i) }}" required>
                    <input type="text" name="price[]" id="priceraw-{{ $i }}" value="{{ old('price.'.$i) }}" hidden>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mt-3">
                    <label for="poqty-{{ $i }}" class="form-label">Qty <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="number" class="form-control" name="poqty[]" id="poqty-{{ $i }}" value="{{ old('poqty.'.$i) }}" required min="0">
                        <span class="input-group-text" id="qty-label-{{ $i }}">
                            {{ optional($products->firstWhere('opron', $oldOpron))->stdqu ?? '' }}
                        </span>
                    </div>
                </div>

                <div class="col-md-4 mt-3">
                    <label for="weigh-{{ $i }}" class="form-label">Berat Barang (Kg)</label>
                    <input type="text" class="form-control" name="weigh[]" id="weigh-{{ $i }}" value="{{ old('weigh.'.$i) }}" oninput="this.value = this.value.replace(/[^0-9.]/g, '')">
                </div>

                <div class="col-md-4 mt-3">
                    <label for="odisc_display-{{ $i }}" class="form-label">Diskon Total Item</label>
                    <div class="input-group">
                        <select class="form-select" name="odisc_type[]" id="odisc_type-{{ $i }}" style="max-width: 85px;">
                            <option value="percent" {{ old('odisc_type.'.$i, 'percent') == 'percent' ? 'selected' : '' }}>%</option>
                            <option value="amount" {{ old('odisc_type.'.$i) == 'amount' ? 'selected' : '' }} class="curco-label">{{ old('curco', 'IDR') }}</option>
                        </select>
                        <input type="text" class="form-control" id="odisc_display-{{ $i }}" value="{{ old('odisc_type.'.$i) == 'amount' ? old('odisa.'.$i, 0) : old('odisp.'.$i, 0) }}">
                    </div>
                    <input type="hidden" name="odisp[]" id="odisp-{{ $i }}" value="{{ old('odisp.'.$i, 0) }}">
                    <input type="hidden" name="odisa[]" id="odisa-{{ $i }}" value="{{ old('odisa.'.$i, 0) }}">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mt-3">
                    <label for="edeld-{{ $i }}" class="form-label">ETD <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" name="edeld[]" id="edeld-{{ $i }}" 
                           value="{{ old('edeld.'.$i) }}" min="{{ date('Y-m-d') }}" required>
                </div>

                <div class="col-md-6 mt-3">
                    <label for="earrd-{{ $i }}" class="form-label">ETA</label>
                    <input type="date" class="form-control" name="earrd[]" id="earrd-{{ $i }}" 
                           value="{{ old('earrd.'.$i) }}" min="{{ date('Y-m-d') }}">
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mt-3">
                    <label for="hsn-{{ $i }}" class="form-label">HS Code</label>
                    <input type="number" class="form-control hsn-input" name="hsn[]" id="hsn-{{ $i }}"
                           value="{{ old('hsn.'.$i) }}" min="0" disabled>
                </div>

                <div class="col-md-4 mt-3">
                    <label for="bm-{{ $i }}" class="form-label">BM (%)</label>
                    <input type="text" class="form-control bm-input" name="bm[]" id="bm-{{ $i }}"
                           value="{{ old('bm.'.$i, 0) }}" oninput="this.value = this.value.replace(/[^0-9.]/g, '')" disabled>
                </div>

                <div class="col-md-4 mt-3">
                    <label for="pphd-{{ $i }}" class="form-label">PPH (%)</label>
                    <input type="text" class="form-control" name="pphd[]" id="pphd-{{ $i }}"
                        value="{{ old('pphd.'.$i, $d->pphd ?? 0) }}"
                        oninput="this.value = this.value.replace(/[^0-9.-]/g, '').replace(/(?!^)-/g, '')">
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 mt-3">
                    <label for="noted-{{ $i }}" class="form-label">Catatan</label>
                    <textarea class="form-control" name="noted[]" id="noted-{{ $i }}" maxlength="200">{{ old('noted.'.$i) }}</textarea>
                    <div class="form-text text-danger text-end" style="font-size: 0.7rem;">
                        Maksimal 200 karakter
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
