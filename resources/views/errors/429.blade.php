@extends('errors.layout')

@section('title', '429 - Terlalu Banyak Permintaan')

@section('content')
<div class="bg-white rounded-3xl shadow-xl shadow-slate-200/60 border border-slate-200/80 p-6 sm:p-10 text-center relative overflow-hidden">
    <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-amber-500 to-yellow-500"></div>

    <div class="inline-flex items-center justify-center w-20 h-20 rounded-2xl bg-amber-50 border border-amber-100 text-amber-600 mb-6 shadow-xs">
        <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0-10.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.75c0 5.592 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.57-.598-3.75h-.002A11.959 11.959 0 0112 2.714z" />
        </svg>
    </div>

    <div class="inline-block px-3 py-1 bg-amber-100/80 text-amber-700 text-xs font-bold tracking-wider rounded-full uppercase mb-3">
        429 &bull; Too Many Requests (Rate Limited)
    </div>
    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mb-2">
        Terlalu Banyak Percobaan
    </h2>
    <p class="text-slate-600 text-sm leading-relaxed max-w-md mx-auto mb-6">
        Sistem mendeteksi terlalu banyak permintaan dalam waktu singkat. Mekanisme ini aktif untuk melindungi akun dan sistem dari penyalahgunaan. Silakan tunggu sekitar 1 menit sebelum mencoba kembali.
    </p>

    <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
        <button onclick="window.location.reload()"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-amber-600 hover:bg-amber-700 text-white font-semibold px-6 py-2.5 rounded-xl shadow-md shadow-amber-600/20 hover:shadow-lg transition text-sm">
            Coba Lagi Sekarang
        </button>

        @php
            $dashboardRoute = route('login');
            if (Auth::check()) {
                $dashboardRoute = Auth::user()->isAdmin() ? route('admin.dashboard') : route('surveyor.dashboard');
            }
        @endphp

        <a href="{{ $dashboardRoute }}"
           class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 font-semibold px-5 py-2.5 rounded-xl transition text-sm">
            Kembali ke Dashboard
        </a>
    </div>
</div>
@endsection
