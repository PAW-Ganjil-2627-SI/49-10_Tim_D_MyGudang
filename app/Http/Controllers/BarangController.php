<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->query('search');

        $barang = Barang::when($search, function ($query, $search) {
            // when() hanya dijalankan kalau $search terisi
            $query->where(function ($q) use ($search) {
                $q->where('kode_barang', 'like', "%{$search}%")
                    ->orWhere('nama_barang', 'like', "%{$search}%");
            });
        })->latest('id')->get();

        return view('barang.index', compact('barang', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // return view barang.create
        return view('barang.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Barang::create($this->validasi($request));

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Barang $barang)
    {
        return view('barang.show', compact('barang'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Barang $barang)
    {
        return view('barang.edit', compact('barang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Barang $barang)
    {
        $barang->update($this->validasi($request, $barang));

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Barang $barang)
    {
        //$barang delete
        $barang->delete();

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil dihapus!');
    }

    private function validasi(Request $request, ?Barang $barang = null): array
    {
        return $request->validate([
            'kode_barang' => [
                'required',
                'string',
                'max:50',
                Rule::unique('barang', 'kode_barang')->ignore($barang?->id)
            ],
            'nama_barang' => ['required', 'string', 'max:100'],
            'kategori'    => ['required', Rule::in(Barang::KATEGORI)],
            'spesifikasi' => ['required', 'string'],
            'satuan'      => ['required', Rule::in(Barang::SATUAN)],
            'stok'        => ['required', 'integer', 'min:0'],
        ], [
            'required' => ':attribute wajib diisi.',
            'string'   => ':attribute harus berupa teks.',
            'max'      => ':attribute maksimal :max karakter.',
            'unique'   => ':attribute sudah terdaftar, gunakan yang lain.',
            'in'       => ':attribute yang dipilih tidak valid.',
            'integer'  => ':attribute harus berupa angka bulat.',
            'min'      => ':attribute minimal :min.',
        ], [
            'kode_barang' => 'Kode barang',
            'nama_barang' => 'Nama barang',
            'kategori'    => 'Kategori',
            'spesifikasi' => 'Spesifikasi',
            'satuan'      => 'Satuan',
            'stok'        => 'Stok',
        ]);
    }
}
