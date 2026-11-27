<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data UMKM - {{ $umkm->nama_usaha }} - Admin</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo_dinkop.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 antialiased font-sans">
@php
    $sameAddress = (bool) old('is_alamat_usaha_sama_ktp', $umkm->is_alamat_usaha_sama_ktp);

    $kategoriOptions = [
        'Kuliner (Makanan & Minuman)' => 'Kuliner (Makanan & Minuman)',
        'Fashion'                     => 'Fashion',
        'Craft'                       => 'Craft',
        'Jasa & Service'              => 'Jasa & Service',
        'Toko Kelontong'              => 'Toko Kelontong',
        'Toko Modern'                 => 'Toko Modern',
        'Toko Lainnya'                => 'Toko Lainnya',
    ];

    $wilayahData = [
        'GUNUNG ANYAR' => ['GUNUNG ANYAR','GUNUNG ANYAR TAMBAK','RUNGKUT MENANGGAL','RUNGKUT TENGAH'],
        'MULYOREJO'    => ['DUKUH SUTOREJO','KALIJUDAN','KALISARI','KEJAWAN PUTIH TAMBAK','MANYAR SABRANGAN','MULYOREJO'],
        'RUNGKUT'      => ['KALIRUNGKUT','KEDUNG BARUK','MEDOKAN AYU','PENJARINGAN SARI','RUNGKUT KIDUL','WONOREJO','WONOREJO RUNGKUT'],
        'SUKOLILO'     => ['SEMOLOWARU'],
        'WONOCOLO'     => ['BENDUL MERISI','JEMUR WONOSARI','MARGOREJO','SIDOSERMO','SIWALANKERTO'],
        'WONOKROMO'    => ['NGAGELREJO'],
    ];

    $inputClass  = 'w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2 text-xs sm:text-sm focus:border-blue-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition';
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

    $fotoVal    = old('foto_usaha_url', $umkm->foto_usaha_url ?? '');
    $isBase64   = $fotoVal && str_starts_with($fotoVal, 'data:image');
    $isUrlFoto  = $fotoVal && !$isBase64 && filter_var($fotoVal, FILTER_VALIDATE_URL);
    $hasFoto    = $isBase64 || $isUrlFoto;
@endphp

