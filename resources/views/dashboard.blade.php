@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Ringkasan Aset IT')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card-clean p-3 border-start border-4 border-danger">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-semibold">Total Perangkat IT</div>
                    <h3 class="fw-bold mb-0 mt-1">{{ $totalAset }}</h3>
                </div>
                <div class="bg-danger-subtle text-danger rounded-3 p-3">
                    <i class="bi bi-hdd-stack fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-clean p-3 border-start border-4 border-success">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-semibold">Kondisi Baik</div>
                    <h3 class="fw-bold text-success mb-0 mt-1">{{ $asetBaik }}</h3>
                </div>
                <div class="bg-success-subtle text-success rounded-3 p-3">
                    <i class="bi bi-check-circle fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-clean p-3 border-start border-4 border-warning">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-semibold">Dalam Perbaikan</div>
                    <h3 class="fw-bold text-warning mb-0 mt-1">{{ $asetPerbaikan }}</h3>
                </div>
                <div class="bg-warning-subtle text-warning rounded-3 p-3">
                    <i class="bi bi-tools fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-clean p-3 border-start border-4 border-secondary">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-semibold">Kondisi Rusak</div>
                    <h3 class="fw-bold text-secondary mb-0 mt-1">{{ $asetRusak }}</h3>
                </div>
                <div class="bg-secondary-subtle text-secondary rounded-3 p-3">
                    <i class="bi bi-x-octagon fs-4"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card-clean p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h6 class="fw-bold mb-0">Perangkat Memerlukan Perhatian (Perbaikan / Rusak)</h6>
            <small class="text-muted">Daftar perangkat IT yang membutuhkan tindak lanjut dukungan teknis</small>
        </div>
        <a href="{{ route('asets.index') }}" class="btn btn-sm btn-red">
            <i class="bi bi-arrow-right-circle me-1"></i> Kelola Semua Aset
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode Aset</th>
                    <th>Nama Perangkat</th>
                    <th>Kategori</th>
                    <th>Pemegang / Lokasi</th>
                    <th>Status</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($asetBermasalah as $item)
                    <tr>
                        <td class="fw-bold text-danger">{{ $item->kode_aset }}</td>
                        <td>{{ $item->nama_perangkat }}</td>
                        <td>{{ $item->kategori->nama_kategori }}</td>
                        <td>{{ $item->pemegang }}</td>
                        <td>
                            @if($item->kondisi === 'Perbaikan')
                                <span class="badge bg-warning text-dark">Perbaikan</span>
                            @else
                                <span class="badge bg-danger">Rusak</span>
                            @endif
                        </td>
                        <td class="text-muted small">{{ $item->keterangan ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Seluruh perangkat IT saat ini dalam kondisi Baik.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection