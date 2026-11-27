@extends('errors.layout')

@section('title', '419 - Sesi Kedaluwarsa')

@section('content')
<div class="bg-white rounded-3xl shadow-xl shadow-slate-200/60 border border-slate-200/80 p-6 sm:p-10 text-center relative overflow-hidden">
    <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-amber-500 via-orange-500 to-rose-500"></div>

    <div class="inline-flex items-center justify-center w-20 h-20 rounded-2xl bg-orange-50 border border-orange-100 text-orange-600 mb-6 shadow-xs">
        <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
    </div>

    <div class="inline-block px-3 py-1 bg-orange-100/80 text-orange-700 text-xs font-bold tracking-wider rounded-full uppercase mb-3">
        419 &bull; Page Expired (Sesi Berakhir)
    </div>
    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mb-2">
        Sesi Formulir Kedaluwarsa
    </h2>
    <p class="text-slate-600 text-sm leading-relaxed max-w-md mx-auto mb-6">
        Halaman telah terbuka terlalu lama sehingga token keamanan (CSRF) berakhir demi melindungi integritas data Anda. Silakan muat ulang halaman untuk memperbarui sesi.
    </p>

    <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
        <button onclick="window.location.reload()"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-orange-600 hover:bg-orange-700 text-white font-semibold px-6 py-2.5 rounded-xl shadow-md shadow-orange-600/20 hover:shadow-lg transition text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
            </svg>
            Muat Ulang Halaman
        </button>

        <a href="{{ route('login') }}"
           class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 font-semibold px-5 py-2.5 rounded-xl transition text-sm">
            Login Ulang
        </a>
    </div>
</div>
@endsection
