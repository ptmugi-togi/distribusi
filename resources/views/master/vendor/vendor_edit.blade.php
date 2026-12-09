@extends('layout.main')

@section('container')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>Edit Vendor</h1>
        <nav><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li><li class="breadcrumb-item"><a href="{{ route('vendor.index') }}">Vendor</a></li><li class="breadcrumb-item active">Edit</li></ol></nav>
    </div>
    <section class="section">
        <div class="card"><div class="card-body pt-4">
            @if($errors->any())
                <div class="alert alert-danger">Periksa kembali data yang wajib diisi.</div>
            @endif
            <form id="vendor-form" action="{{ route('vendor.update', $vendor->supno) }}" method="POST">
                @csrf
                @method('PUT')
                @include('master.vendor.vendor_form')
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('vendor.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div></div>
    </section>
</main>
@endsection
