<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Progress Seluruh Surveyor - Pendataan UMKM</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo_dinkop.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: #ffffff !important;
                color: #0f172a !important;
                padding: 0 !important;
                margin: 0 !important;
                font-size: 11pt !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .print-container {
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                box-shadow: none !important;
                border: none !important;
                border-radius: 0 !important;
            }
            @page {
                size: A4 portrait;
                margin: 12mm 15mm 15mm 15mm;
            }
            thead {
                display: table-header-group;
            }
            tfoot {
                display: table-footer-group;
            }
            tr {
                page-break-inside: avoid;
            }
            .page-break {
                page-break-before: always;
            }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 antialiased font-sans min-h-screen py-4 sm:py-8">

    {{-- Screen Toolbar (Hidden on Print) --}}
    <div class="no-print max-w-5xl mx-auto px-4 mb-4">
        <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.dashboard') }}"
                   class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span>Kembali ke Dashboard</span>
                </a>
                <div class="hidden sm:block text-xs text-slate-500">
                    Halaman Pratinjau Cetak Laporan Progress Seluruh Surveyor
                </div>
            </div>
            <div class="flex items-center gap-2.5">
                <button type="button" onclick="window.print()"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white text-xs font-bold rounded-xl shadow-sm transition hover:shadow cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    <span>Cetak Laporan / Simpan PDF</span>
                </button>
            </div>
        </div>
        <p class="text-[11px] text-slate-500 mt-2 px-1 text-center sm:text-left">
            <span class="font-bold text-slate-700">Tips Cetak:</span> Gunakan opsi <em>"Save as PDF"</em> atau printer fisik. Pastikan centang <em>"Background graphics"</em> pada opsi cetak browser agar warna tabel tercetak sempurna.
        </p>
    </div>

    {{-- Printable Paper Container --}}
    <div class="print-container max-w-5xl mx-auto bg-white border border-slate-200 rounded-2xl shadow-md p-6 sm:p-10">

        {{-- Kop Surat Kedinasan --}}
        <div class="flex items-center justify-between pb-3 border-b-4 border-double border-slate-900">
            <div class="w-20 sm:w-24 shrink-0 flex items-center justify-center">
                <img src="{{ asset('images/logo_dinkop.png') }}" alt="Logo Dinkop" class="w-16 h-16 sm:w-20 sm:h-20 object-contain">
            </div>
            <div class="flex-1 text-center px-4">
                <p class="text-xs sm:text-sm font-bold uppercase tracking-wider text-slate-700 leading-tight">Pemerintah Kota Surabaya</p>
                <h1 class="text-sm sm:text-lg font-black uppercase text-slate-900 leading-tight mt-0.5">Dinas Koperasi Usaha Kecil dan Menengah dan Perdagangan</h1>
                <p class="text-[10px] sm:text-xs text-slate-600 mt-1 leading-snug">Gedung Siola Lantai 2, Jl. Tunjungan No. 1-3, Genteng, Surabaya &bull; Website: dinkopumdag.surabaya.go.id</p>
            </div>
            <div class="w-20 sm:w-24 shrink-0 hidden sm:block">
                {{-- Spacer untuk balance kop di sisi kanan --}}
            </div>
        </div>

        {{-- Judul Laporan & Meta Info --}}
        <div class="text-center mt-5 mb-5">
            <h2 class="text-sm sm:text-base font-black text-slate-900 uppercase tracking-wide">Laporan Capaian Progress Pendataan UMKM</h2>
            <p class="text-xs font-bold text-slate-600 mt-0.5">Rekapitulasi Kinerja Seluruh Petugas Surveyor / Magang Lapangan</p>
            <div class="inline-flex items-center gap-2 mt-2 px-3 py-1 bg-slate-100 rounded-lg text-[11px] text-slate-600 font-medium">
                <span>Waktu Cetak: <strong class="text-slate-800">{{ $waktuCetak }}</strong></span>
                <span>&bull;</span>
                <span>Dicetak Oleh: <strong class="text-slate-800">{{ $user->fullname ?? $user->username ?? 'Administrator' }}</strong></span>
            </div>
        </div>

        {{-- Ringkasan Eksekutif --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 sm:gap-3 mb-5">
            <div class="border border-slate-300 rounded-xl p-3 bg-slate-50 text-center">
                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Total Surveyor</p>
                <p class="text-lg sm:text-xl font-black text-slate-900 mt-0.5">{{ $surveyorProgress->count() }} <span class="text-xs font-normal text-slate-600">Orang</span></p>
            </div>
            <div class="border border-slate-300 rounded-xl p-3 bg-slate-50 text-center">
                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Total Target UMKM</p>
                <p class="text-lg sm:text-xl font-black text-slate-900 mt-0.5">{{ number_format($stats['total_umkm'], 0, ',', '.') }} <span class="text-xs font-normal text-slate-600">Data</span></p>
            </div>
            <div class="border border-emerald-300 rounded-xl p-3 bg-emerald-50/60 text-center">
                <p class="text-[10px] font-bold text-emerald-800 uppercase tracking-wider">Sudah Disurvei</p>
                <p class="text-lg sm:text-xl font-black text-emerald-700 mt-0.5">{{ number_format($stats['sudah_survey'], 0, ',', '.') }} <span class="text-xs font-normal text-emerald-800">({{ $stats['persentase'] }}%)</span></p>
            </div>
            <div class="border border-amber-300 rounded-xl p-3 bg-amber-50/60 text-center">
                <p class="text-[10px] font-bold text-amber-800 uppercase tracking-wider">Belum Disurvei</p>
                <p class="text-lg sm:text-xl font-black text-amber-700 mt-0.5">{{ number_format($stats['belum_survey'], 0, ',', '.') }} <span class="text-xs font-normal text-amber-800">Data</span></p>
            </div>
        </div>

        {{-- Tabel Data Seluruh Surveyor --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border border-slate-300">
                <thead>
                    <tr class="bg-slate-100 text-slate-800 border-b-2 border-slate-300">
                        <th class="py-2.5 px-3 font-black text-center w-10 border-r border-slate-300">No.</th>
                        <th class="py-2.5 px-4 font-black border-r border-slate-300">Nama Petugas Surveyor</th>
                        <th class="py-2.5 px-3 font-black text-center w-24 border-r border-slate-300">Target</th>
                        <th class="py-2.5 px-3 font-black text-center w-28 border-r border-slate-300">Sudah Update</th>
                        <th class="py-2.5 px-3 font-black text-center w-28 border-r border-slate-300">Belum Update</th>
                        <th class="py-2.5 px-3 font-black text-center w-24 border-r border-slate-300">Capaian</th>
                        <th class="py-2.5 px-4 font-black text-center w-32">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($surveyorProgress as $index => $sp)
                        @php
                            $spTotal = (int) $sp->total;
                            $spSudah = (int) $sp->sudah;
                            $spBelum = max(0, $spTotal - $spSudah);
                            $pct = $spTotal > 0 ? round(($spSudah / $spTotal) * 100, 1) : 0;
                        @endphp
                        <tr class="{{ $loop->even ? 'bg-slate-50/50' : 'bg-white' }} hover:bg-slate-50">
                            <td class="py-2 px-3 text-center text-slate-500 font-semibold border-r border-slate-200">{{ $index + 1 }}</td>
                            <td class="py-2 px-4 font-bold text-slate-900 border-r border-slate-200">
                                {{ $sp->petugas_magang_name ?? 'Tanpa Nama' }}
                            </td>
                            <td class="py-2 px-3 text-center font-bold text-slate-700 border-r border-slate-200">
                                {{ number_format($spTotal, 0, ',', '.') }}
                            </td>
                            <td class="py-2 px-3 text-center font-bold text-emerald-700 border-r border-slate-200">
                                {{ number_format($spSudah, 0, ',', '.') }}
                            </td>
                            <td class="py-2 px-3 text-center font-bold {{ $spBelum > 0 ? 'text-amber-700' : 'text-slate-400' }} border-r border-slate-200">
                                {{ number_format($spBelum, 0, ',', '.') }}
                            </td>
                            <td class="py-2 px-3 text-center font-black border-r border-slate-200 {{ $pct == 100 ? 'text-emerald-700' : 'text-slate-800' }}">
                                {{ $pct }}%
                            </td>
                            <td class="py-2 px-4 text-center">
                                @if($pct >= 100)
                                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                        Selesai 100%
                                    </span>
                                @elseif($pct > 0)
                                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-800 border border-blue-200">
                                        Dalam Proses
                                    </span>
                                @else
                                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-500 border border-slate-200">
                                        Belum Ada
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">Tidak ada data surveyor yang ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="bg-slate-200 text-slate-900 font-black border-t-2 border-slate-400">
                        <td colspan="2" class="py-2.5 px-4 text-center uppercase tracking-wide border-r border-slate-300">
                            JUMLAH KESELURUHAN
                        </td>
                        <td class="py-2.5 px-3 text-center border-r border-slate-300">
                            {{ number_format($stats['total_umkm'], 0, ',', '.') }}
                        </td>
                        <td class="py-2.5 px-3 text-center text-emerald-800 border-r border-slate-300">
                            {{ number_format($stats['sudah_survey'], 0, ',', '.') }}
                        </td>
                        <td class="py-2.5 px-3 text-center text-amber-800 border-r border-slate-300">
                            {{ number_format($stats['belum_survey'], 0, ',', '.') }}
                        </td>
                        <td class="py-2.5 px-3 text-center border-r border-slate-300">
                            {{ $stats['persentase'] }}%
                        </td>
                        <td class="py-2.5 px-4 text-center text-[10px]">
                            {{ $stats['sudah_survey'] >= $stats['total_umkm'] && $stats['total_umkm'] > 0 ? 'SELESAI 100%' : 'SEDANG BERJALAN' }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        {{-- Bagian Tanda Tangan / Pengesahan Resmi --}}
        <div class="mt-10 pt-4 grid grid-cols-2 gap-8 text-xs text-slate-800" style="page-break-inside: avoid;">
            <div class="text-center">
                <p class="font-medium text-slate-600">Mengetahui,</p>
                <p class="font-bold text-slate-900 mt-0.5">Koordinator Pendataan Lapangan</p>
                <div class="h-20 sm:h-24"></div>
                <p class="font-bold text-slate-900 underline">( .................................................... )</p>
                <p class="text-[11px] text-slate-500 mt-0.5">NIP. ....................................................</p>
            </div>
            <div class="text-center">
                <p class="font-medium text-slate-600">Surabaya, {{ $tanggalCetak }}</p>
                <p class="font-bold text-slate-900 mt-0.5">Petugas Administrator Sistem</p>
                <div class="h-20 sm:h-24 flex items-end justify-center pb-2">
                    <span class="text-[10px] text-slate-400 italic no-print">(Tanda Tangan & Stempel)</span>
                </div>
                <p class="font-bold text-slate-900 underline">( {{ $user->fullname ?? $user->username ?? 'Administrator' }} )</p>
                <p class="text-[11px] text-slate-500 mt-0.5">Administrator Pendataan UMKM</p>
            </div>
        </div>

        {{-- Footer Dokumen --}}
        <div class="mt-8 pt-3 border-t border-slate-200 flex flex-wrap items-center justify-between text-[10px] text-slate-400">
            <p>Sistem Informasi Pendataan UMKM Dinkop Umdag &bull; Dicetak secara otomatis</p>
            <p>Halaman 1 &bull; {{ $waktuCetak }}</p>
        </div>

    </div>

    <script>
        // Auto-print jika parameter auto_print=1 disertakan di URL
        if (window.location.search.includes('auto_print=1')) {
            window.addEventListener('load', function() {
                window.print();
            });
        }
    </script>
</body>
</html>
