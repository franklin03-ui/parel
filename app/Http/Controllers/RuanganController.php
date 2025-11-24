<?php

namespace App\Http\Controllers;

use App\Models\Ruangan;
use Illuminate\Http\Request;

class RuanganController extends Controller
{
    public function index()
    {
        $ruangan = Ruangan::all();
        return view('ruangan.index', ['items' => $ruangan]);
    }

    public function create()
    {
        return view('ruangan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_ruangan' => 'required|string',
            'kode_ruangan' => 'required|string',
            //'luas' => 'required|string',
            'bangunan_id' => 'required|string',
        ]);

        Ruangan::create($validated);

        return redirect()->route('ruangan.index')->with('success', 'Data Berhasil Ditambahkan!');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $ruangan = Ruangan::findOrFail($id);
        return view('ruangan.edit', ['ruangan' => $ruangan]);
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'nama_ruangan' => 'required|string',
            'kode_ruangan' => 'required|string',
            'bangunan_id' => 'required|string',
        ]);

        $ruangan = Ruangan::findOrFail($id);
        $ruangan->update($validated);

        return redirect()->route('ruangan.index')->with('success', 'Data Berhasil Diubah!');
    }

    public function destroy(string $id)
    {
        Ruangan::destroy($id);
        return redirect()->route('ruangan.index')->with('success', 'Data Berhasil Dihapus!');
    }
}
