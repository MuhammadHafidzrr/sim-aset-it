@extends('layouts.app')

@section('title', 'Kelola Kategori')
@section('page_title', 'Kelola Kategori Perangkat IT')

@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="card-clean p-4">
            <h6 class="fw-bold text-danger mb-3">Tambah Kategori Baru</h6>
            <form action="{{ route('kategoris.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Kategori</label>
                    <input type="text" name="nama_kategori" class="form-control" placeholder="Contoh: Monitor" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Kode Prefix (Singkatan)</label>
                    <input type="text" name="kode_prefix" class="form-control text-uppercase" maxlength="10" placeholder="Contoh: MON" required>
                    <div class="form-text">Digunakan untuk penomoran otomatis (IT-MON-001).</div>
                </div>
                <button type="submit" class="btn btn-red w-100">
                    <i class="bi bi-plus-circle me-1"></i> Simpan Kategori
                </button>
            </form>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card-clean p-4">
            <h6 class="fw-bold mb-3">Daftar Kategori Terdaftar</h6>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-danger">
                        <tr>
                            <th>No</th>
                            <th>Nama Kategori</th>
                            <th>Kode Prefix</th>
                            <th>Jumlah Aset</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kategoris as $index => $kat)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="fw-semibold">{{ $kat->nama_kategori }}</td>
                                <td><span class="badge bg-danger-subtle text-danger border border-danger-subtle">{{ $kat->kode_prefix }}</span></td>
                                <td>{{ $kat->asets_count }} unit</td>
                                <td class="text-center">
                                    <form action="{{ route('kategoris.destroy', $kat->id) }}" method="POST" onsubmit="return confirm('Hapus kategori {{ $kat->nama_kategori }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection