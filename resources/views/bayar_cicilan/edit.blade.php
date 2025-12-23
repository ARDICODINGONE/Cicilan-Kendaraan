@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">
  <div class="card shadow-sm">
    <div class="card-header d-flex align-items-center justify-content-between">
      <div>
        <h5 class="mb-0">Edit Pembayaran Cicilan</h5>
        <small class="text-muted">Ubah data pembayaran</small>
      </div>
      <a href="{{ route('bayar_cicilan.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>
    <div class="card-body">

      @if($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">
            @foreach($errors->all() as $err)
              <li>{{ $err }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('bayar_cicilan.update', $bayarCicilan->Kode_cicilan) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Kode Cicilan</label>
            <input readonly name="Kode_cicilan" value="{{ $bayarCicilan->Kode_cicilan }}" class="form-control">
          </div>

          <div class="col-md-6">
            <label class="form-label">Kredit</label>
            <input readonly value="{{ $bayarCicilan->Kode_kredit }}" class="form-control bg-light">
          </div>

          <div class="col-md-6">
            <label class="form-label">Tanggal</label>
            <input required type="date" name="Tgl_cicilan" class="form-control" value="{{ old('Tgl_cicilan', $bayarCicilan->Tgl_cicilan) }}">
          </div>

          <div class="col-md-6">
            <label class="form-label">Jumlah</label>
            <input required type="number" name="Jumlah_cicilan" step="0.01" class="form-control" value="{{ old('Jumlah_cicilan', $bayarCicilan->Jumlah_cicilan) }}">
          </div>

          <div class="col-md-6">
            <label class="form-label">Cicilan Ke</label>
            <input type="number" id="Cicilan_ke" name="Cicilan_ke" class="form-control" value="{{ old('Cicilan_ke', $bayarCicilan->Cicilan_ke) }}">
          </div>

          <div class="col-md-6">
            <label class="form-label">Sisa Ke</label>
            <input type="number" id="Cicilan_sisa_ke" name="Cicilan_sisa_ke" class="form-control" value="{{ old('Cicilan_sisa_ke', $bayarCicilan->Cicilan_sisa_ke) }}">
          </div>

          <div class="col-12">
            <label class="form-label">Sisa Harga</label>
            <input type="number" id="Cicilan_sisa_harga" name="Cicilan_sisa_harga" step="0.01" class="form-control" value="{{ old('Cicilan_sisa_harga', $bayarCicilan->Cicilan_sisa_harga) }}" readonly>
          </div>

          <div class="col-12 text-end">
            <a href="{{ route('bayar_cicilan.index') }}" class="btn btn-outline-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection
