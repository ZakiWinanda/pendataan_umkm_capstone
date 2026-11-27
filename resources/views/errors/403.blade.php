@extends('errors.layout')

@section('title', '403 - Akses Ditolak')

@section('content')
<div class="bg-white rounded-3xl shadow-xl shadow-slate-200/60 border border-slate-200/80 p-6 sm:p-10 text-center relative overflow-hidden">
    <!-- Top accent bar -->
    <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-amber-500 via-rose-500 to-red-600"></div>

    <!-- Icon -->
    <div class="inline-flex items-center justify-center w-20 h-20 rounded-2xl bg-rose-50 border border-rose-100 text-rose-600 mb-6 shadow-xs">
        <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
        </svg>
    </div>

    <!-- Status Code & Title -->
    <div class="inline-block px-3 py-1 bg-rose-100/80 text-rose-700 text-xs font-bold tracking-wider rounded-full uppercase mb-3">
        403 &bull; Akses Terbatas (Forbidden)
    </div>
    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mb-2">
        Akses Ditolak
    </h2>
    <p class="text-slate-600 text-sm leading-relaxed max-w-md mx-auto mb-6">
        {{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses atau wewenang yang diperlukan untuk membuka halaman ini.' }}
    </p>

    <!-- Context Card -->
    @if(Auth::check())
        <div class="bg-slate-50 border border-slate-200/80 rounded-2xl p-4 text-left mb-6 text-xs text-slate-600 space-y-2">
            <div class="flex items-center justify-between pb-2 border-b border-slate-200">
                <span class="text-slate-500 font-medium">Pengguna Terautentikasi</span>
                <span class="font-bold text-slate-800">{{ Auth::user()->name ?? Auth::user()->username }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-slate-500 font-medium">Role Akun Anda Saat Ini</span>
                <span class="font-semibold text-rose-700 bg-rose-100/60 px-2.5 py-0.5 rounded-full capitalize">
                    {{ Auth::user()->role }}
                </span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-slate-500 font-medium">Hak Akses Yang Dibutuhkan</span>
                <span class="font-semibold text-emerald-700 bg-emerald-100/60 px-2.5 py-0.5 rounded-full">
                    Administrator
                </span>
            </div>
        </div>
    @endif

    <!-- Action Buttons -->
    <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
        @php
            $dashboardRoute = route('login');
            if (Auth::check()) {
                $dashboardRoute = Auth::user()->isAdmin() ? route('admin.dashboard') : route('surveyor.dashboard');
            }
        @endphp

        <a href="{{ $dashboardRoute }}"
           class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-6 py-2.5 rounded-xl shadow-md shadow-emerald-600/20 hover:shadow-lg transition text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
            </svg>
            Kembali ke Dashboard Saya
        </a>

        <button onclick="window.history.back()"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 font-semibold px-5 py-2.5 rounded-xl transition text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
            </svg>
            Halaman Sebelumnya
        </button>
    </div>
</div>
@endsection
