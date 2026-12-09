@extends('layout.main')

@section('container')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>List Invoice</h1>
        <nav>
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">List Invoice</li>
          </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
          <div class="col-lg-12">
            <div class="card">
              <div class="card-body">
                @if(session()->has('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif
                <div class="col-lg-12" style="padding:0px 10px 10px 0px;">
                    <a id="tambahInvoice" href="{{ route('invoice.create') }}" type="button" class="btn btn-success"> Tambah</a>
                </div>

                    <table id="invoiceDataTable" class="table table-striped nowrap" style="width:100%">
                  <thead>
                    <tr>
                        <th class="text-center">Supplier</th>
                        <th class="text-center">Invoice</th>
                        <th class="text-center">Invoice Date</th>
                        <th class="text-center">Due Date</th>
                        <th class="text-center">Nomor RI</th>
                        <th class="text-center">Action</th>
                        <th class="text-center">Created At</th>
                    </tr>
                  </thead>
                  <tbody></tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
    </section>
</main>

@push('scripts')
    <script>
      $(function () {
        var table = $('#invoiceDataTable').DataTable({
          processing: true,
          serverSide: true,
          ajax: '{{ route("invoice.datatable") }}',
          order: [[6, 'desc']],
          stateSave: false,
          responsive: true,
          columns: [
            { data: 'supplier_name', name: 'v.supna', render: $.fn.dataTable.render.text() },
            { data: 'invno', name: 'i.invno', className: 'text-center', render: $.fn.dataTable.render.text() },
            { data: 'invdt', name: 'i.invdt', className: 'text-center', searchable: false, render: $.fn.dataTable.render.text() },
            { data: 'duedt', name: 'i.duedt', className: 'text-center', searchable: false, render: $.fn.dataTable.render.text() },
            { data: 'rinum', name: 'i.rinum', className: 'text-center', render: $.fn.dataTable.render.text() },
            { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' },
            { data: 'created_at', name: 'i.created_at', className: 'text-center', searchable: false, render: $.fn.dataTable.render.text() }
          ],
          columnDefs: [{ targets: [6], visible: false, searchable: false }]
        });

        function initTooltip() {
          document.querySelectorAll('[data-tooltip="true"]').forEach(function (el) {
            bootstrap.Tooltip.getOrCreateInstance(el, {
              container: 'body',
              boundary: 'window',
              placement: 'top'
            });
          });
        }

        initTooltip();

        table.on('draw responsive-display', function () {
          initTooltip();
        });
      });
    </script>

    {{-- modal delete data invoice --}}
    <script>
      document.addEventListener('DOMContentLoaded', function () {
          // Event delegation untuk semua tombol hapus
          $(document).on('click', '.btn-delete-inv', function (e) {
              e.preventDefault();

              const invno = $(this).data('invno');
              const form = this.closest('form');

              Swal.fire({
                  title: 'Hapus Invoice?',
                  text: `Yakin ingin menghapus data Invoice "${invno}" ini?`,
                  icon: 'warning',
                  showCancelButton: true,
                  confirmButtonText: 'Ya, Hapus!',
                  cancelButtonText: 'Batal',
                  confirmButtonColor: '#d33',
                  cancelButtonColor: '#6c757d'
              }).then((result) => {
                  if (result.isConfirmed) {
                      Swal.fire({
                          title: 'Menghapus...',
                          text: 'Mohon tunggu sebentar.',
                          icon: 'info',
                          allowOutsideClick: false,
                          allowEscapeKey: false,
                          showConfirmButton: false,
                          didOpen: () => {
                              Swal.showLoading();
                              HTMLFormElement.prototype.submit.call(form);
                          }
                      });
                  }
              });
          });
      });
    </script>
@endpush

@endsection
