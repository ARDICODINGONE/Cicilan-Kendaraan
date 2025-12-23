@extends('layouts.guest')

@section('content')
  <div class="container-fluid">
    <div class="row mb-4">
      <div class="col-lg-8">
        <div class="card shadow-sm">
          <div class="card-body">
            <h3 class="card-title">MobilKredit</h3>
            <p class="text-muted">Kelola penjualan kendaraan, kredit dan pembayaran cicilan dengan mudah. Buat struk, cetak, dan export laporan PDF.</p>

            <a href="{{ route('login') }}" class="btn btn-primary">Masuk / Coba Sekarang</a>

            <div class="mt-3">
              <span class="badge bg-light text-dark me-2">Manajemen Kredit & Cicilan</span>
              <span class="badge bg-light text-dark me-2">Cetak Struk Thermal</span>
              <span class="badge bg-light text-dark">Export Laporan ke PDF</span>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="card shadow-sm">
          <div class="card-body">
            <h6 class="mb-3">Ringkasan Hari Ini</h6>
            <div class="d-flex justify-content-between">
              <div>
                <div class="text-muted">Penjualan Cash</div>
                <div class="fw-bold">Rp {{ number_format(\App\Models\BeliCash::sum('Cash_bayar') ?? 0,0,',','.') }}</div>
              </div>
              <div>
                <div class="text-muted">Pendapatan Cicilan</div>
                <div class="fw-bold">Rp {{ number_format(\App\Models\BayarCicilan::whereDate('Tgl_cicilan', date('Y-m-d'))->sum('Jumlah_cicilan') ?? 0,0,',','.') }}</div>
              </div>
            </div>
            <div class="text-muted mt-2">Login untuk melihat laporan lengkap dan cetak struk.</div>
          </div>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-md-4">
        <div class="card mb-3 shadow-sm">
          <div class="card-body">
            <h6>Mudah digunakan</h6>
            <p class="text-muted small mb-0">Antarmuka sederhana untuk input data pembeli, mobil, paket kredit, dan pembayaran.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card mb-3 shadow-sm">
          <div class="card-body">
            <h6>Laporan Lengkap</h6>
            <p class="text-muted small mb-0">Export laporan menjadi PDF, filter dan cetak laporan kapan saja.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card mb-3 shadow-sm">
          <div class="card-body">
            <h6>Struk Thermal</h6>
            <p class="text-muted small mb-0">Buat struk pembelian dan cicilan yang rapi untuk printer thermal.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
