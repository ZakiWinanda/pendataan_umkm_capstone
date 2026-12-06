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
use Illuminate\Validation\ValidationException;

class SurveyorController extends Controller
{
    public function __construct(protected GeocodingService $geocodingService) {}

    public function show(Request $request, string $umkm): View
    {
        $umkm = DB::table('umkm')
            ->where('id', $umkm)
            ->where('petugas_magang_id', $request->user()->id)
            ->firstOrFail();

        $legalitas = DB::table('umkm_legalitas')->where('umkm_id', $umkm->id)->get();
        $surveyResult = DB::table('umkm_survey_results')->where('umkm_id', $umkm->id)->first();

        return view('surveyor.show', compact('umkm', 'legalitas', 'surveyResult'));
    }

    public function edit(Request $request, string $umkm): View
    {
        abort_unless($request->user()->isSurveyor(), 403);

        $umkm = DB::table('umkm')
            ->where('id', $umkm)
            ->where('petugas_magang_id', $request->user()->id)
            ->firstOrFail();

        $legalitas = DB::table('umkm_legalitas')->where('umkm_id', $umkm->id)->get();
        $surveyResult = DB::table('umkm_survey_results')->where('umkm_id', $umkm->id)->first();

        return view('surveyor.edit', compact('umkm', 'legalitas', 'surveyResult'));
    }

    public function update(UpdateUmkmRequest $request, string $umkm): RedirectResponse
    {
        $data = $request->safe()->except(['action', 'legalitas', 'survey']);
        $completingVerification = $request->input('action') === 'complete';

        if ($request->boolean('is_alamat_usaha_sama_ktp')) {
            foreach (['alamat', 'rt', 'rw', 'kelurahan', 'kecamatan', 'kota'] as $field) {
                $data[$field . '_usaha'] = $data[$field . '_ktp'] ?? null;
            }
        }

        $umkmSaatIni = DB::table('umkm')
            ->where('id', $umkm)
            ->where('petugas_magang_id', $request->user()->id)
            ->first();

        if ($umkmSaatIni !== null) {
            $data = array_merge($data, $this->geocodingService->koordinatJikaAlamatBerubah($umkmSaatIni, $data) ?? []);
        }

        try {
            DB::transaction(function () use ($request, $umkm, $data, $completingVerification): void {
                $query = DB::table('umkm')
                    ->where('id', $umkm)
                    ->where('petugas_magang_id', $request->user()->id);
                $currentUmkm = (clone $query)->lockForUpdate()->firstOrFail();

                if ($completingVerification) {
                    $data['status_survey'] = 'sudah_survey';
                    $data['verified_at'] = now();
                    $data['verified_by_name'] = $request->user()->fullname ?? $request->user()->username;
                } elseif ($data['status_survey'] === 'sudah_survey' && $currentUmkm->status_survey !== 'sudah_survey') {
                    throw ValidationException::withMessages([
                        'status_survey' => 'Gunakan tombol Selesaikan Verifikasi untuk menandai survei selesai.',
                    ]);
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
                    ->whereNotIn('id', $submittedIds)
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
                        'surveyor_id' => $request->user()->id,
                        'surveyor_name' => $request->user()->fullname ?? $request->user()->username,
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

                    DB::table('umkm_survey_results')->updateOrInsert(
                        ['umkm_id' => $umkm],
                        array_merge($surveyData, ['id' => 'SR-' . uniqid()])
                    );
                }
            });
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('Gagal memperbarui data UMKM: ' . $e->getMessage(), [
                'umkm_id' => $umkm,
                'user_id' => $request->user()->id,
                'trace' => $e->getTraceAsString(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kendala sistem saat menyimpan data pemutakhiran. Isian formulir Anda tetap tersimpan, silakan periksa kembali dan coba simpan ulang.');
        }

        return redirect()->route('surveyor.dashboard')->with('success', $completingVerification
            ? 'Data UMKM berhasil diperbarui dan verifikasi diselesaikan.'
            : 'Data UMKM berhasil diperbarui.');
    }

    public function dashboard(Request $request)
    {
        $user = Auth::user();
        $search = trim((string) $request->query('search', ''));
        $statusSurvey = trim((string) $request->query('status_survey', ''));

        $perPage = (int) $request->query('per_page', 10);
        if ($perPage < 10) {
            $perPage = 10;
        } elseif ($perPage > 100) {
            $perPage = 100;
        }

        $query = DB::table('umkm')->where('petugas_magang_id', $user->id);

        $totalUmkm = (clone $query)->count();
        $sudahUpdate = (clone $query)->where('status_survey', 'sudah_survey')->count();
        $belumUpdate = $totalUmkm - $sudahUpdate;

        $stats = [
            'total_umkm' => $totalUmkm,
            'sudah_update' => $sudahUpdate,
            'belum_update' => $belumUpdate,
            'target_hari_ini' => 10,
            'capaian_hari_ini' => min($sudahUpdate, 10),
        ];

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
                    ->orWhere('nama_pemilik', 'like', "%{$search}%");
            });
        }

        $umkmList = $query->orderBy('created_at', 'desc')->paginate($perPage)->withQueryString();

        return view('surveyor.dashboard', compact('user', 'stats', 'umkmList', 'search', 'perPage', 'statusSurvey'));
    }

    public function create()
    {
        $batches = DB::table('batches')->where('is_active', 1)->get();

        return view('surveyor.create', compact('batches'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_usaha' => 'required|string|max:2000',
            'nama_pemilik' => 'required|string|max:150',
            'nik_pemilik' => 'required|string|size:16',
            'kategori' => 'required|string|max:100',
            'alamat' => 'required|string|max:2000',
            'omset_bulanan' => 'nullable|string|max:50',
        ]);

        $user = Auth::user();
        $umkmId = 'UMKM-' . uniqid();
        $activeBatch = DB::table('batches')->where('is_active', 1)->first();
        $batchId = $activeBatch ? $activeBatch->id : 'BATCH-01';
        $koordinat = $this->geocodingService->tentukanKoordinat($validated['alamat'], null, null, $umkmId);

        try {
            DB::table('umkm')->insert([
                'id' => $umkmId,
                'batch_id' => $batchId,
                'nama_usaha' => $validated['nama_usaha'],
                'jenis_produk' => $validated['kategori'],
                'kategori' => $validated['kategori'],
                'status_usaha' => 'aktif',
                'nama_pemilik' => $validated['nama_pemilik'],
                'nik_pemilik' => $validated['nik_pemilik'],
                'alamat_ktp' => $validated['alamat'],
                'alamat_usaha' => $validated['alamat'],
                'latitude' => $koordinat['lat'],
                'longitude' => $koordinat['lng'],
                'sumber_koordinat' => $koordinat['sumber'],
                'omset_bulanan' => $validated['omset_bulanan'] ?? '0',
                'petugas_magang_id' => $user->id,
                'petugas_magang_name' => $user->fullname ?? $user->username,
                'status_survey' => 'belum_survey',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (\Throwable $e) {
            Log::error('Gagal menambah data UMKM: ' . $e->getMessage(), [
                'user_id' => $user->id,
                'trace' => $e->getTraceAsString(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kendala sistem saat menyimpan data baru UMKM. Silakan coba kembali.');
        }

        return redirect()->route('surveyor.dashboard')->with('success', 'Data UMKM berhasil disimpan!');
    }
}
