<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SurveyorController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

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

        $umkmList = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('surveyor.dashboard', compact('user', 'stats', 'umkmList'));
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
            'alamat_usaha' => 'required|string',
            'kecamatan_usaha' => 'required|string|max:100',
            'omset_bulanan' => 'nullable|string|max:50',
        ]);

        $user = Auth::user();
        $umkmId = 'UMKM-' . time();
        $activeBatch = DB::table('batches')->where('is_active', 1)->first();
        $batchId = $activeBatch ? $activeBatch->id : 'BATCH-01';

        DB::table('umkm')->insert([
            'id' => $umkmId,
            'batch_id' => $batchId,
            'nama_usaha' => $validated['nama_usaha'],
            'jenis_produk' => $validated['kategori'],
            'kategori' => $validated['kategori'],
            'status_usaha' => 'aktif',
            'nama_pemilik' => $validated['nama_pemilik'],
            'nik_pemilik' => $validated['nik_pemilik'],
            'alamat_ktp' => $validated['alamat_usaha'],
            'alamat_usaha' => $validated['alamat_usaha'],
            'kecamatan_usaha' => $validated['kecamatan_usaha'],
            'omset_bulanan' => $validated['omset_bulanan'] ?? '0',
            'petugas_magang_id' => $user->id,
            'petugas_magang_name' => $user->fullname ?? $user->username,
            'status_survey' => 'belum_survey',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('surveyor.dashboard')->with('success', 'Data UMKM berhasil disimpan!');
    }
}
