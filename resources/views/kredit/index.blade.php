@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex align-items-center justify-content-between">
            <div>
                <h4 class="mb-0">Daftar Kredit</h4>
                <small class="text-muted">Manajemen kredit dan status</small>
            </div>
            <a href="{{ route('kredit.create') }}" class="btn btn-primary btn-sm">Tambah Kredit</a>
        </div>

        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success" role="alert">{{ session('success') }}</div>
            @endif

            @include('components.table_search')

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width:60px">No</th>
                            <th>Kode</th>
                            <th>Pembeli</th>
                            <th>Mobil</th>
                            <th>Paket</th>
                            <th class="text-end">Cicilan</th>
                            <th>Tanggal</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kredits as $kreditAri)
                            <tr>
                                <td>{{ (isset($kredits) && method_exists($kredits,'firstItem')) ? ($kredits->firstItem() + $loop->index) : $loop->iteration }}</td>
                                <td>{{ $kreditAri->Kode_kredit }}</td>
                                <td>{{ optional($kreditAri->pembeli)->Nama_pembeli ?? $kreditAri->KTP }}</td>
                                <td>{{ optional($kreditAri->paket->mobil)->Merk ?? '-' }}</td>
                                <td>{{ optional($kreditAri->paket)->Kode_paket ?? '-' }}</td>
                                <td class="text-end">{{ number_format(optional($kreditAri->paket)->Nilai_cicilan ?? 0) }}</td>
                                <td>{{ \Illuminate\Support\Carbon::parse($kreditAri->Tgl_kredit)->format('d M Y') }}</td>
                                <td class="text-center">
                                    <a href="{{ route('kredit.show', $kreditAri) }}" class="btn btn-sm btn-outline-primary me-1">Lihat</a>
                                    
                                    <a href="{{ route('kredit.edit', $kreditAri) }}" class="btn btn-sm btn-outline-warning me-1">Edit</a>
                                    <a href="{{ route('bayar_cicilan.create', ['selected_kode_kredit' => $kreditAri->Kode_kredit]) }}" class="btn btn-sm btn-outline-success me-1">Bayar</a>
                                    
                                    
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $kredits->links() }}
            </div>
        </div>
    </div>
</div>

@endsection
