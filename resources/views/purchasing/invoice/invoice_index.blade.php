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

                <table id="myTable" class="table table-striped nowrap" style="width:100%">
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
                  <tbody>
                    @foreach ($invoice as $i)
                    <tr>
                        <td>{{ $i->vendor->supna ?? '-' }}</td>
                        <td class="text-center" style="max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ $i->invno }}">
                            {{ $i->invno }}
                        </td>
                        <td class="text-center" data-order="{{ \Carbon\Carbon::parse($i->invdt)->format('Y-m-d') }}">
                            {{ \Carbon\Carbon::parse($i->invdt)->format('d/m/Y') }}
                        </td>
                        <td class="text-center" data-order="{{ \Carbon\Carbon::parse($i->duedt)->format('Y-m-d') }}">
                            {{ \Carbon\Carbon::parse($i->duedt)->format('d/m/Y') }}
                        </td>
                        @if ($i->rinum == null)
                          <td class="text-center">-</td>
                        @else
                          <td class="text-center">RI {{ $i->rinum }}</td>
                        @endif
                        <td class="text-center">
                            <a href="/invoice/{{ $i->invno }}/detail" class="badge bg-primary" data-tooltip="true" data-bs-placement="top" title="Detail"><i class="bi bi-info-circle"></i></a>
                            <a href="/invoice/{{ $i->invno }}/edit" class="badge bg-warning" data-tooltip="true" data-bs-placement="top" title="Edit"><i class="bi bi-pencil"></i></a>
                            <form id="delete-inv-{{ $i->invno }}" action="{{ url('/invoice/'.$i->invno.'/delete') }}" method="POST" style="display:inline;">
                              @csrf
                              @method('DELETE')
                              <a class="badge bg-danger btn-delete-inv" data-invno="{{ $i->invno }}" data-tooltip="true" data-bs-placement="top" title="Delete" style="cursor: pointer;">
                                    <i class="bi bi-trash"></i>
                              </a>
                            </form>
                        </td>
                        <td class="text-center" data-order="{{ \Carbon\Carbon::parse($i->created_at)->format('Y-m-d H:i:s') }}">
                            {{ \Carbon\Carbon::parse($i->created_at)->format('d/m/Y H:i:s') }}
                        </td>
                    </tr>
                    @endforeach
                  </tbody>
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
        var table = $('#myTable').DataTable({
          destroy: true,
          order: [[6, 'desc']],
          stateSave: false,
          responsive: true,
          columnDefs: [
            { targets: [6], visible: false }
          ]
        });

        function initTooltip() {
          document.querySelectorAll('[data-tooltip="true"]').forEach(function (el) {
            new bootstrap.Tooltip(el, {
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
              const form = document.getElementById(`delete-inv-${invno}`);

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
                              form.submit(); // kirim form DELETE
                          }
                      });
                  }
              });
          });
      });
    </script>
@endpush

@endsection