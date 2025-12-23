<?php

namespace App\Http\Controllers;

use App\Models\BayarCicilan;
use App\Models\BeliCash;
use App\Models\Mobil;
use App\Models\Kredit;
use Illuminate\Http\Request;

class BeliCashController extends Controller
{
    public function index()
    {
        $items = BeliCash::with(['pembeli', 'mobil'])->paginate(15);
        return view('beli_cash.index', compact('items'));
    }

    public function create()
    {

        $last = BeliCash::orderBy('Kode_cash', 'desc')->first();

        if (!$last) {
            $kodecashAri = "CSH001";
        } else {
            $num = intval(substr($last->Kode_cash, 3)) + 1;
            $kodecashAri = "CSH" . str_pad($num, 3, '0', STR_PAD_LEFT);
        }

        $pembelis = \App\Models\Pembeli::all();
        $mobils = \App\Models\Mobil::all();
        return view('beli_cash.create', compact('pembelis', 'mobils', 'kodecashAri'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'Kode_cash' => 'required|string|unique:beli_cash,Kode_cash',
            'KTP' => 'required|string|exists:pembeli,KTP',
            'Kode_mobil' => 'required|string|exists:mobil,Kode_mobil',
            'Cash_tgl' => 'required|string',
            'Cash_bayar' => 'required|string',
        ]);


        BeliCash::create($data);

        return redirect()->route('beli_cash.index')->with('success', 'Data pembelian cash berhasil ditambahkan.');
    }

    public function show($id)
    {
        $item = BeliCash::with(['pembeli', 'mobil'])->where('Kode_cash', $id)->firstOrFail();
        return view('beli_cash.show', compact('item'));
    }

    public function edit($id)
    {
        $item = BeliCash::where('Kode_cash', $id)->firstOrFail();
        $pembelis = \App\Models\Pembeli::all();
        $mobils = \App\Models\Mobil::all();
        return view('beli_cash.edit', compact('item', 'pembelis', 'mobils'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'KTP' => 'required|string|exists:pembeli,KTP',
            'Kode_mobil' => 'required|string|exists:mobil,Kode_mobil',
            'Cash_tgl' => 'required|string',
            'Cash_bayar' => 'required|string',
        ]);

        $item = BeliCash::where('Kode_cash', $id)->firstOrFail();
        $item->update($data);

        return redirect()->route('beli_cash.index')->with('success', 'Data pembelian cash berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $item = BeliCash::where('Kode_cash', $id)->firstOrFail();
        $item->delete();
        return redirect()->route('beli_cash.index')->with('success', 'Data pembelian cash berhasil dihapus.');
    }

    public function cetak($id)
    {
        $item = BeliCash::with(['pembeli', 'mobil'])->where('Kode_cash', $id)->firstOrFail();
        return view('beli_cash.struk', compact('item'));
    }
}
