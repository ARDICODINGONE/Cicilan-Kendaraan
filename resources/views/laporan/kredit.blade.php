@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex align-items-center justify-content-between">
            <div>
                <h5 class="mb-0">Laporan Kredit</h5>
                <small class="text-muted">Daftar kredit</small>
            </div>
            <div>
                <a href="{{ route('laporan.kredit.pdf') }}" class="btn btn-primary btn-sm" target="_blank" rel="noopener">Export PDF</a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode Kredit</th>
                            <th>Pembeli</th>
                            <th>Mobil</th>
                            <th>Paket</th>
                            <th class="text-end">Nilai Cicilan</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $kAri)
                        <tr>
                            <td>{{ $kAri->Kode_kredit }}</td>
                            <td>{{ optional($kAri->pembeli)->Nama_pembeli ?? '-' }}</td>
                            <td>{{ optional($kAri->paket->mobil)->Merk ?? '-' }}</td>
                            <td>{{ optional($kAri->paket)->Kode_paket ?? '-' }}</td>
                            <td class="text-end">Rp {{ number_format(optional($kAri->paket)->Nilai_cicilan ?? 0,0,',','.') }}</td>
                            <td>{{ \Illuminate\Support\Carbon::parse($kAri->Tgl_kredit)->format('d M Y') }}</td>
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
