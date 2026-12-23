<section id="profil" class="py-16 lg:py-28 bg-white relative overflow-hidden">
    {{-- Ornamen latar halus (geometris) --}}
    <div class="pointer-events-none absolute -top-24 -right-24 w-96 h-96 rounded-full bg-brand-50 blur-3xl opacity-70"></div>
    <div class="pointer-events-none absolute -bottom-24 -left-24 w-80 h-80 rounded-full bg-slate-100 blur-3xl opacity-80"></div>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">

            {{-- ================= KIRI: TEKS SAMBUTAN EDITORIAL ================= --}}
            <div class="lg:col-span-7 relative">
                {{-- Watermark kutipan raksasa di belakang --}}
                <i class="fa-solid fa-quote-left absolute -top-10 -left-4 text-[10rem] leading-none text-brand-500/10 select-none pointer-events-none"></i>

                <div class="relative space-y-5">
                    <div class="reveal-left" data-delay="0">
                        <div class="inline-flex items-center gap-2.5">
                            <span class="h-px w-8 bg-brand-600"></span>
                            <span class="text-brand-700 text-xs font-bold uppercase tracking-[0.2em]">Sambutan Kepala Desa</span>
                        </div>
                    </div>

                    <h2 class="reveal-left text-3xl sm:text-4xl lg:text-[2.75rem] font-extrabold text-slate-900 tracking-tight leading-tight" data-delay="100">
                        Membangun Desa dengan
                        <span class="text-brand-600">Transparansi & Pelayanan</span>
                    </h2>

                    <div class="prose prose-slate max-w-none text-slate-600 leading-relaxed space-y-4 text-sm sm:text-base">
                        <p class="reveal-left" data-delay="200">Assalamu'alaikum warahmatullahi wabarakatuh. Puji syukur kita panjatkan ke hadirat Allah SWT, karena atas rahmat dan karunia-Nya, Website Desa Jeruk SokSok ini dapat hadir sebagai media informasi, komunikasi, dan transparansi pelayanan bagi seluruh masyarakat.</p>
                        <p class="reveal-left" data-delay="300">Website ini kami bangun sebagai wujud komitmen Pemerintah Desa untuk memberikan pelayanan yang cepat, terbuka, dan mudah diakses oleh warga. Melalui platform ini, kami berharap seluruh informasi terkait pemerintahan desa, pembangunan, pelayanan publik, kegiatan masyarakat, serta potensi desa dapat tersampaikan dengan baik.</p>
                        <p class="reveal-left" data-delay="400">Kami juga mengajak seluruh masyarakat untuk berpartisipasi memberikan saran, masukan, maupun informasi yang bermanfaat demi kemajuan Desa Jeruk SokSok yang kita cintai.</p>
                    </div>

                    {{-- Kutipan penutup dengan aksen elegan --}}
                    <div class="reveal-left relative pl-5 py-3 pr-4 mt-2" data-delay="500">
                        <span class="absolute left-0 top-0 bottom-0 w-1 rounded-full bg-gradient-to-b from-brand-500 to-brand-700"></span>
                        <p class="text-slate-800 italic font-medium text-sm sm:text-base leading-relaxed">
                            “Mari bersama kita membangun Desa Jeruk SokSok menuju desa yang maju, mandiri, aman, dan sejahtera.”
                        </p>
                    </div>
                </div>
            </div>

            {{-- ================= KANAN: FOTO EDITORIAL + PITA SEAMLESS ================= --}}
            <div class="lg:col-span-5 relative">
                <div class="reveal-right relative max-w-sm mx-auto">

                    {{-- Bingkai offset di belakang (memberi kedalaman) --}}
                    <div class="absolute inset-0 translate-x-4 translate-y-4 rounded-[2.25rem] border-2 border-brand-200/80 bg-brand-50/40 -z-10"></div>

                    {{-- Kartu foto utama --}}
                    <div class="relative rounded-[2.25rem] overflow-hidden shadow-[0_25px_50px_-12px_rgba(15,23,42,0.25)] bg-slate-100 aspect-[4/5] ring-1 ring-slate-900/5">
                        <img src="https://jeruksoksok.desa.id/uploads/jeruksoksok.desa.id/profile/789491b69a9381d580a9e446742d97ad.jpg"
                             alt="Fawaid Ali — Kepala Desa Jeruk SokSok"
                             class="w-full h-full object-cover object-top">

                        {{-- Ornamen garis sudut atas kanan (halus) --}}
                        <div class="absolute top-4 right-4 w-10 h-10 border-t-2 border-r-2 border-white/60 rounded-tr-2xl pointer-events-none"></div>

                        {{-- PITA NAMA SEAMLESS: menempel & memotong sisi kiri bawah bingkai --}}
                        <div class="absolute bottom-7 left-0 z-10">
                            <div class="relative">
                                {{-- Lipatan belakang pita (efek 3D ribbon) --}}
                                <div class="absolute -bottom-2 left-0 right-4 h-full bg-brand-950/85 rounded-r-md -z-10"></div>

                                {{-- Pita utama: hanya nama --}}
                                <div class="relative bg-brand-600 text-white pl-5 pr-8 py-3.5 rounded-r-2xl shadow-xl shadow-brand-900/30"
                                     style="clip-path: polygon(0 0, calc(100% - 16px) 0, 100% 50%, calc(100% - 16px) 100%, 0 100%);">
                                    <div class="flex items-center gap-3">
                                        {{-- Garis aksen vertikal putih halus --}}
                                        <span class="w-1 h-7 rounded-full bg-white/40 shrink-0"></span>

                                        <span class="block text-base sm:text-lg font-extrabold tracking-wide text-white leading-none">
                                            Fawaid Ali
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    {{-- Badge jabatan melayang di pojok kanan atas kartu --}}
                    <div class="absolute -top-3 -right-3 bg-white rounded-2xl px-3.5 py-2 shadow-lg border border-slate-100 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-brand-500 animate-pulse"></span>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-700">Kepala Desa</span>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>