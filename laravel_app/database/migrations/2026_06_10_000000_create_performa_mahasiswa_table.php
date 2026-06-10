<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('performa_mahasiswa', function (Blueprint $table) {
            $table->string('id_mahasiswa', 10)->primary();
            $table->integer('jam_belajar_per_minggu');
            $table->integer('skor_ujian');
            $table->integer('kehadiran_persen');
            $table->integer('nilai_tugas');
            $table->string('kategori', 30);
        });
    }

    public function down()
    {
        Schema::dropIfExists('performa_mahasiswa');
    }
};
