<section id="pemerintahan" class="py-16 lg:py-24 bg-dark-900 text-white relative overflow-hidden">
    {{-- Ornamen latar halus --}}
    <div class="pointer-events-none absolute -top-32 -right-32 w-96 h-96 rounded-full bg-brand-600/10 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-32 -left-32 w-80 h-80 rounded-full bg-brand-500/5 blur-3xl"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">

        {{-- ===== HEADER ===== --}}
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-12 gap-4">
            <div class="reveal" data-delay="0">
                <div class="inline-flex items-center gap-2.5 mb-3">
                    <span class="h-px w-8 bg-brand-500"></span>
                    <span class="text-brand-400 text-xs font-bold uppercase tracking-[0.2em]">Informasi Terkini</span>
                </div>
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight leading-tight">
                    Berita <span class="relative inline-block">
                        <span class="relative z-10">Terbaru</span>
                        <span class="absolute left-0 right-0 bottom-1 h-2.5 bg-brand-600/40 -z-0 rounded-sm"></span>
                    </span>
                </h2>
            </div>
            <a href="#" class="reveal inline-flex items-center gap-2 text-sm font-bold text-brand-400 hover:text-brand-300 transition group" data-delay="150">
                Lihat Semua Berita
                <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition"></i>
            </a>
        </div>

        {{-- ===== GRID BERITA ===== --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            {{-- ===== KARTU 1 ===== --}}
            <article class="reveal group relative bg-dark-800 rounded-3xl overflow-hidden border border-slate-700/60 hover:border-brand-500/50 hover:shadow-2xl hover:shadow-brand-600/10 transition-all duration-500 flex flex-col"
                     data-delay="200">

                {{-- Garis aksen atas saat hover --}}
                <span class="absolute top-0 left-0 right-0 h-0.5 bg-gradient-to-r from-brand-500 to-transparent scale-x-0 group-hover:scale-x-100 origin-left transition-transform duration-500 z-20"></span>

                <div class="relative h-52 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&fit=crop&w=800&q=80"
                         alt="Rembug Stunting Desa Jeruk SokSok"
                         class="w-full h-full object-cover group-hover:scale-110 transition duration-700" loading="lazy">
                    <div class="absolute inset-0 bg-gradient-to-t from-dark-900/80 via-transparent to-transparent"></div>

                    {{-- Badge tanggal --}}
                    <div class="absolute top-4 left-4 bg-brand-600 text-white px-3 py-1.5 rounded-xl text-center shadow-lg">
                        <span class="block text-lg font-black leading-none">11</span>
                        <span class="block text-[10px] font-bold uppercase tracking-wider">Agu</span>
                    </div>

                    {{-- Kategori --}}
                    <span class="absolute bottom-4 left-4 px-2.5 py-1 rounded-full bg-white/10 backdrop-blur text-[10px] font-bold uppercase tracking-wider text-white border border-white/15">
                        Kegiatan
                    </span>
                </div>

                <div class="p-6 flex-1 flex flex-col justify-between relative">
                    <div>
                        <h3 class="text-lg font-bold text-white group-hover:text-brand-400 transition line-clamp-2 leading-snug">
                            Rembug Stunting Desa Jeruk SokSok, Upaya Bersama Cegah dan Tangani Stunting
                        </h3>
                        <p class="text-slate-400 text-sm mt-3 line-clamp-3 leading-relaxed">
                            Rembug Stunting Desa Jeruk SokSok, Penutupan SOTK Dirjen Bina Pemerintahan Desa Jeruk SokSok, Kecamatan Bihok...
                        </p>
                    </div>

                    <div class="flex items-center justify-between mt-5 pt-4 border-t border-slate-700/60">
                        <a href="#" class="inline-flex items-center gap-1.5 text-xs font-bold text-brand-400 hover:text-brand-300 transition">
                            Baca selengkapnya <i class="fa-solid fa-chevron-right text-[10px] group-hover:translate-x-1 transition"></i>
                        </a>
                        <span class="text-[10px] text-slate-500 font-medium">3 menit baca</span>
                    </div>
                </div>
            </article>

            {{-- ===== KARTU 2 ===== --}}
            <article class="reveal group relative bg-dark-800 rounded-3xl overflow-hidden border border-slate-700/60 hover:border-brand-500/50 hover:shadow-2xl hover:shadow-brand-600/10 transition-all duration-500 flex flex-col"
                     data-delay="350">

                <span class="absolute top-0 left-0 right-0 h-0.5 bg-gradient-to-r from-brand-500 to-transparent scale-x-0 group-hover:scale-x-100 origin-left transition-transform duration-500 z-20"></span>

                <div class="relative h-52 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1577962917302-cd874c4e31d2?auto=format&fit=crop&w=800&q=80"
                         alt="Survei Program BSPS"
                         class="w-full h-full object-cover group-hover:scale-110 transition duration-700" loading="lazy">
                    <div class="absolute inset-0 bg-gradient-to-t from-dark-900/80 via-transparent to-transparent"></div>

                    <div class="absolute top-4 left-4 bg-brand-600 text-white px-3 py-1.5 rounded-xl text-center shadow-lg">
                        <span class="block text-lg font-black leading-none">13</span>
                        <span class="block text-[10px] font-bold uppercase tracking-wider">Agu</span>
                    </div>

                    <span class="absolute bottom-4 left-4 px-2.5 py-1 rounded-full bg-white/10 backdrop-blur text-[10px] font-bold uppercase tracking-wider text-white border border-white/15">
                        Pembangunan
                    </span>
                </div>

                <div class="p-6 flex-1 flex flex-col justify-between relative">
                    <div>
                        <h3 class="text-lg font-bold text-white group-hover:text-brand-400 transition line-clamp-2 leading-snug">
                            Survei Program BSPS Provinsi di Desa Jeruk SokSok, Sejumlah Rumah Telah Selesai Dibangun
                        </h3>
                        <p class="text-slate-400 text-sm mt-3 line-clamp-3 leading-relaxed">
                            Survei Program BSPS Provinsi di Desa Jeruk SokSok, Sejumlah Rumah Telah Selesai Dibangun Desa Jeruk SokSok, Kecamatan Bihok...
                        </p>
                    </div>

                    <div class="flex items-center justify-between mt-5 pt-4 border-t border-slate-700/60">
                        <a href="#" class="inline-flex items-center gap-1.5 text-xs font-bold text-brand-400 hover:text-brand-300 transition">
                            Baca selengkapnya <i class="fa-solid fa-chevron-right text-[10px] group-hover:translate-x-1 transition"></i>
                        </a>
                        <span class="text-[10px] text-slate-500 font-medium">4 menit baca</span>
                    </div>
                </div>
            </article>

            {{-- ===== KARTU 3 ===== --}}
            <article class="reveal group relative bg-dark-800 rounded-3xl overflow-hidden border border-slate-700/60 hover:border-brand-500/50 hover:shadow-2xl hover:shadow-brand-600/10 transition-all duration-500 flex flex-col"
                     data-delay="500">

                <span class="absolute top-0 left-0 right-0 h-0.5 bg-gradient-to-r from-brand-500 to-transparent scale-x-0 group-hover:scale-x-100 origin-left transition-transform duration-500 z-20"></span>

                <div class="relative h-52 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=800&q=80"
                         alt="Perpustakaan Desa"
                         class="w-full h-full object-cover group-hover:scale-110 transition duration-700" loading="lazy">
                    <div class="absolute inset-0 bg-gradient-to-t from-dark-900/80 via-transparent to-transparent"></div>

                    <div class="absolute top-4 left-4 bg-brand-600 text-white px-3 py-1.5 rounded-xl text-center shadow-lg">
                        <span class="block text-lg font-black leading-none">04</span>
                        <span class="block text-[10px] font-bold uppercase tracking-wider">Agu</span>
                    </div>

                    <span class="absolute bottom-4 left-4 px-2.5 py-1 rounded-full bg-white/10 backdrop-blur text-[10px] font-bold uppercase tracking-wider text-white border border-white/15">
                        Fasilitas
                    </span>
                </div>

                <div class="p-6 flex-1 flex flex-col justify-between relative">
                    <div>
                        <h3 class="text-lg font-bold text-white group-hover:text-brand-400 transition line-clamp-2 leading-snug">
                            Launching dan Peresmian Perpustakaan Desa Jeruk SokSok Resmi Digelar
                        </h3>
                        <p class="text-slate-400 text-sm mt-3 line-clamp-3 leading-relaxed">
                            Jeruk SokSok - Peresmian Desa Jeruk SokSok secara resmi melaksanakan Launching dan Peresmian Perpustakaan Desa Jeruk SokSok seb...
                        </p>
                    </div>

                    <div class="flex items-center justify-between mt-5 pt-4 border-t border-slate-700/60">
                        <a href="#" class="inline-flex items-center gap-1.5 text-xs font-bold text-brand-400 hover:text-brand-300 transition">
                            Baca selengkapnya <i class="fa-solid fa-chevron-right text-[10px] group-hover:translate-x-1 transition"></i>
                        </a>
                        <span class="text-[10px] text-slate-500 font-medium">2 menit baca</span>
                    </div>
                </div>
            </article>

        </div>
    </div>
</section>