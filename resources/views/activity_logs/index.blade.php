@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <h4 class="mb-0">Activity Logs</h4>
            <small class="text-muted">Riwayat aktivitas pengguna (admin)</small>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-2">
                    <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control">
                </div>
                <div class="col-md-2">
                    <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control">
                </div>
                <div class="col-md-3">
                    <input type="text" name="path" value="{{ request('path') }}" placeholder="Path / action" class="form-control">
                </div>
                <div class="col-md-2">
                    <select name="method" class="form-control">
                        <option value="">Semua method</option>
                        <option value="POST" {{ request('method')=='POST' ? 'selected' : '' }}>POST</option>
                        <option value="PUT" {{ request('method')=='PUT' ? 'selected' : '' }}>PUT</option>
                        <option value="PATCH" {{ request('method')=='PATCH' ? 'selected' : '' }}>PATCH</option>
                        <option value="DELETE" {{ request('method')=='DELETE' ? 'selected' : '' }}>DELETE</option>
                    </select>
                </div>
                <div class="col-md-3 text-end">
                    <button class="btn btn-primary btn-sm">Filter</button>
                    <a href="{{ route('activity_logs.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                </div>
            </form>

            @include('components.table_search')

            <div class="table-responsive">
                <table class="table table-striped align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width:60px">No</th>
                            <th style="width:80px">ID</th>
                            <th>Waktu</th>
                            <th>User</th>
                            <th>Method</th>
                            <th>Path</th>
                            <th>Action</th>
                            <th class="text-center" style="width:120px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($logs as $logAri)
                            <tr>
                                <td>{{ (isset($logs) && method_exists($logs,'firstItem')) ? ($logs->firstItem() + $loop->index) : $loop->iteration }}</td>
                                <td>{{ $logAri->id }}</td>
                                <td>{{ $logAri->created_at }}</td>
                                <td>{{ optional($logAri->user)->name ?? 'Guest' }}</td>
                                <td>{{ $logAri->method }}</td>
                                <td>{{ $logAri->path }}</td>
                                <td>{{ $logAri->action }}</td>
                                <td class="text-center">
                                    <a href="{{ route('activity_logs.show', $logAri->id) }}" class="btn btn-sm btn-outline-primary">Lihat</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3 d-flex justify-content-end gap-2">
                @if (!$logs->onFirstPage())
                    <a href="{{ $logs->previousPageUrl() }}" class="btn btn-sm btn-outline-secondary">Previous</a>
                @endif

                @if ($logs->hasMorePages())
                    <a href="{{ $logs->nextPageUrl() }}" class="btn btn-sm btn-primary">Next</a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
