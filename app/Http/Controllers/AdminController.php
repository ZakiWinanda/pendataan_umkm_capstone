<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        $stats = [
            'total_umkm' => DB::table('umkm')->count(),
            'sudah_survey' => DB::table('umkm')->where('status_survey', 'sudah_survey')->count(),
            'total_petugas' => DB::table('users')->where('role', 'magang')->count(),
        ];

        $umkmList = DB::table('umkm')->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.dashboard', compact('user', 'stats', 'umkmList'));
    }
}
