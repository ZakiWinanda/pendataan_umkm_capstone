<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail UMKM - Petugas Lapangan</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo_dinkop.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 antialiased font-sans min-h-screen flex flex-col">
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('surveyor.dashboard') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-600 hover:text-slate-900 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Dashboard
            </a>
            <a href="{{ route('surveyor.edit', $umkm->id) }}" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-4 py-2 rounded-xl transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Edit Data
            </a>
        </div>
    </header>

    <main class="flex-1 max-w-5xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-5">
        {{-- Header Card --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Detail UMKM (Mode Lihat)</p>
                    <h1 class="text-2xl font-black text-slate-900">{{ $umkm->nama_usaha }}</h1>
                    <p class="text-sm text-slate-500 mt-1">Pemilik: <span class="font-semibold text-slate-700">{{ $umkm->nama_pemilik }}</span></p>
                </div>
                <div class="flex flex-wrap gap-2 shrink-0">
                    <span class="px-3 py-1.5 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-100 uppercase">{{ $umkm->kategori }}</span>
                    @php
                        $statusMap = ['belum_survey' => ['label'=>'Belum Disurvei','class'=>'bg-amber-50 text-amber-700 border-amber-200'], 'proses' => ['label'=>'Dalam Proses','class'=>'bg-blue-50 text-blue-700 border-blue-200'], 'sudah_survey' => ['label'=>'Sudah Disurvei','class'=>'bg-emerald-50 text-emerald-700 border-emerald-200']];
                        $s = $statusMap[$umkm->status_survey] ?? ['label'=>$umkm->status_survey,'class'=>'bg-slate-100 text-slate-700 border-slate-200'];
                    @endphp
                    <span class="px-3 py-1.5 rounded-full text-xs font-bold border {{ $s['class'] }}">{{ $s['label'] }}</span>
                    <span class="px-3 py-1.5 rounded-full text-xs font-bold {{ $umkm->status_usaha === 'aktif' ? 'bg-slate-100 text-slate-700' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                        {{ $umkm->status_usaha === 'aktif' ? 'Usaha Aktif' : 'Tutup Permanen' }}
                    </span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
            {{-- Identitas Usaha --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                <h2 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4">Identitas Usaha</h2>
                @php $rows = ['Nama Usaha / Merk' => $umkm->nama_usaha, 'Jenis Produk / Komoditas' => $umkm->jenis_produk, 'Kategori' => $umkm->kategori, 'Tahun Berdiri' => $umkm->tahun_berdiri ?? '-', 'Omset Bulanan' => $umkm->omset_bulanan ? 'Rp '.number_format((float)$umkm->omset_bulanan, 0, ',', '.') : '-', 'Jumlah Karyawan' => $umkm->jumlah_karyawan ?? '-']; @endphp
                @foreach($rows as $label => $value)
                    <div class="flex justify-between gap-4 border-b border-slate-50 py-2.5 last:border-0">
                        <span class="text-slate-400 text-xs font-medium shrink-0">{{ $label }}</span>
                        <span class="text-slate-800 font-semibold text-right text-xs">{{ $value ?: '-' }}</span>
                    </div>
                @endforeach
            </div>

            {{-- Identitas Pemilik --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                <h2 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4">Identitas Pemilik</h2>
                @php $rows = ['Nama Pemilik' => $umkm->nama_pemilik, 'NIK (16 Digit)' => $umkm->nik_pemilik, 'Telepon / WhatsApp' => $umkm->telepon ?? '-']; @endphp
                @foreach($rows as $label => $value)
                    <div class="flex justify-between gap-4 border-b border-slate-50 py-2.5 last:border-0">
                        <span class="text-slate-400 text-xs font-medium shrink-0">{{ $label }}</span>
                        <span class="text-slate-800 font-semibold text-right text-xs">{{ $value ?: '-' }}</span>
                    </div>
                @endforeach
                @if($umkm->verified_at)
                    <div class="mt-3 pt-3 border-t border-slate-100">
                        <p class="text-[10px] text-slate-400 font-medium">Diverifikasi oleh</p>
                        <p class="text-xs font-bold text-emerald-700 mt-0.5">{{ $umkm->verified_by_name }}</p>
                    </div>
                @endif
            </div>

            {{-- Alamat KTP --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                <h2 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4">Alamat Domisili KTP</h2>
                @php $rows = ['Jalan / No. Rumah' => $umkm->alamat_ktp, 'RT / RW' => ($umkm->rt_ktp || $umkm->rw_ktp) ? ($umkm->rt_ktp ?? '-').' / '.($umkm->rw_ktp ?? '-') : '-', 'Kelurahan' => $umkm->kelurahan_ktp ?? '-', 'Kecamatan' => $umkm->kecamatan_ktp ?? '-', 'Kota / Kabupaten' => $umkm->kota_ktp ?? '-']; @endphp
                @foreach($rows as $label => $value)
                    <div class="flex justify-between gap-4 border-b border-slate-50 py-2.5 last:border-0">
                        <span class="text-slate-400 text-xs font-medium shrink-0">{{ $label }}</span>
                        <span class="text-slate-800 font-semibold text-right text-xs">{{ $value ?: '-' }}</span>
                    </div>
                @endforeach
            </div>

            {{-- Alamat Usaha --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                <h2 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4">Alamat Lokasi Usaha</h2>
                @if($umkm->is_alamat_usaha_sama_ktp)
                    <p class="text-xs text-slate-500 italic mb-3">Sama dengan alamat KTP.</p>
                @endif
                @php $rows = ['Jalan / No. Usaha' => $umkm->alamat_usaha, 'RT / RW' => ($umkm->rt_usaha || $umkm->rw_usaha) ? ($umkm->rt_usaha ?? '-').' / '.($umkm->rw_usaha ?? '-') : '-', 'Kelurahan' => $umkm->kelurahan_usaha ?? '-', 'Kecamatan' => $umkm->kecamatan_usaha ?? '-', 'Kota / Kabupaten' => $umkm->kota_usaha ?? '-', 'Lokasi GPS' => $umkm->lokasi_gps ?? '-']; @endphp
                @foreach($rows as $label => $value)
                    <div class="flex justify-between gap-4 border-b border-slate-50 py-2.5 last:border-0">
                        <span class="text-slate-400 text-xs font-medium shrink-0">{{ $label }}</span>
                        <span class="text-slate-800 font-semibold text-right text-xs">{{ $value ?: '-' }}</span>
                    </div>
                @endforeach
            </div>

            {{-- Foto Usaha --}}
            @if(!empty($umkm->foto_usaha_url))
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 lg:col-span-2">
                <h2 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Foto Dokumentasi Usaha</h2>
                <div class="max-w-md overflow-hidden rounded-xl border border-slate-200 bg-slate-50">
                    <img src="{{ $umkm->foto_usaha_url }}" alt="Foto Usaha {{ $umkm->nama_usaha }}" class="w-full max-h-72 object-contain"
                         onerror="this.closest('div').innerHTML='<p class=\'p-4 text-xs text-slate-500\'>Gambar tidak dapat ditampilkan.</p>'">
                </div>
            </div>
            @endif
        </div>

        {{-- Legalitas --}}
        @if($legalitas->isNotEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <h2 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4">Legalitas Usaha</h2>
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
                    <tbody class="divide-y divide-slate-50">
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
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Survey Kesiapan Digital</h2>
                <span class="text-sm font-bold text-slate-600">Skor: <span class="text-blue-700 text-base">{{ $surveyResult->skor_kesiapan_digital }}/6</span></span>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 mb-5">
                @php $digitalItems = ['digital_google_maps' => 'Google Maps', 'digital_media_sosial' => 'Media Sosial', 'digital_marketplace' => 'Marketplace', 'digital_qris' => 'QRIS', 'digital_pembukuan' => 'Pembukuan Digital', 'digital_website' => 'Website']; @endphp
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
                    <div class="flex gap-4 text-xs">
                        <span class="text-slate-400 font-medium w-44 shrink-0">{{ $label }}</span>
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
            <p class="text-sm text-amber-900">{{ $umkm->catatan_verifikasi }}</p>
        </div>
        @endif
    </main>

    @include('_footer')
</body>
</html>