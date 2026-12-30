@extends('layout.main')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
@endpush

@section('container')
<main id="main" class="main">
  <div class="d-flex justify-content-between align-items-center">
    <div class="pagetitle">
      <h1>Tambah Data Work Order</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
          <li class="breadcrumb-item"><a href="{{ route('wo.index') }}">List Work Order</a></li>
          <li class="breadcrumb-item active">Work Order Create</li>
        </ol>
      </nav>
    </div>
  </div>

  <section class="section">
    <form id="form-wo" action="{{ route('wo.store') }}" method="POST">
        @csrf

        <div class="row">
            <input type="hidden" class="form-control" id="formc" name="formc" value="WO">
            <input type="hidden" class="form-control" id="braco" name="braco" value="{{ auth()->user()->cabang }}">

            <div class="col-md-6 mt-3">
                <label for="wodat" class="form-label">Work Order Date</label><span class="text-danger"> *</span>
                <input type="date" class="form-control" name="wodat" id="wodat" value="{{ old('wodat') }}" required min="{{ $minDate }}">
                <input type="hidden" name="priod" id="priod" value="{{ old('priod') }}">
            </div>

            <div class="col-md-6 mt-3">
                <label for="wonum" class="form-label">Work Order No.</label><span class="text-danger"> *</span>
                <input type="text" class="form-control text-uppercase" name="wonum" id="wonum" value="{{ old('wonum') }}" required maxlength="20" autocomplete="off">
                @error('wonum')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-6 mt-3">
                <label for="reqbr" class="form-label">Request By Branch</label><span class="text-danger"> *</span>
                <select name="reqbr" id="reqbr" class="form-control select2" required>
                    <option value="" disabled {{ old('reqbr') ? '' : 'selected' }}>Silahkan Pilih Branch</option>
                    @foreach ($branches as $branch)
                        <option value="{{ $branch->braco }}" {{ old('reqbr') == $branch->braco ? 'selected' : '' }}>
                            {{ $branch->braco }} - {{ $branch->brana }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 mt-3">
                <label for="ppose" class="form-label">Purposes</label><span class="text-danger"> *</span>
                <select name="ppose" id="ppose" class="form-control select2" required>
                    <option value="" disabled {{ old('ppose') ? '' : 'selected' }}>Silahkan Pilih Purposes</option>
                    <option value="1" {{ old('ppose') == '1' ? 'selected' : '' }}>1 - Stock</option>
                    <option value="2" {{ old('ppose') == '2' ? 'selected' : '' }}>2 - Sales</option>
                </select>
            </div>

            <div class="col-md-6 mt-3">
                <label for="refno" class="form-label">Request By/BPB</label><span class="text-danger"> *</span>
                <div class="input-group flex-nowrap">
                    <div style="width: 110px; flex-shrink: 0;">
                        <select class="select2 form-control" name="reffc" id="reffc">
                            <option value="" {{ old('reffc') ? '' : 'selected' }}></option>
                            <option value="RA" {{ old('reffc') == 'RA' ? 'selected' : '' }}>RA</option>
                            <option value="PB" {{ old('reffc') == 'PB' ? 'selected' : '' }}>PB</option>
                        </select>
                    </div>
                    <input type="text" class="form-control text-uppercase" name="refno" id="refno" value="{{ old('refno') }}" required>
                </div>
            </div>

            <div class="col-md-6 mt-3">
                <label for="reqdt" class="form-label">Request Date</label><span class="text-danger"> *</span>
                <input type="date" class="form-control" name="reqdt" id="reqdt" value="{{ old('reqdt') }}" required>
            </div>
            
            <div class="col-md-6 mt-3">
                <label for="cusna" class="form-label">Customer</label><span class="text-danger"> *</span>
                <input type="text" class="form-control" name="cusna" id="cusna" value="{{ old('cusna') }}" required>
            </div>

            <div class="col-md-6 mt-3">
                <label for="sorno" class="form-label">Order Confirmation Number</label><span class="text-danger"> *</span>
                <div class="input-group flex-nowrap">
                    <div style="width: 110px; flex-shrink: 0;">
                        <select class="select2 form-control" name="sorfc" id="sorfc">
                            <option value="" {{ old('sorfc') ? '' : 'selected' }}></option>
                            <option value="SA" {{ old('sorfc') == 'SA' ? 'selected' : '' }}>SA</option>
                            <option value="SB" {{ old('sorfc') == 'SB' ? 'selected' : '' }}>SB</option>
                        </select>
                    </div>
                    <input type="text" class="form-control text-uppercase" name="sorno" id="sorno" value="{{ old('sorno') }}" required>
                </div>
            </div>

            <div class="col-md-6 mt-3">
                <label for="costc" class="form-label">Cost Center</label>
                <select name="costc" id="costc" class="form-control select2">
                    <option value="" disabled {{ old('costc') ? '' : 'selected' }}>Silahkan Pilih Cost Center</option>
                    @foreach ($costc as $itemCostc)
                        <option value="{{ $itemCostc->costc }}" {{ old('costc') == $itemCostc->costc ? 'selected' : '' }}>
                            {{ $itemCostc->costc }} - {{ $itemCostc->descr }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 mt-3">
                <label for="fdate" class="form-label">Finish Schedule</label><span class="text-danger"> *</span>
                <input type="date" class="form-control" id="fdate" name="fdate" value="{{ old('fdate') }}" required>
            </div>

            <div class="col-md-12 mt-3">
                <label class="form-label">Notes</label>
                <textarea class="form-control" name="noteh" id="noteh" maxlength="200">{{ old('noteh') }}</textarea>
                <div class="form-text text-danger text-end" style="font-size:0.7rem;">Maksimal 200 karakter</div>
            </div>
        </div>

        <div id="section-ra">
            @include('production.work_order.partial_create.wo_create_detail')
        </div>

        <div class="mt-3 d-flex justify-content-between">
            <a href="{{ route('wo.index') }}" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-primary">Simpan Data</button>
        </div>
    </form>
  </section>
</main>

@push('scripts')
    <script>
        window.loadMasterProduct = function($select) {
            $select.select2({
                placeholder: 'Pilih Barang',
                theme: 'bootstrap-5',
                width: '100%',
                allowClear: true,
                ajax: {
                    url: '{{ route("api.products") }}',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            q: params.term || '',
                            page: params.page || 1
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: (data.results || []).map(item => ({
                                id: item.id,
                                text: item.text,
                                stdqu: item.data_stdqu
                            })),
                            pagination: {
                                more: data.pagination ? data.pagination.more : false
                            }
                        };
                    }
                }
            });
        };

        window.applyOpronMode = function($select) {
            if ($select.hasClass('select2-hidden-accessible')) {
                $select.select2('destroy');
            }
            window.loadMasterProduct($select);
        };

        window.refreshAllOpron = function() {
            $('select.opron-ra').each(function() {
                window.applyOpronMode($(this));
            });
        };

        $(document).ready(function() {
            setTimeout(function() {
                window.refreshAllOpron();
                $('select.opron-ra').each(function() {
                    const $select = $(this);
                    const $option = $select.find(':selected');
                    const stdqu = $option.data('stdqu') || '';
                    const $item = $select.closest('.accordion-item');
                    $item.find('.unit-label-ra').text(stdqu);
                    $item.find('.stdqu-ra').val(stdqu);
                    setAccordionTitle($item);
                });
            }, 200);
        });

        $(document).on('change', '#wodat', function () {
            const tanggal = this.value;
            if (!tanggal) return;

            const year  = tanggal.substring(0, 4);
            const month = tanggal.substring(5, 7);

            $('#priod').val(year + month);

            // Default Request Date ikut Work Order Date jika masih kosong
            if (!$('#reqdt').val()) {
                $('#reqdt').val(tanggal);
            }
        });

        function setAccordionTitle(item) {
            const prona = item.find('select[name*="opron"] option:selected').text() || '';
            item.find('.accordion-title').text(prona ? `Product : ${prona}` : '-');
        }

        $(document).on('select2:select', 'select.opron-ra', function (e) {
            const $select = $(this);
            const data = e.params.data || {};
            const $accordionItem = $select.closest('.accordion-item');

            if (data.stdqu) {
                $select.attr('data-stdqu', data.stdqu);
                $accordionItem.find('.unit-label-ra').text(data.stdqu);
                $accordionItem.find('.stdqu-ra').val(data.stdqu);
            }

            setAccordionTitle($accordionItem);
        });

        $(document).on('change', 'select[name*="opron"]', function() {
            const $accordionItem = $(this).closest('.accordion-item');
            setAccordionTitle($accordionItem);

            const stdqu = $(this).find(':selected').data('stdqu')
                || $(this).attr('data-stdqu')
                || '-';

            $accordionItem.find('.unit-label-ra').text(stdqu);
            $accordionItem.find('.stdqu-ra').val(stdqu);
        });

        // SweetAlert confirm submit
        document.addEventListener("DOMContentLoaded", function() {
            const form = document.getElementById('form-wo');
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Konfirmasi Simpan',
                    text: 'Apakah Anda yakin ingin menyimpan data ini?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Simpan!',
                    cancelButtonText: 'Batal'
                }).then((res) => {
                    if (res.isConfirmed) {
                        Swal.fire({
                            title: 'Menyimpan...',
                            text: 'Mohon tunggu sebentar',
                            icon: 'info',
                            showConfirmButton: false,
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            didOpen: () => Swal.showLoading()
                        });
                        form.submit();
                    }
                });
            });
        });
    </script>
@endpush
@endsection
