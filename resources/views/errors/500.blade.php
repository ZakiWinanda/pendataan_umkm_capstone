@extends('errors.layout')

@section('title', '500 - Kendala Server')

@section('content')
<div class="bg-white rounded-3xl shadow-xl shadow-slate-200/60 border border-slate-200/80 p-6 sm:p-10 text-center relative overflow-hidden">
    <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-amber-500 to-orange-600"></div>

    <div class="inline-flex items-center justify-center w-20 h-20 rounded-2xl bg-amber-50 border border-amber-100 text-amber-600 mb-6 shadow-xs">
        <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
        </svg>
    </div>

    <div class="inline-block px-3 py-1 bg-amber-100/80 text-amber-700 text-xs font-bold tracking-wider rounded-full uppercase mb-3">
        500 &bull; Server Error
    </div>
    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mb-2">
        Terjadi Kendala Sistem
    </h2>
    <p class="text-slate-600 text-sm leading-relaxed max-w-md mx-auto mb-8">
        Sistem mengalami kendala saat memproses permintaan Anda. Kejadian ini telah otomatis dicatat ke dalam log sistem untuk ditindaklanjuti.
    </p>

    <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
        <button onclick="window.location.reload()"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-amber-600 hover:bg-amber-700 text-white font-semibold px-6 py-2.5 rounded-xl shadow-md shadow-amber-600/20 hover:shadow-lg transition text-sm">
            Muat Ulang Halaman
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
