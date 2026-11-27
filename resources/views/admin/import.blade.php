<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Impor Data UMKM - Admin</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo_dinkop.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 antialiased font-sans min-h-screen">
<div class="flex min-h-screen">
    @include('admin._sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-slate-200 h-14 sm:h-16 flex items-center justify-between px-4 sm:px-8 shrink-0 sticky top-0 z-20 shadow-2xs">
            <div>
                <h1 class="text-sm sm:text-base font-black text-slate-900">Impor Data UMKM</h1>
                <p class="text-[10px] sm:text-xs text-slate-400">Unggah berkas data profil dan omzet UMKM (Tahun 2025 / 2026)</p>
            </div>
            <div>
                <a href="{{ route('admin.import.template') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    Unduh Format CSV
                </a>
            </div>
        </header>

        <main class="flex-1 px-4 sm:px-6 py-4 sm:py-6 flex flex-col gap-5 max-w-4xl">
            @if(session('success'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs text-emerald-800 font-semibold shadow-xs">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-800 font-semibold shadow-xs">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-xs text-rose-800 shadow-xs">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Stat status saat ini --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Data UMKM Tahun 2025</span>
                    <div class="text-2xl font-black {{ $total2025 > 0 ? 'text-emerald-600' : 'text-slate-400' }} mt-1">
                        {{ number_format($total2025, 0, ',', '.') }} <span class="text-xs font-semibold text-slate-400">Data</span>
                    </div>
                    <p class="text-[11px] text-slate-500 mt-1">
                        {{ $total2025 > 0 ? 'Sudah tersedia untuk model peramalan' : 'Belum diunggah. Silakan unggah di bawah' }}
                    </p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Data UMKM Tahun 2026</span>
                    <div class="text-2xl font-black text-blue-600 mt-1">
                        {{ number_format($total2026, 0, ',', '.') }} <span class="text-xs font-semibold text-slate-400">Data</span>
                    </div>
                    <p class="text-[11px] text-slate-500 mt-1">Tersedia aktif di basis data</p>
                </div>
            </div>

            {{-- Form Upload --}}
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <form action="{{ route('admin.import.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf

                    <div>
                        <label for="tahun_data" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                            Pilih Tahun Data <span class="text-rose-500">*</span>
                        </label>
                        <select name="tahun_data" id="tahun_data" class="w-full sm:w-64 px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                            <option value="2025" {{ old('tahun_data', '2025') == '2025' ? 'selected' : '' }}>Tahun 2025 (Untuk Model Regresi)</option>
                            <option value="2026" {{ old('tahun_data') == '2026' ? 'selected' : '' }}>Tahun 2026 (Data Baru)</option>
                            <option value="2027" {{ old('tahun_data') == '2027' ? 'selected' : '' }}>Tahun 2027</option>
                        </select>
                        <p class="text-[11px] text-slate-400 mt-1">Seluruh baris yang diimpor akan otomatis diberi label tahun ini.</p>
                    </div>

                    <div>
                        <label for="file" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                            Pilih Berkas CSV / Spreadsheet <span class="text-rose-500">*</span>
                        </label>
                        <input type="file" name="file" id="file" accept=".csv,.txt" required
                               class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition cursor-pointer border border-slate-200 rounded-xl p-2 bg-slate-50">
                        <p class="text-[11px] text-slate-400 mt-1">Mendukung format <code>.csv</code> (UTF-8, pemisah koma). Maksimal 50 MB.</p>
                    </div>

                    {{-- Panduan Kolom --}}
                    <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 space-y-2">
                        <h4 class="text-xs font-black text-slate-800">Panduan Format Kolom CSV:</h4>
                        <p class="text-[11px] text-slate-600 leading-relaxed">
                            Pastikan berkas CSV Anda memiliki baris judul (*header*) dengan nama kolom berikut (huruf kecil atau besar didukung secara otomatis):
                        </p>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 text-[11px] font-mono text-slate-700">
                            <div>&bull; <strong class="text-blue-700">nama_usaha</strong> *</div>
                            <div>&bull; <strong class="text-blue-700">nama_pemilik</strong> *</div>
                            <div>&bull; kategori</div>
                            <div>&bull; jenis_produk</div>
                            <div>&bull; alamat_usaha</div>
                            <div>&bull; kelurahan_usaha</div>
                            <div>&bull; kecamatan_usaha</div>
                            <div>&bull; <strong class="text-emerald-700">omset_bulanan</strong></div>
                            <div>&bull; tahun_berdiri</div>
                        </div>
                        <p class="text-[11px] text-slate-400 italic">
                            * Kolom koordinat (latitude & longitude) akan otomatis di-generate berdasarkan Kelurahan & Kecamatan di Surabaya jika belum terisi.
                        </p>
                    </div>

                    <div class="flex items-center gap-3 pt-2">
                        <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-xs transition cursor-pointer flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                            Mulai Impor Data
                        </button>
                        <a href="{{ route('admin.umkm') }}" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</div>
</body>
</html>
