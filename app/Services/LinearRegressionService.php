<?php

namespace App\Services;

use Illuminate\Support\Collection;

class LinearRegressionService
{
    /**
     * Parse raw omset string or number to clean float.
     * Mampu menangani:
     * - Angka murni: 1000000, "1000000"
     * - Titik/koma ribuan: "1.000.000", "2.500.000"
     * - Notasi jutaan singkat: "1,5" (= 1,5 juta = 1.500.000), "2.5"
     * - Rentang omzet: "1.000.000 - 2.000.000" (= rata-rata 1.500.000), "500.000-1000.000"
     * - Omzet harian: "100.000-300.000/hari" (= rata-rata 200.000 x 30 = 6.000.000/bulan)
     * - Nomor telepon / data invalid: "0857-4879-8959" -> 0
     * - Filter batas wajar UMKM: batas maksimal 250 juta/bulan
     */
    public function cleanOmset(mixed $value): float
    {
        if ($value === null) {
            return 0.0;
        }

        $str = trim((string) $value);
        if ($str === '' || $str === '-' || strtolower($str) === 'null' || strtolower($str) === 'tergantung pesanan') {
            return 0.0;
        }

        // 0. Deteksi angka negatif (misal: "-100", "-50000")
        if (preg_match('/^-\s*[0-9]/', $str)) {
            return 0.0;
        }

        // 1. Deteksi nomor HP / NIK yang salah masuk ke kolom omzet (misal: "0857-4879-8959", "+62...")
        if (preg_match('/^(\+62|08)[0-9\s\-]{7,}$/', $str)) {
            return 0.0;
        }

        // 2. Deteksi apakah omzet dicatat per hari (mengandung kata 'hari')
        $isDaily = (bool) preg_match('/hari/i', $str);

        // Bersihkan label teks seperti "per hari", "/hari", "Rp", "IDR", "per bulan"
        $cleaned = preg_replace('/(per\s*hari|\/hari|hari|per\s*bulan|\/bulan|bulan|rp\.?|idr)/i', '', $str);
        $cleaned = trim($cleaned);

        // 3. Deteksi rentang angka (misal "1.000.000 - 2.000.000", "5000000-6000000", "15000000?Rp17500000")
        $rangeParts = preg_split('/(\s*[-–—?]\s*|\s+(?:s\/?d|sampai|hingga)\s+)/i', $cleaned);

        if (count($rangeParts) >= 2) {
            $num1 = $this->parseSingleNumber($rangeParts[0]);
            $num2 = $this->parseSingleNumber($rangeParts[1]);

            if ($num1 > 0 && $num2 > 0) {
                $val = ($num1 + $num2) / 2.0;
            } else {
                $val = max($num1, $num2);
            }
        } else {
            $val = $this->parseSingleNumber($cleaned);
        }

        // Jika harian, kalikan 30 hari untuk mendapatkan omzet bulanan
        if ($isDaily && $val > 0) {
            $val *= 30.0;
        }

        // 4. Batas wajar skala UMKM (PP No. 7 Tahun 2021)
        // Usaha Mikro & Kecil memiliki batas omzet maksimal Rp 15 Miliar/tahun (~1,25 Miliar/bulan).
        // Nilai di atas 250 Juta/bulan untuk pendataan lapangan UMKM umumnya salah ketik nol berlebih atau outlier ekstrim.
        if ($val > 250000000.0) {
            $val = 25000000.0; // fallback ke batas wajar usaha mikro/kecil (25 juta/bulan)
        }

        return max(0.0, $val);
    }

