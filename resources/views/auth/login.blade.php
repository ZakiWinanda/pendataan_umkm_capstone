<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Petugas - Sistem Pendataan UMKM</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo_dinkop.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 flex items-center justify-center min-h-screen p-4 font-sans text-slate-800">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl border border-slate-200/80 overflow-hidden">
        <div class="bg-gradient-to-r from-emerald-600 to-teal-700 p-8 text-white text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-white p-1.5 rounded-2xl mb-3 shadow-md">
                <img src="{{ asset('images/logo_dinkop.png') }}" alt="Logo Dinkop" class="w-full h-full object-contain rounded-xl">
            </div>
            <h1 class="text-2xl font-bold tracking-tight">Portal Surveyor UMKM</h1>
            <p class="text-emerald-100 text-xs mt-1">Masuk untuk menginput dan memverifikasi data lapangan</p>
        </div>

        <div class="p-8">
            @if(session('success'))
                <div class="mb-5 p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-xs font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 p-3.5 bg-rose-50 border border-rose-200 text-rose-700 rounded-xl text-xs font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Username / NIP Petugas</label>
                    <div class="relative">
                        <input type="text" name="username" value="{{ old('username') }}" required autofocus
                               placeholder="contoh: surveyor_magang"
                               class="w-full pl-10 pr-4 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Kata Sandi</label>
                    <div class="relative">
                        <input type="password" name="password" required
                               placeholder="••••••••"
                               class="w-full pl-10 pr-4 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs">
                    <label class="flex items-center text-slate-600 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded text-emerald-600 border-slate-300 focus:ring-emerald-500">
                        <span class="ml-2">Ingat saya</span>
                    </label>
                    <span class="text-slate-400">Petugas Survey Lapangan</span>
                </div>

                <button type="submit"
                        class="w-full bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white font-semibold py-3 px-4 rounded-xl text-sm shadow-md shadow-emerald-600/20 transition duration-150">
                    Masuk ke Sistem Survei
                </button>
            </form>
        </div>

        <div class="p-4 bg-slate-50 border-t border-slate-100 text-center text-[11px] text-slate-400">
            Dinas Koperasi & UKM &bull; Aplikasi Khusus Surveyor Lapangan
        </div>
    </div>

</body>
</html>
