<section id="galeri" class="py-16 lg:py-24 bg-white relative overflow-hidden">
    {{-- Ornamen latar halus --}}
    <div class="pointer-events-none absolute -top-32 -left-32 w-96 h-96 rounded-full bg-brand-50 blur-3xl opacity-70"></div>
    <div class="pointer-events-none absolute -bottom-32 -right-32 w-80 h-80 rounded-full bg-slate-100 blur-3xl opacity-80"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">

        {{-- ===== HEADER ===== --}}
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-10 gap-4">
            <div class="reveal" data-delay="0">
                <div class="inline-flex items-center gap-2.5 mb-3">
                    <span class="h-px w-8 bg-brand-600"></span>
                    <span class="text-brand-700 text-xs font-bold uppercase tracking-[0.2em]">Dokumentasi Kegiatan</span>
                </div>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight">
                    Galeri <span class="relative inline-block">
                        <span class="relative z-10">Desa</span>
                        <span class="absolute left-0 right-0 bottom-1 h-2.5 bg-brand-200/70 -z-0 rounded-sm"></span>
                    </span>
                </h2>
            </div>
            <p class="reveal text-sm text-slate-500" data-delay="150">
                <i class="fa-solid fa-hand-pointer text-brand-500 mr-1.5"></i>
                Klik salah satu gambar untuk melihat lebih besar
            </p>
        </div>

        {{-- ===== GRID GALERI ===== --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 auto-rows-[180px] sm:auto-rows-[220px]">

            {{-- ITEM 1 (BESAR) — zoom-in reveal --}}
            <div class="reveal-scale col-span-2 row-span-2 relative rounded-3xl overflow-hidden group cursor-pointer gallery-item shadow-lg shadow-slate-900/5"
                 data-delay="200"
                 onclick="openLightbox('https://images.unsplash.com/photo-1590069261209-f8e9b8642343?auto=format&fit=crop&w=1600&q=80', 'image')">
                <img src="https://images.unsplash.com/photo-1590069261209-f8e9b8642343?auto=format&fit=crop&w=1200&q=80"
                     alt="Kantor & Gerbang Desa Jeruk SokSok"
                     class="w-full h-full object-cover group-hover:scale-105 transition duration-700"
                     loading="lazy">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/10 to-transparent"></div>

                {{-- Badge utama --}}
                <div class="absolute top-4 left-4">
                    <span class="px-2.5 py-1 rounded-full bg-brand-600 text-white text-[10px] font-bold uppercase tracking-wider shadow-lg">
                        Utama
                    </span>
                </div>

                {{-- Ikon zoom saat hover --}}
                <div class="absolute top-4 right-4 w-9 h-9 rounded-full bg-white/15 backdrop-blur-md border border-white/25 text-white flex items-center justify-center opacity-0 group-hover:opacity-100 translate-y-1 group-hover:translate-y-0 transition duration-300">
                    <i class="fa-solid fa-magnifying-glass-plus text-sm"></i>
                </div>

                <div class="absolute bottom-4 left-4 right-4 text-white">
                    <h3 class="text-base sm:text-lg font-bold leading-snug">Kantor & Gerbang Desa Jeruk SokSok</h3>
                </div>
            </div>

            {{-- ITEM 2 --}}
            <div class="reveal relative rounded-2xl overflow-hidden group cursor-pointer gallery-item shadow-lg shadow-slate-900/5"
                 data-delay="300"
                 onclick="openLightbox('https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&fit=crop&w=1600&q=80', 'image')">
                <img src="https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&fit=crop&w=800&q=80"
                     alt="Rapat Desa"
                     class="w-full h-full object-cover group-hover:scale-110 transition duration-700"
                     loading="lazy">
                <div class="gallery-overlay absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/30 to-transparent"></div>
                <div class="absolute inset-0 flex items-center justify-center text-white opacity-0 group-hover:opacity-100 transition duration-300">
                    <span class="w-10 h-10 rounded-full bg-white/15 backdrop-blur-md border border-white/25 flex items-center justify-center">
                        <i class="fa-solid fa-magnifying-glass-plus text-sm"></i>
                    </span>
                </div>
                <div class="gallery-title absolute bottom-3 left-3 right-3 text-white">
                    <h3 class="text-sm font-bold line-clamp-2">Rapat Desa</h3>
                </div>
            </div>

            {{-- ITEM 3 --}}
            <div class="reveal relative rounded-2xl overflow-hidden group cursor-pointer gallery-item shadow-lg shadow-slate-900/5"
                 data-delay="400"
                 onclick="openLightbox('https://images.unsplash.com/photo-1577962917302-cd874c4e31d2?auto=format&fit=crop&w=1600&q=80', 'image')">
                <img src="https://images.unsplash.com/photo-1577962917302-cd874c4e31d2?auto=format&fit=crop&w=800&q=80"
                     alt="Survei Program BSPS"
                     class="w-full h-full object-cover group-hover:scale-110 transition duration-700"
                     loading="lazy">
                <div class="gallery-overlay absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/30 to-transparent"></div>
                <div class="absolute inset-0 flex items-center justify-center text-white opacity-0 group-hover:opacity-100 transition duration-300">
                    <span class="w-10 h-10 rounded-full bg-white/15 backdrop-blur-md border border-white/25 flex items-center justify-center">
                        <i class="fa-solid fa-magnifying-glass-plus text-sm"></i>
                    </span>
                </div>
                <div class="gallery-title absolute bottom-3 left-3 right-3 text-white">
                    <h3 class="text-sm font-bold line-clamp-2">Survei Program BSPS</h3>
                </div>
            </div>

            {{-- ITEM 4 --}}
            <div class="reveal relative rounded-2xl overflow-hidden group cursor-pointer gallery-item shadow-lg shadow-slate-900/5"
                 data-delay="500"
                 onclick="openLightbox('https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1600&q=80', 'image')">
                <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=800&q=80"
                     alt="Perpustakaan Desa"
                     class="w-full h-full object-cover group-hover:scale-110 transition duration-700"
                     loading="lazy">
                <div class="gallery-overlay absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/30 to-transparent"></div>
                <div class="absolute inset-0 flex items-center justify-center text-white opacity-0 group-hover:opacity-100 transition duration-300">
                    <span class="w-10 h-10 rounded-full bg-white/15 backdrop-blur-md border border-white/25 flex items-center justify-center">
                        <i class="fa-solid fa-magnifying-glass-plus text-sm"></i>
                    </span>
                </div>
                <div class="gallery-title absolute bottom-3 left-3 right-3 text-white">
                    <h3 class="text-sm font-bold line-clamp-2">Perpustakaan Desa</h3>
                </div>
            </div>

            {{-- ITEM 5 (VIDEO) — YouTube ID: hRGoq-W_wRo --}}
            <div class="reveal relative rounded-2xl overflow-hidden group cursor-pointer gallery-item shadow-lg shadow-slate-900/5"
                 data-delay="600"
                 onclick="openLightbox('https://www.youtube.com/embed/hRGoq-W_wRo', 'video')">
                <img src="https://img.youtube.com/vi/hRGoq-W_wRo/maxresdefault.jpg"
                     onerror="this.onerror=null;this.src='https://img.youtube.com/vi/hRGoq-W_wRo/hqdefault.jpg'"
                     alt="Video Kegiatan Desa"
                     class="w-full h-full object-cover group-hover:scale-110 transition duration-700"
                     loading="lazy">
                <div class="absolute inset-0 bg-slate-950/40 group-hover:bg-slate-950/60 transition duration-300 flex items-center justify-center text-white">
                    <span class="w-12 h-12 rounded-full bg-white/15 backdrop-blur-md border border-white/25 flex items-center justify-center group-hover:scale-110 transition duration-300">
                        <i class="fa-solid fa-play text-base ml-0.5"></i>
                    </span>
                </div>
                <div class="gallery-title absolute bottom-3 left-3 right-3 text-white">
                    <h3 class="text-sm font-bold line-clamp-2">Video Kegiatan Desa</h3>
                </div>
                <span class="absolute top-2 right-2 bg-rose-600 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow">VIDEO</span>
            </div>

        </div>

        {{-- ===== TOMBOL LIHAT SEMUA ===== --}}
        <div class="reveal mt-10 text-center" data-delay="700">
            <button onclick="openAllMedia()" class="group inline-flex items-center gap-2.5 px-7 py-3.5 rounded-full bg-slate-900 hover:bg-brand-600 text-white font-bold text-sm shadow-lg hover:shadow-brand-600/30 transition-all">
                <i class="fa-solid fa-images group-hover:scale-110 transition"></i>
                Lihat Semua Foto & Video Lainnya
                <span class="px-2 py-0.5 rounded-full bg-white/15 text-[11px]">12+</span>
            </button>
        </div>
    </div>
</section>