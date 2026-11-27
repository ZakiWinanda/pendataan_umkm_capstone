<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pendataan UMKM - Petugas Lapangan</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo_dinkop.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased font-sans flex flex-col min-h-screen">

    <div class="max-w-3xl w-full mx-auto py-8 px-4 sm:px-6 flex-1">
        <div class="mb-6 flex items-center justify-between">
            <a href="{{ route('surveyor.dashboard') }}" class="inline-flex items-center text-xs font-semibold text-emerald-700 hover:underline">
                &larr; Kembali ke Dashboard
            </a>
            <span class="text-xs text-slate-400">Form Kuesioner Survei Lapangan</span>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-6 bg-emerald-600 text-white">
                <h1 class="text-xl font-bold">Formulir Pendataan UMKM Baru</h1>
                <p class="text-emerald-100 text-xs mt-1">Lengkapi data lapangan secara akurat bersama pemilik usaha.</p>
            </div>

            <form action="{{ route('surveyor.store') }}" method="POST" class="p-6 sm:p-8 space-y-6">
                @csrf
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Nama Usaha / Merk</label>
                        <input type="text" name="nama_usaha" required placeholder="contoh: Warung Makan Barokah"
                               class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Nama Pemilik Usaha</label>
                        <input type="text" name="nama_pemilik" required placeholder="contoh: Budi Santoso"
                               class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">NIK Pemilik (16 Digit)</label>
                        <input type="text" name="nik_pemilik" maxlength="16" required placeholder="3578xxxxxxxxxxxx"
                               class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Kategori Usaha</label>
                        <select name="kategori" required
                                class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                            <option value="">-- Pilih Sektor --</option>
                            <option value="Kuliner">Kuliner (Makanan & Minuman)</option>
                            <option value="Perdagangan">Perdagangan / Toko Kelontong</option>
                            <option value="Jasa">Jasa</option>
                            <option value="Kriya">Kriya / Kerajinan</option>
                            <option value="Fashion">Fashion & Pakaian</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Alamat Tempat Usaha</label>
                    <textarea name="alamat" rows="3" required placeholder="Jalan, RT/RW, Kelurahan, Kecamatan"
                              class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none"></textarea>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end space-x-3">
                    <a href="{{ route('surveyor.dashboard') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 text-xs font-semibold hover:bg-slate-50 transition">
                        Batal
                    </a>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow transition">
                        Kirim & Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>

    @include('_footer')
</body>
</html>
