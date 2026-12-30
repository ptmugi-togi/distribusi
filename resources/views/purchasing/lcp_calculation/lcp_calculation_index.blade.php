@extends('layout.main')

@section('container')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>LCP Calculation</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active">LCP Calculation</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-body">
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

                <div class="d-flex mb-3">
                    <a href="{{ route('lcp_calculation.create') }}" class="btn btn-success">
                        Tambah
                    </a>
                </div>

                <div class="table-responsive">
                    <table id="lcpCalculationTable" class="table table-striped nowrap w-100">
                        <thead>
                            <tr>
                                <th class="text-center">No. RI</th>
                                <th>Supplier</th>
                                <th>BL/AWB</th>
                                <th>Invoice No.</th>
                                <th class="text-center">Tgl LCP</th>
                                <th class="text-end">Kurs LCP</th>
                                <th class="text-center">Action</th>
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
    $('#lcpCalculationTable').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        ajax: '{{ route('lcp_calculation.data') }}',
        order: [[0, 'desc']],
        columns: [
            { data: 'ri_no', name: 'i.rinum', className: 'text-center' },
            { data: 'supna', name: 'v.supna', defaultContent: '-' },
            { data: 'blnum', name: 'b.blnum', defaultContent: '-' },
            { data: 'invno', name: 'i.invno' },
            { data: 'fkdate', name: 'b.fkdate', className: 'text-center', defaultContent: '-' },
            { data: 'frate', name: 'i.frate', className: 'text-end', defaultContent: '-' },
            { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
        ],
        drawCallback: function () {
            document.querySelectorAll('#lcpCalculationTable [data-tooltip="true"]').forEach(function (el) {
                bootstrap.Tooltip.getOrCreateInstance(el, { container: 'body', placement: 'top' });
            });
        }
    });
});
</script>
@endpush