<div class="flex h-screen">
    @include('admin._sidebar')

    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        <header class="bg-white border-b border-slate-200 h-14 sm:h-16 flex items-center justify-between px-4 sm:px-8 shrink-0">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.umkm') }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    <span>Kembali</span>
                </a>
                <div>
                    <h1 class="text-sm sm:text-base font-black text-slate-900">Edit Data UMKM</h1>
                    <p class="text-[10px] sm:text-xs text-slate-400">ID: {{ $umkm->id }} &bull; {{ $umkm->nama_usaha }}</p>
                </div>
            </div>
            <a href="{{ route('admin.umkm.show', $umkm->id) }}"
               class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                <span>Lihat Detail</span>
            </a>
        </header>

        <main class="flex-1 px-4 sm:px-6 lg:px-8 py-4 sm:py-6 overflow-y-auto">
            <div class="max-w-4xl mx-auto bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden mb-8">
                <div class="bg-blue-600 p-5 sm:p-6 text-white">
                    <h2 class="text-lg sm:text-xl font-black">Formulir Pemutakhiran Data UMKM</h2>
                    <p class="text-xs text-blue-100 mt-1">Perbarui data usaha, pemilik, legalitas, atau tugaskan surveyor lapangan.</p>
                </div>

                <form action="{{ route('admin.umkm.update', $umkm->id) }}" method="POST" class="divide-y divide-slate-100">
                    @csrf
                    @method('PUT')

                    @if (session('error'))
                        <div class="m-5 p-4 rounded-xl border border-rose-200 bg-rose-50 text-xs text-rose-800 font-medium">
                            {{ session('error') }}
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
                    </section>

                    {{-- 2. Status Survey & Petugas Surveyor --}}
                    <section class="p-5 sm:p-6 space-y-4 bg-slate-50/50">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="status_survey" class="block text-xs font-bold text-slate-700 mb-1">Status Survey *</label>
                                <select name="status_survey" id="status_survey" class="{{ $selectClass }}">
                                    <option value="belum_survey" {{ old('status_survey', $umkm->status_survey) === 'belum_survey' ? 'selected' : '' }}>Belum Disurvei</option>
                                    <option value="proses" {{ old('status_survey', $umkm->status_survey) === 'proses' ? 'selected' : '' }}>Dalam Proses</option>
                                    <option value="sudah_survey" {{ old('status_survey', $umkm->status_survey) === 'sudah_survey' ? 'selected' : '' }}>Sudah Disurvei</option>
                                </select>
                            </div>
                            <div>
                                <label for="petugas_magang_id" class="block text-xs font-bold text-slate-700 mb-1">Petugas Surveyor Lapangan</label>
                                <select name="petugas_magang_id" id="petugas_magang_id" class="{{ $selectClass }}">
                                    <option value="">-- Tanpa Petugas --</option>
                                    @foreach($surveyors as $s)
                                        <option value="{{ $s->id }}" {{ (string)old('petugas_magang_id', $umkm->petugas_magang_id) === (string)$s->id ? 'selected' : '' }}>
                                            {{ $s->fullname ?? $s->username }} ({{ $s->username }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </section>

                    {{-- 3. Identitas Usaha --}}
                    <section class="p-5 sm:p-6 space-y-4">
                        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Identitas Usaha</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="sm:col-span-2">
                                <label for="nama_usaha" class="block text-xs font-semibold text-slate-600 mb-1">Nama Usaha / Merk Dagang *</label>
                                <input type="text" name="nama_usaha" id="nama_usaha" value="{{ old('nama_usaha', $umkm->nama_usaha) }}" class="{{ $inputClass }}" required>
                            </div>
                            <div>
                                <label for="jenis_produk" class="block text-xs font-semibold text-slate-600 mb-1">Jenis Produk / Komoditas *</label>
                                <input type="text" name="jenis_produk" id="jenis_produk" value="{{ old('jenis_produk', $umkm->jenis_produk) }}" class="{{ $inputClass }}" required>
                            </div>
                            <div>
                                <label for="kategori" class="block text-xs font-semibold text-slate-600 mb-1">Kategori Usaha *</label>
                                <select name="kategori" id="kategori" class="{{ $selectClass }}" required>
                                    @foreach($kategoriOptions as $val => $lbl)
                                        <option value="{{ $val }}" {{ old('kategori', $umkm->kategori) === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="tahun_berdiri" class="block text-xs font-semibold text-slate-600 mb-1">Tahun Berdiri</label>
                                <input type="number" name="tahun_berdiri" id="tahun_berdiri" min="1900" max="{{ date('Y') }}" value="{{ old('tahun_berdiri', $umkm->tahun_berdiri) }}" class="{{ $inputClass }}" placeholder="Contoh: 2020">
                            </div>
                            <div>
                                <label for="omset_bulanan" class="block text-xs font-semibold text-slate-600 mb-1">Omset Bulanan (Rp)</label>
                                <input type="text" name="omset_bulanan" id="omset_bulanan" value="{{ old('omset_bulanan', $umkm->omset_bulanan) }}" class="{{ $inputClass }}" placeholder="Contoh: 5000000">
                            </div>
                            <div>
                                <label for="jumlah_karyawan" class="block text-xs font-semibold text-slate-600 mb-1">Jumlah Karyawan</label>
                                <input type="text" name="jumlah_karyawan" id="jumlah_karyawan" value="{{ old('jumlah_karyawan', $umkm->jumlah_karyawan) }}" class="{{ $inputClass }}" placeholder="Contoh: 2">
                            </div>
                        </div>
                    </section>

                    {{-- 4. Identitas Pemilik --}}
                    <section class="p-5 sm:p-6 space-y-4">
                        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Identitas Pemilik</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="nama_pemilik" class="block text-xs font-semibold text-slate-600 mb-1">Nama Pemilik *</label>
                                <input type="text" name="nama_pemilik" id="nama_pemilik" value="{{ old('nama_pemilik', $umkm->nama_pemilik) }}" class="{{ $inputClass }}" required>
                            </div>
                            <div>
                                <label for="nik_pemilik" class="block text-xs font-semibold text-slate-600 mb-1">NIK Pemilik (16 Digit) *</label>
                                <input type="text" name="nik_pemilik" id="nik_pemilik" maxlength="16" value="{{ old('nik_pemilik', $umkm->nik_pemilik) }}" class="{{ $inputClass }}" required>
                            </div>
                            <div>
                                <label for="telepon" class="block text-xs font-semibold text-slate-600 mb-1">Nomor Telepon / WhatsApp</label>
                                <input type="text" name="telepon" id="telepon" value="{{ old('telepon', $umkm->telepon) }}" class="{{ $inputClass }}" placeholder="Contoh: 08123456789">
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
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label for="rt_ktp" class="block text-xs font-semibold text-slate-600 mb-1">RT</label>
                                    <input type="text" name="rt_ktp" id="rt_ktp" value="{{ old('rt_ktp', $umkm->rt_ktp) }}" class="{{ $inputClass }}">
                                </div>
                                <div>
                                    <label for="rw_ktp" class="block text-xs font-semibold text-slate-600 mb-1">RW</label>
                                    <input type="text" name="rw_ktp" id="rw_ktp" value="{{ old('rw_ktp', $umkm->rw_ktp) }}" class="{{ $inputClass }}">
                                </div>
                            </div>
                            <div>
                                <label for="kota_ktp" class="block text-xs font-semibold text-slate-600 mb-1">Kota / Kabupaten</label>
                                <input type="text" name="kota_ktp" id="kota_ktp" value="{{ old('kota_ktp', $umkm->kota_ktp ?? 'SURABAYA') }}" class="{{ $inputClass }}">
                            </div>
                            <div>
                                <label for="kecamatan_ktp" class="block text-xs font-semibold text-slate-600 mb-1">Kecamatan (KTP)</label>
                                <input type="text" name="kecamatan_ktp" id="kecamatan_ktp" value="{{ old('kecamatan_ktp', $umkm->kecamatan_ktp) }}" class="{{ $inputClass }}">
                            </div>
                            <div>
                                <label for="kelurahan_ktp" class="block text-xs font-semibold text-slate-600 mb-1">Kelurahan (KTP)</label>
                                <input type="text" name="kelurahan_ktp" id="kelurahan_ktp" value="{{ old('kelurahan_ktp', $umkm->kelurahan_ktp) }}" class="{{ $inputClass }}">
                            </div>
                        </div>
                    </section>

                    {{-- 6. Alamat Lokasi Usaha --}}
                    <section class="p-5 sm:p-6 space-y-4">
                        <div class="flex items-center justify-between">
                            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Alamat Lokasi Usaha</h3>
                            <label class="inline-flex items-center gap-2 cursor-pointer text-xs font-bold text-blue-600">
                                <input type="checkbox" name="is_alamat_usaha_sama_ktp" id="is_alamat_usaha_sama_ktp" value="1" {{ $sameAddress ? 'checked' : '' }} class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                <span>Alamat usaha sama dengan alamat KTP</span>
                            </label>
                        </div>

                        <div id="alamat-usaha-fields" class="grid grid-cols-1 sm:grid-cols-2 gap-4 {{ $sameAddress ? 'hidden' : '' }}">
                            <div class="sm:col-span-2">
                                <label for="alamat_usaha" class="block text-xs font-semibold text-slate-600 mb-1">Alamat Jalan Tempat Usaha *</label>
                                <textarea name="alamat_usaha" id="alamat_usaha" rows="2" class="{{ $inputClass }}">{{ old('alamat_usaha', $umkm->alamat_usaha) }}</textarea>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label for="rt_usaha" class="block text-xs font-semibold text-slate-600 mb-1">RT</label>
                                    <input type="text" name="rt_usaha" id="rt_usaha" value="{{ old('rt_usaha', $umkm->rt_usaha) }}" class="{{ $inputClass }}">
                                </div>
                                <div>
                                    <label for="rw_usaha" class="block text-xs font-semibold text-slate-600 mb-1">RW</label>
                                    <input type="text" name="rw_usaha" id="rw_usaha" value="{{ old('rw_usaha', $umkm->rw_usaha) }}" class="{{ $inputClass }}">
                                </div>
                            </div>
                            <div>
                                <label for="kota_usaha" class="block text-xs font-semibold text-slate-600 mb-1">Kota / Kabupaten</label>
                                <input type="text" name="kota_usaha" id="kota_usaha" value="{{ old('kota_usaha', $umkm->kota_usaha ?? 'SURABAYA') }}" class="{{ $inputClass }}">
                            </div>
                            <div>
                                <label for="kecamatan_usaha" class="block text-xs font-semibold text-slate-600 mb-1">Kecamatan (Usaha)</label>
                                <input type="text" name="kecamatan_usaha" id="kecamatan_usaha" value="{{ old('kecamatan_usaha', $umkm->kecamatan_usaha) }}" class="{{ $inputClass }}">
                            </div>
                            <div>
                                <label for="kelurahan_usaha" class="block text-xs font-semibold text-slate-600 mb-1">Kelurahan (Usaha)</label>
                                <input type="text" name="kelurahan_usaha" id="kelurahan_usaha" value="{{ old('kelurahan_usaha', $umkm->kelurahan_usaha) }}" class="{{ $inputClass }}">
                            </div>
                        </div>

                        {{-- Lokasi GPS --}}
                        <div class="mt-4 pt-4 border-t border-slate-100">
                            <label for="lokasi_gps" class="block text-xs font-semibold text-slate-600 mb-1">Koordinat GPS Lokasi Usaha</label>
                            <div class="flex gap-2">
                                <input type="text" name="lokasi_gps" id="lokasi_gps" value="{{ old('lokasi_gps', $umkm->lokasi_gps) }}" placeholder="-7.2575, 112.7521" class="{{ $inputClass }} font-mono">
                                <button type="button" id="btn-get-location" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-xs font-bold text-slate-700 shrink-0 transition" title="Deteksi Lokasi">📍 GPS</button>
                            </div>
                            <div id="maps-preview-container" class="mt-3 rounded-xl overflow-hidden border border-slate-200 {{ $isCoords ? '' : 'hidden' }}">
                                <iframe id="maps-iframe" src="{{ $mapsEmbedUrl }}" width="100%" height="180" class="border-0"></iframe>
                            </div>
                        </div>

                        {{-- Foto Usaha / Dokumentasi --}}
                        <div class="mt-5 pt-5 border-t border-slate-100 space-y-3">
                            <div class="flex items-center justify-between">
                                <label class="block text-xs font-semibold text-slate-700">Foto Dokumentasi Tempat Usaha</label>
                                <span class="text-[10px] text-slate-400 font-medium">Bisa dari Galeri / File atau Kamera</span>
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
                                    <span id="foto-size-badge" class="hidden rounded-lg bg-blue-600/90 backdrop-blur-xs px-2 py-0.5 text-[10px] font-bold text-white shadow-xs"></span>
                                </div>
                            </div>

                            {{-- Empty Placeholder / Dropzone --}}
                            <div id="foto-empty" class="{{ $hasFoto ? 'hidden' : '' }} flex flex-col items-center justify-center gap-2 rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/70 p-6 text-slate-400 max-w-md transition hover:border-blue-300 hover:bg-blue-50/20">
                                <div class="w-12 h-12 rounded-2xl bg-slate-100 flex items-center justify-center text-slate-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <div class="text-center">
                                    <p class="text-xs font-semibold text-slate-600">Belum ada foto usaha</p>
                                    <p class="text-[11px] text-slate-400 mt-0.5">Pilih foto dari Galeri / File atau gunakan Kamera langsung</p>
                                </div>
                            </div>

                            {{-- Processing Loading Indicator --}}
                            <div id="foto-loading" class="hidden flex items-center gap-2 p-3 rounded-xl bg-blue-50 border border-blue-200 text-xs font-semibold text-blue-800 max-w-md">
                                <svg class="animate-spin h-4 w-4 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                </svg>
                                <span>Memproses & mengoptimasi foto...</span>
                            </div>

                            {{-- Action Buttons --}}
                            <div class="flex flex-wrap items-center gap-2 max-w-md">
                                <button type="button" id="btn-upload-galeri"
                                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white text-xs font-bold transition shadow-xs cursor-pointer">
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
                    </section>

                    {{-- 7. Legalitas Usaha --}}
                    <section class="p-5 sm:p-6 space-y-4">
                        <div class="flex items-center justify-between">
                            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Legalitas Dokumen Usaha</h3>
                            <button type="button" id="btn-tambah-legalitas" class="px-3 py-1.5 rounded-xl bg-blue-50 text-blue-700 hover:bg-blue-100 text-xs font-bold transition">
                                + Tambah Legalitas
                            </button>
                        </div>
                        <div id="legalitas-container" class="space-y-3">
                            @forelse($legalitasList as $idx => $leg)
                                <div class="legalitas-item relative grid grid-cols-1 sm:grid-cols-2 gap-3 p-4 rounded-xl border border-slate-200 bg-slate-50">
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
                                        <input type="text" name="legalitas[{{ $idx }}][nomor]" value="{{ $leg->nomor }}" class="{{ $inputClass }}" required>
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-500 mb-1">Tanggal Terbit</label>
                                        <input type="date" name="legalitas[{{ $idx }}][tanggal_terbit]" value="{{ $leg->tanggal_terbit }}" class="{{ $inputClass }}">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-500 mb-1">Catatan</label>
                                        <input type="text" name="legalitas[{{ $idx }}][catatan]" value="{{ $leg->catatan }}" class="{{ $inputClass }}">
                                    </div>
                                    <button type="button" onclick="removeLegalitas(this)" class="absolute top-2 right-2 text-slate-400 hover:text-red-600 text-xs p-1" title="Hapus">✕</button>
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
                                    <input type="checkbox" name="survey[{{ $field }}]" value="1" {{ $isChecked ? 'checked' : '' }} class="rounded text-blue-600 focus:ring-blue-500">
                                    <span>{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4 pt-4 border-t border-slate-100">
                            <div>
                                <label for="survey_sistem_pembukuan" class="block text-xs font-semibold text-slate-600 mb-1">Sistem Pembukuan</label>
                                <select name="survey[sistem_pembukuan]" id="survey_sistem_pembukuan" class="{{ $selectClass }}">
                                    @php $currentPembukuan = old('survey.sistem_pembukuan', $surveyResult->sistem_pembukuan ?? 'Manual Buku'); @endphp
                                    <option value="Manual Buku" {{ $currentPembukuan === 'Manual Buku' ? 'selected' : '' }}>Manual Buku</option>
                                    <option value="Excel/Spreadsheet" {{ $currentPembukuan === 'Excel/Spreadsheet' ? 'selected' : '' }}>Excel/Spreadsheet</option>
                                    <option value="Aplikasi Digital" {{ $currentPembukuan === 'Aplikasi Digital' ? 'selected' : '' }}>Aplikasi Digital</option>
                                    <option value="Belum Ada Pembukuan" {{ $currentPembukuan === 'Belum Ada Pembukuan' ? 'selected' : '' }}>Belum Ada Pembukuan</option>
                                </select>
                            </div>
                            <div>
                                <label for="survey_kebutuhan" class="block text-xs font-semibold text-slate-600 mb-1">Kebutuhan Pendampingan</label>
                                <input type="text" name="survey[kebutuhan_pendampingan]" id="survey_kebutuhan" value="{{ old('survey.kebutuhan_pendampingan', $surveyResult->kebutuhan_pendampingan ?? '') }}" class="{{ $inputClass }}">
                            </div>
                            <div class="sm:col-span-2">
                                <label for="survey_kendala" class="block text-xs font-semibold text-slate-600 mb-1">Kendala Utama Usaha</label>
                                <textarea name="survey[kendala_utama]" id="survey_kendala" rows="2" class="{{ $inputClass }}">{{ old('survey.kendala_utama', $surveyResult->kendala_utama ?? '') }}</textarea>
                            </div>
                        </div>
                    </section>

                    {{-- 9. Catatan Verifikasi --}}
                    <section class="p-5 sm:p-6 space-y-2">
                        <label for="catatan_verifikasi" class="block text-xs font-bold text-slate-700">Catatan Verifikasi Admin</label>
                        <textarea name="catatan_verifikasi" id="catatan_verifikasi" rows="3" placeholder="Tambahkan catatan hasil monitoring atau validasi lapangan..." class="{{ $inputClass }}">{{ old('catatan_verifikasi', $umkm->catatan_verifikasi) }}</textarea>
                    </section>

                    {{-- Footer Action Buttons --}}
                    <div class="p-5 sm:p-6 bg-slate-50 flex flex-wrap items-center justify-between gap-3">
                        <a href="{{ route('admin.umkm') }}" class="px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-bold text-slate-600 hover:bg-slate-100 transition">
                            Batal
                        </a>
                        <div class="flex items-center gap-2">
                            <button type="submit" name="action" value="save"
                                    class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white text-xs font-bold shadow-xs transition hover:shadow cursor-pointer">
                                Simpan Perubahan
                            </button>
                            <button type="submit" name="action" value="complete"
                                    class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white text-xs font-bold shadow-xs transition hover:shadow cursor-pointer">
                                Simpan & Selesaikan Verifikasi
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </main>

        @include('_footer')
    </div>
</div>

<script>
    // Status operasional UI toggle
    document.querySelectorAll('input[name="status_usaha"]').forEach(radio => {
        radio.addEventListener('change', () => {
            document.querySelectorAll('.status-btn').forEach(btn => {
                const r = btn.querySelector('input');
                if (r.checked) {
                    btn.classList.add('border-emerald-600', 'bg-emerald-50', 'text-emerald-800');
                    btn.classList.remove('border-slate-200', 'text-slate-600');
                } else {
                    btn.classList.remove('border-emerald-600', 'bg-emerald-50', 'text-emerald-800');
                    btn.classList.add('border-slate-200', 'text-slate-600');
                }
            });
        });
    });

    // Toggle alamat usaha sama dengan KTP
    const sameCheckbox = document.getElementById('is_alamat_usaha_sama_ktp');
    const usahaFields = document.getElementById('alamat-usaha-fields');
    sameCheckbox.addEventListener('change', () => {
        if (sameCheckbox.checked) {
            usahaFields.classList.add('hidden');
        } else {
            usahaFields.classList.remove('hidden');
        }
    });

    // GPS & Maps preview
    const lokasiInput = document.getElementById('lokasi_gps');
    const mapsContainer = document.getElementById('maps-preview-container');
    const mapsIframe = document.getElementById('maps-iframe');

    function updateMaps(val) {
        val = (val || '').trim();
        const coords = val.match(/^(-?\d+\.?\d*)\s*,\s*(-?\d+\.?\d*)$/);
        if (coords) {
            mapsIframe.src = `https://www.google.com/maps?q=${coords[1]},${coords[2]}&output=embed`;
            mapsContainer.classList.remove('hidden');
        } else {
            mapsContainer.classList.add('hidden');
        }
    }

    lokasiInput.addEventListener('input', () => updateMaps(lokasiInput.value));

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

    // Legalitas dinamis
    let legalitasIdx = {{ $legalitasList->count() }};
    const inputCls = "w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2 text-xs focus:border-blue-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500";
    const selectCls = inputCls + " cursor-pointer";
    const jenisOpts = ['NIB','PIRT','Halal','HAKI / Merek','IUMK','P-IRT','Sertifikat Lainnya']
        .map(j => `<option value="${j}">${j}</option>`).join('');

    document.getElementById('btn-tambah-legalitas').addEventListener('click', () => {
        document.getElementById('legalitas-empty')?.remove();
        const i = legalitasIdx++;
        const div = document.createElement('div');
        div.className = 'legalitas-item relative grid grid-cols-1 sm:grid-cols-2 gap-3 p-4 rounded-xl border border-slate-200 bg-slate-50';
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
            <button type="button" onclick="removeLegalitas(this)" class="absolute top-2 right-2 text-slate-400 hover:text-red-600 text-xs p-1" title="Hapus">✕</button>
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

                const compressedB64 = canvas.toDataURL('image/jpeg', 0.82);
                applyFoto(compressedB64, sourceName);
                if (fotoLoading) fotoLoading.classList.add('hidden');
            };

            img.onerror = function() {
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
</script>
</body>
</html>
