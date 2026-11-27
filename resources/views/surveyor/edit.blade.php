<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data UMKM - {{ $umkm->nama_usaha }} - Petugas Lapangan</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo_dinkop.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Status survey card: driven by data-active, not JS className strings */
        #card-status-selesai[data-active="1"] { border-color: #059669; background: #059669; color: white; box-shadow: 0 1px 2px 0 rgb(0 0 0/.05); }
        #card-status-selesai[data-active="0"] { border-color: #e2e8f0; background: white; color: #334155; }
        #card-status-selesai[data-active="1"] .icon-wrap { background: rgba(255,255,255,.2); color: white; }
        #card-status-selesai[data-active="0"] .icon-wrap { background: #f1f5f9; color: #64748b; }
        #card-status-selesai[data-active="1"] .card-title { color: white; }
        #card-status-selesai[data-active="0"] .card-title { color: #1e293b; }
        #card-status-selesai[data-active="1"] .card-desc  { color: #a7f3d0; }
        #card-status-selesai[data-active="0"] .card-desc  { color: #64748b; }

        #card-status-belum[data-active="1"] { border-color: #f59e0b; background: #f59e0b; color: white; box-shadow: 0 1px 2px 0 rgb(0 0 0/.05); }
        #card-status-belum[data-active="0"] { border-color: #e2e8f0; background: white; color: #334155; }
        #card-status-belum[data-active="1"] .icon-wrap { background: rgba(255,255,255,.2); color: white; }
        #card-status-belum[data-active="0"] .icon-wrap { background: #fef3c7; color: #d97706; }
        #card-status-belum[data-active="1"] .card-title { color: white; }
        #card-status-belum[data-active="0"] .card-title { color: #1e293b; }
        #card-status-belum[data-active="1"] .card-desc  { color: #fde68a; }
        #card-status-belum[data-active="0"] .card-desc  { color: #64748b; }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 antialiased font-sans min-h-screen flex flex-col">
@php
    $sameAddress = (bool) old('is_alamat_usaha_sama_ktp', $umkm->is_alamat_usaha_sama_ktp);

    $kategoriOptions = ['Kuliner (Makanan & Minuman)','Fashion','Craft','Jasa & Service','Toko Kelontong','Toko Modern','Toko Lainnya'];

    $wilayahData = [
        'GUNUNG ANYAR' => ['GUNUNG ANYAR','GUNUNG ANYAR TAMBAK','RUNGKUT MENANGGAL','RUNGKUT TENGAH'],
        'MULYOREJO'    => ['DUKUH SUTOREJO','KALIJUDAN','KALISARI','KEJAWAN PUTIH TAMBAK','MANYAR SABRANGAN','MULYOREJO'],
        'RUNGKUT'      => ['KALIRUNGKUT','KEDUNG BARUK','MEDOKAN AYU','PENJARINGAN SARI','RUNGKUT KIDUL','WONOREJO','WONOREJO RUNGKUT'],
        'SUKOLILO'     => ['SEMOLOWARU'],
        'WONOCOLO'     => ['BENDUL MERISI','JEMUR WONOSARI','MARGOREJO','SIDOSERMO','SIWALANKERTO'],
        'WONOKROMO'    => ['NGAGELREJO'],
    ];

    $inputClass  = 'w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2 text-xs sm:text-sm focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 transition';
    $selectClass = $inputClass . ' cursor-pointer';

    $currentKecKtp   = strtoupper(old('kecamatan_ktp',   $umkm->kecamatan_ktp   ?? ''));
    $currentKelKtp   = strtoupper(old('kelurahan_ktp',   $umkm->kelurahan_ktp   ?? ''));
    $currentKecUsaha = strtoupper(old('kecamatan_usaha', $umkm->kecamatan_usaha ?? ''));
    $currentKelUsaha = strtoupper(old('kelurahan_usaha', $umkm->kelurahan_usaha ?? ''));

    $legalitasList = $legalitas ?? collect();
    $surveyResult  = $surveyResult ?? null;

    $lokasiGps      = old('lokasi_gps', $umkm->lokasi_gps ?? '');
    $isCoords       = $lokasiGps && preg_match('/^-?\d+\.?\d*\s*,\s*-?\d+\.?\d*$/', trim($lokasiGps));
    $mapsEmbedUrl   = '';
    $mapsLinkUrl    = $lokasiGps;
    if ($isCoords) {
        [$lat, $lng]  = explode(',', str_replace(' ', '', $lokasiGps));
        $mapsEmbedUrl = "https://www.google.com/maps?q={$lat},{$lng}&output=embed";
        $mapsLinkUrl  = "https://www.google.com/maps?q={$lat},{$lng}";
    }

    $fotoVal  = old('foto_usaha_url', $umkm->foto_usaha_url ?? '');
    $isBase64 = $fotoVal && str_starts_with($fotoVal, 'data:image');
    $hasFoto  = $isBase64 || ($fotoVal && filter_var($fotoVal, FILTER_VALIDATE_URL));
    $isSudahSurvey = old('status_survey', $umkm->status_survey ?? 'belum_survey') === 'sudah_survey';
