@extends('layouts.app')

@section('content')
  <div class="container-fluid px-4 py-4">
    <div class="card shadow-sm">
      <div class="card-header d-flex align-items-center justify-content-between">
        <div>
          <h5 class="mb-0">Detail Pembayaran</h5>
        </div>
        <div>
          <a href="{{ route('bayar_cicilan.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
          <a href="{{ route('bayar_cicilan.cetak', $item->Kode_cicilan) }}" class="btn btn-primary btn-sm ms-2" target="_blank" rel="noopener">Cetak Struk</a>
        </div>
      </div>
      <div class="card-body">
        @include('bayar_cicilan._detail')
      </div>
    </div>
  </div>
@endsection
