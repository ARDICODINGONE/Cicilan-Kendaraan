<?php

namespace App\Http\Controllers;

use App\Models\Kredit;
use App\Models\Pembeli;
use App\Models\Paket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;

class KreditController extends Controller
{

    
    public function index()
    {
        $kredits = Kredit::with(['pembeli', 'paket.mobil'])->orderBy('Kode_kredit')->paginate(15);
        return view('kredit.index', compact('kredits'));
    }

    public function create()
    {
        
        $last = Kredit::orderBy('Kode_kredit', 'desc')->first();

        if (!$last) {
            $kodekreditAri = "KRD001";
        } else {
            $num = intval(substr($last->Kode_kredit, 3)) + 1;
            $kodekreditAri = "KRD" . str_pad($num, 3, '0', STR_PAD_LEFT);
        }

        $pembeli_Ari = Pembeli::orderBy('Nama_pembeli')->get();
        $pakets = Paket::orderBy('Kode_paket')->get();
        return view('kredit.create', compact('pembeli_Ari', 'pakets', 'kodekreditAri'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'Kode_kredit' => 'required|string|unique:kredit,Kode_kredit',
            'KTP' => 'required|exists:pembeli,KTP',
            'Kode_paket' => 'required|exists:paket_kredit,Kode_paket',
            'Tgl_kredit' => 'required|date',
            'FotoKopi_KTP' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:4096',
            'FotoKopi_slip_gaji' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:4096',
            'Fotokopi_kk' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:4096',
        ]);

        if ($request->hasFile('FotoKopi_KTP')) {
            $data['FotoKopi_KTP'] = $request->file('FotoKopi_KTP')->store('kredit', 'public');
        }
        if ($request->hasFile('FotoKopi_slip_gaji')) {
            $data['FotoKopi_slip_gaji'] = $request->file('FotoKopi_slip_gaji')->store('kredit', 'public');
        }
        if ($request->hasFile('Fotokopi_kk')) {
            $data['Fotokopi_kk'] = $request->file('Fotokopi_kk')->store('kredit', 'public');
        }

        Kredit::create($data);

        return redirect()->route('kredit.index')->with('success', 'Kredit dibuat.');
    }

    public function show(Kredit $kredit)
    {
        return view('kredit.show', compact('kredit'));
    }

    public function edit(Kredit $kredit)
    {
        $pembeli_Ari = Pembeli::orderBy('Nama_pembeli')->get();
        $pakets = Paket::orderBy('Kode_paket')->get();
        return view('kredit.edit', compact('kredit', 'pembeli_Ari', 'pakets'));
    }

    public function update(Request $request, Kredit $kredit)
    {
        $data = $request->validate([
            'KTP' => 'required|exists:pembeli,KTP',
            'Kode_paket' => 'required|exists:paket_kredit,Kode_paket',
            'Tgl_kredit' => 'required|date',
            'FotoKopi_KTP' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:4096',
            'FotoKopi_slip_gaji' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:4096',
            'Fotokopi_kk' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:4096',
        ]);

        if ($request->hasFile('FotoKopi_KTP')) {
            if ($kredit->FotoKopi_KTP) {
                Storage::disk('public')->delete($kredit->FotoKopi_KTP);
            }
            $data['FotoKopi_KTP'] = $request->file('FotoKopi_KTP')->store('kredit', 'public');
        }
        if ($request->hasFile('FotoKopi_slip_gaji')) {
            if ($kredit->FotoKopi_slip_gaji) {
                Storage::disk('public')->delete($kredit->FotoKopi_slip_gaji);
            }
            $data['FotoKopi_slip_gaji'] = $request->file('FotoKopi_slip_gaji')->store('kredit', 'public');
        }
        if ($request->hasFile('Fotokopi_kk')) {
            if ($kredit->Fotokopi_kk) {
                Storage::disk('public')->delete($kredit->Fotokopi_kk);
            }
            $data['Fotokopi_kk'] = $request->file('Fotokopi_kk')->store('kredit', 'public');
        }

        $kredit->update($data);

        return redirect()->route('kredit.index')->with('success', 'Kredit diperbarui.');
    }

    public function destroy(Kredit $kredit)
    {
        if ($kredit->FotoKopi_KTP) {
            Storage::disk('public')->delete($kredit->FotoKopi_KTP);
        }
        if ($kredit->FotoKopi_slip_gaji) {
            Storage::disk('public')->delete($kredit->FotoKopi_slip_gaji);
        }
        if ($kredit->Fotokopi_kk) {
            Storage::disk('public')->delete($kredit->Fotokopi_kk);
        }
        $kredit->delete();
        return redirect()->route('kredit.index')->with('success', 'Kredit dihapus.');
    }

    public function file($filename)
    {
        $path = storage_path('app/public/kredit/' . $filename);
        if (!file_exists($path))
            abort(404);
        $mime = mime_content_type($path) ?: 'image/jpeg';
        return Response::file($path, ['Content-Type' => $mime]);
    }
}
