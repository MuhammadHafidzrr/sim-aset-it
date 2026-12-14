<?php

namespace App\Http\Controllers;

use App\Models\Aset;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAset      = Aset::count();
        $asetBaik       = Aset::where('kondisi', 'Baik')->count();
        $asetPerbaikan  = Aset::where('kondisi', 'Perbaikan')->count();
        $asetRusak      = Aset::where('kondisi', 'Rusak')->count();

        $asetBermasalah = Aset::with('kategori')
            ->whereIn('kondisi', ['Perbaikan', 'Rusak'])
            ->latest('updated_at')
            ->get();

        return view('dashboard', compact(
            'totalAset',
            'asetBaik',
            'asetPerbaikan',
            'asetRusak',
            'asetBermasalah'
        ));
    }
}