@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card border-0 shadow-sm mb-5">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 text-primary fw-bold"><i class="bi bi-pencil-square"></i> Kirim Aspirasi Baru</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('aspirasi.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">NISN</label>
                            <input type="text" name="nisn" class="form-control" placeholder="Masukkan NISN" required>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Nama Siswa</label>
                            <input type="text" name="nama_siswa" class="form-control" placeholder="Nama Lengkap" required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Kelas</label>
                            <input type="text" name="kelas" class="form-control" placeholder="Contoh: XII RPL 1" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Kategori Sarana</label>
                        <select name="kategori" class="form-select" required>
                            <option value="" selected disabled>-- Pilih Kategori --</option>
                            <option value="Kelistrikan">Kelistrikan</option>
                            <option value="Kebersihan">Kebersihan</option>
                            <option value="Infrastruktur">Infrastruktur</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Deskripsi Laporan</label>
                        <textarea name="deskripsi" class="form-control" rows="4" placeholder="Jelaskan detail kerusakan atau keluhan..." required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Foto Bukti (Opsional)</label>
                        <input type="file" name="foto" class="form-control">
                        <small class="text-muted italic">Format: JPG, PNG, JPEG (Maks. 2MB)</small>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary fw-bold shadow-sm">
                            <i class="bi bi-send"></i> Kirim Laporan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <h4 class="mb-3 fw-bold text-secondary text-center">Histori Aspirasi Anda</h4>
        <div class="table-responsive bg-white rounded shadow-sm p-3">
            <table class="table table-hover align-middle">
                <thead class="table-light text-center">
                    <tr>
                        <th>Tanggal</th>
                        <th>Identitas</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Umpan Balik Admin</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($aspirasis as $item)
                    <tr>
                        <td class="text-center">{{ $item->created_at->format('d/m/Y') }}</td>
                        <td>
                            <strong>{{ $item->nama_siswa }}</strong><br>
                            <span class="text-muted small">Kelas: {{ $item->kelas }}</span>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-light text-primary border">{{ $item->kategori }}</span>
                        </td>
                        <td class="text-center">
                            @if($item->status == 'Pending')
                                <span class="badge bg-secondary">Pending</span>
                            @elseif($item->status == 'Proses')
                                <span class="badge bg-primary">Proses</span>
                            @else
                                <span class="badge bg-success">Selesai</span>
                            @endif
                        </td>
                        <td class="text-muted italic small">
                            {{ $item->feedback ?? 'Menunggu tanggapan admin...' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4">Belum ada aspirasi yang masuk.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection