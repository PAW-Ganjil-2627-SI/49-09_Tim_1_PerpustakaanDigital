<?php

namespace App\Http\Controllers;

use App\Models\Penerbit;
use Illuminate\Http\Request;

class PenerbitController extends Controller
{
    // Menampilkan seluruh data penerbit
    public function index()
    {
        $penerbits = Penerbit::all();

        return view('penerbit.index', compact('penerbits'));
    }

    // Menampilkan formulir tambah penerbit
    public function create()
    {
        return view('penerbit.create');
    }

    // Menyimpan penerbit baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_penerbit' => 'required|string|max:255',
            'kontak_sales' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'wilayah_asal' => 'nullable|string|max:100',
        ]);

        Penerbit::create($validated);

        return redirect()
            ->route('penerbit.index')
            ->with('success', 'Data penerbit berhasil ditambahkan.');
    }

    // Menampilkan formulir edit penerbit
    public function edit($id)
    {
        $penerbit = Penerbit::findOrFail($id);

        return view('penerbit.edit', compact('penerbit'));
    }

    // Memperbarui data penerbit
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_penerbit' => 'required|string|max:255',
            'kontak_sales' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'wilayah_asal' => 'nullable|string|max:100',
        ]);

        $penerbit = Penerbit::findOrFail($id);

        $penerbit->update($validated);

        return redirect()
            ->route('penerbit.index')
            ->with('success', 'Data penerbit berhasil diperbarui.');
    }

    // Menghapus data penerbit
    public function destroy($id)
    {
        $penerbit = Penerbit::findOrFail($id);

        $penerbit->delete();

        return redirect()
            ->route('penerbit.index')
            ->with('success', 'Data penerbit berhasil dihapus.');
    }
}