@endphp

    {{-- Top Header Bar --}}
    <header class="bg-white border-b border-slate-200 h-14 sm:h-16 flex items-center justify-between px-4 sm:px-8 shrink-0 sticky top-0 z-30 shadow-xs">
        <div class="flex items-center gap-3">
            <a href="{{ route('surveyor.dashboard') }}"
               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span>Kembali</span>
            </a>
            <div>
                <h1 class="text-sm sm:text-base font-black text-slate-900">Edit Data UMKM</h1>
                <p class="text-[10px] sm:text-xs text-slate-400 truncate max-w-[200px] sm:max-w-md">ID: {{ $umkm->id }} &bull; {{ $umkm->nama_usaha }}</p>
            </div>
        </div>
        <a href="{{ route('surveyor.show', $umkm->id) }}"
           class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl transition">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
            <span>Lihat Detail</span>
        </a>
    </header>

    {{-- Main Content --}}
    <main class="flex-1 max-w-4xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-6">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden mb-8">
            <div class="bg-emerald-600 p-5 sm:p-6 text-white">
                <h2 class="text-lg sm:text-xl font-black">Formulir Pemutakhiran Data UMKM</h2>
                <p class="text-xs text-emerald-100 mt-1">Perbarui data usaha, pemilik, legalitas, atau survei lapangan sesuai hasil kunjungan.</p>
            </div>

            <form action="{{ route('surveyor.update', $umkm->id) }}" method="POST" class="divide-y divide-slate-100">
                @csrf
                @method('PUT')

                @if (session('error'))
                    <div class="m-5 p-4 rounded-xl border border-rose-200 bg-rose-50 text-xs text-rose-800 font-medium flex items-start gap-2">
                        <svg class="w-4 h-4 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="m-5 p-4 rounded-xl border border-red-200 bg-red-50 text-xs text-red-800">
                        <p class="font-bold">Data belum dapat disimpan. Periksa isian berikut:</p>
                        <ul class="mt-1.5 list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- 1. Status Operasional Usaha --}}
                <section class="p-5 sm:p-6 space-y-3">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Status Operasional Usaha</h3>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="status-btn flex items-center justify-center gap-2 p-3 rounded-xl border-2 cursor-pointer font-bold text-xs sm:text-sm transition-all {{ old('status_usaha', $umkm->status_usaha) === 'aktif' ? 'border-emerald-600 bg-emerald-50 text-emerald-800' : 'border-slate-200 text-slate-600 hover:border-slate-300' }}">
                            <input type="radio" name="status_usaha" value="aktif" class="sr-only" {{ old('status_usaha', $umkm->status_usaha) === 'aktif' ? 'checked' : '' }}>
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                            <span>Usaha Masih Aktif</span>
                        </label>
                        <label class="status-btn flex items-center justify-center gap-2 p-3 rounded-xl border-2 cursor-pointer font-bold text-xs sm:text-sm transition-all {{ old('status_usaha', $umkm->status_usaha) === 'tidak_aktif' ? 'border-rose-600 bg-rose-50 text-rose-800' : 'border-slate-200 text-slate-600 hover:border-slate-300' }}">
                            <input type="radio" name="status_usaha" value="tidak_aktif" class="sr-only" {{ old('status_usaha', $umkm->status_usaha) === 'tidak_aktif' ? 'checked' : '' }}>
                            <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                            <span>Tutup Permanen</span>
                        </label>
                    </div>
                    @error('status_usaha') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
                </section>

                {{-- 2. Identitas Usaha --}}
                <section class="p-5 sm:p-6 space-y-4">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Identitas Usaha</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label for="nama_usaha" class="block text-xs font-semibold text-slate-600 mb-1">Nama Usaha / Merk Dagang *</label>
                            <input type="text" name="nama_usaha" id="nama_usaha" value="{{ old('nama_usaha', $umkm->nama_usaha) }}" class="{{ $inputClass }}" required maxlength="2000">
                            @error('nama_usaha') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="jenis_produk" class="block text-xs font-semibold text-slate-600 mb-1">Jenis Produk / Komoditas *</label>
                            <input type="text" name="jenis_produk" id="jenis_produk" value="{{ old('jenis_produk', $umkm->jenis_produk) }}" class="{{ $inputClass }}" required maxlength="2000" placeholder="misal: Nasi kuning, Jus, Toko kelontong">
                            @error('jenis_produk') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="kategori" class="block text-xs font-semibold text-slate-600 mb-1">Kategori Usaha *</label>
                            <select name="kategori" id="kategori" class="{{ $selectClass }}" required>
                                @foreach($kategoriOptions as $val)
                                    <option value="{{ $val }}" {{ old('kategori', $umkm->kategori) === $val ? 'selected' : '' }}>{{ $val }}</option>
                                @endforeach
                            </select>
                            @error('kategori') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="tahun_berdiri" class="block text-xs font-semibold text-slate-600 mb-1">Tahun Berdiri</label>
                            <input type="number" name="tahun_berdiri" id="tahun_berdiri" min="1900" max="{{ date('Y') }}" value="{{ old('tahun_berdiri', $umkm->tahun_berdiri) }}" class="{{ $inputClass }}" placeholder="Contoh: 2020">
                            @error('tahun_berdiri') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="omset_bulanan" class="block text-xs font-semibold text-slate-600 mb-1">Omset Bulanan (Rp)</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-xs sm:text-sm font-semibold text-slate-400">Rp</span>
                                <input type="text" name="omset_bulanan" id="omset_bulanan" value="{{ old('omset_bulanan', $umkm->omset_bulanan) }}" maxlength="50" class="{{ $inputClass }} pl-9" placeholder="Contoh: 5000000" inputmode="numeric">
                            </div>
                            <div class="mt-1.5 flex flex-wrap items-center gap-1.5">
                                <span class="text-[10px] text-slate-400 font-semibold">Preset:</span>
                                @foreach ([['3.000.000','3 Jt'],['7.500.000','7,5 Jt'],['15.000.000','15 Jt'],['35.000.000','35 Jt'],['75.000.000','75 Jt']] as [$val,$lbl])
                                    <button type="button" onclick="document.getElementById('omset_bulanan').value='{{ $val }}'" class="rounded-lg border border-slate-200 bg-slate-50 px-2 py-0.5 text-[10px] font-semibold text-slate-600 hover:border-emerald-500 hover:bg-emerald-50 hover:text-emerald-700 transition cursor-pointer">{{ $lbl }}</button>
                                @endforeach
                            </div>
                            @error('omset_bulanan') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="jumlah_karyawan" class="block text-xs font-semibold text-slate-600 mb-1">Jumlah Karyawan</label>
                            <div class="relative">
                                <input type="text" name="jumlah_karyawan" id="jumlah_karyawan" value="{{ old('jumlah_karyawan', $umkm->jumlah_karyawan) }}" maxlength="20" class="{{ $inputClass }} pr-14" placeholder="0" inputmode="numeric">
                                <span class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-xs text-slate-400">Orang</span>
                            </div>
                            <div class="mt-1.5 flex flex-wrap items-center gap-1.5">
                                <span class="text-[10px] text-slate-400 font-semibold">Preset:</span>
                                @foreach (['1','2','3','5','10'] as $n)
                                    <button type="button" onclick="document.getElementById('jumlah_karyawan').value='{{ $n }}'" class="rounded-lg border border-slate-200 bg-slate-50 px-2 py-0.5 text-[10px] font-semibold text-slate-600 hover:border-emerald-500 hover:bg-emerald-50 hover:text-emerald-700 transition cursor-pointer">{{ $n }}</button>
                                @endforeach
                            </div>
                            @error('jumlah_karyawan') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </section>

                {{-- 4. Identitas Pemilik --}}
                <section class="p-5 sm:p-6 space-y-4">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Identitas Pemilik</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="nama_pemilik" class="block text-xs font-semibold text-slate-600 mb-1">Nama Pemilik *</label>
                            <input type="text" name="nama_pemilik" id="nama_pemilik" value="{{ old('nama_pemilik', $umkm->nama_pemilik) }}" class="{{ $inputClass }}" required maxlength="150">
                            @error('nama_pemilik') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="nik_pemilik" class="block text-xs font-semibold text-slate-600 mb-1">NIK Pemilik (16 Digit) *</label>
                            <input type="text" name="nik_pemilik" id="nik_pemilik" maxlength="16" value="{{ old('nik_pemilik', $umkm->nik_pemilik) }}" class="{{ $inputClass }}" required placeholder="Contoh: 3578xxxxxxxxxxxx" inputmode="numeric">
                            @error('nik_pemilik') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label for="telepon" class="block text-xs font-semibold text-slate-600 mb-1">Nomor Telepon / WhatsApp</label>
                            <input type="text" name="telepon" id="telepon" value="{{ old('telepon', $umkm->telepon) }}" class="{{ $inputClass }}" placeholder="Contoh: 08123456789">
                            @error('telepon') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </section>

                {{-- 5. Alamat Domisili KTP --}}
                <section class="p-5 sm:p-6 space-y-4">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Alamat Domisili KTP</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label for="alamat_ktp" class="block text-xs font-semibold text-slate-600 mb-1">Alamat Jalan / No. Rumah *</label>
                            <textarea name="alamat_ktp" id="alamat_ktp" rows="2" class="{{ $inputClass }}" required>{{ old('alamat_ktp', $umkm->alamat_ktp) }}</textarea>
                            @error('alamat_ktp') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="rt_ktp" class="block text-xs font-semibold text-slate-600 mb-1">RT</label>
                                <input type="text" name="rt_ktp" id="rt_ktp" value="{{ old('rt_ktp', $umkm->rt_ktp) }}" class="{{ $inputClass }}" placeholder="001" maxlength="5">
                            </div>
                            <div>
                                <label for="rw_ktp" class="block text-xs font-semibold text-slate-600 mb-1">RW</label>
                                <input type="text" name="rw_ktp" id="rw_ktp" value="{{ old('rw_ktp', $umkm->rw_ktp) }}" class="{{ $inputClass }}" placeholder="002" maxlength="5">
                            </div>
                        </div>
                        <div>
                            <label for="kecamatan_ktp" class="block text-xs font-semibold text-slate-600 mb-1">Kecamatan (KTP)</label>
                            <select name="kecamatan_ktp" id="kecamatan_ktp" class="{{ $selectClass }}" onchange="updateKelurahan('ktp')">
                                <option value="">-- Pilih Kecamatan --</option>
                                @foreach ($wilayahData as $kec => $kels)
                                    <option value="{{ $kec }}" {{ $currentKecKtp === $kec ? 'selected' : '' }}>{{ $kec }}</option>
                                @endforeach
                            </select>
                            @error('kecamatan_ktp') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="kelurahan_ktp" class="block text-xs font-semibold text-slate-600 mb-1">Kelurahan (KTP)</label>
                            <select name="kelurahan_ktp" id="kelurahan_ktp" class="{{ $selectClass }}">
                                <option value="">-- Pilih Kelurahan --</option>
                                @if ($currentKecKtp && isset($wilayahData[$currentKecKtp]))
                                    @foreach ($wilayahData[$currentKecKtp] as $kel)
                                        <option value="{{ $kel }}" {{ $currentKelKtp === $kel ? 'selected' : '' }}>{{ $kel }}</option>
                                    @endforeach
                                @endif
                            </select>
                            @error('kelurahan_ktp') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label for="kota_ktp" class="block text-xs font-semibold text-slate-600 mb-1">Kota / Kabupaten</label>
                            <input type="text" name="kota_ktp" id="kota_ktp" value="{{ old('kota_ktp', $umkm->kota_ktp ?? 'SURABAYA') }}" class="{{ $inputClass }}" placeholder="Kota Surabaya">
                            @error('kota_ktp') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </section>

                {{-- 6. Alamat Lokasi Usaha --}}
                <section class="p-5 sm:p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Alamat Lokasi Usaha</h3>
                        <label class="inline-flex items-center gap-2 cursor-pointer text-xs font-bold text-emerald-600">
                            <input type="hidden" name="is_alamat_usaha_sama_ktp" value="0">
                            <input type="checkbox" name="is_alamat_usaha_sama_ktp" id="is_alamat_usaha_sama_ktp" value="1" {{ $sameAddress ? 'checked' : '' }} class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                            <span>Alamat usaha sama dengan alamat KTP</span>
                        </label>
                    </div>

                    <div id="alamat-usaha-fields" class="grid grid-cols-1 sm:grid-cols-2 gap-4 {{ $sameAddress ? 'hidden' : '' }}">
                        <div class="sm:col-span-2">
                            <label for="alamat_usaha" class="block text-xs font-semibold text-slate-600 mb-1">Alamat Jalan Tempat Usaha *</label>
                            <textarea name="alamat_usaha" id="alamat_usaha" rows="2" class="{{ $inputClass }}" {{ $sameAddress ? 'disabled' : '' }}>{{ old('alamat_usaha', $umkm->alamat_usaha) }}</textarea>
                            @error('alamat_usaha') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="rt_usaha" class="block text-xs font-semibold text-slate-600 mb-1">RT</label>
                                <input type="text" name="rt_usaha" id="rt_usaha" value="{{ old('rt_usaha', $umkm->rt_usaha) }}" class="{{ $inputClass }}" placeholder="001" maxlength="5" {{ $sameAddress ? 'disabled' : '' }}>
                            </div>
                            <div>
                                <label for="rw_usaha" class="block text-xs font-semibold text-slate-600 mb-1">RW</label>
                                <input type="text" name="rw_usaha" id="rw_usaha" value="{{ old('rw_usaha', $umkm->rw_usaha) }}" class="{{ $inputClass }}" placeholder="002" maxlength="5" {{ $sameAddress ? 'disabled' : '' }}>
                            </div>
                        </div>
                        <div>
                            <label for="kecamatan_usaha" class="block text-xs font-semibold text-slate-600 mb-1">Kecamatan (Usaha) *</label>
                            <select name="kecamatan_usaha" id="kecamatan_usaha" class="{{ $selectClass }}" onchange="updateKelurahan('usaha')" {{ $sameAddress ? 'disabled' : '' }}>
                                <option value="">-- Pilih Kecamatan --</option>
                                @foreach ($wilayahData as $kec => $kels)
                                    <option value="{{ $kec }}" {{ $currentKecUsaha === $kec ? 'selected' : '' }}>{{ $kec }}</option>
                                @endforeach
                            </select>
                            @error('kecamatan_usaha') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="kelurahan_usaha" class="block text-xs font-semibold text-slate-600 mb-1">Kelurahan (Usaha)</label>
                            <select name="kelurahan_usaha" id="kelurahan_usaha" class="{{ $selectClass }}" {{ $sameAddress ? 'disabled' : '' }}>
                                <option value="">-- Pilih Kelurahan --</option>
                                @if ($currentKecUsaha && isset($wilayahData[$currentKecUsaha]))
                                    @foreach ($wilayahData[$currentKecUsaha] as $kel)
                                        <option value="{{ $kel }}" {{ $currentKelUsaha === $kel ? 'selected' : '' }}>{{ $kel }}</option>
                                    @endforeach
                                @endif
                            </select>
                            @error('kelurahan_usaha') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label for="kota_usaha" class="block text-xs font-semibold text-slate-600 mb-1">Kota / Kabupaten</label>
                            <input type="text" name="kota_usaha" id="kota_usaha" value="{{ old('kota_usaha', $umkm->kota_usaha ?? 'SURABAYA') }}" class="{{ $inputClass }}" placeholder="Kota Surabaya" {{ $sameAddress ? 'disabled' : '' }}>
                            @error('kota_usaha') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </section>

                {{-- 7. Dokumentasi Lapangan & Lokasi GPS --}}
                <section class="p-5 sm:p-6 space-y-4">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Dokumentasi Lapangan & Lokasi GPS</h3>

                    {{-- Foto Usaha --}}
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <label class="block text-xs font-semibold text-slate-700">Foto Dokumentasi Tempat Usaha</label>
                            <span class="text-[10px] text-slate-400 font-medium">Bisa dari Galeri HP atau Kamera</span>
                        </div>

                        {{-- Hidden inputs for Gallery and Camera --}}
                        <input type="file" id="foto_galeri_input" accept="image/*" class="hidden">
                        <input type="file" id="foto_kamera_input" accept="image/*" capture="environment" class="hidden">

                        {{-- Preview Box --}}
                        <div id="foto-preview-wrapper" class="{{ $hasFoto ? '' : 'hidden' }} relative overflow-hidden rounded-2xl border border-slate-200 bg-slate-900/5 max-w-md group">
                            <img id="foto-preview" src="{{ $hasFoto ? $fotoVal : '' }}" alt="Foto usaha" class="max-h-64 w-full object-contain bg-slate-950/5">
                            <div class="absolute top-2.5 left-2.5 flex items-center gap-1.5">
                                <span id="foto-badge" class="rounded-lg bg-black/70 backdrop-blur-xs px-2 py-0.5 text-[10px] font-bold text-white shadow-xs">
                                    {{ $isBase64 ? 'Base64 Data' : ($hasFoto ? 'URL Foto' : 'Foto Usaha') }}
                                </span>
                                <span id="foto-size-badge" class="hidden rounded-lg bg-emerald-600/90 backdrop-blur-xs px-2 py-0.5 text-[10px] font-bold text-white shadow-xs"></span>
                            </div>
                        </div>

                        {{-- Empty Placeholder / Dropzone --}}
                        <div id="foto-empty" class="{{ $hasFoto ? 'hidden' : '' }} flex flex-col items-center justify-center gap-2 rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/70 p-6 text-slate-400 max-w-md transition hover:border-emerald-300 hover:bg-emerald-50/20">
                            <div class="w-12 h-12 rounded-2xl bg-slate-100 flex items-center justify-center text-slate-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div class="text-center">
                                <p class="text-xs font-semibold text-slate-600">Belum ada foto usaha</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">Pilih foto dari Galeri HP atau gunakan Kamera langsung</p>
                            </div>
                        </div>

                        {{-- Processing Loading Indicator --}}
                        <div id="foto-loading" class="hidden flex items-center gap-2 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-xs font-semibold text-emerald-800 max-w-md">
                            <svg class="animate-spin h-4 w-4 text-emerald-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                            <span>Memproses & mengoptimasi foto...</span>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="flex flex-wrap items-center gap-2 max-w-md">
                            <button type="button" id="btn-upload-galeri"
                                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white text-xs font-bold transition shadow-xs cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span>Pilih dari Galeri</span>
                            </button>

                            <button type="button" id="btn-upload-kamera"
                                    class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 active:bg-slate-100 text-slate-700 text-xs font-semibold transition cursor-pointer">
                                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span>Ambil Foto (Kamera)</span>
                            </button>

                            <button type="button" id="btn-hapus-foto"
                                    class="{{ $hasFoto ? '' : 'hidden' }} inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-red-600 hover:bg-red-50 text-xs font-bold transition cursor-pointer ml-auto">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                <span>Hapus</span>
                            </button>
                        </div>

                        <details class="text-xs pt-1">
                            <summary class="cursor-pointer text-slate-400 hover:text-slate-600 font-medium">Lihat / edit nilai mentah URL atau Base64</summary>
                            <textarea id="foto_usaha_url" name="foto_usaha_url" rows="2" class="mt-2 {{ $inputClass }} font-mono text-xs" placeholder="Paste URL atau Base64">{{ $fotoVal }}</textarea>
                        </details>
                    </div>

                    {{-- Lokasi GPS & Maps --}}
                    <div class="mt-4 pt-4 border-t border-slate-100 space-y-2">
                        <label for="lokasi_gps" class="block text-xs font-semibold text-slate-600 mb-1">Koordinat GPS Lokasi Usaha</label>
                        <div class="flex gap-2">
                            <input type="text" name="lokasi_gps" id="lokasi_gps" value="{{ old('lokasi_gps', $lokasiGps) }}" placeholder="-7.2575, 112.7521" class="{{ $inputClass }} font-mono">
                            <button type="button" id="btn-get-location" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-xs font-bold text-slate-700 shrink-0 transition cursor-pointer" title="Deteksi Lokasi GPS">📍 GPS</button>
                        </div>
                        <div id="maps-preview-container" class="mt-3 rounded-xl overflow-hidden border border-slate-200 {{ $isCoords ? '' : 'hidden' }}">
                            <iframe id="maps-iframe" src="{{ $mapsEmbedUrl }}" width="100%" height="200" class="border-0 block"></iframe>
                            <div class="p-2 bg-slate-50 border-t border-slate-100 flex items-center justify-between text-xs">
                                <a id="maps-open-link" href="{{ $mapsLinkUrl ?: '#' }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 font-bold text-blue-600 hover:underline">
                                    🗺️ Buka di Google Maps
                                </a>
                                <button type="button" id="btn-copy-coords" class="px-2.5 py-1 rounded-lg bg-white border border-slate-200 text-slate-600 font-semibold hover:bg-slate-50 cursor-pointer">
                                    📋 Salin Koordinat
                                </button>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- 8. Legalitas Usaha --}}
                <section class="p-5 sm:p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Legalitas Dokumen Usaha</h3>
                        <button type="button" id="btn-tambah-legalitas" class="px-3 py-1.5 rounded-xl bg-emerald-50 text-emerald-700 hover:bg-emerald-100 text-xs font-bold transition cursor-pointer">
                            + Tambah Legalitas
                        </button>
                    </div>
                    <div id="legalitas-container" class="space-y-3">
                        @forelse($legalitasList as $idx => $leg)
                            <div class="legalitas-item relative grid grid-cols-1 sm:grid-cols-2 gap-3 p-4 rounded-xl border border-slate-200 bg-slate-50" data-index="{{ $idx }}">
                                <input type="hidden" name="legalitas[{{ $idx }}][id]" value="{{ $leg->id }}">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 mb-1">Jenis Dokumen *</label>
                                    <select name="legalitas[{{ $idx }}][jenis]" class="{{ $selectClass }}">
                                        @foreach(['NIB','PIRT','Halal','HAKI / Merek','IUMK','P-IRT','Sertifikat Lainnya'] as $j)
                                            <option value="{{ $j }}" {{ $leg->jenis === $j ? 'selected' : '' }}>{{ $j }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 mb-1">Nomor Dokumen *</label>
                                    <input type="text" name="legalitas[{{ $idx }}][nomor]" value="{{ $leg->nomor }}" class="{{ $inputClass }}" placeholder="Nomor izin/sertifikat" required>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 mb-1">Tanggal Terbit</label>
                                    <input type="date" name="legalitas[{{ $idx }}][tanggal_terbit]" value="{{ $leg->tanggal_terbit }}" class="{{ $inputClass }}">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 mb-1">Catatan</label>
                                    <input type="text" name="legalitas[{{ $idx }}][catatan]" value="{{ $leg->catatan }}" class="{{ $inputClass }}" placeholder="Opsional" maxlength="255">
                                </div>
                                <button type="button" onclick="removeLegalitas(this)" class="absolute top-2 right-2 text-slate-400 hover:text-red-600 text-xs p-1 cursor-pointer" title="Hapus">✕</button>
                            </div>
                        @empty
                            <div id="legalitas-empty" class="p-6 text-center text-xs text-slate-400 border border-dashed border-slate-200 rounded-xl">
                                Belum ada data dokumen legalitas. Klik tombol "+ Tambah Legalitas" di atas.
                            </div>
                        @endforelse
                    </div>
                </section>

                {{-- 8. Survey Kesiapan Digital --}}
                <section class="p-5 sm:p-6 space-y-4">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Survey Kesiapan Digital</h3>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                        @php
                            $digitalKeys = [
                                'digital_google_maps' => 'Google Maps',
                                'digital_media_sosial' => 'Media Sosial',
                                'digital_marketplace' => 'Marketplace',
                                'digital_qris' => 'QRIS',
                                'digital_pembukuan' => 'Pembukuan Digital',
                                'digital_website' => 'Website Usaha',
                            ];
                        @endphp
                        @foreach($digitalKeys as $field => $label)
                            @php $isChecked = (bool) old("survey.{$field}", $surveyResult?->$field ?? false); @endphp
                            <label class="flex items-center gap-2.5 p-3 rounded-xl border border-slate-200 bg-slate-50/50 hover:bg-slate-50 cursor-pointer transition text-xs font-semibold text-slate-700">
                                <input type="checkbox" name="survey[{{ $field }}]" value="1" {{ $isChecked ? 'checked' : '' }} class="rounded text-emerald-600 focus:ring-emerald-500">
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4 pt-4 border-t border-slate-100">
                        <div>
                            <label for="survey_sistem_pembukuan" class="block text-xs font-semibold text-slate-600 mb-1">Sistem Pembukuan</label>
                            <select name="survey[sistem_pembukuan]" id="survey_sistem_pembukuan" class="{{ $selectClass }}">
                                @php $currentPembukuan = old('survey.sistem_pembukuan', $surveyResult->sistem_pembukuan ?? 'Manual Buku'); @endphp
                                @foreach(['Manual Buku', 'Excel/Spreadsheet', 'Aplikasi Digital', 'Belum Ada Pembukuan'] as $v)
                                    <option value="{{ $v }}" {{ $currentPembukuan === $v ? 'selected' : '' }}>{{ $v }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="survey_kebutuhan" class="block text-xs font-semibold text-slate-600 mb-1">Kebutuhan Pendampingan</label>
                            <input type="text" name="survey[kebutuhan_pendampingan]" id="survey_kebutuhan" value="{{ old('survey.kebutuhan_pendampingan', $surveyResult->kebutuhan_pendampingan ?? '') }}" class="{{ $inputClass }}" placeholder="misal: Pelatihan digital marketing">
                        </div>
                        <div>
                            <label for="survey_kendala" class="block text-xs font-semibold text-slate-600 mb-1">Kendala Utama Usaha</label>
                            <textarea name="survey[kendala_utama]" id="survey_kendala" rows="2" class="{{ $inputClass }}" placeholder="Kendala yang dihadapi usaha">{{ old('survey.kendala_utama', $surveyResult->kendala_utama ?? '') }}</textarea>
                        </div>
                        <div>
                            <label for="survey_potensi" class="block text-xs font-semibold text-slate-600 mb-1">Potensi Pengembangan</label>
                            <textarea name="survey[potensi_pengembangan]" id="survey_potensi" rows="2" class="{{ $inputClass }}" placeholder="Potensi yang dimiliki usaha">{{ old('survey.potensi_pengembangan', $surveyResult->potensi_pengembangan ?? '') }}</textarea>
                        </div>
                    </div>
                </section>

                {{-- 9. Catatan Petugas Lapangan --}}
                <section class="p-5 sm:p-6 space-y-2">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Catatan Petugas Lapangan</h3>
                    <textarea name="catatan_verifikasi" id="catatan_verifikasi" rows="3" placeholder="Tambahkan catatan hasil verifikasi lapangan langsung bersama pemilik usaha..." class="{{ $inputClass }}">{{ old('catatan_verifikasi', $umkm->catatan_verifikasi) }}</textarea>
                    @error('catatan_verifikasi') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
                </section>

                {{-- 10. Status Pemutakhiran Data (di paling bawah) --}}
                <section class="p-6 sm:p-8 space-y-5">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Status Pemutakhiran Data</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Tandai selesai untuk menghilangkan status "Belum Update", atau simpan sebagai draf.</p>
                    </div>

                    <input type="hidden" name="action" id="form-action" value="{{ $isSudahSurvey ? 'complete' : 'save' }}">

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <!-- Option 1: Data Sudah Lengkap (Selesai Update) -->
                        <label id="card-status-selesai" data-active="{{ $isSudahSurvey ? '1' : '0' }}" class="relative flex cursor-pointer items-center justify-between rounded-2xl border p-4 transition-all">
                            <div class="flex items-center gap-3">
                                <input type="radio" name="status_survey" value="sudah_survey" class="sr-only" {{ $isSudahSurvey ? 'checked' : '' }}>
                                <div class="icon-wrap flex h-9 w-9 shrink-0 items-center justify-center rounded-full {{ $isSudahSurvey ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500' }}">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="card-title text-sm font-bold {{ $isSudahSurvey ? 'text-white' : 'text-slate-800' }}">Data Sudah Lengkap (Selesai Update)</div>
                                    <div class="card-desc text-xs {{ $isSudahSurvey ? 'text-emerald-100' : 'text-slate-500' }}">Status UMKM terverifikasi bersih tanpa keterangan belum update</div>
                                </div>
                            </div>
                            <div class="check-indicator {{ $isSudahSurvey ? 'block' : 'hidden' }}">
                                <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                        </label>

                        <!-- Option 2: Simpan Sebagai Belum Update -->
                        <label id="card-status-belum" data-active="{{ ! $isSudahSurvey ? '1' : '0' }}" class="relative flex cursor-pointer items-center justify-between rounded-2xl border p-4 transition-all">
                            <div class="flex items-center gap-3">
                                <input type="radio" name="status_survey" value="belum_survey" class="sr-only" {{ ! $isSudahSurvey ? 'checked' : '' }}>
                                <div class="icon-wrap flex h-9 w-9 shrink-0 items-center justify-center rounded-full {{ ! $isSudahSurvey ? 'bg-white/20 text-white' : 'bg-amber-100 text-amber-600' }}">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="card-title text-sm font-bold {{ ! $isSudahSurvey ? 'text-white' : 'text-slate-800' }}">Simpan Sebagai Belum Update</div>
                                    <div class="card-desc text-xs {{ ! $isSudahSurvey ? 'text-amber-100' : 'text-slate-500' }}">Akan tetap menampilkan label "Belum Update"</div>
                                </div>
                            </div>
                            <div class="check-indicator {{ ! $isSudahSurvey ? 'block' : 'hidden' }}">
                                <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                        </label>
                    </div>

                    @if ($umkm->status_survey === 'sudah_survey')
                        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-xs text-emerald-800 flex items-center gap-2">
                            <span>✅</span>
                            <span>Sudah diverifikasi oleh <strong>{{ $umkm->verified_by_name ?? Auth::user()->fullname }}</strong> pada {{ $umkm->verified_at ?? '-' }}</span>
                        </div>
                    @endif

                    <dl class="grid grid-cols-1 gap-3 rounded-2xl bg-slate-50/70 p-4 text-xs text-slate-500 sm:grid-cols-2">
                        <div>
                            <dt class="text-slate-500">Terakhir diperbarui</dt>
                            <dd class="mt-1 font-semibold text-slate-800">{{ $umkm->updated_at ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">Verifikasi terakhir</dt>
                            <dd class="mt-1 font-semibold text-slate-800">{{ $umkm->verified_at ? $umkm->verified_at.' / '.($umkm->verified_by_name ?? '-') : '- / -' }}</dd>
                        </div>
                    </dl>
                    @error('status_survey') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
                </section>

                {{-- Footer Action Buttons --}}
                <div class="flex items-center justify-end gap-3 p-6 sm:p-8 bg-white border-t border-slate-100">
                    <a href="{{ route('surveyor.dashboard') }}" class="rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-center text-sm font-medium text-slate-700 hover:bg-slate-50 transition shadow-xs">Batal</a>
                    <button type="submit" class="rounded-xl bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white shadow-md hover:bg-indigo-700 active:bg-indigo-800 transition cursor-pointer">Simpan Pemutakhiran Data</button>
                </div>
            </form>
        </div>
    </main>

    @include('_footer')

    <script>
        // === Data wilayah (kecamatan → kelurahan) ===
        const wilayahData = @json($wilayahData);

        function updateKelurahan(type) {
            const kecEl = document.getElementById(`kecamatan_${type}`);
            const kelSelect = document.getElementById(`kelurahan_${type}`);
            if (!kecEl || !kelSelect) return;
            const kec = kecEl.value;
            kelSelect.innerHTML = '<option value="">-- Pilih Kelurahan --</option>';
            (wilayahData[kec] || []).forEach(k => {
                const o = document.createElement('option');
                o.value = o.textContent = k;
                kelSelect.appendChild(o);
            });
        }

        // === Status operasional UI toggle ===
        document.querySelectorAll('input[name="status_usaha"]').forEach(radio => {
            radio.addEventListener('change', () => {
                document.querySelectorAll('.status-btn').forEach(btn => {
                    const r = btn.querySelector('input');
                    if (r.checked) {
                        if (r.value === 'aktif') {
                            btn.classList.add('border-emerald-600', 'bg-emerald-50', 'text-emerald-800');
                            btn.classList.remove('border-slate-200', 'text-slate-600');
                        } else {
                            btn.classList.add('border-rose-600', 'bg-rose-50', 'text-rose-800');
                            btn.classList.remove('border-slate-200', 'text-slate-600');
                        }
                    } else {
                        btn.classList.remove('border-emerald-600', 'bg-emerald-50', 'text-emerald-800', 'border-rose-600', 'bg-rose-50', 'text-rose-800');
                        btn.classList.add('border-slate-200', 'text-slate-600');
                    }
                });
            });
        });

        // === Toggle alamat usaha sama dengan KTP ===
        const sameCheckbox = document.getElementById('is_alamat_usaha_sama_ktp');
        const usahaFields = document.getElementById('alamat-usaha-fields');
        function syncAlamat() {
            if (!sameCheckbox || !usahaFields) return;
            const same = sameCheckbox.checked;
            usahaFields.classList.toggle('hidden', same);
            usahaFields.querySelectorAll('input,textarea,select').forEach(f => { f.disabled = same; });
            const kecKtp = document.getElementById('kecamatan_ktp');
            if (kecKtp) kecKtp.required = same;
            const kotaKtp = document.getElementById('kota_ktp');
            if (kotaKtp) kotaKtp.required = same;
        }
        if (sameCheckbox) {
            sameCheckbox.addEventListener('change', syncAlamat);
            syncAlamat();
        }

        // === Toggle status pemutakhiran data ===
        const cardSelesai = document.getElementById('card-status-selesai');
        const cardBelum = document.getElementById('card-status-belum');
        const formAction = document.getElementById('form-action');

        function setStatusSurveyUI(isSelesai) {
            if (formAction) formAction.value = isSelesai ? 'complete' : 'save';
            cardSelesai?.setAttribute('data-active', isSelesai ? '1' : '0');
            cardBelum?.setAttribute('data-active', isSelesai ? '0' : '1');
            cardSelesai?.querySelector('.check-indicator')?.classList.toggle('hidden', !isSelesai);
            cardBelum?.querySelector('.check-indicator')?.classList.toggle('hidden', isSelesai);
        }

        document.querySelectorAll('input[name="status_survey"]').forEach(r => {
            r.addEventListener('change', () => {
                setStatusSurveyUI(r.value === 'sudah_survey');
            });
        });

        // === Foto Usaha Handling (Galeri + Kamera + Kompresi) ===
        const inputGaleri = document.getElementById('foto_galeri_input');
        const inputKamera = document.getElementById('foto_kamera_input');
        const btnGaleri = document.getElementById('btn-upload-galeri');
        const btnKamera = document.getElementById('btn-upload-kamera');
        const btnHapusFoto = document.getElementById('btn-hapus-foto');
        const fotoTa = document.getElementById('foto_usaha_url');
        const fotoPreview = document.getElementById('foto-preview');
        const fotoWrapper = document.getElementById('foto-preview-wrapper');
        const fotoEmpty = document.getElementById('foto-empty');
        const fotoBadge = document.getElementById('foto-badge');
        const fotoSizeBadge = document.getElementById('foto-size-badge');
        const fotoLoading = document.getElementById('foto-loading');

        btnGaleri?.addEventListener('click', () => inputGaleri?.click());
        btnKamera?.addEventListener('click', () => inputKamera?.click());

        function handleImageFile(file, sourceName) {
            if (!file) return;
            if (!file.type.startsWith('image/')) {
                alert('File yang dipilih harus berupa file gambar (JPG, PNG, WEBP, dll).');
                return;
            }

            if (fotoLoading) fotoLoading.classList.remove('hidden');

            const reader = new FileReader();
            reader.onload = function(e) {
                const img = new Image();
                img.onload = function() {
                    // Resize ke max 1280px menjaga rasio aspek agar ringan saat dikirim lewat jaringan seluler
                    const maxDim = 1280;
                    let w = img.width;
                    let h = img.height;
                    if (w > maxDim || h > maxDim) {
                        if (w > h) {
                            h = Math.round((h * maxDim) / w);
                            w = maxDim;
                        } else {
                            w = Math.round((w * maxDim) / h);
                            h = maxDim;
                        }
                    }

                    const canvas = document.createElement('canvas');
                    canvas.width = w;
                    canvas.height = h;
                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(img, 0, 0, w, h);

                    // Kompresi JPEG kualitas 0.82
                    const compressedB64 = canvas.toDataURL('image/jpeg', 0.82);
                    applyFoto(compressedB64, sourceName);
                    if (fotoLoading) fotoLoading.classList.add('hidden');
                };

                img.onerror = function() {
                    // Fallback jika canvas gagal
                    applyFoto(e.target.result, sourceName);
                    if (fotoLoading) fotoLoading.classList.add('hidden');
                };

                img.src = e.target.result;
            };

            reader.readAsDataURL(file);
        }

        function applyFoto(dataUri, sourceName) {
            if (fotoTa) fotoTa.value = dataUri;
            if (fotoPreview) fotoPreview.src = dataUri;
            if (fotoWrapper) fotoWrapper.classList.remove('hidden');
            if (fotoEmpty) fotoEmpty.classList.add('hidden');
            if (btnHapusFoto) btnHapusFoto.classList.remove('hidden');

            if (fotoBadge) {
                fotoBadge.textContent = sourceName || 'Base64 Data';
            }

            if (fotoSizeBadge && dataUri.startsWith('data:image')) {
                const approxKb = Math.round(dataUri.length * 3 / 4 / 1024);
                fotoSizeBadge.textContent = approxKb + ' KB';
                fotoSizeBadge.classList.remove('hidden');
            }
        }

        inputGaleri?.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                handleImageFile(this.files[0], 'Dari Galeri');
            }
        });

        inputKamera?.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                handleImageFile(this.files[0], 'Dari Kamera');
            }
        });

        btnHapusFoto?.addEventListener('click', function() {
            if (fotoTa) fotoTa.value = '';
            if (fotoPreview) fotoPreview.src = '';
            if (fotoWrapper) fotoWrapper.classList.add('hidden');
            if (fotoEmpty) fotoEmpty.classList.remove('hidden');
            if (btnHapusFoto) btnHapusFoto.classList.add('hidden');
            if (fotoSizeBadge) fotoSizeBadge.classList.add('hidden');
            if (inputGaleri) inputGaleri.value = '';
            if (inputKamera) inputKamera.value = '';
        });

        // Sinkronisasi jika surveyor mengedit URL/Base64 manual di textarea
        fotoTa?.addEventListener('input', function() {
            const val = this.value.trim();
            if (val) {
                applyFoto(val, val.startsWith('data:image') ? 'Base64 Data' : 'URL Foto');
            } else {
                if (fotoWrapper) fotoWrapper.classList.add('hidden');
                if (fotoEmpty) fotoEmpty.classList.remove('hidden');
                if (btnHapusFoto) btnHapusFoto.classList.add('hidden');
                if (fotoSizeBadge) fotoSizeBadge.classList.add('hidden');
            }
        });

        // === GPS & Maps preview ===
        const lokasiInput = document.getElementById('lokasi_gps');
        const mapsContainer = document.getElementById('maps-preview-container');
        const mapsIframe = document.getElementById('maps-iframe');
        const mapsLink = document.getElementById('maps-open-link');

        function updateMaps(val) {
            val = (val || '').trim();
            const coords = val.match(/^(-?\d+\.?\d*)\s*,\s*(-?\d+\.?\d*)$/);
            if (coords) {
                mapsIframe.src = `https://www.google.com/maps?q=${coords[1]},${coords[2]}&output=embed`;
                if (mapsLink) mapsLink.href = `https://www.google.com/maps?q=${coords[1]},${coords[2]}`;
                mapsContainer?.classList.remove('hidden');
            } else {
                mapsContainer?.classList.add('hidden');
            }
        }

        lokasiInput?.addEventListener('input', () => updateMaps(lokasiInput.value));

        document.getElementById('btn-get-location')?.addEventListener('click', function() {
            if (!navigator.geolocation) {
                alert('Browser Anda tidak mendukung geolokasi.');
                return;
            }
            this.textContent = '⏳';
            navigator.geolocation.getCurrentPosition(
                pos => {
                    const c = `${pos.coords.latitude.toFixed(6)},${pos.coords.longitude.toFixed(6)}`;
                    lokasiInput.value = c;
                    updateMaps(c);
                    this.textContent = '📍 GPS';
                },
                err => {
                    alert('Gagal mendeteksi lokasi: ' + err.message);
                    this.textContent = '📍 GPS';
                },
                { enableHighAccuracy: true, timeout: 10000 }
            );
        });

        document.getElementById('btn-copy-coords')?.addEventListener('click', () => {
            if (!lokasiInput?.value) return;
            navigator.clipboard.writeText(lokasiInput.value).then(() => {
                const btn = document.getElementById('btn-copy-coords');
                btn.textContent = '✅ Tersalin!';
                setTimeout(() => btn.textContent = '📋 Salin Koordinat', 2000);
            });
        });

        // === Legalitas dinamis ===
        let legalitasIdx = {{ $legalitasList->count() }};
        const inputCls = "w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2 text-xs focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500";
        const selectCls = inputCls + " cursor-pointer";
        const jenisOpts = ['NIB','PIRT','Halal','HAKI / Merek','IUMK','P-IRT','Sertifikat Lainnya']
            .map(j => `<option value="${j}">${j}</option>`).join('');

        document.getElementById('btn-tambah-legalitas')?.addEventListener('click', () => {
            document.getElementById('legalitas-empty')?.remove();
            const i = legalitasIdx++;
            const div = document.createElement('div');
            div.className = 'legalitas-item relative grid grid-cols-1 sm:grid-cols-2 gap-3 p-4 rounded-xl border border-slate-200 bg-slate-50';
            div.dataset.index = i;
            div.innerHTML = `
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 mb-1">Jenis Dokumen *</label>
                    <select name="legalitas[${i}][jenis]" class="${selectCls}">${jenisOpts}</select>
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 mb-1">Nomor Dokumen *</label>
                    <input type="text" name="legalitas[${i}][nomor]" class="${inputCls}" placeholder="Nomor izin/sertifikat" required>
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 mb-1">Tanggal Terbit</label>
                    <input type="date" name="legalitas[${i}][tanggal_terbit]" class="${inputCls}">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 mb-1">Catatan</label>
                    <input type="text" name="legalitas[${i}][catatan]" class="${inputCls}" placeholder="Opsional" maxlength="255">
                </div>
                <button type="button" onclick="removeLegalitas(this)" class="absolute top-2 right-2 text-slate-400 hover:text-red-600 text-xs p-1 cursor-pointer" title="Hapus">✕</button>
            `;
            document.getElementById('legalitas-container').appendChild(div);
        });

        function removeLegalitas(btn) {
            btn.closest('.legalitas-item').remove();
            const container = document.getElementById('legalitas-container');
            if (!container.querySelector('.legalitas-item')) {
                container.innerHTML = '<div id="legalitas-empty" class="p-6 text-center text-xs text-slate-400 border border-dashed border-slate-200 rounded-xl">Belum ada data dokumen legalitas. Klik tombol "+ Tambah Legalitas" di atas.</div>';
            }
        }

        // Init maps on load
        if (lokasiInput && lokasiInput.value) updateMaps(lokasiInput.value);
    </script>
</body>
</html>
