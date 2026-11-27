<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pendataan & Survei Lapangan UMKM</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo_dinkop.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 antialiased font-sans min-h-screen flex flex-col">
    <header class="bg-white border-b border-slate-200 h-14 sm:h-16 shrink-0 sticky top-0 z-30 shadow-2xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="flex items-center space-x-2">
                    <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-white border border-slate-200 flex items-center justify-center p-1 shadow-sm shrink-0">
                        <img src="{{ asset('images/logo_dinkop.png') }}" alt="Logo Dinkop" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <div class="flex items-center space-x-1 font-black text-slate-900 tracking-wider text-xs sm:text-sm">
                            <span class="text-emerald-700">DIN</span> <span class="text-slate-700">KOP</span> <span class="text-blue-700">UM DAG</span>
                        </div>
                        <p class="text-[8px] sm:text-[9px] uppercase tracking-widest text-slate-400 font-semibold">Kota Surabaya</p>
                    </div>
                </div>
            </div>
            <div class="flex items-center space-x-3 sm:space-x-4">
                <div class="flex items-center space-x-2 sm:space-x-3 border border-slate-200 bg-white rounded-full py-1 px-3 sm:px-4 shadow-xs">
                    <div class="w-6 h-6 rounded-full bg-amber-100 flex items-center justify-center text-amber-800 font-bold text-xs shrink-0">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <span class="text-[11px] sm:text-xs font-bold text-slate-700 uppercase tracking-wide truncate max-w-[120px] sm:max-w-none">{{ $user->fullname ?? $user->username ?? 'PETUGAS MAGANG' }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="inline ml-1">
                        @csrf
                        <button type="submit" class="text-slate-400 hover:text-red-600 transition cursor-pointer" title="Keluar">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-3 sm:px-6 lg:px-8 py-4 sm:py-6 flex flex-col gap-4">
        @if (session('success'))
            <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2 text-xs text-emerald-800 shrink-0">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-2 text-xs text-rose-800 flex items-start gap-2 shadow-xs shrink-0">
                <svg class="w-4 h-4 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <p class="text-xs text-rose-700">{{ session('error') }}</p>
            </div>
        @endif

        {{-- Profile & Stat Summary --}}
        <div class="bg-white rounded-xl sm:rounded-2xl border border-slate-200/80 shadow-xs p-3.5 sm:p-4 flex flex-col sm:flex-row items-center justify-between gap-3 sm:gap-4">
            <div class="flex items-center space-x-3 w-full sm:w-auto">
                <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-blue-600 text-white flex items-center justify-center text-base sm:text-lg font-black shadow-xs shrink-0">
                    {{ strtoupper(substr($user->fullname ?? $user->username ?? 'M', 0, 1)) }}
                </div>
                <div class="min-w-0 flex-1">
                    <div class="flex items-center gap-2">
                        <span class="inline-block px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-700 text-[9px] sm:text-[10px] font-bold tracking-wide uppercase">
                            Petugas Magang
                        </span>
                        <span class="text-[10px] sm:text-xs text-slate-400 font-semibold truncate">{{ $user->nim ?? '-' }}</span>
                    </div>
                    <h2 class="text-xs sm:text-sm font-black text-slate-900 truncate">{{ $user->fullname ?? $user->username ?? '-' }}</h2>
                </div>
            </div>
            <div class="grid grid-cols-3 divide-x divide-slate-100 bg-slate-50/80 border border-slate-200/60 rounded-xl p-1.5 sm:p-2 w-full sm:w-[360px] text-center shrink-0">
                <a href="{{ route('surveyor.dashboard', array_filter(['per_page' => $perPage ?? 10, 'search' => $search ?? ''])) }}"
                   class="rounded-lg p-1 transition {{ empty($statusSurvey) ? 'ring-1 ring-slate-300 bg-white shadow-2xs' : 'hover:bg-slate-100/80' }}">
                    <p class="text-[8px] sm:text-[9px] font-bold text-slate-400 uppercase tracking-wider">TOTAL UMKM</p>
                    <p class="text-sm sm:text-lg font-black text-slate-900 mt-0.5">{{ $stats['total_umkm'] ?? 0 }}</p>
                </a>
                <a href="{{ route('surveyor.dashboard', array_filter(['per_page' => $perPage ?? 10, 'search' => $search ?? '', 'status_survey' => 'sudah_survey'])) }}"
                   class="rounded-lg p-1 transition {{ ($statusSurvey ?? '') === 'sudah_survey' ? 'ring-2 ring-emerald-500 bg-emerald-50/60 shadow-2xs' : 'hover:bg-emerald-50/80' }}">
                    <p class="text-[8px] sm:text-[9px] font-bold text-slate-400 uppercase tracking-wider">SUDAH UPDATE</p>
                    <p class="text-sm sm:text-lg font-black text-emerald-600 mt-0.5">{{ $stats['sudah_update'] ?? 0 }}</p>
                </a>
                <a href="{{ route('surveyor.dashboard', array_filter(['per_page' => $perPage ?? 10, 'search' => $search ?? '', 'status_survey' => 'belum_survey'])) }}"
                   class="rounded-lg p-1 transition {{ ($statusSurvey ?? '') === 'belum_survey' ? 'ring-2 ring-amber-500 bg-amber-50/60 shadow-2xs' : 'hover:bg-amber-50/80' }}">
                    <p class="text-[8px] sm:text-[9px] font-bold text-slate-400 uppercase tracking-wider">BELUM UPDATE</p>
                    <p class="text-sm sm:text-lg font-black text-amber-600 mt-0.5">{{ $stats['belum_update'] ?? 0 }}</p>
                </a>
            </div>
        </div>

        {{-- Container Data UMKM Binaan Saya --}}
        <div class="bg-white rounded-xl sm:rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-3 sm:p-4 border-b border-slate-100 space-y-2.5">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h3 class="text-xs sm:text-sm font-bold text-slate-900">Data UMKM Binaan Saya</h3>
                        <p class="text-[10px] sm:text-xs text-slate-400">Daftar lokasi usaha yang ditugaskan untuk verifikasi lapangan</p>
                    </div>
                    <a href="{{ route('surveyor.create') }}" class="inline-flex items-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-3 py-1.5 rounded-xl shadow-xs transition shrink-0 cursor-pointer">
                        <span>+ Tambah UMKM</span>
                    </a>
                </div>

                <!-- Search & Filter Bar -->
                <form action="{{ route('surveyor.dashboard') }}" method="GET" class="flex flex-col sm:flex-row gap-2">
                    <input type="hidden" name="per_page" value="{{ $perPage ?? 10 }}">
                    
                    {{-- Search Input --}}
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                        <input type="text" name="search" value="{{ $search ?? '' }}"
                               placeholder="Cari nama UMKM, produk, atau pemilik..."
                               class="w-full pl-9 pr-9 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 transition">
                        @if(!empty($search))
                            <a href="{{ route('surveyor.dashboard', array_filter(['per_page' => $perPage ?? 10, 'status_survey' => $statusSurvey ?? ''])) }}" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600" title="Hapus pencarian">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </a>
                        @endif
                    </div>

                    {{-- Filter Status Survey --}}
                    <div class="relative shrink-0">
                        <select name="status_survey" onchange="this.form.submit()"
                                class="w-full sm:w-auto px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 transition cursor-pointer">
                            <option value="">Semua Status Survey</option>
                            <option value="sudah_survey" {{ ($statusSurvey ?? '') === 'sudah_survey' ? 'selected' : '' }}>Sudah Disurvei</option>
                            <option value="belum_survey" {{ ($statusSurvey ?? '') === 'belum_survey' ? 'selected' : '' }}>Belum Disurvei</option>
                            <option value="proses" {{ ($statusSurvey ?? '') === 'proses' ? 'selected' : '' }}>Dalam Proses</option>
                        </select>
                    </div>

                    <button type="submit" class="inline-flex items-center justify-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white text-xs font-semibold px-4 py-1.5 rounded-xl transition shadow-xs shrink-0 cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <span>Cari</span>
                    </button>
                </form>

                {{-- Active Filter Notification / Summary --}}
                @if(!empty($search) || !empty($statusSurvey))
                    <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-500 pt-1">
                        <div class="flex flex-wrap items-center gap-1.5">
                            <span>Menampilkan <strong>{{ $umkmList->total() }}</strong> hasil</span>
                            @if(!empty($statusSurvey))
                                @php
                                    $statusLabels = [
                                        'sudah_survey' => 'Sudah Disurvei',
                                        'belum_survey' => 'Belum Disurvei',
                                        'proses'       => 'Dalam Proses',
                                    ];
                                @endphp
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 font-bold border border-emerald-100">
                                    Status: {{ $statusLabels[$statusSurvey] ?? $statusSurvey }}
                                </span>
                            @endif
                            @if(!empty($search))
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-bold border border-slate-200">
                                    Kata Kunci: "{{ $search }}"
                                </span>
                            @endif
                        </div>
                        <a href="{{ route('surveyor.dashboard', ['per_page' => $perPage ?? 10]) }}" class="text-emerald-700 font-bold hover:underline">
                            Reset Filter
                        </a>
                    </div>
                @endif
            </div>

            {{-- Table with Natural Vertical Height & Horizontal Scroll for Mobile --}}
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-separate border-spacing-0">
                    <thead class="bg-slate-50 text-[10px] text-slate-500 uppercase tracking-wider">
                        <tr>
                            <th class="px-4 sm:px-5 py-2.5 sm:py-3 font-bold bg-slate-50 border-b border-slate-200">No</th>
                            <th class="px-4 sm:px-5 py-2.5 sm:py-3 font-bold bg-slate-50 border-b border-slate-200">Nama Usaha & Pemilik</th>
                            <th class="px-4 sm:px-5 py-2.5 sm:py-3 font-bold bg-slate-50 border-b border-slate-200">Kategori & Produk</th>
                            <th class="px-4 sm:px-5 py-2.5 sm:py-3 font-bold bg-slate-50 border-b border-slate-200">Alamat & Wilayah</th>
                            <th class="px-4 sm:px-5 py-2.5 sm:py-3 font-bold bg-slate-50 border-b border-slate-200">Omset / Bln</th>
                            <th class="px-4 sm:px-5 py-2.5 sm:py-3 font-bold bg-slate-50 border-b border-slate-200">Status Update</th>
                            <th class="px-4 sm:px-5 py-2.5 sm:py-3 font-bold text-center bg-slate-50 border-b border-slate-200">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse($umkmList as $index => $item)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="px-4 sm:px-5 py-3 sm:py-3.5 font-bold text-slate-700">{{ $umkmList->firstItem() + $index }}</td>
                            <td class="px-4 sm:px-5 py-3 sm:py-3.5">
                                <div class="font-bold text-slate-900">{{ $item->nama_usaha }}</div>
                                <div class="text-[11px] text-slate-400">Pemilik: {{ $item->nama_pemilik }}</div>
                            </td>
                            <td class="px-4 sm:px-5 py-3 sm:py-3.5 font-bold text-indigo-700 uppercase">{{ $item->kategori }}</td>
                            <td class="px-4 sm:px-5 py-3 sm:py-3.5 text-slate-600">{{ $item->alamat_usaha }}</td>
                            <td class="px-4 sm:px-5 py-3 sm:py-3.5 font-bold text-slate-800">Rp {{ number_format((float)($item->omset_bulanan ?? 0), 0, ',', '.') }}</td>
                            <td class="px-4 sm:px-5 py-3 sm:py-3.5">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $item->status_survey === 'sudah_survey' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                    {{ ['belum_survey' => 'Belum Update', 'proses' => 'Dalam Proses', 'sudah_survey' => 'Sudah Update'][$item->status_survey] ?? $item->status_survey }}
                                </span>
                            </td>
                            <td class="px-4 sm:px-5 py-3 sm:py-3.5 text-center">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('surveyor.show', $item->id) }}" class="inline-flex rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition shadow-2xs">Lihat</a>
                                    <a href="{{ route('surveyor.edit', $item->id) }}" class="inline-flex rounded-lg bg-emerald-600 px-2.5 py-1 text-xs font-semibold text-white hover:bg-emerald-700 transition shadow-2xs">Edit</a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-400">
                                @if(!empty($search) || !empty($statusSurvey))
                                    <p class="text-sm font-semibold text-slate-600">Tidak ada UMKM yang cocok dengan filter yang dipilih.</p>
                                    <a href="{{ route('surveyor.dashboard', ['per_page' => $perPage ?? 10]) }}" class="inline-block mt-2 text-xs font-semibold text-emerald-600 hover:underline">Reset Filter</a>
                                @else
                                    Belum ada data UMKM yang ditugaskan kepada Anda.
                                @endif
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination Footer --}}
            @if($umkmList->total() > 0)
            <div class="px-4 sm:px-6 py-3 border-t border-slate-100 bg-white">
                {{ $umkmList->links() }}
            </div>
            @endif
        </div>
    </main>

    @include('_footer')
</body>
</html>
