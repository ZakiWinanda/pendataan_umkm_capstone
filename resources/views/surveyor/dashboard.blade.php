<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pendataan & Survei Lapangan UMKM</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 antialiased font-sans min-h-screen flex flex-col">
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="flex items-center space-x-2">
                    <div class="w-12 h-12 rounded-xl bg-white border border-slate-200 flex items-center justify-center p-1 shadow-sm">
                        <img src="{{ asset('images/logo_dinkop.png') }}" alt="Logo Dinkop" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <div class="flex items-center space-x-1 font-black text-slate-900 tracking-wider text-sm sm:text-base">
                            <span class="text-emerald-700">DIN</span> <span class="text-slate-700">KOP</span> <span class="text-blue-700">UM DAG</span>
                        </div>
                        <p class="text-[9px] uppercase tracking-widest text-slate-400 font-semibold">Kota Surabaya</p>
                    </div>
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <div class="flex items-center space-x-3 border border-slate-200 bg-white rounded-full py-1.5 px-4 shadow-sm">
                    <div class="w-7 h-7 rounded-full bg-amber-100 flex items-center justify-center text-amber-800 font-bold text-xs">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <span class="text-xs font-bold text-slate-700 uppercase tracking-wide">{{ $user->fullname ?? $user->username ?? 'PETUGAS MAGANG' }}</span>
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
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-8 flex flex-col lg:flex-row items-center justify-between gap-6">
            <div class="flex flex-col sm:flex-row items-center sm:items-start space-y-4 sm:space-y-0 sm:space-x-5 text-center sm:text-left w-full lg:w-auto">
                <div class="w-20 h-20 rounded-2xl bg-blue-600 text-white flex items-center justify-center text-3xl font-black shadow-md shrink-0">
                    {{ strtoupper(substr($user->fullname ?? $user->username ?? 'M', 0, 1)) }}
                </div>
                <div>
                    <div class="inline-block px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 text-xs font-bold tracking-wide uppercase mb-1.5">
                        PETUGAS PENDATAAN MAGANG
                    </div>
                    <h2 class="text-xl font-black text-slate-900">{{ $user->fullname ?? $user->username ?? '-' }}</h2>
                    <div class="flex flex-wrap items-center justify-center sm:justify-start gap-x-3 text-xs font-semibold text-slate-500 mt-1">
                        <span>NIM: {{ $user->nim ?? '-' }}</span>
                        <span>&bull;</span>
                        <span>Divisi: {{ $user->division ?? 'Bidang Pemberdayaan UMKM' }}</span>
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-3 divide-x divide-slate-100 bg-slate-50/70 border border-slate-200/60 rounded-2xl p-4 w-full lg:w-[420px] text-center">
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">TOTAL UMKM</p>
                    <p class="text-2xl font-black text-slate-900 mt-1">{{ $stats['total_umkm'] ?? 0 }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">SUDAH UPDATE</p>
                    <p class="text-2xl font-black text-emerald-600 mt-1">{{ $stats['sudah_update'] ?? 0 }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">BELUM UPDATE</p>
                    <p class="text-2xl font-black text-amber-600 mt-1">{{ $stats['belum_update'] ?? 0 }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden p-6 space-y-5">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900">Data UMKM Binaan Saya</h3>
                <a href="{{ route('surveyor.create') }}" class="inline-flex items-center space-x-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow transition">
                    <span>+ Tambah UMKM Baru</span>
                </a>
            </div>
            <div class="overflow-x-auto border border-slate-100 rounded-2xl">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50/80 text-slate-400 uppercase text-[10px] tracking-wider border-b border-slate-100">
                        <tr>
                            <th class="px-5 py-3.5 font-bold">No</th>
                            <th class="px-5 py-3.5 font-bold">Nama Usaha & Pemilik</th>
                            <th class="px-5 py-3.5 font-bold">Kategori & Produk</th>
                            <th class="px-5 py-3.5 font-bold">Alamat & Wilayah</th>
                            <th class="px-5 py-3.5 font-bold">Omset / Bln</th>
                            <th class="px-5 py-3.5 font-bold">Status Update</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse($umkmList as $index => $item)
                        <tr>
                            <td class="px-5 py-4 font-bold text-slate-700">{{ $umkmList->firstItem() + $index }}</td>
                            <td class="px-5 py-4">
                                <div class="font-bold text-slate-900">{{ $item->nama_usaha }}</div>
                                <div class="text-[11px] text-slate-400">Pemilik: {{ $item->nama_pemilik }}</div>
                            </td>
                            <td class="px-5 py-4 font-bold text-indigo-700 uppercase">{{ $item->kategori }}</td>
                            <td class="px-5 py-4">{{ $item->alamat_usaha }}</td>
                            <td class="px-5 py-4 font-bold">Rp {{ number_format((float)($item->omset_bulanan ?? 0), 0, ',', '.') }}</td>
                            <td class="px-5 py-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $item->status_survey === 'sudah_survey' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                    {{ $item->status_survey === 'sudah_survey' ? 'Sudah Update' : 'Belum Update' }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-400">Belum ada data UMKM yang diinput oleh akun Anda.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4 px-2">{{ $umkmList->links() }}</div>
        </div>
    </main>
</body>
</html>
