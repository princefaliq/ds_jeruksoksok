<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beranda') — {{ setting('site_name', config('app.name', 'Laravel')) }}</title>
    <meta name="description" content="@yield('description', setting('meta_description') ?? setting('site_description', 'Portal resmi ' . setting('site_name', config('app.name', 'Laravel'))))">
    <meta name="theme-color" content="#0f172a">
    <meta name="thumbnailUrl" content="{{ asset('storage/' . setting('site_logo', 'favicon.png')) }}" itemprop="thumbnailUrl" />
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" type="image/png" href="{{ asset('storage/' . setting('site_logo', 'favicon.png')) }}">
    
    @php
        $ogImagePath = isset($ogImage) ? $ogImage : setting('og_image', 'og-default.jpg');
        $ogImageUrl  = \Illuminate\Support\Str::startsWith($ogImagePath, 'http')
                        ? $ogImagePath
                        : asset('storage/' . $ogImagePath);
    @endphp

    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', 'Beranda') — {{ setting('site_name', config('app.name', 'Laravel')) }}">
    <meta property="og:description" content="@yield('description', setting('meta_description', ''))">
    <meta property="og:image:width" content="800">
    <meta property="og:image:height" content="600">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $ogImageUrl }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="{{ $ogImageUrl }}">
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

        .hero-slide { position: absolute; inset: 0; opacity: 0; transition: opacity 1.2s ease-in-out; pointer-events: none; }
        .hero-slide.active { opacity: 1; pointer-events: auto; z-index: 1; }
        .hero-slide img { width: 100%; height: 100%; object-fit: cover; transform: scale(1); transition: transform 7s ease-out; }
        .hero-slide.active img { transform: scale(1.12); }

        .reveal { opacity: 0; transform: translateY(40px); transition: opacity 0.9s cubic-bezier(0.22,1,0.36,1), transform 0.9s cubic-bezier(0.22,1,0.36,1); will-change: opacity, transform; }
        .reveal.active { opacity: 1; transform: translateY(0); }
        .reveal-right { opacity: 0; transform: translateX(60px) scale(0.96); transition: opacity 1s cubic-bezier(0.22,1,0.36,1), transform 1s cubic-bezier(0.22,1,0.36,1); }
        .reveal-right.active { opacity: 1; transform: translateX(0) scale(1); }
        .reveal-left { opacity: 0; transform: translateX(-50px); transition: opacity 0.9s cubic-bezier(0.22,1,0.36,1), transform 0.9s cubic-bezier(0.22,1,0.36,1); }
        .reveal-left.active { opacity: 1; transform: translateX(0); }

        @media (prefers-reduced-motion: reduce) {
            .reveal, .reveal-left, .reveal-right { opacity: 1 !important; transform: none !important; transition: none !important; }
        }

        #lightboxContent { min-height: 200px; }

        .gallery-item .gallery-title { opacity: 0; transform: translateY(8px); transition: opacity .3s ease, transform .3s ease; }
        .gallery-item:hover .gallery-title { opacity: 1; transform: translateY(0); }
        .gallery-item .gallery-overlay { opacity: 0; transition: opacity .3s ease; }
        .gallery-item:hover .gallery-overlay { opacity: 1; }
    </style>
    @stack('css')

    @vite(['resources/css/public.css', 'resources/js/public.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased selection:bg-brand-500 selection:text-white">

    {{-- NAVBAR --}}
    @include('public.sections.navbar')

    {{-- KONTEN HALAMAN --}}
    @yield('content')

    {{-- FOOTER --}}
    @include('public.sections.footer')

    {{-- FAB --}}
    @include('public.sections.fab')

    {{-- MODAL MEDIA + LIGHTBOX --}}
    @include('public.sections.modal-media')

    {{-- JS INTI: SLIDER, REVEAL, ESC --}}
    <script>
        // ===== MOBILE MENU =====
        const mobileBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        if (mobileBtn && mobileMenu) {
            mobileBtn.addEventListener('click', () => mobileMenu.classList.toggle('hidden'));
            mobileMenu.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', () => mobileMenu.classList.add('hidden'));
            });
        }

        // ===== HERO SLIDER =====
        const heroSlides = document.querySelectorAll('.hero-slide');
        const heroDotsContainer = document.getElementById('heroDots');
        let currentSlide = 0;
        let heroInterval;

        if (heroSlides.length > 0 && heroDotsContainer) {
            heroSlides.forEach((_, idx) => {
                const dot = document.createElement('button');
                dot.setAttribute('aria-label', 'Slide ' + (idx + 1));
                dot.className = 'h-2.5 rounded-full transition-all ' + (idx === 0 ? 'bg-brand-500 w-7' : 'bg-white/50 w-2.5');
                dot.addEventListener('click', () => goToSlide(idx));
                heroDotsContainer.appendChild(dot);
            });

            window.updateHeroDots = function() {
                Array.from(heroDotsContainer.children).forEach((dot, idx) => {
                    dot.className = idx === currentSlide
                        ? 'h-2.5 rounded-full transition-all bg-brand-500 w-7'
                        : 'h-2.5 rounded-full transition-all bg-white/50 w-2.5';
                });
            };

            window.goToSlide = function(index) {
                heroSlides[currentSlide].classList.remove('active');
                currentSlide = (index + heroSlides.length) % heroSlides.length;
                heroSlides[currentSlide].classList.add('active');
                updateHeroDots();
                resetHeroAutoplay();
            };

            const heroPrev = document.getElementById('heroPrev');
            const heroNext = document.getElementById('heroNext');
            if (heroPrev) heroPrev.addEventListener('click', () => goToSlide(currentSlide - 1));
            if (heroNext) heroNext.addEventListener('click', () => goToSlide(currentSlide + 1));

            window.resetHeroAutoplay = function() {
                clearInterval(heroInterval);
                heroInterval = setInterval(() => goToSlide(currentSlide + 1), 6000);
            };
            resetHeroAutoplay();
        }

        // ===== LINK APLIKASI SLIDER =====
        const appTrack = document.getElementById('appTrack');
        const appPrev = document.getElementById('appPrev');
        const appNext = document.getElementById('appNext');
        if (appTrack && appPrev && appNext) {
            appPrev.addEventListener('click', () => appTrack.scrollBy({ left: -240, behavior: 'smooth' }));
            appNext.addEventListener('click', () => appTrack.scrollBy({ left: 240, behavior: 'smooth' }));
        }

        // ===== SCROLL REVEAL =====
        const revealEls = document.querySelectorAll('.reveal, .reveal-left, .reveal-right');
        if ('IntersectionObserver' in window && revealEls.length > 0) {
            const revealObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const el = entry.target;
                        const delay = parseInt(el.dataset.delay || 0, 10);
                        setTimeout(() => el.classList.add('active'), delay);
                        revealObserver.unobserve(el);
                    }
                });
            }, { threshold: 0.15, rootMargin: '0px 0px -80px 0px' });
            revealEls.forEach(el => revealObserver.observe(el));
        } else {
            revealEls.forEach(el => el.classList.add('active'));
        }

        // ===== ESC KEY =====
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                const lb = document.getElementById('lightbox');
                const am = document.getElementById('allMediaModal');
                if (lb && !lb.classList.contains('hidden') && typeof closeLightbox === 'function') closeLightbox();
                if (am && !am.classList.contains('hidden') && typeof closeAllMedia === 'function') closeAllMedia();
            }
        });
    </script>

    @stack('js')
</body>
</html>