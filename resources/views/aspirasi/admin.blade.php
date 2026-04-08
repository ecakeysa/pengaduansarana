@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark"><i class="bi bi-speedometer2"></i> Dashboard Admin</h3>
        <span class="badge bg-primary px-3 py-2 shadow-sm">Total Laporan: {{ $aspirasis->count() }}</span>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-header bg-white fw-bold text-secondary py-3">
            <i class="bi bi-filter-left me-1"></i> Filter Data Aspirasi
        </div>
        <div class="card-body">
            <form action="{{ route('aspirasi.admin') }}" method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="small fw-bold text-muted">Cari Nama / NISN</label>
                    <input type="text" name="search" class="form-control" placeholder="Masukkan kata kunci..." value="{{ request('search') }}">
                </div>

                <div class="col-md-2">
                    <label class="small fw-bold text-muted">Kategori</label>
                    <select name="kategori" class="form-select">
                        <option value="">Semua Kategori</option>
                        <option value="Kelistrikan" {{ request('kategori') == 'Kelistrikan' ? 'selected' : '' }}>Kelistrikan</option>
                        <option value="Kebersihan" {{ request('kategori') == 'Kebersihan' ? 'selected' : '' }}>Kebersihan</option>
                        <option value="Infrastruktur" {{ request('kategori') == 'Infrastruktur' ? 'selected' : '' }}>Infrastruktur</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="small fw-bold text-muted">Bulan</label>
                    <select name="bulan" class="form-select">
                        <option value="">Semua Bulan</option>
                        @for($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}" {{ request('bulan') == $i ? 'selected' : '' }}>
                                {{ date('F', mktime(0, 0, 0, $i, 1)) }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div class="col-md-5 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary fw-bold px-4">
                        <i class="bi bi-search me-1"></i> Filter
                    </button>
                    <a href="{{ route('aspirasi.admin') }}" class="btn btn-outline-secondary fw-bold px-4">
                        <i class="bi bi-arrow-clockwise me-1"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="ps-3 py-3">Identitas Pelapor</th>
                            <th>Detail Aspirasi</th>
                            <th class="text-center">Lampiran</th>
                            <th class="text-center">Aksi & Umpan Balik</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($aspirasis as $item)
                        <tr>
                            <td class="ps-3" style="width: 250px;">
                                <div class="fw-bold text-primary">{{ $item->nama_siswa }}</div>
                                <div class="text-muted small"><i class="bi bi-mortarboard me-1"></i> Kelas: {{ $item->kelas }}</div>
                                <div class="text-muted small"><i class="bi bi-card-text me-1"></i> NISN: {{ $item->nisn }}</div>
                                <div class="mt-2 small text-secondary">
                                    <i class="bi bi-calendar3 me-1"></i> {{ $item->created_at->format('d M Y, H:i') }}
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border border-info mb-2">{{ $item->kategori }}</span><br>
                                <p class="mb-0 small text-dark" style="max-width: 400px; text-align: justify;">
                                    {{ $item->deskripsi }}
                                </p>
                            </td>
                            <td class="text-center">
                                @if($item->foto)
                                    <a href="{{ asset('uploads/'.$item->foto) }}" target="_blank">
                                        <img src="{{ asset('uploads/'.$item->foto) }}" class="rounded shadow-sm border" width="70" height="70" style="object-fit: cover;">
                                    </a>
                                @else
                                    <span class="badge bg-light text-muted fw-normal border">No Image</span>
                                @endif
                            </td>
                            <td class="pe-3" style="width: 350px;">
                                <form action="{{ route('aspirasi.update', $item->id) }}" method="POST" class="p-3 bg-light rounded border border-warning shadow-sm">
                                    @csrf
                                    @method('PUT')
                                    <div class="mb-2">
                                        <label class="small fw-bold mb-1">Status Penyelesaian:</label>
                                        <select name="status" class="form-select form-select-sm border-primary">
                                            <option value="Pending" {{ $item->status == 'Pending' ? 'selected' : '' }}>🟡 Pending</option>
                                            <option value="Proses" {{ $item->status == 'Proses' ? 'selected' : '' }}>🔵 Dalam Proses</option>
                                            <option value="Selesai" {{ $item->status == 'Selesai' ? 'selected' : '' }}>🟢 Selesai</option>
                                        </select>
                                    </div>
                                    <div class="mb-2">
                                        <label class="small fw-bold mb-1">Umpan Balik / Tanggapan:</label>
                                        <textarea name="feedback" class="form-control form-control-sm border-primary" rows="2" placeholder="Tuliskan respon untuk siswa...">{{ $item->feedback }}</textarea>
                                    </div>
                                    <button type="submit" class="btn btn-success btn-sm w-100 fw-bold shadow-sm">
                                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <i class="bi bi-folder2-open display-4 text-muted"></i>
                                <p class="text-muted mt-2">Tidak ada data aspirasi yang ditemukan.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection