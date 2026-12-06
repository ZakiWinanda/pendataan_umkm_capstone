<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateUmkmRequest;
use App\Services\GeocodingService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class AdminController extends Controller
{
    public function __construct(protected GeocodingService $geocodingService) {}

    public function dashboard(Request $request): View
    {
        $user = Auth::user();
        $tahun = (int) $request->query('tahun', 2026);

        $queryTotal = DB::table('umkm');
        $querySudah = DB::table('umkm')->where('status_survey', 'sudah_survey');
        $querySurveyor = DB::table('umkm')->whereNotNull('petugas_magang_id');

        if (Schema::hasColumn('umkm', 'tahun_data')) {
            $queryTotal->where('tahun_data', $tahun);
            $querySudah->where('tahun_data', $tahun);
            $querySurveyor->where('tahun_data', $tahun);
        }

        $stats = [
            'total_umkm' => $queryTotal->count(),
            'sudah_survey' => $querySudah->count(),
            'total_petugas' => DB::table('users')->where('role', 'magang')->count(),
        ];

        $surveyorProgress = $querySurveyor
            ->select('petugas_magang_name', DB::raw('COUNT(*) as total'), DB::raw('SUM(CASE WHEN status_survey = "sudah_survey" THEN 1 ELSE 0 END) as sudah'))
            ->groupBy('petugas_magang_id', 'petugas_magang_name')
            ->orderBy('petugas_magang_name')
            ->get();

        return view('admin.dashboard', compact('user', 'stats', 'surveyorProgress', 'tahun'));
    }

    public function cetakLaporanSurveyor(Request $request): View
    {
        $user = Auth::user();
        $tahun = (int) $request->query('tahun', 2026);

        $queryTotal = DB::table('umkm');
        $querySudah = DB::table('umkm')->where('status_survey', 'sudah_survey');
        $querySurveyor = DB::table('umkm')->whereNotNull('petugas_magang_id');

        if (Schema::hasColumn('umkm', 'tahun_data')) {
            $queryTotal->where('tahun_data', $tahun);
            $querySudah->where('tahun_data', $tahun);
            $querySurveyor->where('tahun_data', $tahun);
        }

        $totalUmkm = $queryTotal->count();
        $sudahSurvey = $querySudah->count();
        $belumSurvey = $totalUmkm - $sudahSurvey;
        $totalPetugas = DB::table('users')->where('role', 'magang')->count();
        $persentase = $totalUmkm > 0 ? round(($sudahSurvey / $totalUmkm) * 100, 1) : 0;

        $stats = [
            'total_umkm' => $totalUmkm,
            'sudah_survey' => $sudahSurvey,
            'belum_survey' => $belumSurvey,
            'total_petugas' => $totalPetugas,
            'persentase' => $persentase,
        ];

        $surveyorProgress = $querySurveyor
            ->select(
                'petugas_magang_name',
                DB::raw('COUNT(*) as total'),
                DB::raw("SUM(CASE WHEN status_survey = 'sudah_survey' THEN 1 ELSE 0 END) as sudah")
            )
            ->groupBy('petugas_magang_id', 'petugas_magang_name')
            ->orderBy('petugas_magang_name')
            ->get();

        $waktuCetak = now()->setTimezone('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y, H:i \W\I\B');
        $tanggalCetak = now()->setTimezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y');

        return view('admin.cetak_laporan_surveyor', compact('user', 'stats', 'surveyorProgress', 'waktuCetak', 'tanggalCetak', 'tahun'));
    }

    public function umkmList(Request $request): View
    {
        $user = Auth::user();
        $search = trim((string) $request->query('search', ''));
        $statusSurvey = trim((string) $request->query('status_survey', ''));
        $tahun = trim((string) $request->query('tahun', '2026'));

        $perPage = (int) $request->query('per_page', 10);
        if ($perPage < 10) {
            $perPage = 10;
        } elseif ($perPage > 100) {
            $perPage = 100;
        }

        $query = DB::table('umkm');

        if (Schema::hasColumn('umkm', 'tahun_data')) {
            if ($tahun !== '' && $tahun !== 'all') {
                $query->where('tahun_data', (int) $tahun);
            }
        }

        if ($statusSurvey === 'sudah_survey') {
            $query->where('status_survey', 'sudah_survey');
        } elseif ($statusSurvey === 'belum_survey') {
            $query->where(function ($q) {
                $q->where('status_survey', 'belum_survey')
                    ->orWhere('status_survey', '!=', 'sudah_survey')
                    ->orWhereNull('status_survey');
            });
        } elseif ($statusSurvey !== '') {
            $query->where('status_survey', $statusSurvey);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_usaha', 'like', "%{$search}%")
                    ->orWhere('nama_pemilik', 'like', "%{$search}%")
                    ->orWhere('petugas_magang_name', 'like', "%{$search}%");
            });
        }

        $umkmList = $query->orderBy('created_at', 'desc')->paginate($perPage)->withQueryString();

        return view('admin.umkm', compact('user', 'umkmList', 'search', 'perPage', 'statusSurvey', 'tahun'));
    }

    public function show(string $umkm): View
    {
        $user = Auth::user();

        $umkm = DB::table('umkm')
            ->where('id', $umkm)
            ->firstOrFail();

        $legalitas = DB::table('umkm_legalitas')->where('umkm_id', $umkm->id)->get();
        $surveyResult = DB::table('umkm_survey_results')->where('umkm_id', $umkm->id)->first();

        return view('admin.show', compact('user', 'umkm', 'legalitas', 'surveyResult'));
    }

    public function edit(string $umkm): View
    {
        $user = Auth::user();

        $umkm = DB::table('umkm')
            ->where('id', $umkm)
            ->firstOrFail();

        $legalitas = DB::table('umkm_legalitas')->where('umkm_id', $umkm->id)->get();
        $surveyResult = DB::table('umkm_survey_results')->where('umkm_id', $umkm->id)->first();
        $surveyors = DB::table('users')->whereIn('role', ['magang', 'surveyor', 'petugas'])->orderBy('fullname')->get();

        return view('admin.edit', compact('user', 'umkm', 'legalitas', 'surveyResult', 'surveyors'));
    }

    public function update(UpdateUmkmRequest $request, string $umkm): RedirectResponse
    {
        $data = $request->safe()->except(['action', 'legalitas', 'survey', 'petugas_magang_id']);
        $completingVerification = $request->input('action') === 'complete';

        if ($request->boolean('is_alamat_usaha_sama_ktp')) {
            foreach (['alamat', 'rt', 'rw', 'kelurahan', 'kecamatan', 'kota'] as $field) {
                $data[$field . '_usaha'] = $data[$field . '_ktp'] ?? null;
            }
        }

        if ($request->filled('petugas_magang_id')) {
            $petugas = DB::table('users')->where('id', $request->input('petugas_magang_id'))->first();
            if ($petugas) {
                $data['petugas_magang_id'] = $petugas->id;
                $data['petugas_magang_name'] = $petugas->fullname ?? $petugas->username;
                $data['petugas_magang_nim'] = $petugas->username;
            }
            $umkmSaatIni = DB::table('umkm')->where('id', $umkm)->first();

            if ($umkmSaatIni !== null) {
                $data = array_merge($data, $this->geocodingService->koordinatJikaAlamatBerubah($umkmSaatIni, $data) ?? []);
            }
        }

        try {
            DB::transaction(function () use ($request, $umkm, $data, $completingVerification): void {
                $query = DB::table('umkm')->where('id', $umkm);
                $currentUmkm = (clone $query)->lockForUpdate()->firstOrFail();

                if ($completingVerification || $data['status_survey'] === 'sudah_survey') {
                    $data['status_survey'] = 'sudah_survey';
                    if (! $currentUmkm->verified_at) {
                        $data['verified_at'] = now();
                        $data['verified_by_name'] = $request->user()->fullname ?? $request->user()->username;
                    }
                } elseif ($data['status_survey'] !== 'sudah_survey') {
                    $data['verified_at'] = null;
                    $data['verified_by_name'] = null;
                }

                $data['updated_at'] = now();
                $query->update($data);

                // === Simpan Legalitas ===
                $submittedIds = [];
                foreach ($request->input('legalitas', []) as $leg) {
                    if (! empty($leg['id'])) {
                        // Update existing
                        DB::table('umkm_legalitas')
                            ->where('id', $leg['id'])
                            ->where('umkm_id', $umkm)
                            ->update([
                                'jenis' => $leg['jenis'] ?? 'NIB',
                                'nomor' => $leg['nomor'] ?? '',
                                'tanggal_terbit' => $leg['tanggal_terbit'] ?: null,
                                'catatan' => $leg['catatan'] ?? null,
                            ]);
                        $submittedIds[] = $leg['id'];
                    } elseif (! empty($leg['nomor'])) {
                        // Insert new
                        $newId = 'LEG-' . uniqid();
                        DB::table('umkm_legalitas')->insert([
                            'id' => $newId,
                            'umkm_id' => $umkm,
                            'jenis' => $leg['jenis'] ?? 'NIB',
                            'nomor' => $leg['nomor'],
                            'tanggal_terbit' => $leg['tanggal_terbit'] ?: null,
                            'catatan' => $leg['catatan'] ?? null,
                            'created_at' => now(),
                        ]);
                        $submittedIds[] = $newId;
                    }
                }
                // Hapus legalitas yang dihapus di form
                DB::table('umkm_legalitas')
                    ->where('umkm_id', $umkm)
                    ->when(! empty($submittedIds), fn($q) => $q->whereNotIn('id', $submittedIds))
                    ->delete();

                // === Simpan Survey Kesiapan Digital ===
                $surveyInput = $request->input('survey', []);
                if (! empty($surveyInput)) {
                    $digitalFields = [
                        'digital_google_maps',
                        'digital_media_sosial',
                        'digital_marketplace',
                        'digital_qris',
                        'digital_pembukuan',
                        'digital_website',
                    ];
                    $skor = 0;
                    $surveyData = [
                        'umkm_id' => $umkm,
                        'surveyor_id' => $data['petugas_magang_id'] ?? $currentUmkm->petugas_magang_id ?? $request->user()->id,
                        'surveyor_name' => $data['petugas_magang_name'] ?? $currentUmkm->petugas_magang_name ?? ($request->user()->fullname ?? $request->user()->username),
                        'survey_date' => now()->toDateString(),
                        'sistem_pembukuan' => $surveyInput['sistem_pembukuan'] ?? 'Manual Buku',
                        'kebutuhan_pendampingan' => $surveyInput['kebutuhan_pendampingan'] ?? null,
                        'kendala_utama' => $surveyInput['kendala_utama'] ?? null,
                        'potensi_pengembangan' => $surveyInput['potensi_pengembangan'] ?? null,
                        'submitted_at' => now(),
                    ];
                    foreach ($digitalFields as $field) {
                        $val = isset($surveyInput[$field]) ? 1 : 0;
                        $surveyData[$field] = $val;
                        $skor += $val;
                    }
                    $surveyData['skor_kesiapan_digital'] = $skor;

                    $existing = DB::table('umkm_survey_results')->where('umkm_id', $umkm)->first();
                    if ($existing) {
                        DB::table('umkm_survey_results')->where('umkm_id', $umkm)->update($surveyData);
                    } else {
                        DB::table('umkm_survey_results')->insert(array_merge($surveyData, ['id' => 'SR-' . uniqid()]));
                    }
                }
            });
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('Gagal memperbarui data UMKM oleh Admin: ' . $e->getMessage(), [
                'umkm_id' => $umkm,
                'user_id' => $request->user()->id,
                'trace' => $e->getTraceAsString(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kendala sistem saat menyimpan data pemutakhiran. Isian formulir Anda tetap tersimpan, silakan periksa kembali dan coba simpan ulang.');
        }

        return redirect()->route('admin.umkm')->with('success', $completingVerification
            ? 'Data UMKM berhasil diperbarui dan verifikasi diselesaikan.'
            : 'Data UMKM berhasil diperbarui.');
    }
}
