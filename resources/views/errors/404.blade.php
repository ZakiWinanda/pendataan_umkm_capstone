@extends('errors.layout')

@section('title', '404 - Halaman Tidak Ditemukan')

@section('content')
<div class="bg-white rounded-3xl shadow-xl shadow-slate-200/60 border border-slate-200/80 p-6 sm:p-10 text-center relative overflow-hidden">
    <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-blue-500 to-indigo-600"></div>

    <div class="inline-flex items-center justify-center w-20 h-20 rounded-2xl bg-blue-50 border border-blue-100 text-blue-600 mb-6 shadow-xs">
        <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
        </svg>
    </div>

    <div class="inline-block px-3 py-1 bg-blue-100/80 text-blue-700 text-xs font-bold tracking-wider rounded-full uppercase mb-3">
        404 &bull; Not Found
    </div>
    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mb-2">
        Halaman Tidak Ditemukan
    </h2>
    <p class="text-slate-600 text-sm leading-relaxed max-w-md mx-auto mb-8">
        {{ $exception->getMessage() ?: 'Alamat URL yang Anda tuju tidak ditemukan atau telah dipindahkan ke tautan lain.' }}
    </p>

    <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
        @php
            $dashboardRoute = route('login');
            if (Auth::check()) {
                $dashboardRoute = Auth::user()->isAdmin() ? route('admin.dashboard') : route('surveyor.dashboard');
            }
        @endphp

        <a href="{{ $dashboardRoute }}"
           class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-xl shadow-md shadow-blue-600/20 hover:shadow-lg transition text-sm">
            Kembali ke Dashboard
        </a>

        <button onclick="window.history.back()"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 font-semibold px-5 py-2.5 rounded-xl transition text-sm">
            Halaman Sebelumnya
        </button>
    </div>
</div>
@endsection
