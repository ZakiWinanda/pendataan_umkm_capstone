<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Pendataan UMKM</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 antialiased font-sans min-h-screen flex flex-col">
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 rounded-xl bg-white border border-slate-200 flex items-center justify-center p-1 shadow-sm">
                    <img src="{{ asset('images/logo_dinkop.png') }}" alt="Logo Dinkop" class="w-full h-full object-contain">
                </div>
                <div>
                    <div class="font-black text-slate-900 tracking-wider text-sm sm:text-base">
                        <span class="text-emerald-700">DIN</span> <span class="text-slate-700">KOP</span> <span class="text-blue-700">UM DAG</span>
                    </div>
                    <p class="text-[9px] uppercase tracking-widest text-slate-400 font-semibold">Panel Administrator</p>
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <div class="flex items-center space-x-3 border border-slate-200 bg-white rounded-full py-1.5 px-4 shadow-sm">
                    <div class="w-7 h-7 rounded-full bg-red-100 flex items-center justify-center text-red-700 font-bold text-xs">A</div>
                    <span class="text-xs font-bold text-slate-700 uppercase tracking-wide">{{ $user->fullname ?? 'ADMIN' }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="inline ml-1">
                        @csrf
                        <button type="submit" class="text-slate-400 hover:text-red-600 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Seluruh UMKM</p>
                <p class="text-3xl font-black text-slate-900 mt-2">{{ $stats['total_umkm'] }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Sudah Disurvei</p>
                <p class="text-3xl font-black text-emerald-600 mt-2">{{ $stats['sudah_survey'] }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Petugas Magang</p>
                <p class="text-3xl font-black text-blue-600 mt-2">{{ $stats['total_petugas'] }}</p>
            </div>
        </div>
        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden p-6 space-y-5">
            <h3 class="text-sm font-bold text-slate-900">Rekapitulasi Seluruh Data UMKM Lapangan</h3>
            <div class="overflow-x-auto border border-slate-100 rounded-2xl">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] tracking-wider border-b border-slate-100">
                        <tr>
                            <th class="px-5 py-3.5 font-bold">No</th>
                            <th class="px-5 py-3.5 font-bold">Nama Usaha & Pemilik</th>
                            <th class="px-5 py-3.5 font-bold">Petugas Surveyor</th>
                            <th class="px-5 py-3.5 font-bold">Kategori</th>
                            <th class="px-5 py-3.5 font-bold">Kecamatan</th>
                            <th class="px-5 py-3.5 font-bold">Status Survey</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @foreach($umkmList as $index => $item)
                        <tr>
                            <td class="px-5 py-4 font-bold text-slate-700">{{ $umkmList->firstItem() + $index }}</td>
                            <td class="px-5 py-4">
                                <div class="font-bold text-slate-900">{{ $item->nama_usaha }}</div>
                                <div class="text-[11px] text-slate-400">Pemilik: {{ $item->nama_pemilik }}</div>
                            </td>
                            <td class="px-5 py-4 font-semibold text-slate-700">{{ $item->petugas_magang_name ?? '-' }}</td>
                            <td class="px-5 py-4 uppercase font-bold text-indigo-700">{{ $item->kategori }}</td>
                            <td class="px-5 py-4 uppercase font-semibold">{{ $item->kecamatan_usaha }}</td>
                            <td class="px-5 py-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $item->status_survey === 'sudah_survey' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                    {{ $item->status_survey === 'sudah_survey' ? 'Sudah Survey' : 'Proses' }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4 px-2">{{ $umkmList->links() }}</div>
        </div>
    </main>
</body>
</html>
