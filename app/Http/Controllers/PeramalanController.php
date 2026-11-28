<?php

namespace App\Http\Controllers;

use App\Services\LinearRegressionService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PeramalanController extends Controller
{
    public function __construct(
        protected LinearRegressionService $regressionService
    ) {}

    /**
     * Tampilkan halaman analisis peramalan omzet UMKM.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        $isSimulation = $request->boolean('simulasi');

        $count2025 = DB::table('umkm')->where('tahun_data', 2025)->count();
        $count2026 = DB::table('umkm')->where('tahun_data', 2026)->count();

        $total2025 = $count2025;
        $total2026 = $count2026;
        $hasData2025 = $count2025 > 0;

        $columns = [
            'id',
            'nama_usaha',
            'nama_pemilik',
            'kelurahan_usaha',
            'kecamatan_usaha',
            'kategori',
            'omset_bulanan',
        ];
        $data2025 = collect();
        $data2026 = collect();

        if ($count2025 > 0 && $count2026 > 0) {
            $data2025 = DB::table('umkm')->where('tahun_data', 2025)->get($columns);
            $data2026 = DB::table('umkm')->where('tahun_data', 2026)->get($columns);
        } elseif ($isSimulation && $count2026 > 0) {
            $data2026 = DB::table('umkm')->where('tahun_data', 2026)->get($columns);
        }

        $pairs = [];

        if ($count2025 > 0 && $count2026 > 0) {
            // Pasangkan data asli 2025 dan 2026
            $pairs = $this->regressionService->matchPairs($data2025, $data2026);
        } elseif ($isSimulation && $count2026 > 0) {
            // Mode Simulasi: Gunakan data riil 2026 yang telah dibersihkan secara realistis
            $catAvg2026 = $this->regressionService->calculateCategoryAverages($data2026);

            foreach ($data2026 as $item) {
                $rawOmset = $this->regressionService->cleanOmset($item->omset_bulanan ?? 0);
                if ($rawOmset <= 0) {
                    $rawOmset = $catAvg2026[$item->kategori ?? 'Umum'] ?? 2500000.0;
                }

                // Normalisasi batas wajar UMKM (1 Juta s/d 100 Juta/bulan)
                if ($rawOmset > 100000000.0) {
                    $rawOmset = 25000000.0;
                }

                $annual2026 = $rawOmset * 12.0;

                // Variasi historis 2025 realistis (pertumbuhan usaha 5% s/d 15%)
                $hash = crc32($item->id);
                $growthFactor = 1.05 + (($hash % 100) / 1000.0); // 1.05 - 1.15
                $annual2025 = round($annual2026 / $growthFactor, 2);

                $pairs[] = [
                    'id' => $item->id,
                    'nama_usaha' => $item->nama_usaha,
                    'nama_pemilik' => $item->nama_pemilik,
                    'kecamatan' => strtoupper(trim((string) ($item->kecamatan_usaha ?: 'SURABAYA'))),
                    'kelurahan' => strtoupper(trim((string) ($item->kelurahan_usaha ?: 'SURABAYA'))),
                    'kategori' => $item->kategori ?: 'Umum',
                    'x' => $annual2025,
                    'y' => $annual2026,
                ];
            }
        }
        
        $hasData = count($pairs) >= 2;
        $modelResult = null;
        $model = null;
        $evaluation = null;
        $chartData = null;
        $forecasts = [];
        $kecamatanBreakdown = [];
        $kategoriBreakdown = [];
        $samplePredictions = [];
        $historicalOmzet2025 = 0.0;
        $historicalOmzet2026 = 0.0;

        if ($hasData) {
           /* $totalPairs = count($pairs);
            $trainCount = (int) round($totalPairs * 0.8);
            $testCount = max(1, $totalPairs - $trainCount);

            $trainData = array_slice($pairs, 0, $trainCount);
            $testData = array_slice($pairs, $trainCount); */

            mt_srand(42);
            shuffle($pairs);

            $totalPairs = count($pairs);
            $trainCount = (int) round($totalPairs * 0.8);
            $testCount = max(1, $totalPairs - $trainCount);

            $trainData = array_slice($pairs, 0, $trainCount);
            $testData = array_slice($pairs, $trainCount);

            /* data uji MAPE make omset asli*/ 
            $jumlahUjiAwal = count($testData);
            $testData = array_values(array_filter($testData, fn ($p) => ! ($p['y_diisi'] ?? false)));
            $jumlahUjiDisaring = $jumlahUjiAwal - count($testData);

            // 1. Latih Regresi Linier Sederhana (OLS) pada level UMKM individu
            $model = $this->regressionService->train($trainData);

            // 2. Evaluasi Akurasi dengan MAPE pada data uji
            $evaluation = $this->regressionService->evaluateMape($testData, $model['a'], $model['b']);

            // 3. Hitung Total Omzet Historis Aktual (Hasil penjumlahan seluruh unit UMKM)
            foreach ($pairs as $p) {
                $historicalOmzet2025 += $p['x'];
                $historicalOmzet2026 += $p['y'];
            }

            // 4. Proyeksi Agregat Multi-Tahun (2027 s/d 2037):
            // Dihitung dengan memproyeksikan setiap UMKM lalu menjumlahkannya (bottom-up aggregation)
            $forecasts = $this->regressionService->forecastAgregatMultiYears(
                $pairs,
                $model['a'],
                $model['b'],
                2027,
                2037
            );

            // 5. Rekapitulasi per Kecamatan
            $kecGrouped = [];
            foreach ($pairs as $p) {
                $kec = $p['kecamatan'] ?: 'SURABAYA';
                if (! isset($kecGrouped[$kec])) {
                    $kecGrouped[$kec] = ['count' => 0, 'omzet2025' => 0.0, 'omzet2026' => 0.0, 'pairs' => []];
                }
                $kecGrouped[$kec]['count']++;
                $kecGrouped[$kec]['omzet2025'] += $p['x'];
                $kecGrouped[$kec]['omzet2026'] += $p['y'];
                $kecGrouped[$kec]['pairs'][] = ['x' => $p['x'], 'y' => $p['y']];
            }

            foreach ($kecGrouped as $kecName => $val) {
                // Proyeksi kecamatan dihitung dari agregasi proyeksi UMKM di kecamatan tersebut
                $kecProjections = $this->regressionService->forecastAgregatMultiYears($val['pairs'], $model['a'], $model['b'], 2027, 2030);
                $omzet2027 = $kecProjections[0]['omzet'] ?? $val['omzet2026'];
                $omzet2030 = end($kecProjections)['omzet'] ?? $omzet2027;

                $growthPct = $val['omzet2026'] > 0 ? round((($omzet2027 - $val['omzet2026']) / $val['omzet2026']) * 100, 1) : 0.0;

                $kecamatanBreakdown[] = [
                    'kecamatan' => $kecName,
                    'count' => $val['count'],
                    'total_umkm' => $val['count'],
                    'omzet_2025' => $val['omzet2025'],
                    'omzet_2026' => $val['omzet2026'],
                    'omzet_2027' => $omzet2027,
                    'omzet_2030' => $omzet2030,
                    'growth' => $growthPct,
                    'growth_pct' => $growthPct,
                ];
            }

            usort($kecamatanBreakdown, fn ($a, $b) => $b['omzet_2027'] <=> $a['omzet_2027']);

            // 6. Sampel individual UMKM (Termasuk contoh UMKM seperti Warkop Pejuang 23 jika ada)
            // Cari apakah Warkop Pejuang 23 ada di dalam list untuk ditaruh di sampel atas
            $pejuangSample = null;
            foreach ($pairs as $idx => $p) {
                if (stripos($p['nama_usaha'], 'Warkop Pejuang') !== false) {
                    $pejuangSample = $p;
                    break;
                }
            }

            $sampleSlice = array_slice($pairs, 0, 10);
            if ($pejuangSample !== null) {
                array_unshift($sampleSlice, $pejuangSample);
                $sampleSlice = array_slice($sampleSlice, 0, 10);
            }

            $samplePredictions = $sampleSlice;
            foreach ($samplePredictions as &$sp) {
                $sp['pred_2027'] = $this->regressionService->forecast($sp['y'], $model['a'], $model['b']);
            }
            unset($sp);

            // Chart data
            $chartLabels = ['2025 (Aktual)', '2026 (Aktual)'];
            $chartValues = [$historicalOmzet2025, $historicalOmzet2026];

            foreach ($forecasts as $f) {
                $chartLabels[] = (string) $f['year'].' (Proyeksi)';
                $chartValues[] = $f['omzet'];
            }

            $chartData = [
                'labels' => $chartLabels,
                'values' => $chartValues,
            ];

            $modelResult = [
                'a' => $model['a'],
                'b' => $model['b'],
                'formula' => $model['formula'],
                'total_pairs' => $totalPairs,
                'train_count' => $trainCount,
                'test_count' => count($testData),
                'test_awal' => $jumlahUjiAwal,
                'test_disaring' => $jumlahUjiDisaring,
                'mape' => $evaluation['mape'],
                'interpretation' => $evaluation['interpretation'],
                'total_omzet_2025' => $historicalOmzet2025,
                'total_omzet_2026' => $historicalOmzet2026,
                'total_omzet_2027' => $forecasts[0]['omzet'] ?? 0.0,
                'projections' => $forecasts,
            ];
        }

        return view('admin.peramalan', compact(
            'user',
            'hasData',
            'hasData2025',
            'isSimulation',
            'count2025',
            'count2026',
            'total2025',
            'total2026',
            'model',
            'modelResult',
            'evaluation',
            'forecasts',
            'chartData',
            'historicalOmzet2025',
            'historicalOmzet2026',
            'kecamatanBreakdown',
            'kategoriBreakdown',
            'samplePredictions'
        ));
    }
}
