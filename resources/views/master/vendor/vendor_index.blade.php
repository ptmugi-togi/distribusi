@extends('layout.main')

@section('container')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>Master Vendor</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active">Vendor</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-body pt-4">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="mb-3">
                    <a href="{{ route('vendor.create') }}" class="btn btn-success">Tambah</a>
                </div>

                <div class="table-responsive">
                    <table id="vendorTable" class="table table-striped nowrap w-100">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama Vendor</th>
                                <th>Alamat</th>
                                <th>TOP</th>
                                <th>Form Code</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection

@push('scripts')
<script>
$(function () {
    const table = $('#vendorTable').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        ajax: '{{ route("vendor.data") }}',
        order: [[1, 'asc']],
        columns: [
            { data: 'supno', name: 'supno' },
            { data: 'supna', name: 'supna' },
            {
                data: 'address',
                name: 'address',
                className: 'text-center',
                createdCell: function (cell, value) {
                    cell.style.maxWidth = '250px';
                    cell.style.overflow = 'hidden';
                    cell.style.textOverflow = 'ellipsis';
                    cell.style.whiteSpace = 'nowrap';
                    cell.title = value || '';
                }
            },
            { data: 'topay', name: 'topay' },
            { data: 'formc', name: 'formc' },
            { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
        ]
    });

    function initTooltip() {
        document.querySelectorAll('[data-tooltip="true"]').forEach(function (element) {
            bootstrap.Tooltip.getOrCreateInstance(element, {
                container: 'body',
                boundary: 'window',
                placement: 'top'
            });
        });
    }

    initTooltip();
    table.on('draw responsive-display', initTooltip);

    $(document).on('click', '.btn-delete-vendor', function (event) {
        event.preventDefault();
        const form = this.closest('form');
        const vendorName = $(this).data('name');

        Swal.fire({
            title: 'Hapus Vendor?',
            text: `Yakin ingin menghapus vendor "${vendorName}"?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) form.submit();
        });
    });
});
</script>
@endpush
