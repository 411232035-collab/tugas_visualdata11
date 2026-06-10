<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use App\Models\PerformaMahasiswa;

class GrafikMahasiswaController extends Controller
{
    public function index()
    {
        $dataset = PerformaMahasiswa::all();

        if ($dataset->isEmpty()) {
            return "Dataset di database kosong. Silakan impor tabel performa_mahasiswa terlebih dahulu.";
        }

        $jamBelajarSorted = $dataset->pluck('jam_belajar_per_minggu')->sort()->values();
        $count = $jamBelajarSorted->count();

        $q1Index = (int) floor(($count - 1) * 0.25);
        $q3Index = (int) floor(($count - 1) * 0.75);

        $q1 = $jamBelajarSorted[$q1Index];
        $q3 = $jamBelajarSorted[$q3Index];
        $iqr = $q3 - $q1;
        $lowerBound = $q1 - (1.5 * $iqr);
        $upperBound = $q3 + (1.5 * $iqr);

        $outliers = $dataset->filter(function ($item) use ($lowerBound, $upperBound) {
            return $item->jam_belajar_per_minggu < $lowerBound || $item->jam_belajar_per_minggu > $upperBound;
        });

        $topOutliers = $outliers->sortByDesc('jam_belajar_per_minggu')->take(8);
        $r = $this->calculateCorrelation($dataset);
        $avgScore = round($dataset->avg('skor_ujian'), 1);
        $avgAttendance = round($dataset->avg('kehadiran_persen'), 1);

        $performanceSegments = [
            'High Performer' => $dataset->where('skor_ujian', '>=', 85)->count(),
            'Average' => $dataset->whereBetween('skor_ujian', [70, 84])->count(),
            'At Risk' => $dataset->where('skor_ujian', '<', 70)->count(),
        ];

        $categoryCounts = $dataset->groupBy('kategori')->map->count()->toArray();

        return view('eda', compact(
            'dataset',
            'upperBound',
            'outliers',
            'topOutliers',
            'r',
            'avgScore',
            'avgAttendance',
            'performanceSegments',
            'categoryCounts'
        ));
    }

    public function analysis(Request $request)
    {
        $categories = PerformaMahasiswa::distinct()->pluck('kategori')->sort()->values()->toArray();
        $selectedCategory = $request->query('kategori', 'All');

        $dataset = PerformaMahasiswa::when($selectedCategory !== 'All', function ($query) use ($selectedCategory) {
            return $query->where('kategori', $selectedCategory);
        })->get();

        if ($dataset->isEmpty()) {
            return back()->with('error', 'Tidak ada data untuk kategori terpilih.');
        }

        $performanceSegments = [
            'High Performer' => $dataset->where('skor_ujian', '>=', 85)->count(),
            'Average' => $dataset->whereBetween('skor_ujian', [70, 84])->count(),
            'At Risk' => $dataset->where('skor_ujian', '<', 70)->count(),
        ];

        $categoryCounts = $dataset->groupBy('kategori')->map->count()->toArray();
        $avgScore = round($dataset->avg('skor_ujian'), 1);
        $avgAttendance = round($dataset->avg('kehadiran_persen'), 1);
        $avgTaskScore = round($dataset->avg('nilai_tugas'), 1);

        return view('analysis', compact(
            'dataset',
            'categories',
            'selectedCategory',
            'performanceSegments',
            'categoryCounts',
            'avgScore',
            'avgAttendance',
            'avgTaskScore'
        ));
    }

    public function downloadReport(Request $request)
    {
        $selectedCategory = $request->query('kategori', 'All');
        $dataset = PerformaMahasiswa::when($selectedCategory !== 'All', function ($query) use ($selectedCategory) {
            return $query->where('kategori', $selectedCategory);
        })->get();

        $filename = 'laporan_performa_mahasiswa';
        if ($selectedCategory !== 'All') {
            $filename .= '_' . str_replace(' ', '_', strtolower($selectedCategory));
        }
        $filename .= '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($dataset) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID Mahasiswa', 'Jam Belajar', 'Skor Ujian', 'Kehadiran %', 'Nilai Tugas', 'Kategori']);

            foreach ($dataset as $item) {
                fputcsv($file, [
                    $item->id_mahasiswa,
                    $item->jam_belajar_per_minggu,
                    $item->skor_ujian,
                    $item->kehadiran_persen,
                    $item->nilai_tugas,
                    $item->kategori,
                ]);
            }

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    private function calculateCorrelation($collection)
    {
        $n = $collection->count();
        if ($n === 0) {
            return 0;
        }

        $sumX = $collection->sum('jam_belajar_per_minggu');
        $sumY = $collection->sum('skor_ujian');

        $sumXY = $collection->reduce(function ($carry, $item) {
            return $carry + ($item->jam_belajar_per_minggu * $item->skor_ujian);
        }, 0);

        $sumX2 = $collection->reduce(function ($carry, $item) {
            return $carry + pow($item->jam_belajar_per_minggu, 2);
        }, 0);

        $sumY2 = $collection->reduce(function ($carry, $item) {
            return $carry + pow($item->skor_ujian, 2);
        }, 0);

        $numerator = ($n * $sumXY) - ($sumX * $sumY);
        $denominator = sqrt((($n * $sumX2) - pow($sumX, 2)) * (($n * $sumY2) - pow($sumY, 2)));

        return $denominator == 0 ? 0 : round($numerator / $denominator, 4);
    }
}