@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex align-items-center justify-content-between">
            <div>
                <h5 class="mb-0">Beli Cash</h5>
                <small class="text-muted">Kelola data pembelian cash pelanggan</small>
            </div>
            <a href="{{ route('beli_cash.create') }}" class="btn btn-primary btn-sm">Tambah Beli Cash</a>
        </div>

        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @include('components.table_search')

            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width:60px">No</th>
                            <th>Kode</th>
                            <th>Pembeli (KTP)</th>
                            <th>Mobil</th>
                            <th>Tanggal</th>
                            <th class="text-end">Bayar</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $item_ari)
                            <tr>
                                <td>{{ (isset($items) && method_exists($items,'firstItem')) ? ($items->firstItem() + $loop->index) : $loop->iteration }}</td>
                                <td>{{ $item_ari->Kode_cash }}</td>
                                <td>{{ $item_ari->KTP }} - {{ optional($item_ari->pembeli)->Nama_pembeli ?? '' }}</td>
                                <td>{{ $item_ari->Kode_mobil }} - {{ optional($item_ari->mobil)->Merk ?? '' }}</td>
                                <td>{{ $item_ari->Cash_tgl }}</td>
                                <td class="text-end">Rp {{ number_format($item_ari->Cash_bayar ?? 0,0,',','.') }}</td>
                                <td class="text-center">
                                    <a href="{{ route('beli_cash.show', $item_ari->Kode_cash) }}" class="btn btn-sm btn-outline-secondary me-1">Lihat</a>
                                    {{-- <a href="{{ route('beli_cash.edit', $item_ari->Kode_cash) }}" class="btn btn-sm btn-outline-primary me-1">Edit</a> --}}
                                    {{-- <form action="{{ route('beli_cash.destroy', $item_ari->Kode_cash) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Hapus data?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form> --}}
                                    <a href="{{ route('beli_cash.cetak', $item_ari->Kode_cash) }}" class="btn btn-primary ms-2" target="_blank" rel="noopener">Cetak Struk</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $items->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
