<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePembeliRequest;
use App\Http\Requests\UpdatePembeliRequest;
use App\Models\Pembeli;
use Illuminate\Support\Facades\DB;
use App\Models\Kredit;
use App\Models\BeliCash;

class PembeliController extends Controller
{
    public function index()
    {
        $pembeli = Pembeli::all();
        return view('pembeli.index', compact('pembeli'));
    }

    public function create()
    {
        return view('pembeli.create');
    }

    public function store(StorePembeliRequest $request)
    {
        Pembeli::create($request->validated());
        return redirect()->route('pembeli.index')->with('success', 'Pembeli berhasil ditambahkan');
    }

    public function show(Pembeli $pembeli)
    {
        return view('pembeli.show', compact('pembeli'));
    }

    public function edit(Pembeli $pembeli)
    {
        return view('pembeli.edit', compact('pembeli'));
    }

    public function update(UpdatePembeliRequest $request, Pembeli $pembeli)
    {
        $dataAri = $request->validated();

        $newKTPAri = $dataAri['KTP'] ?? $pembeli->KTP;

        if ($newKTPAri !== $pembeli->KTP) {
            DB::transaction(function () use ($pembeli, $dataAri, $newKTPAri) {
                $oldKTPAri = $pembeli->KTP;

                Kredit::where('KTP', $oldKTPAri)->update(['KTP' => $newKTPAri]);
                BeliCash::where('KTP', $oldKTPAri)->update(['KTP' => $newKTPAri]);

                // update pembeli record (using query builder to safely change primary key)
                DB::table('pembeli')->where('KTP', $oldKTPAri)->update([
                    'KTP' => $newKTPAri,
                    'Nama_pembeli' => $dataAri['Nama_pembeli'],
                    'Alamat_pembeli' => $dataAri['Alamat_pembeli'],
                    'Telp_pembeli' => $dataAri['Telp_pembeli'],
                    'updated_at' => now(),
                ]);
            });

            return redirect()->route('pembeli.index')->with('success', 'Pembeli berhasil diperbarui (KTP diubah)');
        }

        $pembeli->update($dataAri);
        return redirect()->route('pembeli.index')->with('success', 'Pembeli berhasil diperbarui');
    }

    public function destroy(Pembeli $pembeli)
    {
        $hasBeliCashAri = $pembeli->beliCash()->exists();
        $hasKreditAri = $pembeli->kredits()->exists();

        if ($hasBeliCashAri || $hasKreditAri) {
            return redirect()->route('pembeli.index')
                ->with('error', 'Data pembeli tidak dapat dihapus karena masih terkait dengan transaksi. Hapus transaksi terkait terlebih dahulu.');
        }

        $pembeli->delete();
        return redirect()->route('pembeli.index')->with('success', 'Pembeli berhasil dihapus');
    }
}
