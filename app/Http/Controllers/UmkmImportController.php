<?php

namespace App\Http\Controllers;

use App\Services\GeocodingService;
use App\Services\LinearRegressionService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class UmkmImportController extends Controller
{
    public function __construct(
        protected GeocodingService $geocodingService,
        protected LinearRegressionService $regressionService
    ) {}

    public function index(): View
    {
        return $this->create();
    }

    public function create(): View
    {
        $user = Auth::user();
        $total2025 = DB::table('umkm')->where('tahun_data', 2025)->count();
        $total2026 = DB::table('umkm')->where('tahun_data', 2026)->count();
        $count2025 = $total2025;
        $count2026 = $total2026;

        return view('admin.import', compact('user', 'total2025', 'total2026', 'count2025', 'count2026'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:30720', // Up to 30 MB CSV
            'tahun_data' => 'required|in:2025,2026',
        ], [
            'file.required' => 'Pilih file CSV data UMKM terlebih dahulu.',
            'file.mimes' => 'Format file harus berupa CSV (.csv atau .txt).',
            'tahun_data.required' => 'Pilih tahun data yang akan diimpor.',
        ]);

        $tahunData = (int) $request->input('tahun_data');
        $batchId = $tahunData === 2025 ? 'batch-2025-1' : 'batch-2026-1';
        $file = $request->file('file');

        $handle = fopen($file->getRealPath(), 'r');
        if (! $handle) {
            return back()->with('error', 'Gagal membaca file yang diunggah.');
        }

        // Read header
        $header = fgetcsv($handle, 4000, ',');
        if (! $header) {
            fclose($handle);

            return back()->with('error', 'File CSV kosong.');
        }

        // Normalize header names
        $headerMap = [];
        foreach ($header as $idx => $col) {
            $cleaned = strtolower(trim(str_replace([' ', '_', '-'], '', $col)));
            $headerMap[$cleaned] = $idx;
        }

        $inserted = 0;
        $batchRows = [];
        $now = now()->toDateTimeString();

        while (($row = fgetcsv($handle, 4000, ',')) !== false) {
            if (empty(array_filter($row))) {
                continue;
            }

            $namaUsaha = $this->getValueByKeys($row, $headerMap, ['namausaha', 'nama', 'usaha']);
            if (empty($namaUsaha)) {
                continue;
            }

            $namaPemilik = $this->getValueByKeys($row, $headerMap, ['namapemilik', 'pemilik', 'nama']);
            $kategori = $this->getValueByKeys($row, $headerMap, ['kategori', 'kategoriusaha', 'bidang']);
            $jenisProduk = $this->getValueByKeys($row, $headerMap, ['jenisproduk', 'produk']);
            $alamatUsaha = $this->getValueByKeys($row, $headerMap, ['alamatusaha', 'alamat']);
            $kelurahan = $this->getValueByKeys($row, $headerMap, ['kelurahanusaha', 'kelurahan', 'desa']);
            $kecamatan = $this->getValueByKeys($row, $headerMap, ['kecamatanusaha', 'kecamatan']);
            $omsetRaw = $this->getValueByKeys($row, $headerMap, ['omsetbulanan', 'omset', 'omzet', 'pendapatan']);

            $omsetClean = $this->regressionService->cleanOmset($omsetRaw);
            $id = 'umkm-' . $tahunData . '-' . uniqid();

            // Koordinat otomatis berdasarkan kelurahan/kecamatan
            $coords = $this->geocodingService->getCoordinates($kecamatan, $kelurahan, $id);
            $gpsStr = "{$coords['lat']}, {$coords['lng']}";

            $batchRows[] = [
                'id' => $id,
                'batch_id' => $batchId,
                'tahun_data' => $tahunData,
                'nama_usaha' => $namaUsaha,
                'jenis_produk' => $jenisProduk ?: 'Lainnya',
                'kategori' => $kategori ?: 'Umum',
                'status_usaha' => 'aktif',
                'nama_pemilik' => $namaPemilik ?: 'Pemilik UMKM',
                'nik_pemilik' => '-',
                'alamat_ktp' => $alamatUsaha ?: 'Kota Surabaya',
                'alamat_usaha' => $alamatUsaha ?: 'Kota Surabaya',
                'kelurahan_usaha' => $kelurahan ?: 'SURABAYA',
                'kecamatan_usaha' => $kecamatan ?: 'SURABAYA',
                'kota_usaha' => 'Kota Surabaya',
                'omset_bulanan' => (string) $omsetClean,
                'status_survey' => 'sudah_survey',
                'latitude' => $coords['lat'],
                'longitude' => $coords['lng'],
                'sumber_koordinat' => null,
                'lokasi_gps' => $gpsStr,
                'created_at' => $now,
                'updated_at' => $now,
            ];

            if (count($batchRows) >= 500) {
                DB::table('umkm')->insert($batchRows);
                $inserted += count($batchRows);
                $batchRows = [];
            }
        }

        if (! empty($batchRows)) {
            DB::table('umkm')->insert($batchRows);
            $inserted += count($batchRows);
        }

        fclose($handle);

        return redirect()->route('admin.umkm')
            ->with('success', "Berhasil mengimpor {$inserted} data UMKM untuk tahun {$tahunData}! Titik lokasi sementara memakai perkiraan kelurahan dan akan diperbarui dari alamat secara bertahap.");
    }

    public function downloadTemplate(): StreamedResponse
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="template_data_umkm.csv"',
        ];

        $columns = [
            'nama_usaha',
            'nama_pemilik',
            'kategori',
            'jenis_produk',
            'alamat_usaha',
            'kelurahan_usaha',
            'kecamatan_usaha',
            'omset_bulanan',
        ];

        $sampleRow = [
            'Warung Berkah Jaya',
            'Budi Santoso',
            'Makanan dan Minuman',
            'Aneka Masakan Jawa',
            'Jl. Medokan Ayu No. 15',
            'MEDOKAN AYU',
            'RUNGKUT',
            '5000000',
        ];

        return response()->stream(function () use ($columns, $sampleRow) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            fputcsv($file, $sampleRow);
            fclose($file);
        }, 200, $headers);
    }

    private function getValueByKeys(array $row, array $headerMap, array $possibleKeys): string
    {
        foreach ($possibleKeys as $key) {
            if (isset($headerMap[$key]) && isset($row[$headerMap[$key]])) {
                return trim((string) $row[$headerMap[$key]]);
            }
        }

        return '';
    }
}
