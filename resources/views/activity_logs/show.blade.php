@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="mb-3">Detail Activity Log #{{ $log->id }}</h5>
            <dl class="row">
                <dt class="col-sm-3">Waktu</dt>
                <dd class="col-sm-9">{{ $log->created_at }}</dd>

                <dt class="col-sm-3">User</dt>
                <dd class="col-sm-9">{{ optional($log->user)->name ?? 'Guest' }} (ID: {{ $log->user_id }})</dd>

                <dt class="col-sm-3">Method</dt>
                <dd class="col-sm-9">{{ $log->method }}</dd>

                <dt class="col-sm-3">Path</dt>
                <dd class="col-sm-9">{{ $log->path }}</dd>

                <dt class="col-sm-3">Action</dt>
                <dd class="col-sm-9">{{ $log->action }}</dd>

                <dt class="col-sm-3">IP</dt>
                <dd class="col-sm-9">{{ $log->ip_address }}</dd>

                <dt class="col-sm-3">User Agent</dt>
                <dd class="col-sm-9"><small>{{ $log->user_agent }}</small></dd>

                <dt class="col-sm-3">Meta</dt>
                <dd class="col-sm-9">
                    <pre style="white-space:pre-wrap">{{ json_encode($log->meta, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                </dd>
            </dl>

            <a href="{{ route('activity_logs.index') }}" class="btn btn-outline-secondary">Kembali</a>
        </div>
    </div>
</div>
@endsection
