@extends('layouts.app')

@section('title', 'Kelola Data Aset')
@section('page_title', 'Kelola Data Aset IT')

@section('content')
<div class="card-clean p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <form action="{{ route('asets.index') }}" method="GET" class="d-flex flex-wrap gap-2">
            <input type="text" name="search" class="form-control" style="width: 240px;" placeholder="Cari kode, perangkat, pemegang..." value="{{ request('search') }}">
            <select name="kategori_id" class="form-select" style="width: 180px;">
                <option value="">Semua Kategori</option>
                @foreach($kategoris as $kat)
                    <option value="{{ $kat->id }}" {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>
                        {{ $kat->nama_kategori }}
                    </option>
                @endforeach
            </select>
            <select name="kondisi" class="form-select" style="width: 150px;">
                <option value="">Semua Kondisi</option>
                <option value="Baik" {{ request('kondisi') == 'Baik' ? 'selected' : '' }}>Baik</option>
                <option value="Perbaikan" {{ request('kondisi') == 'Perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                <option value="Rusak" {{ request('kondisi') == 'Rusak' ? 'selected' : '' }}>Rusak</option>
            </select>
            <button type="submit" class="btn btn-outline-danger">
                <i class="bi bi-search"></i> Filter
            </button>
            @if(request()->hasAny(['search', 'kategori_id', 'kondisi']))
                <a href="{{ route('asets.index') }}" class="btn btn-light border">Reset</a>
            @endif
        </form>

        <button type="button" class="btn btn-red" data-bs-toggle="modal" data-bs-target="#modalTambahAset">
            <i class="bi bi-plus-lg me-1"></i> Tambah Aset Baru
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-danger">
                <tr>
                    <th>No</th>
                    <th>Kode Aset</th>
                    <th>Nama Perangkat</th>
                    <th>Kategori</th>
                    <th>Pemegang / Lokasi</th>
                    <th>Kondisi</th>
                    <th>Keterangan</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($asets as $index => $aset)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="fw-bold text-danger">{{ $aset->kode_aset }}</td>
                        <td class="fw-semibold">{{ $aset->nama_perangkat }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $aset->kategori->nama_kategori }}</span></td>
                        <td>{{ $aset->pemegang }}</td>
                        <td>
                            @if($aset->kondisi === 'Baik')
                                <span class="badge bg-success">Baik</span>
                            @elseif($aset->kondisi === 'Perbaikan')
                                <span class="badge bg-warning text-dark">Perbaikan</span>
                            @else
                                <span class="badge bg-danger">Rusak</span>
                            @endif
                        </td>
                        <td class="small text-muted">{{ $aset->keterangan ?? '-' }}</td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $aset->id }}">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <form action="{{ route('asets.destroy', $aset->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data aset {{ $aset->kode_aset }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>

                    <!-- Modal Edit Aset -->
                    <div class="modal fade" id="modalEdit{{ $aset->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form action="{{ route('asets.update', $aset->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header bg-danger text-white">
                                        <h6 class="modal-title fw-bold">Edit Data Aset - {{ $aset->kode_aset }}</h6>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold">Kode Aset</label>
                                            <input type="text" name="kode_aset" class="form-control" value="{{ $aset->kode_aset }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold">Kategori</label>
                                            <select name="kategori_id" class="form-select" required>
                                                @foreach($kategoris as $kat)
                                                    <option value="{{ $kat->id }}" {{ $aset->kategori_id == $kat->id ? 'selected' : '' }}>
                                                        {{ $kat->nama_kategori }} ({{ $kat->kode_prefix }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold">Nama Perangkat & Spesifikasi</label>
                                            <input type="text" name="nama_perangkat" class="form-control" value="{{ $aset->nama_perangkat }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold">Pemegang / Lokasi Ruangan</label>
                                            <input type="text" name="pemegang" class="form-control" value="{{ $aset->pemegang }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold">Kondisi</label>
                                            <select name="kondisi" class="form-select" required>
                                                <option value="Baik" {{ $aset->kondisi === 'Baik' ? 'selected' : '' }}>Baik</option>
                                                <option value="Perbaikan" {{ $aset->kondisi === 'Perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                                                <option value="Rusak" {{ $aset->kondisi === 'Rusak' ? 'selected' : '' }}>Rusak</option>
                                            </select>
                                        </div>
                                        <div class="mb-0">
                                            <label class="form-label small fw-semibold">Keterangan</label>
                                            <textarea name="keterangan" class="form-control" rows="2">{{ $aset->keterangan }}</textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-red">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Belum ada data aset IT yang ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Aset -->
<div class="modal fade" id="modalTambahAset" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('asets.store') }}" method="POST">
                @csrf
                <div class="modal-header bg-danger text-white">
                    <h6 class="modal-title fw-bold">Tambah Data Aset IT Baru</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kategori Perangkat</label>
                        <select name="kategori_id" id="selectKategoriTambah" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($kategoris as $kat)
                                <option value="{{ $kat->id }}">{{ $kat->nama_kategori }} ({{ $kat->kode_prefix }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kode Aset (Otomatis / Dapat Diedit)</label>
                        <input type="text" name="kode_aset" id="inputKodeAsetTambah" class="form-control fw-bold text-danger" placeholder="Contoh: IT-LPT-002" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Perangkat & Spesifikasi</label>
                        <input type="text" name="nama_perangkat" class="form-control" placeholder="Contoh: Asus ExpertBook B1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Pemegang / Lokasi Ruangan</label>
                        <input type="text" name="pemegang" class="form-control" placeholder="Contoh: Ahmad Fauzi (HRGA)" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kondisi Awal</label>
                        <select name="kondisi" class="form-select" required>
                            <option value="Baik">Baik</option>
                            <option value="Perbaikan">Perbaikan</option>
                            <option value="Rusak">Rusak</option>
                        </select>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-semibold">Keterangan (Opsional)</label>
                        <textarea name="keterangan" class="form-control" rows="2" placeholder="Catatan tambahan perangkat..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-red">Simpan Data Aset</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const nextCodes = @json($nextCodes);
    const selectKat = document.getElementById('selectKategoriTambah');
    const inputKode = document.getElementById('inputKodeAsetTambah');

    if (selectKat && inputKode) {
        selectKat.addEventListener('change', function () {
            inputKode.value = nextCodes[this.value] || '';
        });
    }
</script>
@endpush