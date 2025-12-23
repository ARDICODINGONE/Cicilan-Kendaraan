@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex align-items-center justify-content-between">
            <div>
                <h5 class="mb-0">Edit Petugas</h5>
                <small class="text-muted">Perbarui detail akun petugas</small>
            </div>
            <a href="{{ route('petugas.index') }}" class="btn btn-sm btn-secondary">Kembali</a>
        </div>

        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('petugas.update', $petuga->getKey()) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama</label>
                        <input name="name" class="form-control" value="{{ old('name', $petuga->name) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input name="email" type="email" class="form-control" value="{{ old('email', $petuga->email) }}" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password (kosongkan jika tidak diganti)</label>
                        <input name="password" type="password" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Konfirmasi Password</label>
                        <input name="password_confirmation" type="password" class="form-control">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Hak Akses</label>
                    <select name="hak_akses" class="form-control">
                        <option value="petugas" {{ old('hak_akses', $petuga->hak_akses) === 'petugas' ? 'selected' : '' }}>petugas</option>
                        <option value="admin" {{ old('hak_akses', $petuga->hak_akses) === 'admin' ? 'selected' : '' }}>admin</option>
                        <option value="viewer" {{ old('hak_akses', $petuga->hak_akses) === 'viewer' ? 'selected' : '' }}>viewer</option>
                    </select>
                </div>

                <div class="mt-3">
                    <button class="btn btn-primary">Perbarui</button>
                    <a href="{{ route('petugas.index') }}" class="btn btn-link">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
