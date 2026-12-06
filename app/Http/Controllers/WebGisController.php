<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WebGisController extends Controller
{
    /**
     * Tampilkan halaman utama WebGIS Pemetaan Lokasi UMKM.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();

        // Ambil daftar filter unik
        $kecamatanList = DB::table('umkm')
            ->whereNotNull('kecamatan_usaha')
            ->where('kecamatan_usaha', '!=', '')
            ->distinct()
            ->orderBy('kecamatan_usaha')
            ->pluck('kecamatan_usaha');

        $kategoriList = DB::table('umkm')
            ->whereNotNull('kategori')
            ->where('kategori', '!=', '')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        $tahunList = DB::table('umkm')
            ->select('tahun_data')
            ->distinct()
            ->orderBy('tahun_data', 'desc')
            ->pluck('tahun_data');

        // Ringkasan statistik (fokus ke tahun survei aktif: 2026)
        $tahunAktif = 2026;
        $stats = [
            'total_umkm' => DB::table('umkm')->where('tahun_data', $tahunAktif)->count(),
            'total_terpetakan' => DB::table('umkm')->where('tahun_data', $tahunAktif)->whereNotNull('latitude')->where('latitude', '!=', 0)->count(),
            'total_kecamatan' => $kecamatanList->count(),
            'sudah_survey' => DB::table('umkm')->where('tahun_data', $tahunAktif)->where('status_survey', 'sudah_survey')->count(),
        ];

        $totalTitik = $stats['total_terpetakan'];
        $totalKecamatan = $stats['total_kecamatan'];
        $totalKelurahan = DB::table('umkm')->whereNotNull('kelurahan_usaha')->where('kelurahan_usaha', '!=', '')->distinct()->count();

        $kelurahanList = DB::table('umkm')
            ->whereNotNull('kelurahan_usaha')
            ->where('kelurahan_usaha', '!=', '')
            ->distinct()
            ->orderBy('kelurahan_usaha')
            ->pluck('kelurahan_usaha');

        return view('admin.peta', compact('user', 'kecamatanList', 'kelurahanList', 'kategoriList', 'tahunList', 'stats', 'totalTitik', 'totalKecamatan', 'totalKelurahan'));
    }

    /**
     * Alias method untuk endpoint data titik
     */
    public function data(Request $request): JsonResponse
    {
        return $this->apiPoints($request);
    }

    /**
     * Endpoint API JSON untuk mengambil titik-titik koordinat UMKM secara dinamis.
     */
    public function apiPoints(Request $request): JsonResponse
    {
        $kecamatan = trim((string) $request->query('kecamatan', ''));
        $kelurahan = trim((string) $request->query('kelurahan', ''));
        $kategori = trim((string) $request->query('kategori', ''));
        $tahun = trim((string) ($request->query('tahun') ?: $request->query('tahun_data', '')));
        $statusSurvey = trim((string) $request->query('status_survey', ''));
        $search = trim((string) $request->query('search', ''));

        $query = DB::table('umkm')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->where('latitude', '!=', 0)
            ->where('longitude', '!=', 0);

        if ($kecamatan !== '') {
            $query->where('kecamatan_usaha', $kecamatan);
        }

        if ($kelurahan !== '') {
            $query->where('kelurahan_usaha', $kelurahan);
        }

        if ($kategori !== '') {
            $query->where('kategori', $kategori);
        }

        if ($tahun !== '') {
            $query->where('tahun_data', (int) $tahun);
        }

        if ($statusSurvey !== '') {
            if ($statusSurvey === 'belum_survey') {
                $query->where(function ($q) {
                    $q->where('status_survey', 'belum_survey')
                        ->orWhere('status_survey', '!=', 'sudah_survey')
                        ->orWhereNull('status_survey');
                });
            } else {
                $query->where('status_survey', $statusSurvey);
            }
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_usaha', 'like', "%{$search}%")
                    ->orWhere('nama_pemilik', 'like', "%{$search}%")
                    ->orWhere('alamat_usaha', 'like', "%{$search}%");
            });
        }

        $limit = $request->has('limit') ? (int) $request->query('limit') : null;
        if ($limit !== null && $limit > 0) {
            $query->limit($limit);
        }

        // Ambil field esensial saja agar respon JSON ringan dan cepat
        $points = $query->select(
            'id',
            'nama_usaha',
            'nama_pemilik',
            'kategori',
            'jenis_produk',
            'alamat_usaha',
            'kelurahan_usaha',
            'kecamatan_usaha',
            'omset_bulanan',
            'status_survey',
            'tahun_data',
            'latitude',
            'longitude',
            'sumber_koordinat'
        )->get();

        $formatted = $points->map(function ($item) {
            $omsetBulan = (float) preg_replace('/[^0-9]/', '', (string) ($item->omset_bulanan ?? 0));
            $omsetTahun = $omsetBulan * 12;

            return [
                'id' => $item->id,
                'nama' => $item->nama_usaha,
                'pemilik' => $item->nama_pemilik,
                'name' => $item->nama_usaha,
                'owner' => $item->nama_pemilik,
                'kategori' => $item->kategori ?: 'Lainnya',
                'category' => $item->kategori ?: 'Lainnya',
                'product' => $item->jenis_produk ?: '-',
                'alamat' => $item->alamat_usaha,
                'address' => $item->alamat_usaha,
                'kelurahan' => $item->kelurahan_usaha,
                'village' => $item->kelurahan_usaha,
                'kecamatan' => $item->kecamatan_usaha,
                'subdistrict' => $item->kecamatan_usaha,
                'omset' => $omsetBulan,
                'omset_fmt' => 'Rp ' . number_format($omsetBulan, 0, ',', '.'),
                'monthly_revenue' => $omsetBulan,
                'annual_revenue' => $omsetTahun,
                'status' => $item->status_survey ?: 'belum_survey',
                'status_survey' => $item->status_survey ?: 'belum_survey',
                'tahun' => (int) $item->tahun_data,
                'year' => (int) $item->tahun_data,
                'lat' => (float) $item->latitude,
                'lng' => (float) $item->longitude,
                'sumber_koordinat' => $item->sumber_koordinat,
            ];
        });

        return response()->json([
            'status' => 'success',
            'total' => $formatted->count(),
            'data' => $formatted,
        ]);
    }

    /**
     * Dapatkan daftar kelurahan berdasarkan kecamatan untuk dropdown dinamis.
     */
    public function getKelurahanByKecamatan(Request $request): JsonResponse
    {
        $kecamatan = trim((string) $request->query('kecamatan', ''));

        $query = DB::table('umkm')
            ->whereNotNull('kelurahan_usaha')
            ->where('kelurahan_usaha', '!=', '');

        if ($kecamatan !== '') {
            $query->where('kecamatan_usaha', $kecamatan);
        }

        $kelurahan = $query->distinct()->orderBy('kelurahan_usaha')->pluck('kelurahan_usaha');

        return response()->json($kelurahan);
    }
}
