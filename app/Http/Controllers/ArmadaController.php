<?php

namespace App\Http\Controllers;

use App\Models\Armada;
use Illuminate\Http\Request;

class ArmadaController extends Controller
{
    // tampil semua data
    public function index()
    {
        $armada = Armada::all();
        return view('armada.index', compact('armada'));
    }

    // form tambah
    public function create()
    {
        return view('armada.create');
    }

    // simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'jenis_armada' => 'required',
            'nomor_seri' => 'required',
            'kapasitas' => 'required',
            'status' => 'required',
            'jadwal_rawat' => 'required|date',
        ]);

        Armada::create($request->all());

        return redirect()->route('armada.index')->with('success', 'Data berhasil ditambahkan');
    }

    // form edit
    public function edit(Armada $armada)
    {
        return view('armada.edit', compact('armada'));
    }

    // simpan perubahan
    public function update(Request $request, Armada $armada)
    {
        $request->validate([
            'jenis_armada' => 'required',
            'nomor_seri' => 'required',
            'kapasitas' => 'required',
            'status' => 'required',
            'jadwal_rawat' => 'required|date',
        ]);

        $armada->update($request->all());

        return redirect()->route('armada.index')->with('success', 'Data berhasil diubah');
    }

    // hapus data
    public function destroy(Armada $armada)
    {
        $armada->delete();

        return redirect()->route('armada.index')->with('success', 'Data berhasil dihapus');
    }
}
