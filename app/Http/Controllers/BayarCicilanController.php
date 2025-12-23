<?php

namespace App\Http\Controllers;

use App\Models\BayarCicilan;
use App\Models\Kredit;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BayarCicilanController extends Controller
{
    public function index()
    {
        $items = \App\Models\Kredit::with(['pembeli','paket.mobil','bayarCicilans'])->paginate(15);

        foreach ($items as $kAri) {
            $harga = (float) ($kAri->paket->mobil->Harga_mobil ?? 0);
            $uang = (float) ($kAri->paket->Uang_muka ?? 0);
            $nilaiPer = (float) ($kAri->paket->Nilai_cicilan ?? 0);
            $tenor = (int) ($kAri->paket->Paket_jumlah_cicilan ?? 0);

            $totalHutang = max(0, $harga - $uang);

            $cicilanPerBulan = $nilaiPer > 0 ? $nilaiPer : ($tenor > 0 ? round($totalHutang / $tenor, 2) : 0);

            $payments = $kAri->bayarCicilans ?? collect();
            $paidSum = (float) $payments->sum(function ($pAri) { return (float) ($pAri->Jumlah_cicilan ?? 0); });

            $sisaHutang = max(0, $totalHutang - $paidSum);
            $kAri->computed = (object) [
                'harga_mobil' => $harga,
                'uang_muka' => $uang,
                'paket_kode' => $kAri->paket->Kode_paket ?? null,
                'tenor' => $tenor,
                'cicilan_per_bulan' => $cicilanPerBulan,
                'total_hutang' => $totalHutang,
                'sisa_hutang' => $sisaHutang,
                'is_lunas' => $sisaHutang <= 0,
            ];
        }

        return view('bayar_cicilan.index', compact('items'));
    }

    public function create()
    {
        $last = BayarCicilan::orderBy('Kode_cicilan', 'desc')->first();

        if (!$last) {
            $kodecicilan = 'CIC001';
        } else {
            $num = intval(substr($last->Kode_cicilan, 3)) + 1;
            $kodecicilan = 'CIC' . str_pad($num, 3, '0', STR_PAD_LEFT);
        }

        $kredits = \App\Models\Kredit::with(['pembeli','paket.mobil'])->get();
        // allow preselecting a Kredit via query param ?selected_kode_kredit=KODE
        $selected = request()->query('selected_kode_kredit');
        if ($selected) {
            session()->flash('selected_kode_kredit', $selected);
        }
  
        foreach ($kredits as $kAri) {
            $payments = BayarCicilan::where('Kode_kredit', $kAri->Kode_kredit)->get();
            $paidSum = (float) $payments->sum(function ($pAri) { return (float) ($pAri->Jumlah_cicilan ?? 0); });
            $nilai = (float) ($kAri->paket->Nilai_cicilan ?? 0);
            $totalCicilanCount = (int) ($kAri->paket->Paket_jumlah_cicilan ?? 0);
            $harga = (float) ($kAri->paket->mobil->Harga_mobil ?? 0);
            $uang = (float) ($kAri->paket->Uang_muka ?? 0);
            $bunga = (float) ($kAri->paket->Bunga ?? 0);
            $principal = max(0, $harga - $uang);
            $total = $nilai > 0 ? ($nilai * max(1, $totalCicilanCount)) : ($principal + ($principal * ($bunga / 100)));
            $kAri->is_lunas = $paidSum >= $total;
        }
        return view('bayar_cicilan.create', compact('kredits', 'kodecicilan'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'Kode_cicilan' => 'required|string|unique:bayar_cicilan,Kode_cicilan',
            'Kode_kredit' => 'required|string|exists:kredit,Kode_kredit',
            'Tgl_cicilan' => 'required|date',
            'Jumlah_cicilan' => 'required|numeric|min:0.01',
            'Denda' => 'nullable|numeric|min:0',
        ]);

        $kredit = Kredit::with(['paket.mobil'])->where('Kode_kredit', $validated['Kode_kredit'])->first();
        if (! $kredit) {
            return back()->withErrors(['Kode_kredit' => 'Kredit tidak ditemukan'])->withInput();
        }

        $paymentsCheck = BayarCicilan::where('Kode_kredit', $kredit->Kode_kredit)->get();
        $paidCheck = (float) $paymentsCheck->sum(function ($pAri) { return (float) ($pAri->Jumlah_cicilan ?? 0); });
        $nilaiCheck = (float) ($kredit->paket->Nilai_cicilan ?? 0);
        $totalCicilanCount = (int) ($kredit->paket->Paket_jumlah_cicilan ?? 0);
        $hargaCheck = (float) ($kredit->paket->mobil->Harga_mobil ?? 0);
        $uangCheck = (float) ($kredit->paket->Uang_muka ?? 0);
        $bungaCheck = (float) ($kredit->paket->Bunga ?? 0);
        $principalCheck = max(0, $hargaCheck - $uangCheck);

        $totalCheck = $nilaiCheck > 0 ? ($nilaiCheck * max(1, $totalCicilanCount)) : ($principalCheck + ($principalCheck * ($bungaCheck / 100)));
        if ($paidCheck >= $totalCheck) {
            return back()->withErrors(['Kode_kredit' => 'Kredit sudah lunas, tidak dapat menambahkan pembayaran.'])->withInput();
        }

        $payments = BayarCicilan::where('Kode_kredit', $validated['Kode_kredit'])->get();
        $paidCount = $payments->count();
        $nextCicilan = $paidCount + 1;
        $alreadyPaidSum = (float) $payments->sum(function ($pAri) { return (float) ($pAri->Jumlah_cicilan ?? 0); });

        $rawCicilanInput = $request->input('Cicilan_ke');
        $requestedPayCount = 1;
        if ($rawCicilanInput !== null) {
            $requestedPayCount = (int) $rawCicilanInput;
            if ($requestedPayCount < 1) {
                $requestedPayCount = 1;
            }
        }

        $totalCicilan = (int) ($kredit->paket->Paket_jumlah_cicilan ?? 0);
        $sisa_ke_current = max(0, $totalCicilan - $paidCount);
   
        if ($requestedPayCount < 1) $requestedPayCount = 1;
        if ($requestedPayCount > $sisa_ke_current) $requestedPayCount = $sisa_ke_current;

        $harga = (float) ($kredit->paket->mobil->Harga_mobil ?? 0);
        $uang = (float) ($kredit->paket->Uang_muka ?? 0);
        $bunga = (float) ($kredit->paket->Bunga ?? 0);
        $principal = max(0, $harga - $uang);

        $baseJumlahPerInstallment = (float) ($kredit->paket->Nilai_cicilan ?? 0);
        if ($baseJumlahPerInstallment <= 0 && $totalCicilan > 0) {
            $baseJumlahPerInstallment = $principal / max(1, $totalCicilan);
        }

        $expectedPrincipalPayment = round($baseJumlahPerInstallment * $requestedPayCount, 2);

        $submittedDate = isset($validated['Tgl_cicilan']) ? $validated['Tgl_cicilan'] : date('Y-m-d');
        $computedDenda = 0.0;
        $perDayDenda = 10000;
        $expectedDueDate = null;
        try {
            if (! empty($kredit->Tgl_kredit)) {
                $start = Carbon::parse($kredit->Tgl_kredit);
                $expectedDueDate = $start->copy()->addMonths(max(0, $nextCicilan - 1))->format('Y-m-d');
            }
        } catch (\Exception $e) {
            $expectedDueDate = null;
        }
        if (empty($expectedDueDate)) {
            $lastPayment = BayarCicilan::where('Kode_kredit', $kredit->Kode_kredit)->orderBy('Tgl_cicilan', 'desc')->first();
            if ($lastPayment && ! empty($lastPayment->Tgl_cicilan)) {
                try {
                    $expectedDueDate = Carbon::parse($lastPayment->Tgl_cicilan)->addMonth()->format('Y-m-d');
                } catch (\Exception $e) {
                    $expectedDueDate = null;
                }
            }
        }
        try {
            if ($expectedDueDate) {
                $due = Carbon::parse($expectedDueDate)->startOfDay();
                $payDate = Carbon::parse($submittedDate)->startOfDay();
                if ($payDate->gt($due)) {
                    $daysLate = $payDate->diffInDays($due);
                    $computedDenda = $daysLate * $perDayDenda;
                }
            }
        } catch (\Exception $e) {
            $computedDenda = 0.0;
        }

        $jumlahBayar = $expectedPrincipalPayment;
        $dendaBayar = $computedDenda;

        $harga = (float) ($kredit->paket->mobil->Harga_mobil ?? 0);
        $uang = (float) ($kredit->paket->Uang_muka ?? 0);
        $bunga = (float) ($kredit->paket->Bunga ?? 0);
        $principal = max(0, $harga - $uang);
        $totalHutang = $principal + ($principal * ($bunga / 100));

        $sisaSebelum = max(0, $totalHutang - $alreadyPaidSum);

        if ($jumlahBayar > $sisaSebelum) {
            return back()->withErrors(['Jumlah_cicilan' => 'Jumlah melebihi sisa hutang: ' . number_format($sisaSebelum, 0, ',', '.')])->withInput();
        }

        $sisaHutangBaru = max(0, $sisaSebelum - $jumlahBayar);

        $validated['Cicilan_ke'] = $nextCicilan;
        $validated['Cicilan_sisa_ke'] = max(0, $totalCicilan - ($paidCount + $requestedPayCount));
        $validated['Jumlah_cicilan'] = $jumlahBayar;
        $validated['Cicilan_sisa_harga'] = $sisaHutangBaru;
        $validated['Denda'] = $dendaBayar;

        BayarCicilan::create($validated);

        $remainingInstallments = $validated['Cicilan_sisa_ke'] ?? null;
        $sisaRounded = round($sisaHutangBaru, 2);
        if (($sisaRounded <= 0.01) || ($remainingInstallments !== null && $remainingInstallments == 0)) {
            if ($kredit->status !== 'Lunas') {
                $kredit->update(['status' => 'Lunas']);
            }
        }

        return redirect()->route('bayar_cicilan.create')
            ->with('success', 'Pembayaran cicilan berhasil ditambahkan.')
            ->with('sisa_after', $sisaHutangBaru)
            ->with('lunas', $sisaHutangBaru == 0)
            ->with('selected_kode_kredit', $validated['Kode_kredit']);
    }

    public function show($id)
    {
        $item = BayarCicilan::with(['kredit.paket.mobil','kredit.pembeli'])->where('Kode_cicilan', $id)->firstOrFail();
        $history = BayarCicilan::where('Kode_kredit', $item->Kode_kredit)->orderBy('Tgl_cicilan', 'desc')->get();

        $nilai = (float) ($item->kredit->paket->Nilai_cicilan ?? 0);
        $totalCicilanCount = (int) ($item->kredit->paket->Paket_jumlah_cicilan ?? 0);
        $harga = (float) ($item->kredit->paket->mobil->Harga_mobil ?? 0);
        $uang = (float) ($item->kredit->paket->Uang_muka ?? 0);
        $bunga = (float) ($item->kredit->paket->Bunga ?? 0);
        $principal = max(0, $harga - $uang);
        $totalHutang = $nilai > 0 ? ($nilai * max(1, $totalCicilanCount)) : ($principal + ($principal * ($bunga / 100)));

        $perDayDenda = 10000;
        $computedDenda = 0;
        $daysLate = 0;
        try {
            $expectedDueDate = null;
            if (! empty($item->kredit->Tgl_kredit) && ! empty($item->Cicilan_ke)) {
                $start = Carbon::parse($item->kredit->Tgl_kredit);
                $expectedDueDate = $start->copy()->addMonths(max(0, (int)$item->Cicilan_ke - 1))->startOfDay();
            }
            if (empty($expectedDueDate)) {
                $lastPayment = BayarCicilan::where('Kode_kredit', $item->Kode_kredit)->where('Kode_cicilan','!=',$item->Kode_cicilan)->orderBy('Tgl_cicilan','desc')->first();
                if ($lastPayment && ! empty($lastPayment->Tgl_cicilan)) {
                    $expectedDueDate = Carbon::parse($lastPayment->Tgl_cicilan)->addMonth()->startOfDay();
                }
            }
            if ($expectedDueDate && ! empty($item->Tgl_cicilan)) {
                $payDate = Carbon::parse($item->Tgl_cicilan)->startOfDay();
                if ($payDate->gt($expectedDueDate)) {
                    $daysLate = $payDate->diffInDays($expectedDueDate);
                    $computedDenda = $daysLate * $perDayDenda;
                }
            }
        } catch (\Exception $e) {
            $computedDenda = 0;
            $daysLate = 0;
        }
        if (request()->ajax()) {
            return view('bayar_cicilan._detail', compact('item', 'history', 'totalHutang', 'computedDenda', 'daysLate'));
        }
        return view('bayar_cicilan.show', compact('item', 'history', 'totalHutang', 'computedDenda', 'daysLate'));
    }

    public function cetak($id)
    {
        $item = BayarCicilan::with(['kredit.paket.mobil','kredit.pembeli'])->where('Kode_cicilan', $id)->firstOrFail();
        return view('bayar_cicilan.struk', compact('item'));
    }

    public function edit($id)
    {
        $item = BayarCicilan::where('Kode_cicilan', $id)->firstOrFail();
        $kredits = \App\Models\Kredit::with('pembeli')->get();
        return view('bayar_cicilan.edit', compact('item', 'kredits'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'Kode_kredit' => 'required|string|exists:kredit,Kode_kredit',
            'Cicilan_ke' => 'nullable|integer',
            'Cicilan_sisa_ke' => 'nullable|integer',
            'Cicilan_sisa_harga' => 'nullable|numeric',
            'Denda' => 'nullable|numeric|min:0',
            'Tgl_cicilan' => 'required|date',
            'Jumlah_cicilan' => 'required|numeric',
        ]);

        $item = BayarCicilan::where('Kode_cicilan', $id)->firstOrFail();
        $item->update($data);

        return redirect()->route('bayar_cicilan.index')->with('success', 'Pembayaran cicilan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $item = BayarCicilan::where('Kode_cicilan', $id)->firstOrFail();
        $item->delete();
        return redirect()->route('bayar_cicilan.index')->with('success', 'Pembayaran cicilan berhasil dihapus.');
    }

    public function nextCicilan($kode)
    {
        $kredit = Kredit::with(['paket.mobil'])->where('Kode_kredit', $kode)->first();
        if (! $kredit) {
            return response()->json(['error' => 'Not found'], 404);
        }

        $total = (int) ($kredit->paket->Paket_jumlah_cicilan ?? 0);
        $payments = BayarCicilan::where('Kode_kredit', $kode)->get();
        $paidSum = (float) $payments->sum(function ($pAri) { return (float) ($pAri->Jumlah_cicilan ?? 0); });

        $baseJumlah = (float) ($kredit->paket->Nilai_cicilan ?? 0);
        if ($baseJumlah > 0) {
            $paidInstallments = 0;
            foreach ($payments as $pAri) {
                $amt = (float) ($pAri->Jumlah_cicilan ?? 0);
                $count = $baseJumlah > 0 ? (int) round($amt / $baseJumlah) : 0;
                $paidInstallments += max(0, $count);
            }
        } else {
            $paidInstallments = $payments->count();
        }
        $next = $paidInstallments + 1;
        $sisa_ke = max(0, $total - $paidInstallments);

        $harga_mobil = (float) ($kredit->paket->mobil->Harga_mobil ?? 0);
        $uang_muka = (float) ($kredit->paket->Uang_muka ?? 0);
        $bunga = (float) ($kredit->paket->Bunga ?? 0);
        $principal = max(0, $harga_mobil - $uang_muka);
        $totalHutang = $principal + ($principal * ($bunga / 100));
        $sisa_harga = max(0, $totalHutang - $paidSum);

        $baseJumlah = (float) ($kredit->paket->Nilai_cicilan ?? 0);

        $expectedDueDate = null;
        try {
            if (! empty($kredit->Tgl_kredit)) {
                $start = Carbon::parse($kredit->Tgl_kredit);
                $expectedDueDate = $start->copy()->addMonths(max(0, $next - 1))->format('Y-m-d');
            }
        } catch (\Exception $e) {
            $expectedDueDate = null;
        }

        if (empty($expectedDueDate)) {
            $lastPayment = BayarCicilan::where('Kode_kredit', $kode)->orderBy('Tgl_cicilan', 'desc')->first();
            if ($lastPayment && ! empty($lastPayment->Tgl_cicilan)) {
                try {
                    $expectedDueDate = Carbon::parse($lastPayment->Tgl_cicilan)->addMonth()->format('Y-m-d');
                } catch (\Exception $e) {
                    $expectedDueDate = null;
                }
            }
        }

        $perDayDenda = 10000;

        $defaultDenda = 0.0;
        if ($expectedDueDate) {
            try {
                $due = Carbon::parse($expectedDueDate)->startOfDay();
                $now = Carbon::now()->startOfDay();
                if ($now->gt($due)) {
                    $daysLate = $now->diffInDays($due);
                    $defaultDenda = $daysLate * $perDayDenda;
                }
            } catch (\Exception $e) {
            }
        }

        return response()->json([
            'next' => $next,
            'sisa_ke' => $sisa_ke,
            'sisa_harga' => $sisa_harga,
            'jumlah' => $baseJumlah,
            'denda' => (float) $defaultDenda,
            'per_day_denda' => (float) $perDayDenda,
            'expected_due_date' => $expectedDueDate,
            'jumlah_total' => $baseJumlah + (float) $defaultDenda,
        ]);
    }
}
