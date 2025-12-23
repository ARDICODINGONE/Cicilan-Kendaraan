@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex align-items-center justify-content-between">
            <div>
                <h5 class="mb-0">Daftar Petugas</h5>
                <small class="text-muted">Kelola akun petugas sistem</small>
            </div>
            <a href="{{ route('petugas.create') }}" class="btn btn-primary btn-sm">Tambah Petugas</a>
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
                            <th style="width:80px">No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Hak Akses</th>
                            <th style="width:200px" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($petugass as $petugaAri)
                            <tr>
                                <td>{{ ($petugass->currentPage() - 1) * $petugass->perPage() + $loop->iteration }}</td>
                                <td>{{ $petugaAri->name }}</td>
                                <td>{{ $petugaAri->email }}</td>
                                <td>{{ $petugaAri->hak_akses }}</td>
                                <td class="text-center">
                                    <a href="{{ route('petugas.show', $petugaAri->getKey()) }}" class="btn btn-sm btn-outline-primary me-1">Lihat</a>
                                    <a href="{{ route('petugas.edit', $petugaAri->getKey()) }}" class="btn btn-sm btn-outline-warning me-1">Edit</a>
                                    <form action="{{ route('petugas.destroy', $petugaAri->getKey()) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Hapus petugas?')">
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
                {{ $petugass->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
