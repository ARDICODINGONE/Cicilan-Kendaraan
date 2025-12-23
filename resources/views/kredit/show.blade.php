@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
            <h4 class="mb-1">Detail Kredit • <small class="text-muted">{{ $kredit->Kode_kredit }}</small></h4>
            <small class="text-muted">Informasi kredit dan riwayat pembayaran</small>
        </div>
        <div>
            <a href="{{ route('kredit.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
        </div>
    </div>

    <div class="card mb-3 shadow-sm">
        <div class="card-body">
            <div class="row gx-4 gy-3 align-items-center">
                <div class="col-md-4">
                    <dl class="row mb-0">
                        <dt class="col-5 text-muted small">Pembeli</dt>
                        <dd class="col-7 fw-bold mb-1">{{ optional($kredit->pembeli)->Nama_pembeli ?? $kredit->KTP }}</dd>

                        <dt class="col-5 text-muted small">Mobil</dt>
                        @php
                            // Prefer paket->mobil (if paket links to a mobil), then kredit->mobil
                            $m = optional(optional($kredit->paket)->mobil) ?: optional($kredit->mobil);
                            $mobilLabel = '-';
                            if ($m) {
                                $merk = trim((string) ($m->Merk ?? ''));
                                $type = trim((string) ($m->Type ?? ''));
                                if ($merk !== '' || $type !== '') {
                                    $mobilLabel = trim($merk . ' ' . $type);
                                } elseif (!empty($m->Kode_mobil)) {
                                    $mobilLabel = $m->Kode_mobil;
                                }
                            } else {
                                // fallback to any kode on kredit record
                                $mobilLabel = $kredit->Kode_mobil ?? '-';
                            }
                        @endphp
                        <dd class="col-7 mb-0">{{ $mobilLabel }}</dd>
                    </dl>
                </div>

                <div class="col-md-4">
                    <dl class="row mb-0">
                        <dt class="col-5 text-muted small">Paket</dt>
                        <dd class="col-7 fw-bold mb-1">{{ optional($kredit->paket)->Kode_paket ?? $kredit->Kode_paket }}</dd>

                        <dt class="col-5 text-muted small">Tanggal Kredit</dt>
                        <dd class="col-7 mb-0">{{ $kredit->Tgl_kredit }}</dd>
                    </dl>
                </div>

                <div class="col-md-4">
                    <dl class="row mb-0">
                        <dt class="col-6 text-muted small">Tenor</dt>
                        <dd class="col-6 fw-bold mb-1">{{ optional($kredit->paket)->Paket_jumlah_cicilan ?? '-' }} bln</dd>

                        <dt class="col-6 text-muted small">Cicilan / Bulan</dt>
                        @php
                            $harga = (float) (optional($kredit->paket->mobil)->Harga_mobil ?? 0);
                            $uang = (float) (optional($kredit->paket)->Uang_muka ?? 0);
                            $nilai = (float) (optional($kredit->paket)->Nilai_cicilan ?? 0);
                            $tenor = (int) (optional($kredit->paket)->Paket_jumlah_cicilan ?? 0);
                            $principal = max(0, $harga - $uang);
                            $cicilan = $nilai > 0 ? $nilai : ($tenor > 0 ? round($principal / $tenor, 2) : 0);
                        @endphp
                        <dd class="col-6 fw-bold mb-0">Rp {{ number_format($cicilan,0,',','.') }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    @php
        // Load payments oldest first so table reads top->bottom chronologically
        $payments = $kredit->bayarCicilans()->orderBy('Tgl_cicilan','asc')->get();
        $paidSum = $payments->sum(function($p){ return (float) ($p->Jumlah_cicilan ?? 0); });

        // Compute total hutang: if paket provides a per-installment value, trust that
        // otherwise fall back to principal plus bunga (if any).
        $bungaPct = (float) (optional($kredit->paket)->Bunga ?? 0);
        if ($nilai > 0 && $tenor > 0) {
                $totalHutang = round($nilai * $tenor, 2);
        } else {
                $totalHutang = round($principal + ($principal * ($bungaPct / 100)), 2);
        }

        // Amount remaining can't be negative
        $sisa = max(0, $totalHutang - $paidSum);
    @endphp

    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="p-3 bg-white border rounded h-100">
                <div class="text-muted small">Total Hutang</div>
                <div class="h5 fw-bold mt-1">Rp {{ number_format($totalHutang,0,',','.') }}</div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="p-3 bg-white border rounded h-100">
                <div class="text-muted small">Sudah Dibayar</div>
                <div class="h5 text-success fw-bold mt-1">Rp {{ number_format($paidSum,0,',','.') }}</div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="p-3 bg-white border rounded h-100">
                <div class="text-muted small">Sisa Hutang</div>
                <div class="h5 text-danger fw-bold mt-1">Rp {{ number_format($sisa,0,',','.') }}</div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h6 class="card-title mb-3">Riwayat Pembayaran</h6>

            <div class="table-responsive">
                <table class="table table-hover table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width:160px">Tanggal</th>
                            <th class="text-end">Jumlah</th>
                            <th class="text-center">Cicilan Ke</th>
                            <th class="text-end">Sisa Harga</th>
                            <th class="text-center" style="width:120px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payments as $p)
                            <tr>
                                <td>{{ $p->Tgl_cicilan }}</td>
                                <td class="text-end">Rp {{ number_format($p->Jumlah_cicilan ?? 0,0,',','.') }}</td>
                                <td class="text-center">{{ $p->Cicilan_ke ?? '-' }}</td>
                                <td class="text-end">Rp {{ number_format($p->Cicilan_sisa_harga ?? 0,0,',','.') }}</td>
                                <td class="text-center">
                                    <a href="{{ route('bayar_cicilan.show', $p->getKey()) }}" class="btn btn-sm btn-outline-primary">Lihat</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">Belum ada pembayaran</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

@endsection
