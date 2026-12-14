<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AsetController extends Controller
{
    public function index(Request $request)
    {
        $query = Aset::with(['kategori', 'user']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_aset', 'like', "%{$search}%")
                  ->orWhere('nama_perangkat', 'like', "%{$search}%")
                  ->orWhere('pemegang', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->kondisi);
        }

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        $asets = $query->latest()->get();
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        // Hitung saran kode aset otomatis berikutnya per kategori
        $nextCodes = [];
        foreach ($kategoris as $kat) {
            $count = Aset::where('kategori_id', $kat->id)->count() + 1;
            $nextCodes[$kat->id] = 'IT-' . $kat->kode_prefix . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);
        }

        return view('asets.index', compact('asets', 'kategoris', 'nextCodes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_aset'      => 'required|string|max:20|unique:asets,kode_aset',
            'kategori_id'    => 'required|exists:kategoris,id',
            'nama_perangkat' => 'required|string|max:100',
            'pemegang'       => 'required|string|max:100',
            'kondisi'        => 'required|in:Baik,Perbaikan,Rusak',
            'keterangan'     => 'nullable|string',
        ]);

        $validated['user_id'] = Auth::id();
        Aset::create($validated);

        return redirect()->route('asets.index')->with('success', 'Data aset IT berhasil ditambahkan.');
    }

    public function update(Request $request, Aset $aset)
    {
        $validated = $request->validate([
            'kode_aset'      => ['required', 'string', 'max:20', Rule::unique('asets', 'kode_aset')->ignore($aset->id)],
            'kategori_id'    => 'required|exists:kategoris,id',
            'nama_perangkat' => 'required|string|max:100',
            'pemegang'       => 'required|string|max:100',
            'kondisi'        => 'required|in:Baik,Perbaikan,Rusak',
            'keterangan'     => 'nullable|string',
        ]);

        $validated['user_id'] = Auth::id();
        $aset->update($validated);

        return redirect()->route('asets.index')->with('success', 'Data aset IT berhasil diperbarui.');
    }

    public function destroy(Aset $aset)
    {
        $aset->delete();
        return redirect()->route('asets.index')->with('success', 'Data aset IT berhasil dihapus.');
    }

    public function laporan()
    {
        $asets = Aset::with(['kategori', 'user'])->orderBy('kode_aset')->get();
        return view('asets.laporan', compact('asets'));
    }
}