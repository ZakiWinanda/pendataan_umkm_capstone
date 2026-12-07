<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peramalan Omzet UMKM - Regresi Linier & MAPE</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo_dinkop.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-slate-100 text-slate-800 antialiased font-sans min-h-screen">
    <div class="flex min-h-screen">
        @if (auth()->user() && auth()->user()->isAdmin())
            @include('admin._sidebar')
        @endif

        <div class="flex-1 flex flex-col min-w-0">
            {{-- Topbar untuk Surveyor jika bukan Admin --}}
            @if (auth()->user() && !auth()->user()->isAdmin())
                <div class="bg-white border-b border-slate-200 px-4 py-2.5 flex items-center justify-between text-xs">
                    <a href="{{ route('surveyor.dashboard') }}"
                        class="inline-flex items-center gap-1.5 font-bold text-slate-700 hover:text-blue-600">
                        &larr; Kembali ke Dashboard Petugas
                    </a>
                    <span class="font-bold text-slate-500">Petugas:
                        {{ auth()->user()->fullname ?? auth()->user()->username }}</span>
                </div>
            @endif

            {{-- Header --}}
            <header
                class="bg-white border-b border-slate-200 h-14 sm:h-16 flex items-center justify-between px-4 sm:px-8 shrink-0 sticky top-0 z-20 shadow-2xs">
                <div>
                    <h1 class="text-sm sm:text-base font-black text-slate-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                        Peramalan Omzet UMKM (Forecasting)
                    </h1>
                    <p class="text-[10px] sm:text-xs text-slate-400">Metode Regresi Linier Sederhana (OLS) & Evaluasi
                        Akurasi MAPE</p>
                </div>
                <div class="flex items-center gap-2">
                    @if ($isSimulation)
                        <span
                            class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-300">
                            Mode Simulasi Data Uji
                        </span>
                        <a href="{{ route('admin.peramalan') }}"
                            class="px-3 py-1 rounded-xl text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-600 transition">
                            Keluar Simulasi
                        </a>
                    @elseif($hasData2025)
                        <span
                            class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                            Data Riil (2025 & 2026)
                        </span>
                    @else
                        <span
                            class="px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600 border border-slate-300">
                            Menunggu Data 2025
                        </span>
                    @endif
                </div>
            </header>

            <main class="flex-1 px-4 sm:px-6 py-4 sm:py-6 flex flex-col gap-4">
                {{-- Status & Notification Banner --}}
                @if (!$hasData2025 && !$isSimulation)
                    <div class="bg-white rounded-2xl border border-blue-200 p-5 shadow-sm">
                        <div class="flex items-start gap-4">
                            <div
                                class="w-10 h-10 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-sm font-bold text-slate-900">Data Tahun 2025 Belum Diunggah</h3>
                                <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                                    Saat ini basis data telah memuat
                                    <strong>{{ number_format($total2026, 0, ',', '.') }} data UMKM tahun 2026</strong>.
                                    Sesuai metodologi penelitian (Regresi Linier Sederhana), pembentukan persamaan <i>Ŷ
                                        = a + bX</i> dan pengukuran MAPE memerlukan pasangan omzet UMKM tahun 2025
                                    (<i>X</i>) dan tahun 2026 (<i>Y</i>).
                                </p>
                                <div class="mt-4 flex flex-wrap items-center gap-3">
                                    <a href="{{ route('admin.peramalan', ['simulasi' => 1]) }}"
                                        class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold px-4 py-2 rounded-xl transition shadow-xs cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        Jalankan Simulasi Peramalan (Data Uji)
                                    </a>
                                    <a href="{{ route('admin.import') }}"
                                        class="inline-flex items-center gap-2 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold px-4 py-2 rounded-xl border border-slate-200 transition shadow-xs">
                                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                        </svg>
                                        Unggah / Impor Data 2025
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                @if ($modelResult)
                    {{-- 4 Stat Metric Cards --}}
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3 sm:gap-4">
                        {{-- Formula Regresi --}}
                        {{-- <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Persamaan
                                    Regresi Linier</span>
                                
                                <span
                                    class="w-7 h-7 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-xs">&fnof;(x)</span>
                            </div>
                            <p class="text-sm font-black text-slate-900 mt-2 font-mono truncate"
                                title="{{ $modelResult['formula'] }}">
                                {{ $modelResult['formula'] }}
                            </p>
                            <p class="text-[10px] text-slate-400 mt-1">Konstanta <i>a</i> &amp; Koefisien <i>b</i> (OLS)
                            </p>
                        </div> --}}

                        {{-- Nilai MAPE --}}
                        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Nilai
                                    Evaluasi Akurasi (MAPE)</span>
                                @php
                                    $badgeClass = match ($modelResult['interpretation']) {
                                        'Sangat Akurat' => 'bg-emerald-100 text-emerald-800',
                                        'Baik' => 'bg-blue-100 text-blue-800',
                                        'Cukup' => 'bg-amber-100 text-amber-800',
                                        default => 'bg-rose-100 text-rose-800',
                                    };
                                @endphp
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $badgeClass }}">
                                    {{ $modelResult['interpretation'] }}
                                </span>
                            </div>
                            <p class="text-2xl font-black text-slate-900 mt-1">
                                {{ $modelResult['mape'] }}%
                            </p>
                            <p class="text-[10px] text-slate-400 mt-1">Rata-rata persentase galat data uji
                                (m={{ $modelResult['test_count'] }})</p>
                            @if (($modelResult['test_disaring'] ?? 0) > 0)
                                <p class="text-[10px] text-amber-600 mt-0.5">{{ $modelResult['test_disaring'] }} data
                                    uji tidak dihitung karena omzet 2026-nya hasil isian rata-rata</p>
                            @endif
                        </div>

                        {{-- Pembagian Dataset --}}
                        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Partisi Data
                                    Latih & Uji</span>
                                <span class="text-xs font-bold text-slate-500">80% : 20%</span>
                            </div>
                            <p class="text-2xl font-black text-slate-900 mt-1">
                                {{ number_format($modelResult['total_pairs'], 0, ',', '.') }} <span
                                    class="text-xs font-semibold text-slate-400">Pasangan</span>
                            </p>
                            <p class="text-[10px] text-slate-400 mt-1">Latih:
                                {{ number_format($modelResult['train_count'], 0, ',', '.') }} | Uji:
                                {{ number_format($modelResult['test_awal'], 0, ',', '.') }}</p>
                            <p class="text-[10px] text-slate-500 mt-0.5">Uji dengan omzet 2026 asli:
                                <strong>{{ number_format($modelResult['test_count'], 0, ',', '.') }}</strong></p>
                        </div>

                        {{-- Estimasi Omzet 2027 --}}
                        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Estimasi
                                    Omzet 2027 (Kota)</span>
                                <span
                                    class="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-xs">Rp</span>
                            </div>
                            <p class="text-lg sm:text-xl font-black text-emerald-600 mt-1">
                                Rp {{ number_format($modelResult['total_omzet_2027'], 0, ',', '.') }}
                            </p>
                            <p class="text-[11px] font-bold text-slate-600 mt-1">
                                &asymp; Rp
                                {{ number_format($modelResult['total_omzet_2027'] / max(1, $modelResult['total_pairs'] * 12), 0, ',', '.') }}
                                / bln <span class="font-normal text-slate-400">(rata-rata per UMKM)</span>
                            </p>
                            <p class="text-[9px] text-slate-400 mt-0.5">Akumulasi total 1 tahun untuk seluruh
                                {{ number_format($modelResult['total_pairs'], 0, ',', '.') }} UMKM</p>
                        </div>
                    </div>

                    {{-- Interactive Trend Chart --}}
                    <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-6 shadow-sm">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                            <div>
                                <h2 class="text-sm sm:text-base font-black text-slate-900">Grafik Tren Omzet Aktual &
                                    Proyeksi (2025 - 2037)</h2>
                                <p class="text-[10px] sm:text-xs text-slate-400">Hubungan deret tahunan berdasarkan
                                    pemodelan Regresi Linier Sederhana</p>
                            </div>
                            <div class="flex items-center gap-3 text-xs font-medium text-slate-500">
                                <span class="flex items-center gap-1.5"><span
                                        class="w-3 h-3 rounded-full bg-blue-600 inline-block"></span> Omzet Aktual
                                    (2025-2026)</span>
                                <span class="flex items-center gap-1.5"><span
                                        class="w-3 h-3 rounded-full bg-indigo-500 inline-block"></span> Proyeksi
                                    (2027-2037)</span>
                            </div>
                        </div>
                        <div class="h-72 sm:h-80 w-full">
                            <canvas id="trendChart"></canvas>
                        </div>
                    </div>

                    {{-- Multi-Year Projection Table & Kecamatan Breakdown --}}
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                        {{-- Proyeksi 2027 - 2037 --}}
                        <div
                            class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                            <div class="px-5 py-3.5 border-b border-slate-100 bg-slate-50/50">
                                <h3 class="text-xs font-bold text-slate-900">Tabel Proyeksi Multi-Tahun</h3>
                                <p class="text-[10px] text-slate-400">Estimasi omzet agregat tahun 2027 s/d 2037</p>
                            </div>
                            <div class="flex-1 overflow-x-auto max-h-96">
                                <table class="w-full text-left text-xs">
                                    <thead
                                        class="bg-slate-50 text-[10px] uppercase font-bold text-slate-400 sticky top-0">
                                        <tr>
                                            <th class="px-4 py-2.5">Tahun</th>
                                            <th class="px-4 py-2.5 text-right">Estimasi Omzet</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100 font-mono">
                                        @foreach ($modelResult['projections'] as $proj)
                                            <tr class="hover:bg-slate-50/80 transition">
                                                <td class="px-4 py-2 font-bold text-slate-800">{{ $proj['year'] }}
                                                </td>
                                                <td class="px-4 py-2 text-right font-semibold text-emerald-700">
                                                    Rp {{ number_format($proj['omzet'], 0, ',', '.') }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Breakdown Per Kecamatan --}}
                        <div
                            class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                            <div class="px-5 py-3.5 border-b border-slate-100 bg-slate-50/50">
                                <h3 class="text-xs font-bold text-slate-900">Proyeksi Omzet per Wilayah Kecamatan</h3>
                                <p class="text-[10px] text-slate-400">Perbandingan omzet historis dan estimasi per
                                    wilayah administratif</p>
                            </div>
                            <div class="flex-1 overflow-x-auto max-h-96">
                                <table class="w-full text-left text-xs">
                                    <thead
                                        class="bg-slate-50 text-[10px] uppercase font-bold text-slate-400 sticky top-0">
                                        <tr>
                                            <th class="px-4 py-2.5">Kecamatan</th>
                                            <th class="px-3 py-2.5 text-center">UMKM</th>
                                            <th class="px-3 py-2.5 text-right">Aktual 2025</th>
                                            <th class="px-3 py-2.5 text-right">Aktual 2026</th>
                                            <th class="px-3 py-2.5 text-right">Proyeksi 2027</th>
                                            <th class="px-3 py-2.5 text-center">Pertumbuhan</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100 font-mono text-[11px]">
                                        @foreach ($kecamatanBreakdown as $row)
                                            <tr class="hover:bg-slate-50/80 transition">
                                                <td class="px-4 py-2.5 font-bold text-slate-800 font-sans">
                                                    {{ $row['kecamatan'] }}</td>
                                                <td class="px-3 py-2.5 text-center text-slate-600">{{ $row['count'] }}
                                                </td>
                                                <td class="px-3 py-2.5 text-right text-slate-600">Rp
                                                    {{ number_format($row['omzet_2025'], 0, ',', '.') }}</td>
                                                <td class="px-3 py-2.5 text-right text-slate-800 font-bold">Rp
                                                    {{ number_format($row['omzet_2026'], 0, ',', '.') }}</td>
                                                <td class="px-3 py-2.5 text-right text-emerald-700 font-bold">Rp
                                                    {{ number_format($row['omzet_2027'], 0, ',', '.') }}</td>
                                                <td class="px-3 py-2.5 text-center">
                                                    <span
                                                        class="inline-block px-2 py-0.5 rounded text-[10px] font-bold {{ $row['growth'] >= 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                                        {{ $row['growth'] >= 0 ? '+' : '' }}{{ $row['growth'] }}%
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- Sample Test Predictions --}}
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                        <div class="px-5 py-3.5 border-b border-slate-100 bg-slate-50/50">
                            <h3 class="text-xs font-bold text-slate-900">Sampel Peramalan UMKM Individual</h3>
                            <p class="text-[10px] text-slate-400">Contoh penerapan rumus <i>Ŷ = a + bX</i> pada unit
                                usaha individual</p>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-slate-50 text-[10px] uppercase font-bold text-slate-400">
                                    <tr>
                                        <th class="px-4 py-2.5">Nama Usaha</th>
                                        <th class="px-4 py-2.5">Kategori</th>
                                        <th class="px-4 py-2.5 text-right">Omzet 2025 (X)</th>
                                        <th class="px-4 py-2.5 text-right">Omzet 2026 (Y)</th>
                                        <th class="px-4 py-2.5 text-right">Prediksi 2027 (Ŷ)</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 font-mono text-[11px]">
                                    @foreach ($samplePredictions as $sp)
                                        <tr class="hover:bg-slate-50/80 transition">
                                            <td class="px-4 py-2.5 font-bold text-slate-800 font-sans">
                                                {{ $sp['nama_usaha'] }}</td>
                                            <td class="px-4 py-2.5 font-sans text-slate-600">{{ $sp['kategori'] }}
                                            </td>
                                            <td class="px-4 py-2.5 text-right text-slate-600">Rp
                                                {{ number_format($sp['x'], 0, ',', '.') }}</td>
                                            <td class="px-4 py-2.5 text-right text-slate-800 font-bold">Rp
                                                {{ number_format($sp['y'], 0, ',', '.') }}</td>
                                            <td class="px-4 py-2.5 text-right text-emerald-700 font-bold">Rp
                                                {{ number_format($sp['pred_2027'], 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </main>
        </div>
    </div>

    @if ($chartData)
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const ctx = document.getElementById('trendChart').getContext('2d');
                const chartData = @json($chartData);

                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: chartData.labels,
                        datasets: [{
                            label: 'Total Omzet Agregat (Rp)',
                            data: chartData.values,
                            borderColor: '#4f46e5',
                            backgroundColor: 'rgba(79, 70, 229, 0.08)',
                            fill: true,
                            tension: 0.3,
                            borderWidth: 3,
                            pointBackgroundColor: function(context) {
                                return context.dataIndex <= 1 ? '#2563eb' : '#4f46e5';
                            },
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 2,
                            pointRadius: 5,
                            pointHoverRadius: 7,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return 'Rp ' + Number(context.raw).toLocaleString('id-ID');
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: false,
                                grid: {
                                    color: '#f1f5f9'
                                },
                                ticks: {
                                    callback: function(value) {
                                        if (value >= 1e9) return (value / 1e9).toFixed(1) + ' M';
                                        if (value >= 1e6) return (value / 1e6).toFixed(0) + ' Jt';
                                        return value;
                                    },
                                    font: {
                                        size: 10
                                    }
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    font: {
                                        size: 10,
                                        weight: 'bold'
                                    }
                                }
                            }
                        }
                    }
                });
            });
        </script>
    @endif
</body>

</html>
