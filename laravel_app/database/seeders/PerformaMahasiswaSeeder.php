<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PerformaMahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('performa_mahasiswa')->insert([
            ['id_mahasiswa' => 'MHS001', 'jam_belajar_per_minggu' => 18, 'skor_ujian' => 72, 'kehadiran_persen' => 92, 'nilai_tugas' => 78, 'kategori' => 'Lancar'],
            ['id_mahasiswa' => 'MHS002', 'jam_belajar_per_minggu' => 25, 'skor_ujian' => 88, 'kehadiran_persen' => 98, 'nilai_tugas' => 90, 'kategori' => 'Lancar'],
            ['id_mahasiswa' => 'MHS003', 'jam_belajar_per_minggu' => 8, 'skor_ujian' => 55, 'kehadiran_persen' => 70, 'nilai_tugas' => 62, 'kategori' => 'Kurang Fokus'],
            ['id_mahasiswa' => 'MHS004', 'jam_belajar_per_minggu' => 40, 'skor_ujian' => 78, 'kehadiran_persen' => 95, 'nilai_tugas' => 82, 'kategori' => 'Perlu Perhatian'],
            ['id_mahasiswa' => 'MHS005', 'jam_belajar_per_minggu' => 12, 'skor_ujian' => 64, 'kehadiran_persen' => 84, 'nilai_tugas' => 70, 'kategori' => 'Perlu Perhatian'],
            ['id_mahasiswa' => 'MHS006', 'jam_belajar_per_minggu' => 33, 'skor_ujian' => 92, 'kehadiran_persen' => 99, 'nilai_tugas' => 93, 'kategori' => 'Lancar'],
            ['id_mahasiswa' => 'MHS007', 'jam_belajar_per_minggu' => 20, 'skor_ujian' => 80, 'kehadiran_persen' => 88, 'nilai_tugas' => 85, 'kategori' => 'Lancar'],
            ['id_mahasiswa' => 'MHS008', 'jam_belajar_per_minggu' => 5, 'skor_ujian' => 44, 'kehadiran_persen' => 62, 'nilai_tugas' => 58, 'kategori' => 'Kurang Fokus'],
            ['id_mahasiswa' => 'MHS009', 'jam_belajar_per_minggu' => 28, 'skor_ujian' => 85, 'kehadiran_persen' => 96, 'nilai_tugas' => 88, 'kategori' => 'Lancar'],
            ['id_mahasiswa' => 'MHS010', 'jam_belajar_per_minggu' => 15, 'skor_ujian' => 70, 'kehadiran_persen' => 82, 'nilai_tugas' => 75, 'kategori' => 'Perlu Perhatian'],
            ['id_mahasiswa' => 'MHS011', 'jam_belajar_per_minggu' => 22, 'skor_ujian' => 81, 'kehadiran_persen' => 90, 'nilai_tugas' => 87, 'kategori' => 'Lancar'],
            ['id_mahasiswa' => 'MHS012', 'jam_belajar_per_minggu' => 37, 'skor_ujian' => 95, 'kehadiran_persen' => 99, 'nilai_tugas' => 94, 'kategori' => 'Lancar'],
            ['id_mahasiswa' => 'MHS013', 'jam_belajar_per_minggu' => 10, 'skor_ujian' => 60, 'kehadiran_persen' => 75, 'nilai_tugas' => 65, 'kategori' => 'Perlu Perhatian'],
            ['id_mahasiswa' => 'MHS014', 'jam_belajar_per_minggu' => 48, 'skor_ujian' => 68, 'kehadiran_persen' => 97, 'nilai_tugas' => 70, 'kategori' => 'Perlu Perhatian'],
            ['id_mahasiswa' => 'MHS015', 'jam_belajar_per_minggu' => 18, 'skor_ujian' => 75, 'kehadiran_persen' => 85, 'nilai_tugas' => 80, 'kategori' => 'Lancar'],
            ['id_mahasiswa' => 'MHS016', 'jam_belajar_per_minggu' => 27, 'skor_ujian' => 84, 'kehadiran_persen' => 92, 'nilai_tugas' => 88, 'kategori' => 'Lancar'],
            ['id_mahasiswa' => 'MHS017', 'jam_belajar_per_minggu' => 42, 'skor_ujian' => 58, 'kehadiran_persen' => 70, 'nilai_tugas' => 63, 'kategori' => 'Kurang Fokus'],
            ['id_mahasiswa' => 'MHS018', 'jam_belajar_per_minggu' => 11, 'skor_ujian' => 62, 'kehadiran_persen' => 78, 'nilai_tugas' => 68, 'kategori' => 'Perlu Perhatian'],
            ['id_mahasiswa' => 'MHS019', 'jam_belajar_per_minggu' => 31, 'skor_ujian' => 91, 'kehadiran_persen' => 97, 'nilai_tugas' => 92, 'kategori' => 'Lancar'],
            ['id_mahasiswa' => 'MHS020', 'jam_belajar_per_minggu' => 7, 'skor_ujian' => 50, 'kehadiran_persen' => 68, 'nilai_tugas' => 55, 'kategori' => 'Kurang Fokus'],
        ]);
    }
}
