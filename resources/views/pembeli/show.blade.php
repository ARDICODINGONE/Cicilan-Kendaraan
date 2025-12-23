@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Detail Pembeli</h4>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-3 fw-bold">KTP:</div>
                        <div class="col-md-9">{{ $pembeli->KTP }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-3 fw-bold">Nama Pembeli:</div>
                        <div class="col-md-9">{{ $pembeli->Nama_pembeli }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-3 fw-bold">Alamat:</div>
                        <div class="col-md-9">{{ $pembeli->Alamat_pembeli }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-3 fw-bold">Telepon:</div>
                        <div class="col-md-9">{{ $pembeli->Telp_pembeli }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-3 fw-bold">Terdaftar:</div>
                        <div class="col-md-9">{{ $pembeli->created_at->format('d-m-Y H:i') }}</div>
                    </div>

                    <div class="mb-3">
                        <a href="{{ route('pembeli.edit', $pembeli->KTP) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('pembeli.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
