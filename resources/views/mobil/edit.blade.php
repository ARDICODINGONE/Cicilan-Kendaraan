@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex align-items-center justify-content-between">
            <div>
                <h5 class="mb-0">Edit Mobil</h5>
                <small class="text-muted">Perbarui data mobil</small>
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

            <form action="{{ route('mobil.update', $mobil) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Kode Mobil</label>
                    <input class="form-control" value="{{ $mobil->Kode_mobil }}" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Merk</label>
                    <input name="Merk" class="form-control" value="{{ old('Merk', $mobil->Merk) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Type</label>
                    <input name="Type" class="form-control" value="{{ old('Type', $mobil->Type) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Warna</label>
                    <input name="Warna" class="form-control" value="{{ old('Warna', $mobil->Warna) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input name="Harga_mobil" class="form-control" value="{{ old('Harga_mobil', $mobil->Harga_mobil) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Gambar (opsional)</label>
                    @if($mobil->Gambar)
                        <div class="mb-2">
                            @php $publicPath = public_path('storage/' . $mobil->Gambar); @endphp
                            @if(file_exists($publicPath))
                                <img src="{{ asset('storage/'.$mobil->Gambar) }}" alt="Gambar mobil" class="img-fluid rounded" style="max-height:120px">
                            @else
                                @php
                                    $storagePath = storage_path('app/public/mobils/' . basename($mobil->Gambar));
                                    if (file_exists($storagePath)) {
                                        $type = mime_content_type($storagePath) ?: 'image/jpeg';
                                        $data = base64_encode(file_get_contents($storagePath));
                                        $src = 'data:' . $type . ';base64,' . $data;
                                    } else {
                                        $src = null;
                                    }
                                @endphp
                                @if($src)
                                    <img src="{{ $src }}" alt="Gambar mobil" class="img-fluid rounded" style="max-height:120px">
                                @else
                                    <img src="{{ route('mobil.image', basename($mobil->Gambar)) }}" alt="Gambar mobil" class="img-fluid rounded" style="max-height:120px">
                                @endif
                            @endif
                        </div>
                    @endif
                    <input type="file" name="Gambar" accept="image/*" class="form-control form-control-sm" />
                </div>

                <div class="d-flex gap-2">
                    <button class="btn btn-primary">Perbarui</button>
                    <a href="{{ route('mobil.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
