@extends('layout.main')

@section('container')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>Tambah Vendor</h1>
        <nav><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li><li class="breadcrumb-item"><a href="{{ route('vendor.index') }}">Vendor</a></li><li class="breadcrumb-item active">Tambah</li></ol></nav>
    </div>
    <section class="section">
        <div class="card"><div class="card-body pt-4">
            @if($errors->any())
                <div class="alert alert-danger">Periksa kembali data yang wajib diisi dan pastikan kode vendor belum digunakan.</div>
            @endif
            <form id="vendor-form" action="{{ route('vendor.store') }}" method="POST">
                @csrf
                @include('master.vendor.vendor_form')
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('vendor.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div></div>
    </section>
</main>
@endsection
