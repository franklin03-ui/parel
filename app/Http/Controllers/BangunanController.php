<?php

namespace App\Http\Controllers;

use App\Models\Bangunan;
use App\Models\Tanah;
use Illuminate\Http\Request;

class BangunanController extends Controller
{
    public function index()
    {
        $bangunan = Bangunan::all();
        return view('bangunan.index', ['items' => $bangunan]);
    }

    public function create()
    {
        $tanahList = Tanah::all();
        return view('bangunan.create', compact('tanahList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_bangunan' => 'required|string',
            'kode_bangunan' => 'required|string',
            'tanah_id' => 'required|exists:tanah,id',
        ]);

        Bangunan::create($validated);
        return redirect()->route('bangunan.index')->with('success', 'Data Berhasil Ditambahkan!');
    }

    public function edit(string $id)
    {
        $bangunan = Bangunan::findOrFail($id);
        $tanahList = Tanah::all();

        return view('bangunan.edit', compact('bangunan', 'tanahList'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'nama_bangunan' => 'required|string',
            'kode_bangunan' => 'required|string',
            'tanah_id' => 'required|exists:tanah,id',
        ]);

        $bangunan = Bangunan::findOrFail($id);
        $bangunan->update($validated);

        return redirect()->route('bangunan.index')->with('success', 'Data Berhasil Diubah!');
    }

    public function destroy(string $id)
    {
        Bangunan::destroy($id);
        return redirect()->route('bangunan.index')->with('success', 'Data Berhasil Dihapus!');
    }
}
    