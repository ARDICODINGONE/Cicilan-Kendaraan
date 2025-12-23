@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex align-items-center justify-content-between">
            <div>
                <h5 class="mb-0">Edit Kredit</h5>
                <small class="text-muted">Perbarui data kredit</small>
            </div>
            <a href="{{ route('kredit.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
        </div>
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('kredit.update', $kredit) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Kode Kredit</label>
                    <input type="text" readonly value="{{ $kredit->Kode_kredit }}" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Pembeli (KTP)</label>
                    <select name="KTP" required class="form-control" readonly>
                        @foreach($pembeli_Ari as $p)
                            <option value="{{ $p->KTP }}" {{ $p->KTP == $kredit->KTP ? 'selected' : '' }}>{{ $p->Nama_pembeli }} ({{ $p->KTP }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Paket</label>
                    <select name="Kode_paket" required class="form-control" readonly>
                        @foreach($pakets as $pk)
                            <option value="{{ $pk->Kode_paket }}" {{ $pk->Kode_paket == $kredit->Kode_paket ? 'selected' : '' }}>{{ $pk->Kode_paket }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Kredit</label>
                    <input type="date" name="Tgl_kredit" value="{{ old('Tgl_kredit', $kredit->Tgl_kredit) }}" required class="form-control" readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto Kopi KTP</label>
                    <input type="file" name="FotoKopi_KTP" accept="image/*" class="form-control form-control-sm">
                    @if($kredit->FotoKopi_KTP)
                        <div class="mt-2">
                            <img src="{{ file_exists(public_path('storage/'.$kredit->FotoKopi_KTP)) ? asset('storage/'.$kredit->FotoKopi_KTP) : route('kredit.file', basename($kredit->FotoKopi_KTP)) }}" alt="KTP" class="img-fluid rounded" style="max-height:120px">
                        </div>
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto Kopi Slip Gaji</label>
                    <input type="file" name="FotoKopi_slip_gaji" accept="image/*" class="form-control form-control-sm">
                    @if($kredit->FotoKopi_slip_gaji)
                        <div class="mt-2">
                            <img src="{{ file_exists(public_path('storage/'.$kredit->FotoKopi_slip_gaji)) ? asset('storage/'.$kredit->FotoKopi_slip_gaji) : route('kredit.file', basename($kredit->FotoKopi_slip_gaji)) }}" alt="Slip" class="img-fluid rounded" style="max-height:120px">
                        </div>
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label">Fotokopi KK</label>
                    <input type="file" name="Fotokopi_kk" accept="image/*" class="form-control form-control-sm">
                    @if($kredit->Fotokopi_kk)
                        <div class="mt-2">
                            <img src="{{ file_exists(public_path('storage/'.$kredit->Fotokopi_kk)) ? asset('storage/'.$kredit->Fotokopi_kk) : route('kredit.file', basename($kredit->Fotokopi_kk)) }}" alt="KK" class="img-fluid rounded" style="max-height:120px">
                        </div>
                    @endif
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('kredit.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
