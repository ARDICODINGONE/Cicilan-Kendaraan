<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PetugasController extends Controller
{
    public function index()
    {
        $petugass = User::orderBy('id')->paginate(15);
        return view('petugas.index', compact('petugass'));
    }

    public function create()
    {
        return view('petugas.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:petugas,email',
            'password' => 'required|string|min:6|confirmed',
            'hak_akses' => 'required|in:admin,petugas,viewer',
        ]);

        $data['password'] = Hash::make($data['password']);

        User::create($data);

        return redirect()->route('petugas.index')->with('success', 'Petugas dibuat.');
    }

    public function show(User $petuga)
    {
        return view('petugas.show', ['petuga' => $petuga]);
    }

    public function edit(User $petuga)
    {
        return view('petugas.edit', ['petuga' => $petuga]);
    }

    public function update(Request $request, User $petuga)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => "required|email|unique:petugas,email,{$petuga->id}",
            'password' => 'nullable|string|min:6|confirmed',
            'hak_akses' => 'required|in:admin,petugas,viewer',
        ]);

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $petuga->update($data);

        return redirect()->route('petugas.index')->with('success', 'Petugas diperbarui.');
    }

    public function destroy(User $petuga)
    {
        $petuga->delete();
        return redirect()->route('petugas.index')->with('success', 'Petugas dihapus.');
    }
}
