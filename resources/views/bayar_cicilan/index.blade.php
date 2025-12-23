@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">
  <div class="card shadow-sm">
    <div class="card-header d-flex align-items-center justify-content-between">
      <div>
        <h4 class="mb-0">Pembayaran Cicilan</h4>
        <small class="text-muted">Daftar pembayaran cicilan</small>
      </div>
    </div>

    <div class="card-body">
      @if(session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
      @endif

            @include('components.table_search')

            <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>No</th>
              <th>Kode Kredit</th>
              <th>Nama Pembeli</th>
              <th>Paket Kredit</th>
              <th>Jumlah Cicilan (Tenor)</th>
              <th>Cicilan per Bulan</th>
              <th>Total Hutang</th>
              <th>Sisa Hutang</th>
              <th>Status</th>
              <th class="text-center">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($items as $idx => $kAri)
              @php $cAri = $kAri->computed ?? (object)[]; @endphp
              <tr>
                <td>{{ $items->firstItem() + $idx }}</td>
                <td>{{ $kAri->Kode_kredit }}</td>
                <td>{{ optional($kAri->pembeli)->Nama_pembeli ?? '-' }}</td>
                <td>{{ $cAri->paket_kode ?? (optional($kAri->paket)->Kode_paket ?? '-') }}</td>
                <td class="text-center">{{ $cAri->tenor ?? '-' }}</td>
                <td class="text-end">Rp {{ number_format($cAri->cicilan_per_bulan ?? 0,0,',','.') }}</td>
                <td class="text-end">Rp {{ number_format($cAri->total_hutang ?? 0,0,',','.') }}</td>
                <td class="text-end">Rp {{ number_format($cAri->sisa_hutang ?? 0,0,',','.') }}</td>
                <td>
                  @if(!empty($cAri->is_lunas))
                    <span class="badge bg-success">Lunas</span>
                  @else
                    <span class="badge bg-danger">Belum Lunas</span>
                  @endif
                </td>
                <td class="text-center">
                  <a href="{{ route('kredit.show', $kAri->Kode_kredit) }}" class="btn btn-sm btn-outline-primary">Lihat</a>
                  <a href="{{ route('bayar_cicilan.create') }}?selected_kode_kredit={{ $kAri->Kode_kredit }}" class="btn btn-sm btn-outline-success">Bayar</a>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div class="mt-3">
        {{ $items->links() }}
      </div>
    </div>
  </div>
</div>
@endsection