    /**
     * Parse nilai angka tunggal dengan dukungan desimal ribuan dan notasi koma.
     */
    protected function parseSingleNumber(string $str): float
    {
        $str = trim($str);
        if ($str === '') {
            return 0.0;
        }

        // Kasus notasi jutaan singkat, misal "1,5" atau "2.5" atau "3,5" (di bawah 50)
        // Petugas survei di Indonesia sering menulis "1,5" untuk menyatakan 1,5 juta
        if (preg_match('/^([0-9]{1,2})[,.]([0-9]{1,2})$/', $str, $matches)) {
            $dec = (float) ($matches[1] . '.' . $matches[2]);

            return $dec * 1000000.0;
        }

        // Kasus teks eksplisit jutaan (misal: "2.5 Jt", "24 jt", "6juta", "2jt", "1.5juta")
        if (preg_match('/^([0-9]+([.,][0-9]+)?)\s*(jt|juta)$/i', $str, $matches)) {
            $dec = (float) str_replace(',', '.', $matches[1]);

            return $dec * 1000000.0;
        }

        // Kasus teks eksplisit ribuan (misal: "50 rb", "50rb", "100ribu", "20k")
        if (preg_match('/^([0-9]+([.,][0-9]+)?)\s*(rb|ribu|k)$/i', $str, $matches)) {
            $dec = (float) str_replace(',', '.', $matches[1]);

            return $dec * 1000.0;
        }

        // Kasus angka tunggal 1 digit (1 s/d 9) tanpa satuan (surveyor menulis dalam satuan juta)
        // Misal: "1" = 1 juta, "2" = 2 juta, "5" = 5 juta
        if (preg_match('/^[1-9]$/', $str)) {
            return (float) ((int) $str * 1000000);
        }

        // Kasus notasi ribuan tanpa titik (surveyor menulis dalam satuan ribuan rupiah)
        // Misal: "500" = 500 ribu (500.000), "300" = 300 ribu, "100" = 100 ribu
        if (preg_match('/^[0-9]{2,3}$/', $str)) {
            return (float) ((int) $str * 1000);
        }

        // Kasus angka bulat 4 digit (1000 s/d 9999) tanpa titik
        // Misal: "1000" = 1 juta (1.000.000), "2000" = 2 juta
        if (preg_match('/^[1-9][0-9]{3}$/', $str)) {
            return (float) ((int) $str * 1000);
        }

        // Hapus titik ribuan dan spasi
        $digitsOnly = preg_replace('/[^0-9]/', '', $str);
        if ($digitsOnly === '') {
            return 0.0;
        }

        return (float) $digitsOnly;
    }

    /**
     * Hitung rata-rata omzet per kategori usaha (O_bar_k) untuk menggantikan nilai kosong/nol.
     * Rumus: \bar{O}_k = \frac{\sum_{i=1}^{n_k} O_i}{n_k}
     *
     * @param  Collection<int, object>  $items
     * @return array<string, float>
     */
    public function calculateCategoryAverages(Collection $items, string $omsetField = 'omset_bulanan'): array
    {
        $categoryTotals = [];
        $categoryCounts = [];

        foreach ($items as $item) {
            $cat = trim((string) ($item->kategori ?? 'Umum'));
            if ($cat === '') {
                $cat = 'Umum';
            }

            $omset = $this->cleanOmset($item->{$omsetField} ?? 0);
            if ($omset > 0) {
                $categoryTotals[$cat] = ($categoryTotals[$cat] ?? 0.0) + $omset;
                $categoryCounts[$cat] = ($categoryCounts[$cat] ?? 0) + 1;
            }
        }

        $averages = [];
        $overallTotal = array_sum($categoryTotals);
        $overallCount = array_sum($categoryCounts);
        $globalAverage = $overallCount > 0 ? ($overallTotal / $overallCount) : 2500000.0;

        foreach ($categoryTotals as $cat => $total) {
            $count = $categoryCounts[$cat];
            $averages[$cat] = $count > 0 ? ($total / $count) : $globalAverage;
        }

        $averages['__GLOBAL__'] = $globalAverage;

        return $averages;
    }

    /**
     * Memasangkan data UMKM 2025 (X) dan 2026 (Y) berdasarkan pencocokan nama usaha & pemilik.
     * Mengalikan omset bulanan dengan 12 untuk memperoleh omset tahunan.
     *
     * @param  Collection<int, object>  $data2025
     * @param  Collection<int, object>  $data2026
     * @return array<int, array{id: string, nama_usaha: string, kecamatan: string, kategori: string, x: float, y: float}>
     */
    public function matchPairs(Collection $data2025, Collection $data2026): array
    {
        $catAverages2025 = $this->calculateCategoryAverages($data2025);
        $catAverages2026 = $this->calculateCategoryAverages($data2026);

        // Index data 2026 by normalized key
        $indexed2026 = [];
        foreach ($data2026 as $item2026) {
            $key = $this->makeMatchKey($item2026);
            if (! isset($indexed2026[$key])) {
                $indexed2026[$key] = $item2026;
            }
        }

        $pairs = [];
        foreach ($data2025 as $item2025) {
            $key = $this->makeMatchKey($item2025);
            if (! isset($indexed2026[$key])) {
                continue;
            }

            $item2026 = $indexed2026[$key];
            $cat = trim((string) ($item2025->kategori ?? 'Umum'));

            // Get monthly omzet and convert to annual (x 12)
            $rawX = $this->cleanOmset($item2025->omset_bulanan ?? 0);
            if ($rawX <= 0) {
                $rawX = $catAverages2025[$cat] ?? ($catAverages2025['__GLOBAL__'] ?? 2000000.0);
            }

            /* omset diisi rata2 omset kategori yang sama. 
           habis diisi, sistem ga lg tau mana omset asli dan mana hasil isian

           $rawY = $this->cleanOmset($item2026->omset_bulanan ?? 0);
            if ($rawY <= 0) {
                $rawY = $catAverages2026[$cat] ?? ($catAverages2026['__GLOBAL__'] ?? 2300000.0);
            } */


            /*  true/false untuk setiap UMKM: false = omzet 2026 asli, 
             true = hasil isian rata-rata */

            $rawY = $this->cleanOmset($item2026->omset_bulanan ?? 0);
            $yDiisi = false;
            if ($rawY <= 0) {
                $rawY = $catAverages2026[$cat] ?? ($catAverages2026['__GLOBAL__'] ?? 2300000.0);
                $yDiisi = true;
            }

            $annualX = $rawX * 12.0;
            $annualY = $rawY * 12.0;

            $pairs[] = [
                'id' => (string) ($item2026->id ?? $item2025->id ?? ''),
                'nama_usaha' => (string) ($item2026->nama_usaha ?? $item2025->nama_usaha ?? ''),
                'kecamatan' => strtoupper(trim((string) ($item2026->kecamatan_usaha ?? $item2025->kecamatan_usaha ?? 'SURABAYA'))),
                'kategori' => $cat,
                'x' => $annualX,
                'y' => $annualY,
                'y_diisi' => $yDiisi,
            ];
        }
        return $pairs;
    }

    /**
     * Melatih model Regresi Linier Sederhana dengan metode Ordinary Least Squares (OLS).
     * b = \frac{n \sum XY - (\sum X)(\sum Y)}{n \sum X^2 - (\sum X)^2}
     * a = \frac{\sum Y - b \sum X}{n}
     *
     * @param  array<int, array{x: float, y: float}>  $trainData
     * @return array{a: float, b: float, n: int, sum_x: float, sum_y: float, sum_xy: float, sum_x2: float, formula: string}
     */
    public function train(array $trainData): array
    {
        $n = count($trainData);
        if ($n < 2) {
            return [
                'a' => 0.0,
                'b' => 1.0,
                'n' => $n,
                'sum_x' => 0.0,
                'sum_y' => 0.0,
                'sum_xy' => 0.0,
                'sum_x2' => 0.0,
                'formula' => 'Y = 0.00 + 1.0000 * X',
            ];
        }

        $sumX = 0.0;
        $sumY = 0.0;
        $sumXY = 0.0;
        $sumX2 = 0.0;

        foreach ($trainData as $pair) {
            $x = (float) $pair['x'];
            $y = (float) $pair['y'];

            $sumX += $x;
            $sumY += $y;
            $sumXY += ($x * $y);
            $sumX2 += ($x * $x);
        }

        $denominator = ($n * $sumX2) - ($sumX * $sumX);

        if (abs($denominator) < 1e-9) {
            $b = 1.05; // default 5% pertumbuhan wajar
            $a = ($sumY - ($b * $sumX)) / $n;
        } else {
            $numerator = ($n * $sumXY) - ($sumX * $sumY);
            $b = $numerator / $denominator;
            $a = ($sumY - ($b * $sumX)) / $n;
        }

        $formattedA = number_format($a, 2, '.', ',');
        $sign = $b >= 0 ? '+' : '-';
        $formattedAbsB = number_format(abs($b), 4, '.', '');

        return [
            'a' => (float) $a,
            'b' => (float) $b,
            'n' => $n,
            'sum_x' => $sumX,
            'sum_y' => $sumY,
            'sum_xy' => $sumXY,
            'sum_x2' => $sumX2,
            'formula' => "Y = {$formattedA} {$sign} {$formattedAbsB} * X",
        ];
    }

