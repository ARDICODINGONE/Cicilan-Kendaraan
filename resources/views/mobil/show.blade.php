@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="card shadow-sm">
        <div class="card-header">
            <h5 class="mb-0">Detail Mobil</h5>
        </div>
        <div class="card-body">
            @if($mobil->Gambar)
                <div class="mb-4 text-center">
                    @php $publicPath = public_path('storage/' . $mobil->Gambar); @endphp
                    @if(file_exists($publicPath))
                        <img src="{{ asset('storage/'.$mobil->Gambar) }}" alt="Gambar mobil" class="img-fluid rounded" style="max-height:280px; width:auto">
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
                            <img src="{{ $src }}" alt="Gambar mobil" class="img-fluid rounded" style="max-height:280px; width:auto">
                        @else
                            <img src="{{ route('mobil.image', basename($mobil->Gambar)) }}" alt="Gambar mobil" class="img-fluid rounded" style="max-height:280px; width:auto">
                        @endif
                    @endif
                </div>
            @endif

            <div class="row">
                <div class="col-md-6 mb-3">
                    <strong>Kode</strong>
                    <div>{{ $mobil->Kode_mobil }}</div>
                </div>
                <div class="col-md-6 mb-3">
                    <strong>Merk</strong>
                    <div>{{ $mobil->Merk }}</div>
                </div>
                <div class="col-md-6 mb-3">
                    <strong>Type</strong>
                    <div>{{ $mobil->Type }}</div>
                </div>
                <div class="col-md-6 mb-3">
                    <strong>Warna</strong>
                    <div>{{ $mobil->Warna }}</div>
                </div>
                <div class="col-12 mb-3">
                    <strong>Harga</strong>
                    <div>Rp {{ number_format($mobil->Harga_mobil,0,',','.') }}</div>
                </div>
            </div>

            <div class="mt-3">
                <a href="{{ route('mobil.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection
