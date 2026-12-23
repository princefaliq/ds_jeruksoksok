<section id="info" class="py-20 bg-slate-50 border-y border-slate-200/80 relative overflow-hidden">
    {{-- Ornamen latar halus --}}
    <div class="pointer-events-none absolute -top-32 right-0 w-96 h-96 rounded-full bg-brand-100/60 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-32 left-0 w-80 h-80 rounded-full bg-slate-200/70 blur-3xl"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        {{-- ===== HEADER ===== --}}
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-10 gap-5">
            <div class="max-w-xl">
                <div class="inline-flex items-center gap-2.5 mb-3">
                    <span class="h-px w-8 bg-brand-600"></span>
                    <span class="text-brand-700 text-xs font-bold uppercase tracking-[0.2em]">Ekosistem Digital</span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight leading-tight">
                    Layanan & <span class="relative inline-block">
                        <span class="relative z-10">Aplikasi Terkait</span>
                        <span class="absolute left-0 right-0 bottom-1 h-2.5 bg-brand-200/70 -z-0 rounded-sm"></span>
                    </span>
                </h2>
                <p class="text-slate-500 text-sm mt-2">Akses cepat layanan publik, transparansi, dan pengaduan dalam satu pintu.</p>
            </div>

            {{-- Navigasi slider: glass pill --}}
            <div class="flex items-center gap-2">
                <button id="appPrev" aria-label="Geser kiri"
                        class="w-11 h-11 rounded-full bg-white/80 backdrop-blur border border-slate-200 hover:bg-brand-600 hover:border-brand-600 hover:text-white text-slate-700 flex items-center justify-center transition-all shadow-sm hover:shadow-brand-600/30">
                    <i class="fa-solid fa-arrow-left text-sm"></i>
                </button>
                <button id="appNext" aria-label="Geser kanan"
                        class="w-11 h-11 rounded-full bg-white/80 backdrop-blur border border-slate-200 hover:bg-brand-600 hover:border-brand-600 hover:text-white text-slate-700 flex items-center justify-center transition-all shadow-sm hover:shadow-brand-600/30">
                    <i class="fa-solid fa-arrow-right text-sm"></i>
                </button>
            </div>
        </div>

        {{-- ===== SLIDER TRACK ===== --}}
        <div class="relative">
            {{-- Fade indicator kanan --}}
            <div class="pointer-events-none absolute top-0 bottom-4 right-0 w-16 bg-gradient-to-l from-slate-50 to-transparent z-10 hidden sm:block"></div>

            <div id="appTrack" class="flex gap-5 overflow-x-auto no-scrollbar scroll-smooth pb-4 snap-x snap-mandatory">

                {{-- CARD 1 --}}
                <a href="#" class="snap-start group relative shrink-0 w-64 bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm hover:shadow-xl hover:shadow-brand-600/10 hover:-translate-y-1 transition-all duration-300 flex flex-col gap-4 overflow-hidden">
                    <div class="absolute top-3 right-4 text-[10px] font-black text-slate-200 group-hover:text-brand-200 transition">01</div>
                    <div class="relative w-14 h-14 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center text-2xl group-hover:bg-brand-600 group-hover:text-white transition-all duration-300 shadow-inner">
                        <i class="fa-solid fa-building-columns"></i>
                        <span class="absolute inset-0 rounded-2xl bg-brand-500/20 blur-md opacity-0 group-hover:opacity-100 transition"></span>
                    </div>
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-800 group-hover:text-brand-700 transition">Profil & Layanan Desa</h3>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">Struktur pemerintahan, visi misi, dan standar pelayanan.</p>
                    </div>
                    <div class="mt-auto flex items-center justify-between text-xs font-bold text-brand-600">
                        <span class="opacity-0 group-hover:opacity-100 transition">Buka layanan</span>
                        <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-1 transition"></i>
                    </div>
                </a>

                {{-- CARD 2 --}}
                <a href="#" class="snap-start group relative shrink-0 w-64 bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm hover:shadow-xl hover:shadow-brand-600/10 hover:-translate-y-1 transition-all duration-300 flex flex-col gap-4 overflow-hidden">
                    <div class="absolute top-3 right-4 text-[10px] font-black text-slate-200 group-hover:text-brand-200 transition">02</div>
                    <div class="relative w-14 h-14 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center text-2xl group-hover:bg-brand-600 group-hover:text-white transition-all duration-300 shadow-inner">
                        <i class="fa-solid fa-chart-line"></i>
                        <span class="absolute inset-0 rounded-2xl bg-brand-500/20 blur-md opacity-0 group-hover:opacity-100 transition"></span>
                    </div>
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-800 group-hover:text-brand-700 transition">SKM — Survei Kepuasan</h3>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">Ukur kualitas layanan desa secara transparan.</p>
                    </div>
                    <div class="mt-auto flex items-center justify-between text-xs font-bold text-brand-600">
                        <span class="opacity-0 group-hover:opacity-100 transition">Buka layanan</span>
                        <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-1 transition"></i>
                    </div>
                </a>

                {{-- CARD 3 --}}
                <a href="#" class="snap-start group relative shrink-0 w-64 bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm hover:shadow-xl hover:shadow-brand-600/10 hover:-translate-y-1 transition-all duration-300 flex flex-col gap-4 overflow-hidden">
                    <div class="absolute top-3 right-4 text-[10px] font-black text-slate-200 group-hover:text-brand-200 transition">03</div>
                    <div class="relative w-14 h-14 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center text-2xl group-hover:bg-brand-600 group-hover:text-white transition-all duration-300 shadow-inner">
                        <i class="fa-solid fa-bullhorn"></i>
                        <span class="absolute inset-0 rounded-2xl bg-brand-500/20 blur-md opacity-0 group-hover:opacity-100 transition"></span>
                    </div>
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-800 group-hover:text-brand-700 transition">LAPOR! Pengaduan</h3>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">Sampaikan aduan masyarakat langsung ke perangkat desa.</p>
                    </div>
                    <div class="mt-auto flex items-center justify-between text-xs font-bold text-brand-600">
                        <span class="opacity-0 group-hover:opacity-100 transition">Buka layanan</span>
                        <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-1 transition"></i>
                    </div>
                </a>

                {{-- CARD 4 --}}
                <a href="#" class="snap-start group relative shrink-0 w-64 bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm hover:shadow-xl hover:shadow-brand-600/10 hover:-translate-y-1 transition-all duration-300 flex flex-col gap-4 overflow-hidden">
                    <div class="absolute top-3 right-4 text-[10px] font-black text-slate-200 group-hover:text-brand-200 transition">04</div>
                    <div class="relative w-14 h-14 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center text-2xl group-hover:bg-brand-600 group-hover:text-white transition-all duration-300 shadow-inner">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                        <span class="absolute inset-0 rounded-2xl bg-brand-500/20 blur-md opacity-0 group-hover:opacity-100 transition"></span>
                    </div>
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-800 group-hover:text-brand-700 transition">SPM Desa</h3>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">Standar Pelayanan Minimal dan capaian kinerja desa.</p>
                    </div>
                    <div class="mt-auto flex items-center justify-between text-xs font-bold text-brand-600">
                        <span class="opacity-0 group-hover:opacity-100 transition">Buka layanan</span>
                        <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-1 transition"></i>
                    </div>
                </a>

                {{-- CARD 5 --}}
                <a href="#" class="snap-start group relative shrink-0 w-64 bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm hover:shadow-xl hover:shadow-brand-600/10 hover:-translate-y-1 transition-all duration-300 flex flex-col gap-4 overflow-hidden">
                    <div class="absolute top-3 right-4 text-[10px] font-black text-slate-200 group-hover:text-brand-200 transition">05</div>
                    <div class="relative w-14 h-14 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center text-2xl group-hover:bg-brand-600 group-hover:text-white transition-all duration-300 shadow-inner">
                        <i class="fa-solid fa-users-gear"></i>
                        <span class="absolute inset-0 rounded-2xl bg-brand-500/20 blur-md opacity-0 group-hover:opacity-100 transition"></span>
                    </div>
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-800 group-hover:text-brand-700 transition">SID — Informasi Desa</h3>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">Data kependudukan, statistik, dan potensi desa.</p>
                    </div>
                    <div class="mt-auto flex items-center justify-between text-xs font-bold text-brand-600">
                        <span class="opacity-0 group-hover:opacity-100 transition">Buka layanan</span>
                        <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-1 transition"></i>
                    </div>
                </a>

                {{-- CARD 6 --}}
                <a href="#" class="snap-start group relative shrink-0 w-64 bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm hover:shadow-xl hover:shadow-brand-600/10 hover:-translate-y-1 transition-all duration-300 flex flex-col gap-4 overflow-hidden">
                    <div class="absolute top-3 right-4 text-[10px] font-black text-slate-200 group-hover:text-brand-200 transition">06</div>
                    <div class="relative w-14 h-14 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center text-2xl group-hover:bg-brand-600 group-hover:text-white transition-all duration-300 shadow-inner">
                        <i class="fa-solid fa-id-card"></i>
                        <span class="absolute inset-0 rounded-2xl bg-brand-500/20 blur-md opacity-0 group-hover:opacity-100 transition"></span>
                    </div>
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-800 group-hover:text-brand-700 transition">E-KTP & Adminduk</h3>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">Panduan dan layanan administrasi kependudukan.</p>
                    </div>
                    <div class="mt-auto flex items-center justify-between text-xs font-bold text-brand-600">
                        <span class="opacity-0 group-hover:opacity-100 transition">Buka layanan</span>
                        <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-1 transition"></i>
                    </div>
                </a>

                {{-- CARD 7 --}}
                <a href="#" class="snap-start group relative shrink-0 w-64 bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm hover:shadow-xl hover:shadow-brand-600/10 hover:-translate-y-1 transition-all duration-300 flex flex-col gap-4 overflow-hidden">
                    <div class="absolute top-3 right-4 text-[10px] font-black text-slate-200 group-hover:text-brand-200 transition">07</div>
                    <div class="relative w-14 h-14 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center text-2xl group-hover:bg-brand-600 group-hover:text-white transition-all duration-300 shadow-inner">
                        <i class="fa-solid fa-hand-holding-dollar"></i>
                        <span class="absolute inset-0 rounded-2xl bg-brand-500/20 blur-md opacity-0 group-hover:opacity-100 transition"></span>
                    </div>
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-800 group-hover:text-brand-700 transition">Bantuan Sosial (DTKS)</h3>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">Informasi dan penyaluran bantuan sosial warga.</p>
                    </div>
                    <div class="mt-auto flex items-center justify-between text-xs font-bold text-brand-600">
                        <span class="opacity-0 group-hover:opacity-100 transition">Buka layanan</span>
                        <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-1 transition"></i>
                    </div>
                </a>

            </div>
        </div>

        {{-- Petunjuk scroll mobile --}}
        <p class="sm:hidden text-center text-[11px] text-slate-400 mt-2">
            <i class="fa-solid fa-hand-pointer mr-1"></i> Geser untuk melihat lainnya
        </p>
    </div>
</section>
<script>
    // ===== AUTOPLAY SLIDER APLIKASI (halus, pause saat hover) =====
(function() {
    const track = document.getElementById('appTrack');
    const prevBtn = document.getElementById('appPrev');
    const nextBtn = document.getElementById('appNext');
    if (!track) return;

    let autoTimer = null;
    let isPaused = false;
    const SCROLL_AMOUNT = 260; // lebar kartu (w-64 = 256px) + gap
    const INTERVAL = 4500;     // 4.5 detik

    function scrollNext() {
        // Jika sudah di ujung kanan, kembali ke awal (loop)
        const maxScroll = track.scrollWidth - track.clientWidth;
        if (track.scrollLeft >= maxScroll - 10) {
            track.scrollTo({ left: 0, behavior: 'smooth' });
        } else {
            track.scrollBy({ left: SCROLL_AMOUNT, behavior: 'smooth' });
        }
    }

    function startAuto() {
        stopAuto();
        autoTimer = setInterval(() => {
            if (!isPaused && !document.hidden) scrollNext();
        }, INTERVAL);
    }

    function stopAuto() {
        if (autoTimer) {
            clearInterval(autoTimer);
            autoTimer = null;
        }
    }

    // Pause saat hover / sentuh
    track.addEventListener('mouseenter', () => { isPaused = true; });
    track.addEventListener('mouseleave', () => { isPaused = false; });
    track.addEventListener('touchstart', () => { isPaused = true; }, { passive: true });
    track.addEventListener('touchend', () => { 
        setTimeout(() => { isPaused = false; }, 2000); 
    }, { passive: true });

    // Pause saat tab tidak aktif
    document.addEventListener('visibilitychange', () => {
        if (document.hidden) stopAuto();
        else startAuto();
    });

    // Reset timer saat user klik tombol manual
    if (prevBtn) prevBtn.addEventListener('click', () => {
        isPaused = true;
        setTimeout(() => { isPaused = false; }, 3000);
    });
    if (nextBtn) nextBtn.addEventListener('click', () => {
        isPaused = true;
        setTimeout(() => { isPaused = false; }, 3000);
    });

    // Hormati preferensi reduced motion
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!prefersReducedMotion) {
        startAuto();
    }
})();
</script>