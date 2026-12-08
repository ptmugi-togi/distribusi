@extends('layout.main')

@section('container')
  <main id="main" class="main">
    <div class="pagetitle">
        <h1>List PO</h1>
        <nav>
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">List PO</li>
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
                    <a id="tambahTpo" href="{{ route('tpo.create') }}" type="button" class="btn btn-success"> Tambah</a>
                </div>

                <table id="myTable" class="table table-striped nowrap" style="width:100%">
                  <thead>
                    <tr>
                      <th class="text-center">PO NO</th>
                      <th class="text-center">Tipe PO</th>
                      <th class="text-center">Nama Supplier</th>
                      <th class="text-center">Tanggal PO</th>
                      <th class="text-center">PO PDF</th>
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

  {{-- Form DELETE reusable untuk SweetAlert --}}
  <form id="delete-tpo-form" method="POST" style="display:none;">
      @csrf
      @method('DELETE')
  </form>

  @push('scripts')
    <script>
      $(function () {
        $('#myTable').DataTable({
          processing: true,
          serverSide: true,
          destroy: true,
          responsive: true,
          stateSave: false,
          ajax: "{{ route('tpo.datatable') }}",
          order: [[6, 'desc']], // sorting default berdasarkan created_at
          columns: [
            { data: 'pono', name: 'tpohdr.pono' },
            { data: 'potype', name: 'tpohdr.potype', className: 'text-center' },
            { data: 'vendor_name', name: 'msupmas_tbl.supna' },
            { data: 'podat', name: 'tpohdr.podat', className: 'text-center' },
            {
              data: 'print_url',
              orderable: false,
              searchable: false,
              className: 'text-center',
              render: function (url) {
                if (!url) return '';
                return `<a href="${url}" class="badge bg-success" target="_blank">
                          <i class="bi bi-file-earmark-arrow-down"></i> Print
                        </a>`;
              }
            },
            {
              data: 'pono',
              orderable: false,
              searchable: false,
              className: 'text-center',
              render: function (pono, type, row) {
                let deleteBtn = '';
                if (row.can_delete) {
                  deleteBtn = `
                    <a class="badge bg-danger btn-delete-tpo" data-pono="${pono}" data-tooltip="true" data-bs-placement="top" title="Delete" style="cursor: pointer;">
                        <i class="bi bi-trash"></i>
                    </a>`;
                }

                return `
                  <a href="/tpo/${pono}/detail" class="badge bg-primary" data-tooltip="true" data-bs-placement="top" title="Detail"><i class="bi bi-info-circle"></i></a>
                  <a href="/tpo/${pono}/edit" class="badge bg-warning" data-tooltip="true" data-bs-placement="top" title="Edit"><i class="bi bi-pencil"></i></a>
                  ${deleteBtn}
                `;
              }
            },
            { data: 'created_at', name: 'tpohdr.created_at', visible: false }
          ],
          drawCallback: function () {
            $('[data-tooltip="true"]').tooltip();
          }
        });
      });
    </script>

    {{-- Modal hapus data PO --}}
    <script>
      document.addEventListener('DOMContentLoaded', function () {
          $(document).on('click', '.btn-delete-tpo', function (e) {
              e.preventDefault();

              const pono = $(this).data('pono');
              const form = document.getElementById('delete-tpo-form');
              form.action = `/tpo/${pono}/delete`;

              Swal.fire({
                  title: 'Hapus TPO?',
                  text: `Yakin ingin menghapus data PO "${pono}" ini?`,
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