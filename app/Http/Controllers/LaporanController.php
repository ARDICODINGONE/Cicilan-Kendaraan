<?php

namespace App\Http\Controllers;

use App\Models\BayarCicilan;
use App\Models\Kredit;
use App\Models\BeliCash;
use Illuminate\Http\Request;
use PDF;
use Dompdf\Dompdf;

class LaporanController extends Controller
{
    public function cicilan(Request $request)
    {
        $items = BayarCicilan::with(['kredit.paket','kredit.pembeli'])->orderBy('Tgl_cicilan','desc')->paginate(25);
        return view('laporan.cicilan', compact('items'));
    }

    public function kredit(Request $request)
    {
        $items = Kredit::with(['pembeli','paket.mobil'])->orderBy('Tgl_kredit','desc')->paginate(25);
        return view('laporan.kredit', compact('items'));
    }

    public function cash(Request $request)
    {
        $items = BeliCash::with(['pembeli','mobil'])->orderBy('Cash_tgl','desc')->paginate(25);
        return view('laporan.cash', compact('items'));
    }

    public function exportCicilanPdf(Request $request)
    {
        $items = BayarCicilan::with(['kredit.paket','kredit.pembeli'])->orderBy('Tgl_cicilan','desc')->get();
        $fileName = 'laporan_cicilan_' . date('Ymd') . '.pdf';
        $view = view('laporan.print_cicilan', compact('items'));
        try {
            if (class_exists('\\Barryvdh\\DomPDF\\Facade\\Pdf')) {
                $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('laporan.print_cicilan', compact('items'));
                return $pdf->download($fileName);
            }
            if (class_exists(Dompdf::class)) {
                $dompdf = new Dompdf();
                $dompdf->loadHtml($view->render());
                $dompdf->render();
                return response($dompdf->output(), 200, [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => 'attachment; filename="' . $fileName . '"'
                ]);
            }
            return redirect()->back()->with('error', 'Library PDF tidak ditemukan. Jalankan: composer require barryvdh/laravel-dompdf');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal membuat PDF: ' . $e->getMessage());
        }
    }

    public function exportKreditPdf(Request $request)
    {
        $items = Kredit::with(['pembeli','paket.mobil'])->orderBy('Tgl_kredit','desc')->get();
        $fileName = 'laporan_kredit_' . date('Ymd') . '.pdf';
        try {
            if (class_exists('\\Barryvdh\\DomPDF\\Facade\\Pdf')) {
                $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('laporan.print_kredit', compact('items'));
                return $pdf->download($fileName);
            }
            if (class_exists(Dompdf::class)) {
                $view = view('laporan.print_kredit', compact('items'));
                $dompdf = new Dompdf();
                $dompdf->loadHtml($view->render());
                $dompdf->render();
                return response($dompdf->output(), 200, [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => 'attachment; filename="' . $fileName . '"'
                ]);
            }
            return redirect()->back()->with('error', 'Library PDF tidak ditemukan. Jalankan: composer require barryvdh/laravel-dompdf');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal membuat PDF: ' . $e->getMessage());
        }
    }

    public function exportCashPdf(Request $request)
    {
        $items = BeliCash::with(['pembeli','mobil'])->orderBy('Cash_tgl','desc')->get();
        $fileName = 'laporan_cash_' . date('Ymd') . '.pdf';
        try {
            if (class_exists('\\Barryvdh\\DomPDF\\Facade\\Pdf')) {
                $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('laporan.print_cash', compact('items'));
                return $pdf->download($fileName);
            }
            if (class_exists(Dompdf::class)) {
                $view = view('laporan.print_cash', compact('items'));
                $dompdf = new Dompdf();
                $dompdf->loadHtml($view->render());
                $dompdf->render();
                return response($dompdf->output(), 200, [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => 'attachment; filename="' . $fileName . '"'
                ]);
            }
            return redirect()->back()->with('error', 'Library PDF tidak ditemukan. Jalankan: composer require barryvdh/laravel-dompdf');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal membuat PDF: ' . $e->getMessage());
        }
    }
}
