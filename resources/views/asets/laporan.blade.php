@extends('layouts.app')

@section('title', 'Cetak Laporan Inventaris')
@section('page_title', 'Cetak Laporan Inventaris Aset IT')

@section('content')
<div class="mb-3 d-flex justify-content-end no-print">
    <button onclick="window.print()" class="btn btn-red">
        <i class="bi bi-printer-fill me-1"></i> Cetak / Simpan PDF
    </button>
</div>

<div class="card-clean p-4 p-md-5">
    <div class="border-bottom border-3 border-danger pb-3 mb-4 text-center">
        <img src="{{ asset('images/shuangfei-logo-red.png') }}" alt="Logo Perusahaan" style="max-height: 60px;" class="mb-2">
        <h4 class="fw-bold text-uppercase mb-1">PT. SHUANGFEI ELECTRIC SYSTEMS MANUFACTURING</h4>
        <div class="fw-semibold text-danger">DIVISI IT SUPPORT & INFRASTRUKTUR</div>
    </div>

    <div class="table-responsive mb-0">
        <table class="table table-bordered align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="text-center">No</th>
                    <th>Kode Aset</th>
                    <th>Kategori</th>
                    <th>Nama Perangkat</th>
                    <th>Pemegang / Lokasi</th>
                    <th class="text-center">Kondisi</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($asets as $index => $aset)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td class="fw-bold">{{ $aset->kode_aset }}</td>
                        <td>{{ $aset->kategori->nama_kategori }}</td>
                        <td>{{ $aset->nama_perangkat }}</td>
                        <td>{{ $aset->pemegang }}</td>
                        <td class="text-center">{{ $aset->kondisi }}</td>
                        <td>{{ $aset->keterangan ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection