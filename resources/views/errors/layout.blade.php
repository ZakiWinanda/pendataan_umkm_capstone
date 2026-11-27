<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Terjadi Kesalahan') - Pendataan UMKM DINKOPUMDAG</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo_dinkop.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col justify-between font-sans selection:bg-rose-500 selection:text-white antialiased">
    <!-- Header -->
    <header class="w-full bg-white border-b border-slate-200 py-3.5 px-6 sticky top-0 z-30 shadow-xs">
        <div class="max-w-6xl mx-auto flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-slate-100 p-1 flex items-center justify-center border border-slate-200 shadow-xs">
                    <img src="{{ asset('images/logo_dinkop.png') }}" alt="Logo Dinkopumdag" class="w-full h-full object-contain">
                </div>
                <div>
                    <h1 class="text-sm font-bold text-slate-900 leading-tight">DINKOPUMDAG Kota Surabaya</h1>
                    <p class="text-xs text-slate-500 font-medium">Sistem Pendataan & Pemutakhiran UMKM</p>
                </div>
            </div>

            @if(Auth::check())
                <div class="flex items-center gap-3">
                    <div class="text-right hidden sm:block">
                        <div class="text-xs font-semibold text-slate-800">{{ Auth::user()->name ?? Auth::user()->username }}</div>
                        <div class="text-[11px] text-slate-500 capitalize">Role: <span class="font-medium text-emerald-700 bg-emerald-50 px-1.5 py-0.5 rounded">{{ Auth::user()->role }}</span></div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-xs text-slate-600 hover:text-rose-600 bg-slate-100 hover:bg-rose-50 border border-slate-200 hover:border-rose-200 px-3 py-1.5 rounded-lg transition font-medium">
                            Keluar
                        </button>
                    </form>
                </div>
            @else
                <a href="{{ route('login') }}" class="text-xs text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 px-3.5 py-1.5 rounded-lg font-semibold transition">
                    Masuk Portal
                </a>
            @endif
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 flex items-center justify-center p-4 sm:p-6 my-auto">
        <div class="w-full max-w-xl">
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="w-full py-4 text-center text-xs text-slate-400 border-t border-slate-200/60 bg-white">
        <p>&copy; {{ date('Y') }} Dinas Koperasi Usaha Kecil dan Menengah dan Perdagangan Kota Surabaya</p>
    </footer>
</body>
</html>
