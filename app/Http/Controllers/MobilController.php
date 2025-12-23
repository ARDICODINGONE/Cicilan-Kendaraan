<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;

class MobilController extends Controller
{
    public function __construct()
    {
        $this->middleware(\App\Http\Middleware\CheckRole::class . ':admin,petugas')->only(['index', 'show']);
   
        $this->middleware(\App\Http\Middleware\CheckRole::class . ':admin')->only(['create', 'store', 'edit', 'update', 'destroy']);
    }
    public function index()
    {
        $mobils = Mobil::orderBy('Kode_mobil')->paginate(15);
        return view('mobil.index', compact('mobils'));
    }

    public function create()
    {
         
        $lastAri = Mobil::orderBy('Kode_mobil', 'desc')->first();

        if (!$lastAri) {
            $kodekmobilAri = "MBL001";
        } else {
            $numAri = intval(substr($lastAri->Kode_mobil, 3)) + 1;
            $kodekmobilAri = "MBL" . str_pad($numAri, 3, '0', STR_PAD_LEFT);
        }
        return view('mobil.create', compact('kodekmobilAri'));
    }

    public function store(Request $request)
    {
        $dataAri = $request->validate([
            'Kode_mobil' => 'required|string|unique:mobil,Kode_mobil',
            'Merk' => 'required|string',
            'Type' => 'required|string',
            'Warna' => 'nullable|string',
            'Harga_mobil' => 'nullable|string',
            'Gambar' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
        ]);

        if ($request->hasFile('Gambar')) {
            $dataAri['Gambar'] = $request->file('Gambar')->store('mobils', 'public');
        }

        Mobil::create($dataAri);

        return redirect()->route('mobil.index')->with('success', 'Mobil dibuat.');
    }

    public function show(Mobil $mobil)
    {
        return view('mobil.show', compact('mobil'));
    }

    public function edit(Mobil $mobil)
    {
        return view('mobil.edit', compact('mobil'));
    }

    public function update(Request $request, Mobil $mobil)
    {
        $dataAri = $request->validate([
            'Merk' => 'required|string',
            'Type' => 'required|string',
            'Warna' => 'nullable|string',
            'Harga_mobil' => 'nullable|string',
            'Gambar' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
        ]);

        if ($request->hasFile('Gambar')) {
            if ($mobil->Gambar) {
                Storage::disk('public')->delete($mobil->Gambar);
            }
            $dataAri['Gambar'] = $request->file('Gambar')->store('mobils', 'public');
        }

        $mobil->update($dataAri);

        return redirect()->route('mobil.index')->with('success', 'Mobil diperbarui.');
    }

    public function destroy(Mobil $mobil)
    {

        $hasBeliCashAri = $mobil->beliCash()->exists();
        $hasKreditAri = $mobil->kredits()->exists();

        if ($hasBeliCashAri || $hasKreditAri) {
            return redirect()->route('mobil.index')
                ->with('error', 'Data mobil tidak dapat dihapus karena masih terkait dengan transaksi. Hapus transaksi terkait terlebih dahulu.');
        }

        $mobil->delete();
        return redirect()->route('mobil.index')->with('success', 'Mobil dihapus.');
    }

    /**
     * Serve mobil image from storage when public/storage symlink is not available.
     */
    public function image($filename)
    {
        $pathAri = storage_path('app/public/mobils/' . $filename);

        if (!file_exists($pathAri)) {
            abort(404);
        }

        $mimeAri = mime_content_type($pathAri) ?: 'image/jpeg';
        return Response::file($pathAri, ['Content-Type' => $mimeAri]);
    }

    /**
     * Debug: list mobil images stored on disk (paths + fallback URLs)
     */
    public function listImages()
    {
        $dirAri = storage_path('app/public/mobils');
        $filesAri = [];
        if (is_dir($dirAri)) {
            foreach (scandir($dirAri) as $fAri) {
                if ($fAri === '.' || $fAri === '..') continue;
                $filesAri[] = [
                    'filename' => $fAri,
                    'storage_path' => 'storage/app/public/mobils/' . $fAri,
                    'public_asset' => file_exists(public_path('storage/mobils/' . $fAri)) ? asset('storage/mobils/' . $fAri) : null,
                    'fallback_url' => route('mobil.image', $fAri),
                ];
            }
        }

        return response()->json($filesAri);
    }
}
