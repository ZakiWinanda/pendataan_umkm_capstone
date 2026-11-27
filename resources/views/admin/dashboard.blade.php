<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Pendataan UMKM</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo_dinkop.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 antialiased font-sans min-h-screen">
<div class="flex min-h-screen">
    @include('admin._sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-slate-200 h-14 sm:h-16 flex items-center px-4 sm:px-8 shrink-0 sticky top-0 z-20 shadow-2xs">
            <div>
                <h1 class="text-sm sm:text-base font-black text-slate-900">Dashboard</h1>
                <p class="text-[10px] sm:text-xs text-slate-400">Ringkasan & progress survei lapangan</p>
            </div>
        </header>

        <main class="flex-1 px-4 sm:px-6 py-4 sm:py-6 flex flex-col gap-4">
            @if(session('success'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2 text-xs text-emerald-800 shrink-0">{{ session('success') }}</div>
            @endif

            {{-- Stat Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4">
                <div class="bg-white rounded-xl sm:rounded-2xl border border-slate-200 p-3.5 sm:p-4 shadow-xs">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider truncate">Total UMKM</p>
                    <p class="text-xl sm:text-2xl font-black text-slate-900 mt-1">{{ $stats['total_umkm'] }}</p>
                </div>
                <div class="bg-white rounded-xl sm:rounded-2xl border border-slate-200 p-3.5 sm:p-4 shadow-xs">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider truncate">Sudah Disurvei</p>
                    <p class="text-xl sm:text-2xl font-black text-emerald-600 mt-1">{{ $stats['sudah_survey'] }}</p>
                    @php $pctTotal = $stats['total_umkm'] > 0 ? round($stats['sudah_survey'] / $stats['total_umkm'] * 100) : 0; @endphp
                    <div class="mt-2 bg-slate-100 rounded-full h-1.5 overflow-hidden">
                        <div class="h-full bg-emerald-500 rounded-full" style="width: {{ $pctTotal }}%"></div>
                    </div>
                    <p class="text-[10px] text-slate-400 mt-1 truncate">{{ $pctTotal }}% dari total</p>
                </div>
                <div class="bg-white rounded-xl sm:rounded-2xl border border-slate-200 p-3.5 sm:p-4 shadow-xs">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider truncate">Total Petugas</p>
                    <p class="text-xl sm:text-2xl font-black text-blue-600 mt-1">{{ $stats['total_petugas'] }}</p>
                </div>
            </div>

            {{-- Progress Per Surveyor --}}
            <div class="bg-white rounded-xl sm:rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-4 sm:px-6 py-3 border-b border-slate-100 flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-xs sm:text-sm font-bold text-slate-900">Progress Per Surveyor</h2>
                        <p class="text-[10px] sm:text-xs text-slate-400">Capaian update data masing-masing petugas magang</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-[10px] sm:text-xs font-semibold px-2.5 py-1 bg-slate-100 text-slate-600 rounded-lg">
                            {{ $surveyorProgress->count() }} Petugas
                        </span>
                        <a href="{{ route('admin.cetak-laporan-surveyor') }}" target="_blank"
                           class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-1 sm:py-1.5 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white text-[10px] sm:text-xs font-bold rounded-lg shadow-xs transition hover:shadow cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                            </svg>
                            <span>Cetak Laporan</span>
                        </a>
                    </div>
                </div>
                @if($surveyorProgress->isEmpty())
                    <p class="text-xs sm:text-sm text-slate-400 py-10 text-center">Belum ada data surveyor.</p>
                @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-separate border-spacing-0">
                        <thead class="bg-slate-50 text-[10px] text-slate-500 uppercase tracking-wider">
                            <tr>
                                <th class="px-4 sm:px-6 py-2.5 sm:py-3 font-bold bg-slate-50 border-b border-slate-200">Nama Petugas</th>
                                <th class="px-3 sm:px-6 py-2.5 sm:py-3 font-bold text-center bg-slate-50 border-b border-slate-200">Total</th>
                                <th class="px-3 sm:px-6 py-2.5 sm:py-3 font-bold text-center bg-slate-50 border-b border-slate-200">Sudah Update</th>
                                <th class="px-3 sm:px-6 py-2.5 sm:py-3 font-bold text-center bg-slate-50 border-b border-slate-200">Belum Update</th>
                                <th class="px-4 sm:px-6 py-2.5 sm:py-3 font-bold bg-slate-50 border-b border-slate-200">Progress</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($surveyorProgress as $sp)
                            @php $pct = $sp->total > 0 ? round($sp->sudah / $sp->total * 100) : 0; @endphp
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="px-4 sm:px-6 py-2.5 sm:py-3 font-bold text-slate-800">{{ $sp->petugas_magang_name ?? '-' }}</td>
                                <td class="px-3 sm:px-6 py-2.5 sm:py-3 text-center font-bold text-slate-700">{{ $sp->total }}</td>
                                <td class="px-3 sm:px-6 py-2.5 sm:py-3 text-center">
                                    <span class="inline-block px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-bold border border-emerald-100 text-[10px]">{{ $sp->sudah }}</span>
                                </td>
                                <td class="px-3 sm:px-6 py-2.5 sm:py-3 text-center">
                                    <span class="inline-block px-2 py-0.5 rounded-full font-bold text-[10px] {{ ($sp->total - $sp->sudah) > 0 ? 'bg-amber-50 text-amber-700 border border-amber-100' : 'bg-slate-100 text-slate-400' }}">{{ $sp->total - $sp->sudah }}</span>
                                </td>
                                <td class="px-4 sm:px-6 py-2.5 sm:py-3">
                                    <div class="flex items-center gap-2">
                                        <div class="flex-1 bg-slate-100 rounded-full h-1.5 sm:h-2 overflow-hidden min-w-[50px]">
                                            <div class="h-full rounded-full {{ $pct === 100 ? 'bg-emerald-500' : 'bg-blue-500' }}" style="width: {{ $pct }}%"></div>
                                        </div>
                                        <span class="text-[10px] font-bold text-slate-500 w-8 shrink-0">{{ $pct }}%</span>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </div>
        </main>

        @include('_footer')
    </div>
</div>
</body>
</html>