<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::latest()->get();
        return view('suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('suppliers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_supplier'   => 'required|unique:suppliers,kode_supplier',
            'nama_perusahaan' => 'required|string|max:255',
            'kategori_usaha'  => 'nullable|string|max:100',
            'alamat_kantor'   => 'required|string',
            'kota'            => 'required|string|max:100',
            'npwp'            => 'nullable|string|max:50',
            'nib'             => 'nullable|string|max:50',
            'nomor_siup'      => 'nullable|string|max:50',
            'nama_pic'        => 'required|string|max:100',
            'jabatan_pic'     => 'nullable|string|max:100',
            'no_hp_pic'       => 'required|string|max:20',
            'email_pic'       => 'nullable|email|max:100',
            'status'          => 'required|in:Aktif,Nonaktif',
        ]);

        Supplier::create($validated);

        return redirect()->route('suppliers.index')->with('success', 'Data supplier berhasil ditambahkan.');
    }

    public function show(Supplier $supplier)
    {
        return view('suppliers.show', compact('supplier'));
    }

    public function edit(Supplier $supplier)
    {
        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'kode_supplier'   => 'required|unique:suppliers,kode_supplier,' . $supplier->id,
            'nama_perusahaan' => 'required|string|max:255',
            'kategori_usaha'  => 'nullable|string|max:100',
            'alamat_kantor'   => 'required|string',
            'kota'            => 'required|string|max:100',
            'npwp'            => 'nullable|string|max:50',
            'nib'             => 'nullable|string|max:50',
            'nomor_siup'      => 'nullable|string|max:50',
            'nama_pic'        => 'required|string|max:100',
            'jabatan_pic'     => 'nullable|string|max:100',
            'no_hp_pic'       => 'required|string|max:20',
            'email_pic'       => 'nullable|email|max:100',
            'status'          => 'required|in:Aktif,Nonaktif',
        ]);

        $supplier->update($validated);

        return redirect()->route('suppliers.index')->with('success', 'Data supplier berhasil diperbarui.');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();
        return redirect()->route('suppliers.index')->with('success', 'Data supplier berhasil dihapus.');
    }
}