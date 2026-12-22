<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemerintah Desa Jeruk SokSok - Portal Resmi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
                    colors: {
                        brand: { 50:'#f0fdf4',100:'#dcfce7',500:'#22c55e',600:'#16a34a',700:'#15803d',900:'#14532d' },
                        dark: { 800:'#1e293b',900:'#0f172a',950:'#020617' }
                    }
                }
            }
        }
    </script>
    <style>
        .glass { background: rgba(255,255,255,0.8); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .card-hover { transition: all .3s cubic-bezier(.4,0,.2,1); }
        .card-hover:hover { transform: translateY(-4px); box-shadow: 0 20px 25px -5px rgba(0,0,0,.1),0 8px 10px -6px rgba(0,0,0,.1); }

        /* === HERO FULL SCREEN + KEN BURNS === */
        .hero-slide {
            position: absolute;
            inset: 0;
            opacity: 0;
            transition: opacity 1.2s ease-in-out;
            pointer-events: none;
        }
        .hero-slide.active {
            opacity: 1;
            pointer-events: auto;
            z-index: 1;
        }
        .hero-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform: scale(1);
            transition: transform 7s ease-out;
        }
        .hero-slide.active img {
            transform: scale(1.12);
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased selection:bg-brand-500 selection:text-white">

    <!-- ================= HEADER / NAVBAR ================= -->
    <header class="sticky top-0 z-50 glass border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <a href="#" class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-xl bg-brand-600 flex items-center justify-center text-white shadow-lg shadow-brand-600/30">
                        <i class="fa-solid fa-shield-halved text-2xl"></i>
                    </div>
                    <div>
                        <span class="text-xs font-bold tracking-wider uppercase text-brand-600 block">Pemerintah Desa</span>
                        <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">JERUK SOKSOK</h1>
                    </div>
                </a>

                <nav class="hidden lg:flex items-center gap-1 bg-slate-100/80 p-1.5 rounded-full border border-slate-200">
                    <a href="#" class="px-4 py-2 rounded-full text-sm font-semibold bg-white text-brand-700 shadow-sm transition">Home</a>
                    <a href="#profil" class="px-4 py-2 rounded-full text-sm font-medium text-slate-600 hover:text-slate-900 transition">Profil</a>
                    <a href="#info" class="px-4 py-2 rounded-full text-sm font-medium text-slate-600 hover:text-slate-900 transition">Info Desa</a>
                    <a href="#pemerintahan" class="px-4 py-2 rounded-full text-sm font-medium text-slate-600 hover:text-slate-900 transition">Pemerintahan</a>
                    <div class="relative group">
                        <button class="px-4 py-2 rounded-full text-sm font-medium text-slate-600 hover:text-slate-900 flex items-center gap-1 transition">
                            Lainnya <i class="fa-solid fa-chevron-down text-[10px]"></i>
                        </button>
                        <div class="absolute right-0 mt-2 w-52 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200">
                            <a href="#" class="block px-4 py-2 text-sm text-slate-600 hover:bg-slate-50 hover:text-brand-600">Berita & Agenda</a>
                            <a href="#galeri" class="block px-4 py-2 text-sm text-slate-600 hover:bg-slate-50 hover:text-brand-600">Galeri Desa</a>
                            <a href="#" class="block px-4 py-2 text-sm text-slate-600 hover:bg-slate-50 hover:text-brand-600">Transparansi APBDes</a>
                            <a href="#" class="block px-4 py-2 text-sm text-slate-600 hover:bg-slate-50 hover:text-brand-600">Pengaduan Masyarakat</a>
                        </div>
                    </div>
                </nav>

                <button id="mobileMenuBtn" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
            </div>
        </div>

        <div id="mobileMenu" class="hidden lg:hidden border-t border-slate-200 bg-white px-4 py-4 space-y-1">
            <a href="#" class="block px-4 py-2 rounded-xl bg-brand-50 text-brand-700 font-semibold text-sm">Home</a>
            <a href="#profil" class="block px-4 py-2 rounded-xl text-slate-600 hover:bg-slate-50 text-sm font-medium">Profil</a>
            <a href="#info" class="block px-4 py-2 rounded-xl text-slate-600 hover:bg-slate-50 text-sm font-medium">Info Desa</a>
            <a href="#pemerintahan" class="block px-4 py-2 rounded-xl text-slate-600 hover:bg-slate-50 text-sm font-medium">Pemerintahan</a>
            <div class="pt-2 mt-2 border-t border-slate-100">
                <span class="px-4 text-[11px] font-bold uppercase text-slate-400">Lainnya</span>
                <a href="#" class="block px-4 py-2 rounded-xl text-slate-600 hover:bg-slate-50 text-sm font-medium">Berita & Agenda</a>
                <a href="#galeri" class="block px-4 py-2 rounded-xl text-slate-600 hover:bg-slate-50 text-sm font-medium">Galeri Desa</a>
                <a href="#" class="block px-4 py-2 rounded-xl text-slate-600 hover:bg-slate-50 text-sm font-medium">Transparansi APBDes</a>
                <a href="#" class="block px-4 py-2 rounded-xl text-slate-600 hover:bg-slate-50 text-sm font-medium">Pengaduan Masyarakat</a>
            </div>
        </div>
    </header>

    <!-- ================= HERO FULL SCREEN SLIDER ================= -->
    <section class="relative w-full h-[85vh] min-h-[560px] max-h-[900px] overflow-hidden bg-dark-950 group">
        
        <!-- Slides -->
        <div class="hero-slide active">
            <img src="https://jeruksoksok.desa.id/uploads/jeruksoksok.desa.id/slider/bc05dd67327353a0fb4d2f4cda375a54.jpg" alt="Infografis APBDes 2026">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/30 to-slate-950/20"></div>
        </div>
        <div class="hero-slide">
            <img src="https://jeruksoksok.desa.id/uploads/jeruksoksok.desa.id/slider/97bf1b0300f47352e125a38ae95fcb97.jpg" alt="Realisasi Pembangunan">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/30 to-slate-950/20"></div>
        </div>
        <div class="hero-slide">
            <img src="https://jeruksoksok.desa.id/uploads/jeruksoksok.desa.id/slider/731633c6a29aa3e756febc184d9ac252.jpg" alt="Pelayanan Publik">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/30 to-slate-950/20"></div>
        </div>
        <div class="hero-slide">
            <img src="https://jeruksoksok.desa.id/uploads/jeruksoksok.desa.id/slider/9fbfa67b1dcebe5755e0385ee435d490.jpg" alt="Pelayanan Publik">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/30 to-slate-950/20"></div>
        </div>
        <div class="hero-slide">
            <img src="https://jeruksoksok.desa.id/uploads/jeruksoksok.desa.id/slider/a36578580b5b8e41aa6bffffae30f308.jpg" alt="Pelayanan Publik">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/30 to-slate-950/20"></div>
        </div>

        <!-- Konten Teks di atas Slide -->
        <div class="absolute inset-0 z-10 flex items-end">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full pb-16 sm:pb-20 text-white">
                <span class="inline-block px-3 py-1 rounded-full bg-brand-600 text-xs font-bold uppercase tracking-wider mb-3 shadow-lg">
                    Portal Resmi Desa
                </span>
                <h2 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight max-w-3xl leading-tight drop-shadow-lg">
                    Transparansi & Pelayanan Publik Desa Jeruk SokSok
                </h2>
                <p class="text-slate-200 text-sm sm:text-base max-w-xl mt-3 drop-shadow">
                    Informasi pembangunan, anggaran APBDes, dan kegiatan masyarakat dalam satu portal terpadu.
                </p>
            </div>
        </div>

        <!-- Prev / Next -->
        <button id="heroPrev" class="absolute left-4 sm:left-6 top-1/2 -translate-y-1/2 z-20 w-12 h-12 rounded-full bg-white/15 hover:bg-white/30 backdrop-blur text-white flex items-center justify-center transition opacity-0 group-hover:opacity-100">
            <i class="fa-solid fa-chevron-left"></i>
        </button>
        <button id="heroNext" class="absolute right-4 sm:right-6 top-1/2 -translate-y-1/2 z-20 w-12 h-12 rounded-full bg-white/15 hover:bg-white/30 backdrop-blur text-white flex items-center justify-center transition opacity-0 group-hover:opacity-100">
            <i class="fa-solid fa-chevron-right"></i>
        </button>

        <!-- Dots -->
        <div id="heroDots" class="absolute bottom-6 left-1/2 -translate-x-1/2 z-20 flex gap-2"></div>
    </section>

    <!-- ================= SAMBUTAN KEPALA DESA ================= -->
    <section id="profil" class="py-16 lg:py-24 bg-white relative overflow-hidden">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                <div class="lg:col-span-7 space-y-5">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-50 border border-brand-200 text-brand-700 text-xs font-bold uppercase tracking-wider">
                        <i class="fa-solid fa-quote-left"></i> Sambutan Kepala Desa
                    </div>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                        FAWAID ALI
                        <span class="block text-lg sm:text-xl font-semibold text-brand-600 mt-1">Kepala Desa Jeruk SokSok</span>
                    </h2>
                    <div class="prose prose-slate max-w-none text-slate-600 leading-relaxed space-y-4 text-sm sm:text-base">
                        <p>Assalamu'alaikum warahmatullahi wabarakatuh. Puji syukur kita panjatkan ke hadirat Allah SWT, karena atas rahmat dan karunia-Nya, Website Desa Jeruk SokSok ini dapat hadir sebagai media informasi, komunikasi, dan transparansi pelayanan bagi seluruh masyarakat.</p>
                        <p>Website ini kami bangun sebagai wujud komitmen Pemerintah Desa untuk memberikan pelayanan yang cepat, terbuka, dan mudah diakses oleh warga. Melalui platform ini, kami berharap seluruh informasi terkait pemerintahan desa, pembangunan, pelayanan publik, kegiatan masyarakat, serta potensi desa dapat tersampaikan dengan baik.</p>
                        <p>Kami juga mengajak seluruh masyarakat untuk berpartisipasi memberikan saran, masukan, maupun informasi yang bermanfaat demi kemajuan Desa Jeruk SokSok yang kita cintai. Semoga website ini dapat menjadi jembatan komunikasi antara pemerintah desa dan warga sehingga terwujud tata kelola pemerintahan yang lebih baik, transparan, dan responsif.</p>
                        <p class="font-medium text-slate-800 italic border-l-4 border-brand-500 pl-4 bg-slate-50 py-2 rounded-r-lg">Akhir kata, mari bersama kita membangun Desa Jeruk SokSok menuju desa yang maju, mandiri, aman, dan sejahtera. Wassalamu'alaikum warahmatullahi wabarakatuh.</p>
                    </div>
                </div>
                <div class="lg:col-span-5 relative">
                    <div class="relative rounded-3xl overflow-hidden shadow-2xl border-4 border-white bg-slate-100 aspect-[4/5] max-w-md mx-auto">
                        <img src="https://jeruksoksok.desa.id/uploads/jeruksoksok.desa.id/profile/789491b69a9381d580a9e446742d97ad.jpg" alt="Fawaid Ali" class="w-full h-full object-cover object-top">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent"></div>
                        <div class="absolute bottom-6 left-6 right-6 text-white">
                            <span class="px-2.5 py-1 rounded bg-brand-500 text-[10px] font-bold uppercase tracking-wider">Kepala Desa</span>
                            <h3 class="text-xl font-bold mt-1">Fawaid Ali</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= LINK APLIKASI TERKAIT (SLIDER HORIZONTAL) ================= -->
    <section id="info" class="py-16 bg-slate-50 border-y border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-4">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                        Link <span class="bg-slate-900 text-white px-2 py-0.5 rounded-lg">aplikasi</span> terkait
                    </h2>
                    <p class="text-slate-500 text-sm mt-1">Geser untuk melihat aplikasi & website lainnya</p>
                </div>
                <div class="flex gap-2">
                    <button id="appPrev" class="w-10 h-10 rounded-full bg-white border border-slate-200 hover:bg-brand-600 hover:text-white text-slate-600 flex items-center justify-center transition shadow-sm">
                        <i class="fa-solid fa-chevron-left text-sm"></i>
                    </button>
                    <button id="appNext" class="w-10 h-10 rounded-full bg-white border border-slate-200 hover:bg-brand-600 hover:text-white text-slate-600 flex items-center justify-center transition shadow-sm">
                        <i class="fa-solid fa-chevron-right text-sm"></i>
                    </button>
                </div>
            </div>

            <div class="relative">
                <div id="appTrack" class="flex gap-4 overflow-x-auto no-scrollbar scroll-smooth pb-4">
                    <a href="#" class="card-hover shrink-0 w-56 bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col items-center text-center gap-3 group">
                        <div class="w-14 h-14 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center text-2xl group-hover:bg-brand-600 group-hover:text-white transition"><i class="fa-solid fa-building-columns"></i></div>
                        <span class="text-sm font-bold text-slate-700 group-hover:text-brand-600">Profil & Layanan Desa</span>
                    </a>
                    <a href="#" class="card-hover shrink-0 w-56 bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col items-center text-center gap-3 group">
                        <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl group-hover:bg-emerald-600 group-hover:text-white transition"><i class="fa-solid fa-chart-line"></i></div>
                        <span class="text-sm font-bold text-slate-700 group-hover:text-emerald-600">SKM - Survei Kepuasan</span>
                    </a>
                    <a href="#" class="card-hover shrink-0 w-56 bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col items-center text-center gap-3 group">
                        <div class="w-14 h-14 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-2xl group-hover:bg-rose-600 group-hover:text-white transition"><i class="fa-solid fa-bullhorn"></i></div>
                        <span class="text-sm font-bold text-slate-700 group-hover:text-rose-600">LAPOR! Pengaduan</span>
                    </a>
                    <a href="#" class="card-hover shrink-0 w-56 bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col items-center text-center gap-3 group">
                        <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-2xl group-hover:bg-amber-600 group-hover:text-white transition"><i class="fa-solid fa-file-invoice-dollar"></i></div>
                        <span class="text-sm font-bold text-slate-700 group-hover:text-amber-600">SPM Desa</span>
                    </a>
                    <a href="#" class="card-hover shrink-0 w-56 bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col items-center text-center gap-3 group">
                        <div class="w-14 h-14 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center text-2xl group-hover:bg-purple-600 group-hover:text-white transition"><i class="fa-solid fa-users-gear"></i></div>
                        <span class="text-sm font-bold text-slate-700 group-hover:text-purple-600">SID - Informasi Desa</span>
                    </a>
                    <a href="#" class="card-hover shrink-0 w-56 bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col items-center text-center gap-3 group">
                        <div class="w-14 h-14 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center text-2xl group-hover:bg-sky-600 group-hover:text-white transition"><i class="fa-solid fa-id-card"></i></div>
                        <span class="text-sm font-bold text-slate-700 group-hover:text-sky-600">E-KTP & Adminduk</span>
                    </a>
                    <a href="#" class="card-hover shrink-0 w-56 bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col items-center text-center gap-3 group">
                        <div class="w-14 h-14 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center text-2xl group-hover:bg-teal-600 group-hover:text-white transition"><i class="fa-solid fa-hand-holding-dollar"></i></div>
                        <span class="text-sm font-bold text-slate-700 group-hover:text-teal-600">Bantuan Sosial (DTKS)</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= BERITA TERBARU ================= -->
    <section id="pemerintahan" class="py-16 lg:py-24 bg-dark-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-12 gap-4">
                <div>
                    <span class="text-brand-400 text-xs font-bold uppercase tracking-widest block mb-1">Informasi Terkini</span>
                    <h2 class="text-3xl font-extrabold tracking-tight">BERITA TERBARU</h2>
                </div>
                <a href="#" class="inline-flex items-center gap-2 text-sm font-bold text-brand-400 hover:text-brand-300 transition">
                    Lihat Semua Berita <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <article class="bg-dark-800 rounded-3xl overflow-hidden border border-slate-700/60 card-hover flex flex-col">
                    <div class="relative h-52 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&fit=crop&w=800&q=80" alt="" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                        <div class="absolute top-4 left-4 bg-brand-600 text-white px-3 py-1.5 rounded-xl text-center shadow-lg">
                            <span class="block text-lg font-black leading-none">11</span>
                            <span class="block text-[10px] font-bold uppercase tracking-wider">Agu</span>
                        </div>
                    </div>
                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="text-lg font-bold text-white hover:text-brand-400 transition line-clamp-2">Rembug Stunting Desa Jeruk SokSok, Upaya Bersama Cegah dan Tangani Stunting</h3>
                            <p class="text-slate-400 text-sm mt-3 line-clamp-3">Rembug Stunting Desa Jeruk SokSok, Penutupan SOTK Dirjen Bina Pemerintahan Desa Jeruk SokSok, Kecamatan Bihok...</p>
                        </div>
                        <a href="#" class="inline-flex items-center gap-1.5 text-xs font-bold text-brand-400 hover:text-brand-300 mt-5">Baca selengkapnya <i class="fa-solid fa-chevron-right text-[10px]"></i></a>
                    </div>
                </article>
                <article class="bg-dark-800 rounded-3xl overflow-hidden border border-slate-700/60 card-hover flex flex-col">
                    <div class="relative h-52 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1577962917302-cd874c4e31d2?auto=format&fit=crop&w=800&q=80" alt="" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                        <div class="absolute top-4 left-4 bg-brand-600 text-white px-3 py-1.5 rounded-xl text-center shadow-lg">
                            <span class="block text-lg font-black leading-none">13</span>
                            <span class="block text-[10px] font-bold uppercase tracking-wider">Agu</span>
                        </div>
                    </div>
                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="text-lg font-bold text-white hover:text-brand-400 transition line-clamp-2">Survei Program BSPS Provinsi di Desa Jeruk SokSok, Sejumlah Rumah Telah Selesai Dibangun</h3>
                            <p class="text-slate-400 text-sm mt-3 line-clamp-3">Survei Program BSPS Provinsi di Desa Jeruk SokSok, Sejumlah Rumah Telah Selesai Dibangun Desa Jeruk SokSok, Kecamatan Bihok...</p>
                        </div>
                        <a href="#" class="inline-flex items-center gap-1.5 text-xs font-bold text-brand-400 hover:text-brand-300 mt-5">Baca selengkapnya <i class="fa-solid fa-chevron-right text-[10px]"></i></a>
                    </div>
                </article>
                <article class="bg-dark-800 rounded-3xl overflow-hidden border border-slate-700/60 card-hover flex flex-col">
                    <div class="relative h-52 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=800&q=80" alt="" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                        <div class="absolute top-4 left-4 bg-brand-600 text-white px-3 py-1.5 rounded-xl text-center shadow-lg">
                            <span class="block text-lg font-black leading-none">04</span>
                            <span class="block text-[10px] font-bold uppercase tracking-wider">Agu</span>
                        </div>
                    </div>
                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="text-lg font-bold text-white hover:text-brand-400 transition line-clamp-2">Launching dan Peresmian Perpustakaan Desa Jeruk SokSok Resmi Digelar</h3>
                            <p class="text-slate-400 text-sm mt-3 line-clamp-3">Jeruk SokSok - Peresmian Desa Jeruk SokSok secara resmi melaksanakan Launching dan Peresmian Perpustakaan Desa Jeruk SokSok seb...</p>
                        </div>
                        <a href="#" class="inline-flex items-center gap-1.5 text-xs font-bold text-brand-400 hover:text-brand-300 mt-5">Baca selengkapnya <i class="fa-solid fa-chevron-right text-[10px]"></i></a>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- ================= GALERI: MULTI-GAMBAR + TOMBOL LIHAT SEMUA MEDIA ================= -->
    <section id="galeri" class="py-16 lg:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-10 gap-4">
                <div>
                    <span class="text-brand-600 text-xs font-bold uppercase tracking-widest block mb-1">Dokumentasi Kegiatan</span>
                    <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">GALERI DESA</h2>
                </div>
                <p class="text-sm text-slate-500">Klik salah satu gambar untuk melihat lebih besar</p>
            </div>

            <!-- Grid Ringkas (Preview) -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 auto-rows-[180px] sm:auto-rows-[220px]">
                <div class="col-span-2 row-span-2 relative rounded-3xl overflow-hidden group cursor-pointer gallery-item" onclick="openLightbox('https://images.unsplash.com/photo-1590069261209-f8e9b8642343?auto=format&fit=crop&w=1600&q=80', 'image')">
                    <img src="https://images.unsplash.com/photo-1590069261209-f8e9b8642343?auto=format&fit=crop&w=1200&q=80" alt="Gerbang Desa" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition"></div>
                    <div class="absolute bottom-4 left-4 right-4 text-white translate-y-3 group-hover:translate-y-0 transition">
                        <span class="px-2.5 py-1 rounded-full bg-brand-600 text-[10px] font-bold uppercase">Utama</span>
                        <h3 class="text-base font-bold mt-1">Kantor & Gerbang Desa Jeruk SokSok</h3>
                    </div>
                </div>

                <div class="relative rounded-2xl overflow-hidden group cursor-pointer gallery-item" onclick="openLightbox('https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&fit=crop&w=1600&q=80', 'image')">
                    <img src="https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&fit=crop&w=800&q=80" alt="Rapat Desa" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 bg-slate-950/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-white"><i class="fa-solid fa-magnifying-glass-plus text-xl"></i></div>
                </div>
                <div class="relative rounded-2xl overflow-hidden group cursor-pointer gallery-item" onclick="openLightbox('https://images.unsplash.com/photo-1577962917302-cd874c4e31d2?auto=format&fit=crop&w=1600&q=80', 'image')">
                    <img src="https://images.unsplash.com/photo-1577962917302-cd874c4e31d2?auto=format&fit=crop&w=800&q=80" alt="Survei BSPS" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 bg-slate-950/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-white"><i class="fa-solid fa-magnifying-glass-plus text-xl"></i></div>
                </div>
                <div class="relative rounded-2xl overflow-hidden group cursor-pointer gallery-item" onclick="openLightbox('https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1600&q=80', 'image')">
                    <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=800&q=80" alt="Perpustakaan" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 bg-slate-950/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-white"><i class="fa-solid fa-magnifying-glass-plus text-xl"></i></div>
                </div>
                <div class="relative rounded-2xl overflow-hidden group cursor-pointer gallery-item" onclick="openLightbox('https://www.youtube.com/embed/dQw4w9WgXcQ', 'video')">
                    <img src="https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=800&q=80" alt="Video Kegiatan" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 bg-slate-950/40 group-hover:bg-slate-950/60 transition flex items-center justify-center text-white">
                        <i class="fa-solid fa-circle-play text-3xl drop-shadow"></i>
                    </div>
                </div>
            </div>

            <!-- TOMBOL LIHAT SEMUA MEDIA -->
            <div class="mt-10 text-center">
                <button onclick="openAllMedia()" class="inline-flex items-center gap-2.5 px-7 py-3.5 rounded-full bg-slate-900 hover:bg-brand-600 text-white font-bold text-sm shadow-lg hover:shadow-brand-600/30 transition-all">
                    <i class="fa-solid fa-images"></i>
                    Lihat Semua Foto & Video Lainnya
                    <span class="px-2 py-0.5 rounded-full bg-white/15 text-[11px]">12+</span>
                </button>
            </div>
        </div>
    </section>

    <!-- ================= MODAL: SEMUA MEDIA (FOTO & VIDEO) ================= -->
    <div id="allMediaModal" class="fixed inset-0 z-[90] hidden bg-slate-950/95 backdrop-blur-md overflow-y-auto p-4 sm:p-8">
        <div class="max-w-6xl mx-auto bg-slate-900 rounded-3xl border border-slate-800 shadow-2xl overflow-hidden">
            <!-- Header Modal -->
            <div class="sticky top-0 z-10 bg-slate-900/95 backdrop-blur border-b border-slate-800 px-6 py-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="text-brand-400 text-[10px] font-bold uppercase tracking-widest">Pustaka Media</span>
                    <h3 class="text-xl sm:text-2xl font-extrabold text-white">Galeri Foto & Video Desa</h3>
                </div>
                <div class="flex items-center gap-3">
                    <!-- Filter Tabs -->
                    <div class="flex bg-slate-800 p-1 rounded-full">
                        <button onclick="filterMedia('all')" class="media-filter-btn active px-4 py-1.5 rounded-full text-xs font-bold bg-brand-600 text-white transition">Semua</button>
                        <button onclick="filterMedia('image')" class="media-filter-btn px-4 py-1.5 rounded-full text-xs font-bold text-slate-300 hover:text-white transition">Foto</button>
                        <button onclick="filterMedia('video')" class="media-filter-btn px-4 py-1.5 rounded-full text-xs font-bold text-slate-300 hover:text-white transition">Video</button>
                    </div>
                    <button onclick="closeAllMedia()" class="w-10 h-10 rounded-full bg-slate-800 hover:bg-rose-600 text-white flex items-center justify-center transition">
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>
                </div>
            </div>

            <!-- Grid Media Lengkap -->
            <div id="mediaGrid" class="p-6 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                <!-- Foto 1 -->
                <div class="media-item cursor-pointer group relative aspect-square rounded-2xl overflow-hidden" data-type="image" onclick="openLightbox('https://images.unsplash.com/photo-1590069261209-f8e9b8642343?auto=format&fit=crop&w=1600&q=80','image')">
                    <img src="https://images.unsplash.com/photo-1590069261209-f8e9b8642343?auto=format&fit=crop&w=600&q=80" class="w-full h-full object-cover group-hover:scale-110 transition duration-500" alt="">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition flex items-end p-3">
                        <span class="text-white text-xs font-bold">Kantor Desa</span>
                    </div>
                </div>
                <!-- Foto 2 -->
                <div class="media-item cursor-pointer group relative aspect-square rounded-2xl overflow-hidden" data-type="image" onclick="openLightbox('https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&fit=crop&w=1600&q=80','image')">
                    <img src="https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&fit=crop&w=600&q=80" class="w-full h-full object-cover group-hover:scale-110 transition duration-500" alt="">
                </div>
                <!-- Video 1 -->
                <div class="media-item cursor-pointer group relative aspect-square rounded-2xl overflow-hidden" data-type="video" onclick="openLightbox('https://www.youtube.com/embed/dQw4w9WgXcQ','video')">
                    <img src="https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=600&q=80" class="w-full h-full object-cover group-hover:scale-110 transition duration-500" alt="">
                    <div class="absolute inset-0 bg-slate-950/40 group-hover:bg-slate-950/60 flex items-center justify-center text-white">
                        <i class="fa-solid fa-circle-play text-3xl"></i>
                    </div>
                    <span class="absolute top-2 right-2 bg-rose-600 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">VIDEO</span>
                </div>
                <!-- Foto 3 -->
                <div class="media-item cursor-pointer group relative aspect-square rounded-2xl overflow-hidden" data-type="image" onclick="openLightbox('https://images.unsplash.com/photo-1577962917302-cd874c4e31d2?auto=format&fit=crop&w=1600&q=80','image')">
                    <img src="https://images.unsplash.com/photo-1577962917302-cd874c4e31d2?auto=format&fit=crop&w=600&q=80" class="w-full h-full object-cover group-hover:scale-110 transition duration-500" alt="">
                </div>
                <!-- Foto 4 -->
                <div class="media-item cursor-pointer group relative aspect-square rounded-2xl overflow-hidden" data-type="image" onclick="openLightbox('https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1600&q=80','image')">
                    <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=600&q=80" class="w-full h-full object-cover group-hover:scale-110 transition duration-500" alt="">
                </div>
                <!-- Video 2 -->
                <div class="media-item cursor-pointer group relative aspect-square rounded-2xl overflow-hidden" data-type="video" onclick="openLightbox('https://www.youtube.com/embed/dQw4w9WgXcQ','video')">
                    <img src="https://images.unsplash.com/photo-1579621970563-ebec7560ff3e?auto=format&fit=crop&w=600&q=80" class="w-full h-full object-cover group-hover:scale-110 transition duration-500" alt="">
                    <div class="absolute inset-0 bg-slate-950/40 group-hover:bg-slate-950/60 flex items-center justify-center text-white">
                        <i class="fa-solid fa-circle-play text-3xl"></i>
                    </div>
                    <span class="absolute top-2 right-2 bg-rose-600 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">VIDEO</span>
                </div>
                <!-- Foto 5 -->
                <div class="media-item cursor-pointer group relative aspect-square rounded-2xl overflow-hidden" data-type="image" onclick="openLightbox('https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80','image')">
                    <img src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=600&q=80" class="w-full h-full object-cover group-hover:scale-110 transition duration-500" alt="">
                </div>
                <!-- Foto 6 -->
                <div class="media-item cursor-pointer group relative aspect-square rounded-2xl overflow-hidden" data-type="image" onclick="openLightbox('https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=1600&q=80','image')">
                    <img src="https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=600&q=80" class="w-full h-full object-cover group-hover:scale-110 transition duration-500" alt="">
                </div>
            </div>
        </div>
    </div>

    <!-- Lightbox Modal (Gambar / Video) -->
    <div id="lightbox" class="fixed inset-0 z-[100] hidden bg-slate-950/95 backdrop-blur-md items-center justify-center p-4" onclick="closeLightbox(event)">
        <button class="absolute top-6 right-6 z-10 w-11 h-11 rounded-full bg-white/10 hover:bg-rose-600 text-white flex items-center justify-center text-xl transition" onclick="closeLightbox(event)">
            <i class="fa-solid fa-xmark"></i>
        </button>
        <div id="lightboxContent" class="max-w-5xl w-full flex items-center justify-center"></div>
    </div>

    <!-- ================= FOOTER ================= -->
    <footer class="bg-dark-950 text-slate-400 pt-16 pb-12 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10 pb-12 border-b border-slate-800">
                <div class="md:col-span-2">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-xl bg-brand-600 flex items-center justify-center text-white">
                            <i class="fa-solid fa-shield-halved text-lg"></i>
                        </div>
                        <div>
                            <span class="text-xs text-slate-400 font-bold uppercase tracking-wider block">Pemerintah Desa</span>
                            <span class="text-white font-extrabold">JERUK SOKSOK</span>
                        </div>
                    </div>
                    <p class="text-sm leading-relaxed text-slate-400 max-w-md">
                        Portal resmi informasi, transparansi anggaran, dan pelayanan publik Pemerintah Desa Jeruk SokSok. Membangun desa yang maju, mandiri, dan sejahtera.
                    </p>
                </div>

                <div>
                    <h3 class="text-white text-sm font-bold uppercase tracking-wider mb-4">Contact Us</h3>
                    <ul class="space-y-3 text-sm">
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-location-dot text-brand-500 mt-1"></i>
                            <span>Jl. Sumber Tengah, Desa Jeruk SokSok</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fa-solid fa-phone text-brand-500"></i>
                            <span>(000) 000 000</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fa-solid fa-envelope text-brand-500"></i>
                            <a href="mailto:jeruksoksok2@gmail.com" class="hover:text-white transition">jeruksoksok2@gmail.com</a>
                        </li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-white text-sm font-bold uppercase tracking-wider mb-4">Follow Us</h3>
                    <div class="flex gap-3">
                        <a href="#" class="w-10 h-10 rounded-xl bg-slate-800 hover:bg-brand-600 hover:text-white flex items-center justify-center transition"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" class="w-10 h-10 rounded-xl bg-slate-800 hover:bg-brand-600 hover:text-white flex items-center justify-center transition"><i class="fa-brands fa-tiktok"></i></a>
                        <a href="#" class="w-10 h-10 rounded-xl bg-slate-800 hover:bg-brand-600 hover:text-white flex items-center justify-center transition"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="w-10 h-10 rounded-xl bg-slate-800 hover:bg-brand-600 hover:text-white flex items-center justify-center transition"><i class="fa-brands fa-youtube"></i></a>
                    </div>
                </div>
            </div>

            <div class="pt-8 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-4">
                <p>&copy; 2026 Pemerintah Desa Jeruk SokSok. All rights reserved.</p>
                <div class="flex gap-6">
                    <a href="#" class="hover:text-slate-300 transition">Privacy Policy</a>
                    <a href="#" class="hover:text-slate-300 transition">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- ================= JAVASCRIPT ================= -->
    <script>
        // Mobile Menu
        const mobileBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        mobileBtn.addEventListener('click', () => mobileMenu.classList.toggle('hidden'));

        // ===== HERO FULL SCREEN SLIDER (FADE + KEN BURNS) =====
        const heroSlides = document.querySelectorAll('.hero-slide');
        const heroDotsContainer = document.getElementById('heroDots');
        let currentSlide = 0;
        let heroInterval;

        heroSlides.forEach((_, idx) => {
            const dot = document.createElement('button');
            dot.className = 'h-2.5 rounded-full transition-all ' + (idx === 0 ? 'bg-brand-500 w-7' : 'bg-white/50 w-2.5');
            dot.addEventListener('click', () => goToSlide(idx));
            heroDotsContainer.appendChild(dot);
        });

        function updateHeroDots() {
            Array.from(heroDotsContainer.children).forEach((dot, idx) => {
                dot.className = idx === currentSlide
                    ? 'h-2.5 rounded-full transition-all bg-brand-500 w-7'
                    : 'h-2.5 rounded-full transition-all bg-white/50 w-2.5';
            });
        }

        function goToSlide(index) {
            heroSlides[currentSlide].classList.remove('active');
            currentSlide = (index + heroSlides.length) % heroSlides.length;
            heroSlides[currentSlide].classList.add('active');
            updateHeroDots();
            resetHeroAutoplay();
        }

        document.getElementById('heroPrev').addEventListener('click', () => goToSlide(currentSlide - 1));
        document.getElementById('heroNext').addEventListener('click', () => goToSlide(currentSlide + 1));

        function resetHeroAutoplay() {
            clearInterval(heroInterval);
            heroInterval = setInterval(() => goToSlide(currentSlide + 1), 6000);
        }
        resetHeroAutoplay();

        // ===== LINK APLIKASI SLIDER =====
        const appTrack = document.getElementById('appTrack');
        document.getElementById('appPrev').addEventListener('click', () => appTrack.scrollBy({ left: -240, behavior: 'smooth' }));
        document.getElementById('appNext').addEventListener('click', () => appTrack.scrollBy({ left: 240, behavior: 'smooth' }));

        // ===== LIGHTBOX (GAMBAR & VIDEO) =====
        const lightbox = document.getElementById('lightbox');
        const lightboxContent = document.getElementById('lightboxContent');

        function openLightbox(url, type = 'image') {
            lightboxContent.innerHTML = '';
            if (type === 'video') {
                lightboxContent.innerHTML = `
                    <div class="w-full aspect-video rounded-2xl overflow-hidden shadow-2xl bg-black">
                        <iframe src="${url}?autoplay=1" class="w-full h-full" allow="autoplay; encrypted-media" allowfullscreen></iframe>
                    </div>`;
            } else {
                lightboxContent.innerHTML = `<img src="${url}" class="max-w-full max-h-[85vh] rounded-2xl shadow-2xl object-contain" alt="">`;
            }
            lightbox.classList.remove('hidden');
            lightbox.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox(e) {
            if (e.target === lightbox || e.target.closest('button')) {
                lightbox.classList.add('hidden');
                lightbox.classList.remove('flex');
                lightboxContent.innerHTML = '';
                document.body.style.overflow = '';
            }
        }

        // ===== SEMUA MEDIA MODAL =====
        const allMediaModal = document.getElementById('allMediaModal');

        function openAllMedia() {
            allMediaModal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
        function closeAllMedia() {
            allMediaModal.classList.add('hidden');
            document.body.style.overflow = '';
        }

        // Filter Foto / Video di dalam modal
        function filterMedia(type) {
            const items = document.querySelectorAll('.media-item');
            items.forEach(item => {
                if (type === 'all' || item.dataset.type === type) {
                    item.classList.remove('hidden');
                } else {
                    item.classList.add('hidden');
                }
            });

            document.querySelectorAll('.media-filter-btn').forEach(btn => {
                btn.classList.remove('bg-brand-600', 'text-white');
                btn.classList.add('text-slate-300');
            });
            event.target.classList.add('bg-brand-600', 'text-white');
            event.target.classList.remove('text-slate-300');
        }
    </script>
</body>
</html>