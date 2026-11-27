<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data UMKM - Admin</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo_dinkop.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 antialiased font-sans min-h-screen">
<div class="flex min-h-screen">
    @include('admin._sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-slate-200 h-14 sm:h-16 flex items-center px-4 sm:px-8 shrink-0 sticky top-0 z-20 shadow-2xs">
            <div>
                <h1 class="text-sm sm:text-base font-black text-slate-900">Data UMKM</h1>
                <p class="text-[10px] sm:text-xs text-slate-400">Rekapitulasi seluruh data UMKM lapangan</p>
            </div>
        </header>

        <main class="flex-1 px-4 sm:px-6 py-4 sm:py-6 flex flex-col gap-4">
            @if(session('success'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2 text-xs text-emerald-800 shrink-0">{{ session('success') }}</div>
            @endif

            <div class="bg-white rounded-xl sm:rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                {{-- Search & Filter --}}
                <div class="px-4 sm:px-6 py-3 sm:py-3.5 border-b border-slate-100">
                    <form action="{{ route('admin.umkm') }}" method="GET" class="flex flex-col sm:flex-row gap-2.5">
                        <input type="hidden" name="per_page" value="{{ $perPage ?? 10 }}">
                        
                        {{-- Search Input --}}
                        <div class="relative flex-1">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>
                            <input type="text" name="search" value="{{ $search ?? '' }}"
                                   placeholder="Cari nama usaha, pemilik, atau surveyor..."
                                   class="w-full pl-10 pr-10 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            @if(!empty($search))
                                <a href="{{ route('admin.umkm', array_filter(['per_page' => $perPage ?? 10, 'status_survey' => $statusSurvey ?? ''])) }}" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600" title="Hapus teks pencarian">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </a>
                            @endif
                        </div>

                        {{-- Filter Tahun Data --}}
                        <div class="relative shrink-0">
                            <select name="tahun" onchange="this.form.submit()"
                                    class="w-full sm:w-auto px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition cursor-pointer">
                                <option value="2026" {{ ($tahun ?? '2026') == '2026' ? 'selected' : '' }}>Tahun 2026 (Survei Aktif)</option>
                                <option value="2025" {{ ($tahun ?? '') == '2025' ? 'selected' : '' }}>Tahun 2025 (Historis)</option>
                                <option value="all" {{ ($tahun ?? '') == 'all' ? 'selected' : '' }}>Semua Tahun</option>
                            </select>
                        </div>

                        {{-- Filter Status Survey --}}
                        <div class="relative shrink-0">
                            <select name="status_survey" onchange="this.form.submit()"
                                    class="w-full sm:w-auto px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition cursor-pointer">
                                <option value="">Semua Status Survey</option>
                                <option value="sudah_survey" {{ ($statusSurvey ?? '') === 'sudah_survey' ? 'selected' : '' }}>Sudah Disurvei</option>
                                <option value="belum_survey" {{ ($statusSurvey ?? '') === 'belum_survey' ? 'selected' : '' }}>Belum Disurvei</option>
                                <option value="proses" {{ ($statusSurvey ?? '') === 'proses' ? 'selected' : '' }}>Dalam Proses</option>
                            </select>
                        </div>

                        <button type="submit" class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white text-xs font-semibold px-4 sm:px-5 py-2 rounded-xl transition shrink-0 cursor-pointer shadow-xs">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            <span>Cari</span>
                        </button>
                    </form>

                    @if(!empty($search) || !empty($statusSurvey))
                        <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500 mt-2.5 pt-2 border-t border-slate-100">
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
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 text-[11px] font-bold border border-blue-100">
                                        Status: {{ $statusLabels[$statusSurvey] ?? $statusSurvey }}
                                    </span>
                                @endif
                                @if(!empty($search))
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[11px] font-bold border border-slate-200">
                                        Kata Kunci: "{{ $search }}"
                                    </span>
                                @endif
                            </div>
                            <a href="{{ route('admin.umkm', ['per_page' => $perPage ?? 10]) }}" class="text-blue-600 font-bold hover:underline">
                                Reset Filter
                            </a>
                        </div>
                    @endif
                </div>

                {{-- Table with Horizontal Scroll for Mobile --}}
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-separate border-spacing-0">
                        <thead class="bg-slate-50 text-[10px] text-slate-500 uppercase tracking-wider">
                            <tr>
                                <th class="px-4 sm:px-5 py-2.5 sm:py-3 font-bold bg-slate-50 border-b border-slate-200">No</th>
                                <th class="px-4 sm:px-5 py-2.5 sm:py-3 font-bold bg-slate-50 border-b border-slate-200">Nama Usaha & Pemilik</th>
                                <th class="px-4 sm:px-5 py-2.5 sm:py-3 font-bold bg-slate-50 border-b border-slate-200">Petugas Surveyor</th>
                                <th class="px-4 sm:px-5 py-2.5 sm:py-3 font-bold bg-slate-50 border-b border-slate-200">Kategori</th>
                                <th class="px-4 sm:px-5 py-2.5 sm:py-3 font-bold bg-slate-50 border-b border-slate-200">Kecamatan</th>
                                <th class="px-4 sm:px-5 py-2.5 sm:py-3 font-bold bg-slate-50 border-b border-slate-200">Status Survey</th>
                                <th class="px-4 sm:px-5 py-2.5 sm:py-3 font-bold text-center bg-slate-50 border-b border-slate-200 whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($umkmList as $index => $item)
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="px-4 sm:px-5 py-2.5 sm:py-3.5 font-bold text-slate-500">{{ $umkmList->firstItem() + $index }}</td>
                                <td class="px-4 sm:px-5 py-2.5 sm:py-3.5">
                                    <div class="font-bold text-slate-900">{{ $item->nama_usaha }}</div>
                                    <div class="text-[11px] text-slate-400 mt-0.5">{{ $item->nama_pemilik }}</div>
                                </td>
                                <td class="px-4 sm:px-5 py-2.5 sm:py-3.5 font-semibold text-slate-700">{{ $item->petugas_magang_name ?? '-' }}</td>
                                <td class="px-4 sm:px-5 py-2.5 sm:py-3.5 font-bold text-indigo-700 uppercase">{{ $item->kategori }}</td>
                                <td class="px-4 sm:px-5 py-2.5 sm:py-3.5 font-semibold text-slate-600 uppercase">{{ $item->kecamatan_usaha }}</td>
                                <td class="px-4 sm:px-5 py-2.5 sm:py-3.5">
                                    @php $s = $item->status_survey; @endphp
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border
                                        {{ $s === 'sudah_survey' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($s === 'proses' ? 'bg-blue-50 text-blue-700 border-blue-200' : 'bg-amber-50 text-amber-700 border-amber-200') }}">
                                        {{ ['belum_survey'=>'Belum Survey','proses'=>'Dalam Proses','sudah_survey'=>'Sudah Survey'][$s] ?? $s }}
                                    </span>
                                </td>
                                <td class="px-4 sm:px-5 py-2.5 sm:py-3.5 text-center whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('admin.umkm.show', $item->id) }}"
                                           title="Lihat Detail UMKM"
                                           class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                                            <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                            <span>Lihat</span>
                                        </a>
                                        <a href="{{ route('admin.umkm.edit', $item->id) }}"
                                           title="Edit Data UMKM"
                                           class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-bold transition border border-emerald-200">
                                            <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                            <span>Edit</span>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-6 py-14 text-center text-slate-400">
                                    @if(!empty($search) || !empty($statusSurvey))
                                        Tidak ada UMKM yang cocok dengan filter yang dipilih.
                                        <a href="{{ route('admin.umkm', ['per_page' => $perPage ?? 10]) }}" class="text-blue-600 font-semibold hover:underline ml-1">Reset Filter</a>
                                    @else
                                        Belum ada data UMKM yang tercatat.
                                    @endif
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination & Pengaturan Baris Per Halaman --}}
                @if($umkmList->total() > 0)
                <div class="px-4 sm:px-6 py-3 border-t border-slate-100 bg-white">
                    {{ $umkmList->links() }}
                </div>
                @endif
            </div>
        </main>

        @include('_footer')
    </div>
</div>
</body>
</html>