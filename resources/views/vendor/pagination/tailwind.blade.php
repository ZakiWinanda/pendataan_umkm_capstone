@if ($paginator->total() > 0)
    @php
        $currentPerPage = $paginator->perPage();
        $presets = [10, 20, 25, 50, 100];
        if (!in_array($currentPerPage, $presets) && $currentPerPage >= 10 && $currentPerPage <= 100) {
            $presets[] = $currentPerPage;
            sort($presets);
        }
        $pageName = $paginator->getPageName();
        $uniqueId = $pageName . '_' . substr(md5($pageName . '_' . $paginator->total()), 0, 6);

        // Logika pilihan nomor bertahap khusus mobile (maksimal 5 awal, lalu bertahap)
        $currentPage = $paginator->currentPage();
        $lastPage = $paginator->lastPage();
        $mobilePages = [];

        if ($lastPage <= 6) {
            $mobilePages = range(1, $lastPage);
        } elseif ($currentPage <= 4) {
            // Awal: 1 s/d 5, ..., halaman terakhir
            for ($i = 1; $i <= 5; $i++) {
                $mobilePages[] = $i;
            }
            if ($lastPage > 6) {
                $mobilePages[] = '...';
            }
            $mobilePages[] = $lastPage;
        } elseif ($currentPage >= $lastPage - 3) {
            // Akhir: 1, ..., 5 halaman terakhir
            $mobilePages[] = 1;
            if ($lastPage - 4 > 2) {
                $mobilePages[] = '...';
            }
            for ($i = $lastPage - 4; $i <= $lastPage; $i++) {
                $mobilePages[] = $i;
            }
        } else {
            // Tengah (bertahap): 1, ..., prev, current, next, ..., last
            $mobilePages[] = 1;
            if ($currentPage - 1 > 2) {
                $mobilePages[] = '...';
            }
            $mobilePages[] = $currentPage - 1;
            $mobilePages[] = $currentPage;
            $mobilePages[] = $currentPage + 1;
            if ($currentPage + 1 < $lastPage - 1) {
                $mobilePages[] = '...';
            }
            $mobilePages[] = $lastPage;
        }
    @endphp

    <nav role="navigation" aria-label="Navigasi Halaman" class="flex flex-col md:flex-row items-center justify-between gap-3 text-xs text-slate-600">
        {{-- Sisi Kiri: Tombol Dropdown Jumlah Baris & Info Data --}}
        <div class="flex flex-wrap items-center gap-3 w-full md:w-auto justify-between md:justify-start">
            <div class="relative inline-block text-left" id="dropdown-container-{{ $uniqueId }}">
                <div class="flex items-center gap-2">
                    <span class="text-xs text-slate-500 font-medium">Tampilkan:</span>
                    <button type="button"
                            id="dropdown-btn-{{ $uniqueId }}"
                            onclick="togglePerPageDropdown('{{ $uniqueId }}')"
                            aria-haspopup="true"
                            aria-expanded="false"
                            class="inline-flex items-center justify-between gap-2 px-3 py-1.5 bg-white border border-slate-200 hover:border-slate-300 text-slate-800 text-xs font-semibold rounded-xl shadow-xs hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500 transition cursor-pointer">
                        <span>{{ $currentPerPage }} / hal</span>
                        <svg class="w-3.5 h-3.5 text-slate-400 transition-transform duration-150" id="dropdown-chevron-{{ $uniqueId }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                </div>

                {{-- Menu Dropdown (Membuka ke atas / Dropup agar tidak terpotong di bagian bawah halaman) --}}
                <div id="dropdown-menu-{{ $uniqueId }}"
                     class="hidden absolute bottom-full left-0 mb-1.5 w-52 bg-white border border-slate-200 rounded-xl shadow-xl z-50 py-1 text-xs divide-y divide-slate-100">
                    <div class="px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                        Pilih Data Per Halaman
                    </div>
                    <div class="py-1">
                        @foreach($presets as $preset)
                            <a href="{{ request()->fullUrlWithQuery(['per_page' => $preset, $pageName => 1]) }}"
                                class="flex items-center justify-between px-3 py-1.5 {{ $currentPerPage == $preset ? 'bg-blue-50 text-blue-700 font-bold' : 'text-slate-700 hover:bg-slate-50 font-medium' }} transition">
                                <span>{{ $preset }} data per halaman</span>
                                @if($currentPerPage == $preset)
                                    <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="text-xs text-slate-500">
                @if ($paginator->firstItem())
                    Menampilkan <span class="font-bold text-slate-800">{{ $paginator->firstItem() }}</span> - <span class="font-bold text-slate-800">{{ $paginator->lastItem() }}</span> dari <span class="font-bold text-slate-800">{{ number_format($paginator->total(), 0, ',', '.') }}</span> data
                @else
                    Menampilkan <span class="font-bold text-slate-800">{{ $paginator->count() }}</span> data
                @endif
            </div>
        </div>

        {{-- Sisi Kanan: Tombol Navigasi Halaman --}}
        @if ($paginator->hasPages())
            {{-- 1. Versi Mobile: Tampilan 5 nomor rapi & bertahap (khusus di bawah breakpoint md) --}}
            <div class="flex md:hidden items-center gap-1 w-full justify-center overflow-x-auto py-1">
                {{-- Previous Page Link --}}
                @if ($paginator->onFirstPage())
                    <span class="inline-flex items-center justify-center w-8 h-8 text-slate-300 bg-white border border-slate-200 rounded-lg cursor-not-allowed shrink-0" aria-disabled="true" aria-label="Sebelumnya">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center justify-center w-8 h-8 text-slate-600 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 hover:border-slate-300 hover:text-slate-900 transition shrink-0" aria-label="Sebelumnya">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </a>
                @endif

                {{-- Mobile Pagination Elements (5 Pilihan Bertahap) --}}
                @foreach ($mobilePages as $item)
                    @if ($item === '...')
                        <span class="inline-flex items-center justify-center w-5 h-8 text-xs font-medium text-slate-400 cursor-default shrink-0">
                            …
                        </span>
                    @elseif ($item == $currentPage)
                        <span class="inline-flex items-center justify-center min-w-[30px] h-8 px-2 text-xs font-bold text-white bg-blue-600 rounded-lg shadow-xs cursor-default shrink-0" aria-current="page">
                            {{ $item }}
                        </span>
                    @else
                        <a href="{{ $paginator->url($item) }}" class="inline-flex items-center justify-center min-w-[30px] h-8 px-2 text-xs font-semibold text-slate-700 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 hover:border-slate-300 transition shrink-0">
                            {{ $item }}
                        </a>
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center justify-center w-8 h-8 text-slate-600 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 hover:border-slate-300 hover:text-slate-900 transition shrink-0" aria-label="Selanjutnya">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                @else
                    <span class="inline-flex items-center justify-center w-8 h-8 text-slate-300 bg-white border border-slate-200 rounded-lg cursor-not-allowed shrink-0" aria-disabled="true" aria-label="Selanjutnya">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </span>
                @endif
            </div>

            {{-- 2. Versi Desktop: Tampilan lengkap original (hanya tampil di md ke atas) --}}
            <div class="hidden md:flex items-center gap-1 w-auto justify-end">
                {{-- Previous Page Link --}}
                @if ($paginator->onFirstPage())
                    <span class="inline-flex items-center justify-center w-8 h-8 text-slate-300 bg-white border border-slate-200 rounded-lg cursor-not-allowed" aria-disabled="true" aria-label="Sebelumnya">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center justify-center w-8 h-8 text-slate-600 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 hover:border-slate-300 hover:text-slate-900 transition" aria-label="Sebelumnya">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </a>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($elements as $element)
                    {{-- "Three Dots" Separator --}}
                    @if (is_string($element))
                        <span class="inline-flex items-center justify-center w-8 h-8 text-xs font-medium text-slate-400 cursor-default">
                            {{ $element }}
                        </span>
                    @endif

                    {{-- Array Of Links --}}
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span class="inline-flex items-center justify-center min-w-[32px] h-8 px-2 text-xs font-bold text-white bg-blue-600 rounded-lg shadow-xs cursor-default" aria-current="page">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}" class="inline-flex items-center justify-center min-w-[32px] h-8 px-2 text-xs font-semibold text-slate-700 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 hover:border-slate-300 transition">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center justify-center w-8 h-8 text-slate-600 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 hover:border-slate-300 hover:text-slate-900 transition" aria-label="Selanjutnya">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                @else
                    <span class="inline-flex items-center justify-center w-8 h-8 text-slate-300 bg-white border border-slate-200 rounded-lg cursor-not-allowed" aria-disabled="true" aria-label="Selanjutnya">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </span>
                @endif
            </div>
        @endif
    </nav>

    @once
    <script>
        function togglePerPageDropdown(id) {
            var menu = document.getElementById('dropdown-menu-' + id);
            var chevron = document.getElementById('dropdown-chevron-' + id);
            if (!menu) return;

            var isHidden = menu.classList.contains('hidden');

            // Tutup dropdown lain yang terbuka
            document.querySelectorAll('[id^="dropdown-menu-"]').forEach(function(el) {
                el.classList.add('hidden');
            });
            document.querySelectorAll('[id^="dropdown-chevron-"]').forEach(function(el) {
                el.classList.remove('rotate-180');
            });

            if (isHidden) {
                menu.classList.remove('hidden');
                if (chevron) chevron.classList.add('rotate-180');
            }
        }

        document.addEventListener('click', function(e) {
            if (!e.target.closest('[id^="dropdown-container-"]')) {
                document.querySelectorAll('[id^="dropdown-menu-"]').forEach(function(el) {
                    el.classList.add('hidden');
                });
                document.querySelectorAll('[id^="dropdown-chevron-"]').forEach(function(el) {
                    el.classList.remove('rotate-180');
                });
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('[id^="dropdown-menu-"]').forEach(function(el) {
                    el.classList.add('hidden');
                });
                document.querySelectorAll('[id^="dropdown-chevron-"]').forEach(function(el) {
                    el.classList.remove('rotate-180');
                });
            }
        });
    </script>
    @endonce
@endif
