@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex align-items-center justify-content-between">
            <div>
                <h4 class="mb-0">Daftar Pembeli</h4>
                <small class="text-muted">Manajemen data pembeli</small>
            </div>
            <a href="{{ route('pembeli.create') }}" class="btn btn-primary btn-sm">Tambah Pembeli</a>
        </div>

        <div class="card-body">
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if($pembeli->count())
                @include('components.table_search')

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>KTP</th>
                                <th>Nama Pembeli</th>
                                <th>Alamat</th>
                                <th>Telepon</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pembeli as $itemAri)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $itemAri->KTP }}</td>
                                    <td>{{ $itemAri->Nama_pembeli }}</td>
                                    <td>{{ $itemAri->Alamat_pembeli }}</td>
                                    <td>{{ $itemAri->Telp_pembeli }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('pembeli.show', $itemAri->KTP) }}" class="btn btn-sm btn-outline-primary me-1">Lihat</a>
                                        <a href="{{ route('pembeli.edit', $itemAri->KTP) }}" class="btn btn-sm btn-outline-warning me-1">Edit</a>
                                        <form action="{{ route('pembeli.destroy', $itemAri->KTP) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Yakin hapus?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info">Belum ada data pembeli</div>
            @endif
            <div class="mt-3">
                @if(method_exists($pembeli, 'links'))
                    {{ $pembeli->links() }}
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
