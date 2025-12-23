@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <h4 class="mb-0">Dashboard</h4>
            <small class="text-muted">Statistik utama</small>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="card border-left-primary shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <i class="fas fa-file-invoice-dollar fa-2x text-primary"></i>
                        </div>
                        <div>
                            <div class="text-muted small">Total Kredit Aktif</div>
                            <div class="h4 fw-bold">{{ number_format($total_kredit_aktif ?? 0) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-left-success shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <i class="fas fa-check-circle fa-2x text-success"></i>
                        </div>
                        <div>
                            <div class="text-muted small">Total Kredit Lunas</div>
                            <div class="h4 fw-bold">{{ number_format($total_kredit_lunas ?? 0) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-left-info shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <i class="fas fa-wallet fa-2x text-info"></i>
                        </div>
                        <div>
                            <div class="text-muted small">Pendapatan Cicilan (Bulan Ini)</div>
                            <div class="h4 fw-bold">Rp {{ number_format($total_pendapatan_cicilan_bulan_ini ?? 0,0,',','.') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-left-warning shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <i class="fas fa-cash-register fa-2x text-warning"></i>
                        </div>
                        <div>
                            <div class="text-muted small">Total Penjualan Cash</div>
                            <div class="h4 fw-bold">Rp {{ number_format($total_penjualan_cash ?? 0,0,',','.') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-left-secondary shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <i class="fas fa-users fa-2x text-secondary"></i>
                        </div>
                        <div>
                            <div class="text-muted small">Total Pembeli</div>
                            <div class="h4 fw-bold">{{ number_format($total_pembeli ?? 0) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <div class="row g-3">
            <div class="col-lg-6">
                <div class="card shadow-sm mb-3">
                    <div class="card-body">
                        <h6 class="mb-3">Penjualan Mobil (Kredit vs Cash)</h6>
                        <canvas id="chartBarPenjualan" height="160"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h6 class="mb-3">Cicilan Lunas vs Belum Lunas</h6>
                        <canvas id="chartPieLunas" height="160"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<!-- Chart.js CDN -->
<script src="{{ asset('sb-admin-2/js/chart.umd.min.js') }}"></script>
<script>
    (function () {
        // Data from server
        const penjualanCounts = @json([$penjualan_kredit_count ?? 0, $penjualan_cash_count ?? 0]);
        const lunasCount = @json([$total_kredit_lunas ?? 0, $total_kredit_aktif ?? 0]);

        // Bar chart - penjualan
        const ctxBar = document.getElementById('chartBarPenjualan');
        if (ctxBar) {
            new Chart(ctxBar, {
                type: 'bar',
                data: {
                    labels: ['Kredit','Cash'],
                    datasets: [{ label: 'Jumlah Penjualan', data: penjualanCounts, backgroundColor: ['#1cc88a','#f6c23e'] }]
                },
                options: { scales: { y: { beginAtZero: true } }, plugins: { legend: { display: false } } }
            });
        }

        // Pie chart - lunas vs belum
        const ctxPie = document.getElementById('chartPieLunas');
        if (ctxPie) {
            new Chart(ctxPie, {
                type: 'pie',
                data: {
                    labels: ['Lunas','Belum Lunas'],
                    datasets: [{ data: lunasCount, backgroundColor: ['#36b9cc','#e74a3b'] }]
                },
                options: { plugins: { legend: { position: 'bottom' } } }
            });
        }
    })();
</script>
@endpush
