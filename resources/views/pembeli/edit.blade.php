@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex align-items-center justify-content-between">
            <div>
                <h5 class="mb-0">Edit Pembeli</h5>
                <small class="text-muted">Perbarui data pembeli</small>
            </div>
            <a href="{{ route('pembeli.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
        </div>
        <div class="card-body">
            <form action="{{ route('pembeli.update', $pembeli->KTP) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">KTP</label>
                    <input type="text" name="KTP" class="form-control" value="{{ old('KTP', $pembeli->KTP) }}" required>
                    <div class="form-text">KTP adalah identifier; ubah hanya jika benar-benar diperlukan.</div>
                </div>

                <div class="mb-3">
                    <label for="Nama_pembeli" class="form-label">Nama Pembeli</label>
                    <input type="text" id="Nama_pembeli" name="Nama_pembeli" value="{{ old('Nama_pembeli', $pembeli->Nama_pembeli) }}" required class="form-control @error('Nama_pembeli') is-invalid @enderror">
                    @error('Nama_pembeli')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="Alamat_pembeli" class="form-label">Alamat</label>
                    <textarea id="Alamat_pembeli" name="Alamat_pembeli" rows="3" required class="form-control @error('Alamat_pembeli') is-invalid @enderror">{{ old('Alamat_pembeli', $pembeli->Alamat_pembeli) }}</textarea>
                    @error('Alamat_pembeli')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="Telp_pembeli" class="form-label">Telepon</label>
                    <input type="text" id="Telp_pembeli" name="Telp_pembeli" value="{{ old('Telp_pembeli', $pembeli->Telp_pembeli) }}" required class="form-control @error('Telp_pembeli') is-invalid @enderror">
                    @error('Telp_pembeli')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('pembeli.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
