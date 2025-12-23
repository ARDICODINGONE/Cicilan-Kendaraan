@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex align-items-center justify-content-between">
            <div>
                <h5 class="mb-0">Detail Petugas</h5>
                <small class="text-muted">Informasi akun petugas</small>
            </div>
            <a href="{{ route('petugas.index') }}" class="btn btn-sm btn-secondary">Kembali</a>
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="text-muted small">ID</div>
                    <div class="fw-bold">{{ $petuga->getKey() }}</div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="text-muted small">Nama</div>
                    <div class="fw-bold">{{ $petuga->name }}</div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="text-muted small">Email</div>
                    <div class="fw-bold">{{ $petuga->email }}</div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="text-muted small">Hak Akses</div>
                    <div class="fw-bold">{{ $petuga->hak_akses }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
