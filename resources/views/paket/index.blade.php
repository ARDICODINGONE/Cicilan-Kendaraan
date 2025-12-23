@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex align-items-center justify-content-between">
            <div>
                <h4 class="mb-0">Daftar Paket Kredit</h4>
                <small class="text-muted">Pengaturan paket kredit</small>
            </div>
            <a href="{{ route('paket.create') }}" class="btn btn-primary btn-sm">Tambah Paket</a>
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
                            <th>Uang Muka</th>
                            <th>Cicilan</th>
                            <th>Bunga</th>
                            <th class="text-end">Nilai Cicilan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pakets as $paketAri)
                            <tr>
                                <td>{{ (isset($pakets) && method_exists($pakets,'firstItem')) ? ($pakets->firstItem() + $loop->index) : $loop->iteration }}</td>
                                <td>{{ $paketAri->Kode_paket }}</td>
                                <td>Rp {{ number_format($paketAri->Uang_muka,0,',','.') }}</td>
                                <td>{{ $paketAri->Paket_jumlah_cicilan }} bulan</td>
                                <td>{{ $paketAri->Bunga }} %</td>
                                <td class="text-end">Rp {{ number_format($paketAri->Nilai_cicilan,0,',','.') }}</td>
                                <td class="text-center">
                                    <a href="{{ route('paket.show', $paketAri) }}" class="btn btn-sm btn-outline-primary me-1">Lihat</a>
                                    <a href="{{ route('paket.edit', $paketAri) }}" class="btn btn-sm btn-outline-warning me-1">Edit</a>
                                    <form action="{{ route('paket.destroy', $paketAri) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Hapus paket kredit?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $pakets->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
