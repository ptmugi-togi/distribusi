@extends('layout.main')

@section('container')
<main id="main" class="main">

    <div class="pagetitle">
        <h1>Edit Form Code</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('hscode.index') }}">List Form Code</a></li>
                <li class="breadcrumb-item active">Edit Form Code</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-body pt-4">

                @if (session()->has('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form method="POST" id="form-hscode-edit" action="{{ route('hscode.update', $hscode->hsn) }}" class="row g-3">
                    @csrf
                    @method('PUT')

                    <div class="col-md-6">
                        <label class="form-label">HS Code</label><span class="text-danger"> *</span>
                        <input type="text" class="form-control" id="hsn" name="hsn" value="{{ old('hsn', $hscode->hsn) }}" oninput="this.value = this.value.replace(/[^0-9.]/g, '')" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">BM</label>
                        <input type="number" class="form-control" id="bm" name="bm" value="{{ old('bm', $hscode->bm) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">BMT</label>
                        <input type="number" class="form-control" id="bmt" name="bmt" value="{{ old('bmt', $hscode->bmt) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">PPNBM</label>
                        <input type="number" class="form-control" id="ppnbm" name="ppnbm" value="{{ old('ppnbm', $hscode->ppnbm) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Description</label><span class="text-danger"> *</span>
                        <input type="text" class="form-control text-uppercase" id="descr" name="descr" value="{{ old('descr', $hscode->descr) }}" oninput="this.value = this.value.toUpperCase()" required>
                    </div>

                    <div class="d-flex justify-content-between mt-3">
                        <a href="{{ route('hscode.index') }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>

                </form>

            </div>
        </div>
    </section>

@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const form = document.getElementById('form-hscode-edit');
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                if (!form.checkValidity()) { form.classList.add('was-validated'); return; }
                Swal.fire({
                    title: 'Konfirmasi Update',
                    text: 'Apakah Anda yakin ingin memperbarui data ini?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Update!',
                    cancelButtonText: 'Batal'
                }).then((res) => {
                    if (res.isConfirmed) {
                        Swal.fire({ title: 'Memperbarui...', text: 'Mohon tunggu sebentar', icon: 'info', showConfirmButton: false, allowOutsideClick: false, allowEscapeKey: false, didOpen: () => Swal.showLoading() });
                        form.submit();
                    }
                });
            });
        });
    </script>
@endpush
</main>
@endsection