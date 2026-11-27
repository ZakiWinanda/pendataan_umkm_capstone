<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail UMKM - {{ $umkm->nama_usaha }} - Admin</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo_dinkop.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 antialiased font-sans">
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
                    <h1 class="text-sm sm:text-base font-black text-slate-900">Detail Data UMKM</h1>
                    <p class="text-[10px] sm:text-xs text-slate-400">ID: {{ $umkm->id }} &bull; {{ $umkm->nama_usaha }}</p>
                </div>
            </div>
            <a href="{{ route('admin.umkm.edit', $umkm->id) }}"
               class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white text-xs font-bold px-3.5 sm:px-4 py-2 rounded-xl shadow-xs transition hover:shadow">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                <span>Edit Data</span>
            </a>
        </header>

        <main class="flex-1 px-4 sm:px-6 lg:px-8 py-4 sm:py-6 overflow-y-auto space-y-4 sm:space-y-5">
            {{-- Header Summary Card --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 sm:p-6">
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">ID: {{ $umkm->id }}</span>
                            @if(!empty($umkm->batch_id))
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-slate-100 text-slate-600">{{ $umkm->batch_id }}</span>
                            @endif
                        </div>
                        <h2 class="text-xl sm:text-2xl font-black text-slate-900">{{ $umkm->nama_usaha }}</h2>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1">Pemilik: <span class="font-bold text-slate-700">{{ $umkm->nama_pemilik }}</span></p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-100 uppercase">
                            {{ $umkm->kategori }}
                        </span>
                        @php
                            $statusMap = [
                                'belum_survey' => ['label'=>'Belum Disurvei', 'class'=>'bg-amber-50 text-amber-700 border-amber-200'],
                                'proses'       => ['label'=>'Dalam Proses',   'class'=>'bg-blue-50 text-blue-700 border-blue-200'],
                                'sudah_survey' => ['label'=>'Sudah Disurvei', 'class'=>'bg-emerald-50 text-emerald-700 border-emerald-200']
                            ];
                            $s = $statusMap[$umkm->status_survey] ?? ['label'=>$umkm->status_survey, 'class'=>'bg-slate-100 text-slate-700 border-slate-200'];
                        @endphp
                        <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $s['class'] }}">
                            {{ $s['label'] }}
                        </span>
                        <span class="px-3 py-1 rounded-full text-xs font-bold {{ $umkm->status_usaha === 'aktif' ? 'bg-slate-100 text-slate-700 border border-slate-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                            {{ $umkm->status_usaha === 'aktif' ? 'Usaha Aktif' : 'Tutup Permanen' }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Grid Detail Data --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-5">
                {{-- Identitas Usaha --}}
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 sm:p-6">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        Identitas Usaha
                    </h3>
                    @php
                        $omsetFormatted = is_numeric($umkm->omset_bulanan) && (float)$umkm->omset_bulanan > 0
                            ? 'Rp ' . number_format((float)$umkm->omset_bulanan, 0, ',', '.')
                            : ($umkm->omset_bulanan ?: '-');
                        $usahaRows = [
                            'Nama Usaha / Merk' => $umkm->nama_usaha,
                            'Jenis Produk / Komoditas' => $umkm->jenis_produk,
                            'Kategori' => $umkm->kategori,
                            'Tahun Berdiri' => $umkm->tahun_berdiri ?? '-',
                            'Omset Bulanan' => $omsetFormatted,
                            'Jumlah Karyawan' => $umkm->jumlah_karyawan ? $umkm->jumlah_karyawan . ' Orang' : '-',
                        ];
                    @endphp
                    <div class="divide-y divide-slate-100">
                        @foreach($usahaRows as $label => $value)
                            <div class="flex justify-between gap-4 py-2.5 text-xs">
                                <span class="text-slate-400 font-medium shrink-0">{{ $label }}</span>
                                <span class="text-slate-800 font-semibold text-right">{{ $value ?: '-' }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Identitas Pemilik & Surveyor --}}
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 sm:p-6">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        Identitas Pemilik & Surveyor
                    </h3>
                    @php
                        $pemilikRows = [
                            'Nama Pemilik' => $umkm->nama_pemilik,
                            'NIK (16 Digit)' => $umkm->nik_pemilik,
                            'Telepon / WhatsApp' => $umkm->telepon ?? '-',
                            'Petugas Surveyor' => $umkm->petugas_magang_name ?? '-',
                            'NIM/ID Petugas' => $umkm->petugas_magang_nim ?? $umkm->petugas_magang_id ?? '-',
                        ];
                    @endphp
                    <div class="divide-y divide-slate-100">
                        @foreach($pemilikRows as $label => $value)
                            <div class="flex justify-between gap-4 py-2.5 text-xs">
                                <span class="text-slate-400 font-medium shrink-0">{{ $label }}</span>
                                <span class="text-slate-800 font-semibold text-right">{{ $value ?: '-' }}</span>
                            </div>
                        @endforeach
                    </div>
                    @if($umkm->verified_at)
                        <div class="mt-3 pt-3 border-t border-slate-100 bg-emerald-50/60 rounded-xl p-3">
                            <p class="text-[10px] text-emerald-700 font-bold uppercase tracking-wider">Verifikasi Selesai</p>
                            <p class="text-xs font-semibold text-emerald-900 mt-0.5">
                                Diverifikasi oleh <strong>{{ $umkm->verified_by_name ?? 'Petugas' }}</strong>
                                pada {{ \Carbon\Carbon::parse($umkm->verified_at)->format('d/m/Y H:i') }} WIB
                            </p>
                        </div>
                    @endif
                </div>

                {{-- Alamat Domisili KTP --}}
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 sm:p-6">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        Alamat Domisili KTP
                    </h3>
                    @php
                        $ktpRows = [
                            'Jalan / Alamat KTP' => $umkm->alamat_ktp,
                            'RT / RW' => ($umkm->rt_ktp || $umkm->rw_ktp) ? ($umkm->rt_ktp ?? '-').' / '.($umkm->rw_ktp ?? '-') : '-',
                            'Kelurahan' => $umkm->kelurahan_ktp ?? '-',
                            'Kecamatan' => $umkm->kecamatan_ktp ?? '-',
                            'Kota / Kabupaten' => $umkm->kota_ktp ?? '-',
                        ];
                    @endphp
                    <div class="divide-y divide-slate-100">
                        @foreach($ktpRows as $label => $value)
                            <div class="flex justify-between gap-4 py-2.5 text-xs">
                                <span class="text-slate-400 font-medium shrink-0">{{ $label }}</span>
                                <span class="text-slate-800 font-semibold text-right">{{ $value ?: '-' }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Alamat Lokasi Usaha --}}
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 sm:p-6">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        Alamat Lokasi Usaha
                    </h3>
                    @if($umkm->is_alamat_usaha_sama_ktp)
                        <div class="mb-3 px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 text-xs font-semibold inline-block">
                            &check; Alamat usaha sama dengan alamat KTP
                        </div>
                    @endif
                    @php
                        $usahaLocRows = [
                            'Jalan / Alamat Usaha' => $umkm->alamat_usaha,
                            'RT / RW' => ($umkm->rt_usaha || $umkm->rw_usaha) ? ($umkm->rt_usaha ?? '-').' / '.($umkm->rw_usaha ?? '-') : '-',
                            'Kelurahan' => $umkm->kelurahan_usaha ?? '-',
                            'Kecamatan' => $umkm->kecamatan_usaha ?? '-',
                            'Kota / Kabupaten' => $umkm->kota_usaha ?? '-',
                            'Lokasi GPS' => $umkm->lokasi_gps ?? '-',
                        ];
                    @endphp
                    <div class="divide-y divide-slate-100">
                        @foreach($usahaLocRows as $label => $value)
                            <div class="flex justify-between gap-4 py-2.5 text-xs">
                                <span class="text-slate-400 font-medium shrink-0">{{ $label }}</span>
                                <span class="text-slate-800 font-semibold text-right">{{ $value ?: '-' }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Foto Usaha --}}
                @if(!empty($umkm->foto_usaha_url))
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 sm:p-6 lg:col-span-2">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3 flex items-center gap-2">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Foto Dokumentasi Usaha
                    </h3>
                    <div class="max-w-md overflow-hidden rounded-xl border border-slate-200 bg-slate-50">
                        <img src="{{ $umkm->foto_usaha_url }}" alt="Foto Usaha {{ $umkm->nama_usaha }}" class="w-full max-h-72 object-contain"
                             onerror="this.closest('div').innerHTML='<p class=\'p-4 text-xs text-slate-500\'>Gambar tidak dapat ditampilkan.</p>'">
                    </div>
                </div>
                @endif
            </div>

            {{-- Legalitas Usaha --}}
            @if($legalitas->isNotEmpty())
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 sm:p-6">
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4 flex items-center gap-2">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Legalitas Usaha
                </h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left">
                        <thead class="bg-slate-50 text-[10px] text-slate-400 uppercase tracking-wider">
                            <tr>
                                <th class="px-4 py-2.5 font-bold">Jenis</th>
                                <th class="px-4 py-2.5 font-bold">Nomor</th>
                                <th class="px-4 py-2.5 font-bold">Tanggal Terbit</th>
                                <th class="px-4 py-2.5 font-bold">Catatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($legalitas as $leg)
                            <tr>
                                <td class="px-4 py-3 font-bold text-indigo-700">{{ $leg->jenis }}</td>
                                <td class="px-4 py-3 font-mono font-semibold">{{ $leg->nomor }}</td>
                                <td class="px-4 py-3 text-slate-500">{{ $leg->tanggal_terbit ? \Carbon\Carbon::parse($leg->tanggal_terbit)->format('d/m/Y') : '-' }}</td>
                                <td class="px-4 py-3 text-slate-500">{{ $leg->catatan ?? '-' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            {{-- Survey Kesiapan Digital --}}
            @if($surveyResult)
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 sm:p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider flex items-center gap-2">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        Survey Kesiapan Digital
                    </h3>
                    <span class="text-xs font-bold text-slate-600 bg-slate-100 px-3 py-1 rounded-lg">
                        Skor: <span class="text-blue-600 text-sm font-black">{{ $surveyResult->skor_kesiapan_digital }}/6</span>
                    </span>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 mb-5">
                    @php
                        $digitalItems = [
                            'digital_google_maps' => 'Google Maps',
                            'digital_media_sosial' => 'Media Sosial',
                            'digital_marketplace' => 'Marketplace',
                            'digital_qris' => 'QRIS',
                            'digital_pembukuan' => 'Pembukuan Digital',
                            'digital_website' => 'Website'
                        ];
                    @endphp
                    @foreach($digitalItems as $key => $label)
                        <div class="flex items-center gap-2 text-xs {{ $surveyResult->$key ? 'text-emerald-700' : 'text-slate-400' }}">
                            @if($surveyResult->$key)
                                <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            @else
                                <svg class="w-4 h-4 text-slate-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            @endif
                            <span class="font-semibold">{{ $label }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="space-y-2 border-t border-slate-100 pt-4">
                    @foreach(['Sistem Pembukuan' => $surveyResult->sistem_pembukuan, 'Kebutuhan Pendampingan' => $surveyResult->kebutuhan_pendampingan, 'Kendala Utama' => $surveyResult->kendala_utama, 'Potensi Pengembangan' => $surveyResult->potensi_pengembangan] as $label => $value)
                        @if($value)
                        <div class="flex flex-col sm:flex-row gap-1 sm:gap-4 text-xs">
                            <span class="text-slate-400 font-medium sm:w-44 shrink-0">{{ $label }}</span>
                            <span class="text-slate-700 font-semibold">{{ $value }}</span>
                        </div>
                        @endif
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Catatan Verifikasi --}}
            @if($umkm->catatan_verifikasi)
            <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5">
                <p class="text-xs font-bold text-amber-700 uppercase tracking-wider mb-2">Catatan Verifikasi</p>
                <p class="text-sm text-amber-900 leading-relaxed">{{ $umkm->catatan_verifikasi }}</p>
            </div>
            @endif
        </main>

        @include('_footer')
    </div>
</div>
</body>
</html>
