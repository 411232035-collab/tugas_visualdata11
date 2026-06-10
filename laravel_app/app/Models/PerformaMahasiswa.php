<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PerformaMahasiswa extends Model
{
    use HasFactory;

    protected $table = 'performa_mahasiswa';
    protected $primaryKey = 'id_mahasiswa';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'id_mahasiswa',
        'jam_belajar_per_minggu',
        'skor_ujian',
        'kehadiran_persen',
        'nilai_tugas',
        'kategori',
    ];
}
