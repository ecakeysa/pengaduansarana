<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use Illuminate\Http\Request;

class AspirasiController extends Controller
{
    /**
     * HALAMAN SISWA
     * Menampilkan form input dan histori aspirasi milik siswa.
     */
    public function index()
    {
        // Mengambil semua data aspirasi terbaru untuk ditampilkan di tabel histori siswa
        $aspirasis = Aspirasi::latest()->get();
        return view('aspirasi.index', compact('aspirasis'));
    }

    /**
     * SIMPAN ASPIRASI
     * Memproses data yang dikirim dari form siswa.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nisn' => 'required',
            'nama_siswa' => 'required',
            'kelas' => 'required',
            'kategori' => 'required',
            'deskripsi' => 'required',
            'foto' => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        // Logika Upload Foto
        if ($request->hasFile('foto')) {
            $nama_foto = time() . '.' . $request->foto->extension();
            $request->foto->move(public_path('uploads'), $nama_foto);
            $data['foto'] = $nama_foto;
        }

        Aspirasi::create($data);

        return redirect()->back()->with('success', 'Aspirasi Anda berhasil dikirim! Silakan cek histori di bawah.');
    }

    /**
     * HALAMAN ADMIN (DENGAN FILTER)
     * Menampilkan list aspirasi keseluruhan sesuai kriteria "Hasil yang Diharapkan".
     */
    public function admin(Request $request)
    {
        $query = Aspirasi::query();

        // 1. Filter Pencarian Nama Siswa atau NISN
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('nama_siswa', 'like', '%' . $request->search . '%')
                  ->orWhere('nisn', 'like', '%' . $request->search . '%');
            });
        }

        // 2. Filter Berdasarkan Kategori
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        // 3. Filter Berdasarkan Bulan (List Per Bulan)
        if ($request->filled('bulan')) {
            $query->whereMonth('created_at', $request->bulan);
        }

        // 4. Filter Berdasarkan Tanggal Spesifik (List Per Tanggal)
        if ($request->filled('tanggal')) {
            $query->whereDate('created_at', $request->tanggal);
        }

        // Ambil data terbaru hasil filter
        $aspirasis = $query->latest()->get();

        return view('aspirasi.admin', compact('aspirasis'));
    }

    /**
     * UPDATE STATUS & FEEDBACK (ADMIN)
     * Memberikan umpan balik dan merubah status penyelesaian.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required',
            'feedback' => 'nullable'
        ]);

        $aspirasi = Aspirasi::findOrFail($id);
        
        $aspirasi->update([
            'status' => $request->status,
            'feedback' => $request->feedback
        ]);

        return redirect()->back()->with('success', 'Status dan Umpan Balik berhasil diperbarui!');
    }
}