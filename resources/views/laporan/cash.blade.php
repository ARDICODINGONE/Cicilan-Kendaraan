@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex align-items-center justify-content-between">
            <div>
                <h5 class="mb-0">Laporan Beli Cash</h5>
                <small class="text-muted">Daftar pembelian cash</small>
            </div>
            <div>
                <a href="{{ route('laporan.cash.pdf') }}" class="btn btn-primary btn-sm" target="_blank" rel="noopener">Export PDF</a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Pembeli</th>
                            <th>Mobil</th>
                            <th class="text-end">Harga</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $itAri)
                        <tr>
                            <td>{{ $itAri->Kode_beli ?? $itAri->Kode_cash ?? '-' }}</td>
                            <td>{{ optional($itAri->pembeli)->Nama_pembeli ?? '-' }}</td>
                            <td>{{ optional($itAri->mobil)->Merk ?? '-' }}</td>
                            <td class="text-end">Rp {{ number_format($itAri->Harga_beli ?? $itAri->Harga_cash ?? $itAri->Cash_bayar ?? 0,0,',','.') }}</td>
                            <td>{{ \Illuminate\Support\Carbon::parse($itAri->Cash_tgl ?? $itAri->Tgl_cash ?? now())->format('d M Y') }}</td>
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
