@extends('layout.main')

@section('container')
<main id="main" class="main">

    <div class="pagetitle">
        <h1>Detail Form Code</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('hscode.index') }}">List Form Code</a></li>
                <li class="breadcrumb-item active">Detail Form Code</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-body pt-4">

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">HS Code</label>
                        <input type="text" class="form-control" value="{{ $hscode->hsn }}" disabled>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">BM</label>
                        <input type="number" class="form-control" value="{{ $hscode->bm ?? '-' }}" disabled>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">BMT</label>
                        <input type="number" class="form-control" value="{{ $hscode->bmt ?? '-' }}" disabled>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">PPNBM</label>
                        <input type="number" class="form-control" value="{{ $hscode->ppnbm ?? '-' }}" disabled>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Description</label>
                        <input type="text" class="form-control" value="{{ $hscode->descr }}" disabled>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('hscode.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>

                </div>

            </div>
        </div>
    </section>

</main>
@endsection