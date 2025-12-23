@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex align-items-center justify-content-between">
            <div>
                <h5 class="mb-0">Tambah Mobil</h5>
                <small class="text-muted">Form tambah data mobil</small>
            </div>
            <a href="{{ route('mobil.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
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

            <form action="{{ route('mobil.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Kode Mobil</label>
                    <input name="Kode_mobil" class="form-control" value="{{ $kodekmobilAri }}" readonly required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Merk</label>
                    <input name="Merk" class="form-control" value="{{ old('Merk') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Type</label>
                    <input name="Type" class="form-control" value="{{ old('Type') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Warna</label>
                    <input name="Warna" class="form-control" value="{{ old('Warna') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input name="Harga_mobil" class="form-control" value="{{ old('Harga_mobil') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Gambar</label>
                    <input type="file" name="Gambar" accept="image/*" class="form-control form-control-sm" />
                </div>

                <div class="d-flex gap-2">
                    <button class="btn btn-primary">Simpan</button>
                    <a href="{{ route('mobil.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
