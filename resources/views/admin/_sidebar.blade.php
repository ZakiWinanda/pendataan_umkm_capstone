{{-- Admin Sidebar (collapsible) --}}
<aside id="admin-sidebar" class="sidebar-expanded shrink-0 bg-white border-r border-slate-200 flex flex-col h-screen sticky top-0 transition-all duration-200">
    <style>
        /* Base sidebar widths */
        #admin-sidebar { width: 14rem; }
        #admin-sidebar.sidebar-collapsed { width: 3.5rem; }

        /* Typography & text hiding */
        #admin-sidebar.sidebar-collapsed .sidebar-label,
        #admin-sidebar.sidebar-collapsed .sidebar-user-info {
            display: none !important;
        }

        /* Top Header in collapsed mode:
           Stack logo and toggle button vertically, center everything with no horizontal padding */
        #admin-sidebar.sidebar-collapsed .sidebar-header {
            height: auto !important;
            padding-top: 0.625rem !important;
            padding-bottom: 0.625rem !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
            flex-direction: column !important;
            justify-content: center !important;
            align-items: center !important;
            gap: 0.375rem !important;
        }

        #admin-sidebar.sidebar-collapsed .sidebar-logo-wrap {
            justify-content: center !important;
            width: 100% !important;
            margin: 0 auto !important;
            padding: 0 !important;
        }

        #admin-sidebar.sidebar-collapsed .sidebar-logo-box {
            margin: 0 auto !important;
        }

        #admin-sidebar.sidebar-collapsed .sidebar-toggle {
            transform: rotate(180deg);
            margin: 0 auto !important;
        }

        /* Nav area in collapsed mode */
        #admin-sidebar.sidebar-collapsed nav {
            padding-left: 0 !important;
            padding-right: 0 !important;
        }

        #admin-sidebar.sidebar-collapsed .sidebar-nav-item {
            width: 2.5rem !important;
            height: 2.5rem !important;
            margin: 0 auto !important;
            padding: 0 !important;
            justify-content: center !important;
            align-items: center !important;
            gap: 0 !important;
        }

        /* Footer area in collapsed mode */
        #admin-sidebar.sidebar-collapsed .sidebar-footer {
            padding-top: 0.75rem !important;
            padding-bottom: 0.75rem !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
        }

        #admin-sidebar.sidebar-collapsed .sidebar-user-row {
            width: 2.5rem !important;
            height: 2.5rem !important;
            margin: 0 auto !important;
            padding: 0 !important;
            justify-content: center !important;
            align-items: center !important;
            gap: 0 !important;
        }

        #admin-sidebar.sidebar-collapsed .sidebar-logout-btn {
            width: 2.5rem !important;
            height: 2.5rem !important;
            margin: 0 auto !important;
            padding: 0 !important;
            justify-content: center !important;
            align-items: center !important;
            gap: 0 !important;
        }

        /* Transitions */
        #admin-sidebar .sidebar-toggle {
            transition: transform 0.2s ease-in-out, background-color 0.15s;
        }
    </style>

    {{-- Logo + toggle --}}
    <div class="sidebar-header shrink-0 h-16 flex items-center justify-between px-3 border-b border-slate-100 gap-2 transition-all">
        <a href="{{ route('admin.dashboard') }}"
           class="sidebar-logo-wrap flex items-center gap-3 min-w-0 group"
           title="Dinkop Umdag - Administrator">
            <div class="sidebar-logo-box w-8 h-8 rounded-lg bg-white border border-slate-200 flex items-center justify-center p-0.5 shadow-sm shrink-0 group-hover:border-slate-300 transition">
                <img src="{{ asset('images/logo_dinkop.png') }}" alt="Logo" class="w-full h-full object-contain">
            </div>
            <div class="sidebar-label min-w-0">
                <div class="text-xs font-black text-slate-800 tracking-wide leading-none whitespace-nowrap">
                    <span class="text-emerald-700">DIN</span><span class="text-slate-600">KOP</span> <span class="text-blue-700">UMDAG</span>
                </div>
                <p class="text-[9px] text-slate-400 font-semibold uppercase tracking-widest leading-none mt-0.5">Administrator</p>
            </div>
        </a>
        <button id="sidebar-toggle-btn" type="button"
                class="sidebar-toggle shrink-0 w-7 h-7 rounded-lg flex items-center justify-center text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition cursor-pointer"
                title="Sembunyikan / Tampilkan sidebar">
            {{-- Double-chevron-left icon --}}
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7M18 19l-7-7 7-7"/>
            </svg>
        </button>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 py-4 px-2 space-y-1.5 overflow-y-auto overflow-x-hidden">
        <a href="{{ route('admin.dashboard') }}"
           title="Dashboard"
           @class([
               'sidebar-nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition whitespace-nowrap',
               'bg-blue-600 text-white shadow-sm'                      => request()->routeIs('admin.dashboard'),
               'text-slate-600 hover:bg-slate-100 hover:text-slate-900' => !request()->routeIs('admin.dashboard'),
           ])>
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            <span class="sidebar-label">Dashboard</span>
        </a>

        <a href="{{ route('admin.umkm') }}"
           title="Data UMKM"
           @class([
               'sidebar-nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition whitespace-nowrap',
               'bg-blue-600 text-white shadow-sm'                      => request()->routeIs('admin.umkm*'),
               'text-slate-600 hover:bg-slate-100 hover:text-slate-900' => !request()->routeIs('admin.umkm*'),
           ])>
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            <span class="sidebar-label">Data UMKM</span>
        </a>

        <a href="{{ route('admin.peta') }}"
           title="Peta Persebaran (WebGIS)"
           @class([
               'sidebar-nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition whitespace-nowrap',
               'bg-blue-600 text-white shadow-sm'                      => request()->routeIs('admin.peta*'),
               'text-slate-600 hover:bg-slate-100 hover:text-slate-900' => !request()->routeIs('admin.peta*'),
           ])>
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
            </svg>
            <span class="sidebar-label">Peta Persebaran</span>
        </a>

        <a href="{{ route('admin.peramalan') }}"
           title="Peramalan Omzet"
           @class([
               'sidebar-nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition whitespace-nowrap',
               'bg-blue-600 text-white shadow-sm'                      => request()->routeIs('admin.peramalan*'),
               'text-slate-600 hover:bg-slate-100 hover:text-slate-900' => !request()->routeIs('admin.peramalan*'),
           ])>
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
            </svg>
            <span class="sidebar-label">Peramalan Omzet</span>
        </a>

        <a href="{{ route('admin.import') }}"
           title="Impor Data UMKM"
           @class([
               'sidebar-nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition whitespace-nowrap',
               'bg-blue-600 text-white shadow-sm'                      => request()->routeIs('admin.import*'),
               'text-slate-600 hover:bg-slate-100 hover:text-slate-900' => !request()->routeIs('admin.import*'),
           ])>
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
            </svg>
            <span class="sidebar-label">Impor Data</span>
        </a>
    </nav>

    {{-- User + Logout --}}
    <div class="sidebar-footer shrink-0 px-2 py-3 border-t border-slate-100 space-y-1.5 overflow-hidden">
        <div class="sidebar-user-row flex items-center gap-2.5 px-3 py-2 rounded-xl"
             title="{{ $user->fullname ?? $user->username ?? 'Admin' }} (Administrator)">
            <div class="w-7 h-7 rounded-full bg-red-100 flex items-center justify-center text-red-700 font-black text-xs shrink-0">A</div>
            <div class="sidebar-user-info flex-1 min-w-0">
                <p class="text-xs font-bold text-slate-700 truncate">{{ $user->fullname ?? $user->username ?? 'Admin' }}</p>
                <p class="text-[10px] text-slate-400">Administrator</p>
            </div>
        </div>
        <form action="{{ route('logout') }}" method="POST" class="w-full flex justify-center">
            @csrf
            <button type="submit"
                    class="sidebar-logout-btn w-full flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-semibold text-slate-500 hover:bg-rose-50 hover:text-rose-600 transition cursor-pointer whitespace-nowrap"
                    title="Keluar">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                <span class="sidebar-label">Keluar</span>
            </button>
        </form>
    </div>
</aside>

<script>
    (function () {
        const sidebar = document.getElementById('admin-sidebar');
        const btn = document.getElementById('sidebar-toggle-btn');
        if (!sidebar || !btn) return;
        const STORAGE_KEY = 'admin_sidebar_collapsed';

        function apply(collapsed) {
            sidebar.classList.toggle('sidebar-collapsed', collapsed);
            sidebar.classList.toggle('sidebar-expanded', !collapsed);
            btn.setAttribute('title', collapsed ? 'Tampilkan sidebar' : 'Sembunyikan sidebar');
        }

        // Restore from localStorage (no flash on load)
        apply(localStorage.getItem(STORAGE_KEY) === '1');

        btn.addEventListener('click', () => {
            const isNowCollapsed = !sidebar.classList.contains('sidebar-collapsed');
            apply(isNowCollapsed);
            localStorage.setItem(STORAGE_KEY, isNowCollapsed ? '1' : '0');
        });
    })();
</script>