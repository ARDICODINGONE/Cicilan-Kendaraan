@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex align-items-center justify-content-between">
            <div>
                <h4 class="mb-0">Daftar Mobil</h4>
                <small class="text-muted">Manajemen data mobil</small>
            </div>
            @if (auth()->user()->isAdmin())
            <a href="{{ route('mobil.create') }}" class="btn btn-primary btn-sm">Tambah Mobil</a>
            @endif
        </div>

        <div class="card-body">
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @include('components.table_search')

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width:60px">No</th>
                            <th>Kode</th>
                            <th>Merk</th>
                            <th>Type</th>
                            <th>Warna</th>
                            <th class="text-end">Harga</th>
                            <th>Gambar</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($mobils as $mobilAri)
                            <tr>
                                <td>{{ (isset($mobils) && method_exists($mobils,'firstItem')) ? ($mobils->firstItem() + $loop->index) : $loop->iteration }}</td>
                                <td>{{ $mobilAri->Kode_mobil }}</td>
                                <td>{{ $mobilAri->Merk }}</td>
                                <td>{{ $mobilAri->Type }}</td>
                                <td>{{ $mobilAri->Warna }}</td>
                                @php
                                    // sanitize harga: extract digits only so number_format receives an integer
                                    $raw = $mobilAri->Harga_mobil ?? 0;
                                    $digits = preg_replace('/\D/', '', (string) $raw);
                                    $hargaInt = $digits === '' ? 0 : (int) $digits;
                                @endphp
                                <td class="text-end">Rp {{ number_format($hargaInt,0,',','.') }}</td>
                                <td style="width:120px">
                                    @if($mobilAri->Gambar)
                                        @php $publicPathAri = public_path('storage/' . $mobilAri->Gambar); @endphp
                                        @if(file_exists($publicPathAri))
                                            <img src="{{ asset('storage/'.$mobilAri->Gambar) }}" alt="Gambar" class="img-fluid rounded" style="height:56px; width:88px; object-fit:cover">
                                        @else
                                            @php
                                                $storagePathAri = storage_path('app/public/mobils/' . basename($mobilAri->Gambar));
                                                if (file_exists($storagePathAri)) {
                                                    $typeAri = mime_content_type($storagePathAri) ?: 'image/jpeg';
                                                    $dataAri = base64_encode(file_get_contents($storagePathAri));
                                                    $srcAri = 'data:' . $typeAri . ';base64,' . $dataAri;
                                                } else {
                                                    $srcAri = null;
                                                }
                                            @endphp
                                            @if($srcAri)
                                                <img src="{{ $srcAri }}" alt="Gambar" class="img-fluid rounded" style="height:56px; width:88px; object-fit:cover">
                                            @else
                                                <img src="{{ route('mobil.image', basename($mobilAri->Gambar)) }}" alt="Gambar" class="img-fluid rounded" style="height:56px; width:88px; object-fit:cover">
                                            @endif
                                        @endif
                                    @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height:56px; width:88px">No image</div>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('mobil.show', $mobilAri) }}" class="btn btn-sm btn-outline-primary me-1">Lihat</a>
                                    @if (auth()->user()->isAdmin())
                                    <a href="{{ route('mobil.edit', $mobilAri) }}" class="btn btn-sm btn-outline-warning me-1">Edit</a>
                                    <form action="{{ route('mobil.destroy', $mobilAri) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Hapus mobil?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $mobils->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