    /**
     * Menghitung nilai MAPE (Mean Absolute Percentage Error) pada data uji.
     * Rumus: MAPE = \frac{100\%}{m} \sum_{i=1}^m \left| \frac{Y_i - \hat{Y}_i}{Y_i} \right|
     *
     * @param  array<int, array{x: float, y: float}>  $testData
     * @return array{mape: float, interpretation: string, m: int, total_error: float}
     */
    public function evaluateMape(array $testData, float $a, float $b): array
    {
        $m = count($testData);
        if ($m === 0) {
            return [
                'mape' => 0.0,
                'interpretation' => 'Belum Diuji',
                'm' => 0,
                'total_error' => 0.0,
            ];
        }

        $sumPercentageError = 0.0;
        $validPoints = 0;

        foreach ($testData as $item) {
            $actualY = (float) $item['y'];
            $x = (float) $item['x'];

            if ($actualY <= 0) {
                continue;
            }

            $predictedY = max(0.0, $a + ($b * $x));
            $absError = abs($actualY - $predictedY);
            $percentageError = ($absError / $actualY) * 100.0;

            $sumPercentageError += $percentageError;
            $validPoints++;
        }

        $mape = $validPoints > 0 ? ($sumPercentageError / $validPoints) : 0.0;

        // Interpretasi sesuai Tabel 3.4 proposal
        if ($mape < 10.0) {
            $interpretation = 'Sangat Akurat';
        } elseif ($mape <= 20.0) {
            $interpretation = 'Baik';
        } elseif ($mape <= 50.0) {
            $interpretation = 'Cukup';
        } else {
            $interpretation = 'Tidak Akurat';
        }

        return [
            'mape' => round($mape, 2),
            'interpretation' => $interpretation,
            'm' => $validPoints,
            'total_error' => $sumPercentageError,
        ];
    }

    /**
     * Memprediksi nilai omzet tahun berikutnya untuk satu unit UMKM.
     */
    public function forecast(float $x, float $a, float $b): float
    {
        return max(0.0, $a + ($b * $x));
    }

    /**
     * Menjalankan proyeksi multi-tahun agregat dengan menjumlahkan proyeksi per UMKM.
     * Untuk setiap UMKM i: \hat{Y}_{i, t+1} = a + b \cdot Y_{i, t}
     * Total omzet agregat = \sum \hat{Y}_{i, t+1}
     *
     * @param  array<int, array{x: float, y: float}>  $pairs
     * @return array<int, array{year: int, omzet: float}>
     */
    public function forecastAgregatMultiYears(array $pairs, float $a, float $b, int $startYear = 2027, int $endYear = 2037): array
    {
        $yearlyTotals = [];
        for ($yr = $startYear; $yr <= $endYear; $yr++) {
            $yearlyTotals[$yr] = 0.0;
        }

        foreach ($pairs as $p) {
            $currentVal = (float) $p['y'];
            for ($yr = $startYear; $yr <= $endYear; $yr++) {
                $nextVal = max(0.0, $a + ($b * $currentVal));
                $yearlyTotals[$yr] += $nextVal;
                $currentVal = $nextVal;
            }
        }

        $results = [];
        foreach ($yearlyTotals as $yr => $tot) {
            $results[] = [
                'year' => $yr,
                'omzet' => round($tot, 2),
            ];
        }

        return $results;
    }

    /**
     * Menjalankan proyeksi multi-tahun (misal 2027 s/d 2037) untuk satu unit nilai.
     *
     * @return array<int, array{year: int, omzet: float}>
     */
    public function forecastMultiYears(float $latestOmzet, float $a, float $b, int $startYear = 2027, int $endYear = 2037): array
    {
        $results = [];
        $currentX = $latestOmzet;

        for ($year = $startYear; $year <= $endYear; $year++) {
            $predictedY = $this->forecast($currentX, $a, $b);
            $results[] = [
                'year' => $year,
                'omzet' => round($predictedY, 2),
            ];
            $currentX = $predictedY;
        }

        return $results;
    }

    /**
     * Normalisasi string untuk pencocokan UMKM antar tahun.
     */
    private function makeMatchKey(object $item): string
    {
        $namaUsaha = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', (string) ($item->nama_usaha ?? '')));
        $namaPemilik = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', (string) ($item->nama_pemilik ?? '')));
        $kelurahan = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', (string) ($item->kelurahan_usaha ?? '')));

        if ($namaUsaha === '' && $namaPemilik === '') {
            return (string) ($item->id ?? uniqid());
        }

        return "{$namaUsaha}::{$namaPemilik}::{$kelurahan}";
    }
}
