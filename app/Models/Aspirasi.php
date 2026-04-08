<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aspirasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'nisn', 'nama_siswa', 'kelas', 'kategori', 'deskripsi', 'foto', 'status', 'feedback'
    ];
}