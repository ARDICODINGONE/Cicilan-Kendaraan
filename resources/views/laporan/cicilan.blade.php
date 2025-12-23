@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex align-items-center justify-content-between">
            <div>
                <h5 class="mb-0">Laporan Pembayaran Cicilan</h5>
                <small class="text-muted">Daftar pembayaran cicilan</small>
            </div>
            <div>
                <a href="{{ route('laporan.cicilan.pdf') }}" class="btn btn-primary btn-sm" target="_blank" rel="noopener">Export PDF</a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Kredit</th>
                            <th>Pembeli</th>
                            <th>Tanggal</th>
                            <th class="text-end">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $itAri)
                        <tr>
                            <td>{{ $itAri->Kode_cicilan }}</td>
                            <td>{{ optional($itAri->kredit)->Kode_kredit ?? '-' }}</td>
                            <td>{{ optional($itAri->kredit->pembeli)->Nama_pembeli ?? '' }}</td>
                            <td>{{ \Illuminate\Support\Carbon::parse($itAri->Tgl_cicilan)->format('d M Y') }}</td>
                            <td class="text-end">Rp {{ number_format($itAri->Jumlah_cicilan,0,',','.') }}</td>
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
