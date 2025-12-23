<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Pembeli\PembeliController;
use App\Http\Controllers\MobilController;
use Illuminate\Support\Facades\Route;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\Kredit;
use App\Models\BayarCicilan;
use App\Models\BeliCash;
use App\Models\Pembeli;

Route::get('/', function () {
    return view('welcome');
});

// Fallback route to serve mobil images directly from storage when symlink isn't present
Route::get('mobils/image/{filename}', action: [App\Http\Controllers\MobilController::class, 'image'])->name('mobil.image');

// Debug route: list files in storage/app/public/mobils
Route::get('debug/mobils', [App\Http\Controllers\MobilController::class, 'listImages'])->name('mobil.debug');
// Fallback route to serve kredit files directly from storage when symlink isn't present
Route::get('kredit/file/{filename}', [App\Http\Controllers\KreditController::class, 'file'])->name('kredit.file');

Route::get('/dashboard', function () {
    // KPI calculations
    $kredits = Kredit::with(['paket.mobil', 'bayarCicilans'])->get();

    $total_kredit_aktif = 0;
    $total_kredit_lunas = 0;

    foreach ($kredits as $k) {
        $harga = (float) (optional($k->paket->mobil)->Harga_mobil ?? 0);
        $uang = (float) (optional($k->paket)->Uang_muka ?? 0);
        $nilai = (float) (optional($k->paket)->Nilai_cicilan ?? 0);
        $tenor = (int) (optional($k->paket)->Paket_jumlah_cicilan ?? 0);
        $bungaPct = (float) (optional($k->paket)->Bunga ?? 0);
        $principal = max(0, $harga - $uang);

        if ($nilai > 0 && $tenor > 0) {
            $totalHutang = round($nilai * $tenor, 2);
        } else {
            $totalHutang = round($principal + ($principal * ($bungaPct / 100)), 2);
        }

        $paidSum = (float) $k->bayarCicilans->sum(function($p){ return (float) ($p->Jumlah_cicilan ?? 0); });

        if ($paidSum >= $totalHutang) {
            $total_kredit_lunas++;
        } else {
            $total_kredit_aktif++;
        }
    }

    $start = Carbon::now()->startOfMonth()->toDateString();
    $end = Carbon::now()->endOfMonth()->toDateString();

    $total_pendapatan_cicilan_bulan_ini = (float) BayarCicilan::whereBetween('Tgl_cicilan', [$start, $end])->sum('Jumlah_cicilan');

    $total_penjualan_cash = (float) BeliCash::sum('Cash_bayar');

    $total_pembeli = Pembeli::count();

    // Grafik: penjualan mobil (jumlah) - Kredit vs Cash
    $penjualan_cash_count = BeliCash::count();
    $penjualan_kredit_count = Kredit::count();

    return view('dashboard', compact(
        'total_kredit_aktif',
        'total_kredit_lunas',
        'total_pendapatan_cicilan_bulan_ini',
        'total_penjualan_cash',
        'total_pembeli',
        'penjualan_cash_count',
        'penjualan_kredit_count'
    ));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', \App\Http\Middleware\LogActivity::class])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Resources accessible by both admin and petugas
    Route::resource('pembeli', PembeliController::class)->parameters(['pembeli' => 'pembeli:KTP'])->middleware(\App\Http\Middleware\CheckRole::class . ':admin,petugas');
    Route::resource('mobil', MobilController::class)->middleware(\App\Http\Middleware\CheckRole::class . ':admin,petugas');
    Route::resource('paket', App\Http\Controllers\PaketController::class)->middleware(\App\Http\Middleware\CheckRole::class . ':admin,petugas');
    Route::resource('kredit', App\Http\Controllers\KreditController::class)->middleware(\App\Http\Middleware\CheckRole::class . ':admin,petugas');
    Route::resource('beli_cash', App\Http\Controllers\BeliCashController::class)->middleware(\App\Http\Middleware\CheckRole::class . ':admin,petugas');
    Route::get('/beli_cash/{kode}/cetak', [App\Http\Controllers\BeliCashController::class, 'cetak'])->name('beli_cash.cetak')->middleware(\App\Http\Middleware\CheckRole::class . ':admin,petugas');
    Route::get('/bayar_cicilan/{kode}/cetak', [App\Http\Controllers\BayarCicilanController::class, 'cetak'])->name('bayar_cicilan.cetak')->middleware(\App\Http\Middleware\CheckRole::class . ':admin,petugas');
    Route::resource('bayar_cicilan', App\Http\Controllers\BayarCicilanController::class)->middleware(\App\Http\Middleware\CheckRole::class . ':admin,petugas');

    // Petugas management is admin-only
    Route::resource('petugas', App\Http\Controllers\PetugasController::class)->middleware(\App\Http\Middleware\CheckRole::class . ':admin');

    // Activity logs (admin only)
    Route::get('activity_logs', [App\Http\Controllers\ActivityLogController::class, 'index'])->name('activity_logs.index')->middleware(\App\Http\Middleware\CheckRole::class . ':admin');
    Route::get('activity_logs/{id}', [App\Http\Controllers\ActivityLogController::class, 'show'])->name('activity_logs.show')->middleware(\App\Http\Middleware\CheckRole::class . ':admin');

    Route::get('/mobil/harga/{kode}', function ($kode) {
        $mobil = \App\Models\Mobil::where('Kode_mobil', $kode)->first();
        return response()->json(['harga' => $mobil->Harga_mobil]);
    });

    // next cicilan via controller
    Route::get('/kredit/next-cicilan/{kode}', [App\Http\Controllers\BayarCicilanController::class, 'nextCicilan']);

    // Laporan
    Route::get('/laporan/cicilan', [App\Http\Controllers\LaporanController::class, 'cicilan'])->name('laporan.cicilan');
    Route::get('/laporan/cicilan/pdf', [App\Http\Controllers\LaporanController::class, 'exportCicilanPdf'])->name('laporan.cicilan.pdf');
    Route::get('/laporan/kredit', [App\Http\Controllers\LaporanController::class, 'kredit'])->name('laporan.kredit');
    Route::get('/laporan/kredit/pdf', [App\Http\Controllers\LaporanController::class, 'exportKreditPdf'])->name('laporan.kredit.pdf');
    Route::get('/laporan/cash', [App\Http\Controllers\LaporanController::class, 'cash'])->name('laporan.cash');
    Route::get('/laporan/cash/pdf', [App\Http\Controllers\LaporanController::class, 'exportCashPdf'])->name('laporan.cash.pdf');

});

require __DIR__ . '/auth.php';
