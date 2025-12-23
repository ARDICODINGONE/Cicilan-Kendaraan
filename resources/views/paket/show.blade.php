@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="card shadow-sm">
        <div class="card-header">
            <h5 class="mb-0">Detail Paket Kredit</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <strong>Kode</strong>
                    <div>{{ $paket->Kode_paket }}</div>
                </div>
                <div class="col-md-6 mb-3">
                    <strong>Harga Paket</strong>
                    <div>Rp {{ number_format($paket->mobil->Harga_mobil,0,',','.') }}</div>
                </div>
                <div class="col-md-6 mb-3">
                    <strong>Uang Muka</strong>
                    <div>Rp {{ number_format($paket->Uang_muka,0,',','.') }}</div>
                </div>
                <div class="col-md-6 mb-3">
                    <strong>Jumlah Cicilan</strong>
                    <div>{{ $paket->Paket_jumlah_cicilan }}</div>
                </div>
                <div class="col-md-6 mb-3">
                    <strong>Bunga</strong>
                    <div>{{ $paket->Bunga }} %</div>
                </div>
                <div class="col-12 mb-3">
                    <strong>Nilai Cicilan</strong>
                    <div>Rp {{ number_format($paket->Nilai_cicilan,0,',','.') }}</div>
                </div>
            </div>

            <div class="mt-3">
                <a href="{{ route('paket.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection
