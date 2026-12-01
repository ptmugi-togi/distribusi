@extends('layout.main')

@section('container')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>List HS Code</h1>
        <nav>
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">List HS Code</li>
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
                @if(session()->has('error'))
                  <div class="alert alert-danger alert-dismissible fade show" role="alert">
                      {{ session('error') }}
                      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                  </div>
                @endif
                <div class="col-lg-12" style="padding:0px 10px 10px 0px;">
                    <a id="tambahHscode" href="{{ route('hscode.create') }}" type="button" class="btn btn-success"> Tambah</a>
                </div>

                <table id="myTable" class="table table-striped nowrap" style="width:100%">
                    <thead>
                      <tr>
                          <th class="text-center">HS Code</th>
                          <th class="text-center">BM</th>
                          <th class="text-center">BMT</th>
                          <th class="text-center">PPNBM</th>
                          <th class="text-center">Deskripsi</th>
                          <th class="text-center">Action</th>
                          
                      </tr>
                    </thead>
                    <tbody>
                      @foreach ($hscode as $hs)
                      <tr>
                          <td class="text-center">{{ $hs->hsn ?? '-' }}</td>
                          <td class="text-center">{{ $hs->bm ?? '-' }}</td>
                          <td class="text-center">{{ $hs->bmt ?? '-' }}</td>
                          <td class="text-center">{{ $hs->ppnbm ?? '-' }}</td>
                          <td>{{ $hs->descr ?? '-' }}</td>
                          <td class="text-center">
                            <a href="/hscode/detail/{{ $hs->hsn }}" class="badge bg-primary" data-tooltip="true" data-bs-placement="top" title="Detail"><i class="bi bi-info-circle"></i></a>
                            <a href="/hscode/edit/{{ $hs->hsn }}" class="badge bg-warning" data-tooltip="true" data-bs-placement="top" title="Edit"><i class="bi bi-pencil"></i></a>
                            <form id="delete-hscode-{{ $hs->hsn }}" action="{{ url('/hscode/delete/'.$hs->hsn.'') }}" method="POST" style="display:inline;">
                              @csrf
                              @method('DELETE')
                              <a class="badge bg-danger btn-delete-hscode" data-hscode="{{ $hs->hsn }}" data-tooltip="true" data-bs-placement="top" title="Delete" style="cursor: pointer;">
                                    <i class="bi bi-trash"></i>
                              </a>
                            </form>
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
          order: [[0, 'asc']],
          stateSave: false,
          responsive: true,
          columnDefs: [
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

    {{-- modal delete data hscode --}}
    <script>
      document.addEventListener('DOMContentLoaded', function () {
          // Event delegation untuk semua tombol hapus
          $(document).on('click', '.btn-delete-hscode', function (e) {
              e.preventDefault();

              const hscode = $(this).data('hscode');
              const form = document.getElementById(`delete-hscode-${hscode}`);

              Swal.fire({
                  title: 'Hapus HS Code?',
                  text: `Yakin ingin menghapus data HS Code "${hscode}" ini?`,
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