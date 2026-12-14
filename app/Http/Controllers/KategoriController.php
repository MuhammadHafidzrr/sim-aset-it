<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::withCount('asets')->orderBy('nama_kategori')->get();
        return view('kategoris.index', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->merge([
            'kode_prefix' => strtoupper(trim($request->kode_prefix)),
        ]);

        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:50',
            'kode_prefix'   => 'required|string|max:10|unique:kategoris,kode_prefix',
        ]);

        Kategori::create($validated);

        return redirect()->route('kategoris.index')->with('success', 'Kategori perangkat berhasil ditambahkan.');
    }

    public function destroy(Kategori $kategori)
    {
        if ($kategori->asets()->count() > 0) {
            return redirect()->route('kategoris.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih memiliki data aset terdaftar.');
        }

        $kategori->delete();
        return redirect()->route('kategoris.index')->with('success', 'Kategori perangkat berhasil dihapus.');
    }
}