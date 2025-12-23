@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex align-items-center justify-content-between">
            <div>
                <h5 class="mb-0">Tambah Kredit</h5>
                <small class="text-muted">Form tambah kredit</small>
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

            <form action="{{ route('kredit.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row gx-3">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kode Kredit</label>
                        <input type="text" name="Kode_kredit" value="{{ $kodekreditAri }}" readonly required class="form-control">
                    </div>

                

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Pembeli (KTP)</label>
                        <select id="KTP" name="KTP" required class="form-control">
                            <option value="">-- pilih pembeli --</option>
                            @foreach($pembeli_Ari as $p)
                                <option value="{{ $p->KTP }}" data-nama="{{ $p->Nama_pembeli }}">{{ $p->Nama_pembeli }} ({{ $p->KTP }})</option>
                            @endforeach
                        </select>
                        <small id="pembeli_info" class="form-text text-muted mt-1">Pilih pembeli untuk melihat detail.</small>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Paket</label>
                        <select id="Kode_paket" name="Kode_paket" required class="form-control">
                            <option value="">-- pilih paket --</option>
                            @foreach($pakets as $pk)
                                <option value="{{ $pk->Kode_paket }}" data-mobil="{{ optional($pk->mobil)->Merk }}" data-nilai="{{ $pk->Nilai_cicilan }}">{{ $pk->Kode_paket }} - {{ optional($pk->mobil)->Merk }} — Rp {{ number_format($pk->Nilai_cicilan,0,',','.') }}</option>
                            @endforeach
                        </select>
                        <small id="paket_info" class="form-text text-muted mt-1">Pilih paket untuk melihat estimasi cicilan.</small>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Kredit</label>
                        <input type="date" name="Tgl_kredit" value="{{ old('Tgl_kredit', date('Y-m-d')) }}" required class="form-control" readonly>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Foto Kopi KTP</label>
                        <input type="file" name="FotoKopi_KTP" accept="image/*" class="form-control form-control-sm">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Foto Kopi Slip Gaji</label>
                        <input type="file" name="FotoKopi_slip_gaji" accept="image/*" class="form-control form-control-sm">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Fotokopi KK</label>
                        <input type="file" name="Fotokopi_kk" accept="image/*" class="form-control form-control-sm">
                    </div>

                    <div class="col-12 d-flex justify-content-end gap-2">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="{{ route('kredit.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>

@endsection
