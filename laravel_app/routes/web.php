<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GrafikMahasiswaController;

Route::redirect('/', '/praktikum-eda');
Route::get('/praktikum-eda', [GrafikMahasiswaController::class, 'index'])->name('praktikum.eda');
Route::get('/praktikum-eda/analysis', [GrafikMahasiswaController::class, 'analysis'])->name('praktikum.analysis');
Route::get('/praktikum-eda/report/download', [GrafikMahasiswaController::class, 'downloadReport'])->name('praktikum.report.download');
