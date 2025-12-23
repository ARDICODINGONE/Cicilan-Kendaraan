<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use App\Models\Mobil;
use Illuminate\Http\Request;

class PaketController extends Controller
{
    public function index()
    {
        $pakets = Paket::with('mobil')->orderBy('kode_paket')->paginate(15);
        return view('paket.index', compact('pakets'));
    }

    public function create()
    {
        $last = Paket::orderBy('Kode_paket', 'desc')->first();

        if (!$last) {
            $kodeBaru = "PKT001";
        } else {
            $num = intval(substr($last->Kode_paket, 3)) + 1;
            $kodeBaru = "PKT" . str_pad($num, 3, '0', STR_PAD_LEFT);
        }

        $mobils = \App\Models\Mobil::orderBy('Kode_mobil')->get();

        return view('paket.create', compact('kodeBaru', 'mobils'));
    }

    public function store(Request $request)
    {
        $dataAri = $request->validate([
            'Kode_paket' => 'required|string|unique:paket_kredit,Kode_paket',
            'Kode_mobil' => 'required|string',
            'Uang_muka' => 'nullable|numeric',
            'Paket_jumlah_cicilan' => 'nullable|numeric',
            'Bunga' => 'nullable|numeric',
            'Nilai_cicilan' => 'nullable|numeric',
        ]);

        Paket::create($dataAri);

        return redirect()->route('paket.index')->with('success', 'Paket kredit dibuat.');
    }

    public function edit(Paket $paket)
    {
        $mobils = Mobil::all();
        return view('paket.edit', compact('paket', 'mobils'));
    }

    public function show(Paket $paket)
    {
        return view('paket.show', compact('paket'));
    }

    public function update(Request $request, Paket $paket)
    {
        $request->validate([
            'Uang_muka'              => 'required|numeric|min:0',
            'Kode_mobil'             => 'required|exists:mobil,Kode_mobil',
            'Paket_jumlah_cicilan'   => 'required|numeric|min:1',
            'Bunga'                  => 'required|numeric|min:0',
        ]);

        $mobilAri = Mobil::findOrFail($request->Kode_mobil);
        $harga_paketAri = $request->input('Harga_paket', $mobilAri->Harga_mobil);

        $pokokAri = $harga_paketAri - $request->Uang_muka;
        $total_bungaAri = $pokokAri * ($request->Bunga / 100);
        $total_bayarAri = $pokokAri + $total_bungaAri;
        $nilai_cicilanAri = $total_bayarAri / $request->Paket_jumlah_cicilan;

    
        $paket->update([
            'Uang_muka'             => $request->Uang_muka,
            'Kode_mobil'            => $request->Kode_mobil,
            'Paket_jumlah_cicilan'  => $request->Paket_jumlah_cicilan,
            'Bunga'                 => $request->Bunga,
            'Nilai_cicilan'         => $nilai_cicilanAri,
            'Harga_paket'           => $harga_paketAri, 
        ]);

        return redirect()->route('paket.index')->with('success', 'Paket kredit diperbarui.');
    }

    public function destroy(Paket $paket)
    {
        $paket->delete();
        return redirect()->route('paket.index')->with('success', 'Paket kredit dihapus.');
    }
}
