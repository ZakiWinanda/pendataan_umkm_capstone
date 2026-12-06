<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peta Persebaran WebGIS - Dinkop Umdag Surabaya</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo_dinkop.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Leaflet CSS & JS --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    {{-- Leaflet MarkerCluster --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css" />
    <script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>

    <style>
        #map {
            height: calc(100vh - 12rem);
            min-height: 520px;
            z-index: 10;
        }

        .custom-popup .leaflet-popup-content-wrapper {
            border-radius: 1rem;
            padding: 0.25rem;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
        }
    </style>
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
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        Peta Persebaran UMKM (WebGIS)
                    </h1>
                    <p class="text-[10px] sm:text-xs text-slate-400">Pemetaan spasial interaktif berbasis Leaflet.js &
                        OpenStreetMap</p>
                </div>
                <div class="flex items-center gap-3">
                    <span
                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span
                            id="stat-total-visible">{{ number_format($totalTitik ?? ($stats['total_terpetakan'] ?? 0), 0, ',', '.') }}</span>
                        UMKM Terpetakan
                    </span>
                </div>
            </header>

            <main class="flex-1 px-4 sm:px-6 py-4 flex flex-col gap-3">
                {{-- Filter Bar --}}
                <div class="bg-white rounded-2xl border border-slate-200 p-3.5 shadow-xs">
                    <form id="filter-form" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-2.5 items-end">
                        {{-- Kecamatan --}}
                        <div>
                            <label
                                class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Kecamatan</label>
                            <select id="filter-kecamatan"
                                class="w-full px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Semua Kecamatan ({{ $totalKecamatan }})</option>
                                @foreach ($kecamatanList as $kec)
                                    <option value="{{ $kec }}">{{ $kec }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Kelurahan --}}
                        <div>
                            <label
                                class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Kelurahan</label>
                            <select id="filter-kelurahan"
                                class="w-full px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Semua Kelurahan ({{ $totalKelurahan }})</option>
                                @foreach ($kelurahanList as $kel)
                                    <option value="{{ $kel }}">{{ $kel }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Kategori --}}
                        <div>
                            <label
                                class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Kategori
                                Usaha</label>
                            <select id="filter-kategori"
                                class="w-full px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Semua Kategori</option>
                                @foreach ($kategoriList as $kat)
                                    <option value="{{ $kat }}">{{ $kat }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Tahun Data --}}
                        <div>
                            <label
                                class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Tahun
                                Pencatatan</label>
                            <select id="filter-tahun"
                                class="w-full px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Semua Tahun</option>
                                @foreach ($tahunList as $th)
                                    <option value="{{ $th }}" {{ $th == 2026 ? 'selected' : '' }}>Tahun
                                        {{ $th }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Actions --}}
                        <div class="flex gap-2">
                            <button type="button" id="btn-apply-filter"
                                class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs py-2 px-3 rounded-xl transition flex items-center justify-center gap-1.5 shadow-xs cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                                </svg>
                                Terapkan
                            </button>
                            <button type="button" id="btn-reset-filter"
                                class="bg-slate-100 hover:bg-slate-200 text-slate-600 font-semibold text-xs py-2 px-3 rounded-xl transition cursor-pointer"
                                title="Reset Filter">
                                Reset
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Map Container Card --}}
                <div
                    class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col relative">
                    <div id="loading-overlay"
                        class="absolute inset-0 bg-white/70 backdrop-blur-xs flex items-center justify-center z-30 transition duration-300">
                        <div
                            class="flex items-center gap-3 bg-white px-5 py-3 rounded-2xl border border-slate-200 shadow-lg">
                            <svg class="animate-spin h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                            <span class="text-xs font-bold text-slate-700">Memuat titik spasial UMKM...</span>
                        </div>
                    </div>

                    <div id="map"></div>

                    {{-- Map Legend / Helper --}}
                    <div
                        class="px-4 py-2.5 bg-slate-50 border-t border-slate-200 flex flex-wrap items-center justify-between text-xs text-slate-500 gap-2">
                        <div class="flex items-center gap-4">
                            <span class="flex items-center gap-1.5"><span
                                    class="w-3 h-3 rounded-full bg-emerald-500 inline-block"></span> Sudah
                                Disurvei</span>
                            <span class="flex items-center gap-1.5"><span
                                    class="w-3 h-3 rounded-full bg-amber-500 inline-block"></span> Belum Disurvei</span>
                            <span class="flex items-center gap-1.5"><span
                                    class="w-3 h-3 rounded-full bg-blue-500 inline-block"></span> Cluster Titik
                                Spasial</span>
                        </div>
                        <div class="text-[11px] text-slate-400">
                            Klik pada kluster angka untuk memperbesar peta, atau klik marker untuk melihat rincian UMKM.
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Pusat peta: Kota Surabaya (-7.2575, 112.7521)
            const surabayaCenter = [-7.3000, 112.7750];
            const map = L.map('map', {
                center: surabayaCenter,
                zoom: 12,
                maxZoom: 19,
                minZoom: 10
            });

            // Peta Dasar OpenStreetMap
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> kontributor | WebGIS Dinkop Umdag Surabaya',
                maxZoom: 19
            }).addTo(map);

            // Marker Cluster Group
            let markerCluster = L.markerClusterGroup({
                chunkedLoading: true,
                maxClusterRadius: 50,
                spiderfyOnMaxZoom: true,
                showCoverageOnHover: false,
                zoomToBoundsOnClick: true
            });
            map.addLayer(markerCluster);

            const loadingOverlay = document.getElementById('loading-overlay');
            const statTotalEl = document.getElementById('stat-total-visible');

            // Custom Icon SVG generator
            function createMarkerIcon(status) {
                const color = status === 'sudah_survey' ? '#10b981' : '#f59e0b';
                return L.divIcon({
                    html: `<div style="background-color: ${color}; width: 14px; height: 14px; border-radius: 50%; border: 2px solid white; box-shadow: 0 2px 4px rgba(0,0,0,0.3);"></div>`,
                    className: 'umkm-point-marker',
                    iconSize: [14, 14],
                    iconAnchor: [7, 7]
                });
            }

            // Load Data Points via API
            function loadMapData() {
                loadingOverlay.style.display = 'flex';

                const kec = document.getElementById('filter-kecamatan').value;
                const kel = document.getElementById('filter-kelurahan').value;
                const kat = document.getElementById('filter-kategori').value;
                const thn = document.getElementById('filter-tahun').value;

                const params = new URLSearchParams();
                if (kec) params.append('kecamatan', kec);
                if (kel) params.append('kelurahan', kel);
                if (kat) params.append('kategori', kat);
                if (thn) {
                    params.append('tahun', thn);
                    params.append('tahun_data', thn);
                }

                fetch(`{{ route('admin.peta.data') }}?${params.toString()}`)
                    .then(res => res.json())
                    .then(response => {
                        markerCluster.clearLayers();

                        if (response.status === 'success' && response.data) {
                            const markers = [];
                            response.data.forEach(item => {
                                if (!item.lat || !item.lng) return;

                                const marker = L.marker([item.lat, item.lng], {
                                    icon: createMarkerIcon(item.status)
                                });

                                const statusBadge = item.status === 'sudah_survey' ?
                                    '<span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Sudah Survei</span>' :
                                    '<span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">Belum Survei</span>';

                                const detailUrl = `{{ url('admin/data-umkm') }}/${item.id}`;

                                const popupHtml = `
                            <div class="custom-popup text-xs p-1 min-w-[220px]">
                                <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-1.5 mb-2">
                                    <span class="font-extrabold text-slate-900 text-sm truncate">${item.nama}</span>
                                    ${statusBadge}
                                </div>
                                <div class="space-y-1 text-slate-600">
                                    <div><span class="font-semibold text-slate-400">Pemilik:</span> ${item.pemilik || '-'}</div>
                                    <div><span class="font-semibold text-slate-400">Kategori:</span> <span class="bg-blue-50 text-blue-700 px-1.5 py-0.5 rounded font-bold">${item.kategori || '-'}</span></div>
                                    <div><span class="font-semibold text-slate-400">Alamat:</span> ${item.alamat || '-'}</div>
                                    <div><span class="font-semibold text-slate-400">Wilayah:</span> ${item.kelurahan || '-'}, ${item.kecamatan || '-'}</div>
                                                                        <div><span class="font-semibold text-slate-400">Titik Lokasi:</span> ${item.sumber_koordinat === 'alamat' ? 'Sesuai alamat' : 'Perkiraan kelurahan'}</div>
                                    <div><span class="font-semibold text-slate-400">Omzet Bulanan:</span> <strong class="text-emerald-700">${item.omset_fmt}</strong></div>
                                    <div><span class="font-semibold text-slate-400">Tahun Data:</span> <strong class="text-slate-800">${item.tahun}</strong></div>
                                </div>
                                <div class="mt-3 pt-2 border-t border-slate-100 flex justify-end">
                                    <a href="${detailUrl}" class="inline-flex items-center gap-1 text-[11px] font-bold text-blue-600 hover:text-blue-800">
                                        Lihat Rincian &rarr;
                                    </a>
                                </div>
                            </div>
                        `;

                                marker.bindPopup(popupHtml);
                                markers.push(marker);
                            });

                            markerCluster.addLayers(markers);
                            statTotalEl.textContent = Number(response.total).toLocaleString('id-ID');

                            if (markers.length > 0 && kec) {
                                map.fitBounds(markerCluster.getBounds().pad(0.1));
                            }
                        }
                    })
                    .catch(err => {
                        console.error('Error loading WebGIS points:', err);
                    })
                    .finally(() => {
                        loadingOverlay.style.display = 'none';
                    });
            }

            // Initial load
            loadMapData();

            // Filter Buttons
            document.getElementById('btn-apply-filter').addEventListener('click', loadMapData);
            document.getElementById('filter-kecamatan').addEventListener('change', loadMapData);
            document.getElementById('filter-tahun').addEventListener('change', loadMapData);

            document.getElementById('btn-reset-filter').addEventListener('click', function() {
                document.getElementById('filter-kecamatan').value = '';
                document.getElementById('filter-kelurahan').value = '';
                document.getElementById('filter-kategori').value = '';
                document.getElementById('filter-tahun').value = '2026';
                loadMapData();
                map.setView(surabayaCenter, 12);
            });
        });
    </script>
</body>

</html>
