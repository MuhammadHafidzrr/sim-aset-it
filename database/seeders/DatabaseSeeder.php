<?php

namespace Database\Seeders;

use App\Models\Aset;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'nama' => 'Staff IT Support',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        $lpt = Kategori::create(['nama_kategori' => 'Laptop', 'kode_prefix' => 'LPT']);
        $pc  = Kategori::create(['nama_kategori' => 'PC Desktop', 'kode_prefix' => 'PC']);
        $prt = Kategori::create(['nama_kategori' => 'Printer & Scanner', 'kode_prefix' => 'PRT']);
        $net = Kategori::create(['nama_kategori' => 'Perangkat Jaringan', 'kode_prefix' => 'NET']);

        Aset::create([
            'kategori_id' => $lpt->id,
            'user_id' => $admin->id,
            'kode_aset' => 'IT-LPT-001',
            'nama_perangkat' => 'Lenovo ThinkPad T14 Gen 3',
            'pemegang' => 'Budi Santoso (Engineering)',
            'kondisi' => 'Baik',
            'keterangan' => 'Unit operasional harian',
        ]);

        Aset::create([
            'kategori_id' => $pc->id,
            'user_id' => $admin->id,
            'kode_aset' => 'IT-PC-001',
            'nama_perangkat' => 'Dell OptiPlex 7090 + Monitor 24"',
            'pemegang' => 'Siti Aminah (Finance & Accounting)',
            'kondisi' => 'Baik',
            'keterangan' => 'Terhubung jaringan lokal',
        ]);

        Aset::create([
            'kategori_id' => $prt->id,
            'user_id' => $admin->id,
            'kode_aset' => 'IT-PRT-001',
            'nama_perangkat' => 'Epson EcoTank L3210',
            'pemegang' => 'Ruang Admin Produksi',
            'kondisi' => 'Perbaikan',
            'keterangan' => 'Pembersihan head printer dan penggantian roller',
        ]);

        Aset::create([
            'kategori_id' => $net->id,
            'user_id' => $admin->id,
            'kode_aset' => 'IT-NET-001',
            'nama_perangkat' => 'MikroTik RB4011iGS+RM',
            'pemegang' => 'Ruang Server Utama',
            'kondisi' => 'Baik',
            'keterangan' => 'Router gateway utama pabrik',
        ]);
    }
}