<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggaran extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_siswa',
        'jenjang',
        'kelas',
        'tanggal',
        'kategori_pelanggaran',
        'jenis_pelanggaran',
        'skor'
    ];

}
