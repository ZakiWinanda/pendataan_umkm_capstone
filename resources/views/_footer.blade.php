{{-- Global Application Footer --}}
<footer class="mt-auto bg-white border-t border-slate-200/80 py-4 sm:py-5 shrink-0 z-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3 text-center sm:text-left">
        <div class="flex items-center gap-2.5">
            <div class="w-6 h-6 rounded-lg bg-white border border-slate-200 flex items-center justify-center p-0.5 shadow-2xs shrink-0">
                <img src="{{ asset('images/logo_dinkop.png') }}" alt="Logo Dinkop" class="w-full h-full object-contain">
            </div>
            <div>
                <p class="text-xs font-bold text-slate-700 leading-tight">Dinas Koperasi UKM dan Perdagangan Kota Surabaya</p>
                <p class="text-[10px] text-slate-400 leading-tight">Sistem Pendataan &amp; Survei Lapangan UMKM</p>
            </div>
        </div>
        <div class="text-[11px] text-slate-400">
            &copy; {{ date('Y') }} Pemerintah Kota Surabaya. Hak Cipta Dilindungi.
        </div>
    </div>
</footer>
