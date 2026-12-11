@extends('layout.main')

@section('container')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>List Work Order</h1>
        <nav>
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">List Work Order</li>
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
                @if($errors->any())
                  <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif
                <div class="col-lg-12" style="padding:0px 10px 10px 0px;">
                    <a id="tambahWo" href="{{ route('wo.create') }}" type="button" class="btn btn-success"> Tambah</a>
                </div>

                <div class="table-responsive">
                  <table id="myTable" class="table table-striped nowrap" style="width:100%">
                    <thead>
                      <tr>
                          <th class="text-center">No. WO</th>
                          <th class="text-center">WO Date</th>
                          <th class="text-center">Refference</th>
                          <th class="text-center">Request By</th>
                          <th class="text-center">No. OC</th>
                          <th class="text-center">Customer</th>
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
        </div>
    </section>
</main>

@push('scripts')
    <script>
      $(function () {
        var table = $('#myTable').DataTable({
          destroy: true,
          processing: true,
          serverSide: true,
          ajax: '{{ route('wo.datatable') }}',
          order: [[1, 'desc'], [0, 'desc']],
          stateSave: false,
          responsive: true,
          columns: [
            { data: 'wonum', className: 'text-center' },
            { data: 'wodat', className: 'text-center' },
            { data: 'reference' },
            { data: 'reqby', className: 'text-center' },
            { data: 'sorno', className: 'text-center' },
            { data: 'cusna', className: 'text-center' },
            { data: 'action', className: 'text-center', orderable: false, searchable: false },
            { data: 'created_at', className: 'text-center' }
          ],
          columnDefs: [
            { targets: [7], visible: false }
          ]
        });

        table.on('draw', function () {});
      });
    </script>

    {{-- modal delete data invoice --}}
    <script>
      document.addEventListener('DOMContentLoaded', function () {
          // Event delegation untuk semua tombol hapus
          $(document).on('click', '.btn-delete-inv', function (e) {
              e.preventDefault();

              const woid = $(this).data('woid');
              const form = document.getElementById(`delete-inv-${woid}`);

              Swal.fire({
                  title: 'Hapus Work Order?',
                  text: `Yakin ingin menghapus Work Order "${woid}" ini?`,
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
