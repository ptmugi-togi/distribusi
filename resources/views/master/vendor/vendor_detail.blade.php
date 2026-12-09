@extends('layout.main')

@section('container')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>Detail Vendor</h1>
        <nav><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li><li class="breadcrumb-item"><a href="{{ route('vendor.index') }}">Vendor</a></li><li class="breadcrumb-item active">Detail</li></ol></nav>
    </div>
    <section class="section">
        <div class="card"><div class="card-body pt-4">
            <div class="row g-3">
                @php
                    $fields = [
                        'Kode Vendor' => 'supno', 'Nama Vendor' => 'supna', 'Form Code' => 'formc',
                        'Title' => 'title', 'Posisi' => 'prpos', 'Grup Vendor' => 'vgrp',
                        'NPWP' => 'taxrn', 'Status Pajak' => 'taxas', 'Alamat' => 'address',
                        'Kota' => 'city', 'Kode Pos' => 'post', 'Telepon' => 'phone',
                        'Fax' => 'fax', 'Kontak Person' => 'contact', 'TOP (Hari)' => 'topay',
                        'Tanggal Terdaftar' => 'dopen', 'Kode Alfabet' => 'alpse',
                        'Mata Uang' => 'curco', 'Cabang' => 'braco', 'Email' => 'email',
                    ];
                @endphp
                @foreach($fields as $label => $field)
                    <div class="col-md-6">
                        <label class="form-label">{{ $label }}</label>
                        <input type="text" class="form-control" value="{{ $vendor->{$field} ?? '-' }}" disabled>
                    </div>
                @endforeach
            </div>
            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('vendor.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div></div>
    </section>
</main>
@endsection